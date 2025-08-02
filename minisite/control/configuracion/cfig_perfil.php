<div style="border:#3A70B8 solid 1px;"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
    <tr>
    <td height="22" style="background:url(../control_images/fondo_barra.jpg) repeat-x top;"><span class="titulo_ext" style="padding-left:3px;">&nbsp;</span></td>
  </tr>
  <tr>
    <td height="240" align="center"><form name="form1" method="post" action="<? echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data" style="margin:0">
		<table width="90%"  border="0" cellspacing="0" cellpadding="0">
		  <tr class="trNormal2">
            <td align="center"><table width="98%"  border="0" cellspacing="1" cellpadding="0">
			  <?
				$rs = $conn->Execute("SELECT * FROM " . preDB . "system WHERE 1");
			  ?>
			  <tr>
                <td width="17%">&nbsp;</td>
                <td width="30%">&nbsp;</td>
                <td width="17%">&nbsp;</td>
                <td width="36%">&nbsp;</td>
			  </tr>
              <tr>
                <td align="right" class="status"><? echo tex_nombre ?>: </td>
                <td class="error"><input name="nombre" tabindex="1" type="text" class="box" id="<? echo tex_nombre ?>" value="<? echo $rs->fields['nombre'] ?>" size="25"> 
                  * </td>
                <td align="right" class="status"><? echo tex_codpostal ?>: </td>
                <td class="error"><input name="codpostal" tabindex="7" type="text" class="box" id="<? echo tex_codpostal ?>" value="<? echo $rs->fields['codpostal'] ?>" size="20"></td>
              </tr>
              <tr>
                <td align="right" class="status"><? echo tex_calle ?>: </td>
                <td><input name="calle" tabindex="2" type="text" class="box" id="<? echo tex_calle ?>" value="<? echo $rs->fields['calle'] ?>" size="25"></td>
                <td align="right" class="status"><? echo tex_provincia ?>: </td>
                <td><input name="provincia" tabindex="8" type="text" class="box" id="<? echo tex_provincia ?>" value="<? echo $rs->fields['provincia'] ?>" size="25"></td>
              </tr>
              <tr>
                <td align="right" class="status"><? echo tex_nro ?>: </td>
                <td><input name="nro" tabindex="3" type="text" class="box" id="<? echo tex_nro ?>" value="<? echo $rs->fields['nro'] ?>" size="15"></td>
                <td align="right" class="status"><? echo tex_pais ?>: </td>
                <td><input name="pais" tabindex="9" type="text" class="box" id="<? echo tex_pais ?>" value="<? echo $rs->fields['pais'] ?>" size="25"></td>
              </tr>
			  <tr>
                <td align="right" class="status"><? echo tex_piso ?>: </td>
                <td><input name="piso" tabindex="4" type="text" class="box" id="<? echo tex_piso ?>" value="<? echo $rs->fields['piso'] ?>" size="15"></td>
                <td align="right" class="status"><? echo tex_telefono ?>: </td>
                <td><input name="telefono" tabindex="10" type="text" class="box" id="<? echo tex_telefono ?>" value="<? echo $rs->fields['telefono'] ?>" size="25"></td>
			  </tr>
			  <tr>
                <td align="right" class="status"><? echo tex_depto ?>: </td>
                <td><input name="depto" tabindex="5" type="text" class="box" id="<? echo tex_depto ?>" value="<? echo $rs->fields['depto'] ?>" size="15"></td>
                <td align="right" class="status"><? echo tex_telefono2 ?>: </td>
                <td><input name="telefono2" tabindex="11" type="text" class="box" id="<? echo tex_telefono2 ?>" value="<? echo $rs->fields['telefono2'] ?>" size="25"></td>
			  </tr>
			  <tr>
                <td align="right" class="status"><? echo tex_ciudad ?>: </td>
                <td><input name="ciudad" tabindex="6" type="text" class="box" id="<? echo tex_ciudad ?>" value="<? echo $rs->fields['ciudad'] ?>" size="25"></td>
                <td align="right" class="status">http:// </td>
                <td><input name="url" tabindex="12" type="text" class="box" id="<? echo tex_url ?>" value="<? echo $rs->fields['url'] ?>" size="25"></td>
			  </tr>
			  <tr>
                <td align="right" class="subtitulo">&nbsp;</td>
                <td class="error">&nbsp;</td>
                <td align="right" class="status"><? echo tex_email ?>: </td>
                <td class="error"><input name="email" tabindex="13" type="text" class="box" id="<? echo tex_email ?>" value="<? echo $rs->fields['email'] ?>" size="30"> 
			  * </tr>
			  <tr>
                <td class="subtitulo"><? echo fra_meta_tags ?></td>
                <td class="error">&nbsp;</td>
                <td align="right" class="status">&nbsp;</td>
                <td class="error">&nbsp;</td>
			  </tr>
			  <tr>
                <td align="right" class="status"><? echo fra_titulo_pagina ?>: </td>
                <td class="error"><input name="page_title" type="text" class="box" id="<? echo fra_titulo_pagina ?>" value="<? echo $rs->fields['page_title'] ?>" size="25"></td>
                <td align="right" class="status">&nbsp;</td>
                <td class="error">&nbsp;</td>
			  </tr>
			  <tr>
                <td align="right" valign="top" class="status"><? echo tex_descripcion ?>: </td>
                <td class="error"><textarea name="description" cols="30" rows="3" id="<? echo tex_descripcion ?>" class="box"><? echo $rs->fields['description'] ?></textarea></td>
                <td align="right" class="status">&nbsp;</td>
                <td class="error">&nbsp;</td>
			  </tr>
			  <tr>
                <td align="right" valign="top" class="status"><? echo tex_claves ?>: </td>
                <td class="error"><textarea name="keywords" cols="30" rows="2" id="<? echo tex_claves ?>" class="box"><? echo $rs->fields['keywords'] ?></textarea></td>
                <td align="right" class="status">&nbsp;</td>
                <td class="error">&nbsp;</td>
			  </tr>
			  <tr>
                <td align="right" class="status">&nbsp;</td>
                <td class="error">&nbsp;</td>
                <td align="right" class="status">&nbsp;</td>
                <td class="error">&nbsp;</td>
			  </tr>
			  <? if($permisos['level'] == "root"){ ?>
			  <tr>
                <td align="right" class="error">Usuario e-Mail: </td>
                <td><input name="email_user" tabindex="14" type="text" class="box" id="email_user" value="<? echo $rs->fields['email_user'] ?>" size="20"></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
			  </tr>
			  <tr>
                <td align="right" class="error">Password e-Mail: </td>
                <td><input name="email_pass" tabindex="15" type="text" class="box" id="email_pass" value="<? echo $rs->fields['email_pass'] ?>" size="20"></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
			  </tr>
			  <tr>
                <td align="right" class="error">Powered by: </td>
                <td><input name="power" tabindex="16" type="text" class="box" id="power" value="<? echo $rs->fields['power'] ?>" size="25"></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
			  </tr>
			  <tr>
                <td align="right" class="error">Web Powered: </td>
                <td><input name="power_web" tabindex="17" type="text" class="box" id="power_web" value="<? echo $rs->fields['power_web'] ?>" size="25"></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
			  </tr>
			  <tr>
                <td align="right" class="error">Mail Powered: </td>
                <td><input name="power_mail" tabindex="18" type="text" class="box" id="power_mail" value="<? echo $rs->fields['power_mail'] ?>" size="30"></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
			  </tr>
			  <tr>
                <td align="right" class="status">&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
			  <? } 
			  
			  if(tienePermisos("CONFIGURACION", "perfil", 0, "E")){
			  
			  ?>
			  <tr>
                <td align="right" class="status">&nbsp;</td>
                <td><input name="cambiar_perfil" tabindex="13" type="submit" class="bot" id="guardar" value="<? echo tex_cambiar ?>" onClick="validateForm('nombre','','R','email','','RisEmail');return document.returnValue"></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
			  <?
			  
			  }
			  $rs->Close();
			  ?>
              <tr>
                <td align="right" class="status">&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
            </table></td>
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