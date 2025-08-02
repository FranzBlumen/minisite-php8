<?php
include("../includes/listado.php");
?><script language="javascript">
	<!--
	function enviarBkup(){
							
		validateForm('nombreBackup','','R');
		
		if(document.returnValue){
			
			if(document.getElementById('crearBackupB')){
				document.getElementById('crearBackupB').style.display = 'none';
				document.getElementById('crearBackup').value=true;
			}
			
			if(document.getElementById('enviadoDatos')){document.getElementById('enviadoDatos').style.display = 'inline';}
			
			document.getElementById('formBackup').submit();
			
		}
		return document.returnValue;
	
	}
	-->
	</script><div style="border:#3A70B8 solid 1px;"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
    <tr>
    <td height="22" style="background:url(../control_images/fondo_barra.jpg) repeat-x top;"><span class="titulo_ext" style="padding-left:3px;">&nbsp;</span></td>
  </tr>
  <tr>
    <td height="240" align="center" class="trNormal2"><form name="formBackup" id="formBackup" method="post" action="<? echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data" style="margin:0">
		<table width="90%"  border="0" cellspacing="0" cellpadding="0">
		  <tr class="trNormal2">
                <td width="100%"><img src="../control_images/spacer.gif" width="100" height="10"></td>
          </tr>
              <? 
			  //if($permisos['level'] == "root"){
			  if(tienePermisos("CONFIGURACION", "backups", 0, "C")){
			  ?>
              <tr class="trNormal2">
                <td align="center">
                  <table width="98%"  border="0" cellspacing="2" cellpadding="0">
                  <tr>
                    <td height="30" colspan="2" class="subtitulo"><?php echo fra_nuevo_backup ?> </td>
                  </tr>
				  <tr>
                    <td width="18%" align="right" valign="bottom" class="status"><?php echo tex_nombre ?>:<br><br><?php echo date("Y-m-d") . "_"; ?></td>
                    <td width="82%" valign="bottom" class="status">
                    <input name="nombreBackup" type="text" id="<?php echo tex_nombre ?>" value="<?php echo db ?>" maxlength="100">
					<?php echo ".sql"; ?></td>
				  </tr>
				  <tr>
                    <td width="18%" align="right" class="status">&nbsp;</td>
                    <td width="82%" class="status"><input name="copiaBackup" type="radio" id="copia0" value="0" checked>
                    <label for="copia0"><?php echo fra_guardar_server ?></label></td>
                  </tr>
				  <tr>
                    <td width="18%" align="right" class="status">&nbsp;</td>
                    <td width="82%" class="status"><input name="copiaBackup" type="radio" id="copia1" value="1">
                    <label for="copia1"><?php echo fra_bajar_copia ?></label></td>
                  </tr>
                  <tr>
                    <td height="40">&nbsp;</td>
                    <td><input name="crearBackup" id="crearBackup" type="hidden" value="false">
					<input name="crearBackupB" type="button" class="bot" id="crearBackupB" value="<?php echo tex_guardar ?>" onClick="return enviarBkup();">
					<input type="button" id="enviadoDatos" name="enviadoDatos" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none"></td>
                  </tr>
                </table>
                </td>
              </tr>
              <tr class="trNormal2">
                <td>&nbsp;</td>
              </tr>
			  <? 
			  
			  } /// si tiene permisos para editar
			  
			  ?>
              <tr class="trNormal2">
                <td style="padding:7 7 7 7"><? 
		
			
		
		$var_listado = "itemBackup";
		$var_listado_accion = "itemBackup";
		
		$urlArgumentos = "urlModulo=../control/configuracion/cfig_accion_backups.php&tipoList=".$var_listado_accion."&id_traduccion=".$id_traduccion;
		listadoAJAX($var_listado, $urlArgumentos);
		
		
		
		
		?></td>
              </tr>
              <tr class="trNormal2">
                <td><img src="../control_images/spacer.gif" width="100" height="10"></td>
              </tr>
    </table></form></td>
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