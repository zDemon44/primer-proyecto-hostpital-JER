<x-layout2>
    <x-slot name="titulodelapagina">
        Editar Enfermedad
    </x-slot>

    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="/">Home</a>
                    <span class="breadcrumb-item active">Enfermedades</span>
                    <span class="breadcrumb-item active">Editar Enfermedad</span>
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
                    <form action="{{ route('enfermedades.update', $enfermedad->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <x-inputtext id="nombre" value="{{ $enfermedad->nombre }}" label="Nombre de la Enfermedad" placeholder="Ingresa la Enfermedad" />

                        <x-textareainput label="Descripción de la Enfermedad" id="descripcion" value="{{ $enfermedad->descripcion }}" placeholder="Escribe la descripción aquí..." />

                        <x-selectinput 
                            label="Tipo de Enfermedad" 
                            id="tipo" 
                            value="{{ $enfermedad->tipo }}"
                            :options="[
                                'Enfermedades Cardiovasculares' => 'Enfermedades Cardiovasculares', 
                                'Enfermedades Respiratorias' => 'Enfermedades Respiratorias o Ambientales', 
                                'Enfermedades Infecciosas' => 'Enfermedades Infecciosas', 
                                'Enfermedades Oculares' => 'Enfermedades Oculares', 
                                'Enfermedades Neurológicas' => 'Enfermedades Neurológicas', 
                                'Trastornos Psicológicos y Psiquiátricos' => 'Trastornos Psicológicos y Psiquiátricos'
                            ]" 
                        />

                        <x-textareainput label="Síntomas de la Enfermedad" id="sintomas" value="{{ $enfermedad->sintomas }}" placeholder="Escriba los síntomas de la Enfermedad..." />

                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->
</x-layout2>