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
    $barcos = [
        ["3,2", "4,2"],               // vertical
        ["1,8", "1,9", "1,10"],       // orizontal
        ["6,5", "7,5", "8,5", "9,5"]  // vertical
    ];
    
//otra manera de definir los barcos, aunque implica cambiar algo más el código.
   //$barcos = [
    //[[3,2], [4,2]],               // vertical
    //[[1,8], [1,9], [1,10]],       // horizontal
    //[[6,5], [7,5], [8,5], [9,5]]  // vertical
   // ];  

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
            $hay_barco = false;
            foreach ($barcos as $barco) {
                if (in_array($posicion_actual, $barco)) {
                    // Sí, aquí va el barco
                    $hay_barco = true;
                    break;
                }
            }
            if ($hay_barco) {
                //pues si hay barco lo relleno la celda con X.
                echo "<td>X</td>";} 
            else {
                // No hay barco, pues celda vacía
                echo "<td></td>";
            } 
            
        }
        echo "</tr>";
    }



    


?>
</table>
</body>
</html>