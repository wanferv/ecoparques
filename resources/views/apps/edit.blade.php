@extends('layouts.tabler')
@section('title','Editar aplicación')
@section('content')
<div class="container-xl">
  <div class="card">
    <div class="card-header"><h3 class="card-title">Editar {{ $app->nombre }}</h3></div>
    <div class="card-body">
      <form method="POST" action="{{ route('apps.update',$app) }}">
        @method('PUT')
        @include('apps._form', ['app'=>$app])
      </form>
    </div>
  </div>
</div>
@endsection
