<?php // app/Http/Controllers/Api/V1/AforoController.php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Ecoparque;
use App\Models\AforoEspecificoDia;
use App\Models\AforoEspecificoDiaHorario;
use Illuminate\Http\Request;

class AforoController extends Controller
{
    public function dia(Request $r, Ecoparque $ecoparque){
        $data=$r->validate(['fecha'=>'required|date','aforo'=>'required|integer|min:0']);
        $row=AforoEspecificoDia::updateOrCreate(
            ['id_ecoparque'=>$ecoparque->id,'fecha'=>$data['fecha']],
            ['aforo'=>$data['aforo']]
        );
        return $row;
    }

    public function diaHorario(Request $r, Ecoparque $ecoparque){
        $data=$r->validate([
            'fecha'=>'required|date','id_horario'=>'required|integer|exists:eco_horarios_ingreso,id',
            'aforo'=>'required|integer|min:0'
        ]);
        $row=AforoEspecificoDiaHorario::updateOrCreate(
            ['id_ecoparque'=>$ecoparque->id,'id_horario'=>$data['id_horario'],'fecha'=>$data['fecha']],
            ['aforo'=>$data['aforo']]
        );
        return $row;
    }
}
