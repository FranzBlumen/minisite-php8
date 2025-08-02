<?php
///////////////////////////// CONFIG ////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////
$skinEcom["gastosEnvio"]		=	0;
$skinEcom["urlMiCarrito"]		=	"micarrito.php";
$skinEcom["urlLogin"]			=	"login.php";
$skinEcom["urlExito"]			=	"comprafinalizada.php";
$skinEcom["urlError"]			=	"error.php";
$skinEcom["urlCheckout"]		=	"checkout.php";

$skinEcom["align"]				=	"left";	//left, right, center. alineacion de las etiquetas
$skinEcom["estiloTexto"]		=	"copete_obj";	//estilo de las etiquetas
$skinEcom["estiloSubTitulo"]	=	"subtitulo";	//estilo de las etiquetas
$skinEcom["estiloLink"]			=	"etiquetas";	//estilo de las etiquetas
$skinEcom["estiloCampo"]		=	"box";		//estilo de los campos de formulario
$skinEcom["estiloBoton"]		=	"bot";		//estilo de los botones
	
/////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////


$nombre_pagina = basename($_SERVER['PHP_SELF']);
if($nombre_pagina == $skinEcom["urlCheckout"]){
if(empty($_SESSION['sess_id_usuario_FE'])){ /// si no esta logueado
	
	header("location:".$skinEcom["urlLogin"] . "?accion=login&url=".urlencode($nombre_pagina));
	exit;
}
$carritoF = new carro();
if(empty($carritoF->cantItems)){
	header("location:" . $skinEcom["urlMiCarrito"]);
	exit;
}
}

$tipoUser = !empty($_SESSION['sess_tipoUser_FE']) ? $_SESSION['sess_tipoUser_FE'] : 0;

function FE_checkout(){
	
	global $conn, $clientes, $skinEcom, $tipoUser;

	/////////////////////////////////////////////////////////////////
	///////////// PASO UNO //////////////////////////////////////////
	/////////////////////////////////////////////////////////////////
	if(!isset($_GET['paso']) || $_GET['paso'] < 2 || $_GET['paso'] > 3){
		
		if(!isset($_GET['accion']) || $_GET['accion'] == ""){
		
		
		if(!isset($_SESSION['sess_cliente']) || empty($_SESSION['sess_cliente'])){
		
			$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios, " . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios_traduccion.id_usuario = " . $_SESSION['sess_id_usuario_FE']);
			$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
			
			//$_SESSION['sess_cliente']['nombre'] = $clienteEnvioB['nombre'] = $rs->fields['nombre'] . " " . $rs->fields['apellido'];
			$_SESSION['sess_cliente']['email'] = $clienteEnvioB['email'] = $rs->fields['email'];
			
			reset($clientes);

			while(list($i,$v)=each($clientes[$tipoUser]['fichas'][0]['campos'])){
				if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$i]['ecomDatoFactura'])){
				if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$i]['ecomDatoFactura']) && !empty($arrDatos[$i])){
					$_SESSION['sess_cliente'][$clientes[$tipoUser]['fichas'][0]['campos'][$i]['ecomDatoFactura']] = $clienteEnvio[$clientes[$tipoUser]['fichas'][0]['campos'][$i]['ecomDatoFactura']] = $arrDatos[$i];
				}else{
					$_SESSION['sess_cliente'][$clientes[$tipoUser]['fichas'][0]['campos'][$i]['ecomDatoFactura']] = $clienteEnvio[$clientes[$tipoUser]['fichas'][0]['campos'][$i]['ecomDatoFactura']] = "";
				}
				}
			}
			$rs->Close();
			
		}else{
			
			//$clienteEnvioB['nombre'] = $_SESSION['sess_cliente']['nombre'];
			$clienteEnvioB['email'] = $_SESSION['sess_cliente']['email'];
			while(list($is,$vs)=each($clientes[$tipoUser]['fichas'][0]['campos'])){
				if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$is]['ecomDatoFactura']) && isset($_SESSION['sess_cliente'][$clientes[$tipoUser]['fichas'][0]['campos'][$is]['ecomDatoFactura']])){
					$clienteEnvio[$clientes[$tipoUser]['fichas'][0]['campos'][$is]['ecomDatoFactura']] = $_SESSION['sess_cliente'][$clientes[$tipoUser]['fichas'][0]['campos'][$is]['ecomDatoFactura']];
				}
			}
			
		}

		
		?><table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="13%" class="copete_obj">Step 1 of 4</td>
    <td width="87%"></td>
  </tr>
  <tr>
    <td height="40" colspan="2"><div class="titulo"><?php echo ecom_direccion_entrega ?></div></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <?php
	
	while(list($i,$v)=each($clienteEnvio)){
		
  ?><tr>
    <td></td>
    <td class="<?php echo $skinEcom["estiloTexto"] ?>"><?php echo $clienteEnvio[$i]; ?></td>
  </tr>
  <?php
		
	}
	
  ?>
  <tr>
    <td></td>
    <td class="<?php echo $skinEcom["estiloTexto"] ?>"><?php echo $clienteEnvioB['email']; ?></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td></td>
    <td class="<?php echo $skinEcom["estiloTexto"] ?>">
      <input name="preCambiarEnvio" type="button" id="preCambiarEnvio" value="<?php echo ecom_cambiar ?>" onclick="Javascript: window.location='<?php echo $_SERVER['PHP_SELF'] . "?accion=cambiarEnvio" ?>';" class="<?php echo $skinEcom["estiloBoton"] ?>" />
       <input name="continuar" type="button" id="continuar" value="<?php echo ecom_continuar ?>" onclick="Javascript: window.location='<?php echo $_SERVER['PHP_SELF'] . "?paso=2" ?>';" class="<?php echo $skinEcom["estiloBoton"] ?>" />    </td>
  </tr>
  <tr>
    <td height="40"></td>
    <td class="<?php echo $skinEcom["estiloTexto"] ?>">&nbsp;</td>
  </tr>
