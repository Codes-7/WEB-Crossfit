<?php session_start();
if(isset($_SESSION["validado"])!=true){
    header("Location:index.php");
}
include "includes/conexiones.php";
// INSERTAR 
if(isset($_POST["ctit"]) == true){
    $titulo=$_POST["ctit"];
    $desarrollo=$_POST["cdes"];
    $sql="INSERT INTO eventos (Titulo, Texto, Activo) 
    VALUES ('$titulo', '$desarrollo', 0)";
    mysqli_query($con,$sql);
    header("Location:admin-index.php?portada=insertado");   
}


// MODIFICAR
if(isset($_GET["vidm"]) == true){ 
    $id=$_GET["vidm"];
    $sql="SELECT Activo FROM eventos WHERE (id=$id)";
    $resultado=mysqli_query($con,$sql);
    $fila=mysqli_fetch_array($resultado);
    if($fila["Activo"] == 1){
        $sql="UPDATE eventos SET Activo = 0 WHERE (id=$id)";
    }else{
        $sql="UPDATE eventos SET Activo = 1 WHERE (id=$id)";
    }
    mysqli_query($con,$sql); 
    header("Location:admin-index.php?portada=actualizado");  
}

// ELIMINAR
if(isset($_GET["vide"]) == true){
    $id=$_GET["vide"];
    $resultado=mysqli_query($con,$sql);
    $fila=mysqli_fetch_array($resultado);
    $sql="DELETE FROM eventos WHERE (id = $id)";
    mysqli_query($con,$sql); 
    header("Location:admin-index.php?portada=eliminado");   
}

?>