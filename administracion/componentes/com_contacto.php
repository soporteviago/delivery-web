<?php
include_once("../ajax/ajax.php");
$ajax = new NewAjax();
$resp_Contactos = $ajax->DatosListaContactos();

$datosContacto ="";

//var_dump($resp_Contactos); 
//HACER FORMULARIO DE RECLAMOS - ACCION (?)
?>

<table class="ui red compact celled selectable structured table center aligned">
    <thead>
        <tr>
            <th rowspan="2" Style="width: 20%;">Nombres</th>
            <th rowspan="2" Style="width: 10%;">Celular</th>
            <th rowspan="2" Style="width: 10%;">EMAIL</th>
            <th rowspan="2" Style="width: 10%;">Asunto</th>
            <th rowspan="2" Style="width: 35%;">Mensaje</th>
            <th rowspan="2" Style="width: 10%;">Fecha</th>
            <th colspan="4" Style="width: 5%;">Acción</th>
        </tr>

        <tr>
            <th>Atender</th>
        </tr>
    </thead>

    <tbody>

        <?php

        foreach ($resp_Contactos as $key => $val) {
            $tr="";
            if($val["estado"]==""){
                $tr = '<tr class="tr pendiente">';
            }elseif ($val["estado"]=="1"){
                $tr = '<tr class="tr atendido">';
            }

            $datosContacto =    
                                '<td>'.$val["nombres"].'</td>'.
                                '<td>'.$val["celular"].'</td>'.
                                '<td>'.$val["email"].'</td>'.
                                '<td>'.$val["asunto"].'</td>'.
                                '<td>'.$val["mensaje"].'</td>'.
                                '<td>'.$val["fecha"].'</td>'.
                                '<td><i class="big podcast link icon btnAtenderSolicitud" data-idcontacto="'.$val["id"].'" data-respuesta="'.$val["respuesta"].'"></i></td>'
                            .'</tr>';
            //}
            echo $tr . $datosContacto;
        }
        
        ?>

    </tbody>

</table>
<!--___________________________________________-->

<script>

    //ATENDER SOLICITUD DEL CONTACTO --------------------------------------------------------------------------|
    $(".btnAtenderSolicitud").click(function(){

        var IDContacto = this.dataset.idcontacto;
        var Respuesta = this.dataset.respuesta;
        //console.log(datoFiltro);
        console.log(IDContacto+" -- "+Respuesta);

        $.ajax({
                method: "POST",
                url: "ajax/ajax.php",
                data: {funcion: "atenderSolicitudContacto", text: IDContacto, text2: Respuesta},
                success: function(response) {
                    if (response.error === true) {
                        alert(response.message);
                    }else{
                        console.log(response);
                        swal({
                            title: "Solicitud atendida!",
                            text: "redireccionando en 2 segundos...",
                            type: "success",
                            timer: 1000,
                            showConfirmButton: false
                            }, function(){
                                //window.location.href = "adm_contacto.php";
                                reloadTable();
                                swal.close();
                            });
                        //console.log(response);
                        
                    }
                }
            });
    });

</script>