</table>
<?php
	
	
	}else if(isset($_GET['accion']) && $_GET['accion'] == "cambiarEnvio"){
			
			
	$javaValidar = "'nombre','','R'";
	$javaValidar .= ",'apellido','','R'";

  if(isset($clientes[$tipoUser]['fichas'][0])){
  	for($j = 0; $j < count($clientes[$tipoUser]['fichas'][0]['campos']); $j++){
		$validarQue = "";
		if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$j]['ecomDatoFactura'])){
		
		
		if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$j]['esRequerido'])){
			$validarQue .= "R";
		}
		if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$j]['esEmail'])){
			$validarQue .= "isEmail";
		}
		if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$j]['esNumero'])){
			$validarQue .= "isNaN";
		}
		if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$j]['esFecha'])){
			$validarQue .= "isDate";
		}
		if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$j]['esNumeroEntre'])){
			$validarQue .= "inRange " . $clientes[$tipoUser]['fichas'][0]['campos'][$j]['esNumeroEntre'];
		}
		
		
		if(!empty($validarQue)){
			if(!empty($javaValidar)){
				$javaValidar .= ",";
			}
			$javaValidar .= "'" . $clientes[$tipoUser]['fichas'][0]['campos'][$j]['ecomDatoFactura'] . "','','" . $validarQue . "'";
		}
		
		}
	}
  }
  $javaValidar .= ",'email','','RisEmail'";
  
