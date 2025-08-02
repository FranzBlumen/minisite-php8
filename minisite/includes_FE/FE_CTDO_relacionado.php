<?
/*
$id_grupo		= 	id de grupo de categorias
$level			= 	0 - arma menu a partir de id_cat circulante
					1 - arma menu a partir de primer nivel - default
					2 - arma menu a partir de segundo nivel
$idioma			=	id de idioma en session

*/

function FE_relacionado($id_cat = 0)
{
	global $conn, $modulos;
	
	
	///////////////////////////// CONFIG ////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////////////////////////////
	$skin["paginaDeContenido"]	=	"contenido.php";	//hoja de contenido default
	
	$skin["estiloTitulo"]		=	"subtitulo";		//estilo titulo
	
	$skin["class"]				=	"menuRel";			//estilo celda normal
	/////////////////////////////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////////////////////////////
	
	
	$activa = "AND " . preDB . "contenido.activa = 1";
	$id_cat = !empty($id_cat) ? $id_cat : !empty($_SESSION['sess_id_cat']) ? $_SESSION['sess_id_cat'] : 0;
	$id_traduccion = $_SESSION['sess_id_traduccion'];
	
	$cat = $conn->Execute("SELECT * FROM " . preDB . "contenido_relaciones, " . preDB . "contenido, " . preDB . "contenido_traduccion WHERE (" . preDB . "contenido.activa = 1 AND " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido_traduccion.id_idioma = " . $id_traduccion . " AND " . preDB . "contenido_traduccion.id_ficha = 0) AND ((" . preDB . "contenido.id_contenido = " . preDB . "contenido_relaciones.id2 AND " . preDB . "contenido_relaciones.id1 = " . $id_cat . ") OR (" . preDB . "contenido.id_contenido = " . preDB . "contenido_relaciones.id1 AND " . preDB . "contenido_relaciones.id2 = " . $id_cat . " AND " . preDB . "contenido_relaciones.bidireccional =1))");

	if($cat->RecordCount() > 0){ // si hay categorias relacionadas
	
	
	?><div id="menuRelacionado"><?php
	
	//////////////////////////////////////////////
	///// titulo contenido relacionado ///////////
	?><span class="<? echo $skin["estiloTitulo"] ?>"><?php echo FE_tex_relacionado ?></span><?
	
	
	
	
  
	while(!$cat->EOF){ // cat primer nivel
		$temp_link = (!empty($modulos['CONTENIDO']['grupo'][$cat->fields['id_tipo']]['url'])) ? $modulos['CONTENIDO']['grupo'][$cat->fields['id_tipo']]['url'] : $skin["paginaDeContenido"];
		$link = $temp_link . urlConcat($temp_link) . "id_cat=" . $cat->fields['id_contenido'];
		/////////////////////////////////////////////////////////////////////////////////////
		$arrDatos = split("\[_VSD_\]",$cat->fields['dato']);
		  
		
		?><a href="<? echo $link ?>" class="<? echo $skin['class'] ?>" ><? echo $arrDatos[0] ?></a><?
		
		
		$cat->MoveNext();
	} // cat primer nivel

	
	
	?></div><?php
	

} // fin si hay categorias relacionadas
$cat->Close();
	
}
?>