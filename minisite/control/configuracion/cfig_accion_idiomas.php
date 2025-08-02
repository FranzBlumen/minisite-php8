<?php
if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "itemIdioma") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "itemIdioma")){
	
if(!empty($_POST['tipoList'])){
	
	$id_traduccion = $_POST['id_traduccion'];
	
}else{
	
	$id_traduccion = $_GET['id_traduccion'];
	
}
	
	
if(isset($_GET['accion']) && $_GET['accion'] == "borrar_len" && tienePermisos("CONFIGURACION", "idiomas", 0, "B")){
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "idiomas WHERE id_idioma = " . $_GET['id_item']);   
	
	$img_borrar = "../idiomas/" . $rs->fields['diccionario'];
	@unlink($img_borrar);
	
	$rs = $conn->Execute("DELETE FROM " . preDB . "idiomas WHERE id_idioma = " . $_GET['id_item']);
	$rs = $conn->Execute("DELETE FROM " . preDB . "contenido_traduccion WHERE id_idioma = " . $_GET['id_item']);
	$rs = $conn->Execute("DELETE FROM " . preDB . "objetos_traduccion WHERE id_idioma = " . $_GET['id_item']);
	$rs = $conn->Execute("DELETE FROM " . preDB . "formularios WHERE id_idioma = " . $_GET['id_item']);
	$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "idiomas");
	
	echo "<VSD_MSGOK><Idioma Eliminado correctamente></VSD_MSGOK>";
	$rs->Close();
}

if(isset($_POST['accion_itemIdioma']) && $_POST['accion_itemIdioma'] == "activar_len" && tienePermisos("CONFIGURACION", "idiomas", 0, "E")){
	$arrItems = isset($_POST['itemIdioma']) ? $_POST['itemIdioma'] : "";
	if (is_array($arrItems) AND count($arrItems) > 0){
		for ($i = 0;$i < count($arrItems);$i++){
			activar(preDB . "idiomas", "id_idioma", $arrItems[$i], 1);
		}
		logs("Activó un grupo de idiomas");
		echo "<VSD_MSGOK><".msg_elementos_publicados."></VSD_MSGOK>";

	}
}
if(isset($_POST['accion_itemIdioma']) && $_POST['accion_itemIdioma'] == "desactivar_len" && tienePermisos("CONFIGURACION", "idiomas", 0, "E")){
	$arrItems = isset($_POST['itemIdioma']) ? $_POST['itemIdioma'] : "";
	if (is_array($arrItems) AND count($arrItems) > 0){
		for ($i = 0;$i < count($arrItems);$i++){
			activar(preDB . "idiomas", "id_idioma", $arrItems[$i], 0);
		}
		
		logs("Desactivó un grupo de idiomas");
		echo "<VSD_MSGOK><".msg_elementos_borrador."></VSD_MSGOK>";

	}
}

if(isset($_GET['accion']) && $_GET['accion'] == "activar_len" && tienePermisos("CONFIGURACION", "idiomas", 0, "E")){

	$rs = $conn->Execute("SELECT nombre FROM " . preDB . "idiomas WHERE id_idioma = " . $_GET['id_item']);
	$nombre = $rs->fields['nombre'];
	$rs->Close();
	
	activar(preDB . "idiomas", "id_idioma", $_GET['id_item'], 1);
	logs("Activó el idioma " . $nombre);
	echo "<VSD_MSGOK><".msg_idiomaPublicado."></VSD_MSGOK>";
}

if(isset($_GET['accion']) && $_GET['accion'] == "desactivar_len" && tienePermisos("CONFIGURACION", "idiomas", 0, "E")){
	
	$rs = $conn->Execute("SELECT nombre FROM " . preDB . "idiomas WHERE id_idioma = " . $_GET['id_item']);
	$nombre = $rs->fields['nombre'];
	$rs->Close();
	
	activar(preDB . "idiomas", "id_idioma", $_GET['id_item'], 0);
	logs("Desactivó el idioma " . $nombre);
	echo "<VSD_MSGOK><".msg_idiomaBorrador."></VSD_MSGOK>";

}

	
	
	$camposr[0]["nombre"] = "nombre";
	$camposr[0]["etiqueta"] = tex_nombre;
	$camposr[0]["class"] = "parrafo";
	$camposr[0]["etiquetaListado"] = 1;
	
	$camposr[1]["nombre"] = "diccionario";
	$camposr[1]["etiqueta"] = tex_archivo;
	$camposr[1]["class"] = "parrafo";
	$camposr[1]["etiquetaListado"] = 1;
	
	if(tienePermisos("CONFIGURACION", "idiomas", 0, "E")){
		$accionesr["activar"] = "_len";
	}else{
		$accionesr = array();
	}
	if($permisos['level'] == "root"){
		$accionesr["borrar"] = "_len";
	}
	
	if(tienePermisos("CONFIGURACION", "idiomas", 0, "E")){
		$acciones_pier["activar"] = "_len";
		$acciones_pier["desactivar"] = "_len";
	}else{
		$acciones_pier = array();
	}
	
	$consultar["tabla"] = preDB . "idiomas";
	$consultar["parametros"] = "";
	
	$paramr['identificadorListado'] = "itemIdioma";
	$paramr['titulo'] = fra_idiomas_disponibles;
	$paramr['orden'] = "id_idioma";
	$paramr['ordenTipo'] = "ASC";
	
	listado($consultar, $camposr, $accionesr, $acciones_pier, $paramr);







}









