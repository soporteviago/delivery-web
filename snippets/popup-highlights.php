<link rel="stylesheet" type="text/css" href="./public/css/custom-popup-highlights.css">

<aside class="popup-highlights">
    <div class="container wrapper">
        <input class="popup-highlights__open-close" type="checkbox" name="open-close" id="open-close">
        <a class="popup-highlights__link" href="#">
            <div class="popup-highlights__inner">
                <label for="open-close" class="popup-highlights__check popup-highlights__check--close">
                    <div class="popup-highlights__icon popup-highlights__icon--close">
                        <?php include_once("./icons/close-circle.php") ?>
                    </div>
                </label>

                <div class="popup-highlights__container-image">
                    <img class="popup-highlights__image" src="./assets/popup/taxi.png" alt="popup">
                </div>

                <div class="popup-highlights__content">
                    <div class="popup-highlights__header">
                        <div class="popup-highlights__heading">
                            ¿te llevamos?
                        </div>
                    </div>

                    <div class="popup-highlights__info">
                        <div class="popup-highlights__text">
                            Conoce nuestro aplicativo
                        </div>
                    </div>
                </div>
            </div>
        </a>

        <div class="popup-highlights__show">
            <label for="open-close" class="popup-highlights__check popup-highlights__check--open">
                <div class="popup-highlights__icon popup-highlights__icon--open">
                    <?php include_once("./icons/eye-outline.php") ?>
                </div>
            </label>
        </div>
    </div>
</aside>

<script src="./public/js/custom-popup-highlights.js"></script>