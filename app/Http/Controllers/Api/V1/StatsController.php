<?php // app/Http/Controllers/Api/V1/StatsController.php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Ecoparque;
use App\Services\Ecoparques\EcoparqueService;
use Illuminate\Http\Request;

class StatsController extends Controller
{
    public function __construct(private EcoparqueService $svc){}

    public function series(Request $r, Ecoparque $ecoparque){
        $data=$r->validate([
            'from'=>'nullable|date','to'=>'nullable|date',
            'granularity'=>'nullable|in:hour,day,month,year'
        ]);
        return $this->svc->stats($ecoparque,$data);
    }

    public function disponibilidad(Request $r, Ecoparque $ecoparque){
        $data=$r->validate(['fecha'=>'required|date']);
        return $this->svc->disponibilidadPorFecha($ecoparque,$data['fecha']);
    }
}
