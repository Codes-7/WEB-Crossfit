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
<h2> PRODUCTOS </h2>

<article>
 
<h3 class="not-h2">MODIFICAR PRODUCTOS</h3>
<br>  
  

<?php
    $id=$_GET["vidm"];
    $tabla=$_GET["vcat"];
    $sql= "SELECT * FROM $tabla WHERE (id=$id)";
    $resultado=mysqli_query($con,$sql);
    $fila=mysqli_fetch_array($resultado);
?>
<form id="admin-form" name="admin-form" action="admin-productos-editar.php" method="post" enctype="multipart/form-data">
          
    <label>Titulo</label><br>
    <input type="text" name="ctit2" value="<?php echo $fila['titulo']; ?>" required>
    <br><br>  
    <label>Foto</label><br>
    <input type="file" name="cfoto2" value="<?php echo $fila['foto']; ?>">
    <br><br>
    <label>Precio</label><br>
    <input type="text" name="cpre2" value="<?php echo $fila['precio']; ?>" required>
    <br><br>
    <label>Texto</label><br>
    <input type="text" name="ctex2" value="<?php echo $fila['texto']; ?>" required>
    <br><br>
    <label>Medidas</label><br>
    <input type="text" name="cmed2" value="<?php echo $fila['medidas']; ?>" required>
    <br><br>
    <label>Material</label><br>
    <input type="text" name="cmat2" value="<?php echo $fila['material']; ?>" required>
    <br><br>
    <label>Diseñador</label><br>
    <input type="text" name="cdis2" value="<?php echo $fila['disenador']; ?>" required>
    <br><br>          
    <input type="hidden" name="cid" value="<?php echo $fila['id']?>">
    <input type="hidden" name="ccat2" value="<?php echo $tabla?>">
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
