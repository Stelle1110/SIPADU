<?php

namespace App\Http\Controllers\Panitia;

use App\Enums\StatusDaftarUlang;
use App\Enums\StatusPendaftaran;
use App\Http\Controllers\Controller;
use App\Http\Requests\Panitia\ProsesDaftarUlangRequest;
use App\Models\Pendaftaran;
use App\Services\DaftarUlangService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DaftarUlangController extends Controller
{
    /**
     * Jumlah baris per halaman pada daftar daftar ulang.
     */
    private const PER_HALAMAN = 15;

    public function __construct(
        private readonly DaftarUlangService $daftarUlangService,
    ) {
    }

    /**
     * Tampilkan daftar pendaftaran yang sudah diterima beserta status daftar ulangnya.
     *
     * Pendaftaran yang belum memiliki baris daftar ulang ditampilkan sebagai
     * belum_daftar_ulang. Halaman ini tidak membuat atau mengubah data apa pun.
     */
    public function index(Request $request): View
    {
        $pencarian = $this->filterPencarian($request);
        $status = $this->filterStatus($request);

        $pendaftaranList = Pendaftaran::query()
            ->with([
                'calonSiswa',
                'kelas.tahunAjaran',
                'daftarUlang',
            ])
            ->where('status', StatusPendaftaran::Diterima->value)
            ->when($pencarian !== null, fn (Builder $query) => $query->where(function (Builder $sub) use ($pencarian): void {
                $sub->where('nomor_pendaftaran', 'like', '%'.$pencarian.'%')
                    ->orWhereHas('calonSiswa', fn (Builder $siswa) => $siswa
                        ->where('nama_lengkap', 'like', '%'.$pencarian.'%'));
            }))
            ->when($status !== null, fn (Builder $query) => $query->where(function (Builder $sub) use ($status): void {
                if ($status === StatusDaftarUlang::BelumDaftarUlang) {
                    // Belum punya baris daftar ulang, atau barisnya masih berstatus awal.
                    $sub->whereDoesntHave('daftarUlang')
                        ->orWhereHas('daftarUlang', fn (Builder $daftarUlang) => $daftarUlang
                            ->where('status', StatusDaftarUlang::BelumDaftarUlang->value));

                    return;
                }

                $sub->whereHas('daftarUlang', fn (Builder $daftarUlang) => $daftarUlang
                    ->where('status', $status->value));
            }))
            ->orderByDesc('id')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        return view('panitia.daftar-ulang.index', [
            'pendaftaranList' => $pendaftaranList,
            'statusList' => StatusDaftarUlang::cases(),
            'filterPencarian' => $pencarian,
            'filterStatus' => $status?->value,
            'jumlahBelumDaftarUlang' => Pendaftaran::query()
                ->where('status', StatusPendaftaran::Diterima->value)
                ->where(function (Builder $sub): void {
                    // Sama dengan filter belum_daftar_ulang: belum punya baris
                    // daftar ulang, atau barisnya masih berstatus awal.
                    $sub->whereDoesntHave('daftarUlang')
                        ->orWhereHas('daftarUlang', fn (Builder $daftarUlang) => $daftarUlang
                            ->where('status', StatusDaftarUlang::BelumDaftarUlang->value));
                })
                ->count(),
        ]);
    }

    /**
     * Majukan proses daftar ulang satu pendaftaran.
     *
     * Status tujuan tidak diterima dari pengguna; transisi ditentukan oleh
     * DaftarUlangService berdasarkan status daftar ulang saat ini. Controller
     * tidak mengubah status pendaftaran, kuota kelas, tagihan, maupun pembayaran.
     */
    public function proses(ProsesDaftarUlangRequest $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        // Hanya atribut yang lolos validasi yang dipakai, bukan seluruh input.
        $validated = $request->validated();

        $daftarUlang = $this->daftarUlangService->proses(
            pendaftaranId: $pendaftaran->id,
            panitiaId: (int) $request->user()->id,
            catatan: $validated['catatan'] ?? null,
        );

        $pesan = $daftarUlang->status === StatusDaftarUlang::Selesai->value
            ? 'Daftar ulang ditandai selesai.'
            : 'Daftar ulang dipindahkan ke proses. Lanjutkan penandaan selesai setelah seluruh tahapan terpenuhi.';

        return redirect()
            ->route('panitia.daftar-ulang.index')
            ->with('status', $pesan);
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
     * Ambil filter status daftar ulang dari query string.
     */
    private function filterStatus(Request $request): ?StatusDaftarUlang
    {
        $nilai = $request->query('status_du');

        return is_string($nilai) ? StatusDaftarUlang::tryFrom($nilai) : null;
    }
}