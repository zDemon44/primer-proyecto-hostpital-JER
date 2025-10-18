<x-layout2>
    <x-slot name="titulodelapagina">
        Registrar Paciente
    </x-slot>

    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="/">Home</a>
                    <span class="breadcrumb-item active">Pacientes</span>
                    <span class="breadcrumb-item active">Registrar Paciente</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Contact Start -->
    <div class="container-fluid">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Registrar Paciente</span></h2>
        <div class="row px-xl-5">
            <div class="col-lg-7 mb-5">
                    <div class="contact-form bg-light p-30">
                        <div id="success"></div>
                        <form action="{{ route('pacientes.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Campos de nombre y apellido -->
                        <x-inputtext id="nombres" label="Nombres" placeholder="Ingrese los Nombres" />
                        <x-inputtext id="apellidos" label="Apellidos" placeholder="Ingrese los Apellidos" />

                        <!-- Campo de Fecha de Nacimiento -->
                        <x-fechainput id="fechadenacimiento" label="Fecha de Nacimiento" />

                        <x-selectplus 
                            id="medicos" 
                            name="medicos" 
                            label="Médicos" 
                            :options="$medicos" 
                            placeholder="Seleccione un médico"
                        />

                        <x-selectplus 
                            id="enfermedades" 
                            name="enfermedades" 
                            label="Enfermedades" 
                            :options="$enfermedades" 
                            placeholder="Seleccione una enfermedad"
                        />

                        <x-selectplus 
                            id="alergias" 
                            name="alergias" 
                            label="Alergias" 
                            :options="$alergias" 
                            placeholder="Seleccione una alergia"
                        />

                    </div>
                </div>
                <div class="col-lg-5 mb-5">
                    <div class="bg-light p-30 mb-30 text-center">
                        <x-upload-photocre id="fotodeperfil" label="Foto de Perfil" />
                    </div>
                </div>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    
            </div>
        </div>
                    </form>
                
    <!-- Contact End -->
</x-layout2>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const initializeSelectPlus = (id, options) => {
            const container = document.getElementById(`${id}-container`);
            const addButton = document.getElementById(`add-${id}`);

            const updateOptions = () => {
                const selects = container.querySelectorAll('select');
                const selectedValues = Array.from(selects)
                    .map(select => select.value)
                    .filter(value => value);

                selects.forEach(select => {
                    const options = select.querySelectorAll('option');
                    options.forEach(option => {
                        if (selectedValues.includes(option.value) && option.value !== select.value) {
                            option.disabled = true;
                        } else {
                            option.disabled = false;
                        }
                    });
                });
            };

            addButton.addEventListener('click', () => {
                const selects = container.querySelectorAll('select');
                const lastSelect = selects[selects.length - 1];
                if (!lastSelect || lastSelect.value === "") {
                    alert("Debe seleccionar una opción antes de agregar otro select.");
                    return;
                }

                const newSelectGroup = document.createElement('div');
                newSelectGroup.className = "mb-4 select-wrapper d-flex align-items-center";

                newSelectGroup.innerHTML = `
                    <select name="${id}[]" class="form-control">
                        <option value="" disabled selected>Seleccione una opción</option>
                        ${options.map(option => `<option value="${option.id}">${option.nombre}</option>`).join('')}
                    </select>
                    <button type="button" class="btn btn-outline-danger remove-btn ml-2">X</button>
                `;
                container.appendChild(newSelectGroup);
                updateOptions();

                // Agregar evento de eliminación al nuevo botón
                newSelectGroup.querySelector('.remove-btn').addEventListener('click', (event) => {
                    event.currentTarget.parentElement.remove();
                    updateOptions();
                });
            });

            container.addEventListener('change', updateOptions);

            updateOptions();
        };

        // Llama a la función para inicializar el componente Select Plus
        initializeSelectPlus('alergias', @json($alergias));
        initializeSelectPlus('medicos', @json($medicos));
        initializeSelectPlus('enfermedades', @json($enfermedades));
    });
</script>