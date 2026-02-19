<?php include "includes/conexiones.php"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranpu Skate</title>
    <script type="text/javascript" src="js/jquery-3.7.1.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<?php 

	include "includes/truncate.php"; 
?>
<body>
<div class="container">
    <nav>
    <?php include "includes/menu.php";?>
    </nav>
    <header>
        <div>
            <img src="imagenes/portada_blog.jpg" alt="">
        </div>
    </header>
    <main>
        <section class="w80">
            <h2>BLOG</h2>
         
            <article class="flexi">
            <?php
                $sql="SELECT * FROM c_blog ORDER BY id_blog DESC";
                $resultado=mysqli_query($con,$sql);
            ?>
            <?php while($fila=mysqli_fetch_array($resultado)){ ?>
            
                <div class="blog col-m-12 col-t-6 p50">
                    <img  width="100%" src="imagenes/fotoblog/<?php echo $fila['foto_blog']?>">
               
                        <div class="bc1 blog_txt"> 
                        <a  href="blog_ficha.php?vidblog=<?php echo $fila['id_blog']?>"> 
                                <h3><?php echo $fila["titulo_blog"]?></h3>
                                <p><?php echo date ("j/m/Y",strtotime($fila["fecha"]))?></p>
                        </a>
                        </div>
                   
                </div>
            <?php  } ?> 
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