<?
if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "listRelaciones") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "listRelaciones")){
	
if(!empty($_POST['tipoList'])){
	
	$id_grupo = $_POST['id_grupo'];
	$id_cat = $_POST['id_cat'];
	$id_traduccion = $_POST['id_traduccion'];
	
}else{
	
	$id_grupo = $_GET['id_grupo'];
	$id_cat = $_GET['id_cat'];
	$id_traduccion = $_GET['id_traduccion'];
	
}
	
	
if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && isset($_POST['accion_itemRelaciones']) && $_POST['accion_itemRelaciones'] == "borrar_rel"){
	$arrItems = (isset($_POST['itemRelaciones'])) ? $_POST['itemRelaciones'] : NULL;
	if (is_array($arrItems) AND count($arrItems) > 0){
		for ($i = 0;$i < count($arrItems);$i++){
		
			$rsc = $conn->Execute("SELECT dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . $id_cat);
			$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
			$nombrecat = $arrDatos[0];
			$rsc->Close();
		
			borrar(preDB . "contenido_relaciones", "id_relacion", $arrItems[$i]);
			
			logs("Eliminó contenido relacionado de " . $nombrecat);
			
		}

		echo "<VSD_MSGOK><".msg_cont_desrelacionado."></VSD_MSGOK>";
		
	}
}

if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && isset($_GET['accion']) && $_GET['accion'] == "borrar_rel"){
	
	$rsc = $conn->Execute("SELECT dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . $id_cat);
	$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
	$nombrecat = $arrDatos[0];
	$rsc->Close();
			
	borrar(preDB . "contenido_relaciones", "id_relacion", $_GET['id_item']);

	logs("Eliminó contenido relacionado de " . $nombrecat);

	echo "<VSD_MSGOK><".msg_cont_desrelacionado."></VSD_MSGOK>";

}




	
	
	
	$camposr = $accionesr = $acciones_pier = $consultar = $paramr = NULL;
	
	$camposr[0]["nombre"] = "nombre";
	$camposr[0]["etiqueta"] = tex_nombre;
	$camposr[0]["class"] = "parrafo";
	$camposr[0]["etiquetaListado"] = 1;
	
	if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E")){
		$accionesr["borrar"] = "_rel";
		$acciones_pier["borrar"] = "_rel";
	}else{
		$accionesr = array();
		$acciones_pier = array();
	}
	
	////////////// array como origen de datos /////////////////////////////////
	$arrayOrigen = array();
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_relaciones, " . preDB . "contenido, " . preDB . "contenido_traduccion WHERE (" . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido_traduccion.id_idioma = " . $id_traduccion . " AND " . preDB . "contenido_traduccion.id_ficha = 0) AND ((" . preDB . "contenido.id_contenido = " . preDB . "contenido_relaciones.id2 AND " . preDB . "contenido_relaciones.id1 = " . $id_cat . ") OR (" . preDB . "contenido.id_contenido = " . preDB . "contenido_relaciones.id1 AND " . preDB . "contenido_relaciones.id2 = " . $id_cat . " AND " . preDB . "contenido_relaciones.bidireccional =1))");
	
	if($rs->RecordCount() > 0){
		$ca = 0;
		while(!$rs->EOF){
			
			$arrayOrigen[$ca]['id_relacion'] = $rs->fields['id_relacion'];
			
			$arrDatosR = split("\[_VSD_\]",$rs->fields['dato']);
			$arrayOrigen[$ca]['nombre'] = $arrDatosR[0];
		
		$ca++;
		$rs->MoveNext();
		}
	}
	$rs->Close();
	
	
	$consultar["arrayOrigen"] = $arrayOrigen;
	$paramr['identificadorListado'] = "itemRelaciones";
	$paramr['identificadorSolapa'] = "contRel";
	$paramr['titulo'] = fra_cont_relacionado;
	
	listado($consultar, $camposr, $accionesr, $acciones_pier, $paramr);
	
	
	




}











if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && isset($_POST['relacionar']) && $_POST['relacionar'] === "true"){
	
	$rsc = $conn->Execute("SELECT dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . $id_cat);
	$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
	$nombrecat = $arrDatos[0];
	$rsc->Close();
			
	$relModulos = $modulos;
	reset($relModulos);
	while (list ($clave, $val) = each ($relModulos["CONTENIDO"]['grupo'])) {
		if(!empty($modulos["CONTENIDO"]['grupo'][$clave]['crearCategorias'])){
			if(!empty($_POST["relacion_" . $clave]) && $id_cat != $_POST["relacion_" . $clave]){
				
				$rs1 = $conn->Execute("SELECT * FROM " . preDB . "contenido_relaciones WHERE (id1 = " . $id_cat . " AND id2 = " . $_POST["relacion_" . $clave] . ") OR (id2 = " . $id_cat . " AND id1 = " . $_POST["relacion_" . $clave] . " AND bidireccional = 1)");
				if(!$rs1->RecordCount() > 0){
				$rs1->Close();
				
				$rs1 = $conn->Execute("SELECT * FROM " . preDB . "contenido_relaciones WHERE id2 = " . $id_cat . " AND id1 = " . $_POST["relacion_" . $clave] . " AND bidireccional = 0");
				if($rs1->RecordCount() > 0){
						
				    $rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_relaciones WHERE id_relacion = " . $rs1->fields['id_relacion']);
				    if($rs->RecordCount() > 0){
					$array_add = array();
							$array_add["bidireccional"] = 1;
				    $insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
				    $conn->Execute($insertSQL);
					}
				    $rs->Close();
						
				}else{
				
			    $rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_relaciones WHERE id_relacion = -1");
			    $array_add = array();
			    	$array_add["id1"] = $id_cat;
					$array_add["id2"] = $_POST["relacion_" . $clave];
					//$array_add["tipo"] = "CTND";
					if(!empty($_POST["bidireccional_relacion_" . $clave])){
						$array_add["bidireccional"] = 1;
					}
			    $insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
			    $conn->Execute($insertSQL);
			    $rs->Close();
				
				}
				$rs1->Close();
				}
				
			}
		}
	}
	
	logs("Agregó contenido relacionado a " . $nombrecat);
	
	$msg = urlencode (msg_cont_relacionado);
	$solapa = "contRel";
	header("location:" . $_SERVER['PHP_SELF'] . "?msgx=$msg&solapa=$solapa");
   	exit;
	
}

?>