?>
<form name="form1" method="post" action="<?php echo $_SERVER['PHP_SELF'] . "?accion=cambiarEnvio" ?>" style="margin:0px;" onsubmit="FE_validateForm(<?php echo $javaValidar ?>);return document.returnValue"><table width="100%"  border="0" cellspacing="1" cellpadding="0">
  <tr>
    <td width="20%">&nbsp;</td>
    <td width="80%">&nbsp;</td>
  </tr>
  <tr>
    <td height="40" colspan="2"><div class="titulo"><?php echo ecom_cambiar_direccion_entrega ?></div></td>
    </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <?php
  while(list($i,$v)=each($clientes[$tipoUser]['fichas'][0]['campos'])){
	if(isset($clientes[$tipoUser]['fichas'][0]['campos'][$i]['ecomDatoFactura'])){
					
  ?>
  <tr>
    <td align="<?php echo $skinEcom["align"] ?>" class="<?php echo $skinEcom["estiloTexto"] ?>"><?php if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$i]['nombre'])){echo $clientes[$tipoUser]['fichas'][0]['campos'][$i]['nombre'];}else{echo "";} ?>: </td>
    <td class="error">
      <input name="<?php echo $clientes[$tipoUser]['fichas'][0]['campos'][$i]['ecomDatoFactura'] ?>" type="text" class="<?php echo $skinEcom["estiloCampo"] ?>" id="<?php echo $clientes[$tipoUser]['fichas'][0]['campos'][$i]['nombre'] ?>" value="<?php if(isset($_SESSION['sess_cliente'][$clientes[$tipoUser]['fichas'][0]['campos'][$i]['ecomDatoFactura']])){echo $_SESSION['sess_cliente'][$clientes[$tipoUser]['fichas'][0]['campos'][$i]['ecomDatoFactura']];} ?>" size="40" />
      <?php if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$i]['esRequerido'])){echo "*";} ?>    </td>
  </tr>
  <?php
  	}
  }
  ?>
  <tr>
    <td align="<?php echo $skinEcom["align"] ?>" class="<?php echo $skinEcom["estiloTexto"] ?>"><?php echo tex_email ?>: </td>
    <td class="error">
      <input name="email" type="text" class="<?php echo $skinEcom["estiloCampo"] ?>" id="<?php echo tex_email ?>" value="<?php if(isset($_SESSION['sess_cliente']['email'])){echo $_SESSION['sess_cliente']['email'];} ?>" size="40" />
      *    </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>
      <input name="cambiarEnvio" type="submit" class="<?php echo $skinEcom["estiloBoton"] ?>" id="cambiarEnvio" value="<?php echo ecom_cambiar ?>" onclick="FE_validateForm(<?php echo $javaValidar ?>);return document.returnValue" />    </td>
  </tr>
  <tr>
    <td height="40">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
