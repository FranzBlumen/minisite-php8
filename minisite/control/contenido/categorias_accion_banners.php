<?
if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "listBanners") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "listBanners")){
	
if(!empty($_POST['tipoList'])){
	
	$id_grupo = $_POST['id_grupo'];
	$id_tipo = $_POST['id_tipo'];
	$id_cat = $_POST['id_cat'];
	$id_traduccion = $_POST['id_traduccion'];
	$query_formatoBanner = $_POST['query_formatoBanner'];
	
}else{
	
	$id_grupo = $_GET['id_grupo'];
	$id_tipo = $_GET['id_tipo'];
	$id_cat = $_GET['id_cat'];
	$id_traduccion = $_GET['id_traduccion'];
	$query_formatoBanner = $_GET['query_formatoBanner'];
	
}
	

if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && (isset($_GET['accion']) && ($_GET['accion'] == "borrar_banner" || $_GET['accion'] == "borrar_bannerActual")))
{
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_banners WHERE id_banner = " . $_GET['id_item']);
	$nombreBanner = $rs->fields['nombre'];
	
	if($_GET['accion'] == "borrar_banner"){
	
		$down_borrar = "../contenido/banners/" . $rs->fields['archivo'];
		@unlink($down_borrar);
		$rs->Close();
				
		borrar(preDB . "contenido_banners", "id_banner", $_GET['id_item']);
		$rs = $conn->Execute("DELETE FROM " . preDB . "asignacion WHERE id_obj = " . $_GET['id_item'] . " AND tipo = 'BNNR'");
		$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "asignacion");
		
		logs("Eliminó Banners: " . $nombreBanner);
	
	}else if($_GET['accion'] == "borrar_bannerActual"){
		
		$rsc = $conn->Execute("SELECT dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . $id_cat);
		$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
		$nombrecat = $arrDatos[0];
		$rsc->Close();
		
		$rs = $conn->Execute("DELETE FROM " . preDB . "asignacion WHERE id_obj = " . $_GET['id_item'] . " AND id_cat = " . $id_cat . " AND tipo = 'BNNR'");
		$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "asignacion");
		
		logs("Desvinculó Banners: " . $nombreBanner . " de Hoja de contenido: " . $nombrecat);
		
	}
	
	echo "<VSD_MSGOK><".msg_bannerEliminado."></VSD_MSGOK>";
	
	if(isset($_GET['accion']) && $_GET['accion'] == "borrar_banner"){
			
		echo "<VSD_ACCION><action_itemBannerActual></VSD_ACCION>";
			
	}
	
}

// borrar banners del listado
if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && ((isset($_POST['accion_itemBanner']) && $_POST['accion_itemBanner'] == "borrar_banner") || (isset($_POST['accion_itemBannerActual']) && $_POST['accion_itemBannerActual'] == "borrar_bannerActual")))
{
	if(isset($_POST['itemBanner'])){
		$arrItems = (isset($_POST['itemBanner'])) ? $_POST['itemBanner'] : NULL;
	}else if(isset($_POST['itemBannerActual'])){
		$arrItems = (isset($_POST['itemBannerActual'])) ? $_POST['itemBannerActual'] : NULL;
	}
	if (isset($arrItems) AND is_array($arrItems) AND count($arrItems) > 0){
		for ($i = 0;$i < count($arrItems);$i++){
		
			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_banners WHERE id_banner = " . $arrItems[$i]);
			$nombreBanner = $rs->fields['nombre'];
			
			if($_POST['accion_itemBanner'] == "borrar_banner"){
			
				$bnnr_borrar = "../contenido/banners/" . $rs->fields['archivo'];
				@unlink($bnnr_borrar);
				$rs->Close();
				
				borrar(preDB . "contenido_banners", "id_banner", $arrItems[$i]);
				$rs = $conn->Execute("DELETE FROM " . preDB . "asignacion WHERE id_obj = " . $arrItems[$i] . " AND tipo = 'BNNR'");
				$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "asignacion");
				
				logs("Eliminó Banners: " . $nombreBanner);
			
			}else if($_POST['accion_itemBannerActual'] == "borrar_bannerActual"){
				
				$rsc = $conn->Execute("SELECT dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . $id_cat);
				$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
				$nombrecat = $arrDatos[0];
				$rsc->Close();
				
				$rs = $conn->Execute("DELETE FROM " . preDB . "asignacion WHERE id_obj = " . $arrItems[$i] . " AND id_cat = " . $id_cat . " AND tipo = 'BNNR'");
				$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "asignacion");
				
				logs("Desvinculó Banners: " . $nombreBanner . " de Hoja de contenido: " . $nombrecat);
				
			}
			
		}

		echo "<VSD_MSGOK><".msg_elementos_eliminados."></VSD_MSGOK>";
		
		if(isset($_POST['accion_itemBanner']) && $_POST['accion_itemBanner'] == "borrar_banner"){
			
			echo "<VSD_ACCION><action_itemBannerActual></VSD_ACCION>";
			
		}
		
	}
}

