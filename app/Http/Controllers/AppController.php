<?php

namespace App\Http\Controllers;

use App\Models\App;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\StoreAppRequest;
use App\Http\Requests\UpdateAppRequest;

class AppController extends Controller
{
    public function index(Request $request)
    {
        $apps = App::query()
            ->when($request->filled('q'), fn($q) =>
                $q->where(function($qq) use ($request){
                    $qq->where('nombre','like','%'.$request->q.'%')
                       ->orWhere('descripcion','like','%'.$request->q.'%');
                })
            )
            ->when($request->filled('visible'), fn($q) =>
                $q->where('visible', (bool)$request->boolean('visible'))
            )
            ->orderBy('orden_menu')
            ->orderBy('nombre')
            ->paginate($request->integer('per_page', 12))
            ->withQueryString();

        if ($request->is('api/*') || $request->wantsJson()) {
            return response()->json($apps);
        }
        return view('apps.index', ['apps' => $apps]);
    }

    public function show(Request $request, App $app): JsonResponse
    {
        return response()->json($app);
    }

    public function store(StoreAppRequest $request): JsonResponse
    {
        $data = $request->validated();
        if (isset($data['claims_static']) && is_string($data['claims_static'])) {
            $data['claims_static'] = json_decode($data['claims_static'], true);
        }
        $data['creado_por'] = $request->user()->id ?? null;

        $app = App::create($data);
        return response()->json($app, 201);
    }

    public function update(UpdateAppRequest $request, App $app): JsonResponse
    {
        $data = $request->validated();
        if (isset($data['claims_static']) && is_string($data['claims_static'])) {
            $data['claims_static'] = json_decode($data['claims_static'], true);
        }
        $data['actualizado_por'] = $request->user()->id ?? null;

        $app->update($data);
        return response()->json($app);
    }

    public function destroy(Request $request, App $app): JsonResponse
    {
        $app->delete();
        return response()->json(['deleted' => true]);
    }

    public function toggle(Request $request, App $app): JsonResponse
    {
        $app->update(['visible' => !$app->visible]);
        return response()->json($app);
    }
}
