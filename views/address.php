<!-- modal de direccion es el de views/direccion.php -->
<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/address.css">
<section id="" class="nuevaDireccion contenedor-temporal ui modal ">
   <button type="button" class="ui basic close button absolute top-right"><i class="close icon"></i>
   </button>

   <div class="mb-1">
      <h3 class="all-caps">Dirección nueva</h3>
      <div id="permisoMensaje" class="ui positive message">
         <i class="close icon"></i>
         <p>Agrega tu ubicación actual concediéndonos el permiso de conocer tus coordenadas actuales aproximadas</p>
      </div>
   </div>

   <script>
      $('.message .close')
         .on('click', function() {
            $(this)
               .closest('.message')
               .transition('fade');
         });
   </script>
   <form action="" id="formDireccion" class="ui form">
      <div id="ubigeoFields" class="regionProvinciaDistrito fields">
         <div class="field">
            <label for="departamento" class="all-caps">Departamento</label>
            <select name="departamento" id="departamento" required class="ui dropdown">
               <option value="04">04-Arequipa</option>
            </select>
            <!-- <input type="text" name="shipping[first-name]" placeholder="First Name"> -->
         </div>
         <div class="field ">
            <label for="Provincia" class="all-caps">Provincia</label>
            <select name="provincia" id="provincia" required class="ui dropdown">
               <option value="01">01-Arequipa</option>
            </select>
         </div>
         <div class="field">
            <label for="distritos" class="all-caps">Distrito</label>
            <select name="distrito" id="distrito" required class="ui search dropdown">
               <!-- <option value="">Seleccione</option> -->
               <option value='01' selected>Arequipa</option>
               <option value='02'>Alto Selva Alegre</option>
               <option value='03'>Cayma</option>
               <option value='04'>Cerro Colorado</option>
               <option value='07'>Jacobo Hunter</option>
               <option value='09'>Mariano Melgar</option>
               <option value='10'>Miraflores</option>
               <option value='12'>Paucarpata</option>
               <option value='17'>Sachaca</option>
               <option value='22'>Socabaya</option>
               <option value='23'>Tiabaya</option>
               <option value='26'>Yanahuara</option>
               <option value='29'>José Luis Bustamante Y Rivero</option>
            </select>
         </div>
      </div>

      <div class="field">
         <div class="mt-mb">
            <b>Posiciona el puntero rojo sobre tu direccion, luego  haz clic en el boton "Confirmar ubicación"</b>
         </div>
         <div id="map_container">
            <div id="map_canvas"></div>
         </div>
         <button type="button" id="btnObtenerDireccion" class="ui button mia" disabled>Confirmar ubicación<i class="icon map marker alternate"></i></button>
      </div>

      <div class="required field ">
         <label for="direccion">Dirección</label>
         <div class="relative">
            <input type="text" name="direccion" id="direccion" required placeholder="" autocomplete="off" disabled>
            <div id="direccionMensaje" class=""></div>
         </div>
      </div>
      <div class="required field">
         <label for="referencia">Referencia</label>
         <textarea name="referencia" id="referencia" rows="1" placeholder="Agrega una referencia para  ayudarnos a identificar tu dirección (opcional)" required></textarea>
      </div>
      <div class="required field">
         <label for="nombre">Colócale un nombre a esta dirección</label>
         <input type="text" name="nombre" id="nombre" placeholder="Por ejemplo: casa, oficina, casa de vacaciones, etc." required autocomplete="off">
         <!-- <div class="ui basic red pointing prompt label transition hidden">no dejes el nombre vacio</div> -->
      </div>

      <div class="two fields actions">
         <button type="button" class="ui basic close cancel button flex items-centered" onclick="closeModalAddress">
            <i aria-hidden="true" class="right close icon"></i>
            <span>Cancelar</span>
         </button>
         <button type="button" id="registrar_dir" class="ui red button flex items-centered">
            <i aria-hidden="true" class="right save icon"></i>
            <span>Guardar dirección</span>
         </button>
      </div>
      <input type="hidden" id="latbox">
      <input type="hidden" id="lngbox">
   </form>

</section>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDzDZA11o6HopYzhhmlClVmi9zBW9fT1SM"></script>
<script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/setLocation.js"></script>
<script>
   $('select.dropdown')
      .dropdown();
</script>

<script>
    
   const openAddressModal = document.querySelector(".addAddress");
   openAddressModal.addEventListener("click", function() {
       //document.querySelector("#ubigeoFields").style.visibility  = "hidden";
      $('.nuevaDireccion')
         .modal({
            onShow: function() {
               initMap();
            }
         })
         .modal('show');
   })
   
   function closeModalAddress (){
       $('.nuevaDireccion').modal('hide');
    }
</script>
