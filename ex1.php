<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
    <style>
        .footer {
            background-color: lightblue;
            position: fixed;
            left: 0;
            display: flex;
            bottom: 0;
            width: 100%;
            height: 3em;
            text-align: center;
            padding-top: 1em;
        }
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




<h1> hola </h1>

<?php
#Esto es para ver errores, no usarlo.
#ini_set('display_errors', 1);
#ini_set('display_startup_errors', 1);
#error_reporting(E_ALL);
        

    echo "esto está hecho con PHP";

    for ($i = 0; $i <= 5; $i++) {
   echo $i;
}
 
?>


<table class = "table">

 <?php
    $filas = 5;
    $columnas = 5;

    for ($i = 0; $i < $filas; $i++) {
        echo "<tr>";
        for ($j = 0; $j < $columnas; $j++) {
            echo "<td>" . ($i + $j) . "</td>";
        }
        echo "</tr>";
    }
    ?>
    
    <?php
    
        for ($i = 0; $i < 5; $i++) {
          echo "<tr>";
        
          for ($j = 0; $j < 5; $j++) 
              echo "<td>" . ($j + $i) . "</td>";
          
          echo "</tr>";

      }
    ?>



</table>

<div class= "footer"> Footer </div>

</body>

</html>