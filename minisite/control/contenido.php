<?

require_once("../includes/session.php");
require_once("../includes/config.php");

require_once('../componentes/swfUpload/classSwfUploadManager.php');
$oSwfUpload=new swfUploadManager();
$oSwfUpload->translate(); 

//print_r($_FILES);
//print_r($_POST);

include("../componentes/categorias.php");
include("../componentes/mailer.php");
include("../componentes/fileup.php");
include("../componentes/paging.php");
include("../includes/categorias_menu.php");
include("../includes/categorias_menu_combo.php");
include("../includes/categorias_combo_relaciones.php");
include("../editor_fck/fckeditor.php");



include("../includes/listado.php");

//////////////////// session id_cat para cada grupo del modulo CONTENIDO ///////////
if(isset($_GET['id_grupo'])){
	
	if(isset($_SESSION['sess_id_grupo']) && $_SESSION['sess_id_grupo'] != $_GET['id_grupo']){
		$_GET['id_cat'] = 0;
	}
	$id_grupo = $_SESSION['sess_id_grupo'] = (int) $_GET['id_grupo'];
	$_SESSION['sess_idContenidos'] = (isset($modulos['CONTENIDO']['grupo'][$id_grupo]['contenidos'])) ? (int) $modulos['CONTENIDO']['grupo'][$id_grupo]['contenidos'] : 0;

}else if(isset($_SESSION['sess_id_grupo'])){
	$id_grupo = $_SESSION['sess_id_grupo'];
}else{
	$id_grupo = "";
}



if(isset($_GET['tipoObj'])){
	$tipoObj = $_SESSION['sess_tipoObj'] = (int) $_GET['tipoObj'];

}else if(isset($_SESSION['sess_tipoObj'])){
	$tipoObj = $_SESSION['sess_tipoObj'];
}else{
	$tipoObj = "";
}


if(isset($id_grupo) && isset($_SESSION['sess_idioma'])){

	
	if(!isset($_GET['id_cat']) && !isset($_SESSION['sess_id_cat_BO'])){

		$id_cat = $_SESSION['sess_id_cat_BO'] = 0;

	}else if(isset($_GET['id_cat'])){

		$id_cat = $_SESSION['sess_id_cat_BO'] = (int) $_GET['id_cat'];

	}else{

		$id_cat = $_SESSION['sess_id_cat_BO'];

	}
	
	if(isset($_GET['id_traduccion'])){
		$id_traduccion = $_SESSION['sess_id_traduccion'] = (int) $_GET['id_traduccion'];
		$rs = $conn->Execute("SELECT * FROM " . preDB . "idiomas WHERE id_idioma = " . $id_traduccion);
		if(!$rs->RecordCount() > 0){
			$id_traduccion = 1;
		}
		$rs->Close();
	}else if(!isset($_SESSION['sess_id_traduccion'])){
		$id_traduccion = $_SESSION['sess_id_traduccion'] = $_SESSION['sess_idioma'];
	}else{
		$id_traduccion = $_SESSION['sess_id_traduccion'];
	}

}
$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE id_contenido = ".$id_cat);
if($rs->RecordCount() > 0){
	$id_tipo = $_SESSION['sess_id_tipo'] = $rs->fields['id_tipo'];
}
$rs->Close();



if(isset($_POST['modificar_traduccion'])){
	$_SESSION['sess_modificar_traduccion'] = $_POST['modificar_traduccion'];
}else if(!isset($_SESSION['sess_modificar_traduccion'])){
	$_SESSION['sess_modificar_traduccion'] = "actual";
}

////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////
// opciones modAccion
// CTDO_HOJAS		->	ver categoria
// CTDO_HOJAS_ALTA	->	alta de contenido
// CTDO_OBJETOS		->	ver objetos
// CTDO_OBJETOS_ALTA		->	alta de objetos
// CTDO_ENCUESTAS		->	ver encuestas
if(!empty($_GET['modAccion'])){
	$modAccion = $_SESSION['sess_modAccion'] = $_GET['modAccion'];
	//setcookie( "versado[sess_modAccion]", trim ($_GET['modAccion']), time()+2592000 );

}else if(!empty($_SESSION['sess_modAccion'])){
	$modAccion = $_SESSION['sess_modAccion'];
}else{
	//$modAccion = $_SESSION['sess_modAccion'] = "CTDO_HOJAS";
	header("location:../control/logout.php");

}


