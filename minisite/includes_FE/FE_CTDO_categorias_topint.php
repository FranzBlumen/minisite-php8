<?
/*
$id_grupo		= 	id de grupo de categorias
$level			= 	0 - arma menu a partir de id_cat circulante
					1 - arma menu a partir de primer nivel - default
					2 - arma menu a partir de segundo nivel
					3 - arma menu a partir de tercer nivel
$idioma			=	id de idioma en session

$skin["paginaHome"]			=	link a home
$skin["indice"]				=	id de categoria a partir de la cual generar el menu
$skin["classActual"]		=	id del li seleccionado actualmente
$skin["class"]				=	id div principal
$skin["paginado"]			=	cantidad de categorias a mostrar
$skin["paginaDeContenido"]	=	hoja de contenido default

*/

function FE_categorias_topint($skin = array())
{
	global $conn, $modulos;
	
	$id_grupo = (isset($skin["id_grupo"])) ? $skin["id_grupo"] : 0;
	$level = (isset($skin["level"])) ? $skin["level"] : 1;
	$idioma = (isset($skin["idioma"])) ? $skin["idioma"] : 1;
	
	
	
	$paginado = !empty($skin["paginado"]) ? $skin["paginado"] : 0;
	
	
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
			$cat = $categorias->cat($id_grupo, $categorias->idSegundoNivel, $idioma, $activa, $paginado);	
		}
	}else if($level == 2 AND isset($id_cat) AND !empty($id_cat)){
		/////////// determina la categoria de primer nivel para otro nivel
		$categorias->primer_nivel($id_cat);
		/////////// categorias a partir de segundo nivel
		$cat = $categorias->cat($id_grupo, $categorias->idPrimerNivel, $idioma, $activa, $paginado);	
	}else if($level == 1){
		/////////// categorias de primer nivel
		$cat = $categorias->cat($id_grupo, 0, $idioma, $activa, $paginado);
	}else if($level == 0 AND isset($id_cat) AND !empty($id_cat)){
		/////////// categorias pertenecientes al id_cat circulante
		$cat = $categorias->cat($id_grupo, $id_cat,  $idioma, $activa, $paginado);
	}
	
	///////////// array de subcategorias
	$sublevel = $categorias->sublevel($id_cat, $activa);
	///////////// fin array de subcategorias
		
	if($categorias->num_cat > 0){ /// si existen categorias de primer nivel
	
	
	?><div id="<? echo $skin['class'] ?>"><ul><?php
	
	
	/*echo $categorias->registro_total . " registro total<br />";
	echo $categorias->registro . " registro<br />";
	echo $categorias->registro_al . " registro al<br />";
	echo $categorias->mover_primero . " mover primero<br />";
	echo $categorias->mover_anterior . " mover anterior<br />";
	echo $categorias->mover_siguiente . " mover siguiente<br />";
	echo $categorias->mover_ultimo . " mover ultimo<br />";*/
	
	$QUERY_STRING_ACTUAL = $_SERVER['PHP_SELF'] . urlConcat($_SERVER['PHP_SELF']) . $_SERVER['QUERY_STRING'];
	
	
	////////////////////////////////////////////////
	///// anterior /////////////////////////////////
	if($categorias->registro > 1){
		
	?><li><a href="<?php echo $QUERY_STRING_ACTUAL . urlConcat($QUERY_STRING_ACTUAL) . "movercat=" . $categorias->mover_anterior; ?>"><span>&laquo;&laquo;</span></a></li><?php

	}
		
  
  	////////////////////////////////////////////////
	///// HOME /////////////////////////////////////
	if(!empty($skin["paginaHome"])){
  	$link = $skin["paginaHome"] . urlConcat($skin["paginaHome"]) . "id_cat=0";

  	?><li<? if($id_cat == 0){echo " id=\"" . $skin['classActual'] . "\"";} ?>><a href="<? echo $link ?>"><span><? echo tex_raiz ?></span></a></li><?php

  	} /// fin si home
  
  
  
  
  
	////////////////////////////////////////////////
	///// CATEGORIAS ///////////////////////////////
	while(!$cat->EOF){ // cat primer nivel
		
		$temp_link = (!empty($modulos['CONTENIDO']['grupo'][$cat->fields['id_tipo']]['url'])) ? $modulos['CONTENIDO']['grupo'][$cat->fields['id_tipo']]['url'] : $skin["paginaDeContenido"];
		$link = $temp_link . urlConcat($temp_link) . "id_cat=" . $cat->fields['id_contenido'];
		/////////////////////////////////////////////////////////////////////////////////////
		$arrDatos = split("\[_VSD_\]",$cat->fields['dato']);
			  
		?><li<? if($id_cat == $cat->fields['id_contenido'] || $categorias->idPrimerNivel == $cat->fields['id_contenido'] || $categorias->idSegundoNivel == $cat->fields['id_contenido']){echo " id=\"" . $skin['classActual'] . "\"";} ?>><a href="<? echo $link ?>"><span><? echo $arrDatos[0] ?></span></a></li><?php
		
		$cat->MoveNext();
	} // cat primer nivel

  
  
	////////////////////////////////////////////////
	///// siguiente ////////////////////////////////
	if($categorias->registro_al < $categorias->registro_total){
	
	?><li><a href="<?php echo $QUERY_STRING_ACTUAL . urlConcat($QUERY_STRING_ACTUAL) . "movercat=" . $categorias->mover_siguiente; ?>"><span>&raquo;&raquo;</span></a></li><?php
	
	}
	
	
	?></ul></div><?php
	
} /// fin si existen categorias de primer nivel
	
	
}
?>
