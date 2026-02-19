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
    <?php include "includes/menu.php";?>
    </nav>
    <header class="pb20">
        <div >
            <img src="imagenes/tienda.jpg" alt="" >
        </div>
    </header>
    <main>
    <?php
            $tabla=$_GET["vcat"];
            $id=$_GET["vid"];
            $sql="SELECT * FROM $tabla WHERE (id=$id)";
            $resultado=mysqli_query($con,$sql);
            $fila=mysqli_fetch_array($resultado);
            ?> 
        <section class="w80">
            <article class="flexi">
                <div class="col6">
                    <img src="imagenes/<?php echo $tabla?>/<?php echo $fila["foto"]?>" alt="">
                </div>
                <div class="col-6">
                    <h3 class="pb20 tit_producto"><?php echo $fila["titulo"]?></h3>
                    <p class="pb20"><?php echo $fila["texto"]?></p>
                    <p class="pb20"><?php echo $fila["material"]?></p>
                    <p class="pb20"><?php echo $fila["medidas"]?></p>
                    <p class="pb20"><?php echo $fila["disenador"]?></p> 
                    <p class="pb20"><?php echo $fila["precio"]?>€</p>
                    <a class="btn2" href="">Añadir al carrito</a>
                    <br><br>
                    <form id="form-opi" action="insertar-opinion.php" method="post" >
                        <label for="">Queremos saber tu opinión. Déjanos una reseña del producto rellenando el siguiente formulario.</label> <br><br>
                        <label for="">Nombre</label><br>
                        <input type="text" name="cnom" required><br><br>
                        <label for="">Opinión</label><br>
                        <textarea name="copi" id=""></textarea>
                        <br><br>
                        <input type="hidden" name="cid" value="<?php echo $id ?>">
                        <input type="hidden" name="ccat" value="<?php echo $tabla ?>">
                        <input  type="submit" value="insertar">
                    </form>
                </div>
            </article>
        </section>
        <section class="w80">
            <article class="flexi">
                <?php
                $sql="SELECT * FROM opiniones WHERE (id_pro=$id) and (categoria='$tabla') and (activo=1)";
                $resultado=mysqli_query($con,$sql);
                ?>  
                <?php while($fila=mysqli_fetch_array($resultado)){ ?> 
                    <div class="col-4">
                        <table cellspacing="0" class="tabla">       
                            <thead>    
                                <th class="titular" scope="col" width="30%">Nombre</th>
                                <th scope="col" width="70%">Opinión</th>
                            </thead>        
                            <tbody>      
                                <tr>
                                    <td class="borde"><?php echo $fila["nombre"]; ?></td>
                                    <td><?php echo $fila["opinion"]; ?></td>
                                </tr>           
                                  
                            </tbody>               
                        </table>
                    </div>
                <?php } ?> 
            </article>
       
        </section>
    </main>
    <footer class="flexi p50">
        <div class="col-4">
            <img src="" alt="">
            <a href=""></a>
        </div>
        <div class="col-4">
            <p>Ranpu Skate</p>
            <p>C/Miracruz 22, 20012 Donostia</p>
            <p>info@ranpuskate.es</p>
            <p>943 123 478</p>
        </div>
        <div class="col-4">
            <p></p>
            <p></p>
            <form action="">
                <label for="email">Email</label>
                <input type="text">
                <input type="button">
            </form>
        </div>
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