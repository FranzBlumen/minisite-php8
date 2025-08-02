<?php
include("../includes/listado.php");
?><script language="javascript">
	<!--
	function enviarUsuario(){
							
		validateForm('user','','R'<? if(empty($_POST['id_usuario'])){echo ",'pass','','R'";} ?>,'email','','isEmail','pass','','isEqual rpass');
		
		if(document.returnValue){
			
			if(document.getElementById('publicar_usrB')){
				document.getElementById('publicar_usrB').style.display = 'none';
			}
			if(document.getElementById('borrador_usrB')){
				document.getElementById('borrador_usrB').style.display = 'none';
			}		
			if(document.getElementById('cancelar')){
				document.getElementById('cancelar').style.display = 'none';
			}
			
			if(document.getElementById('enviadoDatos')){document.getElementById('enviadoDatos').style.display = 'inline';}
			
			document.getElementById('form1').submit();
			
		}else{
			document.getElementById('publicar_usr').value=false;
			document.getElementById('borrador_usr').value=false;
		}
		return document.returnValue;
	
	}
	-->
	</script><div style="border:#3A70B8 solid 1px;"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
    <tr>
    <td height="22" style="background:url(../control_images/fondo_barra.jpg) repeat-x top;"><span class="titulo_ext" style="padding-left:3px;">&nbsp;</span></td>
  </tr>
  <tr>
    <td height="240" align="center"><form name="form1" id="form1" method="post" action="<? echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data" style="margin:0">
		<table width="90%"  border="0" cellspacing="0" cellpadding="0">
		  <? 
			  if((!empty($_POST['id_usuario']) && tienePermisos("CONFIGURACION", "usuarios", 0, "E")) || (empty($_POST['id_usuario']) && tienePermisos("CONFIGURACION", "usuarios", 0, "C"))){
			  ?>
		  <tr class="trNormal2">
		    <td height="40" class="subtitulo" style="padding-left:8"><? if(!empty($_POST['id_usuario'])){echo fra_editar_usuario;}else{echo fra_nuevo_usuario;} ?></td>
	      </tr>
		  <?
		  }
		  ?>
		  <tr class="trNormal2">
            <td align="center"><table width="98%"  border="0" cellspacing="1" cellpadding="0">
              <?
			  if((!empty($_POST['id_usuario']) && tienePermisos("CONFIGURACION", "usuarios", 0, "E")) || (empty($_POST['id_usuario']) && tienePermisos("CONFIGURACION", "usuarios", 0, "C"))){
			  ?>
			  <tr>
                <td width="18%" align="right" class="status"><? echo tex_nombre ?>: </td>
                <td width="30%"><input name="nombre" type="text" class="box" id="<? echo tex_nombre ?>" value="<? if(!empty($_POST['nombre'])){echo $_POST['nombre'];} ?>" size="25" tabindex="1"></td>
                <td width="22%" align="right" class="status"><? echo tex_usuario ?>: </td>
                <td width="30%" class="error"><input name="user" type="text" class="box" id="<? echo tex_usuario ?>" value="<? if(!empty($_POST['user'])){echo $_POST['user'];} ?>" size="20" tabindex="4">
  * </td>
              </tr>
              <tr>
                <td align="right" class="status"><? echo tex_apellido ?>: </td>
                <td><input name="apellido" type="text" class="box" id="<? echo tex_apellido ?>" value="<? if(!empty($_POST['apellido'])){echo $_POST['apellido'];} ?>" size="25" tabindex="2"></td>
                <td align="right" class="status"><? echo tex_contrasenia ?>: </td>
                <td class="error"><input name="pass" type="password" class="box" id="<? echo tex_contrasenia ?>" size="20" tabindex="5">
  * </td>
              </tr>
              <tr>
                <td align="right" class="status"><? echo tex_email ?>: </td>
                <td><input name="email" type="text" class="box" id="<? echo tex_email ?>" value="<? if(!empty($_POST['email'])){echo $_POST['email'];} ?>" size="30" tabindex="3"></td>
                <td align="right" class="status"><? echo fra_retipearContrasenia ?>: </td>
                <td class="error"><input name="rpass" type="password" class="box" id="r<? echo tex_contrasenia ?>" size="20" tabindex="5">
  * </td>
              </tr>
              <tr>
                <td align="right" class="status">&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td class="error"><?php
				if($permisos['level'] == "root"){
				echo "Level: ";
				?><select name="level" id="level">
                  <option value="user" <?php if(!empty($_POST['level']) && $_POST['level'] == "user"){echo "selected";}  ?>>user</option>
				  <option value="admin" <?php if(!empty($_POST['level']) && $_POST['level'] == "admin"){echo "selected";}  ?>>admin</option>
				  <option value="root" <?php if(!empty($_POST['level']) && $_POST['level'] == "root"){echo "selected";}  ?>>root</option>
                </select><br>&nbsp;<?php
				}else{
					echo "&nbsp;";
				}
				?>
                </td>
				<?
				
				} /// si tiene permisos para editar
				
				?>
              </tr>
              <?
			  if((!empty($_POST['id_usuario']) && tienePermisos("CONFIGURACION", "usuarios", 0, "E")) || (empty($_POST['id_usuario']) && tienePermisos("CONFIGURACION", "usuarios", 0, "C"))){
			  ?>
			  <tr>
                <td align="right" class="status">
				<? if(!empty($_POST['id_usuario'])){ ?>
				<input name="id_usuario" type="hidden" value="<? echo $_POST['id_usuario'] ?>">
				<? } ?>
				<input name="accion_u" type="hidden" value="<? if(!empty($_POST['id_usuario'])){echo "editar_u";}else{echo "alta_u";} ?>">
				</td>
                <td colspan="3">
				<input name="publicar_usr" id="publicar_usr" type="hidden" value="false">
				<input name="borrador_usr" id="borrador_usr" type="hidden" value="false">
				
				<input type="button" name="publicar_usrB" id="publicar_usrB" value="<? echo fra_guardar_activado ?>" class="bot" onclick="Javascript: document.getElementById('publicar_usr').value=true;return enviarUsuario();">
				<input type="button" name="borrador_usrB" id="borrador_usrB" value="<? echo fra_guardar_desactivado ?>" class="bot" onclick="Javascript: document.getElementById('borrador_usr').value=true;return enviarUsuario();">
				<input type="button" id="enviadoDatos" name="enviadoDatos" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none">
				<? if(!empty($_POST['id_usuario'])){ ?>
				<input type="button" name="cancelar" id="cancelar" value="<? echo tex_cancelar ?>" class="bot" onClick="javascript: window.location='<? echo $_SERVER['PHP_SELF'] ?>'">
				<? } ?>
				</td>
                </tr>
				<?
				
				} /// permisos para editar
				
				?>
              <tr>
                <td align="right" class="status">&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
              </tr>			  
            </table></td>
		  </tr>
		  <tr class="trNormal2">
		    <td align="center"><table width="98%"  border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td><? 
		
		
		$var_listado = "itemUsuarios";
		$var_listado_accion = "itemUsuarios";
		
		$urlArgumentos = "urlModulo=../control/configuracion/cfig_accion_usuarios.php&tipoList=".$var_listado_accion."&id_traduccion=".$id_traduccion;
		listadoAJAX($var_listado, $urlArgumentos);
		
		
		
		?></td>
              </tr>
            </table>
	        </td>
	      </tr>
		  <tr class="trNormal2">
		    <td align="center">&nbsp;</td>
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