// activar / desactivar banner
if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && (isset($_GET['accion']) && ($_GET['accion'] == "activar_banner" || $_GET['accion'] == "activar_bannerActual"))){
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_banners WHERE id_banner = " . (int) $_GET['id_item']);
	$nombreBanner = $rs->fields['nombre'];
	$rs->Close();
	
	activar(preDB . "contenido_banners", "id_banner", $_GET['id_item'], 1);
	
	logs("Activó Banners: " . $nombreBanner);
	
	echo "<VSD_MSGOK><".msg_bannerPublicado."></VSD_MSGOK>";
	
}

if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && (isset($_GET['accion']) && ($_GET['accion'] == "desactivar_banner" || $_GET['accion'] == "desactivar_bannerActual"))){
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_banners WHERE id_banner = " . (int) $_GET['id_item']);
	$nombreBanner = $rs->fields['nombre'];
	$rs->Close();
	
	activar(preDB . "contenido_banners", "id_banner", $_GET['id_item'], 0);
	
	logs("Desactivó Banners: " . $nombreBanner);
	
	echo "<VSD_MSGOK><".msg_bannerBorrador."></VSD_MSGOK>";
	
}

// activar / desactivar banners del listado
if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && ((isset($_POST['accion_itemBanner']) && $_POST['accion_itemBanner'] == "activar_banner") || (isset($_POST['accion_itemBannerActual']) && $_POST['accion_itemBannerActual'] == "activar_bannerActual"))){
	if(isset($_POST['itemBanner'])){
		$arrItems = (isset($_POST['itemBanner'])) ? $_POST['itemBanner'] : NULL;
	}else if(isset($_POST['itemBannerActual'])){
		$arrItems = (isset($_POST['itemBannerActual'])) ? $_POST['itemBannerActual'] : NULL;
	}
	if (isset($arrItems) AND is_array($arrItems) AND count($arrItems) > 0){
		for ($i = 0;$i < count($arrItems);$i++){
			
			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_banners WHERE id_banner = " . $arrItems[$i]);
			$nombreBanner = $rs->fields['nombre'];
			$rs->Close();
			
			activar(preDB . "contenido_banners", "id_banner", $arrItems[$i], 1);
			
			logs("Activó Banners: " . $nombreBanner);
			
		}
		
		echo "<VSD_MSGOK><".msg_elementos_publicados."></VSD_MSGOK>";
		
	}else{
		unset($_GET['msg']);
		unset($_GET['msgx']);
		$_GET['solapa'] = "banners";
	}
}