switch ($modAccion){
case "CTDO_OBJETOS":
	require_once("contenido/objetos_accion_tipo0.php");
	require_once("contenido/objetos_accion_tipo_1_2.php");
	require_once("contenido/categorias_accion_formularios.php");
	break;
case "CTDO_OBJETOS_ALTA":
	if(!tienePermisos("CONTENIDO", "objetos", $tipoObj, "C")){
		header("location:" . $menu[1]['url'] . "?idm=1");
	}else{
		require_once("contenido/objetos_accion_alta.php");
	}
	break;
case "CTDO_HOJAS":
	if(!tienePermisos("CONTENIDO", "grupos", $id_grupo, "V")){
		header("location:" . $menu[1]['url'] . "?idm=1");
	}else{
		require_once("contenido/categorias_accion_contenido.php");
		require_once("contenido/categorias_accion_banners.php");
		require_once("contenido/categorias_accion_relaciones.php");
		require_once("contenido/categorias_accion_formularios.php");
		require_once("contenido/categorias_accion_tipo0.php");
		require_once("contenido/categorias_accion_tipo_1_2.php");
	}
	break;
case "CTDO_HOJAS_ALTA":
	if(!tienePermisos("CONTENIDO", "grupos", $id_grupo, "C")){
		header("location:" . $menu[1]['url'] . "?idm=1");
	}else{
		require_once("contenido/categorias_accion_alta.php");
	}
	break;
case "CTDO_OBJETOS_LISTA":
	if(!tienePermisos("CONTENIDO", "objetos", $tipoObj, "V")){
		header("location:" . $menu[1]['url'] . "?idm=1");
	}else{
		require_once("contenido/objetos_lista_accion.php");
	}
	break;
case "CTDO_OBJETOS_LISTA_EDICION":
	if(!tienePermisos("CONTENIDO", "objetos", $tipoObj, "E") && !tienePermisos("CONTENIDO", "objetos", $tipoObj, "V")){
		header("location:" . $menu[1]['url'] . "?idm=1");
	}else{
		require_once("contenido/objetos_accion_tipo0.php");
		require_once("contenido/objetos_accion_tipo_1_2.php");
		require_once("contenido/categorias_accion_formularios.php");
	}
	break;
case "CTDO_OBJETOS_LISTA_ALTA":
	if(!tienePermisos("CONTENIDO", "objetos", $tipoObj, "C")){
		header("location:" . $menu[1]['url'] . "?idm=1");
	}else{
		require_once("contenido/objetos_accion_alta.php");
	}
	break;
case "CTDO_OBJETOS_LISTA_UBICACION":
	if(!tienePermisos("CONTENIDO", "objetos", $tipoObj, "E") && !tienePermisos("CONTENIDO", "objetos", $tipoObj, "V")){
		header("location:" . $menu[1]['url'] . "?idm=1");
	}else{
		require_once("contenido/objetos_lista_accion.php");
	}
	break;
case "CTDO_ENCUESTAS":
	if(!tienePermisos("CONTENIDO", "encuestas", 0, "E") && !tienePermisos("CONTENIDO", "encuestas", 0, "V")){
		header("location:" . $menu[1]['url'] . "?idm=1");
	}else{
		require_once("contenido/ctdo_accion_encuestas.php");
	}
	break;
}
////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////