</form><?php
			
		}
		
		
	/////////////////////////////////////////////////////////////////
	///////////// PASO DOS //////////////////////////////////////////
	/////////////////////////////////////////////////////////////////
	}else if($_GET['paso'] == 2){
		
		
		
		
		
		?><form name="form2" method="post" action="<?php echo $_SERVER['PHP_SELF'] . "?accion=formaPago" ?>" style="margin:0px">
<table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="13%" class="copete_obj">Step 2 of 4</td>
    <td width="87%"></td>
  </tr>
  <tr>
    <td height="40" colspan="2"><div class="titulo"><?php echo ecom_forma_pago ?></div></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
	<td>&nbsp;</td>
	</tr>
	<label for="formaPago_1">
  <tr class="menu_sub" onMouseOver="trOver(this, 'menuOver_sub', 'menu')" onMouseOut="trOut(this, 'menu_sub', 'menu')">
    <td align="center" valign="top">
      <input name="formaPago" type="radio" value="paypal" id="formaPago_1" <?php if(!isset($_SESSION['sess_cliente']['formaPago']) || (isset($_SESSION['sess_cliente']['formaPago']) && $_SESSION['sess_cliente']['formaPago'] == "paypal")){echo "checked=\"checked\"";} ?> />    </td>
    <td class="copete_obj">PayPal</td>
  </tr>
  </label>
  <tr>
    <td>&nbsp;</td>
	<td>&nbsp;</td>
</tr>
  <tr>
    <td>&nbsp;</td>
    <td>
      <input type="submit" name="Submit" value="<?php echo ecom_continuar ?>" class="<?php echo $skinEcom["estiloBoton"] ?>" /></td>
  </tr>
  <tr>
    <td height="40">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
</form><?php
		
		
		
		
		
	/////////////////////////////////////////////////////////////////
	///////////// PASO TRES /////////////////////////////////////////
	/////////////////////////////////////////////////////////////////
	}else if($_GET['paso'] == 3){
		
		
		
		
		
		?><form name="form2" method="post" action="" style="margin:0px">
<table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="50%" class="copete_obj">Step 3 of 4</td>
    <td width="50%"></td>
  </tr>
  <tr>
    <td height="40" colspan="2"><div class="titulo"><?php echo ecom_confirmacion ?></div></td>
  </tr>
  <tr>
  <?php
		
		$rsf = $conn->Execute("SELECT * FROM " . preDB . "usuarios, " . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios_traduccion.id_usuario = " . $_SESSION['sess_id_usuario_FE']);
		$arrDatosf = split("\[_VSD_\]",$rsf->fields['dato']);
		
		?>
    <td valign="top">
      <table width="100%"  border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td colspan="2" class="<?php echo $skinEcom["estiloSubTitulo"] ?>"><?php echo ecom_direccion_pago ?> <a href="<?php echo $skinEcom["urlLogin"] . "?accion=editar&url=" . urlencode(basename($_SERVER['PHP_SELF'])) ?>" class="<?php echo $skinEcom["estiloLink"] ?>">
            <?php
			 echo ecom_cambiar;
			 ?>
          </a> </td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
          <td width="21%"></td>
          <td width="79%" class="<?php echo $skinEcom["estiloTexto"] ?>"><?php echo $rsf->fields['nombre'] . " " . $rsf->fields['apellido']; ?></td>
        </tr>
        <?php
		reset($clientes);
		while(list($ip,$vp)=each($arrDatosf)){
		?>
        <tr>
          <td></td>
          <td class="<?php echo $skinEcom["estiloTexto"] ?>"><?php echo $vp; ?></td>
        </tr>
        <?php
		
		}
		
		?>
        <tr>
          <td></td>
          <td class="<?php echo $skinEcom["estiloTexto"] ?>"><?php echo $rsf->fields['email']; ?></td>
        </tr>
      </table></td>
	<td valign="top">
	  <table width="100%"  border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td colspan="2" class="<?php echo $skinEcom["estiloSubTitulo"] ?>"><?php echo ecom_direccion_entrega ?> <a href="<?php echo $_SERVER['PHP_SELF'] . "?accion=cambiarEnvio" ?>" class="<?php echo $skinEcom["estiloLink"] ?>">
            <?php
			 echo ecom_cambiar;
			 ?>
          </a>        </tr>
        <tr>
    	<td>&nbsp;</td>
    	<td>&nbsp;</td>
	  </tr>
        <?php
		reset($clientes);
		while(list($is,$vs)=each($clientes[$tipoUser]['fichas'][0]['campos'])){
		if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$is]['ecomDatoFactura'])){
		?>
        <tr>
          <td width="21%"></td>
          <td width="79%" class="<?php echo $skinEcom["estiloTexto"] ?>"><?php echo $_SESSION['sess_cliente'][$clientes[$tipoUser]['fichas'][0]['campos'][$is]['ecomDatoFactura']]; ?></td>
        </tr>
        <?php
		}
		}
		
		?>
        <tr>
          <td></td>
          <td class="<?php echo $skinEcom["estiloTexto"] ?>"><?php echo $_SESSION['sess_cliente']['email']; ?></td>
        </tr>
      </table>	  </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;    </td>
  </tr>
  <tr>
    <td colspan="2" class="<?php echo $skinEcom["estiloSubTitulo"] ?>"><?php echo ecom_forma_pago; ?>
    <?php
	/*
	?><a href="<?php echo $_SERVER['PHP_SELF'] . "?paso=2" ?>" class="<?php echo $skinEcom["estiloLink"] ?>">
        <?php
		 echo ecom_cambiar;
		 ?></a><?php
	*/
	?>	</td>
    </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr valign="top">
    <td class="<?php echo $skinEcom["estiloTexto"] ?>" style="padding-left:70px;"><?php echo $_SESSION['sess_cliente']['formaPago']; ?></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td colspan="2" class="<?php echo $skinEcom["estiloSubTitulo"] ?>"><?php echo ecom_detalles ?>
	<a href="<?php echo $skinEcom["urlMiCarrito"]; ?>" class="<?php echo $skinEcom["estiloLink"] ?>">
    <?php
	 echo ecom_cambiar;
	 ?></a>	</td>
    </tr>
  <tr>
    <td colspan="2"><?php
	
	$carrito = new carro();
	$carro = $carrito->carro;
	
	?><table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr class="etiquetas">
    <td class="subtitulo"><?php echo ecom_cantidad ?></td>
    <td class="subtitulo"><?php echo ecom_nombre ?></td>
    <td class="subtitulo" align="right"><?php echo ecom_precio_unitario ?></td>
    <td class="subtitulo" align="right"><?php echo ecom_precio_total ?></td>
  </tr>
  <?php
  if(!empty($carrito->cantItems)){
  $total = 0;
  $fondoImpar = true;
  while(list($i,$v)=each($carro['items'])){
  
  if($fondoImpar){
  	$colorfondoimpar = " bgcolor=\"#FAF9F5\"";
  }else{
  	$colorfondoimpar = " bgcolor=\"#F1EDE3\"";
  }
  $fondoImpar = !$fondoImpar;
  
  ?>
  <tr<?php echo $colorfondoimpar; ?>>
    <td align="center" class="parrafo" style="padding:5px;border-bottom:#DACEB1 solid 1px;"><?php echo $carro['items'][$i]['cantidad']; ?></td>
    <td style="padding:5px;border-bottom:#DACEB1 solid 1px;" class="<?php echo $skinEcom["estiloTexto"] ?>"><?php echo $carro['items'][$i]['nombre']; ?></td>
    <td style="padding:5px;border-bottom:#DACEB1 solid 1px;" align="right" class="parrafo"><?php echo $carro['moneda']; ?> <?php echo number_format($carro['items'][$i]['punitario'],2,".",""); ?></td>
    <td style="padding:5px;border-bottom:#DACEB1 solid 1px;" align="right" class="parrafo"><strong><?php echo $carro['moneda']; ?> <?php 
	
	echo number_format(($carro['items'][$i]['punitario'] * $carro['items'][$i]['cantidad']),2,".",""); 
	$total += ($carro['items'][$i]['punitario'] * $carro['items'][$i]['cantidad']);
	
	?></strong></td>
  </tr>
  <?php
  } //fin while
  }else{ // si no hay elementos
  ?>
  <tr align="center">
    <td height="40" colspan="4" class="error"><?php echo ecom_no_items ?></td>
  </tr>
  <?php
  }
  ?>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <?php
  if(!empty($skinEcom["gastosEnvio"])){
  ?>
  <tr>
    <td></td>
    <td></td>
    <td align="right" class="copete_obj"><?php echo ecom_costo_envio ?>:&nbsp;</td>
    <td align="right" class="copete_obj"><?php echo $carro['moneda']; ?> <?php 
	
		echo number_format($skinEcom["gastosEnvio"],2,".","");
		$total += $skinEcom["gastosEnvio"];
	
	?></td>
  </tr>
  <?php
  }
  ?>
  <tr>
    <td height="30"></td>
    <td></td>
    <td align="right" class="copete_obj"><strong><?php echo ecom_total ?>:&nbsp; </strong></td>
    <td align="right"><span class="subtitulo"><strong><?php echo $carro['moneda']; ?> <?php echo number_format($total,2,".",""); ?></strong></span></td>
  </tr>
