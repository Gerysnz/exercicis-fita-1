<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fita 2 - Página 2</title>
</head>
<body>
    <h1>Selecciona un campo</h1>
    <form action="fita2pg3.php" method="get">
        <select name="opcion">
            <option value="">Selecciona una opción</option>
            <option value="nombre">Nombre</option>
            <option value="apellido">Apellido</option>
            <option value="edad">Edad</option>
            <option value="direccion">Dirección</option>
            <option value="email">Email</option>
        </select><br><br>

       
        <input type="hidden" name="nombre" value="<?php echo $_POST['nombre']; ?>">
        <input type="hidden" name="apellido" value="<?php echo $_POST['apellido']; ?>">
        <input type="hidden" name="edad" value="<?php echo $_POST['edad']; ?>">
        <input type="hidden" name="direccion" value="<?php echo $_POST['direccion']; ?>">
        <input type="hidden" name="email" value="<?php echo $_POST['email']; ?>">

        <input type="submit" value="Ver valor">
    </form>
</body>
</html>
