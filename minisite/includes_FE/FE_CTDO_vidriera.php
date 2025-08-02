<?php

function FE_vidriera($tipoObj = 0){

	global $conn, $objetos;

	//////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////
	$param['paginado'] = 12;
	$param['columnas'] = 4;
	
	$param['idCampoOferta'] = 8; // selecciona si el campo = 'compCampoOferta'
	$param['compCampoOferta'] = "1"; // valor de comparacion de oferta
	$param['idCampoOrden'] = 0; // id de campo en la ficha 0 por el cual ordenar
	$param['tipoCampoOrden'] = "RAND"; // tipo de ordenamiento ASC, DESC, RAND

	$skin["class"]				=	"menu";
	$skin["classOver"]			=	"menuOver";
	//////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////


	$id_cat = 0;
	$tipoObj = !empty($tipoObj) ? $tipoObj : 0;
	$param = isset($param) ? $param : array();

	//$objList = new ofertas_listado($tipoObj, $param);
	$objList = new objetos_listado($id_cat, $tipoObj, $param);
	if($objList->RecordCount > 0){ /// si hay contenido


	switch ($tipoObj){


		case 0:
		
		?><div id="objVidriera"><?php
		
		$cbr = 0;
		while(list($clave, $fields) = each($objList->elementos)){ // listado de objetos


			$id_prod = $fields["id_contenido"];
			include("../includes_FE/FE_OBJ_listado.php"); //// plantilla de objeto
			
			
			$cbr++;
			if($cbr == $param['columnas']){
				echo "<br clear=\"all\" />";
				$cbr = 0;
			}
		

		} // fin listado de objetos
		
		?></div><?php
		

	break;






	} /// fin switch grupos



	} // si hay contenido

}
?>