</table>
      <div id="objPaginadoEtiquetaSubCat">&nbsp;</div></td>
    </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td><input name="confirmar" type="button" id="confirmar" value="<?php echo ecom_confirmar ?>" onclick="Javascript: window.location='<?php echo $_SERVER['PHP_SELF'] . "?accion=confirmar" ?>';" class="<?php echo $skinEcom["estiloBoton"] ?>" />    </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
</form><?php
		
		
		$rsf->Close();
		
		
	}
	
} /// fin funcion checkout










if(isset($_GET['accion']) && $_GET['accion'] == "cambiarEnvio" && isset($_POST['cambiarEnvio']) && $_POST['cambiarEnvio']){
	
	while(list($i,$v)=each($clientes[$tipoUser]['fichas'][0]['campos'])){
		if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$i]['ecomDatoFactura']) && isset($_POST[$clientes[$tipoUser]['fichas'][0]['campos'][$i]['ecomDatoFactura']])){
			$_SESSION['sess_cliente'][$clientes[$tipoUser]['fichas'][0]['campos'][$i]['ecomDatoFactura']] = $_POST[$clientes[$tipoUser]['fichas'][0]['campos'][$i]['ecomDatoFactura']];
		}
	}
	if(isset($_POST['nombre'])){
		$_SESSION['sess_cliente']['nombre'] = $_POST['nombre'];
	}
	if(isset($_POST['email'])){
		$_SESSION['sess_cliente']['email'] = $_POST['email'];
	}
	
	header("location:".$_SERVER['PHP_SELF']);
}


