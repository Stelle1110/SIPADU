<?php

namespace App\Http\Controllers\Panitia;

use App\Enums\StatusBerkas;
use App\Enums\StatusPendaftaran;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Panitia\VerifikasiBerkasRequest;
use App\Http\Requests\Panitia\VerifikasiPendaftaranRequest;
use App\Models\Berkas;
use App\Models\Pendaftaran;
use App\Services\PendaftaranService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PendaftaranController extends Controller
{
    /**
     * Disk privat tempat berkas calon siswa disimpan.
     */
    private const DISK_BERKAS = 'local';

    /**
     * Jumlah baris per halaman pada daftar pendaftaran.
     */
    private const PER_HALAMAN = 15;

    public function __construct(
        private readonly PendaftaranService $pendaftaranService,
    ) {
    }

    /**
     * Tampilkan daftar pendaftaran calon siswa.
     *
     * Mendukung pencarian nama/nomor pendaftaran dan filter status.
     *
     * Halaman ini juga dipakai Admin melalui route khusus Admin, tetapi hanya
     * sebagai tampilan baca. Flag `hanyaBaca` membuat Blade menyembunyikan
     * tombol aksi verifikasi bagi Admin tanpa mengubah tampilan Panitia.
     */
    public function index(Request $request): View
    {
        $pencarian = $this->filterPencarian($request);
        $status = $this->filterStatus($request);

        $pendaftaranList = Pendaftaran::query()
            ->with([
                'calonSiswa',
                'kelas.tahunAjaran',
                'berkas',
            ])
            ->when($pencarian !== null, fn (Builder $query) => $query->where(function (Builder $sub) use ($pencarian): void {
                $sub->where('nomor_pendaftaran', 'like', '%'.$pencarian.'%')
                    ->orWhereHas('calonSiswa', fn (Builder $siswa) => $siswa
                        ->where('nama_lengkap', 'like', '%'.$pencarian.'%'));
            }))
            ->when($status !== null, fn (Builder $query) => $query->where('status', $status->value))
            ->orderByDesc('id')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        return view('panitia.pendaftaran.index', [
            'pendaftaranList' => $pendaftaranList,
            'statusList' => StatusPendaftaran::cases(),
            'filterPencarian' => $pencarian,
            'filterStatus' => $status?->value,
            'jumlahMenungguVerifikasi' => Pendaftaran::query()
                ->where('status', StatusPendaftaran::MenungguVerifikasi->value)
                ->count(),
            'hanyaBaca' => $this->hanyaBaca($request),
        ]);
    }

    /**
     * Tampilkan antrean dokumen yang masih menunggu verifikasi.
     *
     * Halaman ini bersifat baca saja. Keputusan setujui/tolak tetap dilakukan
     * melalui halaman detail pendaftaran agar tidak ada mekanisme verifikasi
     * kedua.
     *
     * Karena tidak ada aksi tulis di halaman ini, halaman yang sama dipakai
     * Admin melalui route khusus Admin.
     */
    public function berkasIndex(Request $request): View
    {
        $pencarian = $this->filterPencarian($request);

        $berkasList = Berkas::query()
            ->with([
                'pendaftaran.calonSiswa',
                'pendaftaran.kelas',
            ])
            ->where('status_verifikasi', StatusBerkas::Menunggu->value)
            ->when($pencarian !== null, fn (Builder $query) => $query->whereHas('pendaftaran', fn (Builder $pendaftaran) => $pendaftaran
                ->where('nomor_pendaftaran', 'like', '%'.$pencarian.'%')
                ->orWhereHas('calonSiswa', fn (Builder $siswa) => $siswa
                    ->where('nama_lengkap', 'like', '%'.$pencarian.'%'))))
            ->orderBy('created_at')
            ->orderBy('id')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        return view('panitia.berkas.index', [
            'berkasList' => $berkasList,
            'filterPencarian' => $pencarian,
            'jumlahMenunggu' => Berkas::query()
                ->where('status_verifikasi', StatusBerkas::Menunggu->value)
                ->count(),
            'hanyaBaca' => $this->hanyaBaca($request),
        ]);
    }

    /**
     * Tampilkan detail satu pendaftaran beserta berkas dan riwayat verifikasinya.
     *
     * Sama seperti index(), halaman ini juga dipakai Admin sebagai tampilan baca
     * melalui route khusus Admin.
     */
    public function show(Pendaftaran $pendaftaran, Request $request): View
    {
        $pendaftaran->load([
            'calonSiswa.orangTua',
            'kelas.tahunAjaran',
            'formulir',
            'berkas.verifikasiBerkas.panitia',
            'verifikasiPendaftaran.panitia',
        ]);

        $berkasPerJenis = $pendaftaran->berkas->keyBy('jenis_berkas');

        // Ketersediaan file fisik dihitung sekali di sini agar Blade tidak
        // melakukan pemeriksaan filesystem berulang.
        $berkasTersedia = $pendaftaran->berkas
            ->mapWithKeys(fn (Berkas $berkas): array => [
                $berkas->id => $this->berkasTersedia($berkas),
            ]);

        return view('panitia.pendaftaran.show', [
            'pendaftaran' => $pendaftaran,
            'calonSiswa' => $pendaftaran->calonSiswa,
            'orangTua' => $pendaftaran->calonSiswa?->orangTua,
            'kelas' => $pendaftaran->kelas,
            'formulir' => $pendaftaran->formulir,
            'berkasList' => $pendaftaran->berkas,
            'berkasPerJenis' => $berkasPerJenis,
            'berkasTersedia' => $berkasTersedia,
            'jenisBerkasWajib' => self::jenisBerkasWajib(),
            'riwayatPendaftaran' => $pendaftaran->verifikasiPendaftaran
                ->sortByDesc('id')
                ->values(),
            'bolehDiverifikasi' => $pendaftaran->status === StatusPendaftaran::MenungguVerifikasi->value,
            'bolehDiaktifkanUlang' => $pendaftaran->status === StatusPendaftaran::Ditolak->value,
            'statusList' => StatusPendaftaran::cases(),
            'hanyaBaca' => $this->hanyaBaca($request),
        ]);
    }

    /**
     * Proses verifikasi satu berkas milik pendaftaran.
     *
     * Seluruh pemeriksaan kepemilikan, transisi status, dan penulisan riwayat
     * dilakukan oleh PendaftaranService::verifikasiBerkas().
     */
    public function verifikasiBerkas(VerifikasiBerkasRequest $request, Berkas $berkas): RedirectResponse
    {
        // Hanya atribut yang lolos validasi yang dipakai, bukan seluruh input.
        $validated = $request->validated();

        $this->pendaftaranService->verifikasiBerkas(
            berkasId: $berkas->id,
            panitiaId: (int) $request->user()->id,
            keputusan: StatusBerkas::from($validated['status']),
            catatan: $validated['catatan'] ?? null,
        );

        $pesan = $validated['status'] === StatusBerkas::Disetujui->value
            ? 'Berkas berhasil disetujui.'
            : 'Berkas ditolak. Calon siswa perlu mengunggah ulang berkas yang bersangkutan.';

        return redirect()
            ->route('panitia.pendaftaran.show', $berkas->pendaftaran_id)
            ->with('status', $pesan);
    }

    /**
     * Proses verifikasi satu pendaftaran.
     *
     * Pemeriksaan kelengkapan berkas, kelengkapan identitas, transisi status,
     * penyesuaian kuota, dan penulisan riwayat dilakukan oleh
     * PendaftaranService::verifikasiPendaftaran().
     */
    public function verifikasiPendaftaran(VerifikasiPendaftaranRequest $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        $validated = $request->validated();

        $this->pendaftaranService->verifikasiPendaftaran(
            pendaftaranId: $pendaftaran->id,
            panitiaId: (int) $request->user()->id,
            keputusan: StatusPendaftaran::from($validated['status']),
            catatan: $validated['catatan'] ?? null,
        );

        $pesan = $validated['status'] === StatusPendaftaran::Diterima->value
            ? 'Pendaftaran berhasil diterima.'
            : 'Pendaftaran ditolak. Kuota kelas telah dilepas.';

        return redirect()
            ->route('panitia.pendaftaran.show', $pendaftaran)
            ->with('status', $pesan);
    }

    /**
     * Aktifkan ulang pendaftaran yang ditolak agar dapat diajukan kembali.
     *
     * Status dan ID tidak diterima dari input; hanya catatan opsional yang
     * divalidasi panjangnya. Seluruh logika transisi dan kuota berada di
     * PendaftaranService::aktivasiUlangPendaftaran().
     */
    public function aktivasiUlang(Request $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->pendaftaranService->aktivasiUlangPendaftaran(
            pendaftaranId: $pendaftaran->id,
            panitiaId: (int) $request->user()->id,
            catatan: $validated['catatan'] ?? null,
        );

        return redirect()
            ->route('panitia.pendaftaran.show', $pendaftaran)
            ->with('status', 'Pendaftaran diaktifkan ulang dan kembali menunggu verifikasi.');
    }

    /**
     * Sajikan dokumen persyaratan milik pendaftaran untuk keperluan verifikasi.
     *
     * Path berkas SELALU diambil dari baris `berkas` di database, tidak pernah
     * dari input pengguna. Path juga wajib memiliki awalan
     * `berkas/{pendaftaran_id}/` agar berkas tidak dapat disajikan dari luar
     * direktori pendaftaran pemiliknya. Berkas disajikan dari disk privat
     * sebagai unduhan; tidak ada URL publik maupun signed URL.
     */
    public function unduhBerkas(Berkas $berkas): StreamedResponse
    {
        $path = (string) $berkas->path_file;

        $prefix = 'berkas/'.$berkas->pendaftaran_id.'/';

        abort_if(
            $path === ''
            || ! str_starts_with($path, $prefix)
            || ! Storage::disk(self::DISK_BERKAS)->exists($path),
            404
        );

        // Nama unduhan dibersihkan agar tidak dapat memanipulasi path.
        $namaUnduhan = basename(
            $berkas->nama_file !== null && $berkas->nama_file !== ''
                ? $berkas->nama_file
                : $path
        );

        return Storage::disk(self::DISK_BERKAS)->download($path, $namaUnduhan);
    }

    /**
     * Periksa ketersediaan file fisik sebuah berkas pada disk privat.
     */
    private function berkasTersedia(Berkas $berkas): bool
    {
        $path = (string) $berkas->path_file;

        return $path !== '' && Storage::disk(self::DISK_BERKAS)->exists($path);
    }

    /**
     * Ambil kata kunci pencarian dari query string.
     */
    private function filterPencarian(Request $request): ?string
    {
        $nilai = $request->query('q');

        if (! is_string($nilai)) {
            return null;
        }

        $nilai = trim($nilai);

        return $nilai === '' ? null : $nilai;
    }

    /**
     * Ambil filter status dari query string, hanya bila termasuk status pendaftaran.
     */
    private function filterStatus(Request $request): ?StatusPendaftaran
    {
        $nilai = $request->query('status');

        return is_string($nilai) ? StatusPendaftaran::tryFrom($nilai) : null;
    }

    /**
     * Lima jenis berkas wajib, sesuai aturan verifikasi pendaftaran.
     *
     * @return list<string>
     */
    private static function jenisBerkasWajib(): array
    {
        return [
            'kartu_keluarga',
            'akta_kelahiran',
            'ijazah_skl',
            'pas_foto',
            'rapor',
        ];
    }

    /**
     * Apakah pengguna saat ini hanya boleh membaca halaman ini.
     *
     * Bernilai true bila pengguna bukan Panitia aktif. Admin memakai halaman
     * yang sama melalui route khusus Admin, tetapi tanpa tombol aksi.
     * Pemeriksaan ini hanya mengatur tampilan; seluruh route aksi tetap dijaga
     * middleware role:panitia dan guard service yang sudah ada.
     */
    private function hanyaBaca(Request $request): bool
    {
        $user = $request->user();

        return $user === null
            || ! $user->hasRole(UserRole::Panitia)
            || ! $user->isActive();
    }
}