?>
<html>
<head>
<?php include("../includes/meta_tags.php"); ?>
<title><? echo tit_pagina ?> | Administraci&oacute;n</title>
</head>
<body>
<table width="100%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="100%" class="td_col_hoja"><table width="100%" height="100%"  border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td colspan="3" bgcolor="#000000" class="titulo_ext" style="padding:5px;"><? echo tit_pagina ?></td>
      </tr>
      <tr>
        <td height="1" colspan="3"><? include("../includes/menu.php"); ?></td>
      </tr>
      <tr>
        <td height="50" colspan="3" align="center" class="td_col_encabezado"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="170" style="padding-left:20px;"><?php
            
			if(isset($menu[$id_menu]["icono"]) && is_file($menu[$id_menu]["icono"])){
			
			?><img src="<? echo $menu[$id_menu]["icono"] ?>"><?
					
			}else{
				echo "&nbsp;";
			}
			
			?></td>
            <td><div class="titulo"><? echo $tit_modulo; ?></div>
                <div class="titulo_ext">
                  <? if(!empty($subtit_modulo)){echo $subtit_modulo;} ?>
                </div>
              <div>
                  <? include("../includes/menu_msg.php"); ?>
              </div></td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td width="100%" align="center" valign="top" bgcolor="#FFFFFF" style="padding:10px;"><table width="98%" height="100%"  border="0" cellpadding="0" cellspacing="0">
          <tr>
            <?
			if(!empty($modulos['CONTENIDO']['grupo'][$id_grupo]['crearCategorias']) && $modAccion != "CTDO_PERMISOS" && $modAccion != "CTDO_OBJETOS_LISTA" && $modAccion != "CTDO_OBJETOS_LISTA_ALTA" && $modAccion != "CTDO_OBJETOS_LISTA_EDICION" && $modAccion != "CTDO_OBJETOS_LISTA_UBICACION" && $modAccion != "CTDO_ENCUESTAS"){ /// si esta permitido crear categorias
			?>
			<td width="180px" valign="top"><?

			$catLevel						= 	1;
			$catIdioma						=	$_SESSION['sess_id_traduccion']; //$_SESSION['sess_idioma'];

			$skin["align"]				=	"left";
			$skin["paginaDeContenido"]	=	"contenido.php?modAccion=CTDO_HOJAS";
			$skin["estilo0"]			=	"menu_categorias";
			$skin["class0"]				=	"trNormal2";
			$skin["classOver0"]			=	"trOver";

			$skin["classActual"]		=	"trSelected";

			$skin["estilo1"]			=	"menu_categorias";
			$skin["class1"]				=	"trNormal1";
			$skin["classOver1"]			=	"trOver";

			$skin["estilo2"]			=	"menu_categorias";
			$skin["class2"]				=	"trNormal1";
			$skin["classOver2"]			=	"trOver";

			$skin["estilo3"]			=	"menu_categorias";
			$skin["class3"]				=	"trNormal1";
			$skin["classOver3"]			=	"trOver";

			$activa = "";

			categorias_menu($id_grupo, $catLevel, $catIdioma, $skin, $activa);

			?></td>
            <td width="1" background="../control_images/div_vert.gif" style="background-repeat:repeat-y"><img src="../control_images/spacer.gif" width="2" height="1"></td>
            <?
			} /// fin si esta permitido crear categorias
			?>
			<td height="100%" align="right" valign="top"><table width="99%" height="100%"  border="0" cellpadding="0" cellspacing="0">
			  <tr>
                <td height="100%" align="center" valign="top"><?php

				switch ($modAccion){
					////////////////////////////////////////////////////////////////////////////////////////////////
					////////////////////////////////////////////////////////////////////////////////////////////////
					case "CTDO_HOJAS": // ver / editar contenido, home de grupo

						//echo "CTDO_HOJAS";
						require_once("contenido/categorias.php");


						//if(empty($_SESSION[$_SESSION['sess_idioma'] . '_id_cat_' . $id_grupo])){
						if(empty($_SESSION['sess_id_cat_BO'])){
						
						echo "<form name=\"form1\" method=\"post\" action=\"" . $_SERVER['PHP_SELF'] . "\">";

							

						$var_listado = "itemCategorias";
						$var_listado_accion = "itemCategorias";
						
						$urlArgumentos = "urlModulo=../control/contenido/categorias_accion_contenido.php&tipoList=".$var_listado_accion."&id_grupo=".$id_grupo."&id_traduccion=".$id_traduccion;
						listadoAJAX($var_listado, $urlArgumentos);

						



						echo "<input name=\"dummy_envio\" type=\"text\" id=\"dummy_envio\" style=\"visibility:hidden\" value=\"false\" size=\"2\">";
						echo "</form>";

						}else{

							////////////////////// Modulo edicion de categorias //////////////
							categoria();
							//////////////////////////////////////////////////////////////////

						}

						break;

					////////////////////////////////////////////////////////////////////////////////////////////////
					////////////////////////////////////////////////////////////////////////////////////////////////
					case "CTDO_HOJAS_ALTA":
						//echo "CTDO_HOJAS_ALTA";
						require_once("contenido/categorias_alta.php");
						categoria();

						break;

					////////////////////////////////////////////////////////////////////////////////////////////////
					////////////////////////////////////////////////////////////////////////////////////////////////
					case "CTDO_OBJETOS":
						//echo "CTDO_OBJETOS";
						require_once("contenido/objetos.php");
						objeto();

						break;

					////////////////////////////////////////////////////////////////////////////////////////////////
					////////////////////////////////////////////////////////////////////////////////////////////////
					case "CTDO_OBJETOS_ALTA":
						//echo "CTDO_OBJETOS_ALTA";
						require_once("contenido/objetos_alta.php");
						objeto();

						break;

					////////////////////////////////////////////////////////////////////////////////////////////////
					////////////////////////////////////////////////////////////////////////////////////////////////
					case "CTDO_OBJETOS_LISTA":

						//echo "CTDO_OBJETOS_LISTA";
						echo "<form name=\"form1\" method=\"post\" action=\"" . $_SERVER['PHP_SELF'] . "\">";

						$var_listado = "item" . $tipoObj;
						$var_listado_accion = "listObjLista";
						
						$urlArgumentos = "urlModulo=../control/contenido/objetos_lista_accion.php&tipoList=".$var_listado_accion."&id_grupo=".$id_grupo."&id_traduccion=".$id_traduccion."&tipoObj=".$tipoObj."&id_cat=".$id_cat;
						listadoAJAX($var_listado, $urlArgumentos);

						
						
						echo "<input name=\"dummy_envio\" type=\"text\" id=\"dummy_envio\" style=\"visibility:hidden\" value=\"false\" size=\"2\">";
						echo "</form>";

						break;

					////////////////////////////////////////////////////////////////////////////////////////////////
					////////////////////////////////////////////////////////////////////////////////////////////////
					case "CTDO_OBJETOS_LISTA_EDICION":
					//echo "CTDO_OBJETOS_LISTA_EDICION";
						require_once("contenido/objetos.php");
						objeto();

						break;

					////////////////////////////////////////////////////////////////////////////////////////////////
					////////////////////////////////////////////////////////////////////////////////////////////////
					case "CTDO_OBJETOS_LISTA_ALTA":
					//echo "CTDO_OBJETOS_LISTA_ALTA";
						require_once("contenido/objetos_alta.php");
						objeto();

						break;

					////////////////////////////////////////////////////////////////////////////////////////////////
					////////////////////////////////////////////////////////////////////////////////////////////////
					case "CTDO_OBJETOS_LISTA_UBICACION":
						//echo "CTDO_OBJETOS_LISTA_UBICACION";
						require_once("contenido/objetos_lista_ubicacion.php");

						break;

					////////////////////////////////////////////////////////////////////////////////////////////////
					////////////////////////////////////////////////////////////////////////////////////////////////
					case "CTDO_ENCUESTAS":

						require_once("contenido/ctdo_encuestas.php");
						break;
						
					////////////////////////////////////////////////////////////////////////////////////////////////
					////////////////////////////////////////////////////////////////////////////////////////////////
					case "CTDO_PERMISOS":

						require_once("contenido/ctdo_permisos.php");
						break;

				}

				?></td>
			  </tr>
            </table></td>
          </tr>
        </table></td>
        <td width="1" background="../control_images/div_vert.gif" style="background-repeat:repeat-y"><img src="../control_images/spacer.gif" width="2" height="1"></td>
        <td align="center" valign="top"><? include("../includes/menu_sub.php"); ?></td>
      </tr>
      <tr>
        <td height="1" colspan="3" background="../control_images/div_hor_pie.gif"><img src="../control_images/div_hor_pie.gif" width="12" height="2"></td>
      </tr>
      <tr>
        <td height="1" colspan="3" background="../control_images/pie.jpg" style="background-repeat:repeat-x"><? include("../includes/pie.php"); ?></td>
      </tr>
      <tr>
        <td height="1" colspan="3" background="../control_images/div_hor_pie.gif"><img src="../control_images/div_hor_pie.gif" width="12" height="2"></td>
      </tr>      
    </table></td>
  </tr>
</table>
<?
require_once('../componentes/swfUpload/classSwfUploadManager.php');
$oSwfUpload=new swfUploadManager();
$oSwfUpload->generarObjsUpload();
?>
</body>
</html>