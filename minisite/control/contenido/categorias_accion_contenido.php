<?php
if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "itemCategorias") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "itemCategorias"))
{


if(!empty($_POST['tipoList'])){
	
	$id_grupo = $_POST['id_grupo'];
	$id_traduccion = $_POST['id_traduccion'];
	
}else{
	
	$id_grupo = $_GET['id_grupo'];
	$id_traduccion = $_GET['id_traduccion'];
	
}
	
if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && isset($_GET['accion']) && $_GET['accion'] == "activar_itemcat"){

	$rsc = $conn->Execute("SELECT dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . (int) $_GET['id_item']);
	$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
	$nombrecat = $arrDatos[0];
	$rsc->Close();
		
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE id_contenido = " . $_GET['id_item']);
   	if($rs->RecordCount() > 0){
	$array_add = array();
		$array_add["activa"] = 1;
   	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
   	$conn->Execute($insertSQL);
	}
   	$rs->Close();
	
	logs("Activó Hoja de contenido: " . $nombrecat);
	
	echo "<VSD_MSGOK><".msg_cont_publicado."></VSD_MSGOK>";
	
}

if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && isset($_GET['accion']) && $_GET['accion'] == "desactivar_itemcat"){
	
	$rsc = $conn->Execute("SELECT dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . (int) $_GET['id_item']);
	$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
	$nombrecat = $arrDatos[0];
	$rsc->Close();
	
   	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE id_contenido = " . $_GET['id_item']);
	if($rs->RecordCount() > 0){
	$array_add = array();
		$array_add["activa"] = 0;
   	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
   	$conn->Execute($insertSQL);
	}
   	$rs->Close();
	
	logs("Desactivó Hoja de contenido: " . $nombrecat);
	
	echo "<VSD_MSGOK><".msg_cont_borrador."></VSD_MSGOK>";
	
}
	

if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && isset($_POST['accion_itemCategorias']) && $_POST['accion_itemCategorias'] == "activar_itemcat"){
	$arrItems = (isset($_POST['itemCategorias'])) ? $_POST['itemCategorias'] : NULL;
	if (is_array($arrItems) AND count($arrItems) > 0){
		for ($i = 0;$i < count($arrItems);$i++){

		   	$rsc = $conn->Execute("SELECT dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . $arrItems[$i]);
			$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
			$nombrecat = $arrDatos[0];
			$rsc->Close();
	
			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE id_contenido = " . $arrItems[$i]);
			if($rs->RecordCount() > 0){
			$array_add = array();
				$array_add["activa"] = 1;
		   	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
		   	$conn->Execute($insertSQL);
			}
		   	$rs->Close();
			
			logs("Activó Hoja de contenido: " . $nombrecat);
			
		}

		echo "<VSD_MSGOK><".msg_elementos_publicados."></VSD_MSGOK>";
		
	}
}

if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && isset($_POST['accion_itemCategorias']) && $_POST['accion_itemCategorias'] == "desactivar_itemcat"){
	$arrItems = (isset($_POST['itemCategorias'])) ? $_POST['itemCategorias'] : NULL;
	if (is_array($arrItems) AND count($arrItems) > 0){
		for ($i = 0;$i < count($arrItems);$i++){

		   	$rsc = $conn->Execute("SELECT dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . $arrItems[$i]);
			$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
			$nombrecat = $arrDatos[0];
			$rsc->Close();
			
			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE id_contenido = " . $arrItems[$i]);
			if($rs->RecordCount() > 0){
			$array_add = array();
				$array_add["activa"] = 0;
		   	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
		   	$conn->Execute($insertSQL);
			}
		   	$rs->Close();
			
			logs("Desactivó Hoja de contenido: " . $nombrecat);
			
		}
		
		echo "<VSD_MSGOK><".msg_elementos_borrador."></VSD_MSGOK>";
		
	}
}


	
		
	$campos[0]["nombre"] = "ord";
	$campos[0]["etiqueta"] = tex_orden;
	$campos[0]["class"] = "menu_sub";
	$campos[0]["etiquetaListado"] = 1;
	
	$campos[1]["nombre"] = "nombre2";
	$campos[1]["etiqueta"] = tex_nombre;
	
	$campos[2]["nombre"] = "nombre";
	$campos[2]["etiqueta"] = tex_nombre;
	$campos[2]["class"] = "link";
	$campos[2]["url"] = "contenido.php";
	$campos[2]["etiquetaListado"] = 1;
	
	
	if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E")){
		$acciones["editar"] = "contenido.php";
		$acciones["activar"] = "_itemcat";
	}
	/*if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "B")){
		$acciones["borrar"] = "_cat";
	}*/

	if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E")){
		$acciones_pie["activar"] = "_itemcat";
		$acciones_pie["desactivar"] = "_itemcat";
	}
	if(!isset($acciones)){
		$acciones = array();
	}
	if(!isset($acciones_pie)){
		$acciones_pie = array();
	}
	////////////// array como origen de datos /////////////////////////////////
	$arrayOrigen = array();
	$ultB = 2;
	
	function cat_array($id_catSub=0, $arrayOrigen = array(), $div = ""){
		global $id_grupo, $conn, $contenidos, $modulos, $ultB;

		$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_grupo = " . $id_grupo . " AND " . preDB . "contenido.indice = " . $id_catSub . " AND " . preDB . "contenido_traduccion.id_idioma = " . $_SESSION['sess_id_traduccion'] . " AND " . preDB . "contenido_traduccion.id_ficha = 0 ORDER BY " . preDB . "contenido.ord, " . preDB . "contenido.id_contenido");

		if($rs->RecordCount() > 0){
		while(!$rs->EOF){
			$ca = count($arrayOrigen);
			$arrayOrigen[$ca]['id_cat'] = $rs->fields['id_contenido'];
			$arrayOrigen[$ca]['ord'] = $rs->fields['ord'];
			$arrayOrigen[$ca]['activa'] = $rs->fields['activa'];
			$arrayOrigen[$ca]['fecha_modificacion'] = $rs->fields['fecha_modificacion'];

			$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);

			$div .= "&nbsp;&nbsp;&nbsp;&nbsp;|";

			$arrayOrigen[$ca]['nombre'] = "<span style=\"font-size:16px\">" . $div . " - </span>" . $arrDatos[0];
			$arrayOrigen[$ca]['nombre2'] = $arrDatos[0];
			
			for($b=1;$b<count($contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos']);$b++){
				$arrayOrigen[$ca]["campo_0_" . $b] = "";
				if(isset($arrDatos[$b])){
					if($contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['tipo'] == "checkBox"){
						
						$valoresCheckBox = split(";", $arrDatos[$b]);
						while(list($id, $valor) = each($valoresCheckBox)){
							if($valor != ""){
								$arrayOrigen[$ca]["campo_0_" . $b] .= $contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['origen'][$valor] . "<br>";
							}
						}
						
					}else if($contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['tipo'] == "radioButton" || $contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['tipo'] == "menuSelect"){
						$arrayOrigen[$ca]["campo_0_" . $b] = (!empty($contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['origen'][$arrDatos[$b]])) ? $contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['origen'][$arrDatos[$b]] : "";
					}else{
						$arrayOrigen[$ca]["campo_0_" . $b] = (!empty($arrDatos[$b])) ? $arrDatos[$b] : "";
					}
				}

				if(!empty($contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['etiquetaListado']) || ($b == 0 && empty($contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['etiquetaListado']))){
					$campos[$b+3]["etiquetaListado"] = 1;
				}
				$campos[$b+3]["nombre"] = "campo_0_" . $b;
				$campos[$b+3]["etiqueta"] = (isset($contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['nombre'])) ? $contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['nombre'] : "";
				$campos[$b+3]["tipo"] = $contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['tipo'];
				if($b == 0 && (tienePermisos("CONTENIDO", "grupos", $id_grupo, "V") || tienePermisos("CONTENIDO", "grupos", $id_grupo, "E"))){
					$campos[$b+3]["class"] = "link";
					$campos[$b+3]["url"] = "contenido.php";
				}
				$ultB = $b+3;
			}
			
			
			$id_catSub = $rs->fields['id_contenido'];
			$arrayOrigen = cat_array($id_catSub, $arrayOrigen, $div);
			$div = substr_replace ($div, '', 0, 25);

			$rs->MoveNext();
		}
		}
		$rs->Close();
		return $arrayOrigen;

	}

	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_grupo = " . $id_grupo . " AND " . preDB . "contenido.indice = 0 AND " . preDB . "contenido_traduccion.id_idioma = " . $_SESSION['sess_id_traduccion'] . " AND " . preDB . "contenido_traduccion.id_ficha = 0 ORDER BY " . preDB . "contenido.ord, " . preDB . "contenido.id_contenido");
	if($rs->RecordCount() > 0){
		//$ca = 0;
		while(!$rs->EOF){

			if(count($arrayOrigen) > 0){
				$ca = count($arrayOrigen);
			}else{
				$ca = 0;
			}
			$arrayOrigen[$ca]['id_cat'] = $rs->fields['id_contenido'];
			$arrayOrigen[$ca]['ord'] = $rs->fields['ord'];
			$arrayOrigen[$ca]['activa'] = $rs->fields['activa'];
			$arrayOrigen[$ca]['fecha_modificacion'] = $rs->fields['fecha_modificacion'];

			$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
			
			$arrayOrigen[$ca]['nombre'] = $arrDatos[0];
			$arrayOrigen[$ca]['nombre2'] = $arrDatos[0];
			
			
			
			for($b=1;$b<count($contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos']);$b++){
				$arrayOrigen[$ca]["campo_0_" . $b] = "";
				if(isset($arrDatos[$b])){
					if($contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['tipo'] == "checkBox"){
						
						$valoresCheckBox = split(";", $arrDatos[$b]);
						while(list($id, $valor) = each($valoresCheckBox)){
							if($valor != ""){
								$arrayOrigen[$ca]["campo_0_" . $b] .= $contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['origen'][$valor] . "<br>";
							}
						}
						
					}else if($contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['tipo'] == "radioButton" || $contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['tipo'] == "menuSelect"){
						$arrayOrigen[$ca]["campo_0_" . $b] = (!empty($contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['origen'][$arrDatos[$b]])) ? $contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['origen'][$arrDatos[$b]] : "";
					}else{
						$arrayOrigen[$ca]["campo_0_" . $b] = (!empty($arrDatos[$b])) ? $arrDatos[$b] : "";
					}
				}

				if(!empty($contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['etiquetaListado']) || ($b == 0 && empty($contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['etiquetaListado']))){
					$campos[$b+3]["etiquetaListado"] = 1;
				}
				$campos[$b+3]["nombre"] = "campo_0_" . $b;
				$campos[$b+3]["etiqueta"] = (isset($contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['nombre'])) ? $contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['nombre'] : "";
				$campos[$b+3]["tipo"] = $contenidos[$modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos']]['fichas'][0]['campos'][$b]['tipo'];
				if($b == 0 && (tienePermisos("CONTENIDO", "grupos", $id_grupo, "V") || tienePermisos("CONTENIDO", "grupos", $id_grupo, "E"))){
					$campos[$b+3]["class"] = "link";
					$campos[$b+3]["url"] = "contenido.php";
				}	
				$ultB = $b+3;
			}
			
			
			
			$id_catSub = $rs->fields['id_contenido'];

			$arrayOrigen = cat_array($id_catSub, $arrayOrigen);

		//$ca++;
		$rs->MoveNext();
		}
	}
	$rs->Close();
	
	$consulta["arrayOrigen"] = $arrayOrigen;
	
	
	$campos[$ultB+1]["nombre"] = "fecha_modificacion";
	$campos[$ultB+1]["etiqueta"] = tex_modificado;
	$campos[$ultB+1]["tipo"] = "date";
	$campos[$ultB+1]["class"] = "parrafo";
	$campos[$ultB+1]["etiquetaListado"] = 1;
	
	
	$param['identificadorListado'] = "itemCategorias";
	
	$param['orden'] = "NO_ORDENAR";
	
	//$param['orden'] = "ord";
	//$param['ordenTipo'] = "ASC";
	if(isset($modulos['CONTENIDO']['grupo'][$id_grupo]['nombre'])){
		$param['titulo'] = $modulos['CONTENIDO']['grupo'][$id_grupo]['nombre'];
	}
	$param['varPaginado'] = 50;

	listado($consulta, $campos, $acciones, $acciones_pie, $param);








}
else if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "listObj") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "listObj"))
{


if(!empty($_POST['tipoList'])){
	
	$id_grupo = $_POST['id_grupo'];
	$i_ajax = $_POST['i'];
	$tipoObj = $_POST['tipoObj'];
	$id_cat = $_POST['id_cat'];
	$id_traduccion = $_POST['id_traduccion'];
	
}else{
	
	$id_grupo = $_GET['id_grupo'];
	$i_ajax = $_GET['i'];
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
   
	$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . (int) $_GET['id_item']);
	$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
	$nombrecat = $arrDatos[0];
	$idTipo = $rsc->fields['id_tipo'];
	$rsc->Close();
	
	activar(preDB . "objetos", "id_contenido", $_GET['id_item'], 0);
   	
	logs("Desactivó ".$objetos[$idTipo]['nombre'].": " . $nombrecat);
	
	echo "<VSD_MSGOK><".msg_cont_borrador."></VSD_MSGOK>";
	
}


