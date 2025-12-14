<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditLogController extends Controller
{
    public function index(Request $r)
    {
        $q = AuditLog::query();

        // Filtros
        $q->when($r->filled('channel'),       fn($x)=>$x->where('channel', $r->channel));
        $q->when($r->filled('service'),       fn($x)=>$x->where('service', 'like', '%'.$r->service.'%'));
        $q->when($r->filled('operation'),     fn($x)=>$x->where('operation','like','%'.$r->operation.'%'));
        $q->when($r->filled('action'),        fn($x)=>$x->where('action',$r->action));
        $q->when($r->filled('success'),       fn($x)=>$x->where('success', (int)$r->success));
        $q->when($r->filled('user_id'),       fn($x)=>$x->where('user_id',$r->user_id));
        $q->when($r->filled('username'),      fn($x)=>$x->where('username','like','%'.$r->username.'%'));
        $q->when($r->filled('ip'),            fn($x)=>$x->where('client_ip','like','%'.$r->ip.'%'));
        $q->when($r->filled('cid'),           fn($x)=>$x->where('correlation_id',$r->cid));
        $q->when($r->filled('date_from'),     fn($x)=>$x->where('created_at','>=',Carbon::parse($r->date_from)->startOfDay()));
        $q->when($r->filled('date_to'),       fn($x)=>$x->where('created_at','<=',Carbon::parse($r->date_to)->endOfDay()));
        $q->when($r->filled('text'), function($x) use($r){
            $s = '%'.$r->text.'%';
            $x->where(function($w) use($s){
                $w->where('service','like',$s)
                  ->orWhere('operation','like',$s)
                  ->orWhere('route','like',$s)
                  ->orWhere('roles','like',$s)
                  ->orWhere('error','like',$s)
                  ->orWhere('username','like',$s)
                  ->orWhere('correlation_id','like',$s);
            });
        });

        // Orden y paginación
        $sort = in_array($r->get('sort'), ['created_at','duration_ms','service','operation','status_code']) ? $r->get('sort') : 'created_at';
        $dir  = $r->get('dir') === 'asc' ? 'asc' : 'desc';
        $per  = min(max((int)$r->get('per_page', 20), 5), 100);

        $data = $q->orderBy($sort, $dir)
                  ->paginate($per)
                  ->appends($r->query());

        return response()->json($data);
    }

    public function show(string $id)
    {
        $log = AuditLog::findOrFail($id);
        $siblings = AuditLog::where('correlation_id', $log->correlation_id)
                    ->orderBy('created_at')->get(['id','channel','service','operation','action','success','created_at']);
        return response()->json([
            'log' => $log,
            'correlation' => [
                'correlation_id' => $log->correlation_id,
                'events' => $siblings,
            ]
        ]);
    }

    public function byCorrelation(string $cid)
    {
        $rows = AuditLog::where('correlation_id', $cid)
            ->orderBy('created_at')
            ->get();
        return response()->json($rows);
    }

    public function meta(Request $r)
    {
        $base = AuditLog::query();
        if ($r->filled('date_from')) $base->where('created_at','>=',Carbon::parse($r->date_from)->startOfDay());
        if ($r->filled('date_to'))   $base->where('created_at','<=',Carbon::parse($r->date_to)->endOfDay());

        return response()->json([
            'channels'  => $base->clone()->select('channel')->distinct()->pluck('channel'),
            'services'  => $base->clone()->select('service')->whereNotNull('service')->distinct()->orderBy('service')->pluck('service'),
            'operations'=> $base->clone()->select('operation')->whereNotNull('operation')->distinct()->orderBy('operation')->pluck('operation'),
        ]);
    }

    public function stats(Request $r)
    {
        $winFrom = $r->filled('date_from') ? Carbon::parse($r->date_from)->startOfDay() : now()->subDays(7);
        $winTo   = $r->filled('date_to')   ? Carbon::parse($r->date_to)->endOfDay()   : now();

        $base = AuditLog::whereBetween('created_at', [$winFrom,$winTo]);

        $tot   = (clone $base)->count();
        $ok    = (clone $base)->where('success',1)->count();
        $fail  = $tot - $ok;

        $byChannel = (clone $base)->select('channel', DB::raw('count(*) as c'))
                        ->groupBy('channel')->orderByDesc('c')->get();
        $topSvc = (clone $base)->select('service', DB::raw('count(*) as c'))
                        ->whereNotNull('service')->groupBy('service')->orderByDesc('c')->limit(10)->get();

        $p95 = (clone $base)->orderBy('duration_ms')->pluck('duration_ms');
        $p95v = $p95->isEmpty() ? 0 : $p95[(int) floor($p95->count()*0.95) - 1] ?? $p95->last();

        return response()->json([
            'window'     => [$winFrom, $winTo],
            'total'      => $tot,
            'success'    => $ok,
            'failed'     => $fail,
            'successRate'=> $tot ? round($ok*100/$tot,2) : 0,
            'p95_ms'     => (int) $p95v,
            'byChannel'  => $byChannel,
            'topServices'=> $topSvc,
        ]);
    }

    public function exportCsv(Request $r): StreamedResponse
    {
        $filename = 'auditoria_'.now()->format('Ymd_His').'.csv';
        $query = AuditLog::query();

        // mismos filtros que index()
        foreach (['channel','service','operation','action','success','user_id','username','cid','ip','date_from','date_to','text'] as $f) {
            $r->merge([$f => $r->get($f)]); // no-op, solo lectura uniforme
        }
        if ($r->filled('channel'))   $query->where('channel',$r->channel);
        if ($r->filled('service'))   $query->where('service','like','%'.$r->service.'%');
        if ($r->filled('operation')) $query->where('operation','like','%'.$r->operation.'%');
        if ($r->filled('action'))    $query->where('action',$r->action);
        if ($r->filled('success'))   $query->where('success',(int)$r->success);
        if ($r->filled('user_id'))   $query->where('user_id',$r->user_id);
        if ($r->filled('username'))  $query->where('username','like','%'.$r->username.'%');
        if ($r->filled('ip'))        $query->where('client_ip','like','%'.$r->ip.'%');
        if ($r->filled('cid'))       $query->where('correlation_id',$r->cid);
        if ($r->filled('date_from')) $query->where('created_at','>=',Carbon::parse($r->date_from)->startOfDay());
        if ($r->filled('date_to'))   $query->where('created_at','<=',Carbon::parse($r->date_to)->endOfDay());
        if ($r->filled('text')) {
            $s = '%'.$r->text.'%';
            $query->where(function($w) use($s){
                $w->where('service','like',$s)->orWhere('operation','like',$s)
                  ->orWhere('route','like',$s)->orWhere('roles','like',$s)
                  ->orWhere('error','like',$s)->orWhere('username','like',$s)
                  ->orWhere('correlation_id','like',$s);
            });
        }

        $query->orderBy('created_at','desc')->limit(50000);

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        return response()->streamDownload(function() use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['created_at','channel','service','operation','action','success','status_code','duration_ms','user_id','username','client_ip','correlation_id','route','method']);
            $query->chunk(1000, function($rows) use ($out) {
                foreach ($rows as $r) {
                    fputcsv($out, [
                        $r->created_at, $r->channel, $r->service, $r->operation, $r->action,
                        $r->success ? '1':'0', $r->status_code, $r->duration_ms, $r->user_id, $r->username,
                        $r->client_ip, $r->correlation_id, $r->route, $r->method
                    ]);
                }
            });
            fclose($out);
        }, $filename, $headers);
    }
}
