<?php
include_once("../ajax/ajax.php");
$ajax = new NewAjax();
$resp_listaRepartidor = $ajax->DatosListaRepartidor();

//var_dump($resp_listaRepartidor);
?>

<table class="ui red compact celled selectable structured table center aligned" id="TablaRepartidores">
    <thead>
        <tr>
            <th rowspan="2" Style="width: 2%;">ID</th>
            <th rowspan="2" Style="width: 30%;">Nombres</th>
            <th rowspan="2" Style="width: 6%;">DNI</th>
            <th rowspan="2" Style="width: 10%;">Contacto</th>
            <th rowspan="2" Style="width: 5%;">Foto</th>
            <th rowspan="2" Style="width: 9%;">Fecha de Registro</th>
            <th rowspan="2" Style="width: 6%;">Cancelación de pago</th>
            <th rowspan="2" Style="width: 1%;">Estado</th>
            <th rowspan="2" Style="width: 6%;">Valoración</th>
            <th colspan="4" Style="width: 25%;">Acciones de Modificación</th>
        </tr>

        <tr>
            <th>Estado</th>
            <th>Foto</th>
            <th>Cancelación de <br>pago</th>
            <th>Telefonos</th>
        </tr>
    </thead>


    <tbody id="">
        <?php
        $datosRepartidor ="";
        foreach ($resp_listaRepartidor as $key => $val) {
            $datosRepartidor = '<tr >'.
                                    '<td class="identificadores">'.$val["id"].'</td>'.
                                    '<td>'.$val["nombres"].'</td>'.
                                    '<td>'.$val["numeroDoc"].'</td>';

            if($val["telefono"] != "NaN" && $val["telefono2"] != "NaN"){
                //print($val["telefono2"]);
                $datosRepartidor .= '<td><i class="mobile alternate icon"></i>'.$val["telefono"].'<br><i class="mobile alternate icon"></i>'.$val["telefono2"].'</td>';
            }else if($val["telefono2"] == "NaN"){
                $datosRepartidor .= '<td><i class="mobile alternate icon"></i>'.$val["telefono"].'</td>';
            }else{
                $datosRepartidor .= '<td><i class="mobile alternate icon"></i></td>';
            }
                                    
            
            if(isset($val["foto"])){ //Verificar si el repartidor cuenta con una imagen
                $datosRepartidor .= '<td> <img class="ui tiny circular image imgPerfilRepartidor" src="https://www.aqupe.com/data/image/repartidor/'.$val["foto"].'" width="100%"> </td>';
            }else{ //Coloca una silueta en caso de no encontrar imagen
                $datosRepartidor .= '<td> <img class="ui tiny circular image" src="./img/no_image.png" width="100%"> </td>';
            }
            $datePago = $newDate = date("d-m-Y", strtotime($val["fechaRegularizado"]));
            $datosRepartidor .= 
                                    '<td>'.$val["fechaRegistro"].'</td>'.
                                    '<td>'.$datePago.'</td>'.
                                    '<td> '.$val["estado"].'</td>'.
                                    '<td>'.'<div class="ui star rating" data-rating="3"></div></td>'. //COLOCAR ESTRELLAS '.$val["valoracion"].' 
                                    '<td>'. //Inicio Boton de cambio de estado----------
                                        '<div class="ui floated compact">
                                            <div class="ui fitted toggle checkbox">';

            if($val["estado"] == 1){
                $datosRepartidor .=             '<input class="chkEstado" id="'.$val["id"].'" type="checkbox" checked>';
            }else{
                $datosRepartidor .=             '<input class="chkEstado" id="'.$val["id"].'" type="checkbox">';
            }

            $datosRepartidor .=                 '<label></label>
                                            </div>
                                        </div>'. 
                                    '</td>'. 

                                    '<td> <label class=" custom-file-upload">'. //CAMBIO DE FOTO DE PERFIL -----------------------------------------------|
                                            '<input type="file" class="seleccionImagen" id="'.$val["id"].'-'.$val["nombres"].'" accept="image/*">'.
                                            '<i class="file large circular image outline icon"></i>'. 
                                        '</label>'.
                                    '</td>'.

                                    //MOSTRAR EL CALENDARIO ABIERTO EN EL MODAL -------------------------------------------------- 
                                    '<td> 
                                        <label class="custom-file-upload">'.
                                            '<i class="calendar big alternate outline icon btnCalendario" data-repartidor="'.$val["id"].'"></i>'.
                                        '</label>'.
                                    '</td>'.
                                    //Boton de cambio de Numeros
                                    '<td><i class="big icons btnMovil" id="'.$val["id"].'-'.$val["telefono"].'/'.$val["telefono2"].'"><i class="phone icon"></i><i class="bottom left yellow corner pencil  icon"></i></i></td>'.
                                    //'<td><i class="big mobile alternate link icon btnMovil" id="'.$val["id"].'-'.$val["telefono"].'/'.$val["telefono2"].'"></i>'.'</td>'
                                '</tr>';
  
            echo  $datosRepartidor;
        }
        ?>


    </tbody>

