<?php session_start();
if(isset($_SESSION["validado"])!=true){
    header("Location:index.php?ventrada=no");
}
include("includes/conexiones.php"); ?>

<!DOCTYPE html>
<html lang="es">

<head> 
    <meta charset="UTF-8">
    <title>zona-admin</title>
    
    <meta name="viewport" content="width-device-width, initial-scale=1, maximun-scale=1, user-scalable=no">

    <script type="text/javascript" src="js/jquery-3.1.1.min.js"></script>

    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500" rel="stylesheet"> 

    <link href="https://fonts.googleapis.com/css?family=Domine" rel="stylesheet"> 
    
      <!-- 
        la página web de sweetalert
        https://sweetalert2.github.io/#examples 
    -->
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <link href="admin-estilos.css" rel="stylesheet" type="text/css">
    
    
</head>


<?php include "includes/truncate.php" ; ?>


<body>

<div id="menu">
  
    <header>
        <?php include "includes/admin-header.php" ; ?>
    </header>
   
    <nav>
        <?php include "includes/admin-menu.php" ; ?>
    </nav>
      
</div>
       
        
<div class="container">
<section>
<h2> BLOG </h2>

<article>
 
<h3 class="not-h2">MODIFICAR ARTÍCULO</h3>
<br>  
  

<?php
    $id=$_GET["vidm"];
    $sql= "SELECT * FROM c_blog WHERE (id_blog=$id)";
    $resultado=mysqli_query($con,$sql);
    $fila=mysqli_fetch_array($resultado);
?>
<form id="admin-form" name="admin-form" action="admin-blog-editar.php" method="post" enctype="multipart/form-data">
          
    <label>Titulo</label><br>
    <input type="text" name="ctit2" value="<?php echo $fila['titulo_blog']; ?>" required>
    <br><br>      
    <label>Desarrollo</label><br>
    <textarea type="text" name="cdes2" required> <?php echo $fila['desarrollo']; ?> </textarea>
    <br><br>
    <td><img src="imagenes/fotoblog/<?php echo $fila['foto_blog']?>" class="img-responsive margin" style="width:40%">
    <br><br>

    <label>Foto</label><br>
    <input type="file" name="cfoto2">
    <br><br>
    <input type="hidden" name="cid" value="<?php echo $fila['id_blog']?>">
    <input class="botonbuscar" type="submit" value="Modificar">
            
</form>
 

    
</article>
</section>

</div>
   
<footer>
    
    <p>RANPU SKATE</p>
    
    
</footer>
    
    
    
    
<script>
          
        $(document).ready(function(){
            
            $("ul li ul").hide(); // ocultar ul hijos
            
            $("#abrir").click(function(){
                $("ul li ul").slideDown(1000);
            });
            $("#cerrar").click(function(){
                $("ul li ul").slideUp(1000); // recoger todas las sublistas
            });
            $(".con").click(function(){ // al pinchar en el li con submenu
                $(this).children("ul").slideToggle(1000); // desplegar ul hijo
            });
            
 
        });
 

</script>

<?php mysqli_close($con); ?>

</body>

</html>
