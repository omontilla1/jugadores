<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado jugadores por nacionalidad</title>
</head>
<body>
    <?php
    $nacionalidad = $_GET['nacionalidad'] ?? null;

    if (empty($nacionalidad)) {
        echo "<p>Error en la navegación. No se ha enviado el parámetro requerido.</p>";
    } else {
    ?>
        <h1>Listado jugadores por nacionalidad: <?= $nacionalidad ?></h1>

        <?php
        if (!empty($_SESSION['lista_jugadores'])) {
            echo "<ul>";
            
            foreach ($_SESSION['lista_jugadores'] as $posicion => $jugador) {
                if (strtolower($nacionalidad) === strtolower($jugador['nacionalidad'])) {
                    echo "<li>" . $jugador['nom'] . " : " . $jugador['nacionalidad'] . "</li>";
                }
            }
            
            echo "</ul>";
        } else {
            echo "<p>Lista de jugadores vacía.</p>";
        }
    }
    ?>
    <br/>
    <a href="index.php">Volver a inicio</a>
</body>
</html>