if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && ((isset($_POST['accion_itemBanner']) && $_POST['accion_itemBanner'] == "desactivar_banner") || (isset($_POST['accion_itemBannerActual']) && $_POST['accion_itemBannerActual'] == "desactivar_bannerActual"))){

	if(isset($_POST['itemBanner'])){
		$arrItems = (isset($_POST['itemBanner'])) ? $_POST['itemBanner'] : NULL;
	}else if(isset($_POST['itemBannerActual'])){
		$arrItems = (isset($_POST['itemBannerActual'])) ? $_POST['itemBannerActual'] : NULL;
	}
	if (isset($arrItems) AND is_array($arrItems) AND count($arrItems) > 0){
		for ($i = 0;$i < count($arrItems);$i++){
			
			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_banners WHERE id_banner = " . $arrItems[$i]);
			$nombreBanner = $rs->fields['nombre'];
			$rs->Close();
			
			activar(preDB . "contenido_banners", "id_banner", $arrItems[$i], 0);
			
			logs("Activó Banners: " . $nombreBanner);
			
		}

		echo "<VSD_MSGOK><".msg_elementos_borrador."></VSD_MSGOK>";
		
	}
}


	
	
	
	$camposb = $accionesb = $acciones_pieb = $consultab = $paramb = NULL;
	
	$camposb[0]["nombre"] = "nombre";
	$camposb[0]["etiqueta"] = tex_nombre;
	$camposb[0]["class"] = "link";
	$camposb[0]["url"] = "contenido.php?accion=editar_banner";
	$camposb[0]["etiquetaListado"] = 1;
	
	$camposb[1]["nombre"] = "link";
	$camposb[1]["etiqueta"] = tex_url;
	
	$camposb[2]["nombre"] = "target";
	$camposb[2]["etiqueta"] = tex_target;
		
	$camposb[3]["nombre"] = "formato";
	$camposb[3]["etiqueta"] = tex_tamano;
	$camposb[3]["class"] = "etiquetas";
	$camposb[3]["etiquetaListado"] = 1;
	
	$camposb[4]["nombre"] = "archivo";
	$camposb[4]["etiqueta"] = tex_archivo;
	
	$camposb[5]["nombre"] = "fecha_modificacion";
	$camposb[5]["etiqueta"] = tex_modificado;
	$camposb[5]["class"] = "parrafo";
	$camposb[5]["tipo"] = "date";
	$camposb[5]["etiquetaListado"] = 1;
	
	if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E")){
	$accionesb["editar"] = "contenido.php?accion=editar_banner";
	$accionesb["activar"] = "_banner";
	$accionesb["borrar"] = "_banner";
	
	$acciones_pieb["borrar"] = "_banner";
	$acciones_pieb["activar"] = "_banner";
	$acciones_pieb["desactivar"] = "_banner";
	}else{
		$accionesb = array();
		$acciones_pieb = array();
	}
	
	/*$consultab["tabla"] = preDB . "contenido_banners";
	if(!empty($query_formatoBanner)){
		$consultab["parametros"] = stripslashes($query_formatoBanner) . " AND idioma = " . $id_traduccion;
	}else{
		$consultab["parametros"] = "idioma = " . $id_traduccion;
	}*/
	
	$arrayOrigen = array();
	if(!empty($query_formatoBanner)){
		$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_banners WHERE " . stripslashes($query_formatoBanner) . " AND idioma = " . $id_traduccion);
	}else{
		$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_banners WHERE idioma = " . $id_traduccion);
	}
	if($rs->RecordCount() > 0){
		$ca = 0;
		while(!$rs->EOF){
			
			$arrayOrigen[$ca]['id_banner'] = $rs->fields['id_banner'];
			$arrayOrigen[$ca]['activa'] = $rs->fields['activa'];
			
			$arrayOrigen[$ca]['nombre'] = $rs->fields['nombre'];
			$arrayOrigen[$ca]['link'] = $rs->fields['link'];
			$arrayOrigen[$ca]['target'] = $rs->fields['target'];
			$arrayOrigen[$ca]['formato'] = $modulos['CONTENIDO']['grupo'][$id_tipo]['banners'][$rs->fields['formato']];
			$arrayOrigen[$ca]['archivo'] = $rs->fields['archivo'];
			$arrayOrigen[$ca]['fecha_modificacion'] = $rs->fields['fecha_modificacion'];
			
		
		$ca++;
		$rs->MoveNext();
		}
		
	}
	$rs->Close();
	$consultab["arrayOrigen"] = $arrayOrigen;
	
	
	$paramb['identificadorListado'] = "itemBanner";
	$paramb['identificadorSolapa'] = "banners";
	$paramb['titulo'] = fra_banners_disponibles;
	
	listado($consultab, $camposb, $accionesb, $acciones_pieb, $paramb);
	
	


