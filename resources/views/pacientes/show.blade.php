<x-layout2>
    <x-slot name="titulodelapagina">
        Paciente {{$paciente->nombres}} {{$paciente->apellidos}}
    </x-slot>

    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="/">Home</a>
                    <span class="breadcrumb-item active">Pacientes</span>
                    <span class="breadcrumb-item active">Paciente {{$paciente->nombres}} {{$paciente->apellidos}}</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Paciente Info Start -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 mb-5">
                <div class="bg-light p-4 mb-30">
                    <h3 class="text-center mb-4">Paciente {{$paciente->nombres}} {{$paciente->apellidos}}</h3>
                    <div style="display: grid; place-items: center; height: 200px;">
                        <img src="{{ asset('storage/' . $paciente->fotodeperfil) }}" alt="Foto de perfil" style="max-width: 200px; max-height: 200px;">
                    </div>
                    <br>
                    <h4>Fecha de Nacimiento</h4>
                    <p>{{$paciente->fechadenacimiento}}</p>
                    <h4>Médicos Asignados</h4>
                    <p>
                        @if($paciente->medicos->isEmpty())
                            Sin médicos asignados
                        @else
                            @foreach ($paciente->medicos as $medico)
                                Dr(a). {{ $medico->nombres }} {{ $medico->apellidos }}<br>
                            @endforeach
                        @endif
                    </p>
                    <h4>Alergias</h4>
                    <p>
                        @if($paciente->alergias->isEmpty())
                            Sin alergias asignadas
                        @else
                            @foreach ($paciente->alergias as $alergia)
                                {{ $alergia->nombre }} <br>
                            @endforeach
                        @endif
                    </p>
                    <h4>Enfermedades</h4>
                    <p>
                        @if($paciente->enfermedades->isEmpty())
                            Sin enfermedades asignadas
                        @else
                            @foreach ($paciente->enfermedades as $enfermedad)
                                {{ $enfermedad->nombre }} <br>
                            @endforeach
                        @endif
                    </p>

                    <h3>Código QR para el PDF</h3>
                <div>
                    {!! $qrCode !!}
                </div>
                
                </div>
            </div>
        </div>
    </div>
    <!-- Paciente Info End -->
</x-layout2>