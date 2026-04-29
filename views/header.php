<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/custom-header.css">

<?php  ?>
<div id="mainHeader" class="">
  <div class="flex paddingInline" style="width:100%">
    <div class="header__sections">
      <div class="nav-wrapper">
      <button type="button" class="nav-open compact big" aria-label="sidenav" aria-expanded="false" aria-controls="mainNav" >
          <i aria-hidden="true" class="sidebar icon" style="font-size:1.5rem"></i>
      </button>

      </div>

      <div class="header__section header__section-left">
        <div class="header__logo-container">
          <a class="header__link" href="https://www.aqupe.com">
            <img class="header__image-logo" src="https://www.aqupe.com/assets/logo aqupe.png" alt="aqupe">
            <img class="header__image-logomin" src="https://www.aqupe.com/assets/aqupe-logo-min.png" alt="aqupe">
          </a>
        </div>
      </div>

      <div class="header__section header__section-middle">
        <div class="header__search">
          <form class="header__form" id="form-search" action="./buscar.php" method="get">
            <div class="header__form-container">
              <div class="header__filter-search">
                <select class="header__select-categorie" id="filter" name="select-category">
                  <option value="Todos">Todos</option>
                  <option value="Comidas">Comidas</option>
                  <option value="Market">Market</option>
                  <option value="Reposteria">Reposteria</option>
                  <option value="Farmacias">Farmacias</option>
                  <option value="Licores">Licores</option>
                  <option value="Floreria">Floreria</option>
                </select>
              </div>

              <div class="content-search">
                <!-- <label for="search">Buscar...
                </label> -->
                <input id="search" type="search" class="input-search" placeholder="Buscar..." autofocus required />
                <button type="button" onclick="SendSearch()" class="btnSearch">
                  <svg aria-hidden="true" viewBox="0 0 18 18">
                    <path fill="currentColor" d="M9.5,3A6.5,6.5 0 0,1 16,9.5C16,11.11 15.41,12.59 14.44,13.73L14.71,14H15.5L20.5,19L19,20.5L14,15.5V14.71L13.73,14.44C12.59,15.41 11.11,16 9.5,16A6.5,6.5 0 0,1 3,9.5A6.5,6.5 0 0,1 9.5,3M9.5,5C7,5 5,7 5,9.5C5,12 7,14 9.5,14C12,14 14,12 14,9.5C14,7 12,5 9.5,5Z" />
                  </svg>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <div class="header__section header__section-right">

      <!-- <button onclick="obtenerUbicacionCalcularDistancia()" class="ui button">obtener ubicacion</button> -->
        <div class="header__login-container">
          <a class="header__link">
            <div class="header__icon header__icon--login-user">
              <?php include_once("./icons/login-user.php") ?>
            </div>
          </a>

          <div class="header__popup header__popup-user text-center">
            <?php
            if (isset($_SESSION["state"]) && $_SESSION['state'] == true) {
              include_once("./snippets/state-login.php");
            } else {
              include_once("./snippets/state-no-login.php");
            }
            ?>
          </div>
        </div>
        <div class="header__cart-container">
          <button type="button" class="header__link" onmousemove="UpdateOrderTemp()"> <!-- le quite el enlace -->
            <div class="header__icon header__icon--cart-shop">
              <?php include_once("./icons/cart-shop.php") ?>
            </div>
          </button>

          <div class="header__popup header__popup-items-cart">
            <?php include_once("./snippets/items-cart.php"); ?>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<script src="<?php echo constant("PATH"); ?>public/js/custom-header.js"></script>