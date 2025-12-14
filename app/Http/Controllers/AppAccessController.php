<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\App;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AppAccessController extends Controller
{
    // ------- ROLES <-> APP -------

    private function normJsonArray(null|array|string $v, string $field): ?array
    {
        if (is_null($v) || $v === '') return null;
        if (is_array($v)) return $v;

        // viene como string -> debe ser JSON válido
        $decoded = json_decode($v, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            abort(422, "El campo {$field} debe ser un JSON válido de arreglo.");
        }
        return $decoded;
    }



    public function indexRoles(Request $r): JsonResponse
    {
        $r->validate(['app_id'=>['required','integer','exists:apps,id']]);
        $rows = DB::table('app_role')
            ->join('roles','roles.id','=','app_role.role_id')
            ->select('app_role.*','roles.name as role_name')
            ->where('app_role.app_id',$r->integer('app_id'))
            ->orderBy('roles.name')
            ->get();
        return response()->json($rows);
    }

    public function storeRole(Request $r)
    {
        $data = $r->validate([
            'app_id'  => ['required','integer','exists:apps,id'],
            'role_id' => ['required','integer','exists:roles,id',
                Rule::unique('app_role')->where(fn($q)=>$q->where('app_id',$r->app_id))
            ],
            'scopes'  => ['nullable'], // puede venir string JSON o array
        ], [], ['app_id'=>'aplicación','role_id'=>'rol','scopes'=>'scopes']);

        $scopes = $this->normJsonArray($data['scopes'] ?? null, 'scopes');

        $id = DB::table('app_role')->insertGetId([
            'app_id'     => $data['app_id'],
            'role_id'    => $data['role_id'],
            'scopes'     => $scopes ? json_encode($scopes, JSON_UNESCAPED_UNICODE) : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        \App\Models\AuditLog::create([
            'correlation_id' => (string) Str::uuid(),
            'channel' => 'admin',
            'service' => 'AppAccess',
            'operation' => 'storeRole',
            'action' => 'create',
            'user_id' => optional($r->user())->id,
            'username' => optional($r->user())->name,
            'client_ip' => $r->ip(),
            'route' => $r->path(),
            'method' => $r->method(),
            'success' => true,
            'changes' => [ 'role_id' => $data['role_id'], 'app_id' => $data['app_id'] ],
        ]);
        return response()->json(DB::table('app_role')->where('id',$id)->first(), 201);
    }

    public function updateRole(Request $r, int $id)
    {
        $data = $r->validate(['scopes'=>['nullable']], [], ['scopes'=>'scopes']);
        $scopes = $this->normJsonArray($data['scopes'] ?? null, 'scopes');

        $ok = DB::table('app_role')->where('id',$id)->update([
            'scopes'     => $scopes ? json_encode($scopes, JSON_UNESCAPED_UNICODE) : null,
            'updated_at' => now(),
        ]);
        abort_if(!$ok, 404, 'Relación no encontrada');
        \App\Models\AuditLog::create([
            'correlation_id' => (string) Str::uuid(),
            'channel' => 'admin',
            'service' => 'AppAccess',
            'operation' => 'updateRole',
            'action' => 'update',
            'user_id' => optional($r->user())->id,
            'username' => optional($r->user())->name,
            'client_ip' => $r->ip(),
            'route' => $r->path(),
            'method' => $r->method(),
            'success' => true,
            'changes' => [ 'role_id' => $id, 'scopes' => $scopes ],
        ]);
        return response()->json(DB::table('app_role')->where('id',$id)->first());
    }


    public function destroyRole(int $id): JsonResponse
    {
        DB::table('app_role')->where('id',$id)->delete();
        \App\Models\AuditLog::create([
            'correlation_id' => (string) Str::uuid(),
            'channel' => 'admin',
            'service' => 'AppAccess',
            'operation' => 'destroyRole',
            'action' => 'delete',
            'user_id' => optional(request()->user())->id,
            'username' => optional(request()->user())->name,
            'client_ip' => request()->ip(),
            'route' => request()->path(),
            'method' => request()->method(),
            'success' => true,
            'changes' => [ 'role_id' => $id ],
        ]);
        return response()->json(['eliminado'=>true]);
    }

    // ------- USERS <-> APP -------

    public function indexUsers(Request $r): JsonResponse
    {
        $r->validate(['app_id'=>['required','integer','exists:apps,id']]);
        $rows = DB::table('user_app')
            ->join('users','users.id','=','user_app.user_id')
            ->select('user_app.*','users.name as user_name','users.email as user_email')
            ->where('user_app.app_id',$r->integer('app_id'))
            ->orderBy('users.name')
            ->get();
        return response()->json($rows);
    }

   public function storeUser(Request $r)
    {
        $data = $r->validate([
            'app_id'     => ['required','integer','exists:apps,id'],
            'user_id'    => ['required','integer','exists:users,id',
                Rule::unique('user_app')->where(fn($q)=>$q->where('app_id',$r->app_id))
            ],
            'allowed'    => ['nullable','boolean'],
            'scopes'     => ['nullable'],
            'attrs'      => ['nullable'],
            'expires_at' => ['nullable','date'],
        ], [], ['app_id'=>'aplicación','user_id'=>'usuario','scopes'=>'scopes','attrs'=>'atributos','expires_at'=>'expiración']);

        $scopes = $this->normJsonArray($data['scopes'] ?? null, 'scopes');
        $attrs  = $this->normJsonArray($data['attrs']  ?? null, 'atributos');

        $id = DB::table('user_app')->insertGetId([
            'app_id'      => $data['app_id'],
            'user_id'     => $data['user_id'],
            'allowed'     => isset($data['allowed']) ? (int)$data['allowed'] : 1,
            'scopes'      => $scopes ? json_encode($scopes, JSON_UNESCAPED_UNICODE) : null,
            'attrs'       => $attrs  ? json_encode($attrs,  JSON_UNESCAPED_UNICODE) : null,
            'expires_at'  => $data['expires_at'] ?? null,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
        \App\Models\AuditLog::create([
            'correlation_id' => (string) Str::uuid(),
            'channel' => 'admin',
            'service' => 'AppAccess',
            'operation' => 'storeUser',
            'action' => 'create',
            'user_id' => optional($r->user())->id,
            'username' => optional($r->user())->name,
            'client_ip' => $r->ip(),
            'route' => $r->path(),
            'method' => $r->method(),
            'success' => true,
            'changes' => [ 'user_id' => $data['user_id'], 'app_id' => $data['app_id'] ],
        ]);
        return response()->json(DB::table('user_app')->where('id',$id)->first(), 201);
    }

    public function updateUser(Request $r, int $id)
    {
        $data = $r->validate([
            'allowed'    => ['nullable','boolean'],
            'scopes'     => ['nullable'],
            'attrs'      => ['nullable'],
            'expires_at' => ['nullable','date'],
        ], [], ['scopes'=>'scopes','attrs'=>'atributos','expires_at'=>'expiración']);

        $scopes = $this->normJsonArray($data['scopes'] ?? null, 'scopes');
        $attrs  = $this->normJsonArray($data['attrs']  ?? null, 'atributos');

        $ok = DB::table('user_app')->where('id',$id)->update([
            'allowed'    => array_key_exists('allowed',$data) ? (int)$data['allowed'] : DB::raw('allowed'),
            'scopes'     => array_key_exists('scopes',$data)  ? ($scopes ? json_encode($scopes, JSON_UNESCAPED_UNICODE) : null) : DB::raw('scopes'),
            'attrs'      => array_key_exists('attrs',$data)   ? ($attrs  ? json_encode($attrs,  JSON_UNESCAPED_UNICODE) : null) : DB::raw('attrs'),
            'expires_at' => $data['expires_at'] ?? DB::raw('expires_at'),
            'updated_at' => now(),
        ]);
        abort_if(!$ok, 404, 'Relación no encontrada');
        \App\Models\AuditLog::create([
            'correlation_id' => (string) Str::uuid(),
            'channel' => 'admin',
            'service' => 'AppAccess',
            'operation' => 'updateUser',
            'action' => 'update',
            'user_id' => optional($r->user())->id,
            'username' => optional($r->user())->name,
            'client_ip' => $r->ip(),
            'route' => $r->path(),
            'method' => $r->method(),
            'success' => true,
            'changes' => [ 'user_id' => $id, 'changes' => $data ],
        ]);
        return response()->json(DB::table('user_app')->where('id',$id)->first());
    }


    public function destroyUser(int $id): JsonResponse
    {
        DB::table('user_app')->where('id',$id)->delete();
        \App\Models\AuditLog::create([
            'correlation_id' => (string) Str::uuid(),
            'channel' => 'admin',
            'service' => 'AppAccess',
            'operation' => 'destroyUser',
            'action' => 'delete',
            'user_id' => optional(request()->user())->id,
            'username' => optional(request()->user())->name,
            'client_ip' => request()->ip(),
            'route' => request()->path(),
            'method' => request()->method(),
            'success' => true,
            'changes' => [ 'user_id' => $id ],
        ]);
        return response()->json(['eliminado'=>true]);
    }
}
