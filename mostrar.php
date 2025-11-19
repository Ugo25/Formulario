<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Datos Recibidos</title>
</head>
<body>
    <h1>Datos Recibidos</h1>
    
    <?php
    if ($_POST) {
        echo "<h2>Datos del formulario:</h2>";
        
        foreach ($_REQUEST as $campo => $valor) {
            echo "<p><strong>$campo:</strong> ";
            
            if (is_array($valor)) {
                echo implode(", ", $valor);
            } else {
                echo $valor;
            }
            
            echo "</p>";
        }
        
        echo "<h3>Depuración:</h3>";
        echo "<pre>";
        print_r($_REQUEST);
        echo "</pre>";
        
        echo '<p><a href="index.html">Regresar</a></p>';
    } else {
        echo "<p>No hay datos recibidos</p>";
        echo '<p><a href="index.html">Volver al formulario</a></p>';
    }
    ?>
</body>
</html>