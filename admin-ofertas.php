<?php session_start();
if(isset($_SESSION["validado"]) != true){
    header("Location:index.php");
}
include "includes/conexiones.php"; 
?>
<!DOCTYPE html>
<html lang="es">

<head> 
    <meta charset="UTF-8">
    <title>zona-admin</title>
    
    <meta name="viewport" content="width-device-width, initial-scale=1, maximun-scale=1, user-scalable=no">

    <script type="text/javascript" src="js/jquery-3.7.1.js"></script>

    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500" rel="stylesheet"> 

    <link href="https://fonts.googleapis.com/css?family=Domine" rel="stylesheet"> 
    
    <!-- 
        la página web de sweetalert
        https://sweetalert2.github.io/#examples 
    -->
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link href="admin-estilos.css" rel="stylesheet" type="text/css">
    



</head>


<script>

function eliminar(id){

Swal.fire({
  title: 'Deseas eliminar este Producto?',
  text: "Una vez eliminado no se podrá recuperar",
  icon: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Eliminar',
  cancelButtonText: 'Cancelar'
}).then((result) => {
  if (result.isConfirmed) {
    window.location.replace("admin-ofertas-editar.php?vide="+id);
  } else {
    Swal.fire('No se eliminará')
}
})  
    
}
  
</script>

<?php include "includes/truncate.php"; ?>


<body>

<div id="menu">
  
    <header>
        <?php include "includes/admin-header.php"; ?>
    </header>
   
    <nav>
        <?php include "includes/admin-menu.php"; ?>
    </nav>
      
</div>
       
        
<div class="container">

<section> 
<h2> OFERTAS </h2>
   
<?php 

if(isset($_GET["ofertas"])){
    
        if ($_GET["ofertas"]=="insertado"){
             echo "<p class='ok'>Oferta insertada.</p>";
        }

        if ($_GET["ofertas"]=="actualizado"){
             echo "<p class='ok'>Oferta actualizada.</p>";
        }

         if ($_GET["ofertas"]=="eliminado"){
             echo "<p class='ok'>Oferta eliminada.</p>";
        }   
}

?>

<article>
 
<h3 class="not-h2">INSERTAR PRODUCTOS</h3>
            <br>
            <form id="admin-form" name="admin-form" action="admin-ofertas-editar.php" method="post" enctype="multipart/form-data">            
            <label>Categoría</label><br> <br>
                <label>Titulo</label><br>
                <input type="text" name="ctit" required>
                <br><br>  
                <label>Foto</label><br>
                <input type="file" name="cfoto" required>
                <br><br>
                <label>Precio</label><br>
                <input type="text" name="cpre" required>
                <br><br>
                <label>Texto</label><br>
                <input type="text" name="ctex" required>
                <br><br>
                <label>Medidas</label><br>
                <input type="text" name="cmed" required>
                <br><br>
                <label>Material</label><br>
                <input type="text" name="cmat" required>
                <br><br>
                <label>Diseñador</label><br>
                <input type="text" name="cdis" required>
                <br><br>
                    
                <input class="botonbuscar" type="submit" value="Insertar">         
            </form>
     
        </article>
    </section>
 

 
<h3 class="titulo">GESTIONAR OFERTAS</h3>
 
 <table cellspacing="0" class="tabla">
           
    <thead>
        <th scope="col" width="10%">Nº</th>
        <th scope="col" width="25%">Titulo</th>
        <th scope="col" width="35%">Portada</th>
        <th scope="col" width="10%">Precio</th>
        <th scope="col" width="10%">Modificar</th>
        <th scope="col" width="10%">Eliminar</th>
    </thead>
           
    <tbody>
            
    <?php
        $sql= "SELECT * FROM ofertas ORDER BY id DESC";
        $resultado=mysqli_query($con,$sql);
        $contador = 0;
        while($fila=mysqli_fetch_array($resultado)){ 
        $contador++;
    ?>
            
    <tr>             
        <td class="borde"><?php echo $contador; ?></td>
        <td><?php echo $fila["titulo"]; ?></td>
        <td>
        <img src="imagenes/ofertas/<?php echo $fila['foto']?>" width="150">
        </td>
        <td><?php echo $fila["precio"]; ?>€</td>
        <td>
            <a href="admin-ofertas-mod.php?>&vidm=<?php echo $fila['id']; ?>">
                <img src="imagenes/iconos/editar.svg" width="35">
            </a>
        </td>  
        <td>
        <a href="javascript:eliminar(<?php echo $fila['id'] ?>)">
            <img src="imagenes/iconos/borrar.svg" width="30">
        </a>
        </td>
                
    </tr>
                
    <?php } ?> 
            
    </tbody>
 
</table>

</article>
</section>

</div>
   
<footer>
    <p>Ranpu Skate</p>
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
