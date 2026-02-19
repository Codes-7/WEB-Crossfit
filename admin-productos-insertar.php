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
        <h2>PRODUCTOS</h2>
        <article>
            <?php 
            if(isset($_GET["productos"])){
                if ($_GET["productos"]=="insertado"){
                    echo "<p class='ok'>Producto insertada.</p>";
                }
                } 
            ?>
            <h3 class="not-h2">INSERTAR PRODUCTOS</h3>
            <br>
            <form id="admin-form" name="admin-form" action="admin-productos-editar.php" method="post" enctype="multipart/form-data">            
            <label>Categoría</label><br> <br>
                <select name="ccat" id="">
                    <option value="">Elije una opción</option>
                    <option value="completos">Completos</option>
                    <option value="ejes">Ejes</option>
                    <option value="rodamientos">Rodamientos</option>
                    <option value="ruedas">Ruedas</option>
                    <option value="tablas">Tablas</option>
                    <option value="moda">Moda</option>
                </select> <br><br>  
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