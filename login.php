<?php session_start();
include "includes/conexiones.php";
$usuario = $_POST["cnombre"];
$clave = $_POST["cclave"];
$sql="SELECT * FROM adminskate WHERE (usuario='$usuario') AND (clave='$clave')";
$resultado=mysqli_query($con,$sql);
if(mysqli_num_rows($resultado)>0){
$fila=mysqli_fetch_array($resultado);
$_SESSION["usuario"]=$fila["usuario"];
$_SESSION["validado"]="ok";
header("Location:admin-index.php");
}else{
header("Location:index.php");
}
?>