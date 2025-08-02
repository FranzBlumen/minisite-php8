<?php
///////////////// acciones ////////////////////////////////////////
if((isset($_POST['publicar_alta']) && $_POST['publicar_alta']) || (isset($_POST['borrador_alta']) && $_POST['borrador_alta'])){
	
	$tipoUser = (!empty($_POST['tipoUser']) && isset($clientes[$_POST['tipoUser']])) ? $_POST['tipoUser'] : 0;
	
	if(tienePermisos("CLIENTES", "clientes", $tipoUser, "C")){

	$nombreCliente = "";
	$funciones = new funciones();
	
	for($i = 0; $i < count($clientes[$tipoUser]['fichas'][0]['campos']); $i++){
		if($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "image" || $clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "file"){ // si es imagen
			if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$i]['esRequerido'])){ // si es requerido
				$_GET['msg'] = "";
				if(!isset($_FILES['campo_0_' . $i]['name']) || !$_FILES['campo_0_' . $i]['name']){ // si viene vacio
					
					$msgError = $clientes[$tipoUser]['fichas'][0]['campos'][$i]['nombre'] . ": " . msg_valid_obligatorio . " ";
					$_GET['msg'] .= urlencode ($msgError);
					
				}else{
					
					$tmp_nombreImagen = split("[.]", $_FILES['campo_0_' . $i]['name']);
					if($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "image"){
						//$Arr_ext = array(".gif", ".jpg", ".jpeg",".png", ".swf", ".fla", ".ai", ".psd", ".cdr", ".tif", ".tiff", ".wmf", ".bmp", ".tga", ".art", ".eps", ".wbmp", ".wbm", ".dib", ".rle");
						$Arr_ext = array(".jpg", ".jpeg");
					}else{
						$Arr_ext = array(".gif", ".jpg", ".jpeg",".png", ".swf", ".fla", ".ai", ".psd", ".cdr", ".tif", ".tiff", ".wmf", ".bmp", ".tga", ".art", ".eps", ".wbmp", ".wbm", ".dib", ".rle", ".html", ".htm", ".txt", ".css", ".rtf", ".xml", ".csv", ".ini", ".doc", ".dot", ".ans", ".asc", ".mcw", ".xls", ".xlt", ".ppt", ".pps", ".pot", ".mht", ".pdf", ".mp3", ".wma", ".midi", ".wav", ".snd", ".au", ".aif", ".aifc", ".aiff", ".mid", ".rmi", ".mpeg", ".asf", ".mpg", ".avi", ".wmv", ".ra", ".zip", ".tar", ".rar", ".tgz", ".arc", ".arj", ".cab", ".taz", ".z");
					}
					if(!isset($tmp_nombreImagen[1]) || !in_array("." . strtolower ($tmp_nombreImagen[1]), $Arr_ext)){
						$tmp_nombreImagen[1] = isset($tmp_nombreImagen[1])?$tmp_nombreImagen[1]:'';
						$msgError = $clientes[$tipoUser]['fichas'][0]['campos'][$i]['nombre'] . ": (." . $tmp_nombreImagen[1] . ") " . err_file_archivoNoPerm . " ";
						$_GET['msg'] .= urlencode ($msgError);
					}
					
				}
			}
		}
	}
	
	
	if(empty($_GET['msg']))
	{
		
		$datoInsersion = "";
		for($i = 0; $i < count($clientes[$tipoUser]['fichas'][0]['campos']); $i++)
		{
			
			$nombreImagen = "";
			$arr = array();
			$campoDato = NULL;
				
			///////////////////////////////////////////////////////
			///////////////////////////////////////////////////////
			if(($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "longText" || $clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "editorLongText") && isset($_POST['campo_0_' . $i])){
				
				if(!empty($clientes[$tipoUser]['editor']['tipoEditor']) && $clientes[$tipoUser]['editor']['tipoEditor'] == "flash"){
					$_POST['campo_0_' . $i] = str_replace($PATRON_BUSCAR, $PATRON_REEMPLAZAR, $_POST['campo_0_' . $i]);
				}
				
			}else if(($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "image" || $clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "file") && isset($_FILES['campo_0_' . $i]) && $_FILES['campo_0_' . $i]['name']){ // si es image y no vacio
				
				$up_archivo = new fileupload;
				if(isset($clientes[$tipoUser]['fichas'][0]['campos'][$i]['miniatura'])){
					reset($clientes[$tipoUser]['fichas'][0]['campos'][$i]['miniatura']);
					$up_archivo->thumbs = array();
					while(list($id,$tam) = each($clientes[$tipoUser]['fichas'][0]['campos'][$i]['miniatura'])){
						$up_archivo->thumbs[] = $tam;
					}
				}
				if($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "image"){
					$Arr_ext_accept = array(".gif", ".mov", ".jpg", ".jpeg",".png", ".swf", ".flv", ".asf", ".asx", ".avi", ".mpeg", ".mpa", ".mpe", ".mpg", ".wav", ".wmv", ".mov", ".mp3", ".mp4", ".qt", ".ra", ".ram", ".rm");
				}else if($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "file"){
					$Arr_ext_accept = array(".zip", ".mov", ".tar", ".rar", ".tgz", ".arc", ".arj", ".cab", ".taz", ".z",".mp3", ".wma", ".midi", ".wav", ".snd", ".au", ".aif", ".aifc", ".aiff", ".mid", ".rmi", ".mpeg", ".asf", ".mpg", ".avi", ".wmv", ".ra",".gif", ".jpg", ".jpeg",".png",".ai", ".swf", ".flv", ".doc", ".docx", ".dot", ".ans", ".asc", ".mcw", ".xls", ".xlsx", ".xlt", ".ppt", ".pptx", ".pps", ".ppsx", ".pot", ".mht", ".pdf", ".html", ".htm", ".txt", ".css", ".rtf", ".xml", ".csv", ".ini");
				}
				$Upload_dir = "../contenido/clientes";
				
				if($up_archivo->upload($_FILES['campo_0_' . $i], $Upload_dir, $Arr_ext_accept)){
	
					$_POST['campo_0_' . $i] = $campoImage = $nombreImagen = $up_archivo->uploaded_file_name;
					if(!empty($up_archivo->msg)){
						$_GET['msg'] = urlencode($up_archivo->msg);
					}
				}else{
					$_GET['msg'] = urlencode($up_archivo->msg);
				}
			
			}
			
			///////////////////////////////////////////////////////////////////////////////
			if($i == 0){
				$nombreCliente = isset($_POST['campo_0_' . $i]) ? $_POST['campo_0_' . $i] : "";
			}
			$dato = isset($_POST['campo_0_' . $i]) ? $_POST['campo_0_' . $i] : "";
			$formato = $clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'];
					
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
		$rsp = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = -1");
		$array_add = array();
			$array_add["id_tipo"] = $_POST['tipoUser'];
			if(isset($_POST['borrador_alta']) && $_POST['borrador_alta']){
				$array_add["activa"] = 0;
			}else if(isset($_POST['publicar_alta']) && $_POST['publicar_alta']){
				$array_add["activa"] = 1;
			}
			if(!empty($_POST['level'])){
				$array_add["level"] = $_POST['level'];
			}
			$array_add["idioma"] = (!empty($_SESSION['sess_idioma'])) ? $_SESSION['sess_idioma'] : 1;
			$array_add["fecha_alta"] = date("Y-m-d");
			$array_add["fecha_modificacion"] = date("Y-m-d");
		$insertSQL = $conn->GetInsertSQL($rsp, $array_add, get_magic_quotes_gpc());
		$conn->Execute($insertSQL);
		$id_usuario = $conn->Insert_ID(); ///////// id_cat
		$rsp->Close();
		
		
		if(!empty($id_usuario))
		{

			logs("Creó " . $clientes[$tipoUser]['nombre'] . ": " . $nombreCliente);
			
			$id_multiple = time();
			
				$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_multiple = -1");
				$array_add = array();
				$array_add["id_usuario"] = $id_usuario;
				$array_add["id_multiple"] = $id_multiple;
				$array_add["id_ficha"] = 0;
				$array_add["dato"] = $datoInsersion;
				$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
				$conn->Execute($insertSQL);
				$rs->Close();
				
			
			
			if(!empty($_GET['msg'])){
				$msg = "&msg=" . urlencode($_GET['msg']) . "&msgx=" . urlencode(msg_datos_guardados);
			}else{
				$msg = "&msgx=" . urlencode(msg_datos_guardados);
			}
			
			if($_SESSION['sess_modAccion'] == "CLIENTES_LISTA_ALTA"){
				header("location:" . $_SERVER['PHP_SELF'] . "?modAccion=CLIENTES_LISTA_EDICION" . $msg . "&id_user=" . $id_usuario);
				exit;
			}else{
				header("location:" . $_SERVER['PHP_SELF'] . "?modAccion=CLIENTES_LISTA" . $msg . "&id_user=" . $id_usuario);
				exit;
			}
		}
		else
		{
			$_GET['msg'] = urlencode(msg_error_alta);
		}
	
	}
	} // fin si tiene permisos crear
}
///////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////
?>