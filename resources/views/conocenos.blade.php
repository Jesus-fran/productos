@extends('index')
@section('contenido')
<div class="container">
    <br><br>
    <div class="row text-center">
        <div class="col-12 text-center gy-4">
            <h1 class="titulo-1 fw-bold">¿Quienes somos?</h1>
        </div>
    </div>

    <br>
    <div class="row font-contenido">
        <div class="col-md-12 offset-md-0 text-md-center text-lg-center text-sm-start">
            <div class="card border-0 border-start border-bottom">
                <div class="card-body">
                    <p>Somos una empresa en la que contamos con el conocimiento y experiencia para el desarrollo de software innovador,
                        esto ayuda a los clientes a resolver problemas comerciales, permitiendo fusionar la excelencia
                        en ingeniería, la innovación, la estrategia y la visión.</p>
                </div>
            </div>
        </div>
    </div>
    <br>
    <br>
    <div class="row">
        <div class="col sm-col-6 text-center">
            <h2 class="titulo-2">Nos importa</h2>
        </div>
    </div>
    <br>
    <br>
    <div class="row font-contenido justify-content-center gy-4">
        <div class="col-6 col-md-auto text-center">
            <div class="row">
                <i class="ph-fill ph-hand-heart brand"></i>
                <br>
                <div class="col">
                    <h4>Honestidad</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-auto text-center">
            <div class="row">
                <i class="ph-fill ph-medal brand"></i>
                <br><br>
                <div class="col">
                    <h4>Calidad</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-auto text-center">
            <div class="row">
                <i class="ph-fill ph-smiley brand"></i>
                <br><br>
                <div class="col">
                    <h4>Servicio al cliente</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-auto text-center">
            <div class="row">
                <i class="ph-fill ph-users-three brand"></i>
                <br><br>
                <div class="col">
                    <h4>Trabajo en equipo</h4>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-auto text-center">
            <div class="row">
                <i class="ph-fill ph-head-circuit brand"></i>
                <br><br>
                <div class="col">
                    <h4 class="">Innovación</h4>
                </div>
            </div>
        </div>
    </div>
</div>
<br><br>
<script>
    document.title = "EcoTic | Conócenos";
</script>
@endsection