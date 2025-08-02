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
	$tipoUser = 0;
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
	case "CFIG_PERFIL":
		if(!tienePermisos("CONFIGURACION", "perfil", 0, "V")){
			header("location:" . $menu[1]['url'] . "?idm=1");
		}else{
			require_once("configuracion/cfig_accion_perfil.php");
		}
		break;
	case "CFIG_IDIOMAS":
		if(!tienePermisos("CONFIGURACION", "idiomas", 0, "V")){
			header("location:" . $menu[1]['url'] . "?idm=1");
		}else{
			require_once("configuracion/cfig_accion_idiomas.php");
		}
		break;
	case "CFIG_USUARIOS":
		if(!tienePermisos("CONFIGURACION", "usuarios", 0, "V")){
			header("location:" . $menu[1]['url'] . "?idm=1");
		}else{
			require_once("configuracion/cfig_accion_usuarios.php");
		}
		break;
	case "CFIG_BACKUPS":
		if(!tienePermisos("CONFIGURACION", "backups", 0, "V")){
			header("location:" . $menu[1]['url'] . "?idm=1");
		}else{
			require_once("configuracion/cfig_accion_backups.php");
		}
		break;
	case "CFIG_PERMISOS":
		if(NIVEL_PERMISOS != "avanzado" && NIVEL_PERMISOS != "simple" || ($permisos['level'] != "root" && $permisos['level'] != "admin")){
			header("location:" . $menu[1]['url'] . "?idm=1");
		}else{
			if(NIVEL_PERMISOS == "avanzado"){
				require_once("configuracion/cfig_accion_permisos.php");
			}else{
				require_once("configuracion/cfig_accion_permisos_simple.php");
			}
		}
		break;
	case "CFIG_LOGS":
		if(!tienePermisos("CONFIGURACION", "logs", 0, "V")){
			header("location:" . $menu[1]['url'] . "?idm=1");
		}else{
			require_once("configuracion/cfig_accion_logs.php");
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
					case "CFIG_PERFIL":
						
						require_once("configuracion/cfig_perfil.php");
						break;
					
					////////////////////////////////////////////////////////////////////////////////////////////////
					////////////////////////////////////////////////////////////////////////////////////////////////
					case "CFIG_IDIOMAS":
						
						require_once("configuracion/cfig_idiomas.php");
						break;
					
					////////////////////////////////////////////////////////////////////////////////////////////////
					////////////////////////////////////////////////////////////////////////////////////////////////
					case "CFIG_USUARIOS":
						
						require_once("configuracion/cfig_usuarios.php");
						break;
					
					////////////////////////////////////////////////////////////////////////////////////////////////
					////////////////////////////////////////////////////////////////////////////////////////////////
					case "CFIG_BACKUPS":
						
						require_once("configuracion/cfig_backups.php");
						break;
					
					////////////////////////////////////////////////////////////////////////////////////////////////
					////////////////////////////////////////////////////////////////////////////////////////////////
					case "CFIG_PERMISOS":
						
						if(NIVEL_PERMISOS == "avanzado"){
							require_once("configuracion/cfig_permisos.php");
						}else{
							require_once("configuracion/cfig_permisos_simple.php");
						}
						break;
					
					
					////////////////////////////////////////////////////////////////////////////////////////////////
					////////////////////////////////////////////////////////////////////////////////////////////////
					case "CFIG_LOGS":
						
						echo "<div style=\"width:98%;padding-top:10px;\"><form name=\"form1\" method=\"post\" action=\"" . $_SERVER['PHP_SELF'] . "\">";

						$var_listado = "itemLogs";
						$var_listado_accion = "listLogsLista";
						
						$urlArgumentos = "urlModulo=../control/configuracion/cfig_accion_logs.php&tipoList=".$var_listado_accion;
						listadoAJAX($var_listado, $urlArgumentos);

						
						
						echo "<input name=\"dummy_envio\" type=\"text\" id=\"dummy_envio\" style=\"visibility:hidden\" value=\"false\" size=\"2\">";
						echo "</form></div>";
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