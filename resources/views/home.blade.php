<x-layout2>    
    <x-slot name="titulodelapagina">
        JER Health Manager
    </x-slot>
    <!-- Featured Start -->
    <div class="container-fluid pt-5">
        <div class="row px-xl-5 pb-3">
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center bg-light mb-4" style="padding: 30px;">
                    <h1 class="fa fa-check text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">Registro Seguro</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center bg-light mb-4" style="padding: 30px;">
                    <h1 class="fa fa-shipping-fast text-primary m-0 mr-2"></h1>
                    <h5 class="font-weight-semi-bold m-0">Acceso Rápido</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center bg-light mb-4" style="padding: 30px;">
                    <h1 class="fas fa-exchange-alt text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">Gestión Flexible</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center bg-light mb-4" style="padding: 30px;">
                    <h1 class="fa fa-phone-volume text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">Soporte Disponible</h5>
                </div>
            </div>
        </div>
    </div>
    <!-- Featured End -->


    




    <!-- Offer Start -->
    <div class="container-fluid pt-5 pb-3">
        <div class="row px-xl-5">
            <div class="col-md-6">
                <div class="product-offer mb-30" style="height: 300px;">
                    <img class="img-fluid" src="Imagenes/pacienteslo.jpg" alt="">
                    <div class="offer-text">
                        <h4 class="text-white text-uppercase">Pecientes Registrados</h4>
                        <h2 class="text-white mb-3">{{ $totalPacientes }}</h2>
                        <a href="/pacientes" class="btn btn-primary">Ver Pacientes</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="product-offer mb-30" style="height: 300px;">
                    <img class="img-fluid" src="Imagenes/medicoslo.jpg" alt="">
                    <div class="offer-text">
                        <h4 class="text-white text-uppercase">Medicos Registrados</h4>
                        <h2 class="text-white mb-3">{{ $totalMedicos }}</h2>
                        <a href="/medicos" class="btn btn-primary">Ver Medicos</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row px-xl-5">
            <div class="col-md-6">
                <div class="product-offer mb-30" style="height: 300px;">
                    <img class="img-fluid" src="Imagenes/alergiaslo.jpg" alt="">
                    <div class="offer-text">
                        <h4 class="text-white text-uppercase">Alergias Registradas</h4>
                        <h2 class="text-white mb-3">{{ $totalAlergias }}</h2>
                        <a href="/alergias" class="btn btn-primary">Ver Alergias</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="product-offer mb-30" style="height: 300px;">
                    <img class="img-fluid" src="Imagenes/enfermedadeslo.jpg" alt="">
                    <div class="offer-text">
                        <h4 class="text-white text-uppercase">Enfermedades Registradas</h4>
                        <h2 class="text-white mb-3">{{ $totalEnfermedades }}</h2>
                        <a href="/enfermedades" class="btn btn-primary">Ver Enfermedades</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- Offer End -->




    <!-- Vendor Start -->
    <div class="container-fluid py-5">
        <div class="row px-xl-5">
            <div class="col">
                <div class="owl-carousel vendor-carousel">
                    <div class="bg-light p-4">
                        <img src="img/vendor-1.jpg" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="img/vendor-2.jpg" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="img/vendor-3.jpg" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="img/vendor-4.jpg" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="img/vendor-5.jpg" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="img/vendor-6.jpg" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="img/vendor-7.jpg" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="img/vendor-8.jpg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Vendor End -->

</x-layout2>    
