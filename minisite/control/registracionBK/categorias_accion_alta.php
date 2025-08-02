<?php
///////////////// acciones ////////////////////////////////////////
if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "C") && ((isset($_POST['publicar_alta']) && $_POST['publicar_alta'] === "true") || (isset($_POST['borrador_alta']) && $_POST['borrador_alta'] === "true"))){
	
	$idContenido = (!empty($_POST['idContenido']) && isset($contenidos[$_POST['idContenido']])) ? $_POST['idContenido'] : 0;
	
	$funciones = new funciones();
	$nombreCategoria = "";
	
	for($i = 0; $i < count($contenidos[$idContenido]['fichas'][0]['campos']); $i++){
	//for($i = 0; $i < 1; $i++){
		if($contenidos[$idContenido]['fichas'][0]['campos'][$i]['tipo'] == "image" || $contenidos[$idContenido]['fichas'][0]['campos'][$i]['tipo'] == "file"){ // si es imagen
			if(!empty($contenidos[$idContenido]['fichas'][0]['campos'][$i]['esRequerido'])){ // si es requerido
				$_GET['msg'] = "";
				if(!isset($_FILES['campo_0_' . $i]['name']) || !$_FILES['campo_0_' . $i]['name']){ // si viene vacio
					
					$msgError = $contenidos[$idContenido]['fichas'][0]['campos'][$i]['nombre'] . ": " . msg_valid_obligatorio . " ";
					$_GET['msg'] .= urlencode ($msgError);
					
				}else{
					
					$tmp_nombreImagen = split("[.]", $_FILES['campo_0_' . $i]['name']);
					if($contenidos[$idContenido]['fichas'][0]['campos'][$i]['tipo'] == "image"){
						$Arr_ext_accept = array(".gif", ".mov", ".jpg", ".jpeg",".png", ".swf", ".flv", ".asf", ".asx", ".avi", ".mpeg", ".mpa", ".mpe", ".mpg", ".wav", ".wmv", ".mov", ".mp3", ".mp4", ".qt", ".ra", ".ram", ".rm");
					}else{
						$Arr_ext_accept = array(".zip", ".mov", ".tar", ".rar", ".tgz", ".arc", ".arj", ".cab", ".taz", ".z",".mp3", ".wma", ".midi", ".wav", ".snd", ".au", ".aif", ".aifc", ".aiff", ".mid", ".rmi", ".mpeg", ".asf", ".mpg", ".avi", ".wmv", ".ra",".gif", ".jpg", ".jpeg",".png",".ai", ".swf", ".flv", ".doc", ".docx", ".dot", ".ans", ".asc", ".mcw", ".xls", ".xlsx", ".xlt", ".ppt", ".pptx", ".pps", ".ppsx", ".pot", ".mht", ".pdf", ".html", ".htm", ".txt", ".css", ".rtf", ".xml", ".csv", ".ini");
					}
					if(!isset($tmp_nombreImagen[1]) || !in_array("." . strtolower ($tmp_nombreImagen[1]), $Arr_ext_accept)){
						$tmp_nombreImagen[1] = isset($tmp_nombreImagen[1])?$tmp_nombreImagen[1]:'';
						$msgError = $contenidos[$idContenido]['fichas'][0]['campos'][$i]['nombre'] . ": (." . $tmp_nombreImagen[1] . ") " . err_file_archivoNoPerm . " ";
						$_GET['msg'] .= urlencode ($msgError);
					}
					
				}
			}
		}
	}
	
	
	if(empty($_GET['msg']))
	{
		
			
		$datoInsersion = "";
		for($i = 0; $i < count($contenidos[$idContenido]['fichas'][0]['campos']); $i++){
			
			$nombreImagen = "";
			$arr = array();
			$campoDato = NULL;
				
			///////////////////////////////////////////////////////
			///////////////////////////////////////////////////////
			if(($contenidos[$idContenido]['fichas'][0]['campos'][$i]['tipo'] == "longText" || $contenidos[$idContenido]['fichas'][0]['campos'][$i]['tipo'] == "editorLongText") && isset($_POST['campo_0_' . $i])){
				
				if(!empty($contenidos[$idContenido]['editor']['tipoEditor']) && $contenidos[$idContenido]['editor']['tipoEditor'] == "flash"){
					$_POST['campo_0_' . $i] = str_replace($PATRON_BUSCAR, $PATRON_REEMPLAZAR, $_POST['campo_0_' . $i]);
				}
				
			}else if(($contenidos[$idContenido]['fichas'][0]['campos'][$i]['tipo'] == "image" || $contenidos[$idContenido]['fichas'][0]['campos'][$i]['tipo'] == "file") && isset($_FILES['campo_0_' . $i]) && $_FILES['campo_0_' . $i]['name']){ // si es image y no vacio
				
				$up_archivo = new fileupload;
				if(isset($contenidos[$idContenido]['fichas'][0]['campos'][$i]['miniatura'])){
					reset($contenidos[$idContenido]['fichas'][0]['campos'][$i]['miniatura']);
					$up_archivo->thumbs = array();
					while(list($id,$tam) = each($contenidos[$idContenido]['fichas'][0]['campos'][$i]['miniatura'])){
						$up_archivo->thumbs[] = $tam;
					}
				}
				if($contenidos[$idContenido]['fichas'][0]['campos'][$i]['tipo'] == "image"){
					$Arr_ext_accept = array(".gif", ".jpg", ".jpeg",".png", ".swf");
				}else if($contenidos[$idContenido]['fichas'][0]['campos'][$i]['tipo'] == "file"){
					$Arr_ext_accept = array(".zip", ".tar", ".rar", ".tgz", ".arc", ".arj", ".cab", ".taz", ".z",".mp3", ".wma", ".midi", ".wav", ".snd", ".au", ".aif", ".aifc", ".aiff", ".mid", ".rmi", ".mpeg", ".asf", ".mpg", ".avi", ".wmv", ".mov", ".ra",".gif", ".jpg", ".jpeg",".png", ".swf", ".doc", ".dot", ".ans", ".asc", ".mcw", ".xls", ".xlt", ".ppt", ".pps", ".pot", ".mht", ".pdf", ".html", ".htm", ".txt", ".css", ".rtf", ".xml", ".csv", ".ini");
				}
				$Upload_dir = "../contenido/categorias";
				
				if($up_archivo->upload($_FILES['campo_0_' . $i], $Upload_dir, $Arr_ext_accept)){
	
					$_POST['campo_0_' . $i] = $campoImage = $up_archivo->uploaded_file_name;
					if(!empty($up_archivo->msg)){
						$_GET['msg'] = urlencode($up_archivo->msg);
					}
				}else{
					$_GET['msg'] = urlencode($up_archivo->msg);
				}
			
			}
			
			///////////////////////////////////////////////////////////////////////////////
			if($i == 0){
				$nombreCategoria = isset($_POST['campo_0_' . $i]) ? $_POST['campo_0_' . $i] : "";
			}
			
			$dato = isset($_POST['campo_0_' . $i]) ? $_POST['campo_0_' . $i] : "";
			$formato = $contenidos[$idContenido]['fichas'][0]['campos'][$i]['tipo'];
					
			$campoDato = $funciones->formatearDatoEscritura($dato, $formato);
			///////////////////////////////////////////////////////////////////////////////
			
			if($i == 0){
				$datoInsersion .= $campoDato;
			}else{
				$datoInsersion .= "[_VSD_]" . $campoDato;
			}
			///////////////////////////////////////////////////////
			///////////////////////////////////////////////////////
			
			
		} // fin for
		
		//// creacion de la nueva cat
		$rsp = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE id_contenido = -1");
		$array_add = array();
			$array_add["id_tipo"] = $_POST['id_tipo'];
			$array_add["id_grupo"] = $id_grupo;
			$array_add["indice"] = $_POST['indice'];
			$array_add["ord"] = $_POST['ord'];
			if(isset($_POST['borrador_alta']) && $_POST['borrador_alta'] === "true"){
				$array_add["activa"] = 0;
			}else if(isset($_POST['publicar_alta']) && $_POST['publicar_alta'] === "true"){
				$array_add["activa"] = 1;
			}
			$array_add["fecha_alta"] = date("Y-m-d");
			$array_add["fecha_modificacion"] = date("Y-m-d");
			$array_add["usr_creador"] = $_SESSION['sess_id_usuario'];
			$array_add["usr_modificador"] = $_SESSION['sess_id_usuario'];
		$insertSQL = $conn->GetInsertSQL($rsp, $array_add, get_magic_quotes_gpc());
		$conn->Execute($insertSQL);
		$id_categoria = $conn->Insert_ID(); ///////// id_cat
		$rsp->Close();
		
		if(!empty($id_categoria))
		{

			logs("Creó " . $modulos['CONTENIDO']['grupo'][$_POST['id_tipo']]['nombre'] . ": " . $nombreCategoria);
			
			$id_multiple = time();
			
			$rsi = $conn->Execute("SELECT * FROM " . preDB . "idiomas WHERE 1 ORDER BY id_idioma");
				while(!$rsi->EOF){
					
				$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_traduccion WHERE id_multiple = -1");
				$array_add = array();
				$array_add["id_contenido"] = $id_categoria;
				$array_add["id_multiple"] = $id_multiple;
				$array_add["id_ficha"] = 0;
				$array_add["id_idioma"] = $rsi->fields['id_idioma'];
				$array_add["dato"] = $datoInsersion;
				$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
				$conn->Execute($insertSQL);
				$rs->Close();
				
			$rsi->MoveNext();  /// siguiente idioma
			}
			$rsi->Close();
			
			if(!empty($_GET['msg'])){
				$msg = "&msg=" . urlencode($_GET['msg']) . "&msgx=" . urlencode(msg_datos_guardados);
			}else{
				$msg = "&msgx=" . urlencode(msg_datos_guardados);
			}
			header("location:" . $_SERVER['PHP_SELF'] . "?modAccion=CTDO_HOJAS&id_cat=" . $id_categoria . $msg . "&id_traduccion=" . $_POST['traduccion']);
			exit;
		
		}
		else
		{
			$_GET['msg'] = urlencode(msg_error_alta);
		}
	
	}
}
///////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////
?>