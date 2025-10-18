<x-layout2>
    <x-slot name="titulodelapagina">
        Lista de Médicos
    </x-slot>
    
    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="/">Inicio</a>
                    <span class="breadcrumb-item active">Médicos</span>
                    <span class="breadcrumb-item active">Lista de Médicos</span>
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
                            <th>Especialidades</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="align-middle">
                        @foreach ($medicos as $medico)
                        <tr>
                            <td>{{ $medico->id }}</td>
                            <td>{{ $medico->nombres }}</td>
                            <td>{{ $medico->apellidos }}</td>
                            <td><img src="{{ asset('storage/' . $medico->fotodeperfil) }}" alt="Foto de Perfil" style="width: 50px; height: 50px; border-radius: 50%;"></td>
                            <td>{{ $medico->fechadenacimiento }}</td>
                            <td>{{ $medico->especialidades }}</td>
                            <td>
                                <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                    <!-- Botón de Ver -->
                                    <a href="{{ route('medicos.show', $medico) }}" class="btn btn-success">Ver</a>

                                    <!-- Botón de Editar -->
                                    <a href="{{ route('medicos.edit', $medico) }}" class="btn btn-warning">Editar</a>

                                    <!-- Formulario para Eliminar -->
                                    <form action="/medicos/{{$medico->id}}" method="POST" style="display:inline;">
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