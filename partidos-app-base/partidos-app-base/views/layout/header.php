<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partidos</title>
</head>
<header>
    <?php if($_COOKIE["idioma"]==="es"): ?>
        <h1>Partidos</h1>
    <?php else: ?>
        <h1>Partiduak</h1>
    <?php endif; ?>

    <?php if(isset($_SESSION["sesion"])): ?>
        <p>Bienvenido, <?= $_SESSION["sesion"]?> | <a href="index.php?accion=cerrar">Cerrar sesión</a></p>
    <?php else: ?>
        <form action="index.php?accion=iniciarSesion" method="post">
            <label for="usuario">Usuario: </label><input type="text" name="usuario" id="usuario">
            <label for="contrasenna">Contraseña: </label><input type="password" name="contrasenna" id="contrasenna">
            <input type="submit"value="iniciarSesion">
        </form>
        <?php if($mensajeSesion!=null):?><p><?=$mensajeSesion?></p><?php endif; ?>
    <?php endif;?>


</header>