<!-- MODAL ELIMINAR --> 
<div class="modal fade" id="eliminarModal" tabindex="-1"> 
 
    <div class="modal-dialog"> 
        <div class="modal-content"> 
 
            <div class="modal-header"> 
                <h5 class="modal-title"> 
                    Confirmar eliminación 
                </h5> 
 
                <button type="button" 
                        class="btn-close" 
                        data-bs-dismiss="modal"> 
                </button> 
            </div> 
 
            <div class="modal-body"> 
                ¿Seguro que deseas eliminar este producto? 
            </div> 
 
            <div class="modal-footer"> 
 
                <button type="button" 
                        class="btn btn-secondary" 
                        data-bs-dismiss="modal"> 
                    Cancelar 
                </button> 
 
                <a href="" 
                   id="btnEliminar" 
                   class="btn btn-danger"> 
                    Eliminar 
                </a> 
 
            </div> 
 
        </div> 
    </div> 
 
</div> 
 
 
 <?php 
session_start(); 
include("../php/conexion.php"); 
// SOLO ADMIN 
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') { 
header("Location: ../index.php"); 
exit(); 
} 
if (isset($_GET['id'])) { 
$id = $_GET['id']; 
// Obtener imagen 
$sqlImagen = "SELECT imagen FROM productos WHERE id = ?"; 
$stmtImagen = $conn->prepare($sqlImagen); 
$stmtImagen->bind_param("i", $id); 
$stmtImagen->execute(); 
$resultado = $stmtImagen->get_result(); 
$producto = $resultado->fetch_assoc(); 
// Eliminar imagen de carpeta 
$rutaImagen = "../img/productos/" . $producto['imagen']; 
if (file_exists($rutaImagen)) { 
unlink($rutaImagen); 
} 
// Eliminar producto 
$sql = "DELETE FROM productos WHERE id = ?"; 
$stmt = $conn->prepare($sql); 
$stmt->bind_param("i", $id); 
if ($stmt->execute()) { 
header("Location: ver_productos.php"); 
exit(); 
} else { 
echo "Error al eliminar"; 
} 
} 
?>