/* Obtener la distancia entre las tiendas y el usuario si dio su ubicacion.    guardar y obtner de localstorage? */
const tiendas = document.querySelectorAll('.subCat')


function obtenerUbicacionCalcularDistancia() {
   // console.log('click', new Date().toLocaleTimeString('es-ES'))
 
   distanciaEls = document.querySelectorAll('.distanciaUsuarioTienda:empty');
 
   //si hay elementos vacios, busco el id del abuelo y de acuerdo a este id busca en local storage
 
   if (distanciaEls) {
     console.log({ distanciaEls }); //vemos cuantos elementos hay
 
     distanciaEls.forEach((distanciaEl) => {
       distanciaEl.classList.add('has-skeleton');
 
       var tiendaId = distanciaEl.parentElement.parentElement.id;
 
       var distanciaEnLS = localStorage.getItem('distancia_' + tiendaId);
 
       distanciaEl.classList.remove('has-skeleton');
 
       if (distanciaEnLS) {
         if (distanciaEnLS > 1) {
           distanciaEl.textContent = `A ${distanciaEnLS} kms de ti`
         } else if (distanciaEnLS < 1) {
           distanciaEl.textContent = `A ${distanciaEnLS} km de ti`
         }
       } else {
         obtenerCoordenadasYDistancias();
       }
 
 
     })
   }
 
 
   //fuera del if
 
 
   function obtenerCoordenadasYDistancias() {
     navigator.geolocation.getCurrentPosition(
       function (position) {
         const usuarioLat = position.coords.latitude;
         const usuarioLng = position.coords.longitude;
         console.log(`Latitud: ${usuarioLat}, Longitud: ${usuarioLng}`);
 
         localStorage.setItem('usuarioCoordenadas', JSON.stringify({ latitud: usuarioLat, longitud: usuarioLng }));
 
 
         distanciaEls.forEach(distanciaEl => {
           const tiendaLat = distanciaEl.parentElement.parentElement.getAttribute('lat')
           const tiendaLng = distanciaEl.parentElement.parentElement.getAttribute('lng')
           const tiendaId = distanciaEl.parentElement.parentElement.getAttribute('id')
           // console.log({tiendaLat}, {tiendaLng})
 
 
           let distanciaCalculada = calcularDistancia(usuarioLat, usuarioLng, tiendaLat, tiendaLng);
           distanciaCalculada = distanciaCalculada.toFixed(1);
 
           // console.log(distancia)
           distanciaEl.classList.remove('has-skeleton')
           if (distanciaCalculada > 1) {
             distanciaEl.textContent = `A ${distanciaCalculada} kms de ti`
           } else if (distanciaCalculada < 1) {
             distanciaEl.textContent = `A ${distanciaCalculada} km de ti`
           }
 
           localStorage.setItem('distancia_' + tiendaId, distanciaCalculada); //para guardar: distancia_1, distancia_55...
 
         }
         );
 
         // console.log('fin de todo', new Date().toLocaleTimeString('es-ES'))
 
       },
       function (error) {
         if (error && error.code === error.PERMISSION_DENIED) {
           distanciaEls.forEach(distanciaEl => {
             distanciaEl.classList.remove('has-skeleton')
           })
         } else {
           console.error(error);
         }
       }
 
     )
   };
 
 
 }
 
 
 function calcularDistancia(lat1, lng1, lat2, lng2) {
   const R = 6371; // Radio de la tierra en km
   const diferenciaLat = deg2rad(lat2 - lat1); // diferencia de latitud en radianes
   const diferenciaLng = deg2rad(lng2 - lng1); // diferencia de longitud en radianes
   const a =
     Math.sin(diferenciaLat / 2) * Math.sin(diferenciaLat / 2) +
     Math.cos(deg2rad(lat1)) *
     Math.cos(deg2rad(lat2)) *
     Math.sin(diferenciaLng / 2) *
     Math.sin(diferenciaLng / 2);
   const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
   const distance = R * c; // distancia en km
   return distance;
 }
 
 function deg2rad(deg) {
   return deg * (Math.PI / 180);
 }
 

 obtenerUbicacionCalcularDistancia(); //en categoria y afiliado (esta funcion esta en el footer)