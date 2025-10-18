<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paciente {{$paciente->nombres}} {{$paciente->apellidos}}</title>

    <style>
    :root {
        --blue: #007bff;
        --indigo: #6610f2;
        --purple: #6f42c1;
        --pink: #e83e8c;
        --red: #dc3545;
        --orange: #fd7e14;
        --yellow: #ffc107;
        --green: #28a745;
        --teal: #20c997;
        --cyan: #17a2b8;
        --white: #fff;
        --gray: #6c757d;
        --gray-dark: #343a40;
        --primary: #33ffd4;
        --secondary: #F5F5F5;
        --success: #28a745;
        --info: #17a2b8;
        --warning: #ffc107;
        --danger: #dc3545;
        --light: #FFFFFF;
        --dark: #3D464D;
        --breakpoint-xs: 0;
        --breakpoint-sm: 576px;
        --breakpoint-md: 768px;
        --breakpoint-lg: 992px;
        --breakpoint-xl: 1200px;
        --font-family-sans-serif: "Roboto", sans-serif;
        --font-family-monospace: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
    }

    * {
        box-sizing: border-box;
    }

    html, body {
        margin: 0;
        padding: 0;
        width: 100%;
        height: 100%;
    }

    body {
        font-family: 'Roboto', sans-serif;
        font-size: 1rem;
        font-weight: 400;
        line-height: 1.5;
        color: #6C757D;
        text-align: left;
        background-color: #ffffff;
        position: relative;
        min-height: 100%;
    }

    h1, h2, h3, h4, h5, h6 {
        margin-top: 0;
        margin-bottom: 0.5rem;
        font-weight: 500;
        line-height: 1.2;
        color: #3D464D;
    }

    h1 {
        font-size: 2.5rem;
    }

    h2 {
        font-size: 2rem;
    }

    h3 {
        font-size: 1.75rem;
    }

    h4 {
        font-size: 1.5rem;
    }

    h5 {
        font-size: 1.25rem;
    }

    h6 {
        font-size: 1rem;
    }

    p {
        margin-top: 0;
        margin-bottom: 1rem;
    }

    a {
        color: #33ffd4;
        text-decoration: none;
        background-color: transparent;
    }

    a:hover {
        color: #e6b400;
        text-decoration: underline;
    }

    .container-fluid {
        width: 100%;
        padding: 0 15px;
        margin: 0 auto;
    }

    .row {
        display: flex;
        flex-wrap: wrap;
        margin-right: -15px;
        margin-left: -15px;
    }

    .col-lg-4, .col-6 {
        position: relative;
        width: 100%;
        padding-right: 15px;
        padding-left: 15px;
    }

    .bg-light {
        background-color: #ffffff !important;
    }

    .bg-dark {
        background-color: #343a40 !important;
    }

    .text-white {
        color: #fff !important;
    }

    .text-white-50 {
        color: rgba(255, 255, 255, 0.5) !important;
    }

    .py-3 {
        padding-top: 1rem !important;
        padding-bottom: 1rem !important;
    }

    .py-5 {
        padding-top: 3rem !important;
        padding-bottom: 3rem !important;
    }

    .px-xl-5 {
        padding-right: 3rem !important;
        padding-left: 3rem !important;
    }

    .d-none {
        display: none !important;
    }

    .d-lg-flex {
        display: flex !important;
    }

    .text-decoration-none {
        text-decoration: none !important;
    }

    .text-uppercase {
        text-transform: uppercase !important;
    }

    .text-primary {
        color: #33ffd4 !important;
    }

    .text-dark {
        color: #343a40 !important;
    }

    .bg-primary {
        background-color: #33ffd4 !important;
    }

    .ml-n1 {
        margin-left: -0.25rem !important;
    }

    .text-right {
        text-align: right !important;
    }

    .m-0 {
        margin: 0 !important;
    }

    .h1 {
        font-size: 2.5rem;
    }

    .center-content {
        text-align: center;
        margin: 0 auto;
    }

    .profile-img {
        display: block;
        margin: 20px auto;
        max-width: 200px;
        max-height: 200px;
    }

    .align-items-center {
        display: flex;
        align-items: center;
    }

    .footer {
        position: absolute;
        bottom: 0;
        width: 100%;
        background-color: #343a40;
        color: rgba(255, 255, 255, 0.5);
        padding: 30px 15px; /* Aumentamos el padding para hacer el footer más grande */
    }

    .footer-content {
        margin-left: 20px; /* Ajusta este valor según sea necesario */
        text-align: left; /* Alineamos el texto a la izquierda */
    }

    .content {
        margin-left: 20px; /* Ajusta este valor según sea necesario */
    }

    .customer-service {
        margin-right: 20px; /* Ajusta este valor según sea necesario */
    }

    .align-center {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    </style>
</head>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid bg-light p-4 mb-30 content">
        <a href="" class="text-decoration-none">
                <span class="h1 text-uppercase text-primary bg-dark px-2">JER</span>
                <span class="h1 text-uppercase text-dark bg-primary px-2 ml-n1">Healt Manager</span>
            </a>
            <p class="m-0">Servicio al Cliente</p>
                <h5 class="m-0 ml-2">+593 9 69559815</h5>
    </div>
    <!-- Topbar End -->

    <!-- Contenido del PDF -->
    <div class="container-fluid bg-light p-4 mb-30 content">
        <div class="center-content">
            <h3 class="text-center mb-4">Paciente {{$paciente->nombres}} {{$paciente->apellidos}}</h3>
            <img src="{{ public_path('storage/' . $paciente->fotodeperfil) }}" alt="Foto de perfil" class="profile-img">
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
    </div>

    <!-- Footer Start -->
    <div class="footer">
        <div class="footer-content">
            <p class="m-0">&copy; <a class="text-white" href="#">JER HEALT MANAGER</a>. Todos los Derechos Reservados.</p>
        </div>
    </div>
    <!-- Footer End -->
</body>

</html>
