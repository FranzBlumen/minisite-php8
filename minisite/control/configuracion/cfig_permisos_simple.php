<?php
include("../includes/listado.php");
?><script language="javascript">
	<!--
	function enviarPermisos(){
							
		if(document.getElementById('guardar_permisosB')){
			document.getElementById('guardar_permisosB').style.display = 'none';
			document.getElementById('guardar_permisos').value=true;
		}
			
		if(document.getElementById('enviadoDatos')){document.getElementById('enviadoDatos').style.display = 'inline';}
			
		document.getElementById('form1').submit();
			
		return true;
	
	}
	-->
	</script><div style="border:#3A70B8 solid 1px;"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
    <tr>
    <td height="22" style="background:url(../control_images/fondo_barra.jpg) repeat-x top;"><span class="titulo_ext" style="padding-left:3px;">&nbsp;</span></td>
  </tr>
  <tr>
    <td height="240" align="center"><form name="form1" id="form1" method="post" action="<? echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data" style="margin:0">
		<table width="90%"  border="0" cellspacing="0" cellpadding="0">
		  <tr class="trNormal2">
		    <td height="40" class="subtitulo" style="padding-left:8"><? echo menuPermisos; 
			
			if(!empty($_POST['id_usuario'])){
				echo ": <span class=\"titulo_cat\">";
				if(!empty($_POST['nombre']) || !empty($_POST['apellido'])){
					echo $_POST['nombre'] . " " . $_POST['apellido'];
				}else{
					echo $_POST['user'];
				}
				echo "</span>";
			}
			
			?></td>
	      </tr>
		  <tr class="trNormal2">
            <td align="center">
              <table width="98%"  border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="100%" align="center" valign="top">
				  <?
				  if(!empty($_POST['id_usuario'])){
				  ?>
				  <table width="90%"  border="0" cellspacing="0" cellpadding="0">
                      <tr>
                        <td colspan="2" class="subtitulo" style="padding:10px"><?php echo $modulos['CONFIGURACION']['nombre']; ?>&nbsp;</td>
						<td width="10%" align="center" nowrap class="status"><?php echo permisosVer ?></td>
						<td width="10%" align="center" nowrap class="status"><?php echo permisosCrear ?></td>
                        <td width="10%" align="center" nowrap class="status"><?php echo permisosEditar ?></td>
                        <td width="10%" align="center" nowrap class="status"><?php echo permisosBorrar ?></td>
                        <td width="10%" align="center" nowrap class="status">&nbsp;</td>
                      </tr>
                      <tr valign="top" class="trNormal1">
                        <td width="2%">&nbsp;</td>
						<td width="48%" class="etiquetas"><?php echo menuPerfilEmpresa ?></td>
                        <td align="center">
                          <input type="checkbox" name="perfil[]" value="V" <? if(!empty($arrayPermisosConf['CONFIGURACION']['perfil'][0]) && eregi("V",$arrayPermisosConf['CONFIGURACION']['perfil'][0])){echo "checked";} ?>>                        </td>
						<td align="center">&nbsp;                        </td>
                        <td align="center">
                          <input type="checkbox" name="perfil[]" value="E" <? if(!empty($arrayPermisosConf['CONFIGURACION']['perfil'][0]) && eregi("E",$arrayPermisosConf['CONFIGURACION']['perfil'][0])){echo "checked";} ?>>                        </td>
                        <td align="center">&nbsp;                        </td>
                        <td align="center">&nbsp;</td>
                      </tr>
                      <tr valign="top" class="td_col_hoja">
                        <td>&nbsp;</td>
						<td class="etiquetas"><?php echo menuIdiomas ?></td>
                        <td align="center">
                          <input type="checkbox" name="idiomas[]" value="V" <? if(!empty($arrayPermisosConf['CONFIGURACION']['idiomas'][0]) && eregi("V",$arrayPermisosConf['CONFIGURACION']['idiomas'][0])){echo "checked";} ?>>                        </td>
						<td align="center">&nbsp;                        </td>
                        <td align="center">
                          <input type="checkbox" name="idiomas[]" value="E" <? if(!empty($arrayPermisosConf['CONFIGURACION']['idiomas'][0]) && eregi("E",$arrayPermisosConf['CONFIGURACION']['idiomas'][0])){echo "checked";} ?>>                        </td>
                        <td align="center">&nbsp;                        </td>
                        <td align="center">&nbsp;</td>
                      </tr>
                      <tr valign="top" class="trNormal1">
                        <td>&nbsp;</td>
						<td class="etiquetas"><?php echo menuBackups ?></td>
                        <td align="center">
                          <input type="checkbox" name="backups[]" value="V" <? if(!empty($arrayPermisosConf['CONFIGURACION']['backups'][0]) && eregi("V",$arrayPermisosConf['CONFIGURACION']['backups'][0])){echo "checked";} ?>>                        </td>
						<td align="center">
                          <input type="checkbox" name="backups[]" value="C" <? if(!empty($arrayPermisosConf['CONFIGURACION']['backups'][0]) && eregi("C",$arrayPermisosConf['CONFIGURACION']['backups'][0])){echo "checked";} ?>>                        </td>
                        <td align="center">&nbsp;                        </td>
                        <td align="center">
                          <input type="checkbox" name="backups[]" value="B" <? if(!empty($arrayPermisosConf['CONFIGURACION']['backups'][0]) && eregi("B",$arrayPermisosConf['CONFIGURACION']['backups'][0])){echo "checked";} ?>>                        </td>
                        <td align="center">&nbsp;</td>
                      </tr>
					  <tr valign="top" class="td_col_hoja">
                        <td>&nbsp;</td>
						<td class="etiquetas"><?php echo menuUsuarios ?></td>
                        <td align="center">
                          <input type="checkbox" name="usuarios[]" value="V" <? if(!empty($arrayPermisosConf['CONFIGURACION']['usuarios'][0]) && eregi("V",$arrayPermisosConf['CONFIGURACION']['usuarios'][0])){echo "checked";} ?>>                        </td>
						<td align="center">
                          <input type="checkbox" name="usuarios[]" value="C" <? if(!empty($arrayPermisosConf['CONFIGURACION']['usuarios'][0]) && eregi("C",$arrayPermisosConf['CONFIGURACION']['usuarios'][0])){echo "checked";} ?>>                        </td>
                        <td align="center">
                          <input type="checkbox" name="usuarios[]" value="E" <? if(!empty($arrayPermisosConf['CONFIGURACION']['usuarios'][0]) && eregi("E",$arrayPermisosConf['CONFIGURACION']['usuarios'][0])){echo "checked";} ?>>                        </td>
                        <td align="center">
                          <input type="checkbox" name="usuarios[]" value="B" <? if(!empty($arrayPermisosConf['CONFIGURACION']['usuarios'][0]) && eregi("B",$arrayPermisosConf['CONFIGURACION']['usuarios'][0])){echo "checked";} ?>>                        </td>
                        <td align="center">&nbsp;</td>
					  </tr>
					  <tr valign="top" class="trNormal1">
                        <td>&nbsp;</td>
						<td class="etiquetas"><?php echo menuLogs ?></td>
                        <td align="center"><input type="checkbox" name="logs[]" value="V" <? if(!empty($arrayPermisosConf['CONFIGURACION']['logs'][0]) && eregi("V",$arrayPermisosConf['CONFIGURACION']['logs'][0])){echo "checked";} ?>>                        </td>
						<td align="center">&nbsp;</td>
                        <td align="center">&nbsp;</td>
                        <td align="center"><input type="checkbox" name="logs[]" value="B" <? if(!empty($arrayPermisosConf['CONFIGURACION']['logs'][0]) && eregi("B",$arrayPermisosConf['CONFIGURACION']['logs'][0])){echo "checked";} ?>>                        </td>
                        <td align="center">&nbsp;</td>
                      </tr>
					  <tr valign="top">
                            <td colspan="7" align="right" class="etiquetas" background="../control_images/div_hor_pie.gif" style="background-repeat:repeat-x;background-position:center;">&nbsp;</td>
                       </tr>
                      <?php
					  
					  if(is_file("../control/clientes/config.php")){
					  
					  ?>
                      <tr valign="top">
                        <td colspan="7" align="right" class="etiquetas"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
                          <tr>
                            <td colspan="2" class="subtitulo" style="padding:10px"><?php echo $modulos['CLIENTES']['nombre']; ?>&nbsp;</td>
                            <td width="10%" align="center" nowrap="nowrap" class="status"><?php echo permisosVer ?></td>
                            <td width="10%" align="center" nowrap="nowrap" class="status"><?php echo permisosCrear ?></td>
                            <td width="10%" align="center" nowrap="nowrap" class="status"><?php echo permisosEditar ?></td>
                            <td width="10%" align="center" nowrap="nowrap" class="status"><?php echo permisosBorrar ?></td>
							<td width="10%">&nbsp;</td>
                          </tr>
                          <?php
						  $colFondo = true;
					  if(isset($clientes)){
					  reset($clientes);
					  while(list($IDo,$valor) = each($clientes)){
					  $colFondo = !$colFondo;
						if($colFondo){
							$tdRowspan = "trNormal1";
						}else{
							$tdRowspan = "td_col_hoja";
						}
					  ?>
					  <tr valign="top" class="<?php echo $tdRowspan ?>">
                        <td width="2%">&nbsp;</td>
						<td width="48%" class="etiquetas"><?php echo $clientes[$IDo]['nombre']; ?></td>
                        <td align="center">
                          <input type="checkbox" name="clientes[<?php echo $IDo ?>][]" value="V" <? if(!empty($arrayPermisosConf['CLIENTES']['clientes'][$IDo]) && eregi("V",$arrayPermisosConf['CLIENTES']['clientes'][$IDo])){echo "checked";} ?>>                        </td>
						<td align="center">
                          <input type="checkbox" name="clientes[<?php echo $IDo ?>][]" value="C" <? if(!empty($arrayPermisosConf['CLIENTES']['clientes'][$IDo]) && eregi("C",$arrayPermisosConf['CLIENTES']['clientes'][$IDo])){echo "checked";} ?>>                        </td>
                        <td align="center">
                          <input type="checkbox" name="clientes[<?php echo $IDo ?>][]" value="E" <? if(!empty($arrayPermisosConf['CLIENTES']['clientes'][$IDo]) && eregi("E",$arrayPermisosConf['CLIENTES']['clientes'][$IDo])){echo "checked";} ?>>                        </td>
                        <td align="center">
                          <input type="checkbox" name="clientes[<?php echo $IDo ?>][]" value="B" <? if(!empty($arrayPermisosConf['CLIENTES']['clientes'][$IDo]) && eregi("B",$arrayPermisosConf['CLIENTES']['clientes'][$IDo])){echo "checked";} ?>>                        </td>
                        <td align="center">&nbsp;</td>
					  </tr>
					  <?php
					  }
					  }
					  
					  ?><tr valign="top">
                            <td colspan="7" align="right" class="etiquetas" background="../control_images/div_hor_pie.gif" style="background-repeat:repeat-x;background-position:center;">&nbsp;</td>
                          </tr>
                        </table></td>
                      </tr>
                      <?php
						  
					  }
					  
					  if(is_file("../control/contenido/config.php")){
					  
					  ?>
                      <tr valign="top">
                        <td colspan="7" align="right" class="etiquetas"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
                          <tr>
                            <td colspan="2" class="subtitulo" style="padding:10px"><?php echo $modulos['CONTENIDO']['nombre']; ?>&nbsp;</td>
                            <td width="10%" align="center" nowrap="nowrap" class="status"><?php echo permisosVer ?></td>
                            <td width="10%" align="center" nowrap="nowrap" class="status"><?php echo permisosCrear ?></td>
                            <td width="10%" align="center" nowrap="nowrap" class="status"><?php echo permisosEditar ?></td>
                            <td width="10%" align="center" nowrap="nowrap" class="status"><?php echo permisosBorrar ?></td>
							<td width="10%">&nbsp;</td>
                          </tr>
                          <?php
					  $colFondo = false;
					  if(isset($modulos['CONTENIDO']['grupo'])){
					  $tempmodulos = $modulos;
					  //reset($modulos);
					  while(list($ID,$valor) = each($tempmodulos['CONTENIDO']['grupo'])){
						if(!empty($modulos['CONTENIDO']['grupo'][$ID]['enMenu'])){
						$colFondo = !$colFondo;
					  ?>
                          <tr valign="top" class="<?php if($colFondo){echo "trNormal1";}else{echo "td_col_hoja";} ?>">
                            <td width="2%">&nbsp;</td>
							<td width="48%" class="etiquetas" style="padding-left:5"><?php echo $modulos['CONTENIDO']['grupo'][$ID]['nombre']; ?></td>
                            <td align="center"><input type="checkbox" name="grupos[<?php echo $ID ?>][]" value="V" <? if(!empty($arrayPermisosConf['CONTENIDO']['grupos'][$ID]) && eregi("V",$arrayPermisosConf['CONTENIDO']['grupos'][$ID])){echo "checked";} ?> />                              </td>
                            <td align="center"><input type="checkbox" name="grupos[<?php echo $ID ?>][]" value="C" <? if(!empty($arrayPermisosConf['CONTENIDO']['grupos'][$ID]) && eregi("C",$arrayPermisosConf['CONTENIDO']['grupos'][$ID])){echo "checked";} ?> />                              </td>
                            <td align="center"><input type="checkbox" name="grupos[<?php echo $ID ?>][]" value="E" <? if(!empty($arrayPermisosConf['CONTENIDO']['grupos'][$ID]) && eregi("E",$arrayPermisosConf['CONTENIDO']['grupos'][$ID])){echo "checked";} ?> />                              </td>
                            <td align="center"><input type="checkbox" name="grupos[<?php echo $ID ?>][]" value="B" <? if(!empty($arrayPermisosConf['CONTENIDO']['grupos'][$ID]) && eregi("B",$arrayPermisosConf['CONTENIDO']['grupos'][$ID])){echo "checked";} ?> />                              </td>
							<td>&nbsp;</td>
                          </tr>
                          <?php
					  
						  } // fin si enMenu
					  } // fin while
					  } // fin si grupo
					  
					  
					  if(isset($objetos)){
					  
					  ?>
                          <tr valign="top">
                            <td colspan="7" align="right" class="etiquetas" background="../control_images/div_hor_pie.gif" style="background-repeat:repeat-x;background-position:center;">&nbsp;</td>
                          </tr>
                          <?php
					  
					  reset($objetos);
					  while(list($IDo,$valor) = each($objetos)){
						$colFondo = !$colFondo;
												
					  ?>
                          <tr valign="top" class="<?php if($colFondo){echo "trNormal1";}else{echo "td_col_hoja";} ?>">
						  	<td width="2%">&nbsp;</td>
                            <td width="48%" class="etiquetas" style="padding-left:5"><?php echo $objetos[$IDo]['nombre']; ?></td>
                            <td width="10%" align="center"><input type="checkbox" name="objetos[<?php echo $IDo ?>][]" value="V" <? if(!empty($arrayPermisosConf['CONTENIDO']['objetos'][$IDo]) && eregi("V",$arrayPermisosConf['CONTENIDO']['objetos'][$IDo])){echo "checked";} ?> />                              </td>
                            <td width="10%" align="center"><input type="checkbox" name="objetos[<?php echo $IDo ?>][]" value="C" <? if(!empty($arrayPermisosConf['CONTENIDO']['objetos'][$IDo]) && eregi("C",$arrayPermisosConf['CONTENIDO']['objetos'][$IDo])){echo "checked";} ?> />                              </td>
                            <td width="10%" align="center"><input type="checkbox" name="objetos[<?php echo $IDo ?>][]" value="E" <? if(!empty($arrayPermisosConf['CONTENIDO']['objetos'][$IDo]) && eregi("E",$arrayPermisosConf['CONTENIDO']['objetos'][$IDo])){echo "checked";} ?> />                              </td>
                            <td width="10%" align="center"><input type="checkbox" name="objetos[<?php echo $IDo ?>][]" value="B" <? if(!empty($arrayPermisosConf['CONTENIDO']['objetos'][$IDo]) && eregi("B",$arrayPermisosConf['CONTENIDO']['objetos'][$IDo])){echo "checked";} ?> />                              </td>
							<td width="10%">&nbsp;</td>
                          </tr>
                          <?php
					  
					  } // fin while
					  } // fin si objetos
					  
					  if(!empty($modulos['CONTENIDO']['encuestas'])){

					  $colFondo = !$colFondo;
					  ?>
                          <tr valign="top">
                            <td colspan="7" align="right" class="etiquetas" background="../control_images/div_hor_pie.gif" style="background-repeat:repeat-x;background-position:center;">&nbsp;</td>
                          </tr>
                          <tr valign="top" class="<?php if($colFondo){echo "trNormal1";}else{echo "td_col_hoja";} ?>">
                            <td width="2%">&nbsp;</td>
                            <td width="48%" class="etiquetas" style="padding-left:5"><?php echo menuEncuestas; ?></td>
                            <td width="10%" align="center"><input type="checkbox" name="encuestas[]" value="V" <? if(!empty($arrayPermisosConf['CONTENIDO']['encuestas'][0]) && eregi("V",$arrayPermisosConf['CONTENIDO']['encuestas'][0])){echo "checked";} ?> />                            </td>
                            <td width="10%" align="center"><input type="checkbox" name="encuestas[]" value="C" <? if(!empty($arrayPermisosConf['CONTENIDO']['encuestas'][0]) && eregi("C",$arrayPermisosConf['CONTENIDO']['encuestas'][0])){echo "checked";} ?> />                            </td>
                            <td width="10%" align="center"><input type="checkbox" name="encuestas[]" value="E" <? if(!empty($arrayPermisosConf['CONTENIDO']['encuestas'][0]) && eregi("E",$arrayPermisosConf['CONTENIDO']['encuestas'][0])){echo "checked";} ?> />                            </td>
                            <td width="10%" align="center"><input type="checkbox" name="encuestas[]" value="B" <? if(!empty($arrayPermisosConf['CONTENIDO']['encuestas'][0]) && eregi("B",$arrayPermisosConf['CONTENIDO']['encuestas'][0])){echo "checked";} ?> />                            </td>
							<td width="10%">&nbsp;</td>
                          </tr>
                          <?php
					  
					  } // fin si encuestas
					  
					  ?><tr valign="top">
                            <td colspan="7" align="right" class="etiquetas" background="../control_images/div_hor_pie.gif" style="background-repeat:repeat-x;background-position:center;">&nbsp;</td>
                          </tr>
                        </table></td>
                      </tr>
                      <?php
					  
					  }
					  if(is_file("../control/newsletter/config.php")){
					  
					  ?>
                      <tr valign="top">
                        <td colspan="7" align="right" class="etiquetas"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
                          <tr>
                            <td colspan="2" class="subtitulo" style="padding:10px"><?php echo $modulos['NEWSLETTER']['nombre']; ?>&nbsp;</td>
							<td width="10%" align="center" nowrap="nowrap" class="status"><?php echo permisosVer ?></td>
                            <td width="10%" align="center" nowrap="nowrap" class="status"><?php echo permisosCrear ?></td>
                            <td width="10%" align="center" nowrap="nowrap" class="status"><?php echo permisosEditar ?></td>
                            <td width="10%" align="center" nowrap="nowrap" class="status"><?php echo permisosBorrar ?></td>
                            <td width="10%" align="center" nowrap="nowrap" class="status"><?php echo news_permiso_enviar ?></td>
                          </tr>
                          <tr valign="top" class="trNormal1">
                            <td width="2%">&nbsp;</td>
							<td width="48%" class="etiquetas"><?php echo menuGrupos ?></td>
                            <td align="center"><input type="checkbox" name="newsgrupos[]" value="V" <? if(!empty($arrayPermisosConf['NEWSLETTER']['grupos'][0]) && eregi("V",$arrayPermisosConf['NEWSLETTER']['grupos'][0])){echo "checked";} ?> />                            </td>
                            <td align="center"><input type="checkbox" name="newsgrupos[]" value="C" <? if(!empty($arrayPermisosConf['NEWSLETTER']['grupos'][0]) && eregi("C",$arrayPermisosConf['NEWSLETTER']['grupos'][0])){echo "checked";} ?> />                            </td>
                            <td align="center"><input type="checkbox" name="newsgrupos[]" value="E" <? if(!empty($arrayPermisosConf['NEWSLETTER']['grupos'][0]) && eregi("E",$arrayPermisosConf['NEWSLETTER']['grupos'][0])){echo "checked";} ?> />                            </td>
                            <td align="center"><input type="checkbox" name="newsgrupos[]" value="B" <? if(!empty($arrayPermisosConf['NEWSLETTER']['grupos'][0]) && eregi("B",$arrayPermisosConf['NEWSLETTER']['grupos'][0])){echo "checked";} ?> />                            </td>
                            <td>&nbsp;</td>
                          </tr>
                          <?php
						  /*
						  ?>
						  <tr valign="top" class="td_col_hoja">
                            <td>&nbsp;</td>
							<td class="etiquetas"><?php echo menuReceptores ?></td>
                            <td align="center"><input type="checkbox" name="receptores[]" value="V" <? if(!empty($arrayPermisosConf['NEWSLETTER']['receptores'][0]) && eregi("V",$arrayPermisosConf['NEWSLETTER']['receptores'][0])){echo "checked";} ?> />                            </td>
                            <td align="center"><input type="checkbox" name="receptores[]" value="C" <? if(!empty($arrayPermisosConf['NEWSLETTER']['receptores'][0]) && eregi("C",$arrayPermisosConf['NEWSLETTER']['receptores'][0])){echo "checked";} ?> />                            </td>
                            <td align="center"><input type="checkbox" name="receptores[]" value="E" <? if(!empty($arrayPermisosConf['NEWSLETTER']['receptores'][0]) && eregi("E",$arrayPermisosConf['NEWSLETTER']['receptores'][0])){echo "checked";} ?> />                            </td>
                            <td align="center"><input type="checkbox" name="receptores[]" value="B" <? if(!empty($arrayPermisosConf['NEWSLETTER']['receptores'][0]) && eregi("B",$arrayPermisosConf['NEWSLETTER']['receptores'][0])){echo "checked";} ?> />                            </td>
                            <td>&nbsp;</td>
                          </tr>
                          <?php
						  */
						  ?>
						  <tr valign="top" class="td_col_hoja">
                            <td>&nbsp;</td>
							<td class="etiquetas"><?php echo menuCampanias ?></td>
                            <td align="center"><input type="checkbox" name="campanias[]" value="V" <? if(!empty($arrayPermisosConf['NEWSLETTER']['campanias'][0]) && eregi("V",$arrayPermisosConf['NEWSLETTER']['campanias'][0])){echo "checked";} ?> />                            </td>
                            <td align="center"><input type="checkbox" name="campanias[]" value="C" <? if(!empty($arrayPermisosConf['NEWSLETTER']['campanias'][0]) && eregi("C",$arrayPermisosConf['NEWSLETTER']['campanias'][0])){echo "checked";} ?> />                            </td>
                            <td align="center"><input type="checkbox" name="campanias[]" value="E" <? if(!empty($arrayPermisosConf['NEWSLETTER']['campanias'][0]) && eregi("E",$arrayPermisosConf['NEWSLETTER']['campanias'][0])){echo "checked";} ?> />                            </td>
                            <td align="center"><input type="checkbox" name="campanias[]" value="B" <? if(!empty($arrayPermisosConf['NEWSLETTER']['campanias'][0]) && eregi("B",$arrayPermisosConf['NEWSLETTER']['campanias'][0])){echo "checked";} ?> />                            </td>
                            <td align="center"><input type="checkbox" name="campanias[]" value="S" <? if(!empty($arrayPermisosConf['NEWSLETTER']['campanias'][0]) && eregi("S",$arrayPermisosConf['NEWSLETTER']['campanias'][0])){echo "checked";} ?> />                            </td>
                          </tr>
                          <tr valign="top">
                            <td colspan="7" align="right" class="etiquetas" background="../control_images/div_hor_pie.gif" style="background-repeat:repeat-x;background-position:center;">&nbsp;</td>
                          </tr>
                        </table></td>
                      </tr>
                      <?php
					  
					  }
					  if(is_file("../control/ecommerce/config.php")){
					  
					  ?>
					  <tr valign="top">
                        <td colspan="7" align="right" class="etiquetas"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
                          <tr>
                            <td colspan="2" class="subtitulo" style="padding:10px"><?php echo $modulos['ECOMMERCE']['nombre']; ?>&nbsp;</td>
							<td width="10%" align="center" nowrap="nowrap" class="status"><?php echo permisosVer ?></td>
                            <td width="10%" align="center" nowrap="nowrap" class="status"><?php echo permisosEditar ?></td>
                            <td width="10%" align="center" nowrap="nowrap" class="status"><?php echo permisosBorrar ?></td>
							<td width="10%">&nbsp;</td>
							<td width="10%">&nbsp;</td>
                          </tr>
                          <tr valign="top" class="trNormal1">
                            <td width="2%">&nbsp;</td>
							<td width="48%" class="etiquetas"><?php echo menuEcomCompras ?></td>
                            <td align="center"><input type="checkbox" name="compras[]" value="V" <? if(!empty($arrayPermisosConf['ECOMMERCE']['compras'][0]) && eregi("V",$arrayPermisosConf['ECOMMERCE']['compras'][0])){echo "checked";} ?> />                            </td>
                            <td align="center"><input type="checkbox" name="compras[]" value="E" <? if(!empty($arrayPermisosConf['ECOMMERCE']['compras'][0]) && eregi("E",$arrayPermisosConf['ECOMMERCE']['compras'][0])){echo "checked";} ?> />                            </td>
                            <td align="center"><input type="checkbox" name="compras[]" value="B" <? if(!empty($arrayPermisosConf['ECOMMERCE']['compras'][0]) && eregi("B",$arrayPermisosConf['ECOMMERCE']['compras'][0])){echo "checked";} ?> />                            </td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
                          </tr> 
						  <tr valign="top">
                            <td colspan="7" align="right" class="etiquetas" background="../control_images/div_hor_pie.gif" style="background-repeat:repeat-x;background-position:center;">&nbsp;</td>
                          </tr>                                                   
                        </table></td>
                      </tr>
					  <?php
					  
					  }
					  
					  ?>
					  <tr valign="top">
                            <td>&nbsp;</td>
							<td align="right" class="etiquetas">&nbsp;</td>
                            <td align="center">&nbsp;</td>
                            <td align="center">&nbsp;</td>
                            <td align="center">&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
                          </tr>
                      <tr valign="top">
                        <td colspan="7" align="center" class="etiquetas">
                          <input name="id_usuario" type="hidden" id="id_usuario" value="<? echo $_POST['id_usuario'] ?>">
                          <input name="guardar_permisos" id="guardar_permisos" type="hidden" value="false">
						  <input type="button" name="guardar_permisosB" id="guardar_permisosB" value="<? echo tex_guardar ?>" class="box" onClick="return enviarPermisos();">
						  <input type="button" id="enviadoDatos" name="enviadoDatos" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none">                        </td>
                      </tr>
                    </table>
					<?
					} // fin si esta editando usuario
					?>
                  </td>
                  <td width="1" valign="top" class="status">
                    <? if(isset($ayuda)){ ?>
					<blockquote>Seleccione un usuario de la lista de abajo y luego marque los permisos que se asignar&aacute;n a dicho usuario.</blockquote>
				  <? } ?> </td>
                </tr>
              </table>
            </td>
		  </tr>
		  <tr class="trNormal2">
		    <td style="padding:5 5 5 5"><input type="button" name="crearUsuario" value="<? echo fra_nuevo_usuario ?>" class="bot" onClick="javascript: window.location='configuracion.php?modAccion=CFIG_USUARIOS'">
                    <br>
                    <br>
                    <? 
					
					echo "<input name=\"dummy_envio\" type=\"text\" id=\"dummy_envio\" style=\"visibility:hidden\" value=\"false\" size=\"2\">";
					
					
		$var_listado = "itemUsuarios";
		$var_listado_accion = "itemUsuariosPerm";
		
		$urlArgumentos = "urlModulo=../control/configuracion/cfig_accion_permisos_simple.php&tipoList=".$var_listado_accion."&id_traduccion=".$id_traduccion;
		listadoAJAX($var_listado, $urlArgumentos);
		
		?></td>
	      </tr>
		  <tr class="trNormal2">
		    <td>&nbsp;</td>
	      </tr>
    </table>
    </form></td>
  </tr>
  <tr>
    <td class="trNormal2">&nbsp;</td>
  </tr>
<tr>
    <td height="1" background="../control_images/div_hor_pie.gif"><img src="../control_images/div_hor_pie.gif" width="12" height="2"></td>
</tr>
  <tr>
    <td height="22" background="../control_images/pie.jpg" style="background-repeat:repeat-x">&nbsp;</td>
  </tr>          
</table></div>