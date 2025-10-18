<x-layout2>
    <x-slot name="titulodelapagina">
        Contacto
    </x-slot>

    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="/">Incio</a>
                    <span class="breadcrumb-item active">Enfermedades</span>
                    <span class="breadcrumb-item active">Registrar Enfermedades</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Contact Start -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 mb-5" style="padding-left: 15px; padding-right: 15px;">
                <div class="bg-light p-30 mb-30">
                    <form action="{{ route('enfermedades.store') }}" method="POST">
                        @csrf

                        <x-inputtext id="nombre" label="Nombre de la Enfermedad" placeholder="Ingresa la Enfermedad" />

                        <x-textareainput label="Descripción de la Enfermedad" id="descripcion" placeholder="Escribe la descripción aquí..." />

                        <x-selectinput 
                            label="Tipo de Enfermedad" 
                            id="tipo" 
                            :options="[
                                'Enfermedades Cardiovasculares' => 'Enfermedades Cardiovasculares', 
                                'Enfermedades Respiratorias' => 'Enfermedades Respiratorias o Ambientales', 
                                'Enfermedades Infecciosas' => 'Enfermedades Infecciosas', 
                                'Enfermedades Oculares' => 'Enfermedades Oculares', 
                                'Enfermedades Neurológicas' => 'Enfermedades Neurológicas', 
                                'Trastornos Psicológicos y Psiquiátricos' => 'Trastornos Psicológicos y Psiquiátricos'
                            ]" 
                            :selected="'Enfermedades Cardiovasculares'" 
                        />

                        <x-textareainput label="Sintomas de la Enfermedad" id="sintomas" placeholder="Escriba los sintomas de la Enfermedad..." />
                    
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->
</x-layout2>