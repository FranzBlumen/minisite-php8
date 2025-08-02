<?php
//		OBJETOS			///
//////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////
if($tipo == "obj"){




	if(!empty($objetos[$fields['tipoObj']]['url'])){
		$linkHojaDetalle = $objetos[$fields['tipoObj']]['url'] . urlConcat($objetos[$fields['tipoObj']]['url']) . "id_prod=" . $id_prod;
	}else{
		$linkHojaDetalle = "productos.php?id_prod=" . $id_prod;
	}
	
	if(!empty($_GET['id_cat'])){
		$linkHojaDetalle .= "&id_cat=" . $_GET['id_cat'];
	}
	
	
	if(!isset($color_row) or $color_row=="1"){
		$color_row="0";
		$color_hexa="f4f5f7";
	}else{
		$color_row="1";
		$color_hexa="cbcbed";
	}
	
	
	switch ($fields['tipoObj']){
	
	case 0:
	

?><div id="objetoListado2" style="padding:10px;height:127px;background:url(../images/fdo_noti_<?Php echo $color_row; ?>.jpg) repeat-x #<?Php echo $color_hexa; ?>"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><a href="<?Php echo $linkHojaDetalle; ?>" class="titulo_obj">&gt;&gt; <?Php echo $fields['campo_0_0']; ?></a></td>
  </tr>
  <tr valign="top">
    <td class="parrafo"><?php 
		
		$cortea = 250;
	
		$fields['campo_0_1'] = strip_tags($fields['campo_0_1']);
		$palabras   = str_word_count($fields['campo_0_1'], 2);
		
		while(list($pos, $pal) = each($palabras)){
			if($pos >= $cortea){
				$cortea = $pos;
				break;
			}
		}
		echo substr( $fields['campo_0_1'], 0 , $cortea);
		if(strlen($fields['campo_0_1']) > $cortea){echo "...";}

		
		?></td>
  </tr>
  <tr valign="top">
    <td>&nbsp;</td>
  </tr>
</table>
</div><?php



	break;
		case 1:
	
?><div id="objetoListado2" style="padding:10px;height:127px;background:url(../images/fdo_noti_<?Php echo $color_row; ?>.jpg) repeat-x #<?Php echo $color_hexa; ?>"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><a href="<?Php echo $linkHojaDetalle; ?>" class="titulo_obj">&gt;&gt; <?Php echo	$fields['campo_0_0']; ?>         
        </a></td>
  </tr>
  <tr>
    <td class="parrafo"><?php 
		
		
		$cortea = 250;
	
		$fields['campo_0_7'] = strip_tags($fields['campo_0_7']);
		$palabras   = str_word_count($fields['campo_0_7'], 2);
		
		while(list($pos, $pal) = each($palabras)){
			if($pos >= $cortea){
				$cortea = $pos;
				break;
			}
		}
		echo substr( $fields['campo_0_7'], 0 , $cortea);
		if(strlen($fields['campo_0_7']) > $cortea){echo "...";}

		
		?></td>
  </tr>
  <tr valign="top">
    <td>&nbsp;</td>
  </tr>
</table>
</div><?php



	break;
		case 2:
	

?><div id="objetoListado2" style="padding:10px;height:127px;background:url(../images/fdo_noti_<?Php echo $color_row; ?>.jpg) repeat-x #<?Php echo $color_hexa; ?>"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><a href="<?Php echo $linkHojaDetalle; ?>" class="titulo_obj">&gt;&gt; <?Php echo $fields['campo_0_0']; ?></a></td>
  </tr>
  <tr>
    <td class="parrafo"><?php echo substr(strip_tags($fields['campo_0_2']),0,250); ?></td>
  </tr>
  <tr valign="top">
    <td>&nbsp;</td>
  </tr>
</table>
</div><?php



	break;
		case 3:
	

?><div id="objetoListado2" style="padding:10px;height:127px;background:url(../images/fdo_noti_<?Php echo $color_row; ?>.jpg) repeat-x #<?Php echo $color_hexa; ?>"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><a href="<?Php echo $linkHojaDetalle; ?>" class="titulo_obj">&gt;&gt; <?Php echo $fields['campo_0_0']; ?></a></td>
  </tr>
  <tr>
    <td class="parrafo"><?php echo substr(strip_tags($fields['campo_0_1']),0,250); ?></td>
  </tr>
  <tr valign="top">
    <td>&nbsp;</td>
  </tr>
</table>
</div><?php



		break;
			case 4:
	

?><div id="objetoListado2" style="padding:10px;height:127px;background:url(../images/fdo_noti_<?Php echo $color_row; ?>.jpg) repeat-x #<?Php echo $color_hexa; ?>"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><a href="<?Php echo $linkHojaDetalle; ?>" class="titulo_obj">&gt;&gt; <?Php echo $fields['campo_0_0']; ?></a></td>
  </tr>
  <tr>
    <td class="parrafo"><?php echo substr(strip_tags($fields['campo_0_1']),0,250); ?></td>
  </tr>
  <tr valign="top">
    <td>&nbsp;</td>
  </tr>
</table>
</div><?php



	break;
		case 5:
	

?><div id="objetoListado2" style="padding:10px;height:127px;background:url(../images/fdo_noti_<?Php echo $color_row; ?>.jpg) repeat-x #<?Php echo $color_hexa; ?>"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><a href="<?Php echo $linkHojaDetalle; ?>" class="titulo_obj">&gt;&gt; <?Php echo $fields['campo_0_0']; ?></a></td>
  </tr>
  <tr>
    <td class="parrafo"><?php echo substr(strip_tags($fields['campo_0_1']),0,250); ?></td>
  </tr>
  <tr valign="top">
    <td>&nbsp;</td>
  </tr>
</table>
</div><?php



	break;
		case 6:
	

?><div id="objetoListado2" style="padding:10px;height:127px;background:url(../images/fdo_noti_<?Php echo $color_row; ?>.jpg) repeat-x #<?Php echo $color_hexa; ?>"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr valign="top">
    <td><a href="<?Php echo $linkHojaDetalle; ?>" class="titulo_obj">&gt;&gt; <?Php echo $fields['campo_0_0']; ?></a></td>
  </tr>
  <tr valign="top">
    <td>&nbsp;</td>
  </tr>
</table>
</div><?php



	break;
	
		case 7:
	

?><div id="objetoListado2" style="padding:10px;height:127px;background:url(../images/fdo_noti_<?Php echo $color_row; ?>.jpg) repeat-x #<?Php echo $color_hexa; ?>"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr valign="top">
    <td><a href="<?Php echo $linkHojaDetalle; ?>" class="titulo_obj">&gt;&gt; <?Php echo $fields['campo_0_0']; ?></a></td>
  </tr>  
  <tr valign="top">
    <td>&nbsp;</td>
  </tr>
</table>
</div><?php



	break;
	
} /// fin switch











//		CATEGORIAS		///
//////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////
}else if($tipo == "cat"){


	//$cont = new contenido($id_cat);
	if(!empty($modulos['CONTENIDO']['grupo'][$fields['id_grupo']]['url'])){
		$link = $modulos['CONTENIDO']['grupo'][$fields['id_grupo']]['url'] . urlConcat($modulos['CONTENIDO']['grupo'][$fields['id_grupo']]['url']) . "id_cat=" . $id_cat;
	}else{
		$link = "contenido.php?id_cat=" . $id_cat;
	}
	
	$id_tipo = $fields['id_tipo'];
	
	
	
	if(!isset($color_row) or $color_row=="1"){
		$color_row="0";
		$color_hexa="f4f5f7";
	}else{
		$color_row="1";
		$color_hexa="cbcbed";
	}
	
	switch ($id_tipo){
	
	case 0:
	
?><div id="objetoListado2" style="padding:10px;height:127px;background:url(../images/fdo_noti_<?Php echo $color_row; ?>.jpg) repeat-x #<?Php echo $color_hexa; ?>">
<table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <?php
  if($fields['campo_0_1'] != ""){
  ?>
  <tr>
    <td class="parrafo"><?php echo $fields['campo_0_0'] ?></td>
  </tr>
  <tr>
    <td class="titulo_obj"><a href="<?php echo $link; ?>">>> <?php echo $fields['campo_0_1'] ?></a></td>
  </tr>
  <?php
  }else{
  ?>
  <tr>
    <td class="titulo_obj"><a href="<?php echo $link; ?>">>> <?php echo $fields['campo_0_0'] ?></a></td>
  </tr>
  <?php
  }
  ?>
  <tr>
    <td class="parrafo"><?php 
	
	$cortea = 250;
	
	$fields['campo_0_3'] = strip_tags($fields['campo_0_3']);
	$palabras   = str_word_count($fields['campo_0_3'], 2);
	
	while(list($pos, $pal) = each($palabras)){
		if($pos >= $cortea){
			$cortea = $pos;
			break;
		}
	}
	echo substr( $fields['campo_0_3'], 0 , $cortea);
	if(strlen($fields['campo_0_3']) > $cortea){echo "...";}
	
	
	?></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table></div>
<?php


	break;
	
	
	
	
	case 1:
	

	
?><div id="objetoListado2" style="padding:10px;height:127px;background:url(../images/fdo_noti_<?Php echo $color_row; ?>.jpg) repeat-x #<?Php echo $color_hexa; ?>">
<table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <?php
  if($fields['campo_0_1'] != ""){
  ?>
  <tr>
    <td class="parrafo"><?php echo $fields['campo_0_0'] ?></td>
  </tr>
  <tr>
    <td class="titulo_obj"><a href="<?php echo $link; ?>">>> <?php echo $fields['campo_0_1'] ?></a></td>
  </tr>
  <?php
  }else{
  ?>
  <tr>
    <td class="titulo_obj"><a href="<?php echo $link; ?>">>> <?php echo $fields['campo_0_0'] ?></a></td>
  </tr>
  <?php
  }
  ?>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table></div>
<?php


	break;
	
	
	
	
	
	
} /// fin switch


//////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////////////////////////////////
} /// fin si es categorias


?>