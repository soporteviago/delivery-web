<?php
include_once("../ajax/ajax.php");
$ajax = new NewAjax();
$resp_solicitudRepartidor = $ajax->DatosSolicitudRepartidor();

//var_dump($resp_solicitudRepartidor);
?>

<table class="ui red compact celled selectable structured table center aligned" id="TablaSolicitudRepartidores">
    <thead>
        <tr>
            <th rowspan="2" Style="width: 2%;">ID</th>
            <th rowspan="2" Style="width: 28%;">Nombres y Apellidos</th>
            <th rowspan="2" Style="width: 6%;">DNI</th>
            <th rowspan="2" Style="width: 18%;">Email</th>
            <th rowspan="2" Style="width: 15%;">Teléfonos</th>
            <th rowspan="2" Style="width: 10%;">Fecha de registro</th>
            <th rowspan="2" Style="width: 4%;">Detalle vehículo</th>
            <th rowspan="2" Style="width: 4%;">Licencia</th>
            <th rowspan="2" Style="width: 3%;">Categoria</th>
            <th colspan="4" Style="width: 10%;">Acciones</th>
        </tr>

        <tr>
            <th>Aceptar</th>
            <th>Denegar</th>
        </tr>
    </thead>

    <tbody id="">
        <?php
        $datosRepartidor ="";
        foreach ($resp_solicitudRepartidor as $key => $val) {
            $datosRepartidor = '<tr >'.
                                    '<td>'.$val["idRepartidor"].'</td>'.
                                    '<td>'.$val["nombre"]." ".$val["apellidos"].'</td>'.
                                    '<td>'.$val["numeroDoc"].'</td>'.
                                    '<td>'.$val["email"].'</td>'.
                                    '<td class="est_telefonos"><i class="mobile alternate icon"></i>'.$val["telefono"].'<br><i class="mobile alternate icon"></i>'.$val["telefono2"].'</td>'.
                                    '<td> '.$val["fechaRegistro"].'</td>';

                                    //Abrir detalle de vehiculo POPUP-------------------------|
                                    if(isset($val["vehiculos"])){
                                        $resp_detalleVehiculo = $val["vehiculos"];
                                        foreach($resp_detalleVehiculo as $k => $val2){
                                            $datosRepartidor .= '<td><i class="big car link icon btnDetalleVehiculo"
                                                                        data-title="Detalle del vehículo" 
                                                                        data-content="'.
                                                                            'ID: '.$val2["idVehiculo"].' 
                                                                            Matrícula: '.$val2["matricula"].'
                                                                            Tipo de vehículo: '.$val2["tipoVehiculo"].'
                                                                            Marca: '.$val2["marca"].'
                                                                            Modelo: '.$val2["modelo"].'
                                                                            Año: '.$val2["año"].'
                                                                            Color: '.$val2["color"].
                                                                        '">
                                                                </i></td>'.
                                                                '<td>'.$val2["licencia"].'</td>'.
                                                                '<td>'.$val2["categoria"].'</td>';
                                        }
                                    }

            $datosRepartidor .='<td> <i class="big user plus link icon green btnAceptarSolicitud" data-nrodoc="'.$val["numeroDoc"].'" data-email="'.$val["email"].'"></i></td>'.
                                '<td> <i class="big user times link icon red btnDenegarSolicitud" data-repartidor="'.$val["idRepartidor"].'"></i></td>'
                                .'</tr>';
  
            echo  $datosRepartidor;
        }
        ?>
    </tbody>

</table>
<!--___________________________________________-->

<script>

    //POPUP del detalle del vehiculo
    $('.btnDetalleVehiculo').popup({
        on    : 'click'
    });

    //ACEPTAR SOLICITUD REPARTIDOR --------------------------------------------------------------------------|
    $(".btnAceptarSolicitud").click(function(){

        var nroDoc = this.dataset.nrodoc;
        var email = this.dataset.email;
        console.log(nroDoc + "----" + email);

        $.ajax({
                method: "POST",
                url: "php_code/ajax.php",
                data: {funcion: "aceptarSolicitudRepartidor", text: nroDoc, text2: email},
                success: function(response) {
                    if (response.error === true) {
                        alert(response.message);
                    }else{
                        console.log(response);
                        swal({
                            title: "Solicitud aceptada!",
                            text: "redireccionando en 2 segundos.",
                            type: "success",
                            timer: 2000,
                            showConfirmButton: false
                            }, function(){
                                window.location.href = "adm_solicitud_repartidor.php";
                            });

                        //console.log(response);
                        reloadTable();
                    }
                }
            });
    });

    //DENEGAR SOLICITUD REPARTIDOR --------------------------------------------------------------------------|
    $(".btnDenegarSolicitud").click(function(){

        var IDRepartidor = this.dataset.repartidor; //Obtener ID del repartidor por medio del dataset
        //console.log(IDRepartidor);

        $.ajax({
                method: "POST",
                url: "php_code/ajax.php",
                data: {funcion: "denegarSolicitudRepartidor", text: IDRepartidor},
                success: function(response) {
                    if (response.error === true) {
                        alert(response.message);
                    }else{
                        swal({
                            title: "Solicitud denegada!",
                            text: "redireccionando en 2 segundos.",
                            type: "error",
                            timer: 1000,
                            showConfirmButton: false
                            }, function(){
                                window.location.href = "adm_solicitud_repartidor.php";
                            });
                        //console.log(response);
                        reloadTable();
                    }
                }
            });
    });

</script>