if(isset($modulos["CONTENIDO"]['grupo'][$id_grupo]['objetos'])){
for($i = 0; $i < count($modulos["CONTENIDO"]['grupo'][$id_grupo]['objetos']); $i++){
if(tienePermisos("CONTENIDO", "objetos", $i, "E")){
$accion_item = "accion_item" . $objetos[$i]['solapa'];
$item = "item" . $objetos[$i]['solapa'];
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
			
			logs($accionLogs.$objetos[$i]['nombre'].": " . $nombreobj);
			
		}
		if($_POST[$accion_item] == "activar_ficha"){
			echo "<VSD_MSGOK><".msg_elementos_publicados."></VSD_MSGOK>";
		}else{
			echo "<VSD_MSGOK><".msg_elementos_borrador."></VSD_MSGOK>";
		}

	}
}
} // fin si tiene permisos editar
}
}



if(isset($_GET['accion']) && $_GET['accion'] == "borrar_ficha"){

	if(!empty($_GET['id_item'])){
		$id_producto = $_GET['id_item'];
		
		$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . (int) $id_cat);
		$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
		$nombrecat = $arrDatos[0];
		$idTipoCat = $rsc->fields['id_tipo'];
		$rsc->Close();
		
		$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . (int) $id_producto);
		$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
		$nombreobj = $arrDatos[0];
		$idTipo = $rsc->fields['id_tipo'];
		$rsc->Close();
		
		$rsdpp = $conn->Execute("DELETE FROM " . preDB . "asignacion WHERE id_obj = " . $id_producto . " AND id_cat = " . $id_cat . " AND tipo = 'PDTO'");
		$rsr3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "asignacion");
		
		logs("Desvinculó ".$objetos[$idTipo]['nombre'].": " . $nombreobj . " de " . $modulos['CONTENIDO']['grupo'][$idTipoCat]['nombre'] . ": " . $nombrecat);
		
		echo "<VSD_MSGOK><".msg_elemento_eliminado."></VSD_MSGOK>";
	
	}

}


