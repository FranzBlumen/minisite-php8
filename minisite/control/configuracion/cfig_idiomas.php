<?php
include("../includes/listado.php");
?><script language="javascript">
	<!--
	function enviarIdioma(){
							
		validateForm('nombre','','R');
		
		if(document.returnValue){
			
			if(document.getElementById('subirIdiomaB')){
				document.getElementById('subirIdiomaB').style.display = 'none';
				document.getElementById('subirIdioma').value=true;
			}
			
			if(document.getElementById('enviadoDatos')){document.getElementById('enviadoDatos').style.display = 'inline';}
			
			document.getElementById('formIdioma').submit();
			
		}
		return document.returnValue;
	
	}
	-->
	</script><div style="border:#3A70B8 solid 1px;"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
    <tr>
    <td height="22" style="background:url(../control_images/fondo_barra.jpg) repeat-x top;"><span class="titulo_ext" style="padding-left:3px;">&nbsp;</span></td>
  </tr>
  <tr>
    <td height="240" align="center"><form name="formIdioma" id="formIdioma" method="post" action="<? echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data" style="margin:0">
		<table width="90%"  border="0" cellspacing="0" cellpadding="0">
		  <tr class="trNormal2">
                <td width="100%"><img src="../control_images/spacer.gif" width="100" height="10"></td>
          </tr>
              <? if($permisos['level'] == "root"){ ?>
              <tr class="trNormal2">
                <td align="center">
                  <table width="98%"  border="0" cellspacing="2" cellpadding="0">
                  <tr>
                    <td height="25" colspan="2" class="error">Crear Idioma </td>
                  </tr>
				  <tr>
                    <td width="20%" align="right" class="status"><? echo tex_nombre ?>: </td>
                    <td width="80%" class="error"><input name="nombre" id="<? echo tex_nombre ?>" type="text" class="box" value="<? if(!empty($_POST['nombre'])){echo $_POST['nombre'];} ?>" size="35"> *</td>
                  </tr>
                  <tr>
                    <td align="right" class="status"><? echo tex_archivo ?>: </td>
                    <td><input name="file_len" type="file" class="box" id="file_len"></td>
                  </tr>
                  <tr>
                    <td>&nbsp;</td>
                    <td><input name="subirIdioma" id="subirIdioma" type="hidden" value="false">
					<input name="subirIdiomaB" type="button" class="bot" id="subirIdiomaB" value="guardar" onClick="return enviarIdioma();">
					<input type="button" id="enviadoDatos" name="enviadoDatos" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none"></td>
                  </tr>
                </table>
                </td>
              </tr>
              <tr class="trNormal2">
                <td>&nbsp;</td>
              </tr>
			  <? }else{
			  
			  echo "<input name=\"dummy_envio\" type=\"text\" id=\"dummy_envio\" style=\"visibility:hidden\" value=\"false\" size=\"2\">";
			  }
			  ?>
              <tr class="trNormal2">
                <td style="padding:7 7 7 7"><? 
			
		
		$var_listado = "itemIdioma";
		$var_listado_accion = "itemIdioma";
		
		$urlArgumentos = "urlModulo=../control/configuracion/cfig_accion_idiomas.php&tipoList=".$var_listado_accion."&id_traduccion=".$id_traduccion;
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