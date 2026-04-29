var map;
let lat, lng;

const permisoMensaje = document.getElementById("permisoMensaje");
const btnObtenerDireccion = document.getElementById('btnObtenerDireccion');
let distritoIndex;
let distrito;

const distritosSelect = document.getElementById('distrito');
const direccionInput = document.getElementById('direccion');
distritosSelect.options[0].selected = 'true';
direccionInput.value = '';
btnObtenerDireccion.disabled = true;



function initMap() {

  lat = -16.409466224575237;
  lng = -71.5376489258259;
  const myLatLng = { lat: lat, lng: lng };
  map = new google.maps.Map(document.getElementById("map_canvas"), {
    center: { lat: lat, lng: lng },
    zoom: 15,
    mapTypeId: google.maps.MapTypeId.ROADMAP
  });
  
  
  //var iconBase = 'https://maps.google.com/mapfiles/kml/shapes/parking_lot_maps.png';
  /*var marker = new google.maps.Marker({
    position: myLatLng,
    title: "Hello World!",
    map: map,
    icon: iconBase
  });*/
  /*
  var marker = new google.maps.Marker({
    position: { lat: lat, lng: lng },
    map: map,
    icon: '/public/img/markerMaps.png'
  });*/

  // obtenerUbicacion(map);
  llenarDireccion(map);
  actualizarMapConSelect(map);
  // verUbicacionActualEnMapa(map, lat, lng)
  actualizarMapConUbicacionActual(map);


  $('<div />').addClass('centerMarker').appendTo(map.getDiv())
    //do something onclick
    .click(function () {
      var that = $(this);
      if (!that.data('win')) {
        that.data('win', new google.maps.InfoWindow({
          content: 'this is the center'
          /*icon: iconBase*/
        }));
        that.data('win').bindTo('position', map, 'center');
      }
      that.data('win').open(map);
    });


  //para ver las coordenadas
  map.addListener('center_changed', function () {
    latNew = map.getCenter().lat();
    lngNew = map.getCenter().lng();

    document.getElementById('latbox').value = latNew
    document.getElementById('lngbox').value = lngNew

    btnObtenerDireccion.disabled = false;

  })


}


/* fuera de la funcion initMap  */
/*  const distritosSelect = document.getElementById('distritos'); */
function actualizarMapConSelect(map) {
  // var provinciasSelect = document.getElementById('provincia');
 
  distritosSelect.addEventListener('change', function () {
    let distrito = distritosSelect.value;
    //distrito es la opcion de distrito seleccionado
    // distritoIndex = distritosSelect.selectedIndex;
    // distrito = distritosSelect.options[distritoIndex].text
    // console.log(distrito, distritoIndex, distritosSelect.value)

    //

    if (distrito) {
      let centro = distritosArequipa[distrito];
      let latNew = Number(centro.lat);
      let lngNew = Number(centro.lng);
console.log(distrito)
 console.log("--------------------------------------------------actualizarMapConSelect-------");
  console.log(direccionInput.value);
    if(direccionInput.value == "" ){
     map.panTo({ lat: latNew, lng: lngNew }); //demora?
    }
     
    }

  })
}

//instrucciones claras porque algunos navegadores no se puede  preguntar de nuevo por permiso si el usuario lo ha denegado antes
function obtenerUbicacion() {
  console.log('soy yo')
  navigator.permissions.query({ name: 'geolocation' }).then(function (permissionStatus) {
    if (permissionStatus.state === 'granted') {
      // verUbicacionActualEnMapa();
      actualizarMapConUbicacionActual(map)
    } else if (permissionStatus.state === 'prompt') {
      // verUbicacionActualEnMapa();
      actualizarMapConUbicacionActual(map)

    } else {
      console.log('El permiso para acceder a la ubicación fue denegado o no es compatible con este navegador.');
      //y
      // navigator.geolocation.clearWatch(watchId);
      //quiero que si deniega el mapa se reestablezca al punto predeterminado
      // map.setCenter({latDefault, lngDefault});
    }
  });
}


/* function actualizarSelected(map) {
    map
  } */

// código para usar las coordenadas en un mapa
function onSuccess(map, position) {
  lat = position.coords.latitude;
  lng = position.coords.longitude;
  // const accuracy = position.coords.accuracy;

  // Actualizar la posición del marcador
  // marker.setPosition({lat, lng});

  // Centrar el mapa en la nueva posición
  map.panTo({ lat, lng });

  // Actualizar la precisión del marcador
  // marker.setAccuracy(accuracy);
}
//watchPosition supongo que es para si la persona se mueve de lugar o getCurrentPosition. cual?






function actualizarMapConUbicacionActual(map) {
  navigator.geolocation.getCurrentPosition(function (position) {
    lat = position.coords.latitude;
    lng = position.coords.longitude;
    // marker.setPosition({lat, lng});
    console.log(`Latitud: ${lat}, Longitud: ${lng}`);
    // map.setCenter({lat, lng}); panTo tiene animacion ???
    map.panTo({ lat: lat, lng: lng });
  }, function (error) {
    // console.error(error);

    if (error.code === error.PERMISSION_DENIED) {

      permisoMensaje.className = 'ui info message'
      permisoMensaje.querySelector('p').textContent = 'Si prefieres no compartir tu ubicación, usa nuestras opciones y/o el mapa de debajo para encontrar tu dirección'

    } else {
      console.error(error);
    }

  }, options = {
    enableHighAccuracy: true,
    maximumAge: 30000,
    timeout: 27000,
  });
}


