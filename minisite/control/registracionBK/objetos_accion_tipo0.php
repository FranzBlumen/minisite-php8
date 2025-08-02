<?

if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E") && (isset($_GET['accion']) && ($_GET['accion'] == "borrarimage0" || $_GET['accion'] == "borrarfile0")))
{

	if(isset($tipoObj) && $tipoObj !== ""){
	}else if(isset($_SESSION['sess_tipoObj']) && $_SESSION['sess_tipoObj'] != ""){
		echo $tipoObj = $_SESSION['sess_tipoObj'];
	}else{
		header("location:../control/logout.php");
	}
	//$tipoObj = isset($_SESSION['sess_tipoObj']) ? $_SESSION['sess_tipoObj'] : 0;


	$id_producto = (!empty($_GET['id_prod'])) ? $_GET['id_prod'] : (!empty($_SESSION['sess_id_prod'])) ? $_SESSION['sess_id_prod'] : 0;
	$id_multiple = $_GET['id_multiple'];
	$id_item = $_GET['id_item'];
	$id_ficha = (int) $_GET['id_ficha'];
	$id_campo = (int) $_GET['id_campo'];
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_traduccion = " . $id_item);
	$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
	$tipoObj = $rs->fields['id_tipo'];
	
	$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . (int) $rs->fields['id_contenido']);
	$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
	$nombreobj = $arrDatos[0];
	$idTipo = $rsc->fields['id_tipo'];
	$rsc->Close();
	
	$rsa = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = ".$id_producto." AND " . preDB . "objetos_traduccion.id_multiple = " . $id_multiple . " AND " . preDB . "objetos_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "objetos_traduccion.dato LIKE '%".$arrDatos[$id_campo]."%' AND " . preDB . "objetos_traduccion.id_traduccion <> ".$id_item);
    if($rsa->RecordCount() < 1){

	 	$arrDatos[$id_campo] = (isset($arrDatos[$id_campo])) ? $arrDatos[$id_campo] : "";
		$img_borrar = "../contenido/objetos/" . $arrDatos[$id_campo];
		@unlink($img_borrar);
		
		if(isset($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
			while(list($id,$tam) = each($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
				$tamaniomini = split("x",$tam);
				$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
				$img_borrar = "../contenido/objetos/mini_" . $tam . "/" . $arrDatos[$id_campo];
				@unlink($img_borrar);
			}
			
		}
		
		
	}
	$rsa->Close();
	$rs->Close();
	
	logs("Eliminó archivo ".$arrDatos[$id_campo]." de " . $objetos[$idTipo]['nombre'].": " . $nombreobj." - " . $objetos[$tipoObj]['fichas'][$id_ficha]['nombre']);
	
	$arrDatos[$id_campo] = "";
	$arrDatos = implode("[_VSD_]",$arrDatos);
	$arrDatos = addslashes($arrDatos);
   
    $rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_traduccion = " . $id_item);
    if($rs->RecordCount() > 0){
	$array_add = array();
	$array_add["dato"] = $arrDatos;
	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
	$conn->Execute($insertSQL);
    $rs->Close();
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos WHERE id_contenido = " . $id_producto);
    if($rs->RecordCount() > 0){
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



if(isset($_POST['publicar_OBJ']) && $_POST['publicar_OBJ'] === "true")
{
	
	$id_producto = (!empty($_POST['id_prod'])) ? $_POST['id_prod'] : (!empty($_SESSION['sess_id_prod'])) ? $_SESSION['sess_id_prod'] : 0;
	if(isset($_POST['tipoObj']) && isset($objetos[$_POST['tipoObj']])){
		$tipoObj = (int) $_POST['tipoObj'];
	}else{
		header("location:../control/logout.php");
	}
	//$tipoObj = (!empty($_POST['tipoObj']) && isset($objetos[$_POST['tipoObj']])) ? $_POST['tipoObj'] : 0;
	$nombreCategoria = "";
	
	if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E") && $id_producto > 0)
	{
		
		$id_ficha = (!empty($_POST['id_ficha']) && isset($objetos[$tipoObj]['fichas'][$_POST['id_ficha']])) ? $_POST['id_ficha'] : 0;
		$solapa = $objetos[$tipoObj]['fichas'][$id_ficha]['solapa'];
		$_GET['msg'] = "";
		
		$funciones = new funciones();
		$campoIdTraduccion = (!empty($_POST["trad_campo_" . $id_ficha])) ? $_POST["trad_campo_" . $id_ficha] : 0;
		$id_multiple = $_POST['id_multiple' . $id_ficha];

		$campoDato = "";
		for($j = 0; $j < count($objetos[$tipoObj]['fichas'][$id_ficha]['campos']); $j++){
	
			//// si el dato no existe //////////////////////////////////////////////////////////
	
				///////////////////////////////////////////////////////
				if($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "longText" || $objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "editorLongText"){
					
					if(!empty($objetos[$tipoObj]['editor']['tipoEditor']) && $objetos[$tipoObj]['editor']['tipoEditor'] == "flash"){
						$_POST["campo_" . $id_ficha . "_" . $j] = str_replace($PATRON_BUSCAR, $PATRON_REEMPLAZAR, $_POST["campo_" . $id_ficha . "_" . $j]);
					}
					
				}else if($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "image" || $objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "file"){ // si es image o file
				
					if(!empty($_FILES["campo_" . $id_ficha . "_" . $j]['name'])){ /// si no es vacio
	
						$tmp_nombre_img = split("[.]", $_FILES["campo_" . $id_ficha . "_" . $j]['name']);
						$tmp_nombre_campo = "campo_" . $id_ficha . "_" . $j;
						$nombre_img = $tmp_nombre_img[0];
						////// subir imagen ///////////////////////////////////////
						
						////// si modificar todas las traducciones
						//////////////////////////////////////////
						$subirImagen = true;
						if(!empty($_POST['modificar_traduccion']) && $_POST['modificar_traduccion'] == "todas"){ /// si modificar en todas las traducciones
							$rsTodas = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = ".$id_producto." AND " . preDB . "objetos_traduccion.id_multiple = " . $id_multiple . " AND " . preDB . "objetos_traduccion.id_ficha = " . $id_ficha . " ORDER BY " . preDB . "objetos_traduccion.id_ficha");
							if($rsTodas->RecordCount() > 0){
								while(!$rsTodas->EOF){
									
									$arrDatos = split("\[_VSD_\]",$rsTodas->fields['dato']);
									$arrDatos[$j] = (isset($arrDatos[$j])) ? $arrDatos[$j] : "";
									$img_borrar = "../contenido/objetos/" . $arrDatos[$j];
									@unlink($img_borrar);
									
									if(isset($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
										while(list($id,$tam) = each($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
											$tamaniomini = split("x",$tam);
											$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
											$img_borrar = "../contenido/objetos/mini_" . $tam . "/" . $arrDatos[$j];
											@unlink($img_borrar);
										}
									}
									
								$rsTodas->MoveNext();
								}
							}
							$rsTodas->Close();
							
						}else{ /// modificar solo esta traduccion
							
							$nombreImgSubir = strtolower (ereg_replace( " ", "_", $tmp_nombre_img[0])) . "." . $tmp_nombre_img[1];
							$img_subir = "../contenido/objetos/" . $nombreImgSubir;
							
							$rsse = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = ".$id_producto." AND " . preDB . "objetos_traduccion.id_multiple = " . $id_multiple . " AND " . preDB . "objetos_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "objetos_traduccion.dato LIKE '%".$nombreImgSubir."%' AND " . preDB . "objetos_traduccion.id_traduccion <> ".$campoIdTraduccion);
							if($rsse->RecordCount() > 0 && is_file($img_subir)){ 
								$subirImagen = false;
							}
							$rsse->Close();
						}
						//////////////////////////////////////////
						if($subirImagen){
						
						
						$up_archivo = new fileupload;
						$up_archivo->video_converter=true;
						
						if(isset($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
							reset($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['miniatura']);
							$up_archivo->thumbs = array();
							while(list($id,$tam) = each($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
								$up_archivo->thumbs[] = $tam;
							}
						}
						if($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "image"){
							$Arr_ext_accept = array(".gif", ".mov", ".jpg", ".jpeg",".png", ".swf", ".flv", ".asf", ".asx", ".avi", ".mpeg", ".mpa", ".mpe", ".mpg", ".wav", ".wmv", ".mov", ".mp3", ".mp4", ".qt", ".ra", ".ram", ".rm");
						}else if($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "file"){
							$Arr_ext_accept = array(".zip", ".mov", ".tar", ".rar", ".tgz", ".arc", ".arj", ".cab", ".taz", ".z",".mp3", ".wma", ".midi", ".wav", ".snd", ".au", ".aif", ".aifc", ".aiff", ".mid", ".rmi", ".mpeg", ".asf", ".mpg", ".avi", ".wmv", ".ra",".gif", ".jpg", ".jpeg",".png",".ai", ".swf", ".flv", ".doc", ".docx", ".dot", ".ans", ".asc", ".mcw", ".xls", ".xlsx", ".xlt", ".ppt", ".pptx", ".pps", ".ppsx", ".pot", ".mht", ".pdf", ".html", ".htm", ".txt", ".css", ".rtf", ".xml", ".csv", ".ini");
						}
						$Upload_dir = "../contenido/objetos";
						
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
					$nombreCategoria = isset($_POST["campo_" . $id_ficha . "_" . $j]) ? $_POST["campo_" . $id_ficha . "_" . $j] : "";
				}
				
				$dato = isset($_POST["campo_" . $id_ficha . "_" . $j]) ? $_POST["campo_" . $id_ficha . "_" . $j] : NULL;
				$formato = $objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['tipo'];
				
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
			
			$rs_mtc = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = ".$id_producto." AND " . preDB . "objetos_traduccion.id_multiple = ".$id_multiple." AND " . preDB . "objetos_traduccion.id_ficha = ".$id_ficha);
			if($rs_mtc->RecordCount() > 0)
			{
	
				while(!$rs_mtc->EOF)
				{
					$nuevoCampoDato = "";
					$arrDatoVerificar = split("\[_VSD_\]",$rs_mtc->fields['dato']);
					$arrDatoGuardar = split("\[_VSD_\]",$campoDato);
					while(list($j,$vguardar) = each($arrDatoGuardar)){
	
						if($j > 0){ $nuevoCampoDato .= "[_VSD_]";}
						//echo $vguardar ." <--> ". $arrDatoVerificar[$j] . "<br>";
						if(isset($arrDatoVerificar[$j]) && $vguardar == $arrDatoVerificar[$j]){ /// si son iguales queda el que esta
							$nuevoCampoDato .= $arrDatoVerificar[$j];
						}else{ 									/// si son distintos va el nuevo
							//// si es imagen borrar el archivo
							if(isset($arrDatoVerificar[$j]) && ($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "image" || $objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "file")){
								$img_borrar = "../contenido/objetos/" . $arrDatoVerificar[$j];
								@unlink($img_borrar);
								
								if(isset($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
								while(list($id,$tam) = each($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
									$tamaniomini = split("x",$tam);
									$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
									$img_borrar = "../contenido/objetos/mini_" . $tam . "/" . $arrDatoVerificar[$j];
									@unlink($img_borrar);
								}
								}
								
							}
							$nuevoCampoDato .= $vguardar;
						}
					}

					$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_traduccion = " . $rs_mtc->fields['id_traduccion']);
				    if($rs->RecordCount() > 0){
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
				
				$rsi = $conn->Execute("SELECT * FROM " . preDB . "idiomas WHERE 1 ORDER BY id_idioma");
				while(!$rsi->EOF){
				
					$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_multiple = -1");
					$array_add = array();
					$array_add["id_contenido"] = $id_producto;
					$array_add["id_multiple"] = $id_multiple;
					$array_add["id_ficha"] = $id_ficha;
					$array_add["id_idioma"] = $rsi->fields['id_idioma'];
					$array_add["dato"] = $campoDato;
					$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
					$conn->Execute($insertSQL);
					$rs->Close();
			
				$rsi->MoveNext();  /// siguiente idioma
				}
				$rsi->Close();
		
			} /// fin si no existe la ficha en la bd
			$rs_mtc->Close();
			
		}else{

			
			$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_traduccion = " . $campoIdTraduccion);
		    if($rs->RecordCount() > 0){
			$array_add = array();
			$array_add["dato"] = $campoDato;
			$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
			$conn->Execute($insertSQL);
			}
		    $rs->Close();
			
			
		}
		
		
		}else{
		
		
			$id_multiple = time();
			$rs_mtc = $conn->Execute("SELECT * FROM " . preDB . "idiomas WHERE 1");
			while(!$rs_mtc->EOF){
	
				$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_traduccion = -1");
				$array_add = array();
				$array_add["id_contenido"] = $id_producto;
				$array_add["id_multiple"] = $id_multiple;
				$array_add["id_ficha"] = $id_ficha;
				$array_add["id_idioma"] = $rs_mtc->fields['id_idioma'];
				$array_add["dato"] = $campoDato;
				$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
				$conn->Execute($insertSQL);
				$rs->Close();
	
				$rs_mtc->MoveNext();
	
			}
			$rs_mtc->Close();
			
			$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . (int) $id_producto);
			$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
			$nombreobj = $arrDatos[0];
			$rsc->Close();
			logs("Creó ". $nombreCategoria . " en " . $objetos[$tipoObj]['nombre'].": " . $nombreobj." - " . $objetos[$tipoObj]['fichas'][$id_ficha]['nombre']);
		
		}
		///////////////////////////////////////////////////////
		///////////////////////////////////////////////////////
	
		
		if(!empty($_POST['campo_indice'])){

			$nuevoIndice = $_POST['campo_indice'];
			$rs = $conn->Execute("SELECT * FROM " . preDB . "asignacion WHERE id_cat = " . $id_cat . " AND id_obj = " . $id_producto . " AND tipo = 'PDTO'");
		    if($rs->RecordCount() > 0){
			$array_add = array();
			$array_add["id_cat"] = $nuevoIndice;
			$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
			$conn->Execute($insertSQL);
			}
		    $rs->Close();
			
			$id_cat = $nuevoIndice;
			
		}
		
		$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos WHERE id_contenido = " . $id_producto);
	    if($rs->RecordCount() > 0){
			
			$idTipo = $rs->fields['id_tipo'];
			
			$array_add = array();
			$array_add["fecha_modificacion"] = date("Y-m-d");
			$array_add["usr_modificador"] = $_SESSION['sess_id_usuario'];
			if(isset($_POST['id_tipo'])){
				$array_add["id_tipo"] = $_POST['id_tipo'];
			}
			if(isset($_POST['campo_ord'])){
				$array_add["ord"] = $_POST['campo_ord'];
			}
			$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
			$conn->Execute($insertSQL);
			
			logs("Modificó ".$objetos[$idTipo]['nombre'].": " . $nombreCategoria." - " . $objetos[$tipoObj]['fichas'][$id_ficha]['nombre']);
			
		}
    	$rs->Close();
	
		
		
		$solapa = $objetos[$tipoObj]['fichas'][$id_ficha]['solapa'];
		if(!empty($_GET['msg'])){
			$msg = "&msg=" . urlencode($_GET['msg']) . "&msgx=" . urlencode(msg_datos_guardados);
		}else{
			$msg = "&msgx=" . urlencode(msg_datos_guardados);
		}
		
		if($_SESSION['sess_modAccion'] == "CTDO_OBJETOS_LISTA_EDICION"){
			header("location:" . $_SERVER['PHP_SELF'] . "?modAccion=CTDO_OBJETOS_LISTA_EDICION&solapa=" . $solapa . $msg . "&id_prod=" . $id_producto);
			exit;
		}else{
			header("location:" . $_SERVER['PHP_SELF'] . "?modAccion=CTDO_OBJETOS&solapa=" . $solapa . $msg . "&id_prod=" . $id_producto . "&id_cat=" . $id_cat);
			exit;
		}
		
		
		
	}// fin si tiene permisos editar
	
}

if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E") && isset($_GET['accion']) && $_GET['accion'] == "activar_obj")
{

	$rsc = $conn->Execute("SELECT id_tipo, dato FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . (int) $_GET['id_item']);
	$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
	$nombrecat = $arrDatos[0];
	$idTipo = $rsc->fields['id_tipo'];
	$rsc->Close();
	
	activar(preDB . "objetos", "id_contenido", $_GET['id_item'], 1);
	
	logs("Activó ".$objetos[$idTipo]['nombre'].": " . $nombrecat);
	
	$msg = urlencode (msg_cont_publicado);
   	header("location:" . $_SERVER['PHP_SELF'] . "?msgx=".$msg);
   	exit;

}
if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E") && isset($_GET['accion']) && $_GET['accion'] == "desactivar_obj")
{

	$rsc = $conn->Execute("SELECT id_tipo, dato FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . (int) $_GET['id_item']);
	$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
	$nombrecat = $arrDatos[0];
	$idTipo = $rsc->fields['id_tipo'];
	$rsc->Close();
	
	activar(preDB . "objetos", "id_contenido", $_GET['id_item'], 0);
	
	logs("Desactivó ".$objetos[$idTipo]['nombre'].": " . $nombrecat);
	
	$msg = urlencode (msg_cont_publicado);
   	header("location:" . $_SERVER['PHP_SELF'] . "?msgx=".$msg);
   	exit;

}

if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E") && isset($_GET['accion']) && $_GET['accion'] == "borrar_obj")
{

	if(!empty($_GET['id_item'])){
	
	$id_producto = $_GET['id_item'];
	$tipoObj = borrarObjeto($id_producto);
	$rsdpp = $conn->Execute("DELETE FROM " . preDB . "asignacion WHERE id_obj = " . $id_producto . " AND tipo = 'PDTO'");
	
	$rsr3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "asignacion");
	
	$msg = urlencode (msg_elemento_eliminado);

	if($_SESSION['sess_modAccion'] == "CTDO_OBJETOS_LISTA_EDICION"){
		header("location:" . $_SERVER['PHP_SELF'] . "?modAccion=CTDO_OBJETOS_LISTA&msgx=$msg&solapa=" . $objetos[$tipoObj]['solapa']);
		exit;
	}else{
		header("location:" . $_SERVER['PHP_SELF'] . "?modAccion=CTDO_HOJAS&msgx=$msg&solapa=" . $objetos[$tipoObj]['solapa']);
		exit;
	}
	
	}

}
?>