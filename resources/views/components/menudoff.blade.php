<div class="d-flex justify-content-start align-items-center flex-column p-3">
    
    <!-- Imagen -->
    <img src={{$ruta}} alt={{$alt ?? 'Imagen'}} class="img-fluid" style="width: 150px; height: 150px;">
    <!-- Texto -->
    <button class="btn btn-secondary dropdown-toggle mt-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        {{$slot}}
    </button>
    <ul class="dropdown-menu dropdown-menu-dark">
        <!-- Usando una URL específica -->
        <li><a class="dropdown-item active" href="{{ $url1 ?? '#' }}">{{$opcion1 ?? 'opcion1'}}</a></li>
        <li><a class="dropdown-item" href="{{ $url2 ?? '#' }}">{{$opcion2 ?? 'opcion2'}}</a></li>
    </ul>
</div>
