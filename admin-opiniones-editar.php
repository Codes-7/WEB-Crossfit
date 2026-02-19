<?php session_start();
if(isset($_SESSION["validado"])!=true){
    header("Location:index.php?ventrada=no");
}
include "includes/conexiones.php";

// ELIMINAR
if(isset($_GET["vide"]) == true){
    $id=$_GET["vide"];
    $sql="DELETE FROM opiniones WHERE (id = $id)";
    mysqli_query($con,$sql);
    header("Location:admin-opiniones.php?opinion=eliminada");
}

// ACTUALIZAR OCULTAR
if(isset($_GET["vido"])){
    $id=$_GET["vido"];  
     $sql="UPDATE opiniones SET activo = 0 WHERE (id = $id)";
    mysqli_query($con,$sql);
    header("Location:admin-opiniones.php?opinion=modificada");
}

// ACTUALIZAR MOSTRAR
if(isset($_GET["vidm"])){
    $id=$_GET["vidm"];  
     $sql="UPDATE opiniones SET activo = 1 WHERE (id = $id)";
    mysqli_query($con,$sql);
    header("Location:admin-opiniones.php?opinion=modificada");
}

?>