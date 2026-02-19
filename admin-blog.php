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

function eliminar(id){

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
    window.location.replace("admin-blog-editar.php?vide="+id);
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
        <h2>BLOG</h2>
        <article>
            <?php 
            if(isset($_GET["blog"])){
                if ($_GET["blog"]=="insertado"){
                    echo "<p class='ok'>Entrada insertada.</p>";
                }
                if ($_GET["blog"]=="eliminado"){
                    echo "<p class='ok'>Entrada eliminada.</p>";
                }
                if ($_GET["blog"]=="modificado"){
                    echo "<p class='ok'>Entrada modificada.</p>";
            }
                
                } 
            ?>
            <h3 class="not-h2">INSERTAR ARTÍCULO</h3>
            <br>
            <form id="admin-form" name="admin-form" action="admin-blog-editar.php" method="post" enctype="multipart/form-data">            
                <label>Titulo</label><br>
                <input type="text" name="ctit" required>
                <br><br> 
                    
                <label>Desarrollo</label><br>
                <textarea type="text" name="cdes" required></textarea>
                <br><br>
                    
                <label>Foto</label><br>
                <input type="file" name="cfoto" required>
                <br><br>
                    
                <input class="botonbuscar" type="submit" value="Insertar">         
            </form>
            <h3 class="titulo">GESTIONAR ARTÍCULOS</h3>
            <table cellspacing="0" class="tabla">       
                <thead>    
                    <th scope="col" width="10%">Fecha</th>
                    <th class="titular" scope="col" width="50%">Título</th>
                    <th scope="col" width="20%">Foto</th>
                    <th scope="col" width="10%">Editar</th>
                    <th scope="col" width="10%">Eliminar</th>          
                </thead>        
                <tbody>      
                    <?php
                        $sql= "SELECT * FROM c_blog ORDER BY id_blog DESC";
                        $resultado=mysqli_query($con,$sql);
                    ?>      
                    <?php while($fila=mysqli_fetch_array($resultado)){ ?> 
                    <tr>
                        <td class="borde"><?php echo $fila["fecha"]; ?></td>
                        <td><?php echo $fila["titulo_blog"]; ?></td>
                        <td><img src="imagenes/fotoblog/<?php echo $fila['foto_blog']?>" class="img-responsive margin" style="width:40%">
                        </td>
                        <td>
                            <a href="admin-blog-mod.php?vidm=<?php echo $fila['id_blog']; ?>">
                                <img src="imagenes/iconos/editar.svg" width="35">
                            </a>
                        </td>
                        <td>
                            <a href="javascript:eliminar(<?php echo $fila['id_blog']; ?>)">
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