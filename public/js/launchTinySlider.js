const launchCarrusel = (carruselContainer) => {
   const contenedoresDeCarruseles = document.querySelectorAll(carruselContainer);
   contenedoresDeCarruseles.forEach(contenedor => {
      const slider = contenedor.querySelector('.carrusel'); // container with slider
      const sliderNav = contenedor.querySelector('.carrusel-nav');
      const sliderControls = contenedor.querySelector('.carrusel-controls');

      const tinySlider = tns({
         container: slider,
         items: 1,
         slideBy: "page",
         autoplay: false,
         autoplayButtonOutput: false,
         loop: true,
         mouseDrag: true,
         gutter: 20,
         controls: false,
         nav: false,
         arrowKeys: true,
         responsive: {
            500: {
               items: 2,
               controls: true,
               controlsContainer: sliderControls,
               controlsText: ['', ''],
               slideBy: 1,
            },
            750: {
               items: 3,
               // controls: true,
               slideBy: 2,
            },
            1000: {
               items: 4,
               // controls: true,
               slideBy: 3,
            },
            1250: {
               items: 5,
               controls: true,
               slideBy: 3,
            },
         },


      })
   })
}