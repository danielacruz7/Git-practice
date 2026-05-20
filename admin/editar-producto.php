
<?php
session_start();
include("../php/conexion.php");
 
// SOLO ADMIN
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit();
}
 
// OBTENER ID
$id = $_GET['id'];
 
// CONSULTAR PRODUCTO
    $sql = "SELECT * FROM productos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $producto = $resultado->fetch_assoc();
?>
 
<!DOCTYPE html>
<html lang="es">
 
<head>
 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
 
    <title>Editar Producto</title>
 
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
 
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
 
</head>
 
<body class="bg-light">
 
    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-dark shadow-sm">
 
        <div class="container-fluid">
 
            <span class="navbar-brand">
 
                <i class="fa-solid fa-pen-to-square"></i>
                Editar Producto
 
            </span>
 
            <a href="ver-productos.php" class="btn btn-secondary">
 
                <i class="fa-solid fa-arrow-left"></i>
                Volver
 
            </a>
 
        </div>
 
    </nav>
 
    <!-- Contenido -->
    <div class="container mt-5">
 
        <div class="card shadow border-0 rounded-4 p-4 mx-auto" style="max-width: 700px;">
 
            <h2 class="mb-4 text-center">
 
                <i class="fa-solid fa-pen text-warning"></i>
                Editar Producto
 
            </h2>
 
            <!-- FORMULARIO -->
            <form method="POST" action="../php/editar-producto.php" enctype="multipart/form-data">
 
                <!-- ID oculto -->
                <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
 
                <!-- Nombre -->
                <div class="mb-3">
 
                    <label class="form-label">Nombre</label>
 
                    <input
                        type="text"
                        name="nombre"
                        class="form-control"
                        value="<?php echo htmlspecialchars($producto['nombre']); ?>"
                        required
                    >
 
                </div>
 
                <!-- Descripción -->
                <div class="mb-3">
 
                    <label class="form-label">Descripción</label>
 
                    <textarea
                        name="descripcion"
                        class="form-control"
                        rows="3"
                        required
                    ><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
 
                </div>
 
                <!-- Precio -->
                <div class="mb-3">
 
                    <label class="form-label">Precio</label>
 
                    <input
                        type="number"
                        step="0.01"
                        name="precio"
                        class="form-control"
                        value="<?php echo $producto['precio']; ?>"
                        required
                    >
 
                </div>
 
                <!-- Categoría -->
                <div class="mb-3">
 
                    <label class="form-label">Categoría</label>
 
                    <input
                        type="text"
                        name="categoria"
                        class="form-control"
                        value="<?php echo htmlspecialchars($producto['categoria']); ?>"
                        required
                    >
 
                </div>
 
                <!-- Stock -->
                <div class="mb-3">
 
                    <label class="form-label">Stock</label>
 
                    <input
                        type="number"
                        name="stock"
                        class="form-control"
                        value="<?php echo $producto['stock']; ?>"
                        required
                    >
 
                </div>
 
                <!-- Imagen actual -->
                <div class="mb-3">
 
                    <label class="form-label">Imagen actual</label>
 
                    <div>
                        <img
                            src="../img/productos/<?php echo htmlspecialchars($producto['imagen']); ?>"
                            width="120"
                            class="rounded shadow-sm"
                        >
                    </div>
 
                </div>
 
                <!-- Nueva imagen -->
                <div class="mb-4">
 
                    <label class="form-label">Nueva imagen (opcional)</label>
 
                    <input
                        type="file"
                        name="imagen"
                        class="form-control"
                        accept="image/*"
                    >
 
                </div>
 
                <!-- Botón -->
                <button type="submit" class="btn btn-warning w-100">
 
                    <i class="fa-solid fa-floppy-disk"></i>
                    Actualizar Producto
 
                </button>
 
            </form>
 
        </div>
 
    </div>
 
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
 
</body>
</html>
 