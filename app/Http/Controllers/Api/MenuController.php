<?php

// app/Http/Controllers/Api/MenuController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Services\MenuService;

class MenuController extends Controller
{
    protected $menuService;

    public function __construct(MenuService $menuService)
    {
        $this->menuService = $menuService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $final_menus = $this->menuService->getMenuForUser();
        
        // Añade title=label y garantiza children=[] para la respuesta JSON
        $final_menus = array_map(function ($item) {
            $item['title'] = $item['label'];
            if (!isset($item['children'])) {
                $item['children'] = [];
            } else {
                $item['children'] = array_map(function ($child) {
                    $child['title'] = $child['label'];
                    $child['children'] = [];
                    return $child;
                }, $item['children']);
            }
            return $item;
        }, $final_menus);

        return response()->json($final_menus);
    }
}