<?php

//////// EDITOR CSS /////////////////////////////////
$estiloClientes = "editor_style.css";



$len = getIdioma();
if(file_exists("../control/clientes/idiomas/".$len.".php")){
	require_once("../control/clientes/idiomas/".$len.".php");
}else{
	require_once("../control/clientes/idiomas/es.php");
}

$modulos['CLIENTES']['nombre'] = modClientes;
$modulos['CLIENTES']['descripcion'] = modClientesDescripcion;


///////////////////// CLIENTES //////////////////////////////
/////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////
/************************************************************
*															*
*	$CLIENTES[0][nombre]									*
*		Traduccion del nombre del tipo de cliente			*
*	$CLIENTES[0][textoNuevo]								*
*		Traduccion del boton nuevo cliente					*
*	$CLIENTES[0][editor][tipoEditor]						*
*		Conjunto de botones: full, flash, mini				*
*	$CLIENTES[0][editor][estiloEditor]						*
*		Definicion de estilos para el editor				*
*	$CLIENTES[0][password]									*
*		Agrega en form campos para usuario y contrasenia	*
*	$CLIENTES[0][enMenu]									*
*		0,1. Mostrar el cliente en el menu principal		*
*															*
*	$CLIENTES[0][fichas][0][nombre]							*
*		Traduccion del nombre de la ficha					*
*	$CLIENTES[0][fichas][0][solapa]							*
*		Identificador unico de la solapa en ver/editar		*
*	$CLIENTES[0][fichas][0][multiple]						*
*		0: no aplica										*
*		1: puede ser asignado a varios clientes				*
*		2: puede tener varios registros para un cliente		*
*		Precaucion: Ficha 0 debe ser Multiple = 0			*
*															*
*	$CLIENTES[0][fichas][0][campos][0][nombre]				*
*	$CLIENTES[0][fichas][0][campos][0][tipo]				*
*															*
*	$CLIENTES[0][fichas][0][campos][0][ecomDatoFactura]		*
*		campo de la tabla ecommerce_compras donde			*
*		se guardara en caso de existir el modulo			*
*															*
*	$CLIENTES[0][fichas][0][campos][0][origen]				*
*	$CLIENTES[0][fichas][0][campos][0]  --> validacion		*
*		------- IDEM OBJETOS -------						*
*															*
*	$CLIENTES[0][fichas][0][campos][0][etiquetaListado]		*
*		Indica que el campo aparece como etiqueta			*
*		en los listados	de contenido						*
*															*
************************************************************/
$clientes[0]['nombre'] = menuClientes;
$clientes[0]['textoNuevo'] = menuNuevoCliente;
$clientes[0]['editor']['tipoEditor'] = "full";
$clientes[0]['editor']['estiloEditor'] = $estiloClientes;
$clientes[0]['password'] = 1;
$clientes[0]['enMenu'] = 1;

$clientes[0]['fichas'][0]['nombre'] = "Descripcion";
$clientes[0]['fichas'][0]['solapa'] = "desc";
$clientes[0]['fichas'][0]['multiple'] = 0;

$clientes[0]['fichas'][0]['campos'][0]['nombre'] = "Nombre";
$clientes[0]['fichas'][0]['campos'][0]['tipo'] = "text";
$clientes[0]['fichas'][0]['campos'][0]['esRequerido'] = 1;
$clientes[0]['fichas'][0]['campos'][0]['etiquetaListado'] = 1;

$clientes[0]['fichas'][0]['campos'][1]['nombre'] = "Apellido";
$clientes[0]['fichas'][0]['campos'][1]['tipo'] = "text";
$clientes[0]['fichas'][0]['campos'][1]['esRequerido'] = 1;

$clientes[0]['fichas'][0]['campos'][2]['nombre'] = "C&eacute;dula de identidad";
$clientes[0]['fichas'][0]['campos'][2]['tipo'] = "text";
$clientes[0]['fichas'][0]['campos'][2]['esRequerido'] = 1;

$clientes[0]['fichas'][0]['campos'][3]['nombre'] = "Tel&eacute;fono";
$clientes[0]['fichas'][0]['campos'][3]['tipo'] = "text";

$clientes[0]['fichas'][0]['campos'][4]['nombre'] = "Direcci&oacute;n";
$clientes[0]['fichas'][0]['campos'][4]['tipo'] = "text";

$clientes[0]['fichas'][0]['campos'][5]['nombre'] = "Ciudad";
$clientes[0]['fichas'][0]['campos'][5]['tipo'] = "text";

$clientes[0]['fichas'][0]['campos'][6]['nombre'] = "Provincia";
$clientes[0]['fichas'][0]['campos'][6]['tipo'] = "text";

$clientes[0]['fichas'][0]['campos'][7]['nombre'] = "Profesi&oacute;n / Oficio";
$clientes[0]['fichas'][0]['campos'][7]['tipo'] = "text";

$clientes[0]['fichas'][0]['campos'][8]['nombre'] = "&iquest;C&oacute;mo puedes ayudar?";
$clientes[0]['fichas'][0]['campos'][8]['tipo'] = "checkBox";
$clientes[0]['fichas'][0]['campos'][8]['origen'][0] = "Hablar a mis vecinos";
$clientes[0]['fichas'][0]['campos'][8]['origen'][1] = "Planificar un evento";
$clientes[0]['fichas'][0]['campos'][8]['origen'][2] = "Ser l&iacute;der de mi comunidad";
$clientes[0]['fichas'][0]['campos'][8]['origen'][3] = "Enviar correo electr&oacute;nico a mis amigos";

$clientes[0]['fichas'][0]['campos'][9]['nombre'] = "Otro";
$clientes[0]['fichas'][0]['campos'][9]['tipo'] = "text";

/////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////
if (eregi("control/",$_SERVER['PHP_SELF'])) {


if(tienePermisos("CLIENTES")){
/*
$paramMenu = array();
$paramMenu['indice'] = 0;
$paramMenu['nombre'] = menuClientes;
$paramMenu['icono'] = "../control/clientes/images/menu_clientes.gif";
$indice_subMenu = insertarItemMenu($paramMenu);

if(isset($clientes)){
	while(list($a, $v) = each($clientes)){
		if(!empty($clientes[$a]['enMenu']) && tienePermisos("CLIENTES", "clientes", $a, "V")){
			
			$paramMenu = array();
			$paramMenu['indice'] = $indice_subMenu;
			$paramMenu['nombre'] = $clientes[$a]['nombre'];
			$paramMenu['url'] = "clientes.php?modAccion=CLIENTES_LISTA&tipoUser=" . $a;
			$indice_subSubMenu = insertarItemMenu($paramMenu);
			
			if(tienePermisos("CLIENTES", "clientes", $a, "C") && isset($clientes[$a]['fichas'])){
				$paramMenu = array();
				$paramMenu['indice'] = $indice_subSubMenu;
				$paramMenu['nombre'] = (isset($clientes[$a]['textoNuevo'])) ? $clientes[$a]['textoNuevo'] : "Nuevo / New";
				$paramMenu['url'] = "clientes.php?modAccion=CLIENTES_LISTA_ALTA&tipoUser=" . $a;
				insertarItemMenu($paramMenu);
				
				$paramMenu = array();
				$paramMenu['indice'] = $indice_subSubMenu;
				$paramMenu['nombre'] = clientes_titImportar;
				$paramMenu['url'] = "clientes.php?modAccion=CLIENTES_USUARIOS_IMPORTAR&tipoUser=" . $a;
				insertarItemMenu($paramMenu);
			}
			
		}
	}
}*/

}


}
?>