if(isset($_GET['accion']) && $_GET['accion'] == "formaPago"){
	
	if(isset($_POST['formaPago'])){
		$_SESSION['sess_cliente']['formaPago'] = $_POST['formaPago'];
	}
	
	header("location:".$_SERVER['PHP_SELF'] . "?paso=3");
	
}

////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////// CONFIRMACION ////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////
if(isset($_GET['accion']) && $_GET['accion'] == "confirmar"){
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "ecommerce_compras  WHERE id_compra = -1");
	$array_add = array();
		
		$rscli = $conn->Execute("SELECT * FROM " . preDB . "usuarios, " . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios_traduccion.id_usuario = " . $_SESSION['sess_id_usuario_FE']);
		$arrDatos = split("\[_VSD_\]",$rscli->fields['dato']);
			
	
		$array_add["cliente_id"]		=	$_SESSION['sess_id_usuario_FE'];
		//$array_add["cliente_nombre"]	=	$rscli->fields['nombre'] . " " . $rscli->fields['apellido'];
		reset($clientes);
		while(list($i,$v)=each($clientes[$tipoUser]['fichas'][0]['campos'])){
			if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$i]['ecomDatoFactura'])){
				$array_add[$clientes[$tipoUser]['fichas'][0]['campos'][$i]['ecomDatoFactura']] = isset($arrDatos[$i]) ? $arrDatos[$i] : NULL;
			}
		}
		$emailCliente = $array_add["cliente_email"] = $rscli->fields['email'];
		$rscli->Close();
		
		
		$array_add["envio_nombre"]		=	isset($_SESSION['sess_cliente']['nombre']) ? $_SESSION['sess_cliente']['nombre'] : NULL;
		$array_add["envio_empresa"]		=	isset($_SESSION['sess_cliente']['cliente_empresa']) ? $_SESSION['sess_cliente']['cliente_empresa'] : NULL;
		$array_add["envio_direccion"]	=	isset($_SESSION['sess_cliente']['cliente_direccion']) ? $_SESSION['sess_cliente']['cliente_direccion'] : NULL;
		$array_add["envio_barrio"]		=	isset($_SESSION['sess_cliente']['cliente_barrio']) ? $_SESSION['sess_cliente']['cliente_barrio'] : NULL;
		$array_add["envio_ciudad"]		=	isset($_SESSION['sess_cliente']['cliente_ciudad']) ? $_SESSION['sess_cliente']['cliente_ciudad'] : NULL;
		$array_add["envio_codpostal"]	=	isset($_SESSION['sess_cliente']['cliente_codpostal']) ? $_SESSION['sess_cliente']['cliente_codpostal'] : NULL;
		$array_add["envio_provincia"]	=	isset($_SESSION['sess_cliente']['cliente_provincia']) ? $_SESSION['sess_cliente']['cliente_provincia'] : NULL;
		$array_add["envio_pais"]		=	isset($_SESSION['sess_cliente']['cliente_pais']) ? $_SESSION['sess_cliente']['cliente_pais'] : NULL;
		$array_add["envio_telefono"]	=	isset($_SESSION['sess_cliente']['cliente_telefono']) ? $_SESSION['sess_cliente']['cliente_telefono'] : NULL;
		$array_add["envio_email"]		=	isset($_SESSION['sess_cliente']['email']) ? $_SESSION['sess_cliente']['email'] : NULL;
		
		$array_add["metodo_pago"]		=	isset($_SESSION['sess_cliente']['formaPago']) ? $_SESSION['sess_cliente']['formaPago'] : NULL;
		
		$carrito = new carro();
		$carro = $carrito->carro;
		$array_add["moneda"] = $carro['moneda'];
		
		$array_add["fecha_compra"]			=	date("Y-m-d");
		$array_add["fecha_modificacion"]	=	date("Y-m-d");
		
    $insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
    $conn->Execute($insertSQL);
	$id_compra = $conn->Insert_ID();
    $rs->Close();
	
	
	reset($carro);
	if(!empty($carrito->cantItems)){
		$total = 0;
		$funciones = new funciones();
		
		while(list($i,$v)=each($carro['items'])){

			$rs = $conn->Execute("SELECT * FROM " . preDB . "ecommerce_compras_items WHERE id_item = -1");
			$array_add = array();
				$array_add["id_compra"]			=	$id_compra;
				$array_add["objeto_id"]			=	$carro['items'][$i]['ID'];
				$array_add["objeto_nombre"]		=	$carro['items'][$i]['nombre'];
				$array_add["objeto_precio"]		=	$funciones->formatearDatoEscritura($carro['items'][$i]['punitario'], "currency");
				$array_add["cantidad"]			=	$carro['items'][$i]['cantidad'];
				
				$subtotal = $carro['items'][$i]['cantidad'] * $carro['items'][$i]['punitario'];
				
				$array_add["precio_total"]		=	$funciones->formatearDatoEscritura($subtotal, "currency");
				
				$total += $subtotal;
				
			$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
		    $conn->Execute($insertSQL);
		    $rs->Close();
	
		}
	
	//////////////////////////// costo envio ////////////////////////////////////////////////////////
	$costoEnvio = number_format($skinEcom["gastosEnvio"],2,".","");
	$total += $skinEcom["gastosEnvio"];

	$rs = $conn->Execute("SELECT * FROM " . preDB . "ecommerce_compras_total WHERE id_total = -1");
	$array_add = array();
		$array_add["id_compra"]		= $id_compra;
		$array_add["titulo"]		= ecom_costo_envio . ": ";
		$array_add["texto_valor"]	= $carro['moneda'] . " " . $costoEnvio;
		$array_add["valor"]			= $funciones->formatearDatoEscritura($costoEnvio, "currency");
		$array_add["orden"]			= 1;
		
	$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
    $conn->Execute($insertSQL);
    $rs->Close();
	//////////////////////////////////////////////////////////////////////////////////////////////////
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "ecommerce_compras_total WHERE id_total = -1");
	$array_add = array();
		$array_add["id_compra"]		= $id_compra;
		$array_add["titulo"]		= ecom_total . ": ";
		$array_add["texto_valor"]	= $carro['moneda'] . " " . $total;
		$array_add["valor"]			= $funciones->formatearDatoEscritura($total, "currency");
		$array_add["orden"]			= 2;
		
	$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
    $conn->Execute($insertSQL);
    $rs->Close();
			
			
	}
	
	////////////////// MAILING ///////////////////////
	//////////////////////////////////////////////////
	//////////////////////////////////////////////////
	include("../includes_FE/FE_mail_ecommerce.php");
	//////////////////////////////////////////////////
	//////////////////////////////////////////////////



	//$rssys = $conn->Execute("SELECT * FROM " . preDB . "system WHERE 1");
			
	$mail = new phpmailer();
	$mail->From = emailSistema;
	$mail->FromName = tit_pagina; //ucfirst(strtolower($datos['nombre']));
			
	$mail->AddAddress($emailCliente);
	$mail->AddBCC(emailSistema);

	$mail->Username = userEmailSistema;
	$mail->Password = passEmailSistema;
	$mail->WordWrap = 72;
	$mail->IsHTML(true);
		
	$mail->Subject = tit_pagina . " - " . ecom_solicitud;
	$mail->Body    = $buffer;
			
	$mail->Send();
	echo $buffer;
	exit;
	$carro = new carro();
	$carro->vaciar();
	
	$msg = ecom_mensaje_compra_finalizada . "<br />" . ecom_mensaje_compra_id . " " . $id_compra;
	$msg = urlencode($msg);
	header("location:" . $skinEcom["urlExito"] . "?msg=" . $msg);
	exit;
	
}
////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////
?>