/////////////// BANNERS ACTUAL
///////////////////////////////////////////////////
///////////////////////////////////////////////////
}else if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "listBannersActual") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "listBannersActual")){
	
if(!empty($_POST['tipoList'])){
	
	$id_grupo = $_POST['id_grupo'];
	$id_tipo = $_POST['id_tipo'];
	$id_cat = $_POST['id_cat'];
	$id_traduccion = $_POST['id_traduccion'];
	
}else{
	
	$id_grupo = $_GET['id_grupo'];
	$id_tipo = $_GET['id_tipo'];
	$id_cat = $_GET['id_cat'];
	$id_traduccion = $_GET['id_traduccion'];
	
}
	
	

if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && (isset($_GET['accion']) && ($_GET['accion'] == "borrar_banner" || $_GET['accion'] == "borrar_bannerActual")))
{
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_banners WHERE id_banner = " . $_GET['id_item']);
	$nombreBanner = $rs->fields['nombre'];
	
	if($_GET['accion'] == "borrar_banner"){
	
		$down_borrar = "../contenido/banners/" . $rs->fields['archivo'];
		@unlink($down_borrar);
		$rs->Close();
				
		borrar(preDB . "contenido_banners", "id_banner", $_GET['id_item']);
		$rs = $conn->Execute("DELETE FROM " . preDB . "asignacion WHERE id_obj = " . $_GET['id_item'] . " AND tipo = 'BNNR'");
		$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "asignacion");
		
		logs("Eliminó Banners: " . $nombreBanner);
		
	
	}else if($_GET['accion'] == "borrar_bannerActual"){
		
		$rsc = $conn->Execute("SELECT dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . $id_cat);
		$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
		$nombrecat = $arrDatos[0];
		$rsc->Close();
		
		$rs = $conn->Execute("DELETE FROM " . preDB . "asignacion WHERE id_obj = " . $_GET['id_item'] . " AND id_cat = " . $id_cat . " AND tipo = 'BNNR'");
		$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "asignacion");
		
		logs("Desvinculó Banners: " . $nombreBanner . " de Hoja de contenido: " . $nombrecat);
		
	}
	
	echo "<VSD_MSGOK><".msg_bannerEliminado."></VSD_MSGOK>";
	
	if(isset($_GET['accion']) && $_GET['accion'] == "borrar_banner"){
			
		echo "<VSD_ACCION><action_itemBannerActual></VSD_ACCION>";
			
	}
	
}

// borrar banners del listado
if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && ((isset($_POST['accion_itemBanner']) && $_POST['accion_itemBanner'] == "borrar_banner") || (isset($_POST['accion_itemBannerActual']) && $_POST['accion_itemBannerActual'] == "borrar_bannerActual")))
{
	if(isset($_POST['itemBanner'])){
		$arrItems = (isset($_POST['itemBanner'])) ? $_POST['itemBanner'] : NULL;
	}else if(isset($_POST['itemBannerActual'])){
		$arrItems = (isset($_POST['itemBannerActual'])) ? $_POST['itemBannerActual'] : NULL;
	}
	if (isset($arrItems) AND is_array($arrItems) AND count($arrItems) > 0){
		for ($i = 0;$i < count($arrItems);$i++){
		
			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_banners WHERE id_banner = " . $arrItems[$i]);
			$nombreBanner = $rs->fields['nombre'];
			
			if($_POST['accion_itemBanner'] == "borrar_banner"){
			
				$bnnr_borrar = "../contenido/banners/" . $rs->fields['archivo'];
				@unlink($bnnr_borrar);
				$rs->Close();
				
				borrar(preDB . "contenido_banners", "id_banner", $arrItems[$i]);
				$rs = $conn->Execute("DELETE FROM " . preDB . "asignacion WHERE id_obj = " . $arrItems[$i] . " AND tipo = 'BNNR'");
				$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "asignacion");
				
				logs("Eliminó Banners: " . $nombreBanner);				
			
			}else if($_POST['accion_itemBannerActual'] == "borrar_bannerActual"){
				
				$rsc = $conn->Execute("SELECT dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . $id_cat);
				$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
				$nombrecat = $arrDatos[0];
				$rsc->Close();
				
				$rs = $conn->Execute("DELETE FROM " . preDB . "asignacion WHERE id_obj = " . $arrItems[$i] . " AND id_cat = " . $id_cat . " AND tipo = 'BNNR'");
				$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "asignacion");
				
				logs("Desvinculó Banners: " . $nombreBanner . " de Hoja de contenido: " . $nombrecat);
				
			}
			
		}

		echo "<VSD_MSGOK><".msg_elementos_eliminados."></VSD_MSGOK>";
		
		if(isset($_POST['accion_itemBanner']) && $_POST['accion_itemBanner'] == "borrar_banner"){
			
			echo "<VSD_ACCION><action_itemBannerActual></VSD_ACCION>";
			
		}
		
	}
}

