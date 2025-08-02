<?
include("../includes/session.php");
include("../includes/config.php");
?>
<html>
<head>
<?php include("../includes/meta_tags.php"); ?>
<title><? echo tit_pagina ?> | Administraci&oacute;n</title>
</head>
<body>
<table width="95%" height="100%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td width="1" height="1"><img src="../control_images/som_1.jpg" width="8" height="9"></td>
    <td width="100%" background="../control_images/som_2.jpg"><img src="../control_images/som_2.jpg" width="8" height="9"></td>
    <td width="1"><img src="../control_images/som_3.jpg" width="8" height="9"></td>
  </tr>
  <tr>
    <td height="100%" background="../control_images/som_4.jpg"><img src="../control_images/som_4.jpg" width="8" height="9"></td>
    <td height="100%" valign="top" class="td_col_hoja"><table width="100%" height="100%"  border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td height="1" class="td_col_encabezado"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="100%" align="center"><table width="98%"  border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td align="left" class="titulo"><? echo $tit_modulo; ?></td>
              </tr>
              <tr>
                <td align="left" class="titulo_ext"><? if(!empty($subtit_modulo)){echo $subtit_modulo;} ?></td>
              </tr>
            </table></td>
            <td width="1" align="right" valign="top"><img src="../control_images/logo.jpg"></td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td height="1"><? include("../includes/menu.php"); ?></td>
      </tr>
      <tr>
        <td height="1" align="center"><img src="../control_images/spacer.gif" width="100" height="10"></td>
      </tr>
      <tr>
        <td height="100%" align="center" valign="top"><table width="98%" height="100%"  border="0" cellpadding="0" cellspacing="0">
		  <tr>
            <td width="50%" height="100%" valign="top"><table width="98%" height="100%"  border="0" cellpadding="4" cellspacing="0">
              <tr class="td_col_fondoOscuro">
                <td valign="top"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
                  <?
					reset($menu);
					$temp_menu = $menu;
					while (list ($claves, $vals) = each ($menu)) {
					    if(!empty($menu[$claves]['nombre']) && $menu[$claves]['indice'] == $id_menu){
				  ?>
				  <tr>
                    <td width="1" align="center" valign="top"><?
					
					if(isset($menu[$claves]["icono"]) && is_file($menu[$claves]["icono"])){
					
					?><img src="<? echo $menu[$claves]["icono"] ?>" hspace="4"><?
					
					}else{
						echo "&nbsp;";
					}
					
					?></td>
                    <td width="100%" valign="middle"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
                      <tr>
                        <td><a href="<? echo $menu[$claves]["url"] . urlConcat($menu[$claves]["url"]) . "idm=" . $claves ?>" class="subtitulo"><? echo $menu[$claves]["nombre"] ?></a>
						<?
						reset($temp_menu);
						while (list ($temp_clave, $val) = each ($temp_menu)) {
							if(!empty($menu[$temp_clave]['nombre']) && $menu[$temp_clave]['indice'] == $claves){
								
								?>
								<br/> | <a href="<? echo $menu[$temp_clave]["url"] . urlConcat($menu[$temp_clave]["url"]) . "idm=" . $temp_clave ?>" class="accion"><? echo $menu[$temp_clave]["nombre"] ?></a> 
								<?
							}
						}
						
						?></td>
                      </tr>
                    </table>
					</td>
                  </tr>
                  <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                  </tr>
				  <?
				  	}
				  }
				  ?>
                </table></td>
              </tr>
            </table></td>
            <td width="1" background="../control_images/div_vert.gif" style="background-repeat:repeat-y"><img src="../control_images/spacer.gif" width="2" height="1"></td>
            <td width="50%" align="right" valign="top">&nbsp;</td>
		  </tr>
        </table></td>
      </tr>
      <tr>
        <td height="1" align="center">&nbsp;</td>
      </tr>
      <tr>
        <td height="1" background="../control_images/div_hor_pie.gif"><img src="../control_images/div_hor_pie.gif" width="12" height="2"></td>
      </tr>
      <tr>
        <td height="1" background="../control_images/pie.jpg" style="background-repeat:repeat-x"><? include("../includes/pie.php"); ?></td>
      </tr>
    </table></td>
    <td background="../control_images/som_5.jpg">&nbsp;</td>
  </tr>
  <tr>
    <td height="1"><img src="../control_images/som_6.jpg" width="8" height="9"></td>
    <td background="../control_images/som_7.jpg"><img src="../control_images/som_7.jpg" width="8" height="9"></td>
    <td><img src="../control_images/som_8.jpg" width="8" height="9"></td>
  </tr>
</table>
</body>
</html>