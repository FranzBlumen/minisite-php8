<?
/*
$id_grupo					= 	id de grupo de categorias
$level						= 	0 - arma menu a partir de id_cat circulante
								1 - arma menu a partir de primer nivel - default
								2 - arma menu a partir de segundo nivel
								3 - arma menu a partir de tercer nivel
$idioma						=	id de idioma en session
$skin["paginaHome"]			=	"index.php";		//link a home

$skin["indice"]				=	id de categoria a partir de la cual generar el menu

/// 1º nivel ////////////////////////
$skin["classActual"]		=	estilo celda seleccionada
$skin["class"]				=	estilo celda normal
/// 2º nivel ////////////////////////
$skin["classActual_int"]	=	estilo celda seleccionada
$skin["class_int"]			=	estilo celda normal
/// 3º nivel ////////////////////////
$skin["classActual_sub"]	=	estilo celda seleccionada
$skin["class_sub"]			=	estilo celda normal

$skin["paginaDeContenido"]	=	hoja de contenido default
*/

function FE_categorias_menu($skin = array())
{
	global $conn, $modulos;
	
	
	
	$id_grupo = (isset($skin["id_grupo"])) ? $skin["id_grupo"] : 0;
	$level = (isset($skin["level"])) ? $skin["level"] : 1;
	$idioma = (isset($skin["idioma"])) ? $skin["idioma"] : 1;
	
	
	$activa = "AND " . preDB . "contenido.activa = 1";
		
	$categorias = new categorias;
	if(!empty($skin["indice"])){
		$id_cat = (int) $skin["indice"];
	}else{
		$id_cat = (int) $_SESSION['sess_id_cat'];
	}
	
	
	if($level == 3 AND isset($id_cat) AND !empty($id_cat)){
		/////////// determina la categoria de primer nivel para otro nivel
		$categorias->primer_nivel($id_cat);
		/////////// categorias a partir de segundo nivel
		if(!empty($categorias->idSegundoNivel)){
			$cat = $categorias->cat($id_grupo, $categorias->idSegundoNivel, $idioma, $activa);	
		}
	}else if($level == 2 AND isset($id_cat) AND !empty($id_cat)){
		/////////// determina la categoria de primer nivel para otro nivel
		$categorias->primer_nivel($id_cat);
		/////////// categorias a partir de segundo nivel
		$cat = $categorias->cat($id_grupo, $categorias->idPrimerNivel, $idioma, $activa);	
	}else if($level == 1){
		/////////// categorias de primer nivel
		$cat = $categorias->cat($id_grupo, 0, $idioma, $activa);
	}else if($level == 0 AND isset($id_cat) AND !empty($id_cat)){
		/////////// categorias pertenecientes al id_cat circulante
		$cat = $categorias->cat($id_grupo, $id_cat,  $idioma, $activa);
	}
	
	///////////// array de subcategorias
	$sublevel = $categorias->sublevel($id_cat, $activa);
	///////////// fin array de subcategorias
	
	
	
		
	if($categorias->num_cat > 0){ /// si existen categorias de primer nivel
	
	
	
	
	?><div id="menuIzquierda"><?php
	
	
	
	
	
	
	
	
	
	/////////////////////////////////////
	// HOME /////////////////////////////
	/////////////////////////////////////
	if(!empty($skin["paginaHome"])){
	$link = $skin["paginaHome"] . urlConcat($skin["paginaHome"]) . "id_cat=0";
	
	?><a href="<? echo $link ?>" class="<? if($id_cat == 0){echo $skin['classActual'];}else{echo $skin['class'];} ?>"><? echo tex_raiz ?></a><?php

	} /// fin si home
  
  
  
  
  
  
  
  
  
  
	/////////////////////////////////////
	// PRIMER NIVEL /////////////////////
	/////////////////////////////////////
	while(!$cat->EOF){ // cat primer nivel
	$temp_link = (!empty($modulos['CONTENIDO']['grupo'][$cat->fields['id_tipo']]['url'])) ? $modulos['CONTENIDO']['grupo'][$cat->fields['id_tipo']]['url'] : $skin["paginaDeContenido"];
	$link = $temp_link . urlConcat($temp_link) . "id_cat=" . $cat->fields['id_contenido'];
	/////////////////////////////////////////////////////////////////////////////////////
	
	$arrDatos = split("\[_VSD_\]",$cat->fields['dato']);

	?><a href="<? echo $link ?>" class="<? if($id_cat == $cat->fields['id_contenido']){echo $skin['classActual'];}else{echo $skin['class'];} ?>"><? echo $arrDatos[0] ?></a><?php
	
	/////////////////////////////////////////////////////////////////////////////////////
	if($cat->fields['id_contenido'] == $sublevel[0] && isset($sublevel[0])){ //// si esta cat tiene subcat 













  	
	/////////////////////////////////////
	// CAT INTERIORES ///////////////////
	/////////////////////////////////////
	if(isset($sublevel[1])){
	$arr_cat = $sublevel[1];
	for ($i = (count($arr_cat)-1); $i >= 0; $i--){ /// loop cat interiores
	
	$temp_link = (!empty($modulos['CONTENIDO']['grupo'][$arr_cat[$i][2]]['url'])) ? $modulos['CONTENIDO']['grupo'][$arr_cat[$i][2]]['url'] : $skin["paginaDeContenido"];
    $link = $temp_link . urlConcat($temp_link) . "id_cat=" . $arr_cat[$i][0];
	/////////////////////////////////////////////////////////////////////////////////////
  
	?><a href=<? echo $link; ?> class="<? if($id_cat == $arr_cat[$i][0]){echo $skin['classActual_int'];}else{echo $skin['class_int'];} ?>"><? echo $arr_cat[$i][1] ?></a><?php
  

  	} // loop cat interiores
	} // si isset($sublevel[1])

  	
	
	
	
	
	
	
	
	
	
	/////////////////////////////////////
	// SUBCATEGRIAS /////////////////////
	/////////////////////////////////////
	$categoria_siguiente = $categorias->ultima_cat($id_cat, $cat->fields['id_contenido'], $activa);
	$sub_cat = $categorias->sub_cat($categoria_siguiente, $activa);
	if($sub_cat->RecordCount() > 0){ ////// si hay subcategorias

	while(!$sub_cat->EOF){ //// listado de subcategorias	
  
	$temp_link = (!empty($modulos['CONTENIDO']['grupo'][$sub_cat->fields['id_tipo']]['url'])) ? $modulos['CONTENIDO']['grupo'][$sub_cat->fields['id_tipo']]['url'] : $skin["paginaDeContenido"];
	$link = $temp_link . urlConcat($temp_link) . "id_cat=" . $sub_cat->fields['id_contenido'];
	/////////////////////////////////////////////////////////////////////////////////////
	$arrDatosSub = split("\[_VSD_\]",$sub_cat->fields['dato']);
	
	?><a href=<? echo $link; ?> class="<? if($id_cat == $sub_cat->fields['id_contenido']){echo $skin['classActual_sub'];}else{echo $skin['class_sub'];} ?>"><? echo $arrDatosSub[0]; ?></a><?php

	$sub_cat->MoveNext();
	} // listado de subcategorias  











  
	/////////////////////////////////////////////////////////////////////////////////////
	} // si hay subcategorias
	} // si esta cat tiene subcat
	$cat->MoveNext();
	} // cat primer nivel
	/////////////////////////////////////////////////////////////////////////////////////





	
	?></div>
<?php


	
	} /// fin si existen categorias de primer nivel
	
	
}







