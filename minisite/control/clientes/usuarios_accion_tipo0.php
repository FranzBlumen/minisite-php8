<?

if(tienePermisos("CONTENIDO", "clientes", $tipoUser, "E") && (isset($_GET['accion']) && ($_GET['accion'] == "borrarimage0" || $_GET['accion'] == "borrarfile0")))
{

	if(isset($tipoUser) && $tipoUser !== ""){
	}else if(isset($_SESSION['sess_tipoUser']) && $_SESSION['sess_tipoUser'] != ""){
		$tipoUser = $_SESSION['sess_tipoUser'];
	}else{
		header("location:../control/logout.php");
	}
	//$tipoUser = isset($_SESSION['sess_tipoUser']) ? $_SESSION['sess_tipoUser'] : 0;


	$id_user = (!empty($_GET['id_user'])) ? $_GET['id_user'] : (!empty($_SESSION['sess_id_user'])) ? $_SESSION['sess_id_user'] : 0;
	$id_multiple = $_GET['id_multiple'];
	$id_item = $_GET['id_item'];
	$id_ficha = (int) $_GET['id_ficha'];
	$id_campo = (int) $_GET['id_campo'];
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios," . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios_traduccion.id_traduccion = " . $id_item);
	$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
	$tipoUser = $rs->fields['id_tipo'];
	
	$rsa = $conn->Execute("SELECT * FROM " . preDB . "usuarios," . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios.id_usuario = ".$id_user." AND " . preDB . "usuarios_traduccion.id_multiple = " . $id_multiple . " AND " . preDB . "usuarios_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "usuarios_traduccion.dato LIKE '%".$arrDatos[$id_campo]."%' AND " . preDB . "usuarios_traduccion.id_traduccion <> ".$id_item);
    if($rsa->RecordCount() < 1){
	
		$arrDatos[$id_campo] = (isset($arrDatos[$id_campo])) ? $arrDatos[$id_campo] : "";
		$img_borrar = "../contenido/clientes/" . $arrDatos[$id_campo];
		@unlink($img_borrar);
		
		if(isset($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
			while(list($id,$tam) = each($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
				$tamaniomini = split("x",$tam);
				$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
				$img_borrar = "../contenido/clientes/mini_" . $tam . "/" . $arrDatos[$id_campo];
				@unlink($img_borrar);
			}
		}
		
		logs("Eliminó el archivo ".$clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$id_campo]['nombre'].": ".$arrDatos[$id_campo]." de " . $clientes[$tipoUser]['nombre']);
		
	}
	$rsa->Close();
	$rs->Close();
	
	
	$arrDatos[$id_campo] = "";
	$arrDatos = implode("[_VSD_]",$arrDatos);
	$arrDatos = addslashes($arrDatos);
   
    $rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_traduccion = " . $id_item);
    if($rs->RecordCount()>0){
	$array_add = array();
	$array_add["dato"] = $arrDatos;
	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
	$conn->Execute($insertSQL);
    $rs->Close();
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $id_user);
    if($rs->RecordCount()>0){
	$array_add = array();
	$array_add["fecha_modificacion"] = date("Y-m-d");
	$array_add["usr_modificador"] = $_SESSION['sess_id_usuario'];
	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
	$conn->Execute($insertSQL);
	}
    $rs->Close();
	
	if($_GET['accion'] == "borrarImage"){
		$msg = urlencode (msg_img_eliminada);
	}else{
		$msg = urlencode (msg_archivoEliminado);
	}
	$solapa = $_GET['solapa'];
   	header("location:" . $_SERVER['PHP_SELF'] . "?msgx=$msg&solapa=$solapa");
   	exit;	
	}
}



