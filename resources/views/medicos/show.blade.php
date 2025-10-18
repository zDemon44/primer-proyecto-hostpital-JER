<x-layout2>
    <x-slot name="titulodelapagina">
        Médico {{$medico->nombres}} {{$medico->apellidos}}
    </x-slot>

    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="/">Home</a>
                    <span class="breadcrumb-item active">Médicos</span>
                    <span class="breadcrumb-item active">Médico {{$medico->nombres}} {{$medico->apellidos}}</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Médico Info Start -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 mb-5">
                <div class="bg-light p-4 mb-30">
                    <h3 class="text-center mb-4">Médico {{$medico->nombres}} {{$medico->apellidos}}</h3>
                    <div style="display: grid; place-items: center; height: 200px;">
                        <img src="{{ asset('storage/' . $medico->fotodeperfil) }}" alt="Foto de perfil" style="max-width: 200px; max-height: 200px;">
                    </div>
                    <br>
                    <h4>Fecha de Nacimiento</h4>
                    <p>{{$medico->fechadenacimiento}}</p>
                    <h4>Especialidades</h4>
                    <p>{{$medico->especialidades}}</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Médico Info End -->
</x-layout2>