// activar / desactivar banner
if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && (isset($_GET['accion']) && ($_GET['accion'] == "activar_banner" || $_GET['accion'] == "activar_bannerActual"))){
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_banners WHERE id_banner = " . (int) $_GET['id_item']);
	$nombreBanner = $rs->fields['nombre'];
	$rs->Close();
	
	activar(preDB . "contenido_banners", "id_banner", $_GET['id_item'], 1);
	
	logs("Activó Banners: " . $nombreBanner);
	
	echo "<VSD_MSGOK><".msg_bannerPublicado."></VSD_MSGOK>";
	
}

if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && (isset($_GET['accion']) && ($_GET['accion'] == "desactivar_banner" || $_GET['accion'] == "desactivar_bannerActual"))){
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_banners WHERE id_banner = " . (int) $_GET['id_item']);
	$nombreBanner = $rs->fields['nombre'];
	$rs->Close();
	
	activar(preDB . "contenido_banners", "id_banner", $_GET['id_item'], 0);
	
	logs("Desactivó Banners: " . $nombreBanner);
	
	echo "<VSD_MSGOK><".msg_bannerBorrador."></VSD_MSGOK>";
	
}

// activar / desactivar banners del listado
if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && ((isset($_POST['accion_itemBanner']) && $_POST['accion_itemBanner'] == "activar_banner") || (isset($_POST['accion_itemBannerActual']) && $_POST['accion_itemBannerActual'] == "activar_bannerActual"))){
	if(isset($_POST['itemBanner'])){
		$arrItems = (isset($_POST['itemBanner'])) ? $_POST['itemBanner'] : NULL;
	}else if(isset($_POST['itemBannerActual'])){
		$arrItems = (isset($_POST['itemBannerActual'])) ? $_POST['itemBannerActual'] : NULL;
	}
	if (isset($arrItems) AND is_array($arrItems) AND count($arrItems) > 0){
		for ($i = 0;$i < count($arrItems);$i++){
			
			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_banners WHERE id_banner = " . $arrItems[$i]);
			$nombreBanner = $rs->fields['nombre'];
			$rs->Close();
			
			activar(preDB . "contenido_banners", "id_banner", $arrItems[$i], 1);
			
			logs("Activó Banners: " . $nombreBanner);
		}
		
		echo "<VSD_MSGOK><".msg_elementos_publicados."></VSD_MSGOK>";
		
	}else{
		unset($_GET['msg']);
		unset($_GET['msgx']);
		$_GET['solapa'] = "banners";
	}
}

