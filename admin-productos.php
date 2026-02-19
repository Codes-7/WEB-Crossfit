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
    <script src="js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500" rel="stylesheet"> 

    <link href="https://fonts.googleapis.com/css?family=Domine" rel="stylesheet"> 
    
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link href="admin-estilos.css" rel="stylesheet" type="text/css">
</head>
<script>

function eliminar(id,tabla){

Swal.fire({
  title: '¿Deseas eliminar este Producto?',
  text: "Una vez eliminado no se podrá recuperar",
  icon: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Eliminar',
  cancelButtonText: 'Cancelar'
}).then((result) => {
  if (result.isConfirmed) {
    window.location.replace("admin-productos-editar.php?vide="+id+"&vcat="+tabla);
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
        <h2>PRODUCTOS</h2>
        <article>
            <?php 
            if(isset($_GET["productos"])){
                if ($_GET["productos"]=="insertado"){
                    echo "<p class='ok'>Producto insertado.</p>";
                }
                if ($_GET["productos"]=="eliminado"){
                    echo "<p class='ok'>Producto eliminado.</p>";
                }
                if ($_GET["productos"]=="modificado"){
                    echo "<p class='ok'>Producto modificado.</p>";
            }
                
                } 
            ?>
              <?php
                        $tabla=$_GET["vcat"];
                        $sql= "SELECT * FROM $tabla ORDER BY id DESC";
                        $resultado=mysqli_query($con,$sql);
                    ?> 
            <h3 class="titulo"><?php echo strtoupper($tabla) ?></h3>
            <table cellspacing="0" class="tabla">       
                <thead>    
                    <th class="titular" scope="col" width="40%">Título</th>
                    <th scope="col" width="20%">Foto</th>
                    <th scope="col" width="10%">Precio</th>
                    <th scope="col" width="10%">Ver</th>
                    <th scope="col" width="10%">Editar</th>
                    <th scope="col" width="10%">Eliminar</th>          
                </thead>        
                <tbody>      
                       
                    <?php while($fila=mysqli_fetch_array($resultado)){ ?> 
                    <tr>
                        <td class="borde"><?php echo $fila["titulo"]; ?></td>
                        
                        <td><img src="imagenes/<?php echo $tabla?>/<?php echo $fila['foto']?>" class="img-responsive margin" style="width:40%">
                        </td>
                        <td><?php echo $fila["precio"]; ?>€</td>
                        <td>
                        <?php if($fila["portada"] == 1){ ?>
                                
                            <a href="admin-productos-editar.php?vcat=<?php echo $tabla ?>&vid=<?php echo $fila['id']; ?>">
                                <img src="imagenes/iconos/ver.svg" width="35">
                            </a>
                                
                        <?php } else { ?>
                                
                            <a href="admin-productos-editar.php?vcat=<?php echo $tabla ?>&vid=<?php echo $fila['id']; ?>">
                                <img src="imagenes/iconos/no-ver.svg" width="35">
                            </a>
                                
                        <?php } ?>   
                        </td>
                        <td>
                            <a href="admin-productos-mod.php?vcat=<?php echo $tabla ?>&vidm=<?php echo $fila['id']; ?>">
                                <img src="imagenes/iconos/editar.svg" width="35">
                            </a>
                        </td>
                        <td>
                            <a href="javascript:eliminar(<?php echo $fila['id'];?>,'<?php echo $tabla?>')">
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