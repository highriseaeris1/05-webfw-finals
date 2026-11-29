<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Throwable;

class AuditLogger
{
    /**
     * Catat aksi sensitif tanpa menyimpan nama, NIK, email, atau isi berkas.
     *
     * @param  array<string, mixed>  $metadata
     */
    public function catat(string $action, ?Model $subject = null, array $metadata = []): void
    {
        $request = request();

        if ($request === null) {
            return;
        }

        $userId = $request->user()?->getKey();

        if ($userId === null && $subject instanceof User) {
            $userId = $subject->getKey();
        }

        try {
            AuditLog::create([
                'user_id' => $userId,
                'action' => $action,
                'subject_type' => $subject?->getMorphClass(),
                'subject_id' => $subject?->getKey(),
                'metadata' => $metadata === [] ? null : $metadata,
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 255, ''),
                'created_at' => now(),
            ]);
        } catch (Throwable $exception) {
            // Kegagalan audit tidak boleh membatalkan aksi bisnis yang sudah selesai.
            report($exception);
        }
    }
}
