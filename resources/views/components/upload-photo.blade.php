<!-- upload-photo.blade.php -->
<div class="mb-4">
    <h2>{{ $label }}</h2>
    <div class="input-group mb-3">
        <label class="input-group-text" for="inputGroupFile{{ $id }}">Subir Foto</label>
        <input type="file" name="fotodeperfil" class="form-control" id="inputGroupFile{{ $id }}" accept="image/*">
    </div>
    <div id="imagePreview{{ $id }}" class="mt-3">
        <h4>Vista Previa:</h4>
        <!-- Usamos el valor si existe, si no, mostramos la imagen por defecto -->
        <img id="previewImage{{ $id }}" src="{{ $value ?? asset('Imagenes/NoImagen.jpg') }}" alt="Imagen cargada" class="img-fluid" style="max-width: 300px;">
    </div>
</div>

<script>
    document.getElementById('inputGroupFile{{ $id }}').addEventListener('change', function(event) {
        const file = event.target.files[0];

        // Verificar si el archivo seleccionado es una imagen
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();

            reader.onload = function(e) {
                const previewImage = document.getElementById('previewImage{{ $id }}');
                
                // Reemplazar la imagen por defecto con la nueva imagen seleccionada
                previewImage.src = e.target.result;
            };

            reader.readAsDataURL(file); // Leer la imagen como URL de datos
        } else {
            alert("Por favor, selecciona una imagen válida.");
        }
    });
</script>
