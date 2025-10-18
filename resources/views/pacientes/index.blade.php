<x-layout2>
    <x-slot name="titulodelapagina">
        Lista de Pacientes
    </x-slot>
    
    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="/">Inicio</a>
                    <span class="breadcrumb-item active">Pacientes</span>
                    <span class="breadcrumb-item active">Lista de Pacientes</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->
    
    <!-- Cart Start -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12 table-responsive mb-5" style="padding-left: 2px; padding-right: 2px;">
                <table class="table table-bordered table-hover text-center mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th>Id</th>
                            <th>Nombres</th>
                            <th>Apellidos</th>
                            <th>Foto de Perfil</th>
                            <th>Fecha de Nacimiento</th>
                            <th>Medicos Asignados</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="align-middle">
                        @foreach ($pacientes as $paciente)
                        <tr>
                            <td>{{ $paciente->id }}</td>
                            <td>{{ $paciente->nombres }}</td>
                            <td>{{ $paciente->apellidos }}</td>
                            <td><img src="{{ asset('storage/' . $paciente->fotodeperfil) }}" alt="Foto de Perfil" style="width: 50px; height: 50px; border-radius: 50%;"></td>
                            <td>{{ $paciente->fechadenacimiento }}</td>
                            <td>
                                Dr(a).
                                @foreach ($paciente->medicos as $medico)
                                    {{ $medico->nombres }} {{ $medico->apellidos }}<br>
                                @endforeach
                            </td>
                            <td>
                                <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                    <!-- Botón de Ver -->
                                    <a href="{{ route('pacientes.show', $paciente) }}" class="btn btn-success">Ver</a>

                                    <!-- Botón de Editar -->
                                    <a href="{{ route('pacientes.edit', $paciente) }}" class="btn btn-warning">Editar</a>

                                    <!-- Formulario para Eliminar -->
                                    <form action="/pacientes/{{$paciente->id}}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach 
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Cart End -->
</x-layout2>