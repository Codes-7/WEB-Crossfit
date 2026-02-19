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
	
	include "includes/truncate.php" ; 
?>
<body>
<div class="container">
    <nav>
       <?php include "includes/menu.php";?>
    </nav>
    <header>
        <div class="carousel">
            <div class="txt_carousel">
                <h1></h1>
                <p></p>
                <a href=""></a>
            </div>
            <?php
            $sql="SELECT * FROM s_slider";
            $resultado=mysqli_query($con,$sql);
            while($fila=mysqli_fetch_array($resultado)){
            ?>
            <img class="sliderPortada" src="imagenes/cabecera/<?php echo $fila['foto'];?>" alt="" class="slider_portada">
           <?php } ?>
           
        </div>
    </header>
    <main>
         <!-- TIENDA -->
         <section>
            <article class="w80 p50">
                <div class="flexi">
             
                    <div class="col-m-12 col-4 p-m-0 pr-t-20">
                        <a href="tienda.php?vcat=completos"><img class="img_rotar" src="imagenes/INDEX/t_completas.jpg" alt=""></a>
                    </div>
                    <div class="col-m-12 col-8 pb-t-20">
                        <div class="flexi">
                            <div class="col-12">
                                <a href="tienda.php?vcat=moda"><img src="imagenes/INDEX/t_moda.jpg" alt=""></a>
                            </div>
                            <div class="col-m-6 p-m-0 pt-t-20 pr-t-10">
                                <a href="tienda.php?vcat=ruedas"><img src="imagenes/INDEX/t_piezas.jpg" alt=""></a>
                            </div>
                            <div class="col-m-6 p-m-0 pt-t-20 pl-t-10">
                                <a href="tienda.php?vcat=ofertas"><img src="imagenes/INDEX/t_ofertas.jpg" alt=""></a>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
         </section> 
        <!-- EVENTO -->
        <section class="fondo_evento"> 
            <?php
             $sql="SELECT * FROM eventos";
             $resultado=mysqli_query($con,$sql);
             $fila=mysqli_fetch_array($resultado);
             ?>
            <article class="w80">
                <div class="flexi pt20 pb20">
                    <div class="col-m-12 col-t-5 card_border">
                        <h3 class="pb20 tit_evento"><?php echo $fila['Titulo'];?></h3>
                        <p class="pb20 txtcenter"><?php echo $fila['Texto'];?></p>
                        <a class="pb20 btn1" href="">Apúntate</a>
                    </div>
                    <div class="col-t-7"></div>
                </div>
            </article>
        </section>
         <!-- NOSOTRAS -->
         <section class="w80 pt20 pb20">
            <article class="flexi">
                <div class="col-6">
                    <h3 class="pb20 tit_nosotras">NOSOTRAS</h3>
                    <p class="pb20">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dolore vitae quisquam magni! Neque distinctio suscipit, non, voluptas possimus laudantium magni ut eveniet enim deserunt culpa ex ab iusto adipisci nemo.</p>
                    <p class="pb20">Lorem ipsum dolor sit amet consectetur adipisicing elit. Rerum architecto voluptatibus eos quod assumenda tempora vel quos aperiam ipsum et odit ex maxime soluta, earum distinctio animi consectetur ea voluptate!</p>
                    <a class="pb20 btn1" href="">Saber más</a>
                </div>
                <div class="col-6">
                    <img src="imagenes/INDEX/nosotras.jpg" alt="">
                </div>
            </article>
       </section>
         <!-- COMUNIDAD -->
          <section class="fondo_comunidad">
            <img src="imagenes/INDEX/x_amarilla.svg" class="x_amarilla" alt="">
            <article class="w80">
                <div class="flexi">
                    <div class="col-m-12 col-8"></div>
                    <div class="col-m-12 col-4 card_border">
                        <h3 class="pb20">COMUNIDAD</h3>
                        <p class="pb20">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Corrupti, aliquid non labore doloribus molestiae veritatis ipsam ullam sit consectetur cupiditate corporis, eius, cumque tempore necessitatibus. Dolorum quo et hic veniam?</p>
                        <a class="pb20 btn1" href="">Quiero apuntarme</a>
                    </div>
                </div>
            </article>
          </section>    
           <!-- BLOG -->
           <section class="w80 pt20 pb20"> 
            <?php
            $sql="SELECT * FROM c_blog WHERE (enportada=1)";
            $resultado=mysqli_query($con,$sql);
            $fila=mysqli_fetch_array($resultado);
            ?> 
            <article class="flexi">
                <div class="col-m-12 col-t-4 card_border">
                    <h3 class="pb20"><?php echo $fila['titulo_blog']?></h3>
                    <p class="pb20"><?php echo date("j/m/Y", strtotime ($fila['fecha']))?></p>
                    <p class="blog_portada"><?php echo truncate_words($fila['desarrollo'], "50"); ?></p>
                    <a class="btn1 pb20" href="blog_ficha.php?vidblog=<?php echo $fila['id_blog']?>">Leer noticia</a>

                </div>
                <div class="col-m-12 m_primero col-t-8">
                    <img src="imagenes/blog.jpg"  alt="">
                </div>
            </article>
        </section>
        <!-- GALERÍA -->
         <section class="fondo_gal">
            <article class="w80 pt20 pb20">
                <div class="flexi">
                    <div class="col-3">
                        <img src="imagenes/INDEX/gal1.jpg" alt="">
                    </div>
                    <div class="col-6">
                        <img src="imagenes/INDEX/gal2.jpg" alt="">
                    </div>
                    <div class="col-3">
                        <img src="imagenes/INDEX/gal3.jpg" alt="">
                    </div>
                    <div class="col-6">
                        <img src="imagenes/INDEX/gal4.jpg" alt="">
                    </div>
                    <div class="col-3">
                        <img src="imagenes/INDEX/gal5.jpg" alt="">
                    </div>
                    <div class="col-3">
                        <img src="imagenes/INDEX/gal6.jpg" alt="">
                    </div>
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
 
	$(".btnn").click(function(){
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