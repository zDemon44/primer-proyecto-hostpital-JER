<x-layout2>
    <x-slot name="titulodelapagina">
        Editar Paciente
    </x-slot>

    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="/">Home</a>
                    <span class="breadcrumb-item active">Pacientes</span>
                    <span class="breadcrumb-item active">Editar Paciente</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Contact Start -->
    <div class="container-fluid">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Editar Paciente</span></h2>
        <div class="row px-xl-5">
            <div class="col-lg-7 mb-5">
                <div class="contact-form bg-light p-30">
                    <div id="success"></div>
                    <form action="{{ route('pacientes.update', $paciente) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <!-- Campos de nombre y apellido -->
                        <x-inputtext id="nombres" label="Nombres" value="{{ $paciente->nombres }}" placeholder="Ingrese los Nombres" />
                        <x-inputtext id="apellidos" label="Apellidos" value="{{ $paciente->apellidos }}" placeholder="Ingrese los Apellidos" />

                        <!-- Campo de Fecha de Nacimiento -->
                        <x-fechainput id="fechadenacimiento" label="Fecha de Nacimiento" value="{{ $paciente->fechadenacimiento }}" />

                            @if($paciente->medicos->isEmpty())
                            <x-selectplus id="medicos" label="Médicos Asignados" :options="$medicos" />
                        @else
                            <x-selectplusedit id="medicos" label="Médicos Asignados" :options="$medicos" :selected="$paciente->medicos" />
                        @endif

                        @if($paciente->alergias->isEmpty())
                            <x-selectplus id="alergias" label="Alergias" :options="$alergias" />
                        @else
                            <x-selectplusedit id="alergias" label="Alergias" :options="$alergias" :selected="$paciente->alergias" />
                        @endif

                        @if($paciente->enfermedades->isEmpty())
                            <x-selectplus id="enfermedades" label="Enfermedades" :options="$enfermedades" />
                        @else
                            <x-selectplusedit id="enfermedades" label="Enfermedades" :options="$enfermedades" :selected="$paciente->enfermedades" />
                        @endif


                        <button type="submit" class="btn btn-primary">Guardar</button>

                    </div>
                </div>
                <div class="col-lg-5 mb-5">
                    <div class="bg-light p-30 mb-30 text-center">
                        <x-upload-photo id="fotodeperfil" label="Foto de Perfil" value="{{$value}}"/>
                    </div>
                </div>
            </div>
        </div>
                    </form>
                
    <!-- Contact End -->
</x-layout2>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const initializeSelectPlusEdit = (id, options) => {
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
                    <select name="${id}[]" class="form-control" >
                        <option value="" disabled selected>Seleccione una opción</option>
                        ${options.map(option => {
                            if (id === 'medicos') {
                                return `<option value="${option.id}">${option.nombres} ${option.apellidos}</option>`;
                            } else {
                                return `<option value="${option.id}">${option.nombre}</option>`;
                            }
                        }).join('')}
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

            // Agregar eventos de eliminación a los botones existentes
            container.querySelectorAll('.remove-btn').forEach(button => {
                button.addEventListener('click', (event) => {
                    event.currentTarget.parentElement.remove();
                    updateOptions();
                });
            });

            updateOptions();
        };

        // Llama a la función para inicializar el componente Select Plus Edit
        initializeSelectPlusEdit('alergias', @json($alergias));
        initializeSelectPlusEdit('medicos', @json($medicos));
        initializeSelectPlusEdit('enfermedades', @json($enfermedades));
    });
</script>