function llenarDireccion(map) {
  btnObtenerDireccion.addEventListener('click', function () {

    latNew = map.getCenter().lat();
    lngNew = map.getCenter().lng();
    obtenerDepProvinciaDistrito(latNew, lngNew);

    //Hace una llamada a la función geocodeLatLng() para obtener la dirección del centro del mapa (lat y lng juntos)
    var latlng = map.getCenter();

    geocodeLatLng(latlng, function (result) {
      // Si se encuentra la dirección, la muestra en un mensaje de alerta
      if (result) {
          document.querySelector(".regionProvinciaDistrito").style.display = "none";
        direccionInput.value = result;
        direccionInput.blur(); //para que no enfoque en el siguiente input vacio
        
      } else {
        console.log('No se encontró la dirección del centro del mapa');
      }
    })

    // console.log(provincia)


  });


  function geocodeLatLng(latlng, callback) {
    // Crea un objeto Geocoder de la API de Google Maps
    var geocoder = new google.maps.Geocoder();

    // Hace una llamada a la función geocode() del objeto Geocoder para obtener la dirección correspondiente a la latitud y longitud
    geocoder.geocode({ 'location': latlng }, function (results, status) {
      if (status === 'OK') {
        if (results[0]) {
          // Si se encuentra la dirección, devuelve la dirección en el callback
          callback(results[0].formatted_address);
        } else {
          callback(null);
        }
      } else {
        callback(null);
      }
    });
  }
}


const distritosArequipa = {
  '01': { nombre: 'Arequipa', lat: -16.3988084, lng: -71.5533851 }, //plaza de armas
  '02': { nombre: 'Alto Selva Alegre', lat: -16.3799994, lng: -71.5229864 }, //municipalidad
  '03': { nombre: 'Cayma', lat: -16.3814272, lng: -71.548399 }, //plaza cayma
  '04': { nombre: 'Cerro Colorado', lat: -16.3767686, lng: -71.5625482 }, //plaza las americas
  '07': { nombre: 'Jacobo Hunter', lat: -16.4496309, lng: -71.5610548 }, //plaza huayna capac
  '09': { nombre: 'Mariano Melgar', lat: -16.4000702, lng: -71.5090787 }, //plaza umachiri
  '10': { nombre: 'Miraflores', lat: -16.39436, lng: -71.5221332 }, //plaza maya capac
  '12': { nombre: 'Paucarpata', lat: -16.4192891, lng: -71.515013 }, //mercado alto porongoche
  '17': { nombre: 'Sachaca', lat: -16.4262762, lng: -71.5700165 }, //mirador sachaca
  '22': { nombre: 'Socabaya', lat: -16.4403135, lng: -71.531685 }, //mercado san martin socabaya
  '23': { nombre: 'Tiabaya', lat: -16.448244, lng: -71.591361 }, //plaza tiabaya
  '26': { nombre: 'Yanahuara', lat: -16.3937962, lng: -71.5540702 }, //parque del avion
  '29': { nombre: 'José Luis Bustamante Y Rivero', lat: -16.4251087, lng: -71.5267338 } //municipalidad av.dolores
};


/* verifica siconincide con el value de algunaopcion */
function valorExisteEnSelect(select, valor) {
  for (var i = 0; i < select.options.length; i++) {
    if (select.options[i].value === valor) {
      return true;
    }
  }
  return false;
}

/* verifica si un texto coincide con el texto de alguna opcion */
function opcionExisteEnSelect(selectId, textoDeOpcion) {
  var select = document.getElementById(selectId);
  for (var i = 0; i < select.options.length; i++) {
    if (select.options[i].text.toLowerCase() === textoDeOpcion.toLowerCase()) {
      // console.log(select.options[i].text, textoDeOpcion)
      return true;
    }
  }
  return false;
}


//https://developer.mozilla.org/en-US/docs/Web/API/PermissionStatus
/* navigator.permissions
  .query({name: "geolocation" })
  .then((permissionStatus) => {
    console.log(`geolocation permission status is ${permissionStatus.state}`);
    permissionStatus.onchange = () => {
    console.log(
      `geolocation permission status has changed to ${permissionStatus.state}`
    );
    };
  }); */


const direccionMensaje = document.getElementById('direccionMensaje');