if(isset($_POST['publicar']) && $_POST['publicar'] === "true")
{
	
	
	$msgError = "";
	$nombreCliente = "";
	$emailRepetido = false;
	$usuarioRepetido = false;
	$emailCheck = !empty($_POST['email']) ? $_POST['email'] : "";
	$userCheck = !empty($_POST['user']) ? $_POST['user'] : "";
	$id_usuario = !empty($_POST['id_user']) ? $_POST['id_user'] : 0;
	if(!empty($emailCheck)){
		$emailRepetido = chequearEmailUsado($emailCheck, $id_usuario, $tipoUser);
	}
	if(!empty($userCheck)){
		$usuarioRepetido = chequearUsuarioUsado($userCheck, $id_usuario, $tipoUser);
	}
	if(!$emailRepetido && !$usuarioRepetido){ /// si el email no esta repetido
	
	
	
	$id_user = (!empty($_POST['id_user'])) ? $_POST['id_user'] : (!empty($_SESSION['sess_id_user'])) ? $_SESSION['sess_id_user'] : 0;
	
	if(isset($_POST['tipoUsr']) && isset($clientes[$_POST['tipoUsr']])){
		$tipoUser = (int) $_POST['tipoUsr'];
	}else{
		header("location:../control/logout.php");
	}
	//$tipoUser = (!empty($_POST['tipoUsr']) && isset($clientes[$_POST['tipoUsr']])) ? $_POST['tipoUser'] : 0;
	
	if(tienePermisos("CONTENIDO", "clientes", $tipoUser, "E") && $id_user > 0)
	{
		
		$id_ficha = (!empty($_POST['id_ficha']) && isset($clientes[$tipoUser]['fichas'][$_POST['id_ficha']])) ? $_POST['id_ficha'] : 0;
		$solapa = $clientes[$tipoUser]['fichas'][$id_ficha]['solapa'];
		$_GET['msg'] = "";
		
		$funciones = new funciones();
		$campoIdTraduccion = (!empty($_POST["trad_campo_" . $id_ficha])) ? $_POST["trad_campo_" . $id_ficha] : 0;
		$id_multiple = $_POST['id_multiple' . $id_ficha];
		
		$campoDato = "";
		for($j = 0; $j < count($clientes[$tipoUser]['fichas'][$id_ficha]['campos']); $j++){
	
			//// si el dato no existe //////////////////////////////////////////////////////////
	
				///////////////////////////////////////////////////////
				if($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "longText" || $clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "editorLongText"){
					
					if(!empty($clientes[$tipoUser]['editor']['tipoEditor']) && $clientes[$tipoUser]['editor']['tipoEditor'] == "flash"){
						$_POST["campo_" . $id_ficha . "_" . $j] = str_replace($PATRON_BUSCAR, $PATRON_REEMPLAZAR, $_POST["campo_" . $id_ficha . "_" . $j]);
					}
					
				}else if($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "image" || $clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "file"){ // si es image o file
				
					if(!empty($_FILES["campo_" . $id_ficha . "_" . $j]['name'])){ /// si no es vacio
	
						$tmp_nombre_img = split("[.]", $_FILES["campo_" . $id_ficha . "_" . $j]['name']);
						$tmp_nombre_campo = "campo_" . $id_ficha . "_" . $j;
						$nombre_img = $tmp_nombre_img[0];
						////// subir imagen ///////////////////////////////////////
						
						////// si modificar todas las traducciones
						//////////////////////////////////////////
						$subirImagen = true;
						if(!empty($_POST['modificar_traduccion']) && $_POST['modificar_traduccion'] == "todas"){ /// si modificar en todas las traducciones
							$rsTodas = $conn->Execute("SELECT * FROM " . preDB . "usuarios," . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios.id_usuario = ".$id_user." AND " . preDB . "usuarios_traduccion.id_multiple = " . $id_multiple . " AND " . preDB . "usuarios_traduccion.id_ficha = " . $id_ficha . " ORDER BY " . preDB . "usuarios_traduccion.id_ficha");
							if($rsTodas->RecordCount() > 0){
								while(!$rsTodas->EOF){
									
									$arrDatos = split("\[_VSD_\]",$rsTodas->fields['dato']);
									$arrDatos[$j] = (isset($arrDatos[$j])) ? $arrDatos[$j] : "";
									$img_borrar = "../contenido/clientes/" . $arrDatos[$j];
									@unlink($img_borrar);
									
									if(isset($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
										while(list($id,$tam) = each($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
											$tamaniomini = split("x",$tam);
											$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
											$img_borrar = "../contenido/clientes/mini_" . $tam . "/" . $arrDatos[$j];
											@unlink($img_borrar);
										}
									}
									
								$rsTodas->MoveNext();
								}
							}
							$rsTodas->Close();
									
						}else{ /// modificar solo esta traduccion
							
							$nombreImgSubir = strtolower (ereg_replace( " ", "_", $tmp_nombre_img[0])) . "." . $tmp_nombre_img[1];
							$img_subir = "../contenido/clientes/" . $nombreImgSubir;
							
							$rsse = $conn->Execute("SELECT * FROM " . preDB . "usuarios," . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios.id_usuario = ".$id_user." AND " . preDB . "usuarios_traduccion.id_multiple = " . $id_multiple . " AND " . preDB . "usuarios_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "usuarios_traduccion.dato LIKE '%".$nombreImgSubir."%' AND " . preDB . "usuarios_traduccion.id_traduccion <> ".$campoIdTraduccion);
							if($rsse->RecordCount() > 0 && is_file($img_subir)){ 
								$subirImagen = false;
							}
							$rsse->Close();
						}
						//////////////////////////////////////////
						if($subirImagen){
						
						
						$up_archivo = new fileupload;
						if(isset($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
							reset($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['miniatura']);
							$up_archivo->thumbs = array();
							while(list($id,$tam) = each($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
								$up_archivo->thumbs[] = $tam;
							}
						}
						if($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "image"){
							$Arr_ext_accept = array(".gif", ".mov", ".jpg", ".jpeg",".png", ".swf", ".flv", ".asf", ".asx", ".avi", ".mpeg", ".mpa", ".mpe", ".mpg", ".wav", ".wmv", ".mov", ".mp3", ".mp4", ".qt", ".ra", ".ram", ".rm");
						}else if($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "file"){
							$Arr_ext_accept = array(".zip", ".mov", ".tar", ".rar", ".tgz", ".arc", ".arj", ".cab", ".taz", ".z",".mp3", ".wma", ".midi", ".wav", ".snd", ".au", ".aif", ".aifc", ".aiff", ".mid", ".rmi", ".mpeg", ".asf", ".mpg", ".avi", ".wmv", ".ra",".gif", ".jpg", ".jpeg",".png",".ai", ".swf", ".flv", ".doc", ".docx", ".dot", ".ans", ".asc", ".mcw", ".xls", ".xlsx", ".xlt", ".ppt", ".pptx", ".pps", ".ppsx", ".pot", ".mht", ".pdf", ".html", ".htm", ".txt", ".css", ".rtf", ".xml", ".csv", ".ini");
						}
						$Upload_dir = "../contenido/clientes";
						
						if($up_archivo->upload($_FILES["campo_" . $id_ficha . "_" . $j], $Upload_dir, $Arr_ext_accept)){
			
							$_POST["campo_" . $id_ficha . "_" . $j] = $campoImage = $up_archivo->uploaded_file_name;
							if(!empty($up_archivo->msg)){
								$_GET['msg'] = urlencode($up_archivo->msg);
							}
						}else{
							$_GET['msg'] = urlencode($up_archivo->msg);
						}

						} else{ /// si no subirImagen
						
							$_POST["campo_" . $id_ficha . "_" . $j] = $campoImage  = strtolower (ereg_replace( " ", "_", $tmp_nombre_img[0])) . "." . $tmp_nombre_img[1];
							
						} /// fin si no subirImagen
						
					
					}else{
						if(!isset($_POST["campo_" . $id_ficha . "_" . $j])){
							$campoImage = $_POST["campo_" . $id_ficha . "_" . $j] = "";
						}
					} //////// 
			
				}
				
				///////////////////////////////////////////////////////////////////////////////
				if($j == 0){
					$nombreCliente = isset($_POST["campo_" . $id_ficha . "_" . $j]) ? $_POST["campo_" . $id_ficha . "_" . $j] : "";
				}
				$dato = isset($_POST["campo_" . $id_ficha . "_" . $j]) ? $_POST["campo_" . $id_ficha . "_" . $j] : NULL;
				$formato = $clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['tipo'];
				
				if($j > 0){
					$campoDato .= "[_VSD_]";
				}
				$campoDato .= $funciones->formatearDatoEscritura($dato, $formato);
				///////////////////////////////////////////////////////////////////////////////
				
				
			////////////////////////////////////////////////////////////////////////////////////
			////////////////////////////////////////////////////////////////////////////////////
		} // fin for
		////////////////EJECUTAR ACTUALIZACION ////////////////////////////
	
		
		if(!empty($_POST['trad_campo_' . $id_ficha])){ //// si el dato existe
		
		///////////////////////////////////////////////////////
		/// si modificar en todas las traducciones
		///////////////////////////////////////////////////////
		if(!empty($_POST['modificar_traduccion']) && $_POST['modificar_traduccion'] == "todas")
		{ 
			
			$rs_mtc = $conn->Execute("SELECT * FROM " . preDB . "usuarios," . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios.id_usuario = ".$id_user." AND " . preDB . "usuarios_traduccion.id_multiple = ".$id_multiple." AND " . preDB . "usuarios_traduccion.id_ficha = ".$id_ficha);
			if($rs_mtc->RecordCount() > 0)
			{
	
				while(!$rs_mtc->EOF)
				{
					$nuevoCampoDato = "";
					$arrDatoVerificar = split("\[_VSD_\]",$rs_mtc->fields['dato']);
					$arrDatoGuardar = split("\[_VSD_\]",$campoDato);
					while(list($j,$vguardar) = each($arrDatoGuardar)){
	
						if($j > 0){ 
							$nuevoCampoDato .= "[_VSD_]";
						}
						//echo $vguardar ." <--> ". $arrDatoVerificar[$j] . "<br>";
						if(isset($arrDatoVerificar[$j]) && $vguardar == $arrDatoVerificar[$j]){ /// si son iguales queda el que esta
							$nuevoCampoDato .= $arrDatoVerificar[$j];
						}else{ 									/// si son distintos va el nuevo
							//// si es imagen borrar el archivo
							if(isset($arrDatoVerificar[$j]) && ($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "image" || $clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "file")){
								$img_borrar = "../contenido/clientes/" . $arrDatoVerificar[$j];
								@unlink($img_borrar);
								
								if(isset($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
								while(list($id,$tam) = each($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
									$tamaniomini = split("x",$tam);
									$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
									$img_borrar = "../contenido/clientes/mini_" . $tam . "/" . $arrDatoVerificar[$j];
									@unlink($img_borrar);
								}
								}
								
							}
							$nuevoCampoDato .= $vguardar;
						}
					}

					$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_traduccion = " . $rs_mtc->fields['id_traduccion']);
				    if($rs->RecordCount()>0){
					$array_add = array();
					$array_add["dato"] = $nuevoCampoDato;
					$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
					$conn->Execute($insertSQL);
					}
				    $rs->Close();

					$rs_mtc->MoveNext();
				}
				
			}else if($id_multiple == -1){ /// si no existe la ficha en la bd
	
				$id_multiple = time();
				
					$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_multiple = -1");
					$array_add = array();
					$array_add["id_usuario"] = $id_user;
					$array_add["id_multiple"] = $id_multiple;
					$array_add["id_ficha"] = $id_ficha;
					$array_add["dato"] = $campoDato;
					$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
					$conn->Execute($insertSQL);
					$rs->Close();
				
		
			} /// fin si no existe la ficha en la bd
			$rs_mtc->Close();
			
		}else{

			$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_traduccion = " . $campoIdTraduccion);
		    if($rs->RecordCount()>0){
			$array_add = array();
			$array_add["dato"] = $campoDato;
			$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
			$conn->Execute($insertSQL);
			}
		    $rs->Close();
			
		}
		
		
		
		
		
		}else{
			
			$id_multiple = time();
			
			$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_traduccion = -1");
			$array_add = array();
			$array_add["id_usuario"] = $id_user;
			$array_add["id_multiple"] = $id_multiple;
			$array_add["id_ficha"] = $id_ficha;
			$array_add["dato"] = $campoDato;
			$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
			$conn->Execute($insertSQL);
			$rs->Close();
			
			logs("Creó ".$clientes[$tipoUser]['nombre'] . ": " . $clientes[$tipoUser]['fichas'][$id_ficha]['nombre'] . " - " . $nombreCliente);
			
		}
		///////////////////////////////////////////////////////
		///////////////////////////////////////////////////////
	
		
		$goTipoUser = "";
		$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $id_user);
	    if($rs->RecordCount()>0){
		$array_add = array();
		if(!empty($_POST['level'])){
			$array_add["level"] = $_POST['level'];
		}
		if(!empty($_POST['email'])){
			$array_add["email"] = trim($_POST['email']);
		}
		if(!empty($_POST['user'])){
			$array_add["user"] = trim($_POST['user']);
		}
		if(!empty($_POST['pass'])){
			$array_add["pass"] = trim($_POST['pass']);
		}
		$array_add["idioma"] = (!empty($_SESSION['sess_idioma'])) ? $_SESSION['sess_idioma'] : 1;
		$array_add["fecha_modificacion"] = date("Y-m-d");
		//echo $_POST['tipoUsr'] . " " . $rs->fields['id_tipo'];exit;
		if(isset($_POST['tipoUsr'])){
			if($_POST['tipoUsr'] != $rs->fields['id_tipo']){
				$goTipoUser = "&tipoUser=" . $tipoUser;
			}
			$array_add["id_tipo"] = $_POST['tipoUsr'];
		}
		
		$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
		$conn->Execute($insertSQL);
		}
    	$rs->Close();
	
		
		
		$solapa = $clientes[$tipoUser]['fichas'][$id_ficha]['solapa'];
		if(!empty($_GET['msg'])){
			$msg = "&msg=" . urlencode($_GET['msg']) . "&msgx=" . urlencode(msg_datos_guardados);
		}else{
			$msg = "&msgx=" . urlencode(msg_datos_guardados);
		}
		
		logs("Modificó ".$clientes[$tipoUser]['nombre'].": ".$nombreCliente);
		
		if($_SESSION['sess_modAccion'] == "CLIENTES_LISTA_EDICION"){
			header("location:" . $_SERVER['PHP_SELF'] . "?modAccion=CLIENTES_LISTA_EDICION&solapa=" . $solapa . $msg . "&id_user=" . $id_user . $goTipoUser);
			exit;
		}else{
			header("location:" . $_SERVER['PHP_SELF'] . "?modAccion=CLIENTES_LISTA&solapa=" . $solapa . $msg . "&id_user=" . $id_user . $goTipoUser);
			exit;
		}
		
		
		
	}// fin si tiene permisos editar
	
	}else{ //// fin si usuario y email no repetido

		$_GET['msg'] = "";
		if($emailRepetido){
			$_GET['msg'] .= urlencode(clientes_msg_email_repetido) . "<br>";
		}
		if($usuarioRepetido){
			$_GET['msg'] .= urlencode(clientes_msg_usuario_repetido) . "<br>";
		}

	}
	
}

if(tienePermisos("CONTENIDO", "clientes", $tipoUser, "E") && isset($_GET['accion']) && $_GET['accion'] == "activar_usr")
{

	activar(preDB . "usuarios", "id_usuario", $_GET['id_item'], 1);
	
	$rs = $conn->Execute("SELECT dato FROM " . preDB . "usuarios_traduccion WHERE id_usuario = " . $_GET['id_item']);
	$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
	$nombre = $arrDatos[0];
	$rs->Close();
	logs("Activó ".$clientes[$tipoUser]['nombre'].": " . $nombre);
	
	$msg = urlencode (msg_cont_publicado);
   	header("location:" . $_SERVER['PHP_SELF'] . "?msgx=".$msg);
   	exit;

}
if(tienePermisos("CONTENIDO", "clientes", $tipoUser, "E") && isset($_GET['accion']) && $_GET['accion'] == "desactivar_usr")
{

	activar(preDB . "usuarios", "id_usuario", $_GET['id_item'], 0);
	
	$rs = $conn->Execute("SELECT dato FROM " . preDB . "usuarios_traduccion WHERE id_usuario = " . $_GET['id_item']);
	$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
	$nombre = $arrDatos[0];
	$rs->Close();
	logs("Desactivó ".$clientes[$tipoUser]['nombre'].": " . $nombre);
	
	$msg = urlencode (msg_cont_publicado);
   	header("location:" . $_SERVER['PHP_SELF'] . "?msgx=".$msg);
   	exit;

}

if(tienePermisos("CONTENIDO", "clientes", $tipoUser, "E") && isset($_GET['accion']) && $_GET['accion'] == "borrar_usr")
{

	if(!empty($_GET['id_item'])){
	
	$id_user = $_GET['id_item'];
	$tipoUser = borrarCliente($id_user);
	borrar(preDB . "usuarios_perfiles_asignacion", "usuarios_perfiles_asignacion_id_usuario", $id_user);
	
	$msg = urlencode (msg_elemento_eliminado);

	if($_SESSION['sess_modAccion'] == "CLIENTES_LISTA_EDICION"){
		header("location:" . $_SERVER['PHP_SELF'] . "?modAccion=CLIENTES_LISTA&msgx=$msg&solapa=" . $clientes[$tipoUser]['solapa']);
		exit;
	}else{
		header("location:" . $_SERVER['PHP_SELF'] . "?modAccion=CLIENTES_LISTA&msgx=$msg&solapa=" . $clientes[$tipoUser]['solapa']);
		exit;
	}
	
	}

}
?>