function FE_categorias_menu_mapa($skin = array())
{
	global $conn, $modulos;
	
	
	
	$id_grupo = (isset($skin["id_grupo"])) ? $skin["id_grupo"] : 0;
	$level = (isset($skin["level"])) ? $skin["level"] : 1;
	$idioma = (isset($skin["idioma"])) ? $skin["idioma"] : 1;
	
	
	$activa = "AND " . preDB . "contenido.activa = 1";
		
	$categorias = new categorias;
	if(!empty($skin["indice"])){
		$id_cat = (int) $skin["indice"];
	}else{
		$id_cat = (int) $_SESSION['sess_id_cat'];
	}
	
	
	if($level == 3 AND isset($id_cat) AND !empty($id_cat)){
		/////////// determina la categoria de primer nivel para otro nivel
		$categorias->primer_nivel($id_cat);
		/////////// categorias a partir de segundo nivel
		if(!empty($categorias->idSegundoNivel)){
			$cat = $categorias->cat($id_grupo, $categorias->idSegundoNivel, $idioma, $activa);	
		}
	}else if($level == 2 AND isset($id_cat) AND !empty($id_cat)){
		/////////// determina la categoria de primer nivel para otro nivel
		$categorias->primer_nivel($id_cat);
		/////////// categorias a partir de segundo nivel
		$cat = $categorias->cat($id_grupo, $categorias->idPrimerNivel, $idioma, $activa);	
	}else if($level == 1){
		/////////// categorias de primer nivel
		$cat = $categorias->cat($id_grupo, 0, $idioma, $activa);
	}else if($level == 0 AND isset($id_cat) AND !empty($id_cat)){
		/////////// categorias pertenecientes al id_cat circulante
		$cat = $categorias->cat($id_grupo, $id_cat,  $idioma, $activa);
	}
	
	///////////// array de subcategorias
	$sublevel = $categorias->sublevel($id_cat, $activa);
	///////////// fin array de subcategorias
	
	
	
		
	if($categorias->num_cat > 0){ /// si existen categorias de primer nivel
	
	
	
	
	?><div id="menuIzquierda_mapa"><?php
	
	
	
	
	
	
	
	
	
	/////////////////////////////////////
	// HOME /////////////////////////////
	/////////////////////////////////////
	if(!empty($skin["paginaHome"])){
	$link = $skin["paginaHome"] . urlConcat($skin["paginaHome"]) . "id_cat=0";
	
	?><a href="<? echo $link ?>" class="<? if($id_cat == 0){echo $skin['classActual'];}else{echo $skin['class'];} ?>"><? echo tex_raiz ?></a><?php

	} /// fin si home
  
  
  
  
  
  
  
  
  
  
	/////////////////////////////////////
	// PRIMER NIVEL /////////////////////
	/////////////////////////////////////
	while(!$cat->EOF){ // cat primer nivel
	$temp_link = (!empty($modulos['CONTENIDO']['grupo'][$cat->fields['id_tipo']]['url'])) ? $modulos['CONTENIDO']['grupo'][$cat->fields['id_tipo']]['url'] : $skin["paginaDeContenido"];
	$link = $temp_link . urlConcat($temp_link) . "id_cat=" . $cat->fields['id_contenido'];
	/////////////////////////////////////////////////////////////////////////////////////
	
	$arrDatos = split("\[_VSD_\]",$cat->fields['dato']);

	?><a href="<? echo $link ?>" class="<? if($id_cat == $cat->fields['id_contenido']){echo $skin['classActual'];}else{echo $skin['class'];} ?>"><? echo $arrDatos[0] ?></a><?php
	
	/////////////////////////////////////////////////////////////////////////////////////
	//if($cat->fields['id_contenido'] == $sublevel[0] && isset($sublevel[0])){ //// si esta cat tiene subcat 


	
	
	
	/////////////////////////////////////
	// SUB SUBCATEGRIAS /////////////////
	/////////////////////////////////////
	//$categoria_siguiente = $categorias->ultima_cat($id_cat, $cat->fields['id_contenido'], $activa);
	//$sub_cat = $categorias->sub_cat($categoria_siguiente, $activa);
	$sub_cat = $categorias->sub_cat($cat->fields['id_contenido'], $activa);
	if($sub_cat->RecordCount() > 0){ ////// si hay subcategorias

	while(!$sub_cat->EOF){ //// listado de subcategorias	
  
	$temp_link = (!empty($modulos['CONTENIDO']['grupo'][$sub_cat->fields['id_tipo']]['url'])) ? $modulos['CONTENIDO']['grupo'][$sub_cat->fields['id_tipo']]['url'] : $skin["paginaDeContenido"];
	$link = $temp_link . urlConcat($temp_link) . "id_cat=" . $sub_cat->fields['id_contenido'];
	/////////////////////////////////////////////////////////////////////////////////////
	$arrDatosSub = split("\[_VSD_\]",$sub_cat->fields['dato']);
	
	?><a href=<? echo $link; ?> class="<? if($id_cat == $sub_cat->fields['id_contenido']){echo $skin['classActual_int'];}else{echo $skin['class_int'];} ?>"><? echo $arrDatosSub[0]; ?></a><?php
	
	
	
	
	
	
	
	/////////////////////////////////////
	// SUBCATEGRIAS /////////////////////
	/////////////////////////////////////
	//$categoria_siguiente = $categorias->ultima_cat($id_cat, $cat->fields['id_contenido'], $activa);
	//$sub_cat = $categorias->sub_cat($categoria_siguiente, $activa);
	$sub_sub_cat = $categorias->sub_cat($sub_cat->fields['id_contenido'], $activa);
	if($sub_sub_cat->RecordCount() > 0){ ////// si hay subcategorias

	while(!$sub_sub_cat->EOF){ //// listado de subcategorias	
  
	$temp_link = (!empty($modulos['CONTENIDO']['grupo'][$sub_sub_cat->fields['id_tipo']]['url'])) ? $modulos['CONTENIDO']['grupo'][$sub_sub_cat->fields['id_tipo']]['url'] : $skin["paginaDeContenido"];
	$link = $temp_link . urlConcat($temp_link) . "id_cat=" . $sub_sub_cat->fields['id_contenido'];
	/////////////////////////////////////////////////////////////////////////////////////
	$arrDatosSub = split("\[_VSD_\]",$sub_sub_cat->fields['dato']);
	
	?><a href=<? echo $link; ?> class="<? if($id_cat == $sub_sub_cat->fields['id_contenido']){echo $skin['classActual_sub'];}else{echo $skin['class_sub'];} ?>"><? echo $arrDatosSub[0]; ?></a><?php
	
	
	
	
	
	
	$sub_sub_cat->MoveNext();
	} // listado de subcategorias  

	}
	
	
	
	
	
	
	$sub_cat->MoveNext();
	} // listado de subcategorias  











  
	/////////////////////////////////////////////////////////////////////////////////////
	} // si hay subcategorias
	//} // si esta cat tiene subcat
	$cat->MoveNext();
	} // cat primer nivel
	/////////////////////////////////////////////////////////////////////////////////////





	
	?></div>
<?php


	
	} /// fin si existen categorias de primer nivel
	
	
}




