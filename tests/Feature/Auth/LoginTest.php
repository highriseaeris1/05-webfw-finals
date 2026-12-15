<?php

namespace Tests\Feature\Auth;

use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Halaman login memakai @vite; matikan Vite agar pengujian tidak membutuhkan hasil build.
        $this->withoutVite();
    }

    public function test_halaman_login_dapat_ditampilkan(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk panel staf');
    }

    public function test_halaman_publik_tetap_dapat_diakses_tanpa_login(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_admin_dapat_login_menggunakan_email(): void
    {
        $user = User::factory()->admin()->create([
            'email' => 'admin@contoh.id',
            'username' => 'admin.tu',
        ]);

        $response = $this->post('/login', [
            'identifier' => 'admin@contoh.id',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_pengawas_dapat_login_menggunakan_username(): void
    {
        $user = User::factory()->pengawas()->create([
            'email' => 'pengawas@contoh.id',
            'username' => 'pengawas',
        ]);

        $response = $this->post('/login', [
            'identifier' => 'pengawas',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('pengawas.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_dapat_login_menggunakan_username(): void
    {
        $user = User::factory()->admin()->create([
            'email' => 'admin.tu@contoh.id',
            'username' => 'admin.tu',
        ]);

        $response = $this->post('/login', [
            'identifier' => 'admin.tu',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_pengawas_dapat_login_menggunakan_email(): void
    {
        $user = User::factory()->pengawas()->create([
            'email' => 'pengawas@contoh.id',
            'username' => 'pengawas.fasilkom',
        ]);

        $response = $this->post('/login', [
            'identifier' => 'pengawas@contoh.id',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('pengawas.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_akun_nonaktif_tidak_dapat_login_menggunakan_username(): void
    {
        User::factory()->pengawas()->inactive()->create([
            'email' => 'nonaktif@contoh.id',
            'username' => 'nonaktif.user',
        ]);

        $response = $this->from('/login')->post('/login', [
            'identifier' => 'nonaktif.user',
            'password' => 'password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('auth');
        $this->assertGuest();
    }

    public function test_email_domain_lokal_tetap_dapat_digunakan_untuk_login(): void
    {
        $user = User::factory()->admin()->create([
            'email' => 'admin@localhost',
            'username' => 'admin.lokal',
        ]);

        $this->post('/login', [
            'identifier' => 'admin@localhost',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_username_yang_mirip_email_tetap_dapat_digunakan_untuk_login(): void
    {
        $user = User::factory()->pengawas()->create([
            'email' => 'pengawas.lain@contoh.id',
            'username' => 'pengawas@contoh.id',
        ]);

        $this->post('/login', [
            'identifier' => 'pengawas@contoh.id',
            'password' => 'password',
        ])->assertRedirect(route('pengawas.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_identifier_dengan_spasi_di_awal_dan_akhir_tetap_dapat_login(): void
    {
        $user = User::factory()->pengawas()->create([
            'email' => 'spasi@contoh.id',
            'username' => 'spasi.user',
        ]);

        $this->post('/login', [
            'identifier' => '  spasi.user  ',
            'password' => 'password',
        ])->assertRedirect(route('pengawas.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_akun_nonaktif_tidak_dapat_login(): void
    {
        User::factory()->admin()->inactive()->create([
            'email' => 'nonaktif@contoh.id',
            'username' => 'nonaktif',
        ]);

        $response = $this->from('/login')->post('/login', [
            'identifier' => 'nonaktif@contoh.id',
            'password' => 'password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('auth');
        $this->assertGuest();
    }

    public function test_role_di_luar_admin_dan_pengawas_ditolak(): void
    {
        $user = User::factory()->create([
            'email' => 'pengguna@contoh.id',
            'username' => 'pengguna',
        ]);

        // Simulasikan role lama atau role baru yang belum diizinkan tanpa mengubah enum.
        DB::table('users')->where('id', $user->id)->update(['role' => 'pengguna']);

        $response = $this->from('/login')->post('/login', [
            'identifier' => 'pengguna@contoh.id',
            'password' => 'password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('auth');
        $this->assertGuest();
    }

    public function test_password_salah_ditolak(): void
    {
        User::factory()->create([
            'email' => 'admin@contoh.id',
            'username' => 'admin.tu',
        ]);

        $response = $this->from('/login')->post('/login', [
            'identifier' => 'admin@contoh.id',
            'password' => 'kata-sandi-salah',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('auth');
        $this->assertGuest();
    }

    public function test_data_login_wajib_diisi(): void
    {
        $response = $this->from('/login')->post('/login', [
            'identifier' => '',
            'password' => '',
        ]);

        $response->assertSessionHasErrors(['identifier', 'password']);
        $this->assertGuest();
    }

    public function test_session_diregenerasi_setelah_login_berhasil(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@contoh.id',
            'username' => 'admin.tu',
        ]);

        $this->get('/login');
        $sessionIdSebelumLogin = session()->getId();

        $this->post('/login', [
            'identifier' => 'admin@contoh.id',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertNotSame($sessionIdSebelumLogin, session()->getId());
    }

    public function test_pengguna_yang_sudah_login_diarahkan_dari_halaman_login(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/login')
            ->assertRedirect(route('pengawas.dashboard'));
    }

    public function test_tamu_diarahkan_ke_halaman_login_saat_membuka_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_tombol_keluar_tersedia_di_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('pengawas.dashboard'))
            ->assertOk()
            ->assertSee('Keluar');
    }

    public function test_pengguna_dapat_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status', 'Anda telah keluar.');

        $this->assertGuest();
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_tamu_diarahkan_ke_login_saat_mencoba_logout(): void
    {
        $this->post('/logout')->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_setelah_logout_tidak_dapat_membuka_halaman_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_login_dibatasi_setelah_lima_percobaan_gagal(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'identifier' => 'tidak-ada@example.com',
                'password' => 'salah',
            ]);
        }

        $this->post('/login', [
            'identifier' => 'tidak-ada@example.com',
            'password' => 'salah',
        ])->assertStatus(429);
    }

    public function test_login_terkunci_setelah_lima_percobaan_gagal_per_akun(): void
    {
        // Uji kunci akun langsung pada Form Request agar throttle rute per IP
        // (429 pada percobaan keenam) tidak menutupi perilaku kunci per akun.
        RateLimiter::clear('login');
        $user = User::factory()->admin()->create([
            'email' => 'terkunci@contoh.id',
            'username' => 'terkunci',
        ]);
        unset($user);

        for ($i = 0; $i < 5; $i++) {
            $request = LoginRequest::create('/login', 'POST', [
                'identifier' => 'terkunci',
                'password' => 'salah-'.$i,
            ]);
            $request->setUserResolver(fn () => null);

            try {
                $request->authenticate();
                $this->fail('Percobaan gagal ke-'.($i + 1).' seharusnya ditolak.');
            } catch (ValidationException $exception) {
                $this->assertArrayHasKey('auth', $exception->errors());
            }
        }

        $this->assertGuest();

        // Percobaan keenam ditolak kunci akun walau kata sandinya benar.
        $request = LoginRequest::create('/login', 'POST', [
            'identifier' => 'terkunci',
            'password' => 'password',
        ]);
        $request->setUserResolver(fn () => null);

        try {
            $request->authenticate();
            $this->fail('Akun terkunci seharusnya menolak kata sandi yang benar.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('Terlalu banyak percobaan', $exception->errors()['auth'][0]);
        }

        $this->assertGuest();
    }

    public function test_login_berhasil_membersihkan_hit_percobaan_gagal(): void
    {
        $user = User::factory()->admin()->create([
            'email' => 'bersih@contoh.id',
            'username' => 'bersih',
        ]);

        for ($i = 0; $i < 3; $i++) {
            $this->post('/login', [
                'identifier' => 'bersih',
                'password' => 'salah-'.$i,
            ])->assertSessionHasErrors('auth');
        }

        $this->post('/login', [
            'identifier' => 'bersih',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_berhasil_tetap_autentik_saat_membuka_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'stay-admin@contoh.id',
            'username' => 'stay.admin',
        ]);

        $this->post('/login', [
            'identifier' => 'stay.admin',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->app['auth']->forgetGuards();

        $this->get(route('admin.dashboard'))
            ->assertOk();

        $this->assertAuthenticatedAs($admin);
        $this->assertNotNull($admin->refresh()->active_session_id);
    }

    public function test_satu_sesi_aktif_menggusur_sesi_lama_dan_menampilkan_popup(): void
    {
        $user = User::factory()->pengawas()->create([
            'email' => 'tunggal@contoh.id',
            'username' => 'tunggal',
        ]);

        // Masuk pada perangkat pertama.
        $this->post('/login', [
            'identifier' => 'tunggal',
            'password' => 'password',
        ])->assertRedirect(route('pengawas.dashboard'));

        $this->get(route('pengawas.dashboard'))->assertOk();

        // Simulasikan perangkat kedua berhasil login dan menggantikan active_session_id di database.
        User::query()
            ->whereKey($user->getKey())
            ->update(['active_session_id' => 'sesi-perangkat-baru-001']);

        // Kosongkan cache user guard in-memory agar request HTTP baru membaca ulang data user dari database.
        $this->app['auth']->forgetGuards();

        // Permintaan berikutnya dari perangkat pertama dilempar ke login dengan popup pemberitahuan.
        $response = $this->get(route('pengawas.dashboard'));

        $response->assertRedirect(route('login'))
            ->assertSessionHas('session_replaced', __('messages.error.auth_session_replaced'));

        $this->assertGuest();

        $this->followingRedirects()
            ->from('/pengawas/dashboard')
            ->get(route('login'))
            ->assertOk();

        $this->withSession(['session_replaced' => __('messages.error.auth_session_replaced')])
            ->get(route('login'))
            ->assertOk()
            ->assertSee('id="session-replaced-dialog"', false)
            ->assertSee('data-auto-open="true"', false)
            ->assertSee(__('messages.error.auth_session_replaced'));
    }

    public function test_remember_me_mengatur_masa_berlaku_cookie_tujuh_hari_dan_hapus_tanpa_centang(): void
    {
        $user = User::factory()->admin()->create([
            'email' => 'ingat7@contoh.id',
            'username' => 'ingat7',
        ]);

        $response = $this->post('/login', [
            'identifier' => 'ingat7',
            'password' => 'password',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('admin.dashboard'));

        $recallerName = auth()->guard('web')->getRecallerName();
        $cookie = collect($response->headers->getCookies())
            ->first(fn ($item) => $item->getName() === $recallerName);

        $this->assertNotNull($cookie);
        $this->assertGreaterThan(time() + (6 * 86400), $cookie->getExpiresTime());
        $this->assertLessThanOrEqual(time() + (8 * 86400), $cookie->getExpiresTime());

        $user->refresh();
        $this->assertNotEmpty($user->remember_token);

        // Logout lalu login tanpa remember harus menghapus remember_token lama di database.
        $this->post('/logout')->assertRedirect(route('login'));

        $this->post('/login', [
            'identifier' => 'ingat7',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertNull($user->refresh()->remember_token);
    }

    public function test_halaman_login_menampilkan_info_daftar_akun_dan_lupa_sandi_khusus_admin(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Khusus Admin, Tata Usaha, dan Pengawas Fasilkom UNSIKA.')
            ->assertSee('Daftar akun')
            ->assertSee('Lupa kata sandi?')
            ->assertSee('Mau membuat akun?')
            ->assertSee('Kembali ke login')
            ->assertDontSee('Tetap masuk di perangkat ini');

        $this->get('/login?bantuan=daftar')
            ->assertOk()
            ->assertSee('Mau membuat akun?')
            ->assertSee('Pendaftaran akun baru hanya dapat dilakukan oleh Admin.');

        $this->get('/login?bantuan=lupa')
            ->assertOk()
            ->assertSee('Hubungi Admin Tata Usaha Fasilkom UNSIKA untuk meminta reset kata sandi.')
            ->assertSee('kata sandi sementara');

        $this->withSession(['locale' => 'en'])
            ->get('/login')
            ->assertOk()
            ->assertSee('For Fasilkom Admins, Administration Office, and Supervisors only.')
            ->assertSee('Register account')
            ->assertSee('Forgot password?')
            ->assertSee('Want to create an account?')
            ->assertSee('Follow these steps:')
            ->assertSee('Back to sign in');
    }
}
