<?
require_once("../includes/session.php");
require_once("../includes/config.php");

include("../componentes/fileup.php");
include("../componentes/paging.php");
include("../editor_fck/fckeditor.php");

if(isset($_GET['tipoUser'])){
	$tipoUser = $_SESSION['sess_tipoUser'] = (int) $_GET['tipoUser'];
	//setcookie( "versado[sess_tipoUser]", $tipoUser, time()+2592000 );

}else if(isset($_SESSION['sess_tipoUser'])){
	$tipoUser = $_SESSION['sess_tipoUser'];
}else{
	$tipoUser = "";
}
if(!isset($_GET['id_user']) && !isset($_SESSION['sess_id_user'])){
	$id_user = $_SESSION['sess_id_user'] = 0;
}else if(isset($_GET['id_user'])){
	$id_user = $_SESSION['sess_id_user'] = (int) $_GET['id_user'];
}else{
	$id_user = $_SESSION['sess_id_user'];
}

if(!empty($_GET['modAccion'])){
	$modAccion = $_SESSION['sess_modAccion'] = $_GET['modAccion'];
	//setcookie( "versado[sess_modAccion]", trim ($_GET['modAccion']), time()+2592000 );
	
}else if(!empty($_SESSION['sess_modAccion'])){
	$modAccion = $_SESSION['sess_modAccion'];
}else{
	header("location:../control/logout.php");
	
}
// opciones modAccion
// CFIG_PERFIL		->	datos de la empresa
// CFIG_IDIOMAS		->	idiomas del sistema
// CFIG_CLIENTES	->	usuarios del sistema
// CFIG_BACKUPS		->	backups de la base de datos
// CFIG_PERMISOS	->	definicion de permisos
switch ($modAccion){
	case "CLIENTES_LISTA":
		if(!tienePermisos("CLIENTES", "clientes", $tipoUser, "V")){
			header("location:" . $menu[1]['url'] . "?idm=1");
		}else{
			require_once("clientes/usuarios_lista_accion.php");
		}
		break;
	case "CLIENTES_LISTA_EDICION":
		if(!tienePermisos("CLIENTES", "clientes", $tipoUser, "E") && !tienePermisos("CLIENTES", "clientes", $tipoUser, "V")){
			header("location:" . $menu[1]['url'] . "?idm=1");
		}else{
			require_once("clientes/usuarios_lista_accion.php");
			require_once("clientes/usuarios_accion_tipo0.php");
			require_once("clientes/usuarios_accion_tipo_1_2.php");
		}
		break;
	case "CLIENTES_LISTA_ALTA":
		if(!tienePermisos("CLIENTES", "clientes", $tipoUser, "C")){
			header("location:" . $menu[1]['url'] . "?idm=1");
		}else{
			require_once("clientes/usuarios_accion_alta.php");
		}
		break;
	case "CLIENTES_USUARIOS_IMPORTAR":
		if(!tienePermisos("CLIENTES", "usuarios", 0, "C")){
			header("location:" . $menu[1]['url'] . "?idm=1");
		}else{
			require_once("clientes/usuarios_accion_importar.php");
		}
		break;
	
}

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
        <td width="100%" align="center" valign="top" bgcolor="#FFFFFF" style="padding:10px;"><?php
		
		switch ($modAccion){
					////////////////////////////////////////////////////////////////////////////////////////////////
					////////////////////////////////////////////////////////////////////////////////////////////////
					case "CLIENTES_LISTA":
						
						echo "<div style=\"width:98%;padding-top:10px;\"><form name=\"form1\" method=\"post\" action=\"" . $_SERVER['PHP_SELF'] . "\">";

						$var_listado = "item" . $tipoUser;
						$var_listado_accion = "listUsrLista";
						
						$urlArgumentos = "urlModulo=../control/clientes/usuarios_lista_accion.php&tipoList=".$var_listado_accion."&id_traduccion=".$id_traduccion."&tipoUser=".$tipoUser."&id_user=".$id_user;
						listadoAJAX($var_listado, $urlArgumentos);

						
						
						echo "<input name=\"dummy_envio\" type=\"text\" id=\"dummy_envio\" style=\"visibility:hidden\" value=\"false\" size=\"2\">";
						echo "</form></div>";
						break;
						
					////////////////////////////////////////////////////////////////////////////////////////////////
					////////////////////////////////////////////////////////////////////////////////////////////////
					case "CLIENTES_LISTA_EDICION":
						
						require_once("clientes/usuarios.php");
						echo "<div style=\"width:98%;padding-top:10px;\">";
						usuarios();
						echo "</div>";
						break;
						
					////////////////////////////////////////////////////////////////////////////////////////////////
					////////////////////////////////////////////////////////////////////////////////////////////////
					case "CLIENTES_LISTA_ALTA":
						
						require_once("clientes/usuarios_alta.php");
						echo "<div style=\"width:98%;padding-top:10px;\">";
						usuarios();
						echo "</div>";
						break;
						
					////////////////////////////////////////////////////////////////////////////////////////////////
					////////////////////////////////////////////////////////////////////////////////////////////////
					case "CLIENTES_USUARIOS_IMPORTAR":
						
						require_once("clientes/usuarios_importar.php");
						break;
					
						
					
					
					
		}
		
		?></td>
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
</body>
</html>