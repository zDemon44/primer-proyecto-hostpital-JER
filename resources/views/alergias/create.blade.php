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
                    <span class="breadcrumb-item active">Alergias</span>
                    <span class="breadcrumb-item active">Registrar Alergia</span>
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
                    <form action="{{ route('alergias.store') }}" method="POST">
                        @csrf

                        <x-inputtext id="nombre" label="Nombre de la Alergia" placeholder="Ingresa la alergia" />

                        <x-textareainput label="Descripción de la Alergia" id="descripcion" placeholder="Escribe la descripción aquí..." />

                        <x-selectinput 
                            label="Tipo de Alergia" 
                            id="tipo" 
                            :options="['Alergias Alimentarias' => 'Alergias Alimentarias', 'Alergias Estacionales o Ambientales' => 'Alergias Estacionales o Ambientales', 'Alergias Medicamentosas' => 'Alergias Medicamentosas', 'Alergias Cutáneas' => 'Alergias Cutáneas', 'Alergias Respiratorias' => 'Alergias Respiratorias', 'Otras Alergias' => 'Otras Alergias']" 
                            :selected="'Alergias Alimentarias'" 
                        />

                        <x-textareainput label="Sintomas de la Alergia" id="sintomas" placeholder="Escriba los sintomas de la Alergia..." />
                    
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->
</x-layout2>