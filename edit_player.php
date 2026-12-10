<?php
session_start();

# Si venimos del formulario
if (isset($_POST['edit'])){
    # Guardar datos
   
    # recuperamos los datos del formulario
    $nom = $_POST['nom'];
    $club = $_POST['club'];
    $nacionalidad = $_POST['nacionalidad'];
    $edad = $_POST['edad'];
    $estado = $_POST['estado'];
    $posicion = $_POST['id'];

    # Guardamos los datos en un array de jugador
    $jugador['nom'] = $nom;
    $jugador['club'] = $club;
    $jugador['nacionalidad'] = $nacionalidad;
    $jugador['edad'] = $edad;
    $jugador['estado'] = $estado;

    # Guardar en la misma posicion del array el jugador modificado
    $_SESSION['lista_jugadores'][$posicion] = $jugador;

    #Volver al inicio
    header('Location: index.php');
    exit();

# Sinó, mostrar formulario
} else {    
# Recuperar la posicion pasada por parametro
$posicion = $_GET['id'];

# Recuperar el jugador de la posicion correspondiente
$jugador = $_SESSION['lista_jugadores'][$posicion];



?>
<html>
<head>
<title>Modificar jugador</title>
</head>
<body>
<h1>Modificar jugador</h1>
<form action="edit_player.php" method="POST">
    <input type="hidden" name="posicion" value="<?= $posicion ?>" />
Nombre:<input type="text" name="nom" value="<?= $jugador['nom'] ?>" /> <br/>
Club:<input type="text" name="club" value="<?= $jugador['club'] ?>" /> <br/>
Nacionalidad:<input type="text" name="nacionalidad" value="<?= $jugador['nacionalidad'] ?>" /> <br/>
Edad:<input type="text" name="edad" value="<?= $jugador['edad'] ?>" /> <br/>
Estado:<select name="estado">
<?php
if ($jugador['estado'] == "activo") {
?>
    <option value="activo" selected>Activo</option>
    <option value="retirado">Retirado</option>
<?php } else { ?>
    <option value="activo" selected>Activo</option>
    <option value="retirado">Retirado</option>
<?php
}
?>
</select> <br/>
<input type="submit" name="edit" value="Modificar">
</form>
<br/>
<a href="index.php">Inicio</a>



</body>
</html>
<?php
}
?>
