@extends('layouts.tabler')
@section('title','Nueva aplicación')
@section('content')
<div class="container-xl">
  <div class="card">
    <div class="card-header"><h3 class="card-title">Registrar aplicación</h3></div>
    <div class="card-body">
      <form method="POST" action="{{ route('apps.store') }}">
        @include('apps._form', ['app'=>new \App\Models\App()])
      </form>
    </div>
  </div>
</div>
@endsection
