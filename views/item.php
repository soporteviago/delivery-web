<aside id="" class=" ui longer modal transition hidden itemModal segment">
	<div class="header itemModalTitle">
		Item title
	</div>
	<input type="hidden" name="hash" id="hash" value="">
	<section class="scrolling image content">
		<div class="ui medium image">
			<img class="itemModalImage" style="width: 40rem;" src="<?php echo constant("PATH"); ?>data/image/aqupe-vacia.jpg">
		</div>
		<div class="description">
			<div class="itemModalAfiliado">Afiliado</div>
			<p class="itemModalDescription"></p>

			<div class="ui divider"></div>
			<div class="itemModalPrice"></div>
			<input type="hidden" name="precioUnitario" id="precioUnitarioModal" value="">
			<div class="ui divider"></div>
			<div>
				<label for=""><b>Cantidad</b></label>
				<button class="ui compact icon button btnRestarModal">
					<i class="minus icon"></i>
				</button>
				<div class="ui mini input" style="width: 2.3rem; text-align:center;">
					<input type="text" name="cantidadItem" id="cantidadItem" readonly value="1" min="1" max="20" placeholder="Buscar..." pattern="[0-9]" style="text-align: center !important;border-radius: 0px;padding: 0.6rem 0.3rem 0.5rem">
				</div>
				<button class="ui compact icon button btnSumarModal">
					<i class="plus icon"></i>
				</button>
			</div>
			<div class="ui divider"></div>
			<div class="itemModalTotal"></div>
			<input type="hidden" name="total" id="total" value="">
		</div>
	</section>
	
	<section class="actions ">
		<div class="ui basic approve button" onClick="$('#cantidadItem').val(1)">
			Cancelar<i class="right close icon"></i>
		</div>
		<div class="ui olive button btnAgregar">
			Añadir<i class="right cart plus icon"></i>
		</div>
		<div class="ui red  button btnPagar">
			Pagar<i class="right check icon"></i>
		</div>
	</section>
</aside>

<script>
	$(document).ready(function() {
		$(".btnAgregar").click(function() {
			let idItem = $(".itemModal").attr("id");
			let description = $(".itemModalTitle").html();
			let quantity = $("#cantidadItem").val();
			let price = $("#precioUnitarioModal").val();
			let subtotal = $("#total").val();
			dataPost = {
				id: idItem,
				descripcion: description,
				cantidad: quantity,
				precioUnitario: price,
				total: subtotal
			};
			let jqxhr = $.ajax({
					type: "POST",
					url: "/views/formCart.php",
					data: dataPost,
					beforeSend: function(xhr) {
						//let html = 'Anadir<i class="notched circle loading icon"></i>';
						$(".btnAgregar").html('Añadir <i class="notched circle loading icon"></i>');
					}
				})
				.done(function(res) {
					//console.log(dataPost);
					console.log(res); //alert(res);
					var dataRes = JSON.parse(res);
					if (dataRes["error"] === false) {
						if (dataRes["message"] == 'success, new') document.cookie = "idSession=" + dataRes["idSession"] + '; max-age=80600';
						let btnAddSuccess = 'Añadir <i class="check icon"></i>';
						$(".btnAgregar").html(btnAddSuccess);
						setTimeout(function() {
							$('.ui.longer.modal').modal('hide');
						}, 300);
					} else {
						alert("No se pudo agregar," + dataRes["message"]);
					}
					UpdateOrderTemp();
					$("#cantidadItem").val(1);
				})


				.fail(function() {
					alert("error");
				})
				.always(function() {
					/*var html = 'Anadir<i class="check icon"></i>';
					$(this).html(html);*/
					//alert( "complete" );
				});

			jqxhr.always(function() {
				/*setTimeout(function(){
					$('.ui.longer.modal').modal('hide');	
				}, 1000);*/
			});

		});
	})
</script>
<script>
	$(document).ready(function() {
		$(".btnPagar").click(function() {
			//document.cookie = "username=7758; expires=Thu, 01 Jan 2023 00:00:00 UTC; path=/;";
			//document.cookie = "comida_favorita=arroz; max-age=3600; path=/";
			//document.cookie = "color_favorito=amarillo";
			var idItem = $(".itemModal").attr("id");
			var description = $(".itemModalTitle").html();
			var quantity = $("#cantidadItem").val();
			var price = $("#precioUnitarioModal").val();
			var subtotal = $("#total").val();
			dataPost = {
				id: idItem,
				descripcion: description,
				cantidad: quantity,
				precioUnitario: price,
				total: subtotal
			};
			var jqxhr = $.ajax({
					type: "POST",
					url: "/views/formCart.php",
					data: dataPost,
					beforeSend: function(xhr) {
						//var html = 'Anadir<i class="notched circle loading icon"></i>';
						$(".btnPagar").html('Añadir <i class="notched circle loading icon"></i>');
					}
				})
				.done(function(res) {
					console.log(dataPost);
					console.log(res); //alert(res);
					var dataRes = JSON.parse(res);
					if (dataRes["error"] === false) {
						UpdateOrderTemp();
						if (dataRes["message"] == 'success, new') document.cookie = "idSession=" + dataRes["idSession"] + '; max-age=80600';
						var btnAddSuccess = 'Añadir <i class="check icon"></i>';
						$(".btnAgregar").html(btnAddSuccess);
						//window.location.href = "https://www.delftstack.com/howto/";

						window.location.href = "/carrito.php";
					} else {
						alert("No se pudo agregar," + dataRes["message"]);
					}
					UpdateOrderTemp();
				})


				.fail(function() {
					alert("error");
				})
				.always(function() {
					/*var html = 'Anadir<i class="check icon"></i>';
					$(this).html(html);*/
					//alert( "complete" );
				});

			jqxhr.always(function() {
				/*setTimeout(function(){
					$('.ui.longer.modal').modal('hide');	
				}, 1000);*/
			});
		})
	})
</script>
<script>
	$(document).ready(function() {
		$(".btnRestarModal").click(function() {
			let cantidad = $("#cantidadItem").val();
			//alert(cantidad);
			if (cantidad > 1) {
				cantidad = parseFloat(cantidad) - 1;
				$("#cantidadItem").val(cantidad);
			}
			total();
		});
		$(".btnSumarModal").click(function() {
			let cantidad = $("#cantidadItem").val();
			if (cantidad <= 19) {
				cantidad = parseInt(cantidad) + parseInt(1);
				$("#cantidadItem").val(cantidad);
			}
			//alert(cantidad);
			total();
		});
	})

	function total() {
		var cantidad = $("#cantidadItem").val();
		var precio = $("#precioUnitarioModal").val();
		console.log(cantidad + "----------------" + precio);
		var subtotal = parseFloat(cantidad) * parseFloat(precio);
		$(".itemModalTotal").html('<b>Total : </b> ' + subtotal);
		$("#total").val(subtotal.toFixed(2));
	}
</script>