<?php
session_start();
if (!isset($_SESSION['admin'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['usuario'] === 'melamina' && $_POST['password'] === '4321') {
        $_SESSION['admin'] = true;
    } else {
        echo '<form method="post">
                Usuario: <input type="text" name="usuario" required><br>
                Contraseña: <input type="password" name="password" required><br>
                <button type="submit">Entrar</button>
              </form>';
        exit;
    }
}

$conn = new mysqli("localhost", "root", "", "catalogo_muebles");
if ($conn->connect_error) die("Error: " . $conn->connect_error);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre'])) {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $categoria = $_POST['categoria'];
    $imagen = $_POST['imagen'];
    $conn->query("INSERT INTO muebles (nombre, descripcion, precio, categoria, imagen) VALUES ('$nombre', '$descripcion', '$precio', '$categoria', '$imagen')");
    echo "Mueble agregado!";
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head><title>Admin - Agregar Mueble</title></head>
<body>
    <h1>Agregar Nuevo Mueble</h1>
    <form method="post">
        Nombre: <input type="text" name="nombre" required><br>
        Descripción: <input type="text" name="descripcion"><br>
        Precio: <input type="text" name="precio" required><br>
        Categoría: <select name="categoria">
            <option value="cocina">Cocina</option>
            <option value="dormitorio">Dormitorio</option>
            <option value="oficina">Oficina</option>
        </select><br>
        Imagen (ruta): <input type="text" name="imagen" placeholder="ej. cocina_nueva.jpg"><br>
        <button type="submit">Agregar</button>
    </form>
    <a href="index.php">Ver Catálogo</a>
</body>
</html>