<section class="nav-container">
   <nav class="ui vertical menu" id="mainNav" role="navigation">
      <div class="nav-cabecera"> <!-- btns y titulo dinamico -->
         <span class="nav-back">
            <i aria-hidden="true" class="arrow left icon"></i>
         </span>
         <span class="nav-close">
            <i aria-hidden="true" class="close icon"></i>
         </span>
         <span class="nav-title">Menu</span>
      </div>

      <section class="desplazable">

         <div class="item">
            <div class="ui transparent icon input">
               <input type="text" placeholder="Buscar...">
               <i class="search icon"></i>
            </div>
         </div>
         <?php
         if (!defined("CATEGORIAS")) {
            $categoriasPublic;
            if (file_exists(constant('PATH') . "public/categorias.json")) {
               $categoriasPublic = file_get_contents(constant('PATH') . 'public/categorias.json');
               $categoriasPublic = json_decode($categoriasPublic, true);
               define("CATEGORIAS", $categoriasPublic);
            } else {
               $resCategorias = json_decode(file_get_contents(constant("PATHAPI") . "v1/public/categorias"), true);
               if (!$resCategorias["error"]) {
                  $categoriasPublic = $resCategorias["data"];
                  define("CATEGORIAS", $categoriasPublic);
               }
            }
         }
         //
         echo '<ul id="listaCategorias">';
         foreach (CATEGORIAS as $categoria) {
            // Generar 1 lista, 1 item de lista por cada categoria que contiene otra 'sublista' con varios li (1 x proveedor)
            echo '<li class="has-dropdown">
								<a class="item" href="#Categoria">' . ucfirst(strtolower($categoria["categoria"])) . '
								</a>
								<ul>
								';

            // Recorrer el array de proveedores y generar un elemento li por cada uno
            foreach ($categoria['proveedores'] as $afi) {
               echo '<li><a class="item" href="'.constant("PATH").'afiliado/'.$afi["idProveedor"].'/' . $afi['nombreComercial'] . '">' . $afi['nombreComercial'] . '</a></li>';
            }

            // Agregar un ultimo item con el enlace a la pag de la categoria. Y cerrar el HTML para la categoría
            $categoriaName = $categoria["categoria"];
            $categoriaId = $categoria["idCategoria"];
            $categoriaPath = constant("PATH") . 'categoria/' . $categoriaId . '/' . $categoriaName;
            echo '<li><a class="item" href="' . $categoriaPath . '"> VER TODO ' . ucfirst(strtoupper($categoriaName)) . '</a></li>';
            echo '</ul></li>';
         }
         ?>

         <a class="item">CONTÁCTANOS</a>
         <a class="item">ÚNETE A AQUPE
         </a>
         <a class="item">TRABAJA CON NOSOTROS</a>
      </section>
   </nav>
   <div class="overlay"></div>
</section>