function FE_categorias_menu_pie($skin = array())
{
	global $conn, $modulos;
	$id_grupo = (isset($skin["id_grupo"])) ? $skin["id_grupo"] : 1;
	$level = (isset($skin["level"])) ? $skin["level"] : 1;
	$idioma = (isset($skin["idioma"])) ? $skin["idioma"] : 1;
	$activa = "AND " . preDB . "contenido.activa = 1";
	$categorias = new categorias;
	if(!empty($skin["indice"])){
		$id_cat = (int) $skin["indice"];
	}else{
		$id_cat = (int) $_SESSION['sess_id_cat'];
	}
	if($level == 3 AND isset($id_cat) AND !empty($id_cat)){
		/////////// determina la categoria de primer nivel para otro nivel
		$categorias->primer_nivel($id_cat);
		/////////// categorias a partir de segundo nivel
		if(!empty($categorias->idSegundoNivel)){
			$cat = $categorias->cat($id_grupo, $categorias->idSegundoNivel, $idioma, $activa);	
		}
	}else if($level == 2 AND isset($id_cat) AND !empty($id_cat)){
		/////////// determina la categoria de primer nivel para otro nivel
		$categorias->primer_nivel($id_cat);
		/////////// categorias a partir de segundo nivel
		$cat = $categorias->cat($id_grupo, $categorias->idPrimerNivel, $idioma, $activa);	
	}else if($level == 1){
		/////////// categorias de primer nivel
		$cat = $categorias->cat($id_grupo, 0, $idioma, $activa);
	}else if($level == 0 AND isset($id_cat) AND !empty($id_cat)){
		/////////// categorias pertenecientes al id_cat circulante
		$cat = $categorias->cat($id_grupo, $id_cat,  $idioma, $activa);
	}
	
	///////////// array de subcategorias
	$sublevel = $categorias->sublevel($id_cat, $activa);
	///////////// fin array de subcategorias

	if($categorias->num_cat > 0){ /// si existen categorias de primer nivel
	?><div id="menuIzquierda" style="padding-right:10px;">
	<table border="0" cellpadding="0" cellspacing="0" class="pie_capital">
  <tr>
    	<?php
	/////////////////////////////////////
	// HOME /////////////////////////////
	/////////////////////////////////////
	if(!empty($skin["paginaHome"])){
	$link = $skin["paginaHome"] . urlConcat($skin["paginaHome"]) . "id_cat=0";
	
	?>
    <td><img src="../images/ico_home.jpg" width="21" height="21" /></td>
    <td height="10"><a href="<? echo $link ?>" class="<? if($id_cat == 0){echo $skin['classActual'];}else{echo $skin['class'];} ?>"><? echo tex_raiz ?></a></td><?php

	} /// fin si home
  ?>
  <td><img src="../images/ico_sep_vertical_pie.jpg" width="21" height="21" /></td>
    <td><img src="../images/ico_sitemap.jpg" width="21" height="21" /></td>
    <td><a href="mapa_sitio.php" class="pie_capital">MAPA DEL SITIO</a></td>
   <?Php   
	/////////////////////////////////////
	// PRIMER NIVEL /////////////////////
	/////////////////////////////////////
	$mi_cont=0;
	while(!$cat->EOF){ // cat primer nivel
	$mi_cont++;
	$temp_link = (!empty($modulos['CONTENIDO']['grupo'][$cat->fields['id_tipo']]['url'])) ? $modulos['CONTENIDO']['grupo'][$cat->fields['id_tipo']]['url'] : $skin["paginaDeContenido"];
	$link = $temp_link . urlConcat($temp_link) . "id_cat=" . $cat->fields['id_contenido'];
	/////////////////////////////////////////////////////////////////////////////////////
	
	$arrDatos = split("\[_VSD_\]",$cat->fields['dato']);

	?>
    <td><img src="../images/ico_sep_vertical_pie.jpg" width="21" height="21" /></td>
    <?Php if($mi_cont==1){ ?>
    	<td><img src="../images/ico_mail.jpg" width="21" height="21" /></td>
     <? } ?>
    <td><a href="<? echo $link ?>" class="<? if($id_cat == $cat->fields['id_contenido']){echo $skin['classActual'];}else{echo $skin['class'];} ?>"><? echo $arrDatos[0] ?></a></td>
	    
<?php
	/////////////////////////////////////////////////////////////////////////////////////
	$cat->MoveNext();
	} // cat primer nivel
	/////////////////////////////////////////////////////////////////////////////////////
	?>
      </tr>
</table>
    </div>
<?php


	
	} /// fin si existen categorias de primer nivel
	
	
}
?>