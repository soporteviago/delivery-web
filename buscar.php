<?php
if (!isset($_SESSION)) {
    session_start();
}
include('config/setting.php');
//if(isset($_GET["search"]) && strlen($_GET["search"])>=3){
//$resItems = json_decode(file_get_contents("http://localhost/aqupeApi/v1/api/public/buscarItems/"),true);
//$search = $_GET["search"];
//$resItems = json_decode(file_get_contents("http://localhost/aqupeApi/v1/api/public/buscarItems/".$search),true);

//}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="buscar, categorias, afiliados, productos, variedad, tipos, comida">
    <meta name="description" content="Busqueda de productos">
    <meta http-equiv="Content-Language" content="es">
    <meta name="robots" content="index">
    <meta name="googlebot-news" content="index">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <link rel="shortcut icon" href="assets/icon-logo.png" type="image/x-icon">

    <meta property="og:title" content="Busqueda">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]; ?>">
    <meta property="og:image" content="https://www.aqupe.com/assets/aqupe-logo.png">
    <meta property="og:description" content="Busqueda de productos">
    
    <meta name="theme-color" content="#EC2A1A" />
	<meta name="theme-color" media="(prefers-color-scheme: light)" content="#EC2A1A" />
	<meta name="theme-color" media="(prefers-color-scheme: dark)" content="#EC2A1A" />

    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/semantic/semantic.min.js"></script>
    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/all.js"></script>
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">
    <link rel="stylesheet" type="text/css" href="/public/css/custom-page-search.css">
    <title>Busqueda</title>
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
            <div class="search">
                <div class="container wrapper">
                    <section class="resultadoItems">
                        <h3>Resultado de busqueda "<?php if (isset($_GET["search"])) echo $_GET["search"]; ?>"</h3>
                        <div class="ui link cards centered listItems">
                            <?php
                            if (isset($_GET["search"]) && strlen($_GET["search"]) >= 3) {
                                $search = strtoupper($_GET["search"]);
                                $category = strtoupper($_GET["select-category"]);
                                $resItems = json_decode(file_get_contents(constant("PATHAPI") . "v1/public/buscarItems/" . $search), true);
                                $itemsEncontrados = $resItems["data"];
                                if ($itemsEncontrados != "" && count($itemsEncontrados) > 0) {
                                    foreach ($itemsEncontrados as $key => $item) {
                                        echo '<div class="card itemCard" id="' . $item['idProducto'] . '"><div class="image imgLiquidFill"><a class="link" href="/producto/' . $item['idProducto'] . '/' . $item["titulo"] . '"><img src="https://www.aqupe.com/lib/images/product/' . $item["img"] . '"></a></div>
                                            <div class="content itemTitle"><div class="header">' . $item["titulo"] . '</div><div class="meta"><a href="' . constant("PATH") . 'afiliado.php?id=' . $item["idProveedor"] . '">  ' . $item["nombreComercial"] . '</a></div></div>
                                            <div class="extra content"><span class=" right floated active">S/' . number_format($item['precioUnitario'], 2) . '</span><span><button class="mini ui olive active button btnAddCart" onClick="AddToCart(' . $item['idProducto'] . ')"><i class="cart plus  icon"></i> Añadir </button>
                                            </span></div>
                                            </div>';
                                    }
                                } else echo '<br><h4>No se encontraron coincidencias</h4><br>'; //."http://localhost/aqupeApi/v1/api/public/buscarItems/".$search
                            } //else echo "http://localhost/aqupeApi/v1/api/public/buscarItems/".$search;
                            ?>
                        </div>
                    </section>
                    <?php
                    if (isset($_GET["search"]) && strlen($_GET["search"]) >= 3) {
                    ?>
                        <section class="resultadoAfiliados link cards centered catList">
                            <h3>Otros resultados: "<?php if (isset($_GET["search"])) echo $_GET["search"]; ?>"</h3>
                            <div class="listaAfiliados ">
                                <?php

                                $search = strtoupper($_GET["search"]);
                                $resAfiliados = json_decode(file_get_contents(constant("PATHAPI") . "v1/public/buscarAfiliados/" . $search), true);
                                $afiliadosEncontrados = $resAfiliados["data"];
                                if ($afiliadosEncontrados != "" && count($afiliadosEncontrados) > 0) {
                                    foreach ($afiliadosEncontrados as $proveedor) {
                                        echo '<div class="item subCat"><a href=""><div class="subCatImage imgLiquidFill"><img src="https://www.aqupe.com/lib/images/product/' . $proveedor["img"] . '"></div><div class="subCatTitle">' . $proveedor["nombreComercial"] . '</div></a></div>';
                                    }
                                } else echo '<br><h4>0 coincidencias</h4><br>';
                                //echo '<br><h3>No se encontraron coincidencias</h3><br>';
                                ?>
                            </div>
                        </section>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </content>
        <footer>
            <?php include_once("./views/footer.php"); ?>
            <?php include_once("./views/item.php"); ?>
        </footer>
    </div>
    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/imgLiquid-min.js"></script>
</body>

</html>