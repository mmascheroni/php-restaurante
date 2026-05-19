<?php 
include_once '../../bd.php';

// 1. CARGAR DATOS ACTUALES (Para que el formulario aparezca lleno)
if (isset($_GET['id'])) {
    $id = (isset($_GET['id'])) ? $_GET['id'] : "";
    $sentencia = $conexion->prepare("SELECT * FROM menues WHERE id = :id");
    $sentencia->bindParam(":id", $id);
    $sentencia->execute();
    $registro = $sentencia->fetch(PDO::FETCH_LAZY);

    // Asignamos valores a variables para los inputs
    $nombre = $registro['nombre'];
    $categoria = $registro['categoria'];
    $descripcion = $registro['descripcion'];
    $precio = $registro['precio'];
    $imagen_actual = $registro['imagen'];
}

// 2. PROCESAR LA ACTUALIZACIÓN (Al darle al botón Guardar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_GET['id']; // El ID viene por la URL
    $nombre = $_POST['nombre'];
    $categoria = $_POST['categoria'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    
    // Manejo de imagen (Lógica inteligente)
    $imagen = $imagen_actual; // Por defecto, mantenemos la vieja
    
    if (!empty($_FILES['imagen']['name'])) {
        $folder = '/src/img/';
        if (!is_dir($folder)) mkdir($folder, 0777, true);
        
        // Borramos la imagen anterior del servidor si existe
        if (isset($imagen_actual) && file_exists($folder . $imagen_actual)) {
            unlink($folder . $imagen_actual);
        }

        $imagen = time() . "_" . basename($_FILES['imagen']['name']);
        move_uploaded_file($_FILES['imagen']['tmp_name'], $folder . $imagen);
    }
            
    $sql = "UPDATE menues 
            SET nombre = :nombre, categoria = :categoria, descripcion = :descripcion, precio = :precio, imagen = :imagen 
            WHERE id = :id";
        
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':categoria', $categoria);
    $stmt->bindParam(':descripcion', $descripcion);
    $stmt->bindParam(':precio', $precio);
    $stmt->bindParam(':imagen', $imagen);
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        header("Location: index.php?mensaje=plato_modificado");
        exit;
    }
}

include_once '../../templates/header.php'; 
?>
<div class="container d-flex flex-column justify-content-center align-items-center vh-100">

    <div class="text-center w-100">
        <h1 class="mb-4">Menú</h1>

        <!-- BOTÓN VOLVER -->
        <div class="d-flex justify-content-start mb-3">
            <a href="index.php" class="btn btn-secondary">
                ← Volver al menú
            </a>
        </div>

        <div class="card shadow">
            <div class="card-body">

                <form action="" method="POST" enctype="multipart/form-data">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre del plato</label>
                            <input type="text" class="form-control" name="nombre" value="<?php echo $nombre; ?>" placeholder="Ej: Milanesa con papas" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Categoría</label>
                            <select class="form-select" name="categoria" required>
                                <option value="Entrada" <?php echo ($categoria == 'Entrada') ? 'selected' : ''; ?>>Entrada</option>
                                <option value="Plato Principal" <?php echo ($categoria == 'Plato Principal') ? 'selected' : ''; ?>>Plato Principal</option>
                                <option value="Postre" <?php echo ($categoria == 'Postre') ? 'selected' : ''; ?>>Postre</option>
                                <option value="Bebida" <?php echo ($categoria == 'Bebida') ? 'selected' : ''; ?>>Bebida</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea class="form-control" name="descripcion" rows="3" placeholder="Descripción del plato"><?php echo $descripcion; ?></textarea>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Precio ($)</label>
                            <input type="number" step="0.01" class="form-control" name="precio" value="<?php echo $precio; ?>" placeholder="Ej: 350" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Imagen</label>
                            <input type="file" class="form-control" name="imagen">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-dark">Guardar</button>
                    </div>

                </form>

            </div>
        </div>

    </div>

</div>

<?php include_once '../../templates/footer.php'; ?>