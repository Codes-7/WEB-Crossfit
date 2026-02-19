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
  title: '¿Deseas eliminar este evento?',
  text: "Una vez eliminado no se podrá recuperar",
  icon: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Eliminar',
  cancelButtonText: 'Cancelar'
}).then((result) => {
  if (result.isConfirmed) {
    window.location.replace("admin-index-editar.php?vide="+id);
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
  <h2> PORTADA </h2> 
  <?php 
    if(isset($_GET["portada"])){
        
            if ($_GET["Evento"]=="insertado"){
                echo "<p class='ok'>Evento insertado.</p>";
            }

            if ($_GET["Evento"]=="actualizado"){
                echo "<p class='ok'>Evento actualizado.</p>";
            }

            if ($_GET["Evento"]=="eliminado"){
                echo "<p class='ok'>Evento eliminado.</p>";
            }   
    }
  ?>

  <article>
    <h3 class="not-h2">INSERTAR EVENTOS</h3>
   <br>  
             
    <form id="admin-form" name="admin-form" action="admin-index-editar.php" method="post" enctype="multipart/form-data">  
          <label>Título</label><br>
          <input type="text" name="ctit" required>
          <br><br> 
      
          <label>Desarrollo</label><br>
          <textarea type="text" name="cdes" required></textarea>
          <br><br>
          
          
          <input class="botonbuscar" type="submit" value="Insertar">
          
    </form>
 

 
<h3 class="titulo">GESTIONAR EVENTOS</h3>
 
 <table cellspacing="0" class="tabla">
           
    <thead>
        <th scope="col" width="10%">Nº</th>
        <th scope="col" width="25%">Titulo</th>
        <th scope="col" width="45%">Texto</th>
        <th scope="col" width="10%">Visualizar</th>
        <th scope="col" width="10%">Eliminar</th>
    </thead>
           
    <tbody>
            
    <?php
        $sql= "SELECT * FROM eventos ORDER BY id DESC";
        $resultado=mysqli_query($con,$sql);
        $contador = 0;
        while($fila=mysqli_fetch_array($resultado)){ 
        $contador++;
    ?>
            
    <tr>             
        <td class="borde"><?php echo $contador; ?></td>
        <td><?php echo $fila["Titulo"]; ?></td>
        <td><?php echo $fila["Texto"]; ?></td>

        <td>
          <?php if($fila["Activo"] == 1){ ?>
            <a href="admin-index-editar.php?vidm=<?php echo $fila['id']; ?>">
              <img src="imagenes/iconos/ver.svg" width="35">
            </a>   
          <?php } else { ?>
            <a href="admin-index-editar.php?vidm=<?php echo $fila['id']; ?>">
                <img src="imagenes/iconos/no-ver.svg" width="35">
            </a>      
          <?php } ?>   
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
</body>