<?php
include("../includes/listado.php");
?><script language="javascript">
	<!--
	function enviarPermisos(){
							
		validateForm('nombre','','R');
		
		if(document.returnValue){
			
			if(document.getElementById('publicar_perfilB')){
				document.getElementById('publicar_perfilB').style.display = 'none';
			}
			if(document.getElementById('modificar_perfilB')){
				document.getElementById('modificar_perfilB').style.display = 'none';
			}
			if(document.getElementById('cancelar')){
				document.getElementById('cancelar').style.display = 'none';
			}
			
			if(document.getElementById('enviadoDatos')){document.getElementById('enviadoDatos').style.display = 'inline';}
			
			document.getElementById('form1').submit();
			
		}else{
			if(document.getElementById('publicar_perfil')){
			document.getElementById('publicar_perfil').value=false;
			}
			if(document.getElementById('modificar_perfil')){
			document.getElementById('modificar_perfil').value=false;
			}
		}
		return document.returnValue;
		
	
	}
	-->
	</script><div style="border:#3A70B8 solid 1px;"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
    <tr>
    <td height="22" style="background:url(../control_images/fondo_barra.jpg) repeat-x top;"><span class="titulo_ext" style="padding-left:3px;">&nbsp;</span></td>
  </tr>
  <tr>
    <td height="240" align="center"><form name="form1" id="form1" method="post" action="<? 
	
	if(!empty($_POST['id_perfil'])){
		echo $_SERVER['PHP_SELF'] . "?id_perfil=" . $_POST['id_perfil'];
	}else{
		echo $_SERVER['PHP_SELF'];
	}
	
	?>" enctype="multipart/form-data" style="margin:0">
		<table width="90%"  border="0" cellspacing="0" cellpadding="0">
		  <tr class="trNormal2">
		    <td height="40" class="subtitulo" style="padding-left:8px"><? if(!empty($_POST['id_perfil'])){echo cfig_editar_perfil;}else{echo cfig_nuevo_perfil;} ?></td>
	      </tr>
		  <tr class="trNormal2">
		    <td style="padding:0px 8px 0px 8px"><table width="100%" border="0" cellspacing="1" cellpadding="0">
              <tr>
                <td width="20%" align="right" valign="top" class="status"><? echo cfig_nombre ?>: </td>
                <td width="80%" valign="top" class="error"><input name="usuarios_perfiles_nombre" type="text" class="box" id="<? echo cfig_nombre ?>" value="<? if(!empty($_POST['usuarios_perfiles_nombre'])){echo $_POST['usuarios_perfiles_nombre'];} ?>" size="25" tabindex="1" />
                  *</td>
              </tr>
              <tr>
                <td align="right" valign="top" class="status"><? echo cfig_descripcion ?>: </td>
                <td valign="top"><textarea name="usuarios_perfiles_descripcion" cols="40" rows="4" class="box" id="<? echo cfig_descripcion ?>" tabindex="2"><? if(!empty($_POST['usuarios_perfiles_descripcion'])){echo $_POST['usuarios_perfiles_descripcion'];} ?></textarea></td>
              </tr>
              <tr>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
            </table></td>
	      </tr>
		  <tr class="trNormal2">
            <td align="center">
              <table width="98%"  border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="100%" align="center" valign="top">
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
                        <td colspan="7" align="center" class="etiquetas"><input type="button" id="enviadoDatos" name="enviadoDatos" value="<?php echo cfig_guardando_datos ?>" class="bot" style="display:none" />
                    <?
				
					if(!empty($_POST['id_perfil'])){
				
					?>
                    <input name="id_perfil" type="hidden" value="<? echo $_POST['id_perfil'] ?>" />
                    <input name="modificar_perfil" id="modificar_perfil" type="hidden" value="false" />
                    <input type="button" name="modificar_perfilB" id="modificar_perfilB" value="<? echo cfig_guardar_cambios ?>" class="bot" onclick="Javascript: document.getElementById('modificar_perfil').value=true;return enviarPermisos();" />
                    <input type="button" name="cancelar" id="cancelar" value="<? echo cfig_cancelar ?>" class="bot" onclick="javascript: window.location='<? echo $_SERVER['PHP_SELF'] ?>'" />
                    <? 
				
					}else{
				
					?>
                    <input name="publicar_perfil" id="publicar_perfil" type="hidden" value="false" />
                    <input type="button" name="publicar_perfilB" id="publicar_perfilB" value="<? echo cfig_guardar ?>" class="bot" onclick="Javascript: document.getElementById('publicar_perfil').value=true;return enviarPermisos();" />
                    <? } ?></tr>
                    </table>                  </td>
                  <td width="1" valign="top" class="status">
                    <? if(isset($ayuda)){ ?>
					<blockquote>Seleccione un usuario de la lista de abajo y luego marque los permisos que se asignar&aacute;n a dicho usuario.</blockquote>
				  <? } ?> </td>
                </tr>
              </table>            </td>
		  </tr>
		  <tr class="trNormal2">
		    <td>&nbsp;</td>
	      </tr>
		  <?php
		  
		  if(!empty($_POST['id_perfil'])){
		  
		  ?>
		  <tr class="trNormal2">
		    <td style="padding:5 5 5 5"><? 
			
			?><div class="td_col_fondoLogin" style="padding:5px"><input type="button" name="volver" id="volver" value="<? echo cfig_todos_usuarios ?>" class="bot" onClick="javascript: window.location='configuracion.php?modAccion=CFIG_PERMISOS#all'"></div><?php
			
			$var_listado = "itemUsuariosAsg";
			$var_listado_accion = "itemUsuariosPermAsg";
		
			$urlArgumentos = "urlModulo=../control/configuracion/cfig_accion_permisos.php&tipoList=".$var_listado_accion."&id_traduccion=".$id_traduccion."&id_perfil=".$_GET['id_perfil'];
			listadoAJAX($var_listado, $urlArgumentos);
			
			?><div class="td_col_fondoLogin" style="padding:5px"><input type="button" name="volver" id="volver" value="<? echo cfig_todos_usuarios ?>" class="bot" onClick="javascript: window.location='configuracion.php?modAccion=CFIG_PERMISOS#all'"></div><?php
			
			?></td>
	      </tr>
		  <?php
		  
		  }
		  
		  ?>
		  <tr class="trNormal2">
		    <td style="padding:5 5 5 5"><? 
					
			echo "<input name=\"dummy_envio\" type=\"text\" id=\"dummy_envio\" style=\"visibility:hidden\" value=\"false\" size=\"2\">";
					
					
			$var_listado = "itemPerfiles";
			$var_listado_accion = "itemPerfilesPerm";
		
			$urlArgumentos = "urlModulo=../control/configuracion/cfig_accion_permisos.php&tipoList=".$var_listado_accion."&id_traduccion=".$id_traduccion;
			listadoAJAX($var_listado, $urlArgumentos);
		
			?></td>
	      </tr>
		  <tr class="trNormal2">
		    <td><img src="../control_images/spacer.gif" width="100" height="5" /></td>
	      </tr>
		  <?php
		  
		  if(empty($_POST['id_perfil']) || !isset($_POST['id_perfil'])){
		  
		  ?>
		  <tr class="trNormal2">
		    <td style="padding:5 5 0 5"><a name="all" id="all"></a><? 
					
			$var_listado = "itemPermUsuarios";
			$var_listado_accion = "itemUsuariosPerm";
		
			$urlArgumentos = "urlModulo=../control/configuracion/cfig_accion_permisos.php&tipoList=".$var_listado_accion."&id_traduccion=".$id_traduccion;
			listadoAJAX($var_listado, $urlArgumentos);
		
			?></td>
	      </tr>
		  <?php

		  $rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_perfiles WHERE 1 ORDER BY usuarios_perfiles_id ASC");
		  if($rs->RecordCount() > 0){
		  
		  ?>
		  <tr class="trNormal2">
			<td style="padding:0 5 5 5"><div style="padding:7 7 7 7" class="td_col_fondoLogin"><select name="accion_perfilar" id="accion_perfilar" class="box" onfocus="Javascript: selectedIndex=0;" onchange="Javascript: this.form.submit();">
				<option selected="selected" value="0"><?php echo cfig_asignar_usuario_perfil ?></option>
				<?php
			  
			  while(!$rs->EOF){ 
			  
			  ?>
			  <option value="<?php echo $rs->fields['usuarios_perfiles_id'] ?>"><?php echo $rs->fields['usuarios_perfiles_nombre'] ?></option>
			  <?php
			  
			  $rs->MoveNext();
			  }
			  
			  ?>
			  </select></div>&nbsp;</td>
		  </tr>
		  <?php
		  
		  }
		  $rs->Close();
		  }
		  
		  ?>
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