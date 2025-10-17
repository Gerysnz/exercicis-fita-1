<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fita 2 - Página 3</title>
</head>
<body>
    <h1>FITA 2 - Página 3</h1>

    <?php
    
    $opcion = $_GET['opcion'];

    
    if (empty($opcion)) {
        echo "<p>No seleccionaste ninguna opción.</p>";
    } else {
       
        $valor = $_GET[$opcion];
        echo "<p>El valor de <strong>$opcion</strong> es: <strong>$valor</strong></p>";
    }
    ?>
</body>
</html>