</table>
<!--___________________________________________-->



<!--MODAL---CALENDARIO------------------------- -->
<div class="ui tiny modal" id="Ventana1">
        <div class="header">¿Estás seguro de actualizar la fecha de cancelación de pago?</div>
        <div class="content">
            <div class="iu items">
                <div class="item">
                    <div id="datepicker"></div>
                </div>
            </div>
        </div>

        <div class="actions">
            <div class="ui buttons">
                <button class="ui negative button" >Cancelar</button>
                <div class="or"></div>
                <button class="ui positive button AccionConfirmarFecha">Confirmar</button>
            </div>
        </div>
</div>
<!--___________________________________________--> 


<!--MODAL---TELEFONOS------------------------- -->
<div class="ui tiny modal" id="Ventana2">
        <div class="header">¿Estás seguro de actualizar los números de teléfono?</div>
        <div class="content">
            <div class="iu items">
                <div class="item"><!--Cambiar estilo de Inputs-->
                    <p class="ui input focus rotulo" style="display: block;">Teléfono N°1: <input id="Telf1" type="number" maxlength="9" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" /><i> (Máximo 9 dígitos)</i></p>
                    <p class="ui input focus rotulo" style="display: block;">Teléfono N°2: <input id="Telf2" type="number" maxlength="9" oninput="if(this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" /><i> (Máximo 9 dígitos)</i></p>
                </div>
            </div>
        </div>

        <div class="actions">
            <div class="ui buttons">
                <button class="ui negative button AccionCancelarCambioTelefonos" >Cancelar</button>
                <div class="or"></div>
                <button class="ui positive button AccionConfirmarTelefonos">Confirmar</button>
            </div>
        </div>
</div>
<!--___________________________________________--> 


<!--MODAL---IMAGEN------------------------- -->
<div class="ui tiny modal" id="Ventana3">
        <div class="header">¿Estás seguro de actualizar la foto de perfil?</div>
        <div class="content" id="modalImagen">
            <div class="iu items">
                <div class="item">
                    <img id="imagenPrevisualizacion" style="width: 100%; max-width: 300px; min-width: 100px;">
                </div>
            </div>
        </div>

        <div class="actions">
            <div class="ui buttons">
                <button class="ui negative button AccionCancelarImagen" >Cancelar</button>
                <div class="or"></div>
                <button class="ui positive button AccionConfirmarImagen">Confirmar</button>
            </div>
        </div>
</div>
<!--___________________________________________--> 


