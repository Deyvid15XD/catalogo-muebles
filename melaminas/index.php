<?php
$conn = new mysqli("localhost", "root", "", "catalogo_muebles");
if ($conn->connect_error) die("Error de conexión: " . $conn->connect_error);

$result = $conn->query("SELECT * FROM muebles ORDER BY categoria");
$muebles = [];
while ($row = $result->fetch_assoc()) {
    $muebles[] = $row;
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MELACENTRO: MUEBLES Y ACABADOS S.A.C - Catálogo</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
            color: #333;
        }
        header {
            background-color: #007bff; /* Azul corporativo */
            color: white;
            text-align: center;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        header h1 {
            margin: 0;
            font-size: 2.5em;
            font-weight: bold;
        }
        header p {
            margin: 10px 0 0;
            font-size: 1.2em;
        }
        .filtro {
            text-align: center;
            margin: 20px 0;
            padding: 10px;
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .filtro select {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1em;
        }
        #catalogo {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 20px;
        }
        .mueble {
            border: 1px solid #ddd;
            margin: 15px;
            padding: 15px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            width: 300px;
            text-align: center;
            transition: transform 0.2s;
        }
        .mueble:hover {
            transform: translateY(-5px);
        }
        .mueble img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 5px;
        }
        .mueble h3 {
            color: #007bff;
            margin: 10px 0;
        }
        .mueble p {
            font-size: 0.9em;
            color: #666;
        }
        .detalles {
            display: none;
            margin-top: 10px;
        }
        .precio {
            font-weight: bold;
            color: #28a745; /* Verde para precios */
            font-size: 1.1em;
        }
        button {
            background: #007bff;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            margin-top: 10px;
        }
        button:hover {
            background: #0056b3;
        }
        .qr {
            text-align: center;
            margin: 30px 0;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .qr img {
            width: 150px;
            margin: 10px 0;
        }
        footer {
            background-color: #007bff;
            color: white;
            text-align: center;
            padding: 10px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
        footer p {
            margin: 0;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <header>
        <h1>MELACENTRO: MUEBLES Y ACABADOS S.A.C</h1>
        <p>Catálogo de Proyectos Realizados - Calidad y Diseño en Melamina</p>
    </header>
    
    <div class="filtro">
        <label>Filtrar por categoría: </label>
        <select id="categoriaFiltro">
            <option value="todos">Todos</option>
            <option value="cocina">Cocinas</option>
            <option value="dormitorio">Dormitorios</option>
            <option value="oficina">Oficinas</option>
        </select>
    </div>
    
    <div id="catalogo">
        <?php foreach ($muebles as $mueble): ?>
            <div class="mueble" data-categoria="<?php echo $mueble['categoria']; ?>">
                <img src="<?php echo $mueble['imagen']; ?>" alt="<?php echo $mueble['nombre']; ?>">
                <h3><?php echo $mueble['nombre']; ?></h3>
                <p><?php echo $mueble['descripcion']; ?></p>
                <button onclick="toggleDetalles(this)">Ver Detalles y Precio</button>
                <div class="detalles">
                    <p class="precio">Precio: <?php echo $mueble['precio']; ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="qr">
        <h3>Paga con Yape</h3>
        <img src="qr_yape.png" alt="QR de Yape">
        <p>Escanea para realizar el pago directamente.</p>
    </div>
    
    <footer>
        <p>&copy; 2023 MELACENTRO: MUEBLES Y ACABADOS S.A.C - Todos los derechos reservados.</p>
    </footer>
    
    <script>
        function toggleDetalles(button) {
            const detalles = button.nextElementSibling;
            detalles.style.display = detalles.style.display === 'block' ? 'none' : 'block';
        }
        
        document.getElementById('categoriaFiltro').addEventListener('change', function() {
            const categoria = this.value;
            const mueblesDiv = document.querySelectorAll('.mueble');
            mueblesDiv.forEach(mueble => {
                if (categoria === 'todos' || mueble.dataset.categoria === categoria) {
                    mueble.style.display = 'block';
                } else {
                    mueble.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>