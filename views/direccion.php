<div class="ui modal nuevaDireccion" >
    <form action="" id="formDireccion">
    <div class="ui form" style="background-color: #fff; padding:2rem !important">
        <h3>Registrar nueva direccion</h3>
        <div class="field">
            Nombre
            <input type="text" name="nombre" id="nombre" required>
        </div>
        <div class="field">
        <label for="">Direccion</label>
            <input type="text" name="direccion" id="direccion" required>
        </div>
        <div class="field">
            <label for="">Referencia</label>
            <input type="text" name="referencia" id="referencia" >
        </div>
        <div class="three fields">
            <div class="field">
                <select name="departamento" id="departamento">
                    <option value="04">04-Arequipa</option>
                </select>
                <!-- <input type="text" name="shipping[first-name]" placeholder="First Name"> -->
            </div>
            <div class="field">
                <select name="provincia" id="provincia" required>
                    <option value="01">01-Arequipa</option>
                </select>
            </div>
            <div class="field">
                
                <select name="distrito" id="distrito" required>
                    <option>Seleccione</option>
                    <option value='01'>01 Arequipa</option>
                    <option value='02'>02 Alto Selva Alegre</option>
                    <option value='03'>03 Cayma</option>
                    <option value='04'>04 Cerro Colorado</option>
                    <option value='07'>07 Jacobo Hunter</option>
                    <option value='09'>09 Mariano Melgar</option>
                    <option value='10'>10 Miraflores</option>
                    <option value='12'>12 Paucarpata</option>
                    <option value='17'>17 Sachaca</option>
                    <option value='22'>22 Socabaya</option>
                    <option value='23'>23 Tiabaya</option>
                    <option value='26'>26 Yanahuara</option>
                    <option value='29'>29 José Luis Bustamante Y Rivero</option>
                </select>
            </div>
        </div>
        <div class="field">

            <label>Ubicación</label>
            <i>Click sobre su direccion</i>
            <div class="map" id="map" style="width: 100%; height: 250px;">

            </div>
            <input type="hidden" name="latbox" id="latbox" required>
            <input type="hidden" name="lngbox" id="lngbox">
        </div>
        <div class="two fields">
            <div class="field">
                
            </div>
            <div class="field actions" style="text-align: right;">
                <div class="ui basic approve button" onclick="closeModal">
                    Cancelar<i class="right close icon"></i>
                </div>
                <div id="registrar_dir" class="ui primary button">
                    Guardar direccion<i class="right close icon"></i>
                </div>
                <!-- <button class="ui basic approve button ">Cancelar </button>
                <a id="registrar_dir" class="ui red button ">Registrar </a> -->
            </div>
        </div>
    </div>
    </form>
</div>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCb1ZcOVurhP3JrQCIz6_tcW_nxDonRGR8"></script>
<script>
    var marker;
    var latlng = new google.maps.LatLng(-16.409466224575237, -71.5376489258259);
    var map = new google.maps.Map(document.getElementById('map'), {
        center: latlng,
        zoom: 15,
        mapTypeId: google.maps.MapTypeId.ROADMAP
    });
    google.maps.event.addListener(map, 'click', function(event) {
        placeMarker(event.latLng);
    });
    function placeMarker(location) {
        if ( marker ) {
            marker.setPosition(location);
        } else {
            marker = new google.maps.Marker({
                position: location, 
                map: map
            });
        }
        document.getElementById("latbox").value = location.lat();
        document.getElementById("lngbox").value = location.lng();
    }
</script>
<script>
    const closeModal = ()=>{
        $('.ui.modal.nuevaDireccion').modal('hide');
    }
    document.getElementById("nuevaDireccion").addEventListener("click", myFunction);
    function myFunction() {
        $('.ui.modal.nuevaDireccion').modal('show');
    }
</script>
<script>
    document.getElementById("registrar_dir").addEventListener("click", formDireccion);
    function formDireccion(){
        let latbox = document.getElementById('latbox').value;
        let lngbox = document.getElementById('lngbox').value;
        if (latbox=="" || lngbox=="") {
            alert('Necesitamos que marque su ubicacion en el mapa,para brincarle un mejor servicio');
            return false;
        }
        let direccion = document.getElementById('direccion').value;
        let nombre = document.getElementById('nombre').value;
        let referencia = document.getElementById('referencia').value;
        if (direccion == '' || nombre=='' || referencia =='') {
            alert("Los campos nombre, direccion y referencia son obligatorios");
            return false;
        }
        let departamento = document.getElementById('departamento').value;
        let provincia = document.getElementById('provincia').value;
        let distrito = document.getElementById('distrito').value;
        if (distrito == '' || distrito=='Seleccione') {
            alert("Seleccione el distrito");
            return false;
        }
        let ubigeo = departamento+provincia+distrito;
        let coordenadas = latbox+","+lngbox;
        
        const xhttp = new XMLHttpRequest();
        xhttp.onload = function() {
            let response = JSON.parse(this.responseText);
            console.log(response);
            if(response['error']===false){
                
                let DomDireccion = '<div class="direccion ui grid addAddress">'+
				'<div class="row" ><input type="radio" class="radioDireccion" style="margin-top:3px !important; margin-right:5px; " name="direccion" value="'+response['data']+'" id="radio0"> <label for="radio0"> Seleccionar</label></div>'+
				'<div class="row"><h4>'+nombre+'</h4></div>'+
				'<div class="row">'+direccion+'</div>'+
				'<div class="row">Ref: '+referencia+'</div>'+
				'</div>';
                $(".lista_direcciones").prepend(DomDireccion);
                $(".addAddress").css("display","none");
                
                //listaDirecciones.append(DomDireccion);
                $('.ui.modal.nuevaDireccion').modal('hide');
                //document.getElementById("radio0").checked = true;
                location.reload();
            }
            
        }
        xhttp.open("POST", "./src/ajax/direccion.php");
        xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhttp.send("nombre="+nombre+"&ubigeo="+ubigeo+"&direccion="+direccion+"&referencia="+referencia+"&coordenadas="+coordenadas+"&nueva=direccion");
                console.log(coordenadas);



    }
</script>
