<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>EcoTic | Inicio</title>
    <!-- CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.3/font/bootstrap-icons.css">
    <link
        rel="stylesheet"
        type="text/css"
        href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/fill/style.css" />
    <link rel="stylesheet" href="{{ asset('css/css.css') }}">
    <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk="
        crossorigin="anonymous"></script>


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Mulish&family=Open+Sans:wght@400;500&family=Roboto+Condensed:wght@400;700&display=swap"
        rel="stylesheet">


    <link rel="icon" type="image/jpg" href="{{ asset('favicon.ico') }}" />
    <link rel="stylesheet" href="{{ asset('css/hover-min.css') }}">
    <script src="{{ asset('js/js.js') }}"></script>


</head>

<body>


    @include('nav_foot.navbar')

    <div class="container-fluid">
        @section('contenido')
        <div class="row">

            <div id="carouselExampleCaptions" class="carousel slide carousel-fade no-padding" data-bs-touch="false"
                data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"
                        aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"
                        aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"
                        aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active" data-bs-interval="3000">
                        <!--
                            <video src="{{ asset('imagenes/banners/plantas.mp4') }}" class="d-none d-md-block w-100" style="height: 50%" autoplay muted></video>
                            <video src="{{ asset('imagenes/banners/plantas.mp4') }}" class="d-sm-block d-md-none w-100" style="height:40%" autoplay muted></video>  -->
                        <img src="{{ asset('imagenes/banners/campo-maiz2.jpg') }}" class="d-none d-md-block img-banner w-100" style="height: 90vh; object-fit: cover;"
                            alt="...">

                        <!-- Overlay oscuro -->
                        <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.4);"></div>

                        <div class="carousel-caption d-block translate-middle-y" style="bottom: auto; top: 30%;">
                            <h1 class="titulo-1 fw-bold text-light">Cosecha tus plantas en buena calidad</h1>
                            <br><br>
                            <a class="btn btn-action btn-exproductos hvr-wobble-horizontal" href="{{ route('producto') }}">Explorar
                                productos <i class="bi bi-arrow-right-short"></i></a>
                            <div class="d-none d-md-block w-100"></div>
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="3000">
                        <img src="{{ asset('imagenes/banners/hombre-en-maiz.jpeg') }}" class="d-none d-md-block img-banner w-100" style="height: 90vh; object-fit: cover;"
                            alt="...">
                        <img src="{{ asset('imagenes/banners/home2.webp') }}"
                            class="d-sm-block d-md-none w-100 banner-movil" alt="...">
                        <!-- Overlay oscuro -->
                        <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.4);"></div>
                        <div class="carousel-caption d-block translate-middle-y" style="bottom: auto; top: 60%;">
                            <h1 class="titulo-1 fw-bold text-light">Monitorea en tiempo real tus plantas</h1><br><br>
                            <a class="btn btn-action btn-exproductos hvr-wobble-horizontal" href="{{ route('producto') }}">Explorar
                                productos <i class="bi bi-arrow-right-short"></i></a>
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="3000">
                        <img src="{{ asset('imagenes/banners/dron-volando3.jpg') }}" class="d-none d-md-block img-banner w-100" style="height: 90vh; object-fit: cover;"
                            alt="...">
                        <img src="{{ asset('imagenes/banners/dron.jpg') }}"
                            class="d-sm-block d-md-none w-100 banner-movil" alt="...">

                        <!-- Overlay oscuro -->
                        <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.4);"></div>

                        <div class="carousel-caption d-block translate-middle-y" style="bottom: auto; top: 45%;">
                            <h1 class="titulo-1 fw-bold text-light">Usa nuestras tecnologías para cuidar tus cosechas</h1><br><br>
                            <a class="btn btn-action btn-exproductos hvr-wobble-horizontal" href="{{ route('producto') }}">Explorar
                                productos <i class="bi bi-arrow-right-short"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <br><br><br>
            <div class="row bg-light hvr-sink">
                <div class="col-md-12 col-sm-12 offset-md-0 text-center">
                    <div class="card border-0">
                        <div class="card-body">
                            <h4 class="titulo-1 fw-bold">EcoTic es una empresa dedicada a la innovación en la agricultura
                                mexicana
                                abriendo oportunidad al pequeño, mediano y gran productor a través de tecnologías del
                                desarrollo de software e IOT, con la finalidad de potencializar las utilidades y cada
                                unidad de producción.</h4>
                        </div>
                    </div>
                </div>
            </div>
            <br><br><br><br><br>

        </div>
        <div class="row no-padding align-items-center">
            <div class="col-md-6 col-sm-6 hvr-sink">
                <img src="{{ asset('imagenes/banners/arduino.webp') }}" class="img-fluid" alt=""
                    srcset="">
            </div>
            <div class="col-md-5 col-sm-6 align-self-center hvr-forward">
                <h5 class="titulo-1 fw-bold">Gestiona de manera eficiente tus cosechas</h5>
                <p class="font-contenido">Lleva el registro de cada cosecha en un único lugar con nuestra app.
                    Tendrás toda la información disponible y actualizada desde cualquier dispositivo con interfaz gráfica.</p>
                <br>
                <br>
                <br>
                <br>
                <h5 class="titulo-1 fw-bold ">La comodidad de consultar tus datos en tiempo real</h5>
                <p class="font-contenido">Con nuestra app accederás rápidamente a la información completa de cada cosecha gracias a sensores especiales.</p>
            </div>
            <div class="col-md-5 col-sm-6 hvr-forward">
                <h5 class="titulo-1 fw-bold">Aumenta tu productividad y seguridad</h5>
                <p class="font-contenido">El cuidado de las plantas es nuestro mayor interes, por eso utilizamos las mejores tecnologías IOT especialidas en monitorear el comportamiento, salud y necesidades de las plantas.</p>
            </div>
            <div class="col-md-6 col-sm-6 offset-md-1 hvr-bob">
                <img src="{{ asset('imagenes/banners/componentes.jpg') }}" class="img-fluid" alt=""
                    srcset="">
            </div>
        </div>
        <br><br><br><br>
        <div class="row banner1 align-items-center">
            <div class="col-12 hvr-sink">
                <br><br>
                <h2 class="titulo-1 fw-bold text-light">Explora nuestros productos realizados con éxito</h2>
                <br>
                <br>
                <a class="btn btn-action hvr-wobble-horizontal" href="{{ route('producto') }}" role="button">Explorar
                    productos&nbsp&nbsp<i class="bi bi-arrow-right-short"></i></a>
                <br>
            </div>
            <br><br>
        </div>
        <br><br><br><br>
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-sm-12 offset-md-0 text-center">
                    <div class="card border-0">
                        <div class="card-body">
                            <h4 class="titulo-1 fw-bold">Nos enfocamos en el desarrollo de software innovador y fiable para la agricultura, mediante el uso de
                                soluciones y tecnologías de
                                la
                                actualidad</h4>
                        </div>
                    </div>
                </div>
            </div>
            <br>
            <br>
            <br>
            <div class="row font-contenido">
                <div class="col-md-4 col-sm-12 offset-md-0">
                    <div class="card">
                        <div class="card-body">
                            <br>
                            <h5 class="titulo-2 text-center">Empleamos las siguientes tecnologías y lenguajes de programación</h5>
                            <br>
                            <br>
                            <ul>
                                <li>Laravel</li>
                                <li>Flutter</li>
                                <li>Firebase</li>
                                <li>Arduino</li>
                                <li>MySQL</li>
                                <li>Python</li>
                                <li>PHP</li>
                                <li>JavaScript</li>
                                <li>Arduino</li>
                                <li>Sensores IOT</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12 offset-md-0">
                    <div class="card">
                        <div class="card-body">
                            <br>
                            <h5 class="titulo-2 text-center">Soluciones</h5>
                            <br>
                            <br>
                            <ul>
                                <li>Mejorar el cuidado de las cosechas.</li>
                                <li>Monitoreo en tiempo real.</li>
                                <li>Generar más producción.</li>
                                <li>Comodidad y accesibilidad.</li>
                                <li>Generar reportes de salud de las cosechas.</li>
                                <li>Almacenamiento de datos de las cosechas en la nube</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12 offset-md-0">
                    <div class="card">
                        <div class="card-body">
                            <br>
                            <h5 class="titulo-2 text-center">Equipo de desarrollo</h5>
                            <br>
                            <br>
                            <ul>
                                <li>Expertos en diversas tecnologías.</li>
                                <li>Enfocados en dar soluciones.</li>
                                <li>Atención y soporte al cliente de manera inmediata.</li>
                                <br>
                                <br>
                                <br>
                                <br>
                                <br>
                                <br>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @show
    </div>

    <br>
    <br>

    @include('nav_foot.footer')

    <script src="{{ asset('js/js.js') }}"></script>

</body>
<!-- AL FINAL DEL <body>, después de todo tu HTML -->
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<script>
    Fancybox.bind('[data-fancybox="galeria"]', {
        Thumbs: {
            type: "modern"
        }
    });
</script>

</html>