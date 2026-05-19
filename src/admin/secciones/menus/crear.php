<?php 
include_once '../../bd.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = htmlspecialchars(trim($_POST['nombre'] ?? ''));
    $categoria = htmlspecialchars(trim($_POST['categoria'] ?? ''));
    $descripcion = htmlspecialchars(trim($_POST['descripcion'] ?? ''));
    $precio = floatval($_POST['precio'] ?? 0);
    
    $imagen = null;
    $error_msg = null;

    // Validación y subida de imagen
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $folder = $_SERVER['DOCUMENT_ROOT'] . '/img/';
        
        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }
        
        $file_info = getimagesize($_FILES['imagen']['tmp_name']);
        
        if ($file_info !== false) {
            $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
            $nombre_seguro = uniqid('menu_') . '_' . time() . '.' . strtolower($extension);
            
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $folder . $nombre_seguro)) {
                $imagen = $nombre_seguro;
            } else {
                $error_msg = "Fallo al guardar la imagen en el servidor. Revisa los permisos.";
            }
        } else {
            $error_msg = "El archivo seleccionado no es una imagen válida.";
        }
    } else {
        $error_msg = "Error al subir la imagen. Asegúrate de seleccionar un archivo válido.";
    }
    
    // Si la imagen se guardó bien, insertamos en la Base de Datos
    if ($imagen !== null && $error_msg === null) {    
        try {
            $sql = "INSERT INTO menues (nombre, categoria, descripcion, precio, imagen)
                    VALUES (:nombre, :categoria, :descripcion, :precio, :imagen)";
            
            $stmt = $conexion->prepare($sql);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':categoria', $categoria);
            $stmt->bindParam(':descripcion', $descripcion);
            $stmt->bindParam(':precio', $precio);
            $stmt->bindParam(':imagen', $imagen);
            
            if ($stmt->execute()) {
                header("Location: /index.php?mensaje=plato_creado");
                exit;
            }
        } catch (PDOException $e) {
            $error_msg = "Error en la base de datos: " . $e->getMessage();
        }
    }
}

include_once '../../templates/header.php'; 
?>

<div class="container mt-4">
    <div class="card shadow p-4">
        <h3 class="mb-4">Crear Plato</h3>

        <?php if (!empty($error_msg)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>¡Atención!</strong> <?= $error_msg ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            
            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" class="form-control" name="nombre" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Categoría</label>
                <select class="form-select" name="categoria" required>
                    <option value="">Selecciona una categoría</option>
                    <option value="Entrada">Entrada</option>
                    <option value="Plato Principal">Plato Principal</option>
                    <option value="Postre">Postre</option>
                    <option value="Bebida">Bebida</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea class="form-control" name="descripcion"></textarea>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Precio ($)</label>
                    <input type="number" step="0.01" class="form-control" name="precio" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Imagen</label>
                    <input type="file" class="form-control" name="imagen" id="imagenInput" accept="image/*" required>

                    <div id="previewContainer" class="mt-2 position-relative d-none">
                        <img id="previewImg" src="" class="img-thumbnail" style="max-width: 120px;">
                        
                        <button type="button" id="removeImg" 
                                class="btn btn-sm btn-danger position-absolute top-0 start-100 translate-middle">
                            ✖
                        </button>
                    </div>
                </div>
            </div>

            <button class="btn btn-dark w-100">Guardar</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('imagenInput');
    const previewContainer = document.getElementById('previewContainer');
    const previewImg = document.getElementById('previewImg');
    const removeBtn = document.getElementById('removeImg');

    input.addEventListener('change', function(event) {
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewContainer.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        } else {
            previewContainer.classList.add('d-none');
        }
    });

    removeBtn.addEventListener('click', function() {
        input.value = "";
        previewImg.src = "";
        previewContainer.classList.add('d-none');
    });
});
</script>

<?php include_once '../../templates/footer.php'; ?>