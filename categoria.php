<?php
if (!isset($_GET["idCategoria"]))  header("location: ./");
if (!isset($_SESSION))  session_start();


include("config/setting.php");
$categorias = "";
if (!defined("CATEGORIAS")) {
    $resCategorias = json_decode(file_get_contents(constant("PATHAPI") . "v1/public/categorias"), true);
    if ($resCategorias["error"] == false) {
        $categorias = $resCategorias["data"];
        define("CATEGORIAS", $categorias);
    }
} else $categorias = constant("CATEGORIAS");
?>
<!DOCTYPE html>
<html lang="es-PE">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="Categoria, afiliados, productos, variedad, tipo, comida">
    <meta name="description" content="Categoria de tipos de comida">
    <meta http-equiv="Content-Language" content="es">
    <meta name="robots" content="index">
    <meta name="googlebot-news" content="index">

    <link rel="shortcut icon" href="<?php echo constant("PATH"); ?>assets/icon-logo.png" type="image/x-icon">

    <meta property="og:title" content="Categorias">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]; ?>">
    <meta property="og:image" content="https://www.aqupe.com/assets/aqupe-logo.png">
    <meta property="og:description" content="Categorias de los tipos de comida y afiliados">
    
    <meta name="theme-color" content="#EC2A1A" />
	<meta name="theme-color" media="(prefers-color-scheme: light)" content="#EC2A1A" />
	<meta name="theme-color" media="(prefers-color-scheme: dark)" content="#EC2A1A" />

    
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/custom-page-category.css">
    <title>Categoria <?php if (isset($_GET["categoria"])) echo $_GET["categoria"]; ?> - AQUPE</title>
    <script src="<?php echo constant("PATH"); ?>public/js/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script>
    var viewport = document.querySelector("meta[name=viewport]");
    if (screen.width < 415) {
        consolo.log("screen.width" + screen.width)
      viewport.setAttribute("content", "width=device-width, initial-scale=0.9");
    } 
  </script>
  <style>
            .gap-big {
               gap: 5rem;
            }

            .columna-0 {
               flex-grow: 0;
               margin-inline: auto;
               height: 30rem;
               overflow: hidden;
            }

            .columna-999 {
               flex-basis: 40rem;
               flex-grow: 9999;
               overflow: hidden;
            }

            #vertical-wrapper {
               z-index: 9;
               background: white;
               top: 5rem;
               position: sticky;
               width: 15rem;
               border: 1px solid red;
               height: 100vh;
               bottom: 0;
               overflow-y: hidden;
            }


            #vertical {
               width: fit-content;
            }

            #vertical>article {
               background: lightblue;
               max-width: 20rem;
               margin-bottom: 2rem;
            }


            .carrusel-container {
               position: relative;
               margin-top: 3%;
            }

            h1 {
               text-align: center;
               padding-bottom: 15px;
               font-family: Montserrat;
            }

            .controls button {
               position: absolute;
               z-index: 99;
               top: 50%;
               transform: translateY(-50%);
               color: white;
               background: rgba(0, 0, 0, 0.5);
               border-radius: 100vh;
               width: 2.5rem;
               height: 2.5rem;
               cursor: pointer;
            }

            .controls button:hover {
               background: #000;
            }

            .controls button.prev {
               left: 20px;
            }

            .controls button.next {
               right: 20px;
            }

            .tns-nav {
               text-align: center;
               margin-top: 15px;
               margin-bottom: 15px;
            }

            .tns-nav button {
               height: 1rem;
               width: 1rem;
               background-color: #a5a5a5;
               border: none;
               margin-left: 7px;
               border-radius: 100vh;
            }

            .tns-nav .tns-nav-active {
               background-color: black;
            }



            .my-slider.tns-slider {
               display: flex;
               gap: 2rem;
            }

            #tns1>.tns-item {

               background: pink;
               max-width: 20rem;
               min-width: 15rem;
            }
         </style>
</head>
<body>
    <?php
    include_once("views/menuLateral.php");
    ?>
    <div class="pusher">
        <header>
            <?php
            include_once("views/header.php");
            ?>
        </header>
        <content>
            <div class="category">
                <div class="container wrapper">
                    <section class="categories">
                        <?php
                        
                        if (count(CATEGORIAS) > 0) {
                            $categoria;
                            foreach ($categorias as $val) {
                                $idCategoria = $_GET["idCategoria"];
                                if ($val["idCategoria"] == $idCategoria) {
                                    $categoria = $val;
                                    break;
                                }
                            }
                            
                            echo '<div class="categorie" >';
                                echo '<div class="titleCat imgLiquidFill" >
                                    <div class="tLeft color1 "><p>' . ucfirst(strtolower($categoria["categoria"])) . '</p></div>
                                    <img class="imgLiquidFill" style="position:absolute; width:auto; height:45rem" src="https://www.aqupe.com/lib/images/category/' . $categoria["img"] . '">
                                    <div class="aTitle tRight"></div></div>';
                                echo '<div class="catList">';
                                $proveedores = $categoria["proveedores"];
                                foreach ($proveedores as $proveedor) {
                                    $coordenadas = $proveedor["coordenadas"];
                                    $coordenadas_array = explode(",", $coordenadas);
                                    $latitud = $coordenadas_array[0];
                                    $longitud = $coordenadas_array[1];
                                    echo '<div class="subCat" id="' . $proveedor["idProveedor"] . '" lat="' . $latitud . '" lng="' . $longitud . '"><a href="'.constant("PATH").'afiliado/' . $proveedor["idProveedor"] . '/'.$proveedor["nombreComercial"].'">';
                                        echo '<div class="relative image-wrapper">';
                                            echo '<div class="subCatImage imgLiquidFill"><img src="https://www.aqupe.com/lib/images/joinet/' . $proveedor["img"] . '"></div>';
                                            echo '<div class="afiliado_calificacion corner-right-bottom">' . $proveedor["calificacion"] . '</div>';
                                        echo '</div>';
                                        echo '<div class="subCatTitle">' . $proveedor["nombreComercial"] . '</div>';
                                        echo '<div class="distanciaUsuarioTienda"></div>';
                                    echo '</a></div>';
                                }
                                echo "</div>";
                            echo "</div>";
                            
                            
                            /*$idCategoria = $_GET["idCategoria"];
                            foreach ($categorias as $val) {
                                if ($val["idCategoria"] == $idCategoria) {
                                    
                                    break;
                                }
                            }*/
                        } else echo '<h2>No se encontraron Categorias</h2>';
                        ?>
                    </section>
                </div>
            </div>
        </content>

        <footer>
            <?php include_once("./views/footer.php"); ?>
            <?php //include_once("./views/item.php"); ?>
        </footer>
    </div>
    
    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/semantic/semantic.min.js"></script>
    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/distance.js"></script>
    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/imgLiquid-min.js"></script>
    <script>
        $(document).ready(function() {
            $(".imgLiquidFill").imgLiquid();
        });
    </script>
</body>

</html>