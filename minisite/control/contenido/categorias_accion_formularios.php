<?php
if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "listForms") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "listForms")){

if(!empty($_POST['tipoList'])){
	
	$id_grupo = $_POST['id_grupo'];
	$id_form = $_POST['id_form'];
	$id_traduccion = $_POST['id_traduccion'];
	
}else{
	
	$id_grupo = $_GET['id_grupo'];
	$id_form = $_GET['id_form'];
	$id_traduccion = $_GET['id_traduccion'];

}





if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "B") && isset($_GET['accion']) && $_GET['accion'] == "borrar_form")
{
	
	$id_traduccion = (int) $_GET['id_item'];
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "formularios_traduccion WHERE id_traduccion = " . $id_traduccion);
	$id_formulario = $rs->fields['id_formulario'];
	$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
	$nombreform = $arrDatos[0];
	
	$rsdf2 = $conn->Execute("DELETE FROM " . preDB . "formularios_traduccion WHERE id_traduccion = " . $id_traduccion);
	$rsdf3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "formularios_traduccion");
	
	logs("Eliminó ".$formularios[$id_formulario]['nombre'].": " . $nombreform);
	
	echo "<VSD_MSGOK><".msg_elemento_eliminado."></VSD_MSGOK>";
	echo "<VSD_ACCION><action_item_form" . $id_form . "></VSD_ACCION>";
	
}

if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "B") && isset($_POST['accion_item_form'.$id_form]) && $_POST['accion_item_form'.$id_form] == "borrar_form"){
	echo $arrItems = (isset($_POST['item_form'.$id_form])) ? $_POST['item_form'.$id_form] : NULL;
	if (is_array($arrItems) AND count($arrItems) > 0){
		for ($i = 0;$i < count($arrItems);$i++){

		   $rs = $conn->Execute("SELECT * FROM " . preDB . "formularios_traduccion WHERE id_traduccion = " . $id_traduccion);
		   $id_formulario = $rs->fields['id_formulario'];
		   $arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
		   $nombreform = $arrDatos[0];
	
		   $rsdf2 = $conn->Execute("DELETE FROM " . preDB . "formularios_traduccion WHERE id_traduccion = " . $arrItems[$i]);
		   
		   logs("Eliminó ".$formularios[$id_formulario]['nombre'].": " . $nombreform);
		   
		   
		}
		$rsdf3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "formularios_traduccion");

		echo "<VSD_MSGOK><".msg_elementos_publicados."></VSD_MSGOK>";
		echo "<VSD_ACCION><action_item_form" . $id_form . "></VSD_ACCION>";
		
	}
}





	$camposf = $accionesf = $acciones_pief = $consultaf = $paramf = NULL;
		
	if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E")){
		//$accionesf["editar"] = "contenido.php?accion=editar_form&solapa=" . $formularios[$id_form]['solapa'];
		$accionesf["editar"] = "Javascript: openBrWindow('../control/print_formularios.php?id_dato=[_ID_DATO_]','Print','scrollbars=yes,width=600,height=600'); //";
		$accionesf["borrar"] = "_form";
		$acciones_pief["borrar"] = "_form";
	}else{
		$accionesf = array();
		$acciones_pief = array();
	}
	
	$arrayOrigen = array();
	$rs = $conn->Execute("SELECT * FROM " . preDB . "formularios_traduccion WHERE id_formulario = " . $id_form);
	if($rs->RecordCount() > 0){
		$ca = 0;
		while(!$rs->EOF){
			
			$arrayOrigen[$ca]['id_dato'] = $rs->fields['id_traduccion'];
			$arrDatosF2 = split("\[_VSD_\]",$rs->fields['dato']);
			
			for($b=0;$b<count($formularios[$id_form]['campos']);$b++){

				//if(!empty($formularios[$id_form]['campos'][$b]['etiquetaListado'])){
					
					
					$arrayOrigen[$ca]["campo_" . $id_form . "_" . $b] = "";
					if(isset($arrDatosF2[$b])){
						if($formularios[$id_form]['campos'][$b]['tipo'] == "checkBox"){
							
							$valoresCheckBox = split(";", $arrDatosF2[$b]);
							while(list($id, $valor) = each($valoresCheckBox)){
								if($valor != ""){
									$arrayOrigen[$ca]["campo_" . $id_form . "_" . $b] .= $formularios[$id_form]['campos'][$b]['origen'][$valor] . "<br>";
								}
							}
							
						}else if($formularios[$id_form]['campos'][$b]['tipo'] == "radioButton" || $formularios[$id_form]['campos'][$b]['tipo'] == "menuSelect"){
							$arrayOrigen[$ca]["campo_" . $id_form . "_" . $b] = (!empty($formularios[$id_form]['campos'][$b]['origen'][$arrDatosF2[$b]])) ? $formularios[$id_form]['campos'][$b]['origen'][$arrDatosF2[$b]] : "";
						}else{
							$arrayOrigen[$ca]["campo_" . $id_form . "_" . $b] = (!empty($arrDatosF2[$b])) ? $arrDatosF2[$b] : "";
						}
					}
					
					if(!empty($formularios[$id_form]['campos'][$b]['etiquetaListado'])){
						$camposf[$b]["etiquetaListado"] = 1;
					}
					$camposf[$b]["nombre"] = "campo_" . $id_form . "_" . $b;
					$camposf[$b]["etiqueta"] = (isset($formularios[$id_form]['campos'][$b]['nombre'])) ? $formularios[$id_form]['campos'][$b]['nombre'] : "";
					$camposf[$b]["tipo"] = $formularios[$id_form]['campos'][$b]['tipo'];
					if($b == 0){
						$camposf[$b]["class"] = "link";
						//$camposf[$b]["url"] = "contenido.php?accion=editar_form&solapa=" . $formularios[$id_form]['solapa'];
						$camposf[$b]["url"] = "Javascript: openBrWindow('../control/print_formularios.php?id_dato=[_ID_DATO_]','Print','scrollbars=yes,width=600,height=600'); //";
					}
				//}///fin si es etiqueta listado
			}
			
		$ca++;
		$rs->MoveNext();
		}
	}
	$rs->Close();
	
	$consultaf["arrayOrigen"] = $arrayOrigen;
	
	$paramf['ordenTipo'] = "DESC";
	$paramf['identificadorListado'] = "item_form" . $id_form;
	$paramf['identificadorSolapa'] = $formularios[$id_form]['solapa'];
	$paramf['titulo'] = $formularios[$id_form]['nombre'];
	
	listado($consultaf, $camposf, $accionesf, $acciones_pief, $paramf);






}



