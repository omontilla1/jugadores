<?php
session_start();
?>
<html>
<head>
<title>Listado jugadores</title>
</head>
<body>
<h1>Listado jugadores</h1>

<?php
if ($_SESSION['lista_jugadores']) {
	echo "<ul>";
	# Mostrar el listado de jugadores
	foreach ($_SESSION['lista_jugadores'] as $posicion => $jugador){

	echo "<li>".$jugador['nom']." : ".$jugador['nacionalidad'];
	echo " [ <a href='show_player.php?id=$posicion'>Detalles</a> ]";
	echo " [ <a href='edit_player.php?id=$posicion'>Modificar</a> ]";
	echo " [ <a href='del_player.php?id=$posicion'>Borrar</a> ]";
	echo "</li>";
}
echo "</ul>";

} else {

	echo "Lista de jugadores vacia.";
}
?>

<a href="add_player.php">Añadir jugador</a> | <a href="reset.php">Borrar lista</a>
</body>
</html>
