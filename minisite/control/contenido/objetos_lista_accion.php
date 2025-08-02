<?php

if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "itemUbicacion") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "itemUbicacion")){
	
if(!empty($_POST['tipoList'])){
	
	$id_grupo = $_POST['id_grupo'];
	$id_producto = $_POST['id_producto'];
	$id_cat = $_POST['id_cat'];
	$id_traduccion = $_POST['id_traduccion'];
	$tipoObj = $_POST['tipoObj'];
	
}else{
	
	$id_grupo = $_GET['id_grupo'];
	$id_producto = $_GET['id_producto'];
	$id_cat = $_GET['id_cat'];
	$id_traduccion = $_GET['id_traduccion'];
	$tipoObj = $_GET['tipoObj'];
}
	


if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E") && isset($_POST['accion_itemUbicacion']) && $_POST['accion_itemUbicacion'] == "borrar_ubicacion"){
	$arrItems = (isset($_POST['itemUbicacion'])) ? $_POST['itemUbicacion'] : NULL;
	if (is_array($arrItems) AND count($arrItems) > 0){
		for ($i = 0;$i < count($arrItems);$i++){
			
			$rs = $conn->Execute("SELECT * FROM " . preDB . "asignacion WHERE id_asignacion = " . (int) $arrItems[$i] . " AND tipo = 'PDTO'");
			$ID_prod = $rs->fields['id_obj'];
			$ID_cat = $rs->fields['id_cat'];
			$rs->Close();
			
			$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . (int) $ID_cat);
			$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
			$nombrecat = $arrDatos[0];
			$idTipoCat = $rsc->fields['id_tipo'];
			$rsc->Close();
			
			$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . (int) $ID_prod);
			$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
			$nombreobj = $arrDatos[0];
			$idTipo = $rsc->fields['id_tipo'];
			$rsc->Close();
						
			$rs = $conn->Execute("DELETE FROM " . preDB . "asignacion WHERE id_asignacion = " . (int) $arrItems[$i] . " AND tipo = 'PDTO'");
			$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "asignacion");
			//borrar(preDB . "asignacion", "id_asignacion", $arrItems[$i]);
			
			logs("Desvinculó ".$objetos[$idTipo]['nombre'].": " . $nombreobj . " de " . $modulos['CONTENIDO']['grupo'][$idTipoCat]['nombre'] . ": " . $nombrecat);
			
		}

		echo "<VSD_MSGOK><".msg_cont_desubicado."></VSD_MSGOK>";
		
	}
}

