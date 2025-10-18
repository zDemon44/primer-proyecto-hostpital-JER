<x-layout2>
    <x-slot name="titulodelapagina">
        Enfermedad {{$enfermedad->nombre}}
    </x-slot>

    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="/">Home</a>
                    <span class="breadcrumb-item active">Enfermedades</span>
                    <span class="breadcrumb-item active">Enfermedad {{$enfermedad->nombre}}</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Enfermedad Info Start -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 mb-5">
                <div class="bg-light p-4 mb-30">
                    <h3 class="text-center mb-4">{{$enfermedad->nombre}}</h3>
                    <h4>Descripción de la Enfermedad</h4>
                    <p>{{$enfermedad->descripcion}}</p>
                    <h4>Tipo de Enfermedad</h4>
                    <p>{{$enfermedad->tipo}}</p>
                    <h4>Síntomas de la Enfermedad</h4>
                    <p>{{$enfermedad->sintomas}}</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Enfermedad Info End -->
</x-layout2>