<?php
namespace App\Http\Controllers\Api\V1\Reservas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    public function index(Request $r){ return response()->json(['data'=>[], 'meta'=>['total'=>0]]); }
    
    public function store(Request $r){ return response()->json(['message'=>'creada'], 201); }

    public function show($id){ return response()->json(['id'=>$id]); }
    public function update(Request $r, $id){ return response()->json(['message'=>'actualizada']); }
    public function destroy($id){ return response()->json(['deleted'=>true]); }
    public function cancelar($id){ return response()->json(['message'=>'cancelada']); }
    public function confirmar($id){ return response()->json(['message'=>'confirmada']); }
}
