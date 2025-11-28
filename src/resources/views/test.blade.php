@extends('mcr.base')
@section('body')
    <script>
        var url= "{{ url('/') }}";
    </script>

    @include('mcr.menu_v1')

    <div class='container-flex container-home  mt-5  bg-correo-2'>
        <div class='row justify-content-center' id="contenedorCarruselLogin">
            <div class="col-12">
            <div id="carouselExampleAutoplaying" class="carousel slide card pe-0" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide-to="0" class=" active" aria-current="true" aria-label="Slide 1" style="display: block; width: 12px; height: 12px; border-radius: 50%;"></button>
                    <button type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide-to="1" aria-label="Slide 2" style="display: block; width: 12px; height: 12px; border-radius: 50%;"></button>
                    <button type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide-to="2" aria-label="Slide 3" style="display: block; width: 12px; height: 12px; border-radius: 50%;"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                    <!-- <img src="{{ asset('/mcr/img/Rectángulo.png') }}" class="d-block w-100" alt="..." style="clip-path: polygon(0% 0%, 90% 0%, 100% 100%, 0% 100%);">     -->
                        <!-- <img src="{{ asset('/mcr/img/rectangulo55..png') }}" class="d-block w-100" alt="..."> -->
                        <img src="{{ asset('/mcr/img/slide1.png') }}" class="d-block" alt="...">
                    
                    </div>
                    <div class="carousel-item">
                    <img src="{{ asset('/mcr/img/slide2.jpg') }}" class="d-block" alt="...">

                        <!-- <img src="{{ asset('/mcr/img/entrega-image..png') }}" class="d-block w-100" alt="..."> -->
                        <!-- <img src="{{ asset('/mcr/img/rectangulo55.png') }}" class="d-block w-100" alt="..." style="clip-path: polygon(0% 0%, 90% 0%, 100% 100%, 0% 100%);"> -->
                    </div>
                    <div class="carousel-item">
                        <!-- <img src="{{ asset('/mcr/img/Imagen_3.png') }}" class="d-block w-100" alt="..." style="clip-path: polygon(0% 0%, 90% 0%, 100% 100%, 0% 100%);">     -->
                        <!-- <img src="{{ asset('/mcr/img/Imagen_3..jpg') }}" class="d-block w-100" alt="..."> -->
                        <img src="{{ asset('/mcr/img/slide3.png') }}" class="d-block" alt="...">
                    
                    </div>
                </div>
            </div>
        </div>
    </div>
@include('chatbot')
@include('mcr.footer')
@endsection

