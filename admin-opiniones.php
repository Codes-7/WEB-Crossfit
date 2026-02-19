<?php session_start();
if(isset($_SESSION["validado"])!=true){
    header("Location:index.php?ventrada=no");
}
include "includes/conexiones.php"; ?>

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

<script>

function eliminar(id){
//Swal.fire(id) 
Swal.fire({
  title: '¿Deseas eliminar esta opinión?',
  text: "Una vez eliminado no se podrá recuperar",
  icon: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Eliminar',
  cancelButtonText: 'Cancelar'
}).then((result) => {
  if (result.isConfirmed) {
    window.location.replace("admin-opiniones-editar.php?vide="+id);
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
<article>
 
 <h2> OPINIONES </h2>
 
<?php 
   if(isset($_GET["opiniones"])){
        if ($_GET["opiniones"]=="eliminado"){
            echo "<p class='ok'>Opinión eliminada</p>";
        }
        if ($_GET["opiniones"]=="modificado"){
            echo "<p class='ok'>Opinión desactivada</p>";
        }
    } 
?>
    
    
<h3 class="not-h2">OPINIONES FRONT END</h3><br>
             
 <table cellspacing="0" class="tabla">
           
    <thead>
        <th scope="col" width="5%">Nº</th> 
        <th scope="col" width="10%">Fecha</th>
        <th scope="col" width="10%">Nombre</th>
        <th scope="col" width="65%">Mensaje</th>
        <th scope="col" width="5%">Eliminar</th>
        <th scope="col" width="5%">On</th>
    </thead>
           
    <tbody>
        
<?php
$_pagi_sql= "SELECT * FROM opiniones WHERE (activo = 1) ORDER BY Fecha DESC";
$_pagi_cuantos = 5;
$_pagi_nav_primera = "";
$_pagi_nav_ultima = "";
$_pagi_separador = "";

include "includes/paginar_es.php"; 

$contador = 0;
while($fila=mysqli_fetch_array($_pagi_result)){ 
$contador++ 
?>   
    <tr>       
        <td class="borde"><?php echo $contador; ?></td>
        <td><?php echo date("j/M/Y", strtotime($fila["fecha"]))?></td>
        <td><?php echo $fila["nombre"]; ?></td>
        <td><?php echo truncate_words($fila["opinion"],"50"); ?></td>
        <td>
            <a href="javascript:eliminar(<?php echo $fila['id']; ?>)">
                <img src="imagenes/iconos/borrar.svg" width="35">
            </a>
        </td> 
        <td>
        <a href="admin-opiniones-editar.php?vido=<?php echo $fila['id']?>">
            <img src="imagenes/iconos/ver.svg" width="35">
        </a>
        </td>
    </tr>    
<?php } ?> 
            
    </tbody>
 
</table>
    
<p class="paginador"><?php echo $_pagi_navegacion;?> </p>

  
<h3 class="not-h2">OPINIONES DESACTIVADAS</h3><br>             
 <table cellspacing="0" class="tabla">
           
           <thead>
               
               <th scope="col" width="5%">Nº</th> 
               <th scope="col" width="10%">Fecha</th>
               <th scope="col" width="10%">Nombre</th>
               <th scope="col" width="65%">Mensaje</th>
               <th scope="col" width="5%">Eliminar</th>
                <th scope="col" width="5%">Off</th>
           </thead>
           
        <tbody>

<?php
$sql= "SELECT * FROM opiniones WHERE (activo = 0) ORDER BY Fecha DESC";
$resultado=mysqli_query($con,$sql);

$contador = 0;
while($fila=mysqli_fetch_array($resultado)){ 
$contador++ 
?>
        
    <tr>
        <td class="borde"><?php echo $contador; ?></td>
        <td><?php echo date("j/M/Y", strtotime($fila["fecha"]))?></td>
        <td><?php echo $fila["nombre"]; ?></td>
        <td><?php echo truncate_words($fila["opinion"],"20"); ?></td>
        <td>
            <a href="javascript:eliminar(<?php echo $fila['id']; ?>)">
            <img src="imagenes/iconos/borrar.svg" width="35">
            </a>
        </td>  
        <td>
            <a href="admin-opiniones-editar.php?vidm=<?php echo $fila['id']?>">
            <img src="imagenes/iconos/no-ver.svg" width="35">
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
