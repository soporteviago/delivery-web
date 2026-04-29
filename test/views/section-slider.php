<link rel="stylesheet" type="text/css" href="./public/css/custom-section-slider.css">

<div class="slider">
    <div class="container wrapper">
        <div class="slider__inner">
            <div class="slider__featured">
                <div class="slider__header">
                    <p class="slider__heading">
                        Todo en un solo lugar
                    </p>
                </div>
                <div class="slider__info">
                    <p class="slider__text">
                        Realiza tu pedido y obtén lo que buscas.
                    </p>
                    <p class="slider__text">
                        Alimentos, insumos, bebidas, flores, medicamentos y mucho más.
                    </p>
                </div>
                <div class="slider__button-container">
                    <a class="slider__link" href="/registrarse.php">
                        <div class="slider__button-text">
                            Registrate
                        </div>
                    </a>
                </div>
            </div>

            <div class="slider__content">
                <div class="slider__images">
                </div>

                <div class="slider__dots"></div>
                <div class="slider__nav">
                    <div class="slider__nav--left">
                        <a class="slider__button slider__button--left" id="0">
                            <?php include_once("./icons/left-outline.php") ?>
                        </a>
                    </div>

                    <div class="slider__nav--right">
                        <a class="slider__button slider__button--right" id="1">
                            <?php include_once("./icons/right-outline.php") ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="./public/js/custom-section-slider.js"></script>