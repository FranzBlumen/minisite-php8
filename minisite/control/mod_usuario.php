<?
set_time_limit(30000);
require_once("../includes/session.php");
require_once("../includes/config.php");
include("../componentes/fileup.php");
include("../componentes/paging.php");
include("../includes/listado.php");
?>
<html>
<head>
<?php include("../includes/meta_tags.php"); ?>
<title><? echo tit_pagina ?> | Administraci&oacute;n</title>
<script type="text/javascript" src="../clases/class.stdCMS.js"></script>
<script type="text/javascript" src="../clases/class.HTML.js"></script>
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
            <td width="170" style="padding-left:20px;"><img src="mod_usuario/images/usuarios.png" width="48" height="48"></td>
            <td><div class="titulo"><? echo $tit_modulo; ?></div>
                <div class="titulo_ext">
                  <? if(!empty($subtit_modulo)){echo $subtit_modulo;} ?>
                </div>
             </td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td width="100%" align="center" valign="top" bgcolor="#FFFFFF" style="padding:10px;">
		
		<?php
        
		///////////////////////////////  EJECUCION DE MODULO ///////////////////////////
		require_once('../clases/class.ODBCmanager.php');
		require_once('../clases/class.PFListado.php');
		require_once('../clases/class.Interfaz.php');
		require_once('../clases/class.tbl.cliente.php');
		require_once('../clases/classDBValidator.php');
		require_once('../../survey/clases/class.Auxiliar.php');
		require_once('../../survey/clases/class.Listado.php');
		require_once('../../survey/clases/class.Modulo.php');
		require_once('../clases/class.ModuloUsuario.php');
		require_once('../../survey/clases/class.Base.php');
		require_once('../clases/funciones.php');
		require_once('../componentes/swfUpload/classSwfUploadManager.php');
		$oSwfUpload=new swfUploadManager();
		$oSwfUpload->translate(); 
		$oUsu=new ModuloUsuario('STD',$_GET,$_POST,$_FILES,$conn);
		
		/////////////////////////////// FIN EJECUCION DE MODULO ///////////////////////////
		
		?>
        
         <div>
         <? include("../includes/menu_msg.php"); ?>
         </div>
        </td>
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
<? $oUsu->postBack(); ?>
</body>

</html>