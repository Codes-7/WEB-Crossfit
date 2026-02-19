<?php include "includes/conexiones.php";
$nombre = $_POST["cnom"];
$opinion = $_POST["copi"];
$id=$_POST["cid"];
$tabla=$_POST["ccat"];
$sql="INSERT INTO opiniones (id_pro,categoria,nombre,opinion,activo) 
VALUES ($id,'$tabla','$nombre','$opinion',0)";
mysqli_query($con,$sql);
header("Location:ficha-articulo.php?vcat=$tabla&vid=$id");  
?>