<?php include "includes/conexiones.php"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranpu Skate</title>
    <script type="text/javascript" src="js/jquery-3.7.1.js"></script> 
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="container">
    <nav>
        <ul>
            <li class="nosubmenu"><a href="index.php">Inicio</a></li>
            <li class="nosubmenu"><a href="nosotros.php">Nosotros</a></li>
            <li class="nosubmenu"><a href="blog.php">Blog</a></li>
            <li><img src="imagenes/INDEX/Ranpu.svg" alt=""></li>
            <li class="submenu"><a href="#">Tienda</a>
                <ul class="sub">
                    <li><a href="">Skate completos</a></li>
                    <li><a href="">Ejes</a></li>
                    <li><a href="">Rodamientos</a></li>
                    <li><a href="">Ruedas</a></li>
                    <li><a href="">Tablas</a></li>
                    <li><a href="">Moda</a></li>
                </ul>
            </li>
              
            <li><a href="contacto.php">Contacto</a></li>
            <li><img src="imagenes/INDEX/carrito-de-compras.svg" alt=""></li>
            <li><img src="imagenes/INDEX/usuario.svg" alt=""></li>
        </ul>
    </nav>
    <?php
    		$id = $_GET["vidblog"];
            $sql="SELECT * FROM c_blog WHERE (id_blog=$id)";
            $resultado=mysqli_query($con,$sql);
            $fila=mysqli_fetch_array($resultado);
            ?> 
    <header class="w80">
    <img height="500px" src="imagenes/fotoblog/<?php echo $fila['foto_blog'] ?>" alt="">
    </header>
    <main>
        <section class="w80">
            
            <article>
                <h3 class="pb20"><?php echo $fila["titulo_blog"]?></h3>
                <p class="pb20"><?php echo date ("j/m/Y",strtotime($fila["fecha"]))?></p>
                <p class="pb20"><?php echo $fila["desarrollo"]?></p>
            </article>
        </section>
    </main>
    <footer>
        <?php include "includes/footer.php" ; ?>
    </footer>

    <script>

$(document).ready(function(){
var contador = 1;
 
	$(".btn").click(function(){
		if (contador == 1) {
			$("nav").animate({
				left: "0"
			});
			contador = 0;
		} else {
			contador = 1;
			$("nav").animate({
				left: "-100%"
			});
		}
	});
 
	// Mostramos y ocultamos submenus
	$(".submenu").click(function(){
		$(this).children(".sub").slideToggle();
	});
	// fin
	
	// para que cierre el menu, solo en resolución menor que 640px
	 $("nav ul li.nosubmenu").click(function(){
		  if ( $(window).width() <= 640 ){
        	contador = 1;
			$("nav").animate({
				left: "-100%"
			});
		  }
		  
      });
	// fin
});


</script>
</div>
</body>
</html>