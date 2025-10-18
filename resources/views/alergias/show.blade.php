<x-layout2>
    <x-slot name="titulodelapagina">
        Alergia {{$alergia->nombre}}
    </x-slot>

    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="/">Home</a>
                    <span class="breadcrumb-item active">Alergias</span>
                    <span class="breadcrumb-item active">Alergia {{$alergia->nombre}}</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Alergia Info Start -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 mb-5">
                <div class="bg-light p-4 mb-30">
                    <h3 class="text-center mb-4">Alergia {{$alergia->nombre}}</h3>
                    <h4>Descripción de la Alergia</h4>
                    <p>{{$alergia->descripcion}}</p>
                    <h4>Tipo de Alergia</h4>
                    <p>{{$alergia->tipo}}</p>
                    <h4>Síntomas de la Alergia</h4>
                    <p>{{$alergia->sintomas}}</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Alergia Info End -->
</x-layout2>