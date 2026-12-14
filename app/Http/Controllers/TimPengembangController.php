<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class TimPengembangController extends Controller
{
    /**
     * Daftar anggota tetap (nama dan NPM dari data proyek). Avatar dan tautan
     * GitHub diambil dinamis dari GitHub API agar ikut berubah saat pemilik
     * mengganti foto profil; nama tetap seperti yang tercatat di proyek.
     * Hasil di-cache 1 jam agar tidak memukul rate limit API.
     *
     * @var array<int, array{key: string, nama: string, npm: string, github: string}>
     */
    private array $anggota = [
        ['key' => 'atika', 'nama' => 'Atika', 'npm' => '2410631170013', 'github' => null],
        ['key' => 'ratu', 'nama' => 'Ratu', 'npm' => '2410631170044', 'github' => null],
        ['key' => 'ibnu', 'nama' => 'Ibnu', 'npm' => '2410631170075', 'github' => 'Noot002', 'avatar' => 'https://avatars.githubusercontent.com/u/186346433?s=96&v=4'],
        ['key' => 'dean', 'nama' => 'Deandra', 'npm' => '2410631170133', 'github' => 'Redwinter666', 'avatar' => 'https://avatars.githubusercontent.com/u/142370520?s=96&v=4'],
    ];

    /**
     * Ambil foto profil dinamis dari GitHub API untuk satu username.
     *
     * @return array{avatar: string, url: string}
     */
    private function profilGitHub(string $username, array $cadangan): array
    {
        $diminta = Cache::remember("tim-pengembang:{$username}", 3600, function () use ($username, $cadangan) {
            try {
                $respon = Http::timeout(4)
                    ->acceptJson()
                    ->withHeaders(['User-Agent' => 'lost-found-fasilkom'])
                    ->get("https://api.github.com/users/{$username}");

                $data = $respon->successful() ? $respon->json() : [];

                return [
                    'avatar' => (string) ($data['avatar_url'] ?? $cadangan['avatar']),
                    'url' => (string) ($data['html_url'] ?? $cadangan['url']),
                ];
            } catch (\Throwable $error) {
                return $cadangan;
            }
        });

        return $diminta;
    }

    /**
     * Halaman statis tim pengembang. Display name dan avatar pemelihara
     * diambil dinamis dari GitHub API (field name publik), bukan dari
     * username login, agar ikut berubah saat display name di GitHub diubah.
     * Hasil di-cache 1 jam agar tidak memukul rate limit API.
     *
     * @return array{name: string, avatar: string, url: string, login: string}
     */
    private function maintainer(): array
    {
        $diminta = Cache::remember('tim-pengembang:highriseaeris1', 3600, function () {
            try {
                $respon = Http::timeout(4)
                    ->acceptJson()
                    ->withHeaders(['User-Agent' => 'lost-found-fasilkom'])
                    ->get('https://api.github.com/users/highriseaeris1');

                $data = $respon->successful() ? $respon->json() : [];

                return [
                    'name' => trim((string) ($data['name'] ?? '')) ?: 'Nv',
                    'avatar' => (string) ($data['avatar_url'] ?? 'https://avatars.githubusercontent.com/u/289398232?s=96&v=4'),
                    'url' => (string) ($data['html_url'] ?? 'https://github.com/highriseaeris1'),
                    'login' => (string) ($data['login'] ?? 'highriseaeris1'),
                ];
            } catch (\Throwable $error) {
                return [
                    'name' => 'Nv',
                    'avatar' => 'https://avatars.githubusercontent.com/u/289398232?s=96&v=4',
                    'url' => 'https://github.com/highriseaeris1',
                    'login' => 'highriseaeris1',
                ];
            }
        });

        return $diminta;
    }

    public function index(): View
    {
        $members = collect($this->anggota)->map(function (array $member) {
            // Anggota tanpa GitHub (Atika dan Ratu, atas permintaan mereka)
            // tampil polos hanya dengan nama dan NPM, tanpa avatar dan tautan.
            if ($member['github'] === null) {
                return array_merge($member, ['avatar' => null, 'url' => null]);
            }

            $profil = $this->profilGitHub($member['github'], [
                'avatar' => 'https://avatars.githubusercontent.com/u/0?s=96&v=4',
                'url' => 'https://github.com/'.$member['github'],
            ]);

            return array_merge($member, $profil);
        })->all();

        return view('team.index', [
            'maintainer' => $this->maintainer(),
            'members' => $members,
        ]);
    }
}
