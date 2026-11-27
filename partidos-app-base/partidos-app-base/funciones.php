<?php 
require "database.php";

function iniciarSesion($user, $pass, $usuarios){
    foreach($usuarios as $u){
        if($user===$u["nombre"] && $pass===$u["contrasenna"]){
            $_SESSION["sesion"]=$user;
            return null;
            break;
        }
    }
    return "Error: contraseña o usuario incorrecto";
}

function cambiarIdioma($idioma){
    if($idioma==="es"){;
        setcookie("idioma","es");
    }else{
        setcookie("idioma","eu");
    }
}

function eliminarPartido($id){
    $db=getDbConnection();
    $stmt=$db->prepare("DELETE from partidos where id=:id");
    $data=["id"=>$id];
    $stmt->execute($data);
    
}

function cambiarEstado($id){
    $db=getDbConnection();
    $stmt=$db->prepare("UPDATE partidos set estado='Finalizado' where id=:id");
    $data=["id"=>$id];
    $stmt->execute($data);
}

function crearPartido($eLoc,$eVisi,$liga,$loca,$fecha,$publico){
    $db=getDbConnection();
    $stmt=$db->prepare("INSERT INTO partidos (equipo_local, equipo_visitante, liga, localizacion, fecha, publico_asistente) VALUES (
                                    :eLoc, :eVisi, :liga, :loca, :fecha, :publico)");
    $data=["eLoc"=>$eLoc, "eVisi"=>$eVisi, "liga"=>$liga, "loca"=>$loca, "fecha"=>$fecha, "publico"=>$publico];
    $stmt->execute($data);
}

function buscarPorId($id){
    $db=getDbConnection();
    $stmt=$db->prepare("SELECT * from partidos where id=:id");
    $stmt->execute(["id"=>$id]);
    $partidos=$stmt->fetch(PDO::FETCH_OBJ);
}

function getAll(){
    $db=getDbConnection();
    $stmt=$db->prepare("SELECT * from partidos");
    $stmt->execute();
    $partidos=$stmt->fetchAll(PDO::FETCH_OBJ);
    
    

    return $partidos;
    
}












?>