if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && isset($_GET['accion']) && $_GET['accion'] == "borrar_ubicacion"){
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "asignacion WHERE id_asignacion = " . (int) $_GET['id_item'] . " AND tipo = 'PDTO'");
	$ID_prod = $rs->fields['id_obj'];
	$ID_cat = $rs->fields['id_cat'];
	$rs->Close();
	
	$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . (int) $ID_cat);
	$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
	$nombrecat = $arrDatos[0];
	$idTipoCat = $rsc->fields['id_tipo'];
	$rsc->Close();
	
	$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . (int) $ID_prod);
	$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
	$nombreobj = $arrDatos[0];
	$idTipo = $rsc->fields['id_tipo'];
	$rsc->Close();
	
	
	$rs = $conn->Execute("DELETE FROM " . preDB . "asignacion WHERE id_asignacion = " . (int) $_GET['id_item'] . " AND tipo = 'PDTO'");
	$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "asignacion");
	//borrar(preDB . "asignacion", "id_asignacion", $_GET['id_item']);	

	logs("Desvinculó ".$objetos[$idTipo]['nombre'].": " . $nombreobj . " de " . $modulos['CONTENIDO']['grupo'][$idTipoCat]['nombre'] . ": " . $nombrecat);

	echo "<VSD_MSGOK><".msg_cont_desubicado."></VSD_MSGOK>";

}



	
	
	$camposr[0]["nombre"] = "nombre";
	$camposr[0]["etiqueta"] = tex_nombre;
	$camposr[0]["class"] = "parrafo";
	$camposr[0]["etiquetaListado"] = 1;
	
	if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E")){
		$accionesr["borrar"] = "_ubicacion";
		$acciones_pier["borrar"] = "_ubicacion";
	}else{
		$accionesr = array();
		$acciones_pier = array();
	}
	
	////////////// array como origen de datos /////////////////////////////////
	$arrayOrigen = array();

	$rs = $conn->Execute("SELECT " . preDB . "asignacion.*," . preDB . "contenido.*," . preDB . "contenido_traduccion.* FROM " . preDB . "asignacion," . preDB . "contenido, " . preDB . "contenido_traduccion WHERE " . preDB . "asignacion.id_obj = " . $id_producto . " AND " . preDB . "asignacion.tipo = 'PDTO' AND " . preDB . "asignacion.id_cat = " . preDB . "contenido.id_contenido AND " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido_traduccion.id_idioma = " . $id_traduccion . " AND " . preDB . "contenido_traduccion.id_ficha = 0");
	
	if($rs->RecordCount() > 0){
		$ca = 0;
		while(!$rs->EOF){
			
			$arrayOrigen[$ca]['id_asignacion'] = $rs->fields['id_asignacion'];
			
			$arrDatosR = split("\[_VSD_\]",$rs->fields['dato']);
			$arrayOrigen[$ca]['nombre'] = $arrDatosR[0];
		
		$ca++;
		$rs->MoveNext();
		}
	}
	$rs->Close();
	
	
	$consultar["arrayOrigen"] = $arrayOrigen;
	$paramr['identificadorListado'] = "itemUbicacion";
	//$paramr['identificadorSolapa'] = "contRel";
	$paramr['titulo'] = tex_ubicacion;
	
	listado($consultar, $camposr, $accionesr, $acciones_pier, $paramr);
	
	



/////////////// OBJETOS EN LISTADO OBJETOS
///////////////////////////////////////////////////
///////////////////////////////////////////////////
}else if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "listObjLista") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "listObjLista")){


if(!empty($_POST['tipoList'])){
	
	$id_grupo = $_POST['id_grupo'];
	$tipoObj = $_POST['tipoObj'];
	$id_cat = $_POST['id_cat'];
	$id_traduccion = $_POST['id_traduccion'];
	
}else{
	
	$id_grupo = $_GET['id_grupo'];
	$tipoObj = $_GET['tipoObj'];
	$id_cat = $_GET['id_cat'];
	$id_traduccion = $_GET['id_traduccion'];
	
}
	
	
	
if(isset($_GET['accion']) && $_GET['accion'] == "activar_ficha"){

	$rsc = $conn->Execute("SELECT id_tipo, dato FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . (int) $_GET['id_item']);
	$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
	$nombrecat = $arrDatos[0];
	$idTipo = $rsc->fields['id_tipo'];
	$rsc->Close();
		
	activar(preDB . "objetos", "id_contenido", $_GET['id_item'], 1);
	
	logs("Activó ".$objetos[$idTipo]['nombre'].": " . $nombrecat);
	
	echo "<VSD_MSGOK><".msg_cont_publicado."></VSD_MSGOK>";

}
if(isset($_GET['accion']) && $_GET['accion'] == "desactivar_ficha"){
   
	$rsc = $conn->Execute("SELECT id_tipo, dato FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . (int) $_GET['id_item']);
	$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
	$nombrecat = $arrDatos[0];
	$idTipo = $rsc->fields['id_tipo'];
	$rsc->Close();
	
	activar(preDB . "objetos", "id_contenido", $_GET['id_item'], 0);
	
	logs("Desactivó ".$objetos[$idTipo]['nombre'].": " . $nombrecat);
	
	echo "<VSD_MSGOK><".msg_cont_borrador."></VSD_MSGOK>";
	
	
}

if(isset($objetos[$tipoObj])){
if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E")){
$accion_item = "accion_item" . $tipoObj;
$item = "item" . $tipoObj;
if((isset($_POST[$accion_item]) && $_POST[$accion_item] == "activar_ficha") || (isset($_POST[$accion_item]) && $_POST[$accion_item] == "desactivar_ficha")){
	
	$arrItems = isset($_POST[$item]) ? $_POST[$item] : "";
	if (is_array($arrItems) AND count($arrItems) > 0){
		for ($j = 0;$j < count($arrItems);$j++){
			
			$rsc = $conn->Execute("SELECT dato FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . (int) $arrItems[$j]);
			$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
			$nombreobj = $arrDatos[0];
			$rsc->Close();
	
			if($_POST[$accion_item] == "activar_ficha"){
				$valorAct = 1;
				$accionLogs = "Activó ";
			}else{
				$valorAct = 0;
				$accionLogs = "Desactivó ";
			}
			activar(preDB . "objetos", "id_contenido", $arrItems[$j], $valorAct);
			
			logs($accionLogs.$objetos[$tipoObj]['nombre'].": " . $nombreobj);
		}

		echo "<VSD_MSGOK><".msg_elementos_publicados."></VSD_MSGOK>";
		
	}
}
} // fin si tiene permisos editar
}



if(isset($_GET['accion']) && $_GET['accion'] == "borrar_ficha"){

	if(!empty($_GET['id_item'])){
	
	$id_producto = $_GET['id_item'];
	borrarObjeto($id_producto);
	$rsdpp = $conn->Execute("DELETE FROM " . preDB . "asignacion WHERE id_obj = " . $id_producto . " AND tipo = 'PDTO'");
	
	$rsr3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "asignacion");
	
	echo "<VSD_MSGOK><".msg_elemento_eliminado."></VSD_MSGOK>";
	
	}

}


if(isset($objetos[$tipoObj])){
if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "B")){
$accion_item = "accion_item" . $tipoObj;
$item = "item" . $tipoObj;
if((isset($_POST[$accion_item]) && $_POST[$accion_item] == "borrar_ficha") || (isset($_POST[$accion_item]) && $_POST[$accion_item] == "borrar_ficha")){

	$arrItems = isset($_POST[$item]) ? $_POST[$item] : "";

	if (is_array($arrItems) AND count($arrItems) > 0){
		for ($j = 0;$j < count($arrItems);$j++){
			
			$id_producto = $arrItems[$j];
			borrarObjeto($id_producto);
			$rsdpp = $conn->Execute("DELETE FROM " . preDB . "asignacion WHERE id_obj = " . $id_producto . " AND tipo = 'PDTO'");

		}
		$rsr3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "asignacion");
		
		echo "<VSD_MSGOK><".msg_elementos_eliminados."></VSD_MSGOK>";
		
	}
}
} // fin si tiene permisos editar
}

	
		
		
	$camposf = $accionesf = $acciones_pief = $consultaf = $paramf = NULL;

	if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E")){
		$accionesf["editar"] = "contenido.php?modAccion=CTDO_OBJETOS_LISTA_EDICION";
		$accionesf["activar"] = "_ficha";

		$acciones_pief["activar"] = "_ficha";
		$acciones_pief["desactivar"] = "_ficha";
	}
	if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "B")){
		$accionesf["borrar"] = "_ficha";

		$acciones_pief["borrar"] = "_ficha";
	}
	if(!isset($accionesf)){
		$accionesf = array();
	}
	if(!isset($acciones_pief)){
		$acciones_pief = array();
	}
	
	//$objetos[$tipoObj]['noAsignable'] = 1;
	
	
	////// asignaciones //////////////
	//////////////////////////////////
	$arrAsignaciones = array();
	$QUERYCONT = "SELECT * FROM " . preDB . "asignacion," . preDB . "contenido, " . preDB . "contenido_traduccion WHERE " . preDB . "asignacion.id_cat = " . preDB . "contenido.id_contenido AND " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "asignacion.tipo = 'PDTO' AND " . preDB . "contenido_traduccion.id_idioma = " . $id_traduccion . " AND " . preDB . "contenido_traduccion.id_ficha = 0 ORDER BY " . preDB . "contenido.ord ASC";
	$rsaobj = $conn->Execute($QUERYCONT);
	if($rsaobj->RecordCount() > 0){
		while(!$rsaobj->EOF){
			$arrDatosR = split("\[_VSD_\]",$rsaobj->fields['dato']);
			
			$arrAsignaciones[$rsaobj->fields['id_obj']][] = $arrDatosR[0];
			
		$rsaobj->MoveNext();
		}
	}
	$rsaobj->Close();
	//print_r($arrAsignaciones);
	
	
	
	////////////// array como origen de datos /////////////////////////////////
	$arrayOrigen = array();
	$ultB = 1;
	$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_ficha = 0 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "objetos.id_tipo = ".$tipoObj);
	if($rs->RecordCount() > 0){
		$ca = 0;
		$camposf[0]["nombre"] = "ord";
		$camposf[0]["etiqueta"] = tex_orden;
		$camposf[0]["class"] = "menu_sub";
		$camposf[0]["etiquetaListado"] = 1;
		
		while(!$rs->EOF){

			$arrayOrigen[$ca]['id_prod'] = $rs->fields['id_contenido'];
			$arrayOrigen[$ca]['activa'] = $rs->fields['activa'];
			$arrayOrigen[$ca]['ord'] = $rs->fields['ord'];

			$arrDatosP = split("\[_VSD_\]",$rs->fields['dato']);
			
			
			if(empty($objetos[$tipoObj]['noAsignable'])){
			$arrayOrigen[$ca]['asignacion'] = "";
			
			if(isset($arrAsignaciones[$rs->fields['id_contenido']])){
			while(list($ida,$categoria) = each($arrAsignaciones[$rs->fields['id_contenido']])){
				if(empty($arrayOrigen[$ca]['asignacion'])){
					$arrayOrigen[$ca]['asignacion'] .= $categoria;
				}else{
					$arrayOrigen[$ca]['asignacion'] .= "\n".$categoria;
				}
			}
			}
			
			/*
			$rsaobj = $conn->Execute("SELECT * FROM " . preDB . "asignacion," . preDB . "contenido, " . preDB . "contenido_traduccion WHERE " . preDB . "asignacion.id_cat = " . preDB . "contenido.id_contenido AND " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "asignacion.id_obj = " . $rs->fields['id_contenido'] . " AND " . preDB . "asignacion.tipo = 'PDTO' AND " . preDB . "contenido_traduccion.id_idioma = " . $id_traduccion . " AND " . preDB . "contenido_traduccion.id_ficha = 0 ORDER BY " . preDB . "contenido.ord ASC");
			if($rsaobj->RecordCount() > 0){
				while(!$rsaobj->EOF){
					$arrDatosR = split("\[_VSD_\]",$rsaobj->fields['dato']);
					if(empty($arrayOrigen[$ca]['asignacion'])){
						$arrayOrigen[$ca]['asignacion'] .= $arrDatosR[0];
					}else{
						$arrayOrigen[$ca]['asignacion'] .= "<br />".$arrDatosR[0];
					}
				$rsaobj->MoveNext();
				}
			}
			$rsaobj->Close();
			
			*/
			}
			
			for($b=0;$b<count($objetos[$tipoObj]['fichas'][0]['campos']);$b++){
				//if(!empty($objetos[$tipoObj]['fichas'][0]['campos'][$b]['etiquetaListado']) || ($b == 0 && empty($objetos[$tipoObj]['fichas'][0]['campos'][$b]['etiquetaListado']))){
				

					$arrayOrigen[$ca]["campo_0_" . $b] = "";
					if(isset($arrDatosP[$b])){
						if($objetos[$tipoObj]['fichas'][0]['campos'][$b]['tipo'] == "checkBox"){
							
							$valoresCheckBox = split(";", $arrDatosP[$b]);
							while(list($id, $valor) = each($valoresCheckBox)){
								if($valor != ""){
									if(isset($objetos[$tipoObj]['fichas'][0]['campos'][$b]['origen'][$valor])){
										$arrayOrigen[$ca]["campo_0_" . $b] .= $objetos[$tipoObj]['fichas'][0]['campos'][$b]['origen'][$valor] . "<br>";
									}else{
										$arrayOrigen[$ca]["campo_0_" . $b] .= "";
									}
								}
							}
							
						}else if($objetos[$tipoObj]['fichas'][0]['campos'][$b]['tipo'] == "radioButton" || $objetos[$tipoObj]['fichas'][0]['campos'][$b]['tipo'] == "menuSelect"){
							$arrayOrigen[$ca]["campo_0_" . $b] = (!empty($objetos[$tipoObj]['fichas'][0]['campos'][$b]['origen'][$arrDatosP[$b]])) ? $objetos[$tipoObj]['fichas'][0]['campos'][$b]['origen'][$arrDatosP[$b]] : "";
						}else{
							$arrayOrigen[$ca]["campo_0_" . $b] = (!empty($arrDatosP[$b])) ? $arrDatosP[$b] : "";
						}
					}

					if(!empty($objetos[$tipoObj]['fichas'][0]['campos'][$b]['etiquetaListado']) || ($b == 0 && empty($objetos[$tipoObj]['fichas'][0]['campos'][$b]['etiquetaListado']))){
						$camposf[$b+1]["etiquetaListado"] = 1;
					}
					$camposf[$b+1]["nombre"] = "campo_0_" . $b;
					$camposf[$b+1]["etiqueta"] = (isset($objetos[$tipoObj]['fichas'][0]['campos'][$b]['nombre'])) ? $objetos[$tipoObj]['fichas'][0]['campos'][$b]['nombre'] : "";
					$camposf[$b+1]["tipo"] = $objetos[$tipoObj]['fichas'][0]['campos'][$b]['tipo'];
					if($b == 0 && (tienePermisos("CONTENIDO", "objetos", $tipoObj, "V") || tienePermisos("CONTENIDO", "objetos", $tipoObj, "E"))){
						$camposf[$b+1]["class"] = "link";
						$camposf[$b+1]["url"] = "contenido.php?modAccion=CTDO_OBJETOS_LISTA_EDICION";
					}
					$ultB = $b+1;
				//}
			}
			
			

		$ca++;
		$rs->MoveNext();
		}
		
		if(empty($objetos[$tipoObj]['noAsignable'])){
			$camposf[$ultB+1]["nombre"] = "asignacion";
			$camposf[$ultB+1]["etiqueta"] = tex_ubicacion;
			$camposf[$ultB+1]["class"] = "parrafo";
			$camposf[$ultB+1]["etiquetaListado"] = 1;
		}
	}
	$rs->Close();
	
	$consultaf["arrayOrigen"] = $arrayOrigen;
	///////////////////////////////////////////////////////////////////////////
	$paramf['orden'] = "ord";
	$paramf['ordenTipo'] = "ASC";
	$paramf['identificadorListado'] = "item" . $tipoObj;
	$paramf['identificadorSolapa'] = $tipoObj;
	$paramf['titulo'] = $objetos[$tipoObj]['nombre'];

	listado($consultaf, $camposf, $accionesf, $acciones_pief, $paramf);
	


}

