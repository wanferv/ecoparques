@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Reportes de Gestión y Planeación</h1>
    <ul>
        <li><a href="{{ route('reportes-gestion-historico') }}">Histórico de Ocupación</a></li>
        <li><a href="{{ route('reportes-gestion-comparativo') }}">Comparativo Ecoparques</a></li>
    </ul>
</div>
@endsection