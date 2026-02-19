<?php session_start();
if(isset($_SESSION["validado"])!=true){
    header("Location:index.php?ventrada=no");
}
include("includes/conexiones.php");

//  INSERTAR NOTICIA
if(isset($_POST["ctit"])){
    $titulo=$_POST["ctit"];
    $desarrollo=$_POST["cdes"];
    $foto=$_FILES["cfoto"]["name"];
    $sql="INSERT INTO c_blog (titulo_blog, desarrollo, foto_blog, fecha) 
    VALUES ('$titulo', '$desarrollo', '$foto', NOW())";
    mysqli_query($con,$sql);
    ini_set('post_max_size','10M');
    ini_set('upload_max_filesize','10M');
    ini_set('max_execution_time','1000');
    ini_set('max_input_time','1000');
    copy($_FILES["cfoto"]["tmp_name"], "imagenes/fotoblog/".$foto);
    header("Location:admin-blog.php?articulo=insertado");
}

//  ELIMINAR NOTICIA
if(isset($_GET["vide"])){
    $id=$_GET["vide"];
    $sql="SELECT foto_blog FROM c_blog WHERE (id_blog=$id)";
    $resultado=mysqli_query($con,$sql);
    $fila=mysqli_fetch_array($resultado);  
    $fotoeliminar=$fila["foto_blog"];
    unlink("imagenes/fotoblog/".$fotoeliminar);   
    $sql="DELETE FROM c_blog WHERE (id_blog = $id)";
    mysqli_query($con,$sql);
    header("Location:admin-blog.php?articulo=eliminado");  
}

// MODIFICAR NOTICIA
if(isset($_POST["cid"]) == true){
    $id=$_POST["cid"];
    $titulo=$_POST["ctit2"];
    $desarrollo=$_POST["cdes2"];
    $foto=$_FILES["cfoto2"]["name"];
    if ($foto=="") {
        $sql="UPDATE c_blog SET titulo_blog='$titulo',desarrollo='$desarrollo' WHERE (id_blog=$id)";
        mysqli_query($con,$sql);
    } else {
        $sql="SELECT foto_blog FROM c_blog WHERE (id_blog=$id)";
        $resultado=mysqli_query($con,$sql);
        $fila=mysqli_fetch_array($resultado);  
        $fotoeliminar=$fila["foto_blog"];
        unlink("imagenes/fotoblog/".$fotoeliminar); 
        $sql="UPDATE c_blog SET titulo_blog=' $titulo',desarrollo='$desarrollo',foto_blog='$foto' 
        WHERE (id_blog=$id)";
        mysqli_query($con,$sql);
        copy($_FILES["cfoto2"]["tmp_name"], "imagenes/fotoblog/".$foto);
    }
    header("Location:admin-blog.php?articulo=modificado");   
}

?>