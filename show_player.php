<?php
session_Start();
?>
<html>
<head>
	<title> Ver detalles jugadores </title>
</head>
<body>

<?php

#Recuperar la posicion pasada por parametro
$posicion = $_GET['id'];

#Recuperar el jugador de la posicion correspondiente
$jugador = $_SESSION['lista_jugadores'][$posicion];

#Mostrar los datos:
?>

<h1>Detalles jugador</h1>
<ul>
	<li>Nombre: <?= $jugador['nom'] ?> </li>
	<li>Club :<?= $jugador['club'] ?> </li>
	<li>Nacionalidad: <?= $jugador['nacionalidad'] ?> </li>
	<li>Edad: <?= $jugador['edad'] ?> </li>
	<li>Estado: <?= $jugador['estado'] ?> </li>


</ul>
<br/>
<a href="index.php">Inicio</a>


</body>
</html>
