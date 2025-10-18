<x-app-layout>
    <x-slot name="titulodelapagina">
        MH Paciente {{$paciente -> nombre}}
    </x-slot>
    <div class="d-flex justify-content-center align-items-start" style="min-height: 100vh; padding: 0 15px; overflow-y: auto;">
    <div class="w-75" style="max-width: 800px;">

        <h3 class="text-center">Paciente {{$paciente -> nombres}} {{$paciente -> apellidos}}</h3>
        
        <div style="display: grid; place-items: center; height: 200px;">
            <img src="{{$value}}" alt="Foto de perfil" style="max-width: 200px; max-height: 200px;"> 
        </div>
        
        <h2>Fecha de Nacimiento</h2>
        <p>{{$paciente -> fechadenacimiento}}</p>

        <h2>Medicos Asignados</h2>
        <p>
            @foreach ($paciente->medicos as $medico)
            Dr(a). {{ $medico->nombres }} {{ $medico->apellidos }}<br>
        @endforeach
        </p>
        <h2>Alergias</h2>
        <p>
            @foreach ($paciente->alergias as $alergia)
            {{ $alergia->nombre }} <br>
        @endforeach
        </p>
        <h2>Enfermedades</h2>
        <p>
            @foreach ($paciente->enfermedades as $enfermedad)
            {{ $enfermedad->nombre }} <br>
        @endforeach
        </p>

    </div>
    </div>
</x-app-layout>