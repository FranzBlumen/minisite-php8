<?php
///////////////////////////// CONFIG ////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////
$skinCarro = array();
$skinCarro["unico"]			=	1;		// 0 al agregar item que ya esta, se suma uno en cantidad
										// 1 al agregar item que ya esta, se crea otro item

$skinCarro["estiloEtiqueta"]	=	"etiquetas";
$skinCarro["estiloTexto"]	=	"parrafo";
$skinCarro["estiloLink"]		=	"etiquetas";
/////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////


function FE_carro_listado($tipo=""){
	
	global $skinCarro;
	
	$carrito = new carro();
	$carro = $carrito->carro;

	
	if($tipo == "micarrito"){ // fin si es carrito
	
	?>
<table width="250"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><div class="subtitulo"><?php echo ecom_mi_carrito ?></div></td>
  </tr>
  <tr>
    <td><table width="100%"  border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td width="100%" align="right" class="etiquetas" style="padding-right:10px;">
		<div style="font-size:24px;"><?php echo ecom_items_carro . ": " . $carrito->cantItems ?></div>
        <div style="font-size:16px;"><?php echo ecom_total . ": $ " . $carrito->get_monto() ?></div></td>
        <td width="1" align="center"><a href="micarrito.php"><img src="../images/carrito.png" width="70" height="86" border="0" /></a></td>
      </tr>
    </table></td>
  </tr>
</table>
<?php
	
	}else{ // si es listado
	
	?><div class="titulo"><?php echo ecom_mi_carrito; ?></div>
<table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr class="etiquetas">
    <td class="<?php echo $skinCarro["estiloEtiqueta"]; ?>"><?php echo ecom_cantidad ?></td>
    <td class="<?php echo $skinCarro["estiloEtiqueta"]; ?>"><?php echo ecom_nombre ?></td>
    <td align="right" class="<?php echo $skinCarro["estiloEtiqueta"]; ?>"><?php echo ecom_precio_unitario ?></td>
    <td align="right" class="<?php echo $skinCarro["estiloEtiqueta"]; ?>"><?php echo ecom_precio_total ?></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <?php
  if(!empty($carrito->cantItems)){
  while(list($i,$v)=each($carro['items'])){
  ?>
  <tr>
    <td class="<?php echo $skinCarro["estiloTexto"]; ?>"><?php echo $carro['items'][$i]['cantidad']; ?></td>
    <td class="<?php echo $skinCarro["estiloTexto"]; ?>"><?php echo $carro['items'][$i]['nombre']; ?></td>
    <td align="right" class="<?php echo $skinCarro["estiloTexto"]; ?>"><?php echo $carro['moneda']; ?> <?php echo number_format($carro['items'][$i]['punitario'],2,".",""); ?></td>
    <td align="right" class="<?php echo $skinCarro["estiloTexto"]; ?>"><?php echo $carro['moneda']; ?> <?php echo number_format(($carro['items'][$i]['punitario'] * $carro['items'][$i]['cantidad']),2,".",""); ?></td>
    <td align="center"><a href="<?php echo $_SERVER['PHP_SELF'] . "?accion=borrarUnoCarro&id_item=" .$i; ?>" class="<?php echo $skinCarro["estiloLink"]; ?>"><?php echo ecom_quitar_uno ?></a></td>
    <td align="center"><a href="<?php echo $_SERVER['PHP_SELF'] . "?accion=borrarTodosCarro&id_item=" .$i; ?>" class="<?php echo $skinCarro["estiloLink"]; ?>"><?php echo ecom_quitar_todos ?></a></td>
  </tr>
  <?php
  } //fin while
  }else{ // si no hay elementos
  ?>
  <tr align="center">
    <td height="40" colspan="7" class="error"><?php echo ecom_no_items ?></td>
  </tr>
  <?php
  }
  ?>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <?php
  if(!empty($carrito->cantItems)){
  ?>
  <tr>
    <td>&nbsp;</td>
    <td><a href="<?php echo $_SERVER['PHP_SELF'] . "?accion=vaciarCarro"; ?>" class="<?php echo $skinCarro["estiloLink"]; ?>"><?php echo ecom_vaciar ?></a></td>
    <td><a href="checkout.php" class="<?php echo $skinCarro["estiloLink"]; ?>"><?php echo ecom_checkout ?></a></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <?php
  }
  ?>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
<?php

	} // fin si es listado
	
} /// fin funcion

if(isset($_GET['accion']) && $_GET['accion'] == "borrarUnoCarro"){

	$carro = new carro();
	$id_item = (int) $_GET['id_item'];
	$carro->borrar_uno($id_item);
	
	header("location:" . $_SERVER['PHP_SELF']);
	exit;

}
if(isset($_GET['accion']) && $_GET['accion'] == "borrarTodosCarro"){

	$carro = new carro();
	$id_item = (int) $_GET['id_item'];
	$carro->borrar_todos($id_item);
	
	header("location:" . $_SERVER['PHP_SELF']);
	exit;


}
if(isset($_GET['accion']) && $_GET['accion'] == "agregarItemCarro"){

	$carro = new carro();
	$param['unico'] = $skinCarro["unico"];
	$param['ID'] = (int) $_POST['ID'];
	$param['cantidad'] = (int) $_POST['cantidad'];
	$param['nombre'] = !empty($_POST['nombre']) ? $_POST['nombre'] : "";
	$param['punitario'] = $_POST['punitario'];
	$carro->agregar_item($param);
	
	header("location:" . $_SERVER['PHP_SELF']);
	exit;


}
if(isset($_GET['accion']) && $_GET['accion'] == "vaciarCarro"){

	$carro = new carro();
	$carro->vaciar();
	
	header("location:" . $_SERVER['PHP_SELF']);
	exit;


}


?>