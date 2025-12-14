<?php

namespace App\Jobs;

use App\Models\AuditLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class WriteAuditLog implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    public function __construct(public array $entry) {}

    public function handle(): void
    {
        // Obtén el último hash para encadenar (simple, global)
        $prev = DB::table('audit_logs')->orderByDesc('created_at')->orderByDesc('id')->value('row_hash');

        $payloadForHash = [
            'correlation_id' => $this->entry['correlation_id'] ?? null,
            'channel'        => $this->entry['channel'] ?? null,
            'service'        => $this->entry['service'] ?? null,
            'operation'      => $this->entry['operation'] ?? null,
            'action'         => $this->entry['action'] ?? null,
            'route'          => $this->entry['route'] ?? null,
            'method'         => $this->entry['method'] ?? null,
            'user_id'        => $this->entry['user_id'] ?? null,
            'client_ip'      => $this->entry['client_ip'] ?? null,
            'request_hash'   => $this->entry['request_hash'] ?? null,
            'success'        => $this->entry['success'] ?? null,
            'status_code'    => $this->entry['status_code'] ?? null,
            'duration_ms'    => $this->entry['duration_ms'] ?? null,
            'timestamp'      => now()->toIso8601String(),
        ];

        $rowHash = hash('sha256', json_encode($payloadForHash) . ($prev ?? ''));

        $this->entry['prev_hash'] = $prev;
        $this->entry['row_hash']  = $rowHash;

        AuditLog::query()->insert($this->entry);
    }
}
