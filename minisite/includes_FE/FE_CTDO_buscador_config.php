<?php

include('../includes/config_conexion.php');
	
	include_once("../connections/session/adodb-session2.php");
	$options['table'] = preDB.'sessions2';
	ADOdb_Session::config(DATABASE_DRIVER, host, srv_user, srv_pass, db, $options);
	//ADOdb_Session::lifetime(14400); // 4 horas
	session_start();

include('../componentes/funciones.php');

///  0:		'('		Comienzo de sentencia de agrupamiento. Solo operador 0
///  0:		')OR('	Nexo de sentencia de agrupamiento. Solo operador 0
///  0:		')AND('	Nexo de sentencia de agrupamiento. Solo operador 0
///  0:		')'		Fin de sentencia de agrupamiento. Solo operador 0

///  0:		'OR'  'AND'  ''	  Beta. Nexo entre este campo y el siguiente. No permite anidacion. Vacio default
///  1:		$_POST['buscar']	Nombre del campo del formulario.
///  2:		'LIKE'  'NOT LIKE'  '=='  '<'  '>'  '<='  '>='  '<>'  	Como, No Como, igual, busca menor que dato, busca mayor que dato, busca menor o igual que dato, busca mayor o igual que dato, distinto.
///  3:		id_ficha del objeto a buscar.  NO funciona con fichas tipo 1
///  4:		id_campo del objeto a buscar.
///  Ejemplo: $param['buscador']['buscar'][] = array('OR', 'buscar', 'LIKE', 0, 2);

///  Busquedas Especiales -	para casos en que hay que buscar en fichas de tipo 2 y para considerarse resultado encontrado
///							todas las fichas deben cumplir con la condicion. 
///  0:		'OR'  'AND'  ''	  Beta. Nexo entre este campo y el siguiente. No permite anidacion. Vacio default
///  1:		$_POST['buscar']	Nombre del campo del formulario.
//			Tambien pueden ir campos separados por ';' para agrupar. se evaluara '(campo1 condicion1 && campo2 condicion1 && ...) parametro4 (campo1 condicion2 && ...)' 
///  2:		Primer comparacion - '=='  '<'  '>'  '<='  '>='  '<>'  	Igual, busca menor que dato, busca mayor que dato, busca menor o igual que dato, busca mayor o igual que dato, distinto.
///  3:		Primer comparacion - id_campo del objeto a buscar.
///  4:		Operador de comparacion del IF. '||'	'&&'
///  5:		Segunda comparacion - '=='  '<'  '>'  '<='  '>='  '<>'  	Igual, busca menor que dato, busca mayor que dato, busca menor o igual que dato, busca mayor o igual que dato, distinto.
///  6:		Segunda comparacion - id_campo del objeto a buscar.
///  7:		id_ficha del objeto a buscar.  NO funciona con fichas tipo 1
///  Ejemplo: $param['buscador']['buscar'][] = array('AND', 'fecha_d;fecha_h', '<', 0, '||', '>', 1, 3);


//	 $param['buscador']['id_cat'] = nombre de campo de formulario de id_cat, filtrar productos asignados a id_cat dada y sus subcategorias


//	 Busquedas generales
// 	 $param['buscador']['buscar'] = nombre de campo de formulario de busqueda
//	 $param['buscador']['noObj'] = array de tipos de objetos a excluir de la busqueda
//	 $param['buscador']['noCat'] = array de tipos de contenidos a excluir de la busqueda
//	 $param['buscador']['id_cat'] = nombre de campo de formulario de id_cat, filtrar productos asignados a id_cat dada y sus subcategorias




