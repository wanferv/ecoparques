<?php // app/Http/Controllers/Api/V1/HorarioController.php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Ecoparque;
use App\Models\HorarioIngreso;
use Illuminate\Http\Request;

class HorarioController extends Controller
{
    public function index(Ecoparque $ecoparque){
        return $ecoparque->horarios()->orderBy('horario')->get();
    }
    public function store(Request $r, Ecoparque $ecoparque){
        $data=$r->validate(['horario'=>'required|string|max:50','activo'=>'boolean','aforo'=>'required|integer|min:0']);
        $row=$ecoparque->horarios()->create($data);
        return $row;
    }
    public function update(Request $r, Ecoparque $ecoparque, HorarioIngreso $horario){
        abort_unless($horario->id_ecoparque==$ecoparque->id,404);
        $data=$r->validate(['horario'=>'sometimes|string|max:50','activo'=>'sometimes|boolean','aforo'=>'sometimes|integer|min:0']);
        $horario->update($data);
        return $horario->fresh();
    }
    public function destroy(Ecoparque $ecoparque, HorarioIngreso $horario){
        abort_unless($horario->id_ecoparque==$ecoparque->id,404);
        $horario->delete();
        return ['deleted'=>true];
    }

    public function show(Ecoparque $ecoparque, HorarioIngreso $horario){
        abort_unless($horario->id_ecoparque == $ecoparque->id, 404);
        return $horario;
    }
}
