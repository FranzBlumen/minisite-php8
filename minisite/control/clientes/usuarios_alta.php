<?php
function usuarios()
{
	global $conn, $permisos, $clientes,$estiloEditorDefault;

	$tipoUser = !empty($_SESSION['sess_tipoUser']) ? (int) $_SESSION['sess_tipoUser'] : 0;

	$funciones = new funciones();

	$javaVal = "";
	$javaOnSubmit = "";

	$i = 0;
	for($i = 0; $i < count($clientes[$tipoUser]['fichas'][0]['campos']); $i++){
		$validarQue = "";
		$validarQue = $funciones->armarValidacionClientes($tipoUser, 0, $i);
		if(!empty($validarQue)){
			if(!empty($javaVal)){
				$javaVal .= ",";
			}
			$javaVal .= "'campo_0_" . $i . "','','" . $validarQue . "'";
		}
	} // for
	$javaOnSubmit = "validateForm(" . $javaVal . ");";


?><script language="javascript">
	<!--
	//var enviadoa = false;
	function enviarFormulario(){

		<?php echo $javaOnSubmit; ?>

		//if(!document.enviadoa){
			if(document.returnValue){

				//document.enviadoa = true;

				if(document.getElementById('publicar_alta')){document.getElementById('publicar_alta').style.display = 'none';}
				if(document.getElementById('borrador_alta')){document.getElementById('borrador_alta').style.display = 'none';}

				if(document.getElementById('cancelar')){document.getElementById('cancelar').style.display = 'none';}
				if(document.getElementById('enviadoDatos')){document.getElementById('enviadoDatos').style.display = 'inline';}
				document.getElementById('ficha_0').submit();
			}
			return document.returnValue;
		/*}else{
			document.enviadoa = false;
			return false;
		}*/

	}
	-->
	</script><div style="border:#3A70B8 solid 1px;"><form name="ficha_0" id="ficha_0" method="post" action="<? echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data" onsubmit="return enviarFormulario();" style="margin:0;"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
<tr>
    <td height="22" style="background:url(../control_images/fondo_barra.jpg) repeat-x top;"><span class="titulo_ext" style="padding-left:3px;">&nbsp;</span></td>
  </tr>
  <tr>
    <td align="center" class="td_col_fondoLogin"><table width="97%"  border="0" cellspacing="0" cellpadding="0">
		<tr valign="bottom">
          <td colspan="5"><?php /* ?><img src="contenido/images/menu_productos.gif" width="45" height="45" align="absmiddle"><?php */ ?><span class="titulo_cat"><? echo $clientes[$tipoUser]['nombre'] ?></span></td>
        </tr>
        <tr>
          <td width="100%" valign="bottom" nowrap class="status">&nbsp;</td>
          <td width="1" valign="bottom" nowrap class="status">&nbsp;</td>
		  <td width="1" valign="bottom" nowrap class="status">&nbsp;</td>
        </tr>
        <tr>
          <td class="menu"><?php

		  if($permisos['level'] == "root" && $_SESSION['sess_modAccion'] != "CLIENTES_LISTA_ALTA"){

				reset($clientes);
				$temp_clientes = $clientes;
			?>
            <select name="tipoUser" id="tipoUser" class="box">
              <?php

			  while (list ($clave, $val) = each ($temp_clientes[$tipoUser])) {
				if(!empty($clientes[$tipoUser][$clave]) || $clave == $tipoUser){
					$selected = "";
					if(isset($_POST['tipoUser']) && $_POST['tipoUser'] != "" && $_POST['tipoUser'] == $clave){
							$selected = "selected";
					}else if(isset($_GET['tipoUser']) && $_GET['tipoUser'] != "" && $_GET['tipoUser'] == $clave){
							$selected = "selected";
					}else if($clave == $tipoUser){
						$selected = "selected";
					}
				?>
              <option value="<?php echo $clave ?>" <?php echo $selected ?>><?php echo $clientes[$clave]['nombre'] ?></option>
        <?php }
			}
		?>
            </select>
            <?php

		  }else{ /// si nivel no es root

			  echo "<input name=\"tipoUser\" type=\"hidden\" id=\"tipoUser\" value=\"" . $tipoUser . "\">";

		  }
		  ?></td>
          <td nowrap></td>
          <td nowrap class="menu"></td>
        </tr>
      </table></td>
  </tr>
  <tr class="td_col_fondoLogin">
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td background="../control_images/fondo_solapa.jpg"><table width="5%"  border="0" cellspacing="0" cellpadding="0">
      <tr align="center">
        <td class="botiVisible" id="boti_general"><img src="../control_images/spacer.gif" width="7" height="21"></td>
        <td class="botVisible" width="100%" nowrap id="bot_general"><span class="accion"><? echo tex_general ?></span></td>
        <td class="botdVisible" id="botd_general"><img src="../control_images/spacer.gif" width="11" height="21"></td>
        </tr>
    </table></td>
  </tr>
  <tr>
    <td bgcolor="#FFFFFF"><table width="97%"  border="0" align="center" cellpadding="1" cellspacing="0">
      <tr>
        <td width="25%">&nbsp;</td>
        <td width="75%">&nbsp;</td>
      </tr>
      <?php

	$i = 0;
	for($i = 0; $i < count($clientes[$tipoUser]['fichas'][0]['campos']); $i++){ //// por cada campo de contenido
	if(isset($clientes[$tipoUser]['fichas'][0]['campos'])){
	$tagID = (isset($clientes[$tipoUser]['fichas'][0]['campos'][$i]['nombre'])) ? $clientes[$tipoUser]['fichas'][0]['campos'][$i]['nombre'] : "";
	?>
      <tr>
        <td align="right" valign="top" class="status"><?php  if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$i]['nombre'])){echo $clientes[$tipoUser]['fichas'][0]['campos'][$i]['nombre'] . ":";} ?>&nbsp;</td>
        <td valign="top" class="parrafo"><?

		$arrContenido = $clientes[$tipoUser];
		$arrContenidoTipo = $tipoUser;
		$arr_id_ficha = 0;
		$arr_id_campo = $i;
		//$arrPrecarga = $arrCampo;

		$funciones->getInputField( $arrContenido, $arrContenidoTipo, $arr_id_ficha, $arr_id_campo );

		?></td>
      </tr>
      <?php
	}
	} /// fin por cada campo de contenido

	?>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2">
		<input type="submit" name="publicar_alta" id="publicar_alta" value="<? echo tex_publicar ?>" class="bot" onClick="return enviarFormulario();">
		<input type="submit" name="borrador_alta" id="borrador_alta" value="<? echo fra_guardar_en_borrador ?>" class="bot" onClick="return enviarFormulario();">
		<input type="button" id="enviadoDatos" name="enviadoDatos" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none">
		<input name="tipoUser" type="hidden" id="tipoUser" value="<? echo $tipoUser ?>">
		<input name="level" type="hidden" id="level" value="customer">
		<?php

	  if($_SESSION['sess_modAccion'] == "CLIENTES_LISTA_ALTA"){
	  	$preModAccion = "?modAccion=CLIENTES_LISTA";
	  }else{
	  	$preModAccion = "?modAccion=CLIENTES_LISTA&solapa=" . $clientes[$tipoUser]['solapa'];
	  }

	  ?><input type="button" name="cancelar" id="cancelar" value="<? echo tex_cancelar ?>" class="bot" onClick="javascript: window.location='clientes.php<? echo $preModAccion; ?>'"></td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
    </table></td>
  </tr>  
  <tr>
    <td height="1" background="../control_images/div_hor_pie.gif"><img src="../control_images/div_hor_pie.gif" width="12" height="2"></td>
  </tr>
      <tr>
        <td height="22" background="../control_images/pie.jpg" style="background-repeat:repeat-x">&nbsp;</td>
      </tr>          
    </table></form></div>
<?


} // fin funcion categoria
?>
