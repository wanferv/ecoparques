<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AppSystem;
use Carbon\Carbon;

class UserAppsController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $now  = Carbon::now();

        $roleIds = $user->roles()->pluck('id');

        $byUser = AppSystem::query()
            ->select('apps.*')
            ->join('user_app','user_app.app_id','=','apps.id')
            ->where('user_app.user_id',$user->id)
            ->where('user_app.allowed',1)
            ->where(function($w) use ($now){
                $w->whereNull('user_app.expires_at')->orWhere('user_app.expires_at','>', $now);
            });

        $byRole = AppSystem::query()
            ->select('apps.*')
            ->join('app_role','app_role.app_id','=','apps.id')
            ->whereIn('app_role.role_id',$roleIds);

        $apps = $byUser->union($byRole)
            ->where('visible',1)
            ->orderBy('orden_menu')
            ->orderBy('nombre')
            ->get();

        return response()->json($apps);
    }
}
