<?php

namespace App\Http\Middleware;

use App\Services\AuditLogger;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditSensitiveAccess
{
    /**
     * Aksi yang perlu dicatat karena menyentuh data pribadi atau mengubah data penting.
     *
     * @var array<string, string>
     */
    private const ACTIONS = [
        'admin.permintaan.index' => 'permintaan.list',
        'admin.permintaan.berkas.show' => 'identitas.view',
        'admin.permintaan.berkas.identitas' => 'identitas.file',
        'admin.permintaan.berkas.selfie' => 'identitas.file',
        'admin.permintaan.setujui' => 'permintaan.setujui',
        'admin.permintaan.tolak' => 'permintaan.tolak',
        'admin.permintaan.diambil' => 'permintaan.diambil',
        'admin.users.index' => 'user.list',
        'admin.users.edit' => 'user.edit',
        'admin.users.store' => 'user.create',
        'admin.users.update' => 'user.update',
        'admin.users.toggle-status' => 'user.toggle',
        'admin.users.reset-password' => 'user.reset_password',
        'password.update' => 'password.update',
        'admin.barang.store' => 'barang.create',
        'admin.barang.update' => 'barang.update',
        'admin.barang.destroy' => 'barang.destroy',
        'admin.kategori.store' => 'kategori.create',
        'admin.kategori.update' => 'kategori.update',
        'admin.kategori.destroy' => 'kategori.destroy',
        'admin.umur-barang.index' => 'umur-barang.list',
        'admin.umur-barang.ajukan' => 'pemusnahan.ajukan',
        'admin.riwayat.index' => 'riwayat.list',
        'pengawas.riwayat.index' => 'riwayat.list',
        'pengawas.laporan.index' => 'laporan.list',
        'pengawas.pemusnahan.index' => 'pemusnahan.list',
        'pengawas.laporan.pdf' => 'laporan.pdf',
        'pengawas.laporan.excel' => 'laporan.excel',
        'pengawas.pemusnahan.setujui' => 'pemusnahan.setujui',
        'pengawas.pemusnahan.tolak' => 'pemusnahan.tolak',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $routeName = $request->route()?->getName();
        $action = $routeName === null ? null : (self::ACTIONS[$routeName] ?? null);

        // Redirect hanya dianggap berhasil bila request ini menaruh flash status baru.
        $flashBaru = (array) $request->session()->get('_flash.new', []);
        $berhasil = $response->isSuccessful() || in_array('status', $flashBaru, true);

        if ($action === null || ! $berhasil) {
            return $response;
        }

        $subject = null;

        foreach (['permintaan', 'user', 'usulan', 'barang', 'kategori'] as $parameter) {
            $candidate = $request->route($parameter);

            if ($candidate instanceof Model) {
                $subject = $candidate;
                break;
            }
        }

        $metadata = [
            'route' => $routeName,
            'method' => $request->method(),
        ];

        foreach (['tanggal_awal', 'tanggal_akhir'] as $key) {
            $value = $request->query($key);

            if (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) === 1) {
                $metadata[$key] = $value;
            }
        }

        app(AuditLogger::class)->catat($action, $subject, $metadata);

        return $response;
    }
}
