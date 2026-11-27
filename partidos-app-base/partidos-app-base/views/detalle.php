<?php require "layout/header.php"; ?>
<body>
    <table >
            <a href="../index.php">Volver</a>

      <?php foreach($partido as $p): ?>
        <tr>
            <td>
               <p><?=$p->equipo_local?> VS <?= $p->equipo_visitante ?></p> 
            </td>
            
            <td>
                <p><?= $p->estado?></p>
            </td>

            <td>
                <p><?= $p->liga?></p>
            </td>

            <?php if(isset($_SESSION["sesion"])): ?>
                <td>
                    <a href="index.php?accion=cambiarEstado&id=<?=$p->id?>">Cambiar Estado</a>
                </td>
                <td>
                    <a href="index.php?accion=eliminar&id=<?=$p->id?>">Eliminar</a>
                </td>
            <?php endif;?>
            <td>
                <a href="index.php?accion=ver&id=<?=$p->id?>">Ver Detalle</a>
            </td>
        </tr>
        <tr>
            
        </tr>
        <?php endforeach; ?>
        <?php if(isset($_SESSION["sesion"])): ?>
             <a href="index.php?accion=irCrear">Crear Nuevo Partido</a>   
        <?php endif;?>
      

    </table>
</body>
<?php require "layout/footer.php" ?>