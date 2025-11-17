<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Tabla 5x5</title>
  <style>
    table {
      border-collapse: collapse;
      margin: 20px;
    }
    td {
      border: 1px solid #333;
      padding: 5px;
      text-align: center;
      vertical-align: middle;
    }
    .subtabla td {
      border: 1px solid #888;
      padding: 2px 3px;
      font-size: 14px;
    }
  </style>
</head>
<body>

<?php
$filas = 5;
$columnas = 5;

echo "<table>\n";

for ($i = 0; $i < $filas; $i++) {

    echo "<tr>";

    // Fila 3 completamente vacía
    if ($i === 3) {
        for ($j = 1; $j <= $columnas; $j++) {
            echo "<td></td>";
        }
        echo "</tr>\n";
        continue;
    }

    // Índice lógico (salta la fila vacía)
    $idx = ($i > 3) ? $i - 1 : $i;

    for ($j = 1; $j <= $columnas; $j++) {

        // Columna 4 siempre vacía
        if ($j === 4) {
            echo "<td></td>";
            continue;
        }

        $numeros = [];

        switch ($j) {
            case 1:
                $numeros = [$idx];
                break;

            case 2:
                $numeros = [$idx, $idx + 1];
                break;

            case 3:
                $numeros = [$idx + 1, $idx + 2, $idx + 3];
                break;

            case 5:
                $numeros = [$idx, $idx + 1, $idx + 2, $idx + 3, $idx + 4];
                break;
        }

        echo "<td>";
        if (!empty($numeros)) {
            echo "<table class='subtabla'><tr>";
            foreach ($numeros as $n) {
                echo "<td>$n</td>";
            }
            echo "</tr></table>";
        }
        echo "</td>";
    }

    echo "</tr>\n";
}

echo "</table>\n";
?>

</body>
</html>