if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && ((isset($_POST['accion_itemBanner']) && $_POST['accion_itemBanner'] == "desactivar_banner") || (isset($_POST['accion_itemBannerActual']) && $_POST['accion_itemBannerActual'] == "desactivar_bannerActual"))){

	if(isset($_POST['itemBanner'])){
		$arrItems = (isset($_POST['itemBanner'])) ? $_POST['itemBanner'] : NULL;
	}else if(isset($_POST['itemBannerActual'])){
		$arrItems = (isset($_POST['itemBannerActual'])) ? $_POST['itemBannerActual'] : NULL;
	}
	if (isset($arrItems) AND is_array($arrItems) AND count($arrItems) > 0){
		for ($i = 0;$i < count($arrItems);$i++){
			
			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_banners WHERE id_banner = " . $arrItems[$i]);
			$nombreBanner = $rs->fields['nombre'];
			$rs->Close();
			
			activar(preDB . "contenido_banners", "id_banner", $arrItems[$i], 0);
			
			logs("Desactivó Banners: " . $nombreBanner);
			
		}

		echo "<VSD_MSGOK><".msg_elementos_borrador."></VSD_MSGOK>";
		
	}
}


	
	
	
	$camposba = $accionesba = $acciones_pieba = $consultaba = $paramba = NULL;
	
	$camposba[0]["nombre"] = "nombre";
	$camposba[0]["etiqueta"] = tex_nombre;
	$camposba[0]["class"] = "parrafo";
	$camposba[0]["etiquetaListado"] = 1;
	
	$camposba[1]["nombre"] = "link";
	$camposba[1]["etiqueta"] = tex_url;
	
	$camposba[2]["nombre"] = "target";
	$camposba[2]["etiqueta"] = tex_target;
	
	$camposba[3]["nombre"] = "formato";
	$camposba[3]["etiqueta"] = tex_tamano;
	$camposba[3]["class"] = "etiquetas";
	$camposba[3]["etiquetaListado"] = 1;
	
	$camposba[4]["nombre"] = "archivo";
	$camposba[4]["etiqueta"] = tex_archivo;
	
	$camposba[5]["nombre"] = "fecha_modificacion";
	$camposba[5]["etiqueta"] = tex_modificado;
	$camposba[5]["class"] = "parrafo";
	$camposba[5]["tipo"] = "date";
	$camposba[5]["etiquetaListado"] = 1;
	
	if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E")){
	
	$accionesba["borrar"] = "_bannerActual";
	$acciones_pieba["borrar"] = "_bannerActual";
	
	}else{
		$accionesba = array();
		$acciones_pieba = array();
	}
	
	$arrayOrigen = array();
	$rsa = $conn->Execute("SELECT * FROM " . preDB . "asignacion," . preDB . "contenido_banners WHERE " . preDB . "asignacion.tipo = 'BNNR' AND " . preDB . "asignacion.id_obj = " . preDB . "contenido_banners.id_banner AND " . preDB . "asignacion.id_cat = " . $id_cat . " AND " . preDB . "contenido_banners.idioma = " . $id_traduccion);
	if($rsa->RecordCount() > 0){
		$ca = 0;
		while(!$rsa->EOF){
			
			$arrayOrigen[$ca]['id_banner'] = $rsa->fields['id_banner'];
			
			$arrayOrigen[$ca]['nombre'] = $rsa->fields['nombre'];
			$arrayOrigen[$ca]['link'] = $rsa->fields['link'];
			$arrayOrigen[$ca]['target'] = $rsa->fields['target'];
			$arrayOrigen[$ca]['formato'] = $modulos['CONTENIDO']['grupo'][$id_tipo]['banners'][$rsa->fields['formato']];
			$arrayOrigen[$ca]['archivo'] = $rsa->fields['archivo'];
			$arrayOrigen[$ca]['fecha_modificacion'] = $rsa->fields['fecha_modificacion'];
			
		
		$ca++;
		$rsa->MoveNext();
		}
		
	}
	$rsa->Close();
	$consultaba["arrayOrigen"] = $arrayOrigen;
	//$consultaba["tabla"] = preDB . "asignacion, " . preDB . "contenido_banners";
	//$consultaba["parametros"] = preDB . "asignacion.tipo = 'BNNR' AND " . preDB . "asignacion.id_obj = " . preDB . "contenido_banners.id_banner AND " . preDB . "asignacion.id_cat = " . $id_cat . " AND " . preDB . "contenido_banners.idioma = " . $id_traduccion;
	
	$paramba['identificadorListado'] = "itemBannerActual";
	$paramba['identificadorSolapa'] = "banners";
	$paramba['titulo'] = tex_banners;
	
	listado($consultaba, $camposba, $accionesba, $acciones_pieba, $paramba);
	
	
	





}















