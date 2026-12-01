@extends('index')
@section('contenido')
<div class="row">
    <div id="carouselExampleIndicators" class="carousel slide carousel-fade no-padding" data-bs-ride="carousel" data-bs-touch="false">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                aria-label="Slide 2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active" data-bs-interval="5000">
                <img src="{{ asset('imagenes/carrusel/plantas-saludables.jpg') }}" class="d-none d-md-block img-banner w-100" style="height: 90vh; object-fit: cover;"
                    alt="...">
                <!-- Overlay oscuro -->
                <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.5);"></div>
                <div class="carousel-caption d-block translate-middle-y" style="bottom: auto; top: 30%;">
                    <h1 class="titulo-1 text-light  fw-bold">Sistema de riego automatizado</h1>
                    <p>Cuidados mediante tecnología</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('imagenes/carrusel/img2.jpg') }}" class="d-none d-md-block img-banner w-100" style="height: 90vh; object-fit: cover;"
                    alt="...">
                <!-- Overlay oscuro -->
                <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.5);"></div>
                <div class="carousel-caption d-block translate-middle-y" style="bottom: auto; top: 30%;">
                    <h1 class="titulo-1 text-light fw-bold">Sistema de riego automatizado</h1>
                    <p>Cuidado de las plantas.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container bg-light">
    <br><br><br>
    <div class="row">
        <div class="col-12 text-center gy-4">
            <h1 class="titulo-1 fw-bold">Sistema de riego automatizado implementado en varios casos</h1>
        </div>
    </div>
    <br><br>
    <div class="row">
        <div class="col-12 text-start">
            <h2 class="titulo-2">Herramientas tecnológicas.</h2>
        </div>
    </div>
    <br><br>
    <div class="container py-4">
        <div class="galeria-masonry">
            <a href="https://img.magnific.com/premium-photo/soil-moisture-sensor-vegetable-field_190086-17644.jpg" data-fancybox="galeria" data-caption="Sensor para medir la humedad" class="galeria-item">
                <img src="https://img.magnific.com/premium-photo/soil-moisture-sensor-vegetable-field_190086-17644.jpg" alt="Sensor para medir la humedad">
                <div class="galeria-overlay"><span>Sensor para medir la humedad</span></div>
            </a>
            <a href="{{ asset('imagenes/galeria/img21.jpg') }}" data-fancybox="galeria" data-caption="Minibomba para el fluido de agua" class="galeria-item">
                <img src="{{ asset('imagenes/galeria/img21.jpg') }}" alt="Minibomba para el fluido de agua">
                <div class="galeria-overlay"><span>Minibomba para el fluido de agua</span></div>
            </a>
            <a href="{{ asset('imagenes/galeria/img22.jpg') }}" data-fancybox="galeria" data-caption="Display Arduino para ver los datos" class="galeria-item">
                <img src="{{ asset('imagenes/galeria/img22.jpg') }}" alt="Display Arduino para ver los datos">
                <div class="galeria-overlay"><span>Display Arduino para ver los datos</span></div>
            </a>
            <a href="{{ asset('imagenes/galeria/img14.jpg') }}" data-fancybox="galeria" data-caption="Higrometro para pedir cantidad de agua" class="galeria-item">
                <img src="{{ asset('imagenes/galeria/img14.jpg') }}" alt="Higrometro para pedir cantidad de agua">
                <div class="galeria-overlay"><span>Higrometro para pedir cantidad de agua</span></div>
            </a>
            <a href="{{ asset('imagenes/galeria/img16.jpg') }}" data-fancybox="galeria" data-caption="Arduino midiendo la temperatura de una planta" class="galeria-item">
                <img src="{{ asset('imagenes/galeria/img16.jpg') }}" alt="Arduino midiendo la temperatura de una planta">
                <div class="galeria-overlay"><span>Arduino midiendo la temperatura de una planta</span></div>
            </a>
            <a href="{{ asset('imagenes/galeria/img17.png') }}" data-fancybox="galeria" data-caption="Arduino conectado a un tablero y sensor" class="galeria-item">
                <img src="{{ asset('imagenes/galeria/img17.png') }}" alt="Arduino conectado a un tablero y sensor">
                <div class="galeria-overlay"><span>Arduino conectado a un tablero y sensor</span></div>
            </a>
            <a href="https://img.magnific.com/premium-photo/farmer-standing-corn-field-examining-crop-harvest-care-concept_217236-13458.jpg" data-fancybox="galeria" data-caption="Se monitorean varias plantas desde la App" class="galeria-item">
                <img src="https://img.magnific.com/premium-photo/farmer-standing-corn-field-examining-crop-harvest-care-concept_217236-13458.jpg" alt="Se monitorean varias plantas desde la App">
                <div class="galeria-overlay"><span>Se monitorean varias plantas desde la App</span></div>
            </a>
            <a href="{{ asset('imagenes/galeria/img19.JPG') }}" data-fancybox="galeria" data-caption="Arduino y minibomba de agua" class="galeria-item">
                <img src="{{ asset('imagenes/galeria/img19.JPG') }}" alt="Arduino y minibomba de agua">
                <div class="galeria-overlay"><span>Arduino y minibomba de agua</span></div>
            </a>
        </div>
    </div>
    <br><br>
    <div class="row">
        <div class="col-12 text-start">
            <h2 class="titulo-2">Nuestro personal implementando el sistema. </h2>
        </div>
    </div>
    <br><br>
    <div class="container py-4">
        <div class="galeria-masonry">
            <a href="{{ asset('imagenes/galeria/img15.webp') }}" data-fancybox="galeria" data-caption="Personal revisando la app móvil" class="galeria-item">
                <img src="{{ asset('imagenes/galeria/img15.webp') }}" alt="Personal revisando la app móvil">
                <div class="galeria-overlay"><span>Personal revisando la app móvil</span></div>
            </a>
            <a href="{{ asset('imagenes/galeria/img3.jpg') }}" data-fancybox="galeria" data-caption="Personal instalando los sensores" class="galeria-item">
                <img src="{{ asset('imagenes/galeria/img3.jpg') }}" alt="Personal instalando los sensores">
                <div class="galeria-overlay"><span>Personal instalando los sensores</span></div>
            </a>
            <a href="{{ asset('imagenes/galeria/img15.jpg') }}" data-fancybox="galeria" data-caption="Personal haciendo mantenimiendo de harware" class="galeria-item">
                <img src="{{ asset('imagenes/galeria/img15.jpg') }}" alt="Personal haciendo mantenimiendo de harware">
                <div class="galeria-overlay"><span>Personal haciendo mantenimiendo de harware</span></div>
            </a>
        </div>
    </div>
    <br><br>
    <div class="row">
        <div class="col-12 text-start">
            <h2 class="titulo-2">Nuestros conductos de agua en distintos cultivos.</h2>
        </div>
    </div>
    <br><br>
    <div class="container py-4">
        <div class="galeria-masonry">
            <a href="https://img.magnific.com/premium-photo/monitoring-water-usage-efficiency-agricultural-generative-ai_1169648-134058.jpg" data-fancybox="galeria" data-caption="Mangeras de riego en muchas plantas" class="galeria-item">
                <img src="https://img.magnific.com/premium-photo/monitoring-water-usage-efficiency-agricultural-generative-ai_1169648-134058.jpg" alt="Mangeras de riego en muchas plantas">
                <div class="galeria-overlay"><span>Mangeras de riego en muchas plantas</span></div>
            </a>
            <a href="{{ asset('imagenes/galeria/img6.jpg') }}" data-fancybox="galeria" data-caption="Mangeras de riego" class="galeria-item">
                <img src="{{ asset('imagenes/galeria/img6.jpg') }}" alt="Mangeras de riego">
                <div class="galeria-overlay"><span>Mangeras de riego</span></div>
            </a>
            <a href="{{ asset('imagenes/galeria/img7.webp') }}" data-fancybox="galeria" data-caption="Mangueras de riego unidas entre si" class="galeria-item">
                <img src="{{ asset('imagenes/galeria/img7.webp') }}" alt="Mangueras de riego unidas entre si">
                <div class="galeria-overlay"><span>Mangueras de riego unidas entre si</span></div>
            </a>
            <a href="{{ asset('imagenes/galeria/img9.jpg') }}" data-fancybox="galeria" data-caption="Mangeras de riego" class="galeria-item">
                <img src="{{ asset('imagenes/galeria/img9.jpg') }}" alt="Mangeras de riego">
                <div class="galeria-overlay"><span>Mangeras de riego</span></div>
            </a>
            <a href="https://img.magnific.com/premium-photo/drip-irrigation-system-watering-tomato-plant-garden_995029-9154.jpg" data-fancybox="galeria" data-caption="Manguera para riego por goteo" class="galeria-item">
                <img src="https://img.magnific.com/premium-photo/drip-irrigation-system-watering-tomato-plant-garden_995029-9154.jpg" alt="Manguera para riego por goteo">
                <div class="galeria-overlay"><span>Manguera para riego por goteo</span></div>
            </a>
            <a href="{{ asset('imagenes/galeria/img11.webp') }}" data-fancybox="galeria" data-caption="Manguera de riego" class="galeria-item">
                <img src="{{ asset('imagenes/galeria/img11.webp') }}" alt="Manguera de riego">
                <div class="galeria-overlay"><span>Manguera de riego</span></div>
            </a>
            <a href="https://img.magnific.com/premium-photo/dynamic-drip-irrigation-system-supporting-lush-green-tomato-plants-well-tended-farm-field-with-high-quality-professional-line-art-symbols-modern-creative-design-digital-branding-projects_538547-21957.jpg" data-fancybox="galeria" data-caption="Mangueras de riego" class="galeria-item">
                <img src="https://img.magnific.com/premium-photo/dynamic-drip-irrigation-system-supporting-lush-green-tomato-plants-well-tended-farm-field-with-high-quality-professional-line-art-symbols-modern-creative-design-digital-branding-projects_538547-21957.jpg" alt="Mangueras de riego">
                <div class="galeria-overlay"><span>Mangueras de riego</span></div>
            </a>
            <a href="https://img.magnific.com/premium-photo/visual-modern-drip-irrigation-system-installed-crop-field_1104763-15530.jpg" data-fancybox="galeria" data-caption="Tuberías de riego" class="galeria-item">
                <img src="https://img.magnific.com/premium-photo/visual-modern-drip-irrigation-system-installed-crop-field_1104763-15530.jpg" alt="Tuberías de riego">
                <div class="galeria-overlay"><span>Tuberías de riego</span></div>
            </a>
        </div>
    </div>
</div>
<script>
    document.title = "EcoTic | Galería";
</script>
@endsection