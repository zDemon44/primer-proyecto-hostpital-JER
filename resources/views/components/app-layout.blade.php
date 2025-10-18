<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{$titulodelapagina ?? 'Maridueña Hospital'}}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        .input-group {
            width: 100%;
        }

        .mb-3, .mb-4 {
            margin-bottom: 16px;
        }

        .img-fluid {
            max-width: 100%;
            height: auto;
        }

        h2 {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        input, select {
            width: 100%;
        }

        .profile-image {
            max-width: 150px;
            height: 150px;
            object-fit: cover;
        }

        /* Ajuste para asegurar que el contenido no se solape con la navbar */
        .content-wrapper {
            padding-top: 60px; /* Ajuste para la altura de la navbar */
        }

        /* Ajustes para la barra lateral */
        .offcanvas {
            width: 250px; /* Define un tamaño fijo para la barra lateral */
            max-width: 100%; /* Evita que la barra lateral se desborde horizontalmente */
            overflow-x: hidden; /* Evita el scroll horizontal */
        }

        /* Ajustes para las imágenes dentro de la barra lateral */
        .offcanvas img {
            width: 100%; /* Asegura que las imágenes no excedan el contenedor */
            max-width: 200px; /* Tamaño máximo de la imagen */
            height: auto;
            object-fit: contain; /* Mantiene la proporción de las imágenes */
        }

        /* Contenedor de los menús de navegación */
        .offcanvas .menu-container {
            overflow-x: auto; /* Habilita scroll horizontal si es necesario */
            white-space: nowrap; /* Evita que los elementos se rompan en varias líneas */
        }

        /* Ajusta el contenido de los enlaces dentro del menú */
        .offcanvas .menu-container a {
            display: inline-block; /* Asegura que los enlaces se alineen correctamente */
            width: 100%; /* Hace que los elementos no se desborden */
        }
    </style>
</head>
<body>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <header></header>

    <nav class="navbar bg-dark border-bottom border-body" data-bs-theme="dark">
        <div class="container-fluid">
            <div class="d-flex align-items-center">
                <button class="navbar-toggler me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasScrolling" aria-controls="offcanvasScrolling" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <a class="navbar-brand mb-0 h1" href="/">JER Health Manager</a>
            </div>
        </div>
    </nav>
    
    <!-- Offcanvas -->
    <div class="offcanvas offcanvas-start" data-bs-scroll="true" data-bs-backdrop="false" tabindex="-1" id="offcanvasScrolling" aria-labelledby="offcanvasScrollingLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasScrollingLabel">JER Health Manager</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <!-- Menú de Medicos -->
        <x-menudoff>
            <x-slot name="ruta">"{{ asset('Imagenes/DoctorLogo.jpg') }}"</x-slot>
            <x-slot name="alt">"Imagen Médicos"</x-slot>
            Médicos
            <x-slot name="opcion1">Lista de Médicos</x-slot>
            <x-slot name="url1">/medicos</x-slot>
            <x-slot name="opcion2">Agregar Nuevo Médico</x-slot>
            <x-slot name="url2">/medicos/create</x-slot>
        </x-menudoff>

        <!-- Menú de Pacientes -->
        <x-menudoff>
            <x-slot name="ruta">"{{ asset('Imagenes/PacienteLogo.jpg') }}"</x-slot>
            <x-slot name="alt">"Imagen Pacientes"</x-slot>
            Pacientes
            <x-slot name="opcion1">Lista de Pacientes</x-slot>
            <x-slot name="url1">/pacientes</x-slot>
            <x-slot name="opcion2">Agregar Nuevo Paciente</x-slot>
            <x-slot name="url2">/pacientes/create</x-slot>
        </x-menudoff>

        <!-- Menú de Alergias -->
        <x-menudoff>
            <x-slot name="ruta">"{{ asset('Imagenes/AlergiaLogo.jpg') }}"</x-slot>
            <x-slot name="alt">"Imagen Alergia"</x-slot>
            Alergias
            <x-slot name="opcion1">Lista de Alergias</x-slot>
            <x-slot name="url1">/alergias</x-slot>
            <x-slot name="opcion2">Agregar Nueva Alergia</x-slot>
            <x-slot name="url2">/alergias/create</x-slot>
        </x-menudoff>
    
        <!-- Menú de Enfermedades -->
        <x-menudoff>
            <x-slot name="ruta">"{{ asset('Imagenes/EnfermedadLogo.jpg') }}"</x-slot>
            <x-slot name="alt">"Imagen Médicos"</x-slot>
            Enfermedades
            <x-slot name="opcion1">Lista de Enfermedades</x-slot>
            <x-slot name="url1">/enfermedades</x-slot>
            <x-slot name="opcion2">Agregar Nuevo Enfermedad</x-slot>
            <x-slot name="url2">/enfermedades/create</x-slot>
        </x-menudoff>

    </div>
    
    <!-- Asegúrate de envolver el contenido dentro de un contenedor con padding-top -->
    <div class="content-wrapper">
        {{$slot}}
    </div>

    <footer></footer>

</body>
</html>



