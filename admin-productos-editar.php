<?php session_start();
if(isset($_SESSION["validado"])!=true){
    header("Location:index.php?ventrada=no");
}
include("includes/conexiones.php");

//  INSERTAR PRODUCTOS
if(isset($_POST["ctit"])){
    $tabla=$_POST["ccat"];
    $titulo=$_POST["ctit"];
    $foto=$_FILES["cfoto"]["name"];
    $precio=$_POST["cpre"];
    $texto=$_POST["ctex"];
    $medidas=$_POST["cmed"];
    $material=$_POST["cmat"];
    $disenador=$_POST["cdis"];
    $sql="INSERT INTO $tabla (titulo, foto, precio, texto, medidas, material, disenador) 
    VALUES ('$titulo','$foto', '$precio','$texto', '$medidas', '$material', '$disenador')";
    mysqli_query($con,$sql);
    ini_set('post_max_size','10M');
    ini_set('upload_max_filesize','10M');
    ini_set('max_execution_time','1000');
    ini_set('max_input_time','1000');
    copy($_FILES["cfoto"]["tmp_name"], "imagenes/$tabla/".$foto);
    header("Location:admin-productos.php?articulo=insertado");
}

// VER 
if(isset($_GET["vid"]) == true){ 
    $id=$_GET["vid"];
    $tabla=$_GET["vcat"];
    $sql="SELECT portada FROM $tabla WHERE (id=$id)";
    $resultado=mysqli_query($con,$sql);
    $fila=mysqli_fetch_array($resultado);
    if($fila["portada"] == 1){
        $sql="UPDATE $tabla SET portada = 0 WHERE (id=$id)";
    }else{
        $sql="UPDATE $tabla SET portada = 1 WHERE (id=$id)";
    }
    mysqli_query($con,$sql); 
    header("Location:admin-productos.php?vcat=$tabla");  
}

// MODIFICAR PRODUCTO
if(isset($_POST["cid"]) == true){
    $id=$_POST["cid"];
    $tabla=$_POST["ccat2"];
    $titulo=$_POST["ctit2"];
    $foto=$_FILES["cfoto2"]["name"];
    $precio=$_POST["cpre2"];
    $texto=$_POST["ctex2"];
    $medidas=$_POST["cmed2"];
    $material=$_POST["cmat2"];
    $disenador=$_POST["cdis2"];
    if ($foto=="") {
        $sql="UPDATE $tabla SET titulo='$titulo', precio=$precio,texto='$texto', medidas=$medidas, material='$material', disenador='$disenador' WHERE (id=$id)";
        mysqli_query($con,$sql);
    } else {
        $sql="SELECT foto FROM $tabla WHERE (id=$id)";
        $resultado=mysqli_query($con,$sql);
        $fila=mysqli_fetch_array($resultado);  
        $fotoeliminar=$fila["foto"];
        unlink("imagenes/$tabla/".$fotoeliminar); 
        $sql="UPDATE $tabla SET titulo='$titulo', foto='$foto', precio=$precio,texto='$texto', medidas=$medidas, material='$material', disenador='$disenador' 
        WHERE (id=$id)";
        mysqli_query($con,$sql);
        copy($_FILES["cfoto2"]["tmp_name"], "imagenes/$tabla/".$foto);
    }
    header("Location:admin-productos.php?vcat=$tabla");   
}

// ELIMINAR
if(isset($_GET["vide"])){
    $id=$_GET["vide"];
    $tabla=$_GET["vcat"];
    $sql="SELECT foto FROM $tabla WHERE (id=$id)";
    $resultado=mysqli_query($con,$sql);
    $fila=mysqli_fetch_array($resultado);
    $fotoeliminar=$fila["foto"];
    unlink("imagenes/$tabla/".$fotoeliminar);
    $sql="DELETE FROM $tabla WHERE (id = $id)";
    mysqli_query($con,$sql); 
    header("Location:admin-productos.php?vcat=$tabla");   
}