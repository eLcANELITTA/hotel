<?php
// Establecer el tipo de contenido para asegurar la correcta visualización de caracteres
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserva Procesada</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #333; border-bottom: 2px solid #ccc; padding-bottom: 10px; }
        h2 { color: #555; margin-top: 20px; }
        ul { list-style: none; padding: 0; }
        li { background: #f4f4f4; margin-bottom: 8px; padding: 10px; border-radius: 4px; }
        strong { display: inline-block; width: 150px; }
        .volver { margin-top: 30px; }
    </style>
</head>
<body>
    <h1>✅ Confirmación de Datos de Reserva</h1>
    
<?php

// 1. Verificar si los datos han sido enviados usando el método GET.
// Comprobamos la existencia del campo 'nombre', que es obligatorio.
if (isset($_GET['nombre'])) {
    
    // 2. Recolección y saneamiento de datos.
    // Usamos htmlspecialchars() para evitar inyección de código al mostrar los datos.
    // Los nombres de las variables en $_GET[] deben coincidir con el 'name' del HTML.
    
    // Datos Personales
    $nombre = htmlspecialchars($_GET['nombre'] ?? 'N/A');
    $apellidos = htmlspecialchars($_GET['apellidos'] ?? 'N/A');
    $dni = htmlspecialchars($_GET['dni'] ?? 'N/A');
    
    // Datos de Estancia
    $habitacion = htmlspecialchars($_GET['Habitación'] ?? 'No Seleccionada');
    $num_personas = htmlspecialchars($_GET['numero_personas'] ?? 'N/A');
    $fecha_llegada = htmlspecialchars($_GET['fecha_llegada'] ?? 'N/A');
    $hora_llegada = htmlspecialchars($_GET['hora_llegada'] ?? 'N/A');
    
    // Manejo del Checkbox 'mascotas'.
    // Si la clave 'mascotas' existe en $_GET, el checkbox estaba marcado.
    $mascotas = isset($_GET['mascotas']) ? "Sí" : "No";

    
    // 3. Mostrar los datos recibidos al usuario.
    ?>

    <h2>Datos Personales Recibidos</h2>
    <ul>
        <li><strong>Nombre:</strong> <?php echo $nombre; ?></li>
        <li><strong>Apellidos:</strong> <?php echo $apellidos; ?></li>
        <li><strong>DNI:</strong> <?php echo $dni; ?></li>
    </ul>

    <h2>Datos de su Estancia Recibidos</h2>
    <ul>
        <li><strong>Tipo de Habitación:</strong> <?php echo $habitacion; ?></li>
        <li><strong>Número de Personas:</strong> <?php echo $num_personas; ?></li>
        <li><strong>Lleva Mascotas:</strong> <?php echo $mascotas; ?></li>
        <li><strong>Fecha de Llegada:</strong> <?php echo $fecha_llegada; ?></li>
        <li><strong>Hora de Llegada:</strong> <?php echo $hora_llegada; ?></li>
    </ul>

    <p>¡La información ha sido recibida correctamente mediante el **Método GET**!</p>
    
    <?php
    
} else {
    
    // 4. Mostrar mensaje de error si no se ha accedido a través del formulario.
    ?>
    <p style="color: red;">❌ **Error**: No se han recibido datos. Por favor, asegúrese de enviar el formulario.</p>
    <?php
    
}
?>

    <p class="volver"><a href="index.html">Volver al formulario</a></p>

</body>
</html>