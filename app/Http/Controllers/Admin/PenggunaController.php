<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePenggunaRequest;
use App\Models\User;
use App\Services\PenggunaService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Pengelolaan akun pengguna untuk Admin.
 *
 * Tahap ini menyediakan daftar, detail, dan pembuatan akun operasional
 * (Admin/Panitia). Perubahan, penghapusan, aktivasi, dan reset password belum
 * tersedia. Kata sandi dan remember_token tidak pernah dikirim ke tampilan:
 * keduanya sudah berada di daftar $hidden milik model User.
 */
class PenggunaController extends Controller
{
    /**
     * Jumlah baris per halaman pada daftar pengguna.
     */
    private const PER_HALAMAN = 15;

    public function __construct(
        private readonly PenggunaService $penggunaService,
    ) {
    }

    /**
     * Tampilkan daftar seluruh akun pengguna.
     *
     * Mendukung pencarian nama/email serta filter role dan status akun. Nilai
     * filter yang tidak dikenal diabaikan (dianggap tanpa filter) sehingga
     * query tetap aman terhadap parameter liar.
     */
    public function index(Request $request): View
    {
        $pencarian = $this->filterPencarian($request);
        $role = $this->filterRole($request);
        $status = $this->filterStatus($request);

        $penggunaList = User::query()
            // calonSiswa ikut dimuat agar tidak memicu query N+1 saat ditampilkan.
            ->with('calonSiswa')
            ->when($pencarian !== null, fn (Builder $query) => $query->where(function (Builder $sub) use ($pencarian): void {
                $sub->where('name', 'like', '%'.$pencarian.'%')
                    ->orWhere('email', 'like', '%'.$pencarian.'%');
            }))
            ->when($role !== null, fn (Builder $query) => $query->where('role', $role->value))
            ->when($status !== null, fn (Builder $query) => $query->where('is_active', $status))
            ->orderByDesc('id')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        return view('admin.pengguna.index', [
            'penggunaList' => $penggunaList,
            'roleList' => UserRole::cases(),
            'filterPencarian' => $pencarian,
            'filterRole' => $role?->value,
            'filterStatus' => $status,
            'jumlahAktif' => User::query()->where('is_active', true)->count(),
            'jumlahNonaktif' => User::query()->where('is_active', false)->count(),
        ]);
    }

    /**
     * Tampilkan detail satu akun pengguna (hanya baca).
     *
     * Bila akun memiliki relasi calon siswa, biodata dan data orang tua/wali
     * ditampilkan sebagai informasi. Tidak ada aksi perubahan di halaman ini.
     */
    public function show(User $user): View
    {
        // Hanya relasi yang ditampilkan yang dimuat, untuk menghindari N+1.
        $user->loadMissing(['calonSiswa.orangTua']);

        return view('admin.pengguna.show', [
            'pengguna' => $user,
            'calonSiswa' => $user->calonSiswa,
            'orangTua' => $user->calonSiswa?->orangTua,
        ]);
    }

    /**
     * Tampilkan form pembuatan akun operasional (Admin/Panitia).
     */
    public function create(): View
    {
        return view('admin.pengguna.create', [
            'roleList' => $this->roleOperasional(),
        ]);
    }

    /**
     * Simpan akun operasional baru.
     *
     * Penyimpanan sepenuhnya didelegasikan ke PenggunaService; controller tidak
     * menulis akun secara langsung. Setelah berhasil, Admin diarahkan ke detail
     * akun yang baru dibuat.
     */
    public function store(StorePenggunaRequest $request): RedirectResponse
    {
        $pengguna = $this->penggunaService->buatAkunOperasional($request->validated());

        return redirect()
            ->route('admin.pengguna.show', $pengguna)
            ->with('status', 'Akun '.$pengguna->name.' berhasil dibuat sebagai '
                .($pengguna->role?->label() ?? 'pengguna').'.');
    }

    /**
     * Role operasional yang boleh dibuat melalui panel Admin.
     *
     * Calon Siswa sengaja tidak disertakan karena akun itu hanya lahir dari
     * halaman registrasi publik.
     *
     * @return list<UserRole>
     */
    private function roleOperasional(): array
    {
        return [
            UserRole::Admin,
            UserRole::Panitia,
        ];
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
     * Ambil filter role dari query string, hanya bila termasuk role yang dikenal.
     */
    private function filterRole(Request $request): ?UserRole
    {
        $nilai = $request->query('role');

        return is_string($nilai) ? UserRole::tryFrom($nilai) : null;
    }

    /**
     * Ambil filter status akun dari query string (true/false).
     */
    private function filterStatus(Request $request): ?bool
    {
        $nilai = $request->query('status');

        if ($nilai === null || $nilai === '') {
            return null;
        }

        return filter_var($nilai, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    }
}