// publicar / editar banner
if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && ((isset($_POST['publicar_b']) && $_POST['publicar_b'] === "true") || (isset($_POST['borrador_b']) && $_POST['borrador_b'] === "true")))
{
	
	$nombreImagen = "";
	if(isset($_POST['accion_b']) && $_POST['accion_b'] == "alta_b"){
	if($_FILES['archivo_b']['name']){
		
		$tmp_nombre_img = split("[.]", $_FILES['archivo_b']['name']);
		$nombre_img = $tmp_nombre_img[0];

		////// subir imagen ///////////////////////////////////////
		
		$up_archivo = new fileupload;
	    $Upload_dir = "../contenido/banners";
	    //$Arr_ext_accept = array(".gif", ".jpg", ".jpeg",".png", ".swf");
		$Arr_ext_accept = array(".gif", ".jpg", ".jpeg",".png", ".swf", ".asf", ".asx", ".avi", ".mpeg", ".mpa", ".mpe", ".mov", ".mpg", ".wav", ".wmv", ".mov", ".mp3", ".mp4", ".qt", ".ra", ".ram", ".rm");
	    if($up_archivo->upload($_FILES['archivo_b'], $Upload_dir, $Arr_ext_accept)){
	        
			$nombreImagen = $up_archivo->uploaded_file_name;
			
		    $rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_banners WHERE id_banner = -1");
		    $array_add = array();
				$array_add["nombre"] = $_POST['nombre_b'];
				$array_add["idioma"] = $id_traduccion; //$_SESSION['sess_idioma'];
				$array_add["link"] = $_POST['link_b'];
				$array_add["target"] = $_POST['target_b'];
				$array_add["archivo"] = $nombreImagen;
				$array_add["formato"] = $_POST['formato_b'];
				$array_add["fecha_alta"] = date("Y-m-d");
				$array_add["fecha_modificacion"] = date("Y-m-d");
				if(isset($_POST['borrador_b']) && $_POST['borrador_b'] === "true"){
					$array_add["activa"] = 0;
				}else if(isset($_POST['publicar_b']) && $_POST['publicar_b'] === "true"){
					$array_add["activa"] = 1;
				}
		    $insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
		    $conn->Execute($insertSQL);
			$id_bann = $conn->Insert_ID();
		    $rs->Close();
			
			$magicq = (get_magic_quotes_gpc()) ? true : false;
		    $rs = $conn->Execute("SELECT * FROM " . preDB . "asignacion WHERE id_asignacion = -1");
		    $array_add = array();
		    	//$array_add["id_cat"] = 
				$array_add["id_cat"] = $id_cat;
				$array_add["id_obj"] = $id_bann;
				$array_add["tipo"] = "BNNR";
		    $insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
		    $conn->Execute($insertSQL);
		    $rs->Close();
			
			logs("Creó Banners: " . $_POST['nombre_b']);
			
			$msg = urlencode (msg_datos_guardados);
			header("location:" . $_SERVER['PHP_SELF'] . "?msgx=$msg&solapa=banners");
			exit;
	        
	    } else {
	        $_GET['msg'] = urlencode ($up_archivo->msg);
			$_GET['solapa'] = "banners";
			
	    }

		
	}else{
		
		$_GET['msg'] = urlencode (err_down_noArchivo);
		$_GET['solapa'] = "banners";
		
	}
	
	}else if(isset($_POST['accion_b']) && $_POST['accion_b'] == "editar_b"){
	
		$magicq = (get_magic_quotes_gpc()) ? true : false;
	    $rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_banners WHERE id_banner = " . $_POST['id_banner']);
	    if(!$rs->RecordCount() > 0){
			$rs->Close();
			header("location:contenido.php?modAccion=CTDO_HOJAS");
			exit;
		}
		
		if(isset($_FILES['archivo_b']) && $_FILES['archivo_b']['name']){
		

			$up_archivo = new fileupload;
			$Upload_dir = "../contenido/banners";
			//$Arr_ext_accept = array(".gif", ".jpg", ".jpeg",".png", ".swf");
			$Arr_ext_accept = array(".gif", ".mov", ".jpg", ".jpeg",".png", ".swf", ".asf", ".asx", ".avi", ".mpeg", ".mpa", ".mpe", ".mpg", ".wav", ".wmv", ".mov", ".mp3", ".mp4", ".qt", ".ra", ".ram", ".rm");
			if($up_archivo->upload($_FILES['archivo_b'], $Upload_dir, $Arr_ext_accept)){
	        
				$nombreImagen = $up_archivo->uploaded_file_name;
		
			} else {
		        $_GET['msg'] = urlencode ($up_archivo->msg);
				$_GET['solapa'] = "banners";
		    }
			
		}else if($rs->fields['archivo'] == "" || empty($rs->fields['archivo'])){ /// si no viene archivo
			
			$_GET['msg'] = urlencode (err_down_noArchivo);
			$_GET['solapa'] = "banners";
			
		}
		
		if(empty($_GET['msg'])){
		//if($_POST['borrador_b']){ /// si es guardar cambios
		$array_add = array();
			$array_add["nombre"] = $_POST['nombre_b'];
			$array_add["link"] = $_POST['link_b'];
			$array_add["target"] = $_POST['target_b'];
			if(!empty($nombreImagen)){
				$array_add["archivo"] = $nombreImagen;
			}
			$array_add["formato"] = $_POST['formato_b'];
			$array_add["fecha_modificacion"] = date("Y-m-d");
	    $insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
	    $conn->Execute($insertSQL);
		$rs->Close();
		
		if(isset($_POST['publicar_b']) && $_POST['publicar_b'] === "true"){ /////////// si es vincular
		
		$rs = $conn->Execute("SELECT * FROM " . preDB . "asignacion WHERE id_cat = " . $id_cat . " AND id_obj = " . $_POST['id_banner'] . " AND tipo = 'BNNR'");
		
	    if($rs->RecordCount() < 1){
			$rsb = $conn->Execute("SELECT * FROM " . preDB . "asignacion WHERE id_asignacion = -1");
			$array_add = array();
				$array_add["id_cat"] = $id_cat;
				$array_add["id_obj"] = $_POST['id_banner'];
				$array_add["tipo"] = "BNNR";
		    $insertSQL = $conn->GetInsertSQL($rsb, $array_add,get_magic_quotes_gpc());
		    $conn->Execute($insertSQL);
		    $rsb->Close();
		}
		$rs->Close();
		} ////////////////////////// fin si es vincular
		
		logs("Modificó Banners: " . $_POST['nombre_b']);
		
		$msg = urlencode (msg_datos_guardados);
		header("location:" . $_SERVER['PHP_SELF'] . "?msgx=$msg&solapa=banners");
		exit;
		} /// fin si msg esta vacio
		
	}
	
}

