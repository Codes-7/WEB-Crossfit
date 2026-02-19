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
<body>
<div class="container">
<nav>
       <?php include "includes/menu.php";?>
    </nav>
    <header>
        <div>
            <img src="imagenes/contacto.jpg" alt="">
        </div>
    </header>
    <main>
        <section class="fondo_contacto">
            <article class="flexi">
                <div class="col-6">

                </div>
                <div class="col-6">
                    <form action="info@ranpu.es">
                        <div class="flexi">
                            <div class="col-m-12 col-t-6">
                                <label for="nombre">Nombre</label>
                                <input type="text" required>
                            </div>
                            <div class="col-m-12 col-t-6">
                                <label for="apellido">Apellido</label>
                                <input type="text">
                            </div>
                            <div class="col-m-12 col-t-6">
                                <label for="email">Email</label>
                                <input type="text" required>
                            </div>
                            <div class="col-m-12 col-t-6">
                                <label for="telefono">Teléfono</label>
                                <input type="text" required>
                            </div>
                            <div class="col-12">
                                <label for="mensaje">Mensaje</label>
                                <textarea name=""></textarea>
                            </div>
                        </div>
                       
                      
                     
                        
                    </form>
                </div>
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