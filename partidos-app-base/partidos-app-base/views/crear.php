<?php require "layout/header.php"; ?>
<body>
    <a href="index.php">Volver</a>
    <form action="index.php?accion=crear" method="post">
        <label for="eLoc">Equipo Local</label>
        <input type="text" name="eLoc"  id="eLoc">
        <label for="eVisi" >Equipo Visitante</label>
        <input type="text" name="eVisi" id="eVisi">
        <label for="liga">Liga</label>
        <input type="text" name="liga" id="liga">
        <label for="loca">Localizacion</label>
        <input type="text" name="loca" id="loca">
        <label for="fecha">Fecha</label>
        <input type="date" name="fecha" id="fecha">
        <label for="publico">Publico</label>
        <input type="number" name="publico" id="publico">
        <input type="submit" value="Enviar">
    </form>
</body>
<?php require "layout/footer.php" ?>