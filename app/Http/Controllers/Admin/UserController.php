<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use App\Support\SqlLike;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Tampilkan daftar pengguna dengan pencarian nama, username, atau email.
     */
    public function index(Request $request): View
    {
        $searchInput = $request->query('q');
        $search = is_string($searchInput) ? mb_substr(trim($searchInput), 0, 100) : '';

        $users = User::query()
            ->when($search !== '', function ($query) use ($search): void {
                // Kelompokkan kondisi pencarian agar tidak bercampur dengan filter lain.
                $query->where(function ($query) use ($search): void {
                    SqlLike::whereContains($query, 'name', $search);
                    SqlLike::whereContains($query, 'username', $search, 'or');
                    SqlLike::whereContains($query, 'email', $search, 'or');
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
            'totalPengguna' => User::count(),
        ]);
    }

    /**
     * Tampilkan formulir tambah pengguna.
     */
    public function create(): View
    {
        return view('admin.users.create', [
            'roles' => UserRole::cases(),
            'defaultRole' => UserRole::Pengawas->value,
        ]);
    }

    /**
     * Simpan akun baru yang langsung berstatus aktif.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        User::create([
            'name' => $request->validated('name'),
            'username' => $request->validated('username'),
            'email' => $request->validated('email'),
            'password' => Hash::make($request->validated('password')),
            'role' => $request->validated('role'),
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('status', __('messages.flash.user_created'));
    }

    /**
     * Tampilkan formulir edit dengan data akun yang dipilih.
     */
    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user,
            'roles' => UserRole::cases(),
            'defaultRole' => $user->role->value,
        ]);
    }

    /**
     * Perbarui data akun tanpa mengubah kata sandi dan status aktif.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        $roleBaru = (string) $request->validated('role');

        $hasil = DB::transaction(function () use ($request, $user, $actor, $roleBaru): string {
            // Kunci semua Admin aktif dengan urutan tetap agar penurunan peran paralel tidak menyisakan nol Admin aktif.
            $adminAktif = User::query()
                ->where('role', UserRole::Admin->value)
                ->where('is_active', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $target = User::query()
                ->whereKey($user->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($target->is($actor) && $roleBaru !== UserRole::Admin->value) {
                return 'peran-sendiri';
            }

            if ($target->role === UserRole::Admin && $target->is_active && $roleBaru !== UserRole::Admin->value && $adminAktif->count() <= 1) {
                return 'admin-terakhir';
            }

            $roleBerubah = $target->role->value !== $roleBaru;

            $atribut = [
                'name' => $request->validated('name'),
                'username' => $request->validated('username'),
                'email' => $request->validated('email'),
                'role' => $roleBaru,
            ];

            if ($roleBerubah) {
                // Gunakan forceFill karena remember_token tidak termasuk fillable demi menjaga keamanan mass-assignment.
                $atribut['active_session_id'] = null;
                $atribut['remember_token'] = null;
            }

            $target->forceFill($atribut)->save();

            return 'berhasil';
        });

        if ($hasil === 'peran-sendiri') {
            return redirect()
                ->route('admin.users.index')
                ->withErrors(['role' => __('messages.error.cannot_change_own_role')]);
        }

        if ($hasil === 'admin-terakhir') {
            return redirect()
                ->route('admin.users.index')
                ->with('error', __('messages.flash.user_last_admin_error'));
        }

        return redirect()
            ->route('admin.users.index')
            ->with('status', __('messages.flash.user_updated'));
    }

    /**
     * Mulai reset kata sandi pengguna lain (Admin saja).
     * Pengguna target wajib mengganti kata sandi saat login berikutnya
     * selama 30 menit; lewat itu flag kedaluwarsa sendiri.
     */
    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();

        $hasil = DB::transaction(function () use ($actor, $user): array {
            $target = User::query()
                ->whereKey($user->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($target->is($actor)) {
                return ['status' => 'akun-sendiri'];
            }

            // Buat kata sandi sementara 12 karakter agar pemilik akun yang lupa sandi
            // tetap bisa login dalam 30 menit dan mencabut sesi/cookie lama sekaligus.
            $kataSandiSementara = Str::random(12);

            $target->forceFill([
                'password' => $kataSandiSementara,
                'password_reset_started_at' => now(),
                'active_session_id' => null,
                'remember_token' => null,
            ])->save();

            $identitas = $target->username
                ? "{$target->name} (@{$target->username})"
                : "{$target->name} ({$target->email})";

            return [
                'status' => 'berhasil',
                'nama' => $identitas,
                'password' => $kataSandiSementara,
            ];
        });

        if ($hasil['status'] === 'akun-sendiri') {
            return redirect()
                ->route('admin.users.index')
                ->with('error', __('messages.flash.user_cannot_reset_self'));
        }

        return redirect()
            ->route('admin.users.index')
            ->with('status', __('messages.flash.user_password_reset_started', ['nama' => $hasil['nama']]))
            ->with('password_reset_info', [
                'nama' => $hasil['nama'],
                'password' => $hasil['password'],
            ]);
    }

    /**
     * Aktifkan atau nonaktifkan akun tanpa menghapus data pengguna.
     */
    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();

        $hasil = DB::transaction(function () use ($actor, $user): string {
            // Kunci semua Admin aktif dengan urutan tetap agar jumlah Admin aktif
            // tetap konsisten ketika ada dua permintaan status secara bersamaan.
            $adminAktif = User::query()
                ->where('role', UserRole::Admin->value)
                ->where('is_active', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            // Kunci baris target sebelum mengubah statusnya agar nilainya tidak berubah di tengah proses.
            $target = User::query()
                ->whereKey($user->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($target->is_active && $target->is($actor)) {
                return 'akun-sendiri';
            }

            if ($target->is_active && $target->role === UserRole::Admin && $adminAktif->count() <= 1) {
                return 'admin-terakhir';
            }

            $aktifBaru = ! $target->is_active;
            $atribut = ['is_active' => $aktifBaru];

            if (! $aktifBaru) {
                // Gunakan forceFill agar remember_token ikut terhapus meski tidak ada di fillable.
                $atribut['active_session_id'] = null;
                $atribut['remember_token'] = null;
            }

            $target->forceFill($atribut)->save();

            return 'berhasil';
        });

        if ($hasil === 'akun-sendiri') {
            return redirect()
                ->route('admin.users.index')
                ->with('error', __('messages.flash.user_cannot_disable_self'));
        }

        if ($hasil === 'admin-terakhir') {
            return redirect()
                ->route('admin.users.index')
                ->with('error', __('messages.flash.user_last_admin_error'));
        }

        return redirect()
            ->route('admin.users.index')
            ->with('status', __('messages.flash.user_status_updated'));
    }
}
