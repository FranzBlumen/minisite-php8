<?
/*
$id_grupo		= 	id de grupo de categorias
$level			= 	0 - arma menu a partir de id_cat circulante
					1 - arma menu a partir de primer nivel - default
					2 - arma menu a partir de segundo nivel
$idioma			=	id de idioma en session

*/

function FE_downloads($id_cat = 0, $id_ficha = 1)
{
	global $conn;
	
	///////////////////////////// CONFIG ////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////////////////////////////
	$skin["campoNombre"]		=	0;			//id_campo donde se encuentra el archivo
	$skin["campoDescripcion"]	=	1;			//id_campo donde se encuentra el archivo
	$skin["campoArchivo"]		=	2;			//id_campo donde se encuentra el archivo
	
	$skin["estiloTitulo"]		=	"subtitulo";			//estilo titulo

	$skin["classTitulo"]		=	"subtitulo_obj";		//estilo celda normal
	$skin["classTituloOver"]	=	"subtituloOver_obj";		//estilo celda normal
	$skin["classDescripcion"]	=	"parrafo_obj";		//estilo celda normal
	$skin["classArchivo"]		=	"copete_obj";		//estilo celda normal
	$skin["classArchivoOver"]	=	"copeteOver_obj";
	/////////////////////////////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////////////////////////////
	
	$id_cat = !empty($id_cat) ? $id_cat : !empty($_SESSION['sess_id_cat']) ? $_SESSION['sess_id_cat'] : 0;
	$id_traduccion = $_SESSION['sess_id_traduccion'];
	
	$cat = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . $id_cat . " AND " . preDB . "contenido_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "contenido_traduccion.id_idioma = " . $id_traduccion);
	
	if($cat->RecordCount() > 0){ // si hay categorias relacionadas
	
		?><!--<div id="downloads">--><table width="100%" border="0" cellspacing="0" cellpadding="0">
		  <tr>
			<td class="<? echo $skin["estiloTitulo"] ?>"><?php echo tex_downloads ?></td>
		  </tr>
		  <tr>
			<td><img src="../images/spacer.gif" width="100" height="5" alt="" /></td>
		  </tr>
		  <?
		  
		  while(!$cat->EOF){ // cat primer nivel
		  /////////////////////////////////////////////////////////////////////////////////////
		  $arrDatos = split("\[_VSD_\]",$cat->fields['dato']);
		  $ext = strrchr($arrDatos[$skin["campoArchivo"]], ".");
		  
		  $archivoURL = "../contenido/categorias/" . $arrDatos[$skin["campoArchivo"]];
		  if(is_file($archivoURL)){
			//$linkDownload = "../includes/downloads.php?down=" . $archivoURL . "&titulo=" . urlencode($arrDatos[$skin["campoArchivo"]]);
			$linkDownload = $archivoURL;
			$imgExtension = "<img src=\"" . icono($ext,32) . "\" border=\"0\" hspace=\"5\" />";
		  }else{
			$linkDownload = "#";
			$imgExtension = "";
		  }
		  
		  ?>
		  <tr>
			<td><table width="100%"  border="0" cellspacing="0" cellpadding="0">
			  <tr>
				<td width="8%" rowspan="3" valign="top"><a href="<?php echo $linkDownload ?>" title="<?php echo $arrDatos[$skin["campoArchivo"]] ?>"><?php echo $imgExtension; ?></a>&nbsp;</td>
				<td width="92%" class="<? echo $skin['classTitulo']; ?>"><a href="<?php echo $linkDownload ?>"><?php echo $arrDatos[$skin["campoNombre"]] ?></a></td>		
			  </tr>
			  <tr>
				<td class="<? echo $skin['classDescripcion']; ?>"><?php echo $arrDatos[$skin["campoDescripcion"]] ?></td>		
			  </tr>
			  <tr>
				<td class="<? echo $skin['classArchivo']; ?>"><strong><a href="<?php echo $linkDownload ?>"><?php echo $arrDatos[$skin["campoArchivo"]] ?></a></strong> <span class="<? echo $skin['classDescripcion']; ?>">[<?php echo formato_peso_archivo(peso_archivo($archivoURL), 2) ?>]</span></td>
			  </tr>
			</table></td>
		  </tr>
		  <tr>
			<td><img src="../images/spacer.gif" width="100" height="10" /></td>
		  </tr>
		  <?
		  $cat->MoveNext();
		  } // cat primer nivel
		  $cat->Close();
		  /////////////////////////////////////////////////////////////////////////////////////
			
		  ?>
		  <tr>
			<td>&nbsp;</td>
		  </tr>
		</table><!--</div>--><?
		
		} // fin si hay categorias relacionadas
	
	
}
?>