if(isset($modulos["CONTENIDO"]['grupo'][$id_grupo]['objetos'])){
for($i = 0; $i < count($modulos["CONTENIDO"]['grupo'][$id_grupo]['objetos']); $i++){
if(tienePermisos("CONTENIDO", "objetos", $i, "E")){
$accion_item = "accion_item" . $objetos[$i]['solapa'];
$item = "item" . $objetos[$i]['solapa'];
if((isset($_POST[$accion_item]) && $_POST[$accion_item] == "borrar_ficha") || (isset($_POST[$accion_item]) && $_POST[$accion_item] == "borrar_ficha")){

	$arrItems = isset($_POST[$item]) ? $_POST[$item] : "";

	if (is_array($arrItems) AND count($arrItems) > 0){
		for ($j = 0;$j < count($arrItems);$j++){
			
			$id_producto = $arrItems[$j];
			
			$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . (int) $id_cat);
			$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
			$nombrecat = $arrDatos[0];
			$idTipoCat = $rsc->fields['id_tipo'];
			$rsc->Close();
			
			$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . (int) $id_producto);
			$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
			$nombreobj = $arrDatos[0];
			$idTipo = $rsc->fields['id_tipo'];
			$rsc->Close();			
			
			$rsdpp = $conn->Execute("DELETE FROM " . preDB . "asignacion WHERE id_obj = " . $id_producto . " AND id_cat = " . $id_cat . " AND tipo = 'PDTO'");
			
			logs("Desvinculó ".$objetos[$idTipo]['nombre'].": " . $nombreobj . " de " . $modulos['CONTENIDO']['grupo'][$idTipoCat]['nombre'] . ": " . $nombrecat);
			

		}
		$rsr3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "asignacion");
		
		echo "<VSD_MSGOK><".msg_elemento_quitado."></VSD_MSGOK>";
		
	}
}
} // fin si tiene permisos editar
}
}





		
		
	$camposf = $accionesf = $acciones_pief = $consultaf = $paramf = NULL;

	if(tienePermisos("CONTENIDO", "objetos", $i_ajax, "E")){
		$accionesf["editar"] = "contenido.php?modAccion=CTDO_OBJETOS";
		$accionesf["activar"] = "_ficha";
	
		$acciones_pief["activar"] = "_ficha";
		$acciones_pief["desactivar"] = "_ficha";
	}
	if(tienePermisos("CONTENIDO", "objetos", $i_ajax, "E")){
		$accionesf["borrar"] = "_ficha";

		$acciones_pief["borrar"] = "_ficha";
	}
	if(!isset($accionesf)){
		$accionesf = array();
	}
	if(!isset($acciones_pief)){
		$acciones_pief = array();
	}
	////////////// array como origen de datos /////////////////////////////////
	$arrayOrigen = array();
	$b=0;
	$rs = $conn->Execute("SELECT * FROM " . preDB . "asignacion," . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "asignacion.id_obj = " . preDB . "objetos.id_contenido AND " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_ficha = 0 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "asignacion.tipo = 'PDTO' AND " . preDB . "objetos.id_tipo = ".$tipoObj." AND " . preDB . "asignacion.id_cat = ".$id_cat." ORDER BY " . preDB . "asignacion.id_obj DESC");
	if($rs->RecordCount() > 0){
		$ca = 0;
		while(!$rs->EOF){
			
			$arrayOrigen[$ca]['id_prod'] = $rs->fields['id_contenido'];
			$arrayOrigen[$ca]['activa'] = $rs->fields['activa'];
			$arrayOrigen[$ca]['ord'] = $rs->fields['ord'];
			
			$camposf[0]["nombre"] = "ord";
			$camposf[0]["etiqueta"] = tex_orden;
			$camposf[0]["class"] = "menu_sub";
			$camposf[0]["etiquetaListado"] = 1;
			
			$arrDatosP = split("\[_VSD_\]",$rs->fields['dato']);
			
			for($b=0;$b<count($objetos[$i_ajax]['fichas'][0]['campos']);$b++){
				//if(!empty($objetos[$i_ajax]['fichas'][0]['campos'][$b]['etiquetaListado']) || ($b == 0 && empty($objetos[$i_ajax]['fichas'][0]['campos'][$b]['etiquetaListado']))){
					
											
					$arrayOrigen[$ca]["campo_0_" . $b] = "";
					if(isset($arrDatosP[$b])){
						if($objetos[$i_ajax]['fichas'][0]['campos'][$b]['tipo'] == "checkBox"){
							
							$valoresCheckBox = split(";", $arrDatosP[$b]);
							while(list($id, $valor) = each($valoresCheckBox)){
								if($valor != ""){
									if(isset($objetos[$i_ajax]['fichas'][0]['campos'][$b]['origen'][$valor])){
										$arrayOrigen[$ca]["campo_0_" . $b] .= $objetos[$i_ajax]['fichas'][0]['campos'][$b]['origen'][$valor] . "<br>";
									}else{
										$arrayOrigen[$ca]["campo_0_" . $b] .= "";
									}
								}
							}
							
						}else if($objetos[$i_ajax]['fichas'][0]['campos'][$b]['tipo'] == "radioButton" || $objetos[$i_ajax]['fichas'][0]['campos'][$b]['tipo'] == "menuSelect"){
							$arrayOrigen[$ca]["campo_0_" . $b] = (!empty($objetos[$i_ajax]['fichas'][0]['campos'][$b]['origen'][$arrDatosP[$b]])) ? $objetos[$i_ajax]['fichas'][0]['campos'][$b]['origen'][$arrDatosP[$b]] : "";
						}else{
							$arrayOrigen[$ca]["campo_0_" . $b] = (!empty($arrDatosP[$b])) ? $arrDatosP[$b] : "";
						}
					}
					
					if(!empty($objetos[$i_ajax]['fichas'][0]['campos'][$b]['etiquetaListado']) || ($b == 0 && empty($objetos[$i_ajax]['fichas'][0]['campos'][$b]['etiquetaListado']))){
						$camposf[$b+1]["etiquetaListado"] = 1;
					}
					$camposf[$b+1]["nombre"] = "campo_0_" . $b;
					$camposf[$b+1]["etiqueta"] = (isset($objetos[$i_ajax]['fichas'][0]['campos'][$b]['nombre'])) ? $objetos[$i_ajax]['fichas'][0]['campos'][$b]['nombre'] : "";
					$camposf[$b+1]["tipo"] = $objetos[$i_ajax]['fichas'][0]['campos'][$b]['tipo'];
					
					if($b == 0 && (tienePermisos("CONTENIDO", "objetos", $i_ajax, "V") || tienePermisos("CONTENIDO", "objetos", $i_ajax, "E"))){
						$camposf[$b+1]["class"] = "link";
						$camposf[$b+1]["url"] = "contenido.php?modAccion=CTDO_OBJETOS";
					}
				//}
			}
			
		$ca++;
		$rs->MoveNext();
		}
	}
	$rs->Close();

	$consultaf["arrayOrigen"] = $arrayOrigen;
	///////////////////////////////////////////////////////////////////////////
	$paramf['orden'] = "ord";
	$paramf['ordenTipo'] = "ASC";
	$paramf['identificadorListado'] = "item" . $objetos[$i_ajax]['solapa'];
	$paramf['identificadorSolapa'] = $objetos[$i_ajax]['solapa'];
	$paramf['titulo'] = $objetos[$i_ajax]['nombre'];
	
	
	
	
	listado($consultaf, $camposf, $accionesf, $acciones_pief, $paramf);






}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////








