<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

trait Auditable
{
    public static function bootAuditable()
    {
        static::created(function ($model) {
            self::auditModel('create', $model, $model->getAttributes(), null);
        });

        static::updated(function ($model) {
            self::auditModel('update', $model, $model->getChanges(), $model->getOriginal());
        });

        static::deleted(function ($model) {
            self::auditModel('delete', $model, null, $model->getOriginal());
        });
    }

    protected static function auditModel(string $action, $model, $changes = null, $original = null): void
    {
        $user = Auth::user();
        $cid = app()->has('audit.correlation_id') ? app('audit.correlation_id') : (string) Str::uuid();

        $mask = config('audit.masked_fields', []);
        $clean = function ($arr) use ($mask) {
            if (!is_array($arr)) return $arr;
            foreach ($mask as $f) if (isset($arr[$f])) $arr[$f] = '***';
            return $arr;
        };

        AuditLog::create([
            'id'             => (string) Str::uuid(),
            'correlation_id' => $cid,
            'channel'        => 'db',
            'service'        => class_basename($model),
            'operation'      => $action,
            'action'         => $action,
            'user_id'        => optional($user)->id,
            'username'       => optional($user)->email,
            'roles'          => optional($user)->getRoleNames()?->implode(','),
            'client_ip'      => request()?->ip(),
            'user_agent'     => substr((string)request()?->userAgent(), 0, 255),

            'subject_type'   => $model->getMorphClass(),
            'subject_id'     => $model->getKey(),

            'changes'        => [
                'new'      => $clean($changes),
                'original' => $clean($original),
            ],

            'success'        => true,
            'status_code'    => 'OK',
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);
    }
}