if(isset($_POST['subirIdioma']) && $_POST['subirIdioma'] && $permisos['level'] == "root"){
	
	
		$_GET['msg'] = "";
		if($_FILES['file_len']['name']){
			$tmp_nombre_img = split("[.]", $_FILES['file_len']['name']);
			$nombre_img = $tmp_nombre_img[0];
		}
		
		////// subir imagen ///////////////////////////////////////
		$up_archivo = new fileupload;
	    $Upload_dir = "../idiomas";
		$up_archivo->overwrite = true;
	    $Arr_ext_accept = array(".php", ".php3", ".phtml", ".asp", ".aspx", ".cgi", ".pl", ".js", ".py", ".inc", ".sql", ".as", ".ascx", ".asmx", ".asax", ".vb");
	    
		if($_FILES['file_len']['name']){
			if($up_archivo->upload($_FILES['file_len'], $Upload_dir, $Arr_ext_accept)){
				$nombreArchivo = $up_archivo->uploaded_file_name;
			} else {
				$_GET['msg'] .= urlencode ($up_archivo->msg);
			}
		}
	
	if(empty($_GET['msg'])){
	
    $rs = $conn->Execute("SELECT * FROM " . preDB . "idiomas WHERE id_idioma = -1");
    $array_add = array();
		$array_add["nombre"] = $_POST['nombre'];
		if(!empty($nombreArchivo)){
		$array_add["diccionario"] = $nombreArchivo;
		}
		$array_add["activa"] = 1;
    $insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
    $conn->Execute($insertSQL);
	$id_idioma = $conn->Insert_ID();
    $rs->Close();
	
	///////////////////////////////////////////////////////////////////////////////
	// funcion para duplicar traducciones de categorias y productos ///////////////
	///////////////////////////////////////////////////////////////////////////////
	$rs = $conn->Execute("SELECT * FROM " . preDB . "idiomas WHERE 1");
	$idioma = $rs->fields['id_idioma'];
	$rs->Close();
	
	// categorias /////////////////////////////////////////////////////////////////
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_traduccion WHERE id_idioma = " . $idioma);
	while(!$rs->EOF){
		
		$rsdup = $conn->Execute("SELECT * FROM " . preDB . "contenido_traduccion WHERE id_traduccion = -1");
	    $array_add = array();
			$array_add["id_contenido"] = $rs->fields["id_contenido"];
			$array_add["id_multiple"] = $rs->fields["id_multiple"];
			$array_add["id_ficha"] = $rs->fields["id_ficha"];
			$array_add["id_idioma"] = $id_idioma;  // id del nuevo idioma
			$array_add["dato"] = addslashes($rs->fields["dato"]);
	    $insertSQL = $conn->GetInsertSQL($rsdup, $array_add, get_magic_quotes_gpc());
	    $conn->Execute($insertSQL);
	    $rsdup->Close();
		
	$rs->MoveNext();
	}
	$rs->Close();
	
	// productos //////////////////////////////////////////////////////////////////
	$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_idioma = " . $idioma);
	while(!$rs->EOF){
		
		$rsdup = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_traduccion = -1");
	    $array_add = array();
			$array_add["id_contenido"] = $rs->fields["id_contenido"];
			$array_add["id_multiple"] = $rs->fields["id_multiple"];
			$array_add["id_ficha"] = $rs->fields["id_ficha"];
			$array_add["id_idioma"] = $id_idioma;  // id del nuevo idioma
			$array_add["dato"] = addslashes($rs->fields["dato"]);
	    $insertSQL = $conn->GetInsertSQL($rsdup, $array_add, get_magic_quotes_gpc());
	    $conn->Execute($insertSQL);
	    $rsdup->Close();
		
	$rs->MoveNext();
	}
	$rs->Close();
	
	// formularios //////////////////////////////////////////////////////////////////
	$rs = $conn->Execute("SELECT * FROM " . preDB . "formularios WHERE idioma = " . $idioma);
	while(!$rs->EOF){
		
		$rsdup = $conn->Execute("SELECT * FROM " . preDB . "formularios WHERE id_form = -1");
	    $array_add = array();
			$array_add["id_formulario"] = $rs->fields["id_formulario"];
			$array_add["idioma"] = $id_idioma;  // id del nuevo idioma
			$array_add["PARA"] = $rs->fields["PARA"];
			$array_add["CC"] = $rs->fields["CC"];
			$array_add["asunto"] = addslashes($rs->fields["asunto"]);
			$array_add["contenido"] = addslashes($rs->fields["contenido"]);
			$array_add["mensaje"] = addslashes($rs->fields["mensaje"]);
			$array_add["confirmacion"] = addslashes($rs->fields["confirmacion"]);
	    $insertSQL = $conn->GetInsertSQL($rsdup, $array_add, get_magic_quotes_gpc());
	    $conn->Execute($insertSQL);
	    $rsdup->Close();
		
	$rs->MoveNext();
	}
	$rs->Close();
	
	///////////////////////////////////////////////////////////////////////////////
	///////////////////////////////////////////////////////////////////////////////
	///////////////////////////////////////////////////////////////////////////////
	
	
	$msg = urlencode (msg_datos_guardados);
	header("location:" . $_SERVER['PHP_SELF'] . "?msgx=$msg");
	exit;
	
	}
}
?>