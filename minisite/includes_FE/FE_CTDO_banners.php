<?php

function FE_banners($id_cat = 0, $formato = "", $paging = 1){

	global $conn;
	
	//////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////
	//$param['columnas'] = 1;
	$param['paginado'] = $paging;
	
	$skin["paginaDeContenido"]	=	"productos.php";
	//////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////
	
	$id_cat = !empty($id_cat) ? $id_cat : 0;
	$idioma = $_SESSION['sess_id_traduccion'];
	
	//$varfmt = split("x", $formato);
	//$varFormatoCompuesta = $varfmt[0] . " x " . $varfmt[1] . " px.";
	$varFormatoCompuesta = $formato;
	
	$QUERYBanners = "";
	if(isset($_GET['bannervisto'])){
	//print_r($_GET['bannervisto']);
	reset($_GET['bannervisto']);
	while(list($id_banner, $valor) = each($_GET['bannervisto'])){
		if(!empty($valor)){
			$QUERYBanners .= " AND " . preDB . "contenido_banners.id_banner <> " . $id_banner;
		}
	}
	}
	
	if(!empty($id_cat)){
		$rs = $conn->Execute("SELECT * FROM " . preDB . "asignacion, " . preDB . "contenido_banners WHERE " . preDB . "contenido_banners.activa = 1 AND " . preDB . "asignacion.id_obj = " . preDB . "contenido_banners.id_banner AND " . preDB . "asignacion.tipo = 'BNNR' AND " . preDB . "contenido_banners.idioma = " . $idioma . " AND " . preDB . "asignacion.id_cat = " . $id_cat . " AND " . preDB . "contenido_banners.formato = '" . $varFormatoCompuesta . "' ".$QUERYBanners." ORDER BY RAND() LIMIT 0," . $param['paginado']);
	}else{
		//$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_banners WHERE " . preDB . "contenido_banners.activa = 1 AND " . preDB . "contenido_banners.idioma = " . $idioma . " AND " . preDB . "contenido_banners.formato = '" . $varFormatoCompuesta . "' ".$QUERYBanners." ORDER BY RAND() LIMIT 0," . $param['paginado']);
		$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_banners WHERE id_banner = 0");
	}
	
	if($rs->RecordCount() > 0){ // si hay registros
	
	
	 while(!$rs->EOF){
	 
	 $_GET['bannervisto'][$rs->fields['id_banner']] = 1;

	
	
	if(!empty($rs->fields['link'])){
		$prefijo = "";
		if (!eregi("http://",$rs->fields['link'])){
			$prefijo = "http://";
		}
		$target = "";
		if(!empty($rs->fields['target'])){
			$target = " target=\"" . $rs->fields['target'] . "\"";
		}
		echo "<a href=\"".$prefijo.$rs->fields['link']."\"".$target.">";
	}
	
	
	
	//////////////////////////////////
	$paramTagImg = array();
	
	$fmt = @getimagesize("../contenido/banners/" . $rs->fields['archivo']);
	
	$paramTagImg['src'] = "../contenido/banners/" . $rs->fields['archivo'];
	$paramTagImg['width'] = $fmt[0];
	$paramTagImg['height'] = $fmt[1];
	$paramTagImg['alt'] = $rs->fields['nombre'];
	
	echo tagIMG($paramTagImg);
	
	
	
	if(!empty($rs->fields['link'])){
		echo "</a>";
	}
	
	/*
	
	 
	$ext = split("[.]", $rs->fields['archivo']);
	
	$fmt = @getimagesize("../contenido/banners/" . $rs->fields['archivo']);
	//$fmt = split("x", $rs->fields['formato']);
	if($ext[1] == "swf"){ /// si flash
	 
	 
	 
	 
	 
?><object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=6,0,29,0" width="<?php echo $fmt[0] ?>" height="<?php echo $fmt[1] ?>">
  <param name="movie" value="../contenido/banners/<?php echo $rs->fields['archivo'] ?>">
  <param name="quality" value="high">
  <embed src="../contenido/banners/<?php echo $rs->fields['archivo'] ?>" quality="high" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" width="<?php echo $fmt[0] ?>" height="<?php echo $fmt[1] ?>"></embed>
  </object><?php
	
	}else{ /// fin si flash
	
	if(!empty($rs->fields['link'])){
		$prefijo = "";
		if (!eregi("http://",$rs->fields['link'])){
			$prefijo = "http://";
		}
		echo "<a href=\"".$prefijo.$rs->fields['link']."\">";
	}
	
	?><img src="../contenido/banners/<?php echo $rs->fields['archivo'] ?>" border="0" alt="<?php echo $rs->fields['nombre']; ?>" /><?php
	
	if(!empty($rs->fields['link'])){
		echo "</a>";
	}
	
	} ///// fin para el resto de banners
	
	
	
	*/
	
	
	$rs->MoveNext();
	}
	
	
	}else if($formato == 0){ // fin si hay registros
	
	?>
<!--[if IE]><div style="margin-bottom:-4px;"><![endif]--><img src="../images/bannerppal.jpg" width="702" height="228" border="0"><!--[if IE]></div><![endif]-->
<?php
	
	}
	$rs->Close();

}
?>