<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
          .table {
            border-collapse: collapse;
             margin-top: 1em;
        }

        .table td {
            border: 1px solid black;  
            padding: 8px;
            text-align: center;
            width: 40px;
        }

    </style>
</head>
<body>
<!-- Crear tablero batalla naval (battleship)-->
<table class="table">
<?php 
    $filas = 10;
    $columnas = 10;
    echo "<tr><td></td>";
    for ($i = 1; $i <= $columnas; $i++) {
        echo "<td>$i</td>";
    }
    echo "</tr>";
    for ($i = 0; $i < $filas; $i++) {
        echo "<tr>";
        echo "<td>" . chr(65 + $i) . "</td>"; 
        for ($j = 1; $j <= $columnas; $j++) {
            echo "<td></td>";
        }
        echo "</tr>";
    }





?>
</table>
</body>
</html>