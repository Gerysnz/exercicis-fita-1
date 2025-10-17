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
    for ($j = 1; $j <= $columnas; $j++) {

        if ($i === 3 || $j === 4) {
            echo "<td></td>";
            continue;
        }
        $numeros = [];
        switch ($j) {
            case 1:
                $numeros = [$i];
                break;
            case 2:
                $numeros = [$i, $i + 1];
                break;
            case 3:
                $numeros = [$i + 1, $i + 2, $i + 3];
                break;
            case 5:
                $numeros = [$i, $i + 1, $i + 2, $i + 3, $i + 4];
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
