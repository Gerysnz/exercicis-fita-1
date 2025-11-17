<?php
// Crear un array 9x9 inicializado con cadenas vacías
$sudoku = array_fill(0, 9, array_fill(0, 9, ''));

// Colocar 20 números aleatorios en distintas posiciones
$numeros_colocados = 0;
while ($numeros_colocados < 20) {
    $fila = rand(0, 8);
    $col = rand(0, 8);
    $num = rand(1, 9);

    if ($sudoku[$fila][$col] === '') {
        $sudoku[$fila][$col] = $num;
        $numeros_colocados++;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Sudoku PHP con líneas claras</title>
    <style>
        table {
            border-collapse: separate;
            border-spacing: 0;
            margin: 20px auto;
            /* Borde exterior grueso */
            border: 3px solid black;
        }
        td {
            width: 40px;
            height: 40px;
            padding: 0;
            /* Líneas internas ligeras para cada celda */
            border: 1px solid #999;
        }
        input {
            width: 100%;
            height: 100%;
            border: none;
            font-size: 18px;
            text-align: center;
            outline: none;
            box-sizing: border-box;
        }
        input[readonly] {
            background-color: #f5f5f5;
            font-weight: bold;
            cursor: default;
        }

        /* Líneas gruesas para los bloques 3x3 */

        /* Bordes derechos gruesos para columnas 3 y 6 (crear separación entre bloques) */
        td:nth-child(3), td:nth-child(6) {
            border-right: 3px solid black;
        }

        /* Bordes inferiores gruesos para filas 3 y 6 (crear separación entre bloques) */
        tr:nth-child(3) td, tr:nth-child(6) td {
            border-bottom: 3px solid black;
        }

        /* Eliminar bordes duplicados en los bordes exteriores */
        tr:first-child td {
            border-top: none;
        }
        tr:last-child td {
            border-bottom: none;
        }
        td:first-child {
            border-left: none;
        }
        td:last-child {
            border-right: none;
        }
    </style>
</head>
<body>

<form method="post" action="">
    <table>
        <?php for ($i = 0; $i < 9; $i++): ?>
            <tr>
                <?php for ($j = 0; $j < 9; $j++): ?>
                    <td>
                        <?php if ($sudoku[$i][$j] !== ''): ?>
                            <input type="text" name="celda_<?= $i ?>_<?= $j ?>" value="<?= $sudoku[$i][$j] ?>" readonly />
                        <?php else: ?>
                            <input type="text" maxlength="1" pattern="[1-9]" name="celda_<?= $i ?>_<?= $j ?>" />
                        <?php endif; ?>
                    </td>
                <?php endfor; ?>
            </tr>
        <?php endfor; ?>
    </table>
    <div style="text-align:center; margin-top: 10px;">
        <button type="submit">Enviar Sudoku</button>
    </div>
</form>

</body>
</html>
