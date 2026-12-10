<?php
session_start();

# Recuperar el identificador
$posicion = $_GET['id'];

# Brorrar la posicion del array en sesion
unset($_SESSION['lista_jugadores'][$posicion]);

#volver al indice

header ("Location: index.php");
exit();
?>
