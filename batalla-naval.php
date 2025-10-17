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
    <h1>BATALLA NAVAL</h1>
<!--el tablero batalla naval (battleship)-->
<table class="table">
<?php 
    $letras = 10;
    $numeros = 10;
    $barquito1 = array("3,2", "4,2", "1,8", "1,9" ,"1,10");

    echo "<tr><td></td>";
    for ($i = 1; $i <= $numeros; $i++) {
        echo "<td>$i</td>";
    }
    echo "</tr>";
    for ($i = 0; $i < $letras; $i++) {
        echo "<tr>";
        echo "<td>" . chr(65 + $i) . "</td>"; 
        for ($j = 1; $j <= $numeros; $j++) {
            $posicion_actual = "$i,$j";
            if (in_array ($posicion_actual, $barquito1)) {
                // Sí, aquí va el barco
                echo "<td>X</td>";
            } else {
                // No, celda vacía

                echo "<td></td>";
            } 
            
        }
        echo "</tr>";
    }



    


?>
</table>
</body>
</html>