if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && isset($_POST['guardar_formMail']) && $_POST['guardar_formMail'] === "true"){

	$id_form = $_POST['id_formulario'];
		
	$funciones = new funciones();
	
	$id_tipo = isset($_POST['id_tipo']) ? $_POST['id_tipo'] : $id_grupo;
	
	if(isset($modulos["CONTENIDO"]['grupo'][$id_tipo]['contenidos'])){
		$idContenido = $modulos["CONTENIDO"]['grupo'][$id_tipo]['contenidos'];
	}else{
		$idContenido = 0;
	}

	///////////////////////////////////////////////////////////
	/// si modificar en todas las traducciones
	if(!empty($_POST['modificar_traduccion']) && $_POST['modificar_traduccion'] == "todas"){
		$queryIdTraduccion = "";
		
	}else{
		$queryIdTraduccion = " AND idioma = ". $id_traduccion;
	}		
	
    $rs = $conn->Execute("SELECT * FROM " . preDB . "formularios WHERE id_formulario = " . $id_form . $queryIdTraduccion);
    if($rs->RecordCount() > 0){
	
			$array_add = array();
			
			if(isset($_POST['asunto'])){
				$preDatoFormulario = $_POST['asunto'];
				//$rsSaberCambio = $conn->Execute("SELECT * FROM " . preDB . "formularios WHERE id_formulario = " . $id_form . " AND asunto <> '" . $preDatoFormulario . "'");
				//if($rsSaberCambio->RecordCount() > 0){
					$array_add["asunto"] = $preDatoFormulario;
				//}
			}
			if(isset($_POST['contenido'])){
				
				if(!empty($contenidos[$idContenido]['editor']['tipoEditor']) && $contenidos[$idContenido]['editor']['tipoEditor'] == "flash"){
					$preDatoFormulario = str_replace($PATRON_BUSCAR, $PATRON_REEMPLAZAR, $_POST['contenido']);
				}else{
					$preDatoFormulario = $_POST['contenido'];
				}
				//$rsSaberCambio = $conn->Execute("SELECT * FROM " . preDB . "formularios WHERE id_formulario = " . $id_form . " AND contenido <> '" . $preDatoFormulario . "'");
				//if($rsSaberCambio->RecordCount() > 0){
					$array_add["contenido"] = $preDatoFormulario;
				//}
			}
			if(isset($_POST['mensaje'])){
				
				if(!empty($contenidos[$idContenido]['editor']['tipoEditor']) && $contenidos[$idContenido]['editor']['tipoEditor'] == "flash"){
					$preDatoFormulario = str_replace($PATRON_BUSCAR, $PATRON_REEMPLAZAR, $_POST['mensaje']);
				}else{
					$preDatoFormulario = $_POST['mensaje'];
				}
				//$rsSaberCambio = $conn->Execute("SELECT * FROM " . preDB . "formularios WHERE id_formulario = " . $id_form . " AND mensaje <> '" . $preDatoFormulario . "'");
				//if($rsSaberCambio->RecordCount() > 0){
					$array_add["mensaje"] = $preDatoFormulario;
				//}
			}
			if(isset($_POST['confirmacion'])){

				if(!empty($contenidos[$idContenido]['editor']['tipoEditor']) && $contenidos[$idContenido]['editor']['tipoEditor'] == "flash"){
					$preDatoFormulario = str_replace($PATRON_BUSCAR, $PATRON_REEMPLAZAR, $_POST['confirmacion']);
				}else{
					$preDatoFormulario = $_POST['confirmacion'];
				}
				//$rsSaberCambio = $conn->Execute("SELECT * FROM " . preDB . "formularios WHERE id_formulario = " . $id_form . " AND confirmacion <> '" . $preDatoFormulario . "'");
				//if($rsSaberCambio->RecordCount() > 0){
					$array_add["confirmacion"] = $preDatoFormulario;
				//}
			}
    	if(count($array_add) > 0){
			$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
    		$conn->Execute($insertSQL);
    		$rs->Close();
		}
		
		if(isset($_POST['PARA']) || isset($_POST['CC'])){
		$rsMails = $conn->Execute("SELECT * FROM " . preDB . "formularios WHERE id_formulario = " . $id_form);
		if($rsMails->RecordCount() > 0){
		$array_add = array();
			if(isset($_POST['PARA'])){
			$array_add["PARA"] = $_POST['PARA'];
			}
			if(isset($_POST['CC'])){
			$array_add["CC"] = $_POST['CC'];
			}
		$insertSQLMails = $conn->GetUpdateSQL($rsMails, $array_add, false, get_magic_quotes_gpc());
		$conn->Execute($insertSQLMails);
		}
    	$rsMails->Close();
		}
		$rs->Close();
			
	}else{
		$rs->Close();
		$rsi = $conn->Execute("SELECT * FROM " . preDB . "idiomas WHERE 1");
		while(!$rsi->EOF){
		
		$campoIdioma = $rsi->fields['id_idioma'];
		$rsie = $conn->Execute("SELECT * FROM " . preDB . "formularios WHERE idioma = " . $campoIdioma . " AND id_formulario = " . $id_form);
		if(!($rsie->RecordCount() > 0)){/// si no existe ya el dato en este idioma
						
		
			$rs = $conn->Execute("SELECT * FROM " . preDB . "formularios WHERE id_formulario = -1");
			$array_add = array();
				$array_add["id_formulario"] = $id_form;
				$array_add["idioma"] = $rsi->fields['id_idioma'];
				if(isset($_POST['asunto'])){
				$array_add["asunto"] = $_POST['asunto'];
				}
				if(isset($_POST['PARA'])){
				$array_add["PARA"] = $_POST['PARA'];
				}
				if(isset($_POST['CC'])){
				$array_add["CC"] = $_POST['CC'];
				}
				
				
				if(isset($_POST['contenido'])){

					if((empty($_POST['modificar_traduccion']) || $_POST['modificar_traduccion'] != "todas") && $campoIdioma != $id_traduccion){
						$array_add["contenido"] = NULL;
					}else{

					if(!empty($contenidos[$idContenido]['editor']['tipoEditor']) && $contenidos[$idContenido]['editor']['tipoEditor'] == "flash"){
						$array_add["contenido"] = str_replace($PATRON_BUSCAR, $PATRON_REEMPLAZAR, $_POST['contenido']);
					}else{
						$array_add["contenido"] = $_POST['contenido'];
					}
					
					}
				}
				if(isset($_POST['mensaje'])){
					
					if((empty($_POST['modificar_traduccion']) || $_POST['modificar_traduccion'] != "todas") && $campoIdioma != $id_traduccion){
						$array_add["mensaje"] = NULL;
					}else{
					
					if(!empty($contenidos[$idContenido]['editor']['tipoEditor']) && $contenidos[$idContenido]['editor']['tipoEditor'] == "flash"){
						$array_add["mensaje"] = str_replace($PATRON_BUSCAR, $PATRON_REEMPLAZAR, $_POST['mensaje']);
					}else{
						$array_add["mensaje"] = $_POST['mensaje'];
					}
					
					}
				}
				
				if((empty($_POST['modificar_traduccion']) || $_POST['modificar_traduccion'] != "todas") && $campoIdioma != $id_traduccion){
					$array_add["confirmacion"] = NULL;
				}else{
					
				if(!empty($contenidos[$idContenido]['editor']['tipoEditor']) && $contenidos[$idContenido]['editor']['tipoEditor'] == "flash"){
					$array_add["confirmacion"] = str_replace($PATRON_BUSCAR, $PATRON_REEMPLAZAR, $_POST['confirmacion']);
				}else{
					$array_add["confirmacion"] = $_POST['confirmacion'];
				}
				
				}
				
    		$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
			$conn->Execute($insertSQL);
		    $rs->Close();
		
		} /// fin si no existe ya el dato en este idioma
		
		$rsie->Close();
		
		$rsi->MoveNext();
		} // fin mientras idioma
		$rsi->Close();
	}
	
	logs("Modificó ".$formularios[$id_form]['nombre']);
	
	$solapa = $formularios[$id_form]['solapa'];
	$msg = urlencode (msg_datos_guardados);
	header("location:" . $_SERVER['PHP_SELF'] . "?msgx=$msg&solapa=$solapa");
	exit;

}

?>