<?php
//$obj = new objetos($id_prod);


	///////////////////////////////////////////////////////////
	///////////////////////////////////////////////////////////
	$cate = "";
	if(!empty($id_cat)){
		$cate = "&id_cat=" . $id_cat;
		if(!empty($_GET['mover'])){
			$cate .= "&mover=" . $_GET['mover'];
		}
	}
	
	if(!empty($objetos[$fields['tipoObj']]['url'])){
		$linkHojaDetalle = $objetos[$fields['tipoObj']]['url'] . urlConcat($objetos[$fields['tipoObj']]['url']) . "id_prod=" . $id_prod . $cate;
	}else{
		$linkHojaDetalle = "productos.php?id_prod=" . $id_prod . $cate;
	}
	///////////////////////////////////////////////////////////
	///////////////////////////////////////////////////////////

	switch ($fields['tipoObj']){
	
	
	
	
	case 0:
	
	if(!isset($color_row) or $color_row=="1"){
		$color_row="0";
		$color_hexa="f4f5f7";
	}else{
		$color_row="1";
		$color_hexa="cbcbed";
	}
	
?><div align="left"><?php 

if(empty($param['idCampoOferta'])){ 

if(ereg("index.php", $_SERVER['PHP_SELF'])){
	
	?>
    <div style="display:block;float:left;width:200px;margin:5px;"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td height="30" class="copete_obj"><?php echo $fields['campo_0_4']; ?></td>
  </tr>
  <tr>
    <td class="parrafo_obj"><a href="<?php echo $linkHojaDetalle; ?>" style="color:#502368;font-size:12px;"><?php echo substr($fields['campo_0_0'],0,60); ?></a></td>
  </tr>
  <tr>
    <td class="parrafo" style="padding-bottom:5px;"><?php echo substr(strip_tags($fields['campo_0_3']),0,150); ?></td>
  </tr>
</table></div><?php
	
}else{

?><table width="100%" border="0" cellpadding="0" cellspacing="0" >
  <tr>
    <td style="border:solid 1px #999999"><table width="100%"  border="0" cellspacing="0" cellpadding="4" style="background-image:url(../images/fdo_noti_<?Php echo $color_row; ?>.jpg); background-repeat:repeat-x; background-color:#<?Php echo $color_hexa; ?>">
      <tr valign="top">
        <td width="160"><a href="<?php echo $linkHojaDetalle; ?>">
          <?php
	$imgnom=substr($fields['campo_0_2'],0,strrpos($fields['campo_0_2'],"."));
	$paramTagImg = array();
	if(is_file("../contenido/objetos/mini_144/" . $fields['campo_0_2'])){
		$paramTagImg['src'] = "../contenido/objetos/mini_144/" . $fields['campo_0_2'];
	}else if(is_file("../contenido/objetos/mini_video/" . $imgnom.".jpg")){
		$paramTagImg['src'] = "../contenido/objetos/mini_video/" .$imgnom.".jpg";
	}else{
		$paramTagImg['src'] = "../contenido/objetos/" . $fields['campo_0_2'];
		
		$size_img = @getimagesize($paramTagImg['src']);
		if($size_img[0] >= 144){
			$paramTagImg['width'] = 144;
		}
	}
	//$paramTagImg['height'] = 100;
	//$paramTagImg['align'] = "";
	$paramTagImg['vspace'] = 8;
	$paramTagImg['hspace'] = 8;
	$paramTagImg['alt'] = $fields['campo_0_0'];
  	$paramTagImg['style'] ="border-width:1px; border-color:#5b5a5f";
	
	$ext = split("[.]", $paramTagImg['src']);
	end($ext);
	$extension = strtolower(current($ext));
	if(strlen($extension) <= 4){
		if($extension != "jpg" && $extension != "jpeg" && $extension != "gif" && $extension != "png" && $extension != "swf"){
			$paramTagImg['src'] = "../control_images/iconos/icono32_avi.gif";
		}
	}
	
	
	
	echo tagIMG($paramTagImg);
	
	?>
        </a></td>
        <td style="padding-right:8px"><table width="100%"  border="0" cellspacing="0" cellpadding="0" style="padding-top:8px">
            <tr>
              <td><span class="parrafo_obj"><?php echo strip_tags($fields['campo_0_4']); ?></span><br />
                  <span class="titulo_obj"><a href="<?php echo $linkHojaDetalle; ?>"><?php echo $fields['campo_0_0']; ?></a></span></td>
            </tr>
            <tr>
              <td><p class="parrafo_obj"><?php echo strip_tags($fields['campo_0_1']); ?></p>
                  <span class="mas_info"><a href="<?php echo $linkHojaDetalle; ?>" class="mas_info"><strong>&lt;&lt;</strong> m&aacute;s informaci&oacute;n</a></span></td>
            </tr>
        </table></td>
      </tr>
    </table></td>
  </tr>
</table>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td style="background-image:url(../images/sep_noticias.jpg); background-repeat:repeat-x"><img src="../images/sep_noticias.jpg" width="1" height="4" /></td>
  </tr>
</table><?php 

}
}else{ 

?>
<table width="237"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td ><a href="<?php echo $linkHojaDetalle; ?>" class="fecha_trip_noticias"><?php echo $fields['campo_0_4']; ?></a></td>
  </tr>
  <tr>
    <td class="titulo_noticias"><a href="<?php echo $linkHojaDetalle; ?>" class="titulo_noticias"><?php echo $fields['campo_0_0']; ?></a></td>
  </tr>
  <tr>
    <td class="texto_noticias"><a href="<?php echo $linkHojaDetalle; ?>" class="texto_noticias"><?php echo $fields['campo_0_1']; ?></a></td>
  </tr>
  <tr>
    <td ><img height="2" src="../images/div_noticias_home.jpg" width="237" /> </td>
  </tr>
</table><?php 

} 

?></div><?php


	break;
	
	
	
	
	
	
	case 2:
	
	$cate = "";
	if(!empty($id_cat)){
		$cate = "&id_cat=" . $id_cat;
		/*if(!empty($_GET['mover'])){
			$cate .= "&mover=" . $_GET['mover'];
		}*/
	}
	
	if(!empty($objetos[$fields['tipoObj']]['url'])){
		$linkHojaDetalle = $objetos[$fields['tipoObj']]['url'] . urlConcat($objetos[$fields['tipoObj']]['url']) . "id_prod=" . $id_prod . $cate;
	}else{
		$linkHojaDetalle = "videos.php?id_prod=" . $id_prod . $cate;
	}
		//$linkHojaDetalle="videos.php"

if(empty($param['idCampoOferta'])){ 

?><div id="objetoListado"><table width="100%"  border="0" cellpadding="8" cellspacing="0">
  <tr valign="top">
    <td align="center"><a href="<?php echo $linkHojaDetalle; ?>" style="display:block;border:#D1D3D0 solid 1px;"><?php
	
	$paramTagImg = array();
	if(is_file("../contenido/objetos/mini_93/" . $fields['campo_0_1'])){
		$paramTagImg['src'] = "../contenido/objetos/mini_93/" .$fields['campo_0_1'];
	}else{
		$paramTagImg['src'] = "../contenido/objetos/" . $fields['campo_0_1'];
		
		$size_img = @getimagesize($paramTagImg['src']);
		if($size_img[0] >= 93){
			$paramTagImg['width'] = 93;
		}
	}
	//$paramTagImg['height'] = 100;
	//$paramTagImg['align'] = "";
	//$paramTagImg['vspace'] = 10;
	//$paramTagImg['hspace'] = 10;
	$paramTagImg['alt'] = $fields['campo_0_0'];
  	$paramTagImg['style'] ="border-width:1px; border-color:#5b5a5f";
	
	$ext = split("[.]", $paramTagImg['src']);
	end($ext);
	$extension = strtolower(current($ext));
	if(strlen($extension) <= 4){
		if($extension != "jpg" && $extension != "jpeg" && $extension != "gif" && $extension != "png" && $extension != "swf"){
			$paramTagImg['src'] = "../control_images/iconos/icono32_avi.gif";
		}
	}
	
	
	
	echo tagIMG($paramTagImg);
	
	?></a></td>
    </tr>
  <tr valign="top">
    <td align="left"><a href="<?php echo $linkHojaDetalle; ?>" class="titulo_pie_videos"><?php echo $fields['campo_0_0']; ?></a><div class="texto_pie_videos"><?php echo substr(strip_tags($fields['campo_0_1']),0,40); ?></div></td>
  </tr>
</table></div><?php 


}else{ 


?><table width="100%"  border="0" cellspacing="0" cellpadding="4">
  <tr valign="top">
    <td width="93"><a href="<?php echo $linkHojaDetalle; ?>" style="display:block;border:#D1D3D0 solid 1px;"><?php
	
	$paramTagImg = array();
	if(is_file("../contenido/objetos/mini_93/" . $fields['campo_0_1'])){
		$paramTagImg['src'] = "../contenido/objetos/mini_93/" .$fields['campo_0_1'];
	}else{
		$paramTagImg['src'] = "../contenido/objetos/" . $fields['campo_0_1'];
		
		$size_img = @getimagesize($paramTagImg['src']);
		if($size_img[0] >= 93){
			$paramTagImg['width'] = 93;
		}
	}
	//$paramTagImg['height'] = 68;
	//$paramTagImg['align'] = "";
	//$paramTagImg['vspace'] = 10;
	//$paramTagImg['hspace'] = 10;
	$paramTagImg['alt'] = $fields['campo_0_0'];
  	$paramTagImg['style'] ="border-width:1px; border-color:#5b5a5f";
	
	$ext = split("[.]", $paramTagImg['src']);
	end($ext);
	$extension = strtolower(current($ext));
	if(strlen($extension) <= 4){
		if($extension != "jpg" && $extension != "jpeg" && $extension != "gif" && $extension != "png" && $extension != "swf"){
			$paramTagImg['src'] = "../control_images/iconos/icono32_avi.gif";
		}
	}
	echo tagIMG($paramTagImg);
	
	?></a></td>
    <td><table width="100%"  border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td align="left"><a href="<?php echo $linkHojaDetalle; ?>" class="fecha_trip_noticias"><?php echo $fields['campo_0_0']; ?></a></td>
      </tr>
      <tr>
        <td align="left" class="texto_noticias"><?php echo substr(strip_tags($fields['campo_0_2']),0,70); ?></td>
      </tr>
	  <?php //if(isset($param['download']) && $param['download']==1){ ?>
	  <tr>
        <td align="left" class="texto_noticias"><a href="descargar.php?ruta=<? echo urlencode(base64_encode(basename($paramTagImg['src']))); ?>" class="fecha_trip_noticias">Descargar>></a></td>
      </tr>
	  <?php //} ?>
    </table></td>
  </tr>
  <tr valign="top">
    <td style="background:url(../images/div_videos_destacados.jpg) no-repeat;"><img src="../images/spacer.gif" width="1" height="1"></td>
    <td style="background:url(../images/div_videos_destacados.jpg) no-repeat;"><img src="../images/spacer.gif" width="1" height="1"></td>
  </tr>
</table>
<?Php 
} ?>

<?php

	break;
	
	
	
	
	
	
	
	
	
	case 1:
	
	if(!empty($param['compCampoOferta']) && !ereg("paisadentro_listado.php", $_SERVER['PHP_SELF'])){ 

	?><div id="objetoListado2"><table width="90%"  border="0" align="center" cellpadding="4" cellspacing="0">
	  <tr valign="top">
		<td align="left"><a href="<?php echo $linkHojaDetalle; ?>" class="fecha_trip_paisadentro"><?php echo $fields['campo_0_0']; ?></a><div class="texto_noticias"><?php echo substr(strip_tags($fields['campo_0_7']),0,150); ?></div></td>
	  </tr>
	  <tr valign="top">
	    <td height="2" style="background:url(../images/div_videos_destacados.jpg) repeat-x;"><img src="../images/spacer.gif" width="1" height="1"></td>
    </tr>
	</table>
</div><?php 
	
	
	
	
	}else{
	
	if($vuelta < 4){
	
	
	$color_row="1";
	$color_hexa="cbcbed";
	
	
	
	 ?><div style="display:block;float:left;width:347px;margin:1px;"><table width="100%"  border="0" cellspacing="0" cellpadding="4" style="background-image:url(../images/fdo_noti_<?Php echo $color_row; ?>.jpg); background-repeat:repeat-x; background-color:#<?Php echo $color_hexa; ?>">
      <tr>
        <td width="100"><a href="<?php echo $linkHojaDetalle; ?>"><?php
		
	$paramTagImg = array();
	if(is_file("../contenido/objetos/mini_144/" . $fields['campo_0_3'])){
		$paramTagImg['src'] = "../contenido/objetos/mini_144/" . $fields['campo_0_3'];
	}else{
		$paramTagImg['src'] = "../contenido/objetos/" . $fields['campo_0_3'];
	}
	$size_img = @getimagesize($paramTagImg['src']);
	if($size_img[0] >= 93){
		$paramTagImg['width'] = 93;
	}
	//$paramTagImg['height'] = 100;
	//$paramTagImg['align'] = "";
	$paramTagImg['vspace'] = 4;
	$paramTagImg['hspace'] = 8;
	$paramTagImg['alt'] = $fields['campo_0_0'];
  	$paramTagImg['style'] ="border-width:1px; border-color:#5b5a5f";
	
	$ext = split("[.]", $paramTagImg['src']);
	end($ext);
	$extension = strtolower(current($ext));
	if(strlen($extension) <= 4){
		if($extension != "jpg" && $extension != "jpeg" && $extension != "gif" && $extension != "png" && $extension != "swf"){
			$paramTagImg['src'] = "../control_images/iconos/icono32_avi.gif";
		}
	}
	
	
	
	echo tagIMG($paramTagImg);
	
	
	?></a></td>
        <td style="padding:8px"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td><div class="titulo_obj"><a href="<?php echo $linkHojaDetalle; ?>"><?php echo $fields['campo_0_0']; ?></a></div></td>
            </tr>
            <tr>
              <td><div class="parrafo_obj"><?php echo substr(strip_tags($fields['campo_0_7']),0,100); ?></div>
                <div class="mas_info" style="padding-top:5px;"><a href="<?php echo $linkHojaDetalle; ?>" class="mas_info"><strong>&lt;&lt;</strong> m&aacute;s informaci&oacute;n</a></div></td>
            </tr>
        </table></td>
      </tr>
    </table></div><?Php 

	
	
	
	}else{
		
      if($vuelta == 4){
	  ?>
      <div style="background:url(../images/div_videos_destacados.jpg) repeat-x;height:4px;"></div>
      <table width="100%" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td width="15%" bgcolor="#EBEBEB" class="etiquetas" style="height:27px; background:url(../images/fdo_buscador.jpg) repeat-x;">Fecha</td>
        <td width="20%" bgcolor="#EBEBEB" class="etiquetas" style="height:27px; background:url(../images/fdo_buscador.jpg) repeat-x;">Ciudad</td>
        <td width="65%" bgcolor="#EBEBEB" class="etiquetas" style="height:27px; background:url(../images/fdo_buscador.jpg) repeat-x;">T&iacute;tulo</td>
      </tr>
      </table>
	  <?php
	  }
	  
	  ?><table width="100%" border="0" cellspacing="2" cellpadding="0">
      <tr>
        <td width="15%" valign="top" class="parrafo"><?php echo $fields['campo_0_6']; ?>&nbsp;</td>
        <td width="20%" valign="top" class="parrafo"><?php echo $objetos[1]['fichas'][0]['campos'][2]['origen'][$fields['campo_0_2']]; ?>&nbsp;</td>
        <td width="65%" valign="top" class="mas_info"><strong><a href="<?php echo $linkHojaDetalle; ?>"><?php echo $fields['campo_0_0']; ?></a></strong>&nbsp;</td>
      </tr>
      </table><?php
	
		
	}
	
	
	
	
	}
	
	break;
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	case 3:
	
	$cate = "";
	if(!empty($id_cat)){
		$cate = "&id_cat=" . $id_cat;
		if(!empty($_GET['mover'])){
			$cate .= "&mover=" . $_GET['mover'];
		}
	}
	
	if(!empty($objetos[$fields['tipoObj']]['url'])){
		$linkHojaDetalle = $objetos[$fields['tipoObj']]['url'] . urlConcat($objetos[$fields['tipoObj']]['url']) . "id_prod=" . $id_prod . $cate;
	}else{
		$linkHojaDetalle = "videos.php?id_prod=" . $id_prod . $cate;
	}
		//$linkHojaDetalle="videos.php"

if(empty($param['idCampoOferta'])){ 

?>
<div id="objetoListado">
  <table width="100%"  border="0" cellpadding="8" cellspacing="0">
    <tr valign="top">
      <td align="center"><a href="<?php echo $linkHojaDetalle; ?>" style="display:block;border:#D1D3D0 solid 1px;">
        <?php
	
	$paramTagImg = array();
	$imgnom=substr($fields['campo_0_2'],0,strrpos($fields['campo_0_2'],"."));
	if(is_file("../contenido/objetos/mini_93/" . $imgnom.".jpg")){
		$paramTagImg['src'] = "../contenido/objetos/mini_93/" .$imgnom.".jpg";
	}else{
		$paramTagImg['src'] = "../contenido/objetos/" . $fields['campo_0_2'];
		
		$size_img = @getimagesize($paramTagImg['src']);
		if($size_img[0] >= 93){
			$paramTagImg['width'] = 93;
		}
	}
	//$paramTagImg['height'] = 100;
	//$paramTagImg['align'] = "";
	//$paramTagImg['vspace'] = 10;
	//$paramTagImg['hspace'] = 10;
	$paramTagImg['alt'] = $fields['campo_0_0'];
  	$paramTagImg['style'] ="border-width:1px; border-color:#5b5a5f";
	
	$ext = split("[.]", $paramTagImg['src']);
	end($ext);
	$extension = strtolower(current($ext));
	if(strlen($extension) <= 4){
		if($extension != "jpg" && $extension != "jpeg" && $extension != "gif" && $extension != "png" && $extension != "swf"){
			$paramTagImg['src'] = "../control_images/iconos/icono32_avi.gif";
		}
	}
	
	
	
	echo tagIMG($paramTagImg);
	
	?>
      </a></td>
    </tr>
    <tr valign="top">
      <td align="left"><a href="<?php echo $linkHojaDetalle; ?>" class="titulo_pie_videos"><?php echo $fields['campo_0_0']; ?></a>
          <div class="texto_pie_videos"><?php echo substr(strip_tags($fields['campo_0_1']),0,40); ?></div></td>
    </tr>
  </table>
</div>
<?php 


}else{ 


?><table width="280"  border="0" cellspacing="0" cellpadding="4">
  <tr valign="top">
    <td width="93"><a href="<?php echo $linkHojaDetalle; ?>" style="display:block;border:#D1D3D0 solid 1px;"><?php
	
	$paramTagImg = array();
	$imgnom=substr($fields['campo_0_2'],0,strrpos($fields['campo_0_2'],"."));
	if(is_file("../contenido/objetos/mini_93/" . $imgnom.".jpg")){
		$paramTagImg['src'] = "../contenido/objetos/mini_93/" .$imgnom.".jpg";
	}else{
		$paramTagImg['src'] = "../contenido/objetos/" . $fields['campo_0_2'];
		
		$size_img = @getimagesize($paramTagImg['src']);
		if($size_img[0] >= 93){
			$paramTagImg['width'] = 93;
		}
	}
	//$paramTagImg['height'] = 68;
	//$paramTagImg['align'] = "";
	//$paramTagImg['vspace'] = 10;
	//$paramTagImg['hspace'] = 10;
	$paramTagImg['alt'] = $fields['campo_0_0'];
  	$paramTagImg['style'] ="border-width:1px; border-color:#5b5a5f";
	
	$ext = split("[.]", $paramTagImg['src']);
	end($ext);
	$extension = strtolower(current($ext));
	if(strlen($extension) <= 4){
		if($extension != "jpg" && $extension != "jpeg" && $extension != "gif" && $extension != "png" && $extension != "swf"){
			$paramTagImg['src'] = "../control_images/iconos/icono32_avi.gif";
		}
	}
	echo tagIMG($paramTagImg);
	
	?></a></td>
    <td><table width="100%"  border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td align="left"><a href="<?php echo $linkHojaDetalle; ?>" class="fecha_trip_noticias"><?php echo $fields['campo_0_0']; ?></a></td>
      </tr>
      <tr>
        <td align="left" class="texto_noticias"><?php echo substr(strip_tags($fields['campo_0_1']),0,70); ?></td>
      </tr>
    </table></td>
  </tr>
</table>
<div style="height:2px;text-align:center"><img src="../images/div_videos_destacados.jpg" width="250" height="2" /></div>
<?php 

} 

	break;
	
	
	
	
	
	
	
	
	
	case 4:
	
	if($vuelta == 0){
	
	
	
	?><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td width="63%">&nbsp;</td>
        <td width="37%" height="30" bgcolor="#7B2F91" class="titulo_trip_noticias" style="background-image:url(../images/fdo_videos_destacados.jpg); background-repeat:repeat-x; padding-left:12px">Agenda de actividades y eventos</td>
      </tr>
      <tr>
        <td valign="top"><div style="background:url(../images/fdo_noti_1.jpg) repeat-x #cbcbed;border-bottom:#999999 solid 1px;"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td width="1" valign="top"><a href="<?php echo $linkHojaDetalle; ?>"><?php
            
						
			$paramTagImg = array();
			if(is_file("../contenido/objetos/mini_144/" . $fields['campo_0_13'])){
				$paramTagImg['src'] = "../contenido/objetos/mini_144/" .$fields['campo_0_13'];
			}else{
				$paramTagImg['src'] = "../contenido/objetos/" . $fields['campo_0_13'];
				
				$size_img = @getimagesize($paramTagImg['src']);
				if($size_img[0] >= 144){
					$paramTagImg['width'] = 144;
				}
			}
			//$paramTagImg['height'] = 68;
			$paramTagImg['align'] = "left";
			$paramTagImg['vspace'] = 4;
			$paramTagImg['hspace'] = 4;
			$paramTagImg['alt'] = $fields['campo_0_0'];
			$paramTagImg['style'] ="border-width:1px; border-color:#5b5a5f";
			
			$ext = split("[.]", $paramTagImg['src']);
			end($ext);
			$extension = strtolower(current($ext));
			if(strlen($extension) <= 4){
				if($extension != "jpg" && $extension != "jpeg" && $extension != "gif" && $extension != "png" && $extension != "swf"){
					$paramTagImg['src'] = "../control_images/iconos/icono32_avi.gif";
				}
			}
			echo tagIMG($paramTagImg);
			
			?></a></td>
        <td align="left" valign="top" style="padding:10px;">
        <div class="titulo_obj"><?php echo $fields['campo_0_0'] . "&nbsp;&nbsp;&nbsp;" . $fields['campo_0_2'] . "&nbsp;&nbsp;&nbsp;" . $fields['campo_0_7']; ?></div>
        <div class="parrafo" style="padding-top:5px;"><?php echo substr(strip_tags($fields['campo_0_1']),0,600); ?></div>
        <div class="mas_info" style="padding-top:10px;"><a href="<?php echo $linkHojaDetalle; ?>" class="mas_info"><strong>&lt;&lt;</strong> m&aacute;s informaci&oacute;n</a></div>
        </td>
    </tr>
    </table></div></td>
        <td valign="top" style="BACKGROUND-IMAGE: url(../images/cont_fondo_gris.jpg); BACKGROUND-COLOR: #6D6D6F; background-repeat:repeat-x;padding:5px;"><?php
	  
		include("../includes_FE/FE_eventos.php");
	  
		?>
		<? if(isset($_SESSION['sess_id_usuario_FE']) && !empty($_SESSION['sess_id_usuario_FE'])){ ?>
		<div style="padding-left:10px; padding-top:5px;">
<a href="eventos.php?accion=verTipoI" class="tituloLinkTipoEvento" >Ver eventos Institucionales</a><br>
<a href="eventos.php?accion=verTipoU" class="tituloLinkTipoEvento" >Ver eventos Creados por los Usuarios</a><br>
<a href="eventos.php?accion=verTipoT" class="tituloLinkTipoEvento" >Ver todos</a><br>
	</div> 
	<? } ?>
</td>
      </tr>
    </table><?php
	
	
	
	}else{
	
	
	?>
<div style="background:url(../images/fdo_noti_1.jpg) repeat-x #cbcbed;border-bottom:#999999 solid 1px;"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td width="1" valign="top"><a href="<?php echo $linkHojaDetalle; ?>"><?php
            
						
			$paramTagImg = array();
			if(is_file("../contenido/objetos/mini_144/" . $fields['campo_0_13'])){
				$paramTagImg['src'] = "../contenido/objetos/mini_144/" .$fields['campo_0_13'];
			}else{
				$paramTagImg['src'] = "../contenido/objetos/" . $fields['campo_0_13'];
				
				$size_img = @getimagesize($paramTagImg['src']);
				if($size_img[0] >= 144){
					$paramTagImg['width'] = 144;
				}
			}
			//$paramTagImg['height'] = 68;
			$paramTagImg['align'] = "left";
			$paramTagImg['vspace'] = 4;
			$paramTagImg['hspace'] = 4;
			$paramTagImg['alt'] = $fields['campo_0_0'];
			$paramTagImg['style'] ="border-width:1px; border-color:#5b5a5f";
			
			$ext = split("[.]", $paramTagImg['src']);
			end($ext);
			$extension = strtolower(current($ext));
			if(strlen($extension) <= 4){
				if($extension != "jpg" && $extension != "jpeg" && $extension != "gif" && $extension != "png" && $extension != "swf"){
					$paramTagImg['src'] = "../control_images/iconos/icono32_avi.gif";
				}
			}
			echo tagIMG($paramTagImg);
			
			?></a></td>
        <td align="left" valign="top" style="padding:10px;">
        <div class="titulo_obj"><?php echo $fields['campo_0_0'] . "&nbsp;&nbsp;&nbsp;" . $fields['campo_0_2'] . "&nbsp;&nbsp;&nbsp;" . $fields['campo_0_7']; ?></div>
        <div class="parrafo" style="padding-top:5px;"><?php echo substr(strip_tags($fields['campo_0_1']),0,300); ?></div>
        <div class="mas_info" style="padding-top:10px;"><a href="<?php echo $linkHojaDetalle; ?>" class="mas_info"><strong>&lt;&lt;</strong> m&aacute;s informaci&oacute;n</a></div>
        </td>
    </tr>
    </table></div><?php
	
	}
	
	break;
	
	
	
	
	
	
	case 5:
	if(ereg("index.php",$_SERVER['PHP_SELF'])){
	
	?>
<table width="100%" border="0" align="center" cellpadding="0" cellspacing="15">
  <tr>
    <td><a href="<?php echo $linkHojaDetalle; ?>" class="enlaces" style="font-size:14px;"><?php echo $fields['campo_0_0']; ?></a></td>
  </tr>
  <tr>
    <td class="parrafo_obj" style="color:#502368;"><?php echo substr(strip_tags($fields['campo_0_1']),0,400); ?></td>
  </tr>
  <tr>
    <td align="right" class="enlaces"><a href="<?php echo $linkHojaDetalle; ?>" class="mas_info"><strong>&gt;&gt;</strong> leer m&aacute;s</a></td>
  </tr>
</table>
<?php
	
	}else{
	
	
	?>
<table width="90%" border="0" align="center" cellpadding="0" cellspacing="15">
  <tr>
    <td><a href="<?php echo $linkHojaDetalle; ?>" class="enlaces" style="font-size:14px;"><?php echo $fields['campo_0_0']; ?></a></td>
  </tr>
  <tr>
    <td class="parrafo_obj" style="color:#502368;"><?php echo substr(strip_tags($fields['campo_0_1']),0,100); ?></td>
  </tr>
  <tr>
    <td align="right" class="enlaces"><a href="<?php echo $linkHojaDetalle; ?>" class="mas_info"><strong>&gt;&gt;</strong> leer m&aacute;s</a></td>
  </tr>
</table>
<?php
	
	}
	break;
	
	
	
	
	
	case 6:
	
	
	
	$ext = strrchr($fields["campo_0_2"], ".");
	$archivoURL = "../contenido/objetos/" . $fields["campo_0_2"];
	if(is_file($archivoURL)){
		$linkDownload = "../includes/downloads.php?down=" . $archivoURL . "&titulo=" . urlencode($fields["campo_0_2"]);
		//$linkDownload = $archivoURL;
		$imgExtension = "<img src=\"../images/ipod2.jpg\" border=\"0\" hspace=\"5\" />";
	}else{
		$linkDownload = "#";
		$imgExtension = "";
	}
	
	
	if(ereg("index.php",$_SERVER['PHP_SELF'])){
	
	if($vuelta == 0){
	
	?><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="4%"><a href="<?php echo $linkDownload; ?>"><img src="../images/ipod.jpg" width="60" height="97" hspace="11" border="0"></a></td>
    <td width="96%" style="padding:5px;" class="podcast_LA"><div>PODCAST</div>
    <div style="padding-top:15px;"><a href="<?php echo $linkDownload; ?>" class="podcast_LA" style="font-size:12px;"><?php echo $fields['campo_0_0']; ?></a></div></td>
  </tr>
</table>
<div style="height:10px;text-align:center"><img src="../images/div_videos_destacados.jpg" width="250" height="2" /></div>
<?php
		
	}else{
	?><table width="90%" border="0" align="center" cellpadding="0" cellspacing="0">
      <tr>
        <td><a href="<?php echo $linkDownload; ?>" class="podcast_LA" style="font-size:12px;"><?php echo $fields['campo_0_0']; ?> &gt;&gt;</a></td>
      </tr>      
    </table>
    <?php
	}
	
	}else{
	
	
	
	 ?><div style="display:block;float:left;width:347px;margin:1px;background:url(../images/fdo_gris_form.jpg) #95969A repeat-x top;"><table width="100%"  border="0" cellspacing="0" cellpadding="4">
      <tr>
        <td width="15%" valign="top" style="padding-right:15px;font-size:12px;"><a href="<?php echo $linkDownload ?>" title="<?php echo $fields["campo_0_0"] ?>"><?php echo $imgExtension; ?></a></td>
        <td width="85%" valign="middle"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td class="podcast_LA"><?php echo $fields["campo_0_1"] ?></td>
      </tr>
      <tr>
        <td><a href="<?php echo $linkDownload ?>" class="podcast_LA" title="<?php echo $fields["campo_0_0"] ?>"><?php echo $fields["campo_0_0"] ?></a></td>
      </tr>      
    </table></td>
      </tr>
    </table>
    </div>
    <?php
	
	
	}
	break;
	
	
	
	
	case 7:
	
	$color_row="1";
	$color_hexa="cbcbed";
	
	if(ereg("musica.php",$_SERVER['PHP_SELF'])){
	
	$cate = "";
	if(!empty($_GET['mover'])){
		$cate .= "&mover=" . $_GET['mover'];
	}
	
	if(!empty($objetos[$fields['tipoObj']]['url'])){
		$linkHojaDetalle = $objetos[$fields['tipoObj']]['url'] . urlConcat($objetos[$fields['tipoObj']]['url']) . "id_prod=" . $id_prod . $cate;
	}else{
		$linkHojaDetalle = "musica.php?id_prod=" . $id_prod . $cate;
	}
	
		
	
	 ?><div style="display:block;float:left;width:347px;margin:1px;"><table width="100%"  border="0" cellspacing="0" cellpadding="4" style="background-image:url(../images/fdo_noti_<?Php echo $color_row; ?>.jpg); background-repeat:repeat-x; background-color:#<?Php echo $color_hexa; ?>">
      <tr>
        <td style="padding:8px"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td><div class="parrafo_obj"><?php echo $fields['campo_0_1']; ?></div></td>
            </tr>
            <tr>
              <td><div class="titulo_obj"><a href="<?php echo $linkHojaDetalle; ?>"><?php echo $fields['campo_0_0']; ?></a></div></td>
            </tr>
        </table></td>
      </tr>
    </table></div><?php 
	
	}else{
	
	
	?><div class="copete_obj" style="text-align:left;padding:0px 15px 2px 15px;"><a href="<?php echo $linkHojaDetalle; ?>" style="font-size:11px;font-style:italic;"><?php echo $fields['campo_0_0']; ?></a></div><?php
	
	
	}
	
	break;
	
	
	
} /// fin switch
?>