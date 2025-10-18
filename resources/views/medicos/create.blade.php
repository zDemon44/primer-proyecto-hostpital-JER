<x-layout2>
    <x-slot name="titulodelapagina">
        Registrar Médico
    </x-slot>

    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="/">Home</a>
                    <span class="breadcrumb-item active">Médicos</span>
                    <span class="breadcrumb-item active">Registrar Médico</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Contact Start -->
    <div class="container-fluid">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Registrar Médico</span></h2>
        <div class="row px-xl-5">
            <div class="col-lg-7 mb-5">
                    <div class="contact-form bg-light p-30">
                        <div id="success"></div>
                        <form action="{{ route('medicos.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                                <!-- Campos de nombre y apellido -->
                                <x-inputtext id="nombres" label="Nombres" placeholder="Ingrese los Nombres" />
                                <x-inputtext id="apellidos" label="Apellidos" placeholder="Ingrese los Apellidos" />

                                <!-- Campo de Fecha de Nacimiento -->
                                <x-fechainput id="fechadenacimiento" label="Fecha de Nacimiento" />

                                <x-textareainput label="Especialidades" id="especialidades" placeholder="Escriba la especialidad o especialidades del medico..." />

                                <button type="submit" class="btn btn-primary">Guardar</button>
                            </div>
                        </div>
                            <div class="col-lg-5 mb-5">
                                <div class="bg-light p-30 mb-30 text-center">
                                    <x-upload-photocre id="fotodeperfil" label="Foto de Perfil" />
                                </div>
                            </div>
                        </div>
                    </div>
                    </form>
                
    <!-- Contact End -->
</x-layout2>