if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E") && isset($_POST['ubicar']) && $_POST['ubicar'] === "true"){
	

	$relModulos = $modulos;
	reset($relModulos);
	$id_prod = (int) $_POST['id_prod'];

	while (list ($clave, $val) = each ($relModulos["CONTENIDO"]['grupo'])) {
		if(!empty($_POST["ubicacion_" . $clave])){
				
				
				$rs1 = $conn->Execute("SELECT * FROM " . preDB . "asignacion WHERE tipo = 'PDTO' AND id_obj = " . $id_prod . " AND id_cat = " . $_POST["ubicacion_" . $clave]);
				if(!$rs1->RecordCount() > 0){
				$rs1->Close();
				
				
			    $rs = $conn->Execute("SELECT * FROM " . preDB . "asignacion WHERE id_asignacion = -1");
			    $array_add = array();
			    	$array_add["id_obj"] = $id_prod;
					$array_add["id_cat"] = $_POST["ubicacion_" . $clave];
					$array_add["tipo"] = "PDTO";
			    $insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
			    $conn->Execute($insertSQL);
			    $rs->Close();
				
				
				$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . (int) $_POST["ubicacion_" . $clave]);
				$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
				$nombrecat = $arrDatos[0];
				$idTipoCat = $rsc->fields['id_tipo'];
				$rsc->Close();
				
				$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . (int) $id_prod);
				$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
				$nombreobj = $arrDatos[0];
				$idTipo = $rsc->fields['id_tipo'];
				$rsc->Close();
				
				logs("Vinculó ".$objetos[$idTipo]['nombre'].": " . $nombreobj . " a " . $modulos['CONTENIDO']['grupo'][$idTipoCat]['nombre'] . ": " . $nombrecat);
			
				}
				$rs1->Close();
				
		}
	}
	
	$msg = urlencode (msg_cont_ubicado);
	header("location:" . $_SERVER['PHP_SELF'] . "?id_prod=" . $id_prod . "&msgx=$msg");
   	exit;
	
}
?>