//////// BUSQUEDA GENERAL /////////////////////////////////////////
///////////////////////////////////////////////////////////////////
if(isset($_POST['buscador']) && $_POST['buscador'] == 0){

		$param['buscador']['linkResult'] = "resultados.php";
		//$param['buscador']['linkNoResult'] = "avanzada.php";
		
		$param['buscador']['buscar']	 = "buscar";
		//$param['buscador']['noObj'][]	 = 3;
		//$param['buscador']['noCat'][]	 = 1;
		
		//$param['buscador']['id_cat'] = "indice";
		
//////// BUSQUEDA AVANZADA EN OBJETOS /////////////////////////////
///////////////////////////////////////////////////////////////////
} else if (isset($_POST['buscador']) && $_POST['buscador'] == 1){

		$param['buscador']['linkResult'] = "resultados.php?tipo=obj";
		//$param['buscador']['linkNoResult'] = "avanzada.php";
		$param['buscador']['buscarTipo'] = isset($_POST['buscarTipo']) ? $_POST['buscarTipo'] : 0;
		
		//$param['buscador']['buscar'][] = array('(');
		$param['buscador']['buscar'][] = array('AND', 'nombre', 'LIKE', 0, 0);
		$param['buscador']['buscar'][] = array('AND', 'autor', '==', 0, 3);
		$param['buscador']['buscar'][] = array('AND', 'precio', '==', 0, 7);
		$param['buscador']['buscar'][] = array('AND', 'descripcion', 'LIKE', 0, 4);
		//$param['buscador']['buscar'][] = array(')OR(');
		//$param['buscador']['buscar'][] = array(')');
		
		$param['buscador']['id_cat'] = "indice";
		
//////// BUSQUEDA AVANZDA EN CATEGORIAS ////////////////////////////
///////////////////////////////////////////////////////////////////
}else if(isset($_POST['buscador']) && $_POST['buscador'] == 3){

		$param['buscador']['linkResult'] = "resultados.php?tipo=obj";
		if(!empty($_POST['id_cat'])){
			$param['buscador']['linkResult'] .= "&id_cat=" . $_POST['id_cat'];
		}
		//$param['buscador']['linkNoResult'] = "avanzada.php";
		$param['buscador']['buscarTipo'] = isset($_POST['buscarTipo']) ? $_POST['buscarTipo'] : 1;
		$param['buscador']['buscar'][] = array('OR', 'buscar', 'LIKE', 0, 0);
		$param['buscador']['buscar'][] = array('OR', 'buscar', 'LIKE', 0, 1);
		
} // fin buscadores

















if(isset($param['buscador']['buscar']) && is_array($param['buscador']['buscar'])){
unset($_SESSION['sess_BA']);

if(!empty($param['buscador']['id_cat'])){
	$param['buscador']['idCat'] = isset($_POST[$param['buscador']['id_cat']]) ? $_POST[$param['buscador']['id_cat']] : 0;
	$_SESSION['sess_BA'][$param['buscador']['id_cat']] = isset($_POST[$param['buscador']['id_cat']]) ? $_POST[$param['buscador']['id_cat']] : 0;
}
while (list ($i, $busca) = each ($param['buscador']['buscar'])) { // por cada parametro de busqueda
	
	if(isset($busca[1])){
	$countCampos = split("[;]", $busca[1]);
	while(list($j, $nombreCampo)=each($countCampos)){
	
		if(isset($_POST[$nombreCampo]) && $_POST[$nombreCampo] != ""){
			$param['buscador']['campo'][$i][$j] = traducirCaracterEspecial($_POST[$nombreCampo]);
			$_SESSION['sess_BA'][$nombreCampo] = traducirCaracterEspecial($_POST[$nombreCampo]);
		}elseif(isset($_GET[$nombreCampo]) && $_GET[$nombreCampo] != ""){
			$param['buscador']['campo'][$i][$j] = traducirCaracterEspecial($_GET[$nombreCampo]);
			$_SESSION['sess_BA'][$nombreCampo] = traducirCaracterEspecial($_GET[$nombreCampo]);
		}
	}
	}

}

}else{

	if(!empty($param['buscador']['id_cat'])){
		$param['buscador']['idCat'] = isset($_POST[$param['buscador']['id_cat']]) ? $_POST[$param['buscador']['id_cat']] : 0;
		$_SESSION['sess_BA'][$param['buscador']['id_cat']] = isset($_POST[$param['buscador']['id_cat']]) ? $_POST[$param['buscador']['id_cat']] : 0;
	}

	$busca = (isset($param['buscador']['buscar'])) ? $param['buscador']['buscar'] : "";
	
	$frasebuscar = (isset($_POST[$busca])) ? traducirCaracterEspecial($_POST[$busca]) : "";
	$frasebuscar = str_replace("[_vsd_]", "", $frasebuscar);
	
	if(isset($_POST[$busca]) && $_POST[$busca] != ""){
		$param['buscador']['campo'] = $_SESSION['sess_BA'][$busca] = $frasebuscar;
	}else{
		$param['buscador']['campo'] = $_SESSION['sess_BA'][$busca] = $frasebuscar;
	}
	
}

$_SESSION['sess_paramBuscador'] = $param['buscador'];

header("location:../system/" . $param['buscador']['linkResult']);


?>