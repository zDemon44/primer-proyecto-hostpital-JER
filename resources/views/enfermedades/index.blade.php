<x-layout2>
    <x-slot name="titulodelapagina">
        Lista de Enfermedades
    </x-slot>
    
    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="/">Inicio</a>
                    <span class="breadcrumb-item active">Enfermedades</span>
                    <span class="breadcrumb-item active">Lista de Enfermedades</span>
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
                            <th>Nombre</th>
                            <th style="width: 50%;">Descripción</th>
                            <th>Tipo</th>
                            <th>Síntomas</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="align-middle">
                        @foreach ($enfermedades as $enfermedad)
                        <tr>
                            <td>{{ $enfermedad->id }}</td>
                            <td>{{ $enfermedad->nombre }}</td>
                            <td style="width: 50%;">{{ $enfermedad->descripcion }}</td>
                            <td>{{ $enfermedad->tipo }}</td>
                            <td>{{ $enfermedad->sintomas }}</td>
                            <td>
                                <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                    <!-- Botón de Ver -->
                                    <a href="{{ route('enfermedades.show', $enfermedad) }}" class="btn btn-success">Ver</a>
    
                                    <!-- Botón de Editar -->
                                    <a href="{{ route('enfermedades.edit', $enfermedad) }}" class="btn btn-warning">Editar</a>
    
                                    <!-- Formulario para Eliminar -->
                                    <form action="/enfermedades/{{$enfermedad->id}}" method="POST" style="display:inline;">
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