<script>
    var Movil1 = "";
    var Movil2 = "";
    var IDRepartidor = "";
    var nuevaFecha = "";
    var dataRepartidor ="";

    //Cambiar Idioma del DatePicker |---------------------
    $.datepicker.regional['es'] = {
        closeText: 'Cerrar',
        prevText: '< Ant',
        nextText: 'Sig >',
        currentText: 'Hoy',
        monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
        monthNamesShort: ['Ene','Feb','Mar','Abr', 'May','Jun','Jul','Ago','Sep', 'Oct','Nov','Dic'],
        dayNames: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
        dayNamesShort: ['Dom','Lun','Mar','Mié','Juv','Vie','Sáb'],
        dayNamesMin: ['Do','Lu','Ma','Mi','Ju','Vi','Sá'],
        weekHeader: 'Sm',
        dateFormat: 'yy-mm-dd',
        firstDay: 1,
        isRTL: false,
        showMonthAfterYear: false,
        yearSuffix: ''
    };
    $.datepicker.setDefaults($.datepicker.regional['es']); //----------|
    

    $(document).ready(function(){

        var base64String = "";
        var tipoIMG = "";
        var datoINPUT = "";
        var nombreImagen = "";

        $('#Telf1').change(function(){
            var telefonoN1 = document.getElementById("Telf1").value;
            if(telefonoN1.length == 0){
                $('#Telf1').popup({
                    variation: 'inverted',
                    content  : 'Debe registrar al menos un número de teléfono'
                });
            }else if(telefonoN1.length > 0){
                $popup().hide();
            }
            //console.log(document.getElementById("Telf1").value);
        });

        // EVENTO DE CARGA DE IMAGEN AL MODAL y CONVERSION A BASE 64 |----------------------------------
        $('.seleccionImagen').change(function(e){
            // Los archivos seleccionados, pueden ser muchos o uno
            datoINPUT = $(this).closest('.seleccionImagen').attr('id');
            $seleccionArchivos = document.getElementById(datoINPUT);
            $imagenPrevisualizacion = document.querySelector("#imagenPrevisualizacion");
            console.log($imagenPrevisualizacion);

            const archivos = $seleccionArchivos.files;
            // Si no hay archivos salimos de la función y quitamos la imagen
            if (!archivos || !archivos.length) {
                $imagenPrevisualizacion.src = "";
                return;
            }
            // Ahora tomamos el primer archivo, el cual vamos a previsualizar
            const primerArchivo = archivos[0];
            // Lo convertimos a un objeto de tipo objectURL
            const objectURL = URL.createObjectURL(primerArchivo);
            // A la etiqueta IMG, le cargamos la imagen subida usando su URL
            $imagenPrevisualizacion.src = objectURL;
            //console.log($imagenPrevisualizacion.src);

            var file = document.getElementById(datoINPUT)['files'][0]; //OBTIENE LA IMAGEN DE LA ETIQUETA IMG
            var reader = new FileReader();
            reader.onload = function () {
                base64String = reader.result.replace("data:", "")
                    .replace(/^.+,/, "");
                imageBase64Stringsep = base64String;
            }
            reader.readAsDataURL(file);

            nombreImagen = file["name"]; // Obtener nombre de la imagen
            tipoIMG = file["type"];
            //console.log(base64String);
            console.log(file);
            $('#Ventana3').modal('setting', 'closable', false).modal('show');
        }); //-------------------------------------------------------------------------|


        //Limpiar variables que contienen datos IMG |-------------------------------
        $(".AccionCancelarImagen").click(function(){
        });
        
        
        //ABRIR MODAL DEL CALENDARIO |-------------------------------
        $(".btnCalendario").click(function() {
            dataRepartidor = this.dataset.repartidor; //Obtener ID del repartidor cuando se abre el calendario
            $( "#datepicker" ).datepicker();
            $('#Ventana1').modal('setting', 'closable', false).modal('show');
        });

        //CONFIRMAR FECHA SELECCIONADA |-------------------------------
        $(".AccionConfirmarFecha").click(function(){
            var objHora = new Date();
            nuevaFecha = $("#datepicker").val() + " " + objHora.toLocaleTimeString();
            console.log(nuevaFecha);
            $.ajax({
                    method: "POST",
                    url: "php_code/ajax.php",
                    data: {funcion: "actualizarCancelacionPago", text: dataRepartidor, text2: nuevaFecha},
                    success: function(response) {
                        if (response.error === true) {
                            alert(response.message);
                        }else{
                            $('#Ventana1').modal('hide');
                            $('#Ventana1').remove();
                            reloadTable();
                        }
                    }
                });

        });

        //ABRIR MODAL DE TELEFONOS |--------------------------------------------------------------------------------
        $(".btnMovil").click(function() {
            var datoTelefonos = $(this).closest('i').attr('id');
            var aux_estado = "vacio";
            let Caracter = "";

            for (let i = 0; i < datoTelefonos.length; i++) {
                Caracter = datoTelefonos.substr(i,1);
                if(Caracter!="-" && aux_estado=="vacio"){
                    IDRepartidor = IDRepartidor + Caracter;
                    //console.log("REPARTIDOR POS "+i +" : "+IDRepartidor);
                }else if(Caracter!="/" && Caracter!="-" && Movil1.length<=8){
                    Movil1 = Movil1 + Caracter;
                    //console.log("Movil 1 POS "+i +" : "+Movil1);
                }else{
                    if(Caracter=="/"){
                        Movil2 = datoTelefonos.substr((i+1),datoTelefonos.length);
                        break;
                    }else{
                        Movil2 = datoTelefonos.substr((i+1),datoTelefonos.length);
                        //console.log("CADENA POS "+i +" : "+datoTelefonos);
                        //console.log("Movil 2 POS "+i +" : "+Movil2);
                        aux_estado = "completo";
                    }
                }
            }
            //console.log("ONE REP: "+ IDRepartidor +"\nT1: "+ Movil1 + " \nT2: " + Movil2);

            $("#Telf1").val((Movil1));
            $("#Telf2").val((Movil2));
            $('#Ventana2').modal('setting', 'closable', false).modal('show');

        });

        //Limpiar variables que contienen datos del telefono |-------------------------------
        $(".AccionCancelarCambioTelefonos").click(function(){
            Movil1 = "";
            Movil2 = "";
            IDRepartidor = "";
        });

        //CONFIRMAR ACTUALIZACION DE TELEFONOS SELECCIONADA |-------------------------------|------------No se pueden reducir numero--------------|
        $(".AccionConfirmarTelefonos").click(function(){
            Movil1 = document.getElementById("Telf1").value;
            Movil2 = document.getElementById("Telf2").value;
            
            $.ajax({
                    method: "POST",
                    url: "php_code/ajax.php",
                    data: {funcion: "actualizarTelefonos", text: parseInt(Movil1), text2: parseInt(Movil2), text3: IDRepartidor},
                    success: function(response) {
                        if (response.error === true) {
                            alert(response.message);
                        }else{
                            console.log("TWO REP: "+ IDRepartidor +"\nT1: "+ Movil1 + " \nT2: " + Movil2);
                            $('#Ventana2').modal('hide');
                            $('#Ventana2').remove();
                            reloadTable();
                        }
                    }
                });
        });

        //CHECKBOX DE ESTADOS --------------------------------------------------FINALIZADO------------------------
        $('.chkEstado').click(function(){
            var IDRepartidor = "";
            var selectEstado = 0;
            if ($(this).prop('checked')) {
                IDRepartidor = $(this).closest('.chkEstado').attr('id');
                selectEstado = 1;
                //console.log(IDRepartidor+"-"+selectEstado);
            }else{
                IDRepartidor = $(this).closest('.chkEstado').attr('id');
                selectEstado = 0;
                //console.log(IDRepartidor+"-"+selectEstado);
            }

            $.ajax({
                    method: "POST",
                    url: "php_code/ajax.php",
                    data: {funcion: "actualizarEstado", text: IDRepartidor, text2: selectEstado},
                    success: function(response) {
                        if (response.error === true) {
                            alert(response.message);
                        }else{
                            reloadTable();
                        }
                    }
                });
        });

        //IMAGEN --------------------------------------------------FINALIZADO------------------------
        $(".AccionConfirmarImagen").click(function(){

            var IDRepartidor = "";
            var Nombre = "";
            var archivo = "data:"+tipoIMG+";base64,"+base64String;
            let Caracter = "";

            for (let i = 0; i < datoINPUT.length; i++) {
                Caracter = datoINPUT.substr(i,1);

                if(Caracter!="-"){
                    IDRepartidor = IDRepartidor + Caracter;
                }else{
                    datoINPUT = datoINPUT.substr((i+1),datoINPUT.length);
                    Nombre = datoINPUT;
                    break;
                }
            }

            //console.log(nombreImagen);
            $.ajax({
                    method: "POST",
                    url: "php_code/ajax.php",
                    data: {funcion: "actualizarFoto", text: IDRepartidor, text2: nombreImagen, text3: archivo},
                    success: function(response) {
                        if (response.error === true) {
                            alert(response.message);
                        }else{
                            console.log(response);
                            $('#Ventana3').modal('hide');
                            $('#Ventana3').remove();
                            reloadTable();
                        }
                    }
                });

            
            //console.log(datoINPUT);
        });



        //CODIGO PARA EL RATING
        $('.ui.rating').rating({
            initialRating: 0,
            maxRating: 5,
            clearable: true,
            onRate: function(value) {
                console.log('Nro de estrellas: ' + value);
            },
        });

    });
        
        
</script>