if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && isset($_GET['accion']) && $_GET['accion'] == "activar_cat"){

	$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . (int) $_GET['id_item']);
	$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
	$nombrecat = $arrDatos[0];
	$idTipoCat = $rsc->fields['id_tipo'];
	$rsc->Close();
			
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE id_contenido = " . (int) $_GET['id_item']);
   	if($rs->RecordCount() > 0){
	$array_add = array();
		$array_add["activa"] = 1;
   	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
   	$conn->Execute($insertSQL);
   	$rs->Close();
	
	logs("Activó " . $modulos['CONTENIDO']['grupo'][$idTipoCat]['nombre'] . ": " . $nombrecat);
	
	$msg = urlencode (msg_cont_publicado);
   	header("location:" . $_SERVER['PHP_SELF'] . "?msgx=$msg");
   	exit;
	}
}

if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && isset($_GET['accion']) && $_GET['accion'] == "desactivar_cat"){

   	$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . (int) $_GET['id_item']);
	$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
	$nombrecat = $arrDatos[0];
	$idTipoCat = $rsc->fields['id_tipo'];
	$rsc->Close();
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE id_contenido = " . $_GET['id_item']);
	if($rs->RecordCount() > 0){
	$array_add = array();
		$array_add["activa"] = 0;
   	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
   	$conn->Execute($insertSQL);
   	$rs->Close();
	
	logs("Desactivó " . $modulos['CONTENIDO']['grupo'][$idTipoCat]['nombre'] . ": " . $nombrecat);
	
	$msg = urlencode (msg_cont_borrador);
   	header("location:" . $_SERVER['PHP_SELF'] . "?msgx=$msg");
   	exit;
	}
}



