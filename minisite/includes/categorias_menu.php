<?
/*
$id_grupo		= 	id de grupo de categorias
$level			= 	0 - arma menu a partir de id_cat circulante
					1 - arma menu a partir de primer nivel - default
					2 - arma menu a partir de segundo nivel
$idioma			=	id de idioma en session
$activa			=	si es administrador pasar ""

$skin["align"]				=	left, right
$skin["paginaDeContenido"]	=	url de los links
$skin["classActual"]		=	estilo celda seleccionada
$skin["estilo0"]			=	estilo css nivel 0
$skin["class0"]				=	estilo celda normal
$skin["classOver0"]			=	estilo celda over
			
$skin["estilo1"]			=	"menu_sub"; categoria interna actual
$skin["class1"]				=	estilo celda normal
$skin["classOver1"]			=	estilo celda over
	
$skin["estilo2"]			=	"menu_sub"; categorias internas
$skin["class2"]				=	estilo celda normal
$skin["classOver2"]			=	estilo celda over
	
$skin["estilo3"]			=	"menu_sub"; sub categorias
$skin["class3"]				=	estilo celda normal
$skin["classOver3"]			=	estilo celda over
*/

function categorias_menu($id_grupo = 0, $level = 1, $idioma = 1, $skin, $activa = "-1")
{
	global $conn;
	
	if($activa === "-1"){
			$activa = "AND activa = 1";
	}

	//$id_cat = !empty($_SESSION[$_SESSION['sess_idioma'] . '_id_cat_' . $id_grupo]) ? (int) $_SESSION[$_SESSION['sess_idioma'] . '_id_cat_' . $id_grupo] : 0;
	$id_cat = !empty($_SESSION['sess_id_cat_BO']) ? $_SESSION['sess_id_cat_BO'] : 0;
	
	$categorias = new categorias;
	if($level == 2 AND isset($id_cat) AND !empty($id_cat)){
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


	
?>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <?
  $link = $skin["paginaDeContenido"] . urlConcat($skin["paginaDeContenido"]) . "id_cat=0";
  ?>
  <tr class="<? if($id_cat == 0){echo $skin['classActual'];}else{echo $skin['class0'];} ?>" onmouseover="trOver(this, '<? echo $skin['classOver0'] ?>', '<? echo $skin['classActual'] ?>')" onmouseout="trOut(this, '<? echo $skin['class0'] ?>', '<? echo $skin['classActual'] ?>')" onclick="trClickMenu(this);" >
    <td height="20" align="<? echo $skin['align'] ?>"><a href="<? echo $link ?>" class="menu_sub"><b><? echo tex_raiz ?></b></a></td>
  </tr>
  <tr>
    <td align="<? echo $skin['align'] ?>"><img src="../control_images/spacer.gif" width="100" height="2"></td>
  </tr>
  <?
  
  while(!$cat->EOF){ // cat primer nivel
  $link = $skin["paginaDeContenido"] . urlConcat($skin["paginaDeContenido"]) . "id_cat=" . $cat->fields['id_contenido'];
  /////////////////////////////////////////////////////////////////////////////////////
  
  
  $arrDatos = split("\[_VSD_\]",$cat->fields['dato']);
  ?>
  <tr class="<? if($id_cat == $cat->fields['id_contenido']){echo $skin['classActual'];}else{echo $skin['class0'];} ?>" onmouseover="trOver(this, '<? echo $skin['classOver0'] ?>', '<? echo $skin['classActual'] ?>')" onmouseout="trOut(this, '<? echo $skin['class0'] ?>', '<? echo $skin['classActual'] ?>')" onclick="trClickMenu(this);" >
    <td height="16" align="<? echo $skin['align'] ?>"><a href="<? echo $link ?>" class="<? echo $skin["estilo0"] ?>"><img src="" width="5" height="16" alt="" class="td_col_fondoPagina" align="absmiddle" border="0"> <? if($id_cat == $cat->fields['id_contenido']){echo "<b>";} ?><? echo $arrDatos[0] ?><? if($id_cat == $cat->fields['id_contenido']){echo "</b>";} ?></a></td>
  </tr>
  <tr>
    <td align="<? echo $skin['align'] ?>"><img src="../control_images/spacer.gif" width="100" height="2"></td>
  </tr>
  <?
  
  /////////////////////////////////////////////////////////////////////////////////////
  if($cat->fields['id_contenido'] == $sublevel[0] && isset($sublevel[0])){ //// si esta cat tiene subcat 
  ?>
  <? 
  	if(isset($sublevel[1])){
	$arr_cat = $sublevel[1];
	for ($i = (count($arr_cat)-1); $i >= 0; $i--){ /// loop cat interiores
	$link = $skin["paginaDeContenido"] . urlConcat($skin["paginaDeContenido"]) . "id_cat=" . $arr_cat[$i][0];
  /////////////////////////////////////////////////////////////////////////////////////
  
  ?>
  <tr class="<? if($id_cat == $arr_cat[$i][0]){echo $skin['classActual'];}else if ($i == 0){echo $skin['class1'];}else{echo $skin['class2'];} ?>" onmouseover="trOver(this, '<? if ($i == 0){echo $skin['classOver1'];}else{echo $skin['classOver2'];} ?>', '<? echo $skin['classActual'] ?>')" onmouseout="trOut(this, '<? if($id_cat == $arr_cat[$i][0]){echo $skin['classActual'];}else if ($i == 0){echo $skin['class1'];}else{echo $skin['class2'];} ?>', '<? echo $skin['classActual'] ?>')" onclick="trClickMenu(this);" >
    <td height="16" align="<? echo $skin['align'] ?>" style="padding-left:8"><a href=<? echo $link; ?> class="<? if ($i == 0){echo $skin["estilo1"];}else{echo $skin["estilo2"];} ?>"><? if($id_cat == $arr_cat[$i][0]){echo "<b>";} ?><? if($i == 0){echo "&raquo; ";}?><? echo $arr_cat[$i][1] ?><? if($id_cat == $arr_cat[$i][0]){echo "</b>";} ?></a></td>
  </tr>
  <tr>
    <td align="<? echo $skin['align'] ?>"><img src="../control_images/spacer.gif" width="100" height="2"></td>
  </tr>
  <? 
  	if($i == 0){ /// si ultima 
  ?>
  <?
  
  /////////////////////////////////////////////////////////////////////////////////////
  	} // si ultima 
  ?>
  <? 
  	} // loop cat interiores
	} // si isset($sublevel[1])
  ?>
  <?
  $categoria_siguiente = $categorias->ultima_cat($id_cat, $cat->fields['id_contenido'], $activa);
	$sub_cat = $categorias->sub_cat($categoria_siguiente, $activa);
	if($sub_cat->RecordCount() > 0){ ////// si hay subcategorias
  ?>
  <?
  while(!$sub_cat->EOF){ //// listado de subcategorias	
  $link = $skin["paginaDeContenido"] . urlConcat($skin["paginaDeContenido"]) . "id_cat=" . $sub_cat->fields['id_contenido'];
  /////////////////////////////////////////////////////////////////////////////////////
  $arrDatosSub = split("\[_VSD_\]",$sub_cat->fields['dato']);
  ?>
  <tr class="<? if($id_cat == $sub_cat->fields['id_contenido']){echo $skin['classActual'];}else{echo $skin['class3'];} ?>" onmouseover="trOver(this, '<? echo $skin['classOver3'] ?>', '<? echo $skin['classActual'] ?>')" onmouseout="trOut(this, '<? if($id_cat == $sub_cat->fields['id_contenido']){echo $skin['classActual'];}else{echo $skin['class3'];} ?>', '<? echo $skin['classActual'] ?>')" onclick="trClickMenu(this);" >
    <td height="16" align="<? echo $skin['align'] ?>" style="padding-left:16"><a href=<? echo $link; ?> class="<? echo $skin["estilo3"] ?>">&#8226; <? if($id_cat == $sub_cat->fields['id_contenido']){echo "<b>";} ?><? echo $arrDatosSub[0]; ?><? if($id_cat == $sub_cat->fields['id_contenido']){echo "</b>";} ?></a></td>
  </tr>
  <tr>
    <td align="<? echo $skin['align'] ?>"><img src="../control_images/spacer.gif" width="100" height="2"></td>
  </tr>
  <?
  $sub_cat->MoveNext();
  } // listado de subcategorias  
  ?>
  <?
  
  /////////////////////////////////////////////////////////////////////////////////////
  } // si hay subcategorias
  ?>
  <?
  } // si esta cat tiene subcat
  ?>
  <?
  $cat->MoveNext();
  } // cat primer nivel
  /////////////////////////////////////////////////////////////////////////////////////
	
  ?>
  <tr>
    <td align="<? echo $skin['align'] ?>">&nbsp;</td>
  </tr>
</table>
<?
	
	
	
	} /// fin si existen categorias de primer nivel
	
	
}
?>