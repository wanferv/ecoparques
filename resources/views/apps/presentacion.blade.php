@extends('layouts.tabler')
@section('title','Mis Aplicaciones')

@section('content')
<style>
  body {
    background: url('{{ asset('images/fondoapps.png') }}') no-repeat center center fixed;
    background-size: cover;
    }
    .grid-modulos {
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(140px,1fr));
        gap:22px;
        place-items:center
    }
    .modulo {
        width:140px;
        height:140px;
        border-radius:50%;
        position:relative;
        display:flex;
        flex-direction:column;
        justify-content:center;
        align-items:center;
        background: radial-gradient(120px 120px at 50% 40%, #103cc8 0%, #0a58ff 60%, #0a7dff 100%);
        color:#fff;
        text-align:center;
        box-shadow:0 8px 24px rgba(0,0,0,.18);
        transition:transform .18s ease, box-shadow .18s ease;
        cursor:pointer
    }
    .modulo:hover {
        transform:translateY(-4px) scale(1.03);
        box-shadow:0 14px 32px rgba(0,0,0,.25)
    }
    .modulo .icono {
        width:64px;
        height:64px;
        border-radius:50%;
        background:#fff;
        display:grid;
        place-items:center;
        overflow:hidden;
        margin-bottom:8px
    }
    .modulo .icono img {
        width:60px;
        height:60px;
        object-fit:contain
    }
    .modulo .nombre {
        font-weight:700;
        font-size:.95rem;
        line-height:1.1;
        padding:0 8px
    }
</style>

<div class="container-xl text-center">
  <h2 class="mb-3 text-white">Modulos</h2>
  <div id="appsGrid" class="grid-modulos mx-auto"></div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(function(){
    const token = localStorage.getItem('api_token');
    if(!token){
        location.href = '/apilogin';
        return;
    }

    $.ajaxSetup({
        headers:{
            'Accept':'application/json',
            'Authorization':'Bearer ' + token
        }
    });

    $.get('/api/v1/my-apps').done(function(apps){
        let html = '';
        if(apps.length === 0){
            html = '<div class="text-muted">Sin módulos asignados.</div>';
        } else {
            apps.forEach(app=>{
                let iconHtml = '';
                if(app.icono){
                    if(app.icono.startsWith('ti ')){ 
                        // Es clase de Tabler Icon
                        iconHtml = `<i class="${app.icono}" style="font-size:34px;color:#0a6cff"></i>`;
                    } else if(app.icono.startsWith('http') || app.icono.startsWith('/')){
                        // Es URL de imagen
                        iconHtml = `<img src="${app.icono}" alt="icono">`;
                    } else {
                        // Valor inesperado, usa ícono por defecto
                        iconHtml = `<i class="ti ti-apps" style="font-size:34px;color:#0a6cff"></i>`;
                    }
                } else {
                    // Sin icono, usa por defecto
                    iconHtml = `<i class="ti ti-apps" style="font-size:34px;color:#0a6cff"></i>`;
                }

                html += `
                <a class="modulo" href="${app.url_base}" target="_blank">
                    <div class="icono">${iconHtml}</div>
                    <div class="nombre">${app.nombre}</div>
                </a>`;
            });
        }
        $('#appsGrid').html(html);
    }).fail(function(err){
        console.error(err);
        $('#appsGrid').html('<div class="text-danger">No se pudieron cargar las aplicaciones.</div>');
    });
});
</script>
@endsection