//////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////  BORRAR CATEGORIA  ///////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////
if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "B") && isset($_GET['accion']) && $_GET['accion'] == "borrar_cat"){
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE indice = " . $_GET['id_item']);
	if($rs->RecordCount() > 0){
		$rs->Close();
		$msg = urlencode (msg_cont_no_Borrar);
	   	header("location:" . $_SERVER['PHP_SELF'] . "?msg=$msg");
	   	exit;	
		
	}else{ /// si se puede borrar
	$rs->Close();
	
	//$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_asignacion," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_asignacion.id_contenido AND " . preDB . "contenido_asignacion.id_multiple = " . preDB . "contenido_traduccion.id_multiple AND " . preDB . "contenido.id_contenido = " . $_GET['id_item']);
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . $_GET['id_item']);
	$arrDatosL = split("\[_VSD_\]",$rs->fields['dato']);
	$nombrecat = $arrDatosL[0];
	$idTipoCat = $rs->fields['id_tipo'];
	
	if($rs->fields['id_grupo'] == $rs->fields['id_tipo'] || $_SESSION['sess_nivel'] == "root"){
	
	$indCat = $rs->fields['indice'];
	
		while(!$rs->EOF){ /// por cada dato
		
			$idContenidos = (!empty($modulos["CONTENIDO"]['grupo'][$rs->fields['id_grupo']]['contenidos'])) ? $modulos["CONTENIDO"]['grupo'][$rs->fields['id_grupo']]['contenidos'] : 0;
			$id_ficha = $rs->fields['id_ficha'];
			$id_multiple = $rs->fields['id_multiple'];
			$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);

			reset($contenidos[$idContenidos]['fichas'][$id_ficha]['campos']);
			while (list ($id_campo, $vals) = each ($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'])) {
				if($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['tipo'] == "image" || $contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['tipo'] == "file"){
					
					if(isset($arrDatos[$id_campo])){
						$arrDatos[$id_campo] = (isset($arrDatos[$id_campo])) ? $arrDatos[$id_campo] : "";
						$img_borrar = "../contenido/categorias/" . $arrDatos[$id_campo];
						@unlink($img_borrar);
						if(isset($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
							while(list($id,$tam) = each($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
								$tamaniomini = split("x",$tam);
								$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
								$img_borrar = "../contenido/categorias/mini_" . $tam . "/" . $arrDatos[$id_campo];
								@unlink($img_borrar);
							}
						}
					}
				}
			}
			
		$rs3 = $conn->Execute("DELETE FROM " . preDB . "contenido_traduccion WHERE id_contenido = " . $_GET['id_item']);
		$rs->MoveNext();
		} /// fin por cada dato
	$rs->Close();
	///////// banners ////////
	$rsdb = $conn->Execute("DELETE FROM " . preDB . "asignacion WHERE id_cat = " . $_GET['id_item'] . " AND tipo = 'BNNR'");
	////////////////////////////
	
	///////// relaciones ////////
	$rsr = $conn->Execute("DELETE FROM " . preDB . "contenido_relaciones WHERE id1 = " . $_GET['id_item'] . " OR id2 = " . $_GET['id_item']);
	////////////////////////////
	
	
	
	///////////////// borrar objetos ///////////////////////////////
	////////////////////////////////////////////////////////////////
	/*$rsdp = $conn->Execute("SELECT * FROM " . preDB . "asignacion WHERE tipo = 'PDTO' AND id_cat = " . $_GET['id_item']);
	if($rsdp->RecordCount() > 0){/// si hay productos asignados
		while(!$rsdp->EOF){

			$id_producto = $rsdp->fields['id_obj'];
			borrarObjeto($id_producto);
			$rsdpp = $conn->Execute("DELETE FROM " . preDB . "asignacion WHERE id_obj = " . $id_producto . " AND tipo = 'PDTO'");
	
		$rsdp->MoveNext();
		}
	} /// fin si hay productos asignados*/
	$rsdpp = $conn->Execute("DELETE FROM " . preDB . "asignacion WHERE id_cat = " . $_GET['id_item'] . " AND tipo = 'PDTO'");
	////////////////////////////////////////////////////////////////
	////////////////////////////////////////////////////////////////
	
	$rs1 = $conn->Execute("DELETE FROM " . preDB . "contenido WHERE id_contenido = " . $_GET['id_item']);
	$rs2 = $conn->Execute("DELETE FROM " . preDB . "contenido_asignacion WHERE id_contenido = " . $_GET['id_item']);

	$rsr3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "asignacion, " . preDB . "contenido, " . preDB . "contenido_asignacion, " . preDB . "contenido_traduccion, " . preDB . "contenido_relaciones");

	logs("Eliminó " . $modulos['CONTENIDO']['grupo'][$idTipoCat]['nombre'] . ": " . $nombrecat);
	
	$msg = urlencode (msg_cont_eliminado);
   	header("location:" . $_SERVER['PHP_SELF'] . "?msgx=$msg&id_cat=".$indCat);
   	exit;	
	
	}else{
		$msg = urlencode (msg_cont_no_Borrar_especial);
	   	header("location:" . $_SERVER['PHP_SELF'] . "?msg=$msg");
	   	exit;	
	}
	} // si se puede borrar
	
}


?>