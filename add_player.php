<?php
session_start();

// comprobamos si venimos del formulario
if (isset($_POST['add'])) {
   # var_dump($_POST);
	#recuperamos datos del formulario
   $nom = $_POST['nom'];
   $club = $_POST['club'];
   $nacionalidad = $_POST['nacionalidad'];
   $edad = $_POST['edad'];
   $estado = $_POST['estado'];
#guardamos los datos en un array de jugador
   $jugador['nom'] = $nom;
   $jugador['club'] = $club;
   $jugador['nacionalidad'] = $nacionalidad;
   $jugador['edad'] = $edad;
   $jugador['estado'] = $estado;
 
   $_SESSION['lista_jugadores'][] = $jugador;

  #volver al indice
  header('Location: index.php');
  exit();


    // Añadir al jugador al array de sesion
    // volver al indice

} else {

}
?>
<html>
<head>
    <title>Añadir jugador</title>
</head>
<body>
    <h1>Añadir jugador</h1>
    <form action="add_player.php" method="POST">
        Nombre: <input type="text" name="nom" /><br/>
        Club: <input type="text" name="club" /><br/>
        Nacionalidad: <input type="text" name="nacionalidad" /><br/>
        Edad: <input type="number" name="edad" /><br/>
        Estado: 
        <select name="estado">
            <option value="activo" selected>Activo</option>
            <option value="retirado">Retirado</option>
        </select><br/>
        <input type="submit" name="add" value="Añadir">
    </form>
    <br/>
    <a href="index.php">Inicio</a>
</body>
</html>
