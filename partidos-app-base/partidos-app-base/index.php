<?php
require "funciones.php";


session_start();
if(!isset($_COOKIE["idioma"])){
    setcookie("idioma","es");
}

$usuarios=array(
    "user1"=>array(
        "nombre"=>"user1",
        "contrasenna"=> "123Abc"
    ),
    "user2"=>array(
        "nombre"=>"user2",
        "contrasenna"=> "123Abc"
    ),
    "admin"=>array(
        "nombre"=>"admin",
        "contrasenna"=> "123Abc"
    )
);


$mensajeSesion=null;
$accion=$_GET["accion"]??null;


switch($accion){
    case "iniciarSesion":
        $user=$_POST["usuario"]?? null;
        $pass=$_POST["contrasenna"]?? null;
        $mensajeSesion=iniciarSesion($user, $pass, $usuarios);
        break;
    case "cerrar":
        session_unset();
        break;
    case "idioma":
        $idioma=$_POST["idioma"]?? null;
        cambiarIdioma($idioma); 
        break;
    case "eliminar":
        $id=$_GET["id"]?? null;
        eliminarPartido($id);
        break;
    case "cambiarEstado":
        $id=$_GET["id"]?? null;
        cambiarEstado($id);
        break;  
    case "irCrear":
        require "views/crear.php";
        die();
        break;
    case "crear":
        $eLoc=$_POST["eLoc"]??null;
        $eVisi=$_POST["eVisi"]??null;
        $liga=$_POST["liga"]??null;
        $loca=$_POST["loca"]?? null;
        $fecha=$_POST["fecha"]??null;
        $publico=$_POST["publico"]??null;
        crearPartido($eLoc,$eVisi,$liga,$loca,$fecha,$publico);
        break;
    case "ver":
        $id=$_GET["id"]??null;
        $partido=buscarPorId($id);
        require "views/detalle.php";
        die();
        break;
    

}


$partidos=getAll();











require "views/index.view.php";
?>