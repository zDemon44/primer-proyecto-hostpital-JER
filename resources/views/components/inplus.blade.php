<div class="mb-4">
    <!-- Título y Botón de Añadir -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">{{ $titulo }}</h3>
        <button type="button" class="btn btn-outline-success" id="{{ $buttonId }}">+</button>
    </div>

    <!-- Contenedor de Elementos -->
    <div id="{{ $containerId }}">
        <div class="input-group mb-3 {{ $itemClass }}">
            <input type="text" class="form-control" placeholder="{{ $placeholder }}" aria-label="{{ $label }}">
            @if ($showRemoveButton ?? false)
                <button type="button" class="btn btn-outline-danger {{ $removeClass }}" style="display: none;">-</button>
            @endif
        </div>
    </div>
</div>

<!-- Script para manejar la lógica -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const addListeners = (buttonId, containerId, itemClass, removeClass, inputPlaceholder, inputLabel) => {
            const button = document.getElementById(buttonId);
            const container = document.getElementById(containerId);

            button.addEventListener('click', () => {
                const newItem = document.createElement('div');
                newItem.className = `input-group mb-3 ${itemClass}`;
                newItem.innerHTML = `
                    <input type="text" class="form-control" placeholder="${inputPlaceholder}" aria-label="${inputLabel}">
                    <button type="button" class="btn btn-outline-danger ${removeClass}">-</button>
                `;
                container.appendChild(newItem);

                // Asignar evento para eliminar
                newItem.querySelector(`.${removeClass}`).addEventListener('click', () => {
                    newItem.remove();
                });
            });
        };

        // Llama a la función con los valores pasados como parámetros del componente Blade
        addListeners(
            "{{ $buttonId }}",
            "{{ $containerId }}",
            "{{ $itemClass }}",
            "{{ $removeClass }}",
            "{{ $placeholder }}",
            "{{ $label }}"
        );
    });
</script>

