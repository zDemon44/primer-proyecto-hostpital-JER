<x-layout2>
<x-slot name="titulodelapagina">
    Lista de Alergias
</x-slot>

<!-- Breadcrumb Start -->
<div class="container-fluid">
    <div class="row px-xl-5">
        <div class="col-12">
            <nav class="breadcrumb bg-light mb-30">
                <a class="breadcrumb-item text-dark" href="/">Inicio</a>
                <span class="breadcrumb-item active">Alergias</span>
                <span class="breadcrumb-item active">Lista de Alergias</span>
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
                    @foreach ($alergias as $alergia)
                    <tr>
                        <td>{{ $alergia->id }}</td>
                        <td>{{ $alergia->nombre }}</td>
                        <td style="width: 50%;">{{ $alergia->descripcion }}</td>
                        <td>{{ $alergia->tipo }}</td>
                        <td>{{ $alergia->sintomas }}</td>
                        <td>
                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                <!-- Botón de Ver -->
                                <a href="{{ route('alergias.show', $alergia) }}" class="btn btn-success">Ver</a>

                                <!-- Botón de Editar -->
                                <a href="{{ route('alergias.edit', $alergia) }}" class="btn btn-warning">Editar</a>

                                <!-- Formulario para Eliminar -->
                                <form action="/alergias/{{$alergia->id}}" method="POST" style="display:inline;">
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