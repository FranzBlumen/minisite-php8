<div style="padding-left:10px"><?php

$catpath = new categorias;
$arrPath = $catpath->menu_path($id_cat);
krsort($arrPath);
	
	?><a href="index.php?id_cat=0" class="texto_banners_pie"><strong><?php echo tex_raiz; ?></strong></a><?php

	while(list($i, $v)=each($arrPath)){
	
		$temp_link = (!empty($modulos['CONTENIDO']['grupo'][$arrPath[$i]['id_tipo']]['url'])) ? $modulos['CONTENIDO']['grupo'][$arrPath[$i]['id_tipo']]['url'] : "contenido.php";
		$link = $temp_link . urlConcat($temp_link) . "id_cat=" . $arrPath[$i]['id_contenido'];
		
		if(isset($arrPath[$i]['nombre']) && $arrPath[$i]['nombre'] != ""){
		?> <a href="<?php echo $link ?>" class="texto_banners_pie"> &raquo; <?php echo $arrPath[$i]['nombre']; ?></a><?php
		}
	
	}

	if(isset($customPath)){
	?>
		<a href="#" class="texto_banners_pie"> &raquo; <?php echo $customPath; ?></a>
	<?
	}				
?></div>