function obtenerDepProvinciaDistrito(lat, lng) {

  direccionMensaje.textContent = '';

  var url = 'https://maps.googleapis.com/maps/api/geocode/json?latlng=' + lat + ',' + lng + '&key=AIzaSyDzDZA11o6HopYzhhmlClVmi9zBW9fT1SM';

  fetch(url)
    .then(response => response.json())
    .then(data => {
      console.log(data)
      var addressComponents = data.results[0].address_components;

      var departamento = '';
      var provincia = '';
      var distrito = '';

      for (var i = 0; i < addressComponents.length; i++) {
        var types = addressComponents[i].types;
        if (types.includes('administrative_area_level_1')) {
          departamento = addressComponents[i].long_name;
        }
        if (types.includes('administrative_area_level_2')) {
          provincia = addressComponents[i].long_name;
        }
        if (types.includes('locality') || types.includes('sublocality') || types.includes('neighborhood')) {
          distrito = addressComponents[i].long_name;
        }
      }

      console.log('Departamento:', departamento);
      console.log('Provincia:', provincia);
      console.log('Distrito:', distrito);
      /* Distrito: P.j Santa Maria de Guadalupe Zona B   (deberia ser Tiabaya) 
      Distrito: Cercado De Arequipa (debe ser Arequipa)*/



      var distritoEstaEnSelect = opcionExisteEnSelect('distrito', distrito);

      if (distritoEstaEnSelect === true || distrito.toLocaleLowerCase == 'cercado de arequipa') {
        console.log(distrito, distritosSelect.options)
        console.log('si esta dentro de las opciones del html')

        //Si estableces el value a un select dinámicamente, el cambio no se reflejará automáticamente. Necesitas establecer el atributo selected en la opción correspondiente


        // Verificar si el valor de la variable existe en el objeto distritosArequipa
        let distritoExisteEnObjeto = false;
        for (let index in distritosArequipa) {
          // console.log(index, distritosArequipa[index])
          if (distritosArequipa[index].nombre.toLowerCase() === distrito.toLowerCase()) {
            distritoExisteEnObjeto = true;

            //si algun opctio habia sido seleccionado, quitarle ese atributoy darselo al distrito del mapa
            let opcionSeleccionada = distritosSelect.querySelector('[selected]');
            if (opcionSeleccionada) {
              opcionSeleccionada.removeAttribute('selected');
            }

            let opcionPorAutoseleccionar = distritosSelect.querySelector(`option[value="${index}"]`);

            opcionPorAutoseleccionar.selected = true;
            //cuando hay dos con selected,el mas reciente es
            console.log(opcionPorAutoseleccionar)
            break;
          }
        }
        //si no lo encuentra, no hacer nada pero mostrar el mismo mensaje permanente, hacemos envios a distritos a,b,c,d,y e


      } else {
        // console.log('no esta dentro de las opciones');


        direccionMensaje.textContent = `${distrito} no se encuentra dentro de nuestra área de entregas`;


      }
    })
    .catch(error => console.error(error));
}



//Street-level addresses returned by the Google Maps Geocoding API now favor the local language, while keeping the address understandable as much as possible for both a user who only reads the requested language as well as locals.




/*  */

document.getElementById("registrar_dir").addEventListener("click", formDireccion);
function formDireccion() {
  let latbox = document.getElementById('latbox').value;
  let lngbox = document.getElementById('lngbox').value;
  if (latbox == "" || lngbox == "") {
    alert('Necesitamos que marque su ubicacion en el mapa,para brindarle un mejor servicio');
    return false;
  }
  let direccion = document.getElementById('direccion').value;
  let nombre = document.getElementById('nombre').value;
  let referencia = document.getElementById('referencia').value;
  if (direccion == '' || nombre == '' || referencia == '') {
    alert("Los campos nombre, direccion y referencia son obligatorios");
    return false;
  }
  let departamento = document.getElementById('departamento').value;
  let provincia = document.getElementById('provincia').value;

  let ubigeo = departamento + provincia + distrito;
  let coordenadas = latbox + "," + lngbox;

  const xhttp = new XMLHttpRequest();
  xhttp.onload = function () {
    let response = JSON.parse(this.responseText);
    console.log(response);
    if (response['error'] === false) {

      let DomDireccion = '<div class="direccion ui grid addAddress">' +
        '<div class="row" ><input type="radio" class="radioDireccion" style="margin-top:3px !important; margin-right:5px; " name="direccion" value="' + response['data'] + '" id="radio0"> <label for="radio0"> Seleccionar</label></div>' +
        '<div class="row"><h4>' + nombre + '</h4></div>' +
        '<div class="row">' + direccion + '</div>' +
        '<div class="row">Ref: ' + referencia + '</div>' +
        '</div>';
      $(".lista_direcciones").prepend(DomDireccion);
      $(".addAddress").css("display", "none");

      //listaDirecciones.append(DomDireccion);
      $('.ui.modal.nuevaDireccion').modal('hide');
      //document.getElementById("radio0").checked = true;
      location.reload();
    }

  }
  xhttp.open("POST", "./src/ajax/direccion.php");
  xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  xhttp.send("nombre=" + nombre + "&ubigeo=" + ubigeo + "&direccion=" + direccion + "&referencia=" + referencia + "&coordenadas=" + coordenadas + "&nueva=direccion");
  console.log("save address");

  // nombre=a&ubigeo=0401undefined&direccion=Victor Lira 509 Cercado, Arequipa 04001, Peru&referencia=a&coordenadas=-16.40860170962769,-71.52928043369944&nueva=direccion
  // { error: true, token: "", message: "Expired token", data: "" }

}