// carga de banner a editar / vincular
if((tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") || tienePermisos("CONTENIDO", "grupos", $id_grupo, "V")) && isset($_GET['accion']) && $_GET['accion'] == "editar_banner")
{
	
	$id_bnnr = $_GET['id_banner'];
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_banners WHERE id_banner = " . $id_bnnr);
	if(!$rs->RecordCount() > 0){
		$rs->Close();
		header("location:contenido.php?modAccion=CTDO_HOJAS");
		exit;
	}
	$_POST['nombre_b'] = $rs->fields['nombre'];
	$_POST['link_b'] = $rs->fields['link'];
	$_POST['target_b'] = $rs->fields['target'];
	$_POST['archivo_b'] = $rs->fields['archivo'];
	$_POST['formato_b'] = $rs->fields['formato'];
	
	$_POST['id_banner'] = $id_bnnr;
	$_GET['solapa'] = "banners";
	$rs->Close();
	
}

// borrar imagen de banner
if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && isset($_GET['accion']) && $_GET['accion'] == "borrarimgBanner")
{
	
	$magicq = (get_magic_quotes_gpc()) ? true : false;
    $rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_banners WHERE id_banner = " . $_GET['id_banner']);
    if(!$rs->RecordCount() > 0){
		$rs->Close();
		header("location:contenido.php?modAccion=CTDO_HOJAS");
		exit;
	}   
    $img_borrar = "../contenido/banners/" . $rs->fields['archivo'];
	@unlink($img_borrar);
	
	logs("Eliminó imagen de Banners: " . $rs->fields['nombre']);
	
    $array_add = array();
        $array_add["archivo"] = "";
    $insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
    $conn->Execute($insertSQL);
    $rs->Close();
	
	$msg = urlencode (msg_archivoEliminado);
   	header("location:" . $_SERVER['PHP_SELF'] . "?msgx=$msg&accion=editar_banner&id_banner=" . $_GET['id_banner']);
   	exit;	
}





// borrar banner

?>