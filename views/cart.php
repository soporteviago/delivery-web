<div class="dassdsa" style="position: absolute; border-radius:50%; width: 20px; height: 20px; background-color:black; color:white">5<div>
    
<div id="myCart" class="popupCart ui flowing popup transition hidden "  style="background-color: rgba(250,250,250, .7); border: none !important">
    
		<table id="tbCart" class="ui inverted olive table" style=" color: black !important">
			<thead>
			<tr>
				<th><b>Descripcion</b></th>
				<th><b>Precio <br> Unidad</b></th>
				<th><b>Cantidad</b></th>
			</tr>
			</thead>
			<tbody></tbody>
			<?php 
			if (isset($_SESSION["cart"])) {
				$listaPedidos = $_SESSION["cart"];
				$cont = 0;
				foreach ($listaPedidos as $key => $row) {
					echo '<tr id="'.$row["id"].'" class="item">
					<td style="max-width:15rem">'.$row["descripcion"].'<br><a href="" class=""></i>Eliminar</a></td>
					<td><b>'.number_format($row["precioUnitario"],2).'</b></td>
					<td><div style="display: flex; flex-flow: row nowrap;">
							<button class="ui compact icon button btnRestar">
								<i class="minus icon"></i>
							</button>
							<div class="ui mini input" style="width: 2.3rem; text-align:center;">
								<input type="text" name="cantidad" class="cantidad" style="text-align: center !important;border-radius: 0px;padding: 0.6rem 0.3rem 0.5rem" readonly value="'.$row["cantidad"].'" min="1" max="20" placeholder="Buscar..." pattern="[0-9]">
							</div>
							<button class="ui compact icon button btnSumar">
								<i class="plus icon"></i>
							</button>
						</div>
					</td>
					</tr>';
					$cont++;
				}
				if($cont<1){
					echo '<tr><td colspan="3"><center><h4>Vacio</h4></center></td></tr>';
				}
			}
			?>
			</tbody>
		</table>
		
		<div class="ui red  button btnPagar">
        	<a href="checkout.php" style="coloR:#fff">Pagar<i class="right check icon"></i></a>
      	</div>
		<i style="color: red;">*La lista de tu carrito solo es valida por hoy</i>
		
	<script>
	$(document).ready(function(){
		$(".btnRestar").click(function(){
			var id = $(this).closest(".item").attr("id");
			var cantidad = $("#"+id+" .cantidad").val();
			//alert(cantidad);
			if (cantidad > 1){
				cantidad = parseFloat(cantidad) - 1;
				$("#"+id+" .cantidad").val(cantidad);
			}
		});
		$(".btnSumar").click(function(){
			var id = $(this).closest(".item").attr("id");
			var cantidad = $("#"+id+" .cantidad").val();
			//alert(cantidad);
			if(cantidad <= 15 ){
				cantidad = parseInt(cantidad) + parseInt(1);
				$("#"+id+" .cantidad").val(cantidad);
			}
		});
	})
	</script>
</div>