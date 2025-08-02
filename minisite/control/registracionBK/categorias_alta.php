<?php
function categoria()
{
	global $conn, $permisos, $contenidos, $modulos, $estiloEditorDefault;

	$id_grupo = (!empty($_SESSION['sess_id_grupo'])) ? (int) $_SESSION['sess_id_grupo'] : 0;
	$id_tipo = (!empty($_SESSION['sess_id_tipo'])) ? (int) $_SESSION['sess_id_tipo'] : 0;
	//$id_cat = $_SESSION[$_SESSION['sess_idioma'] . '_id_cat_' . $id_grupo];
	$id_cat = $_SESSION['sess_id_cat_BO'];
	$id_tipo = (isset($_GET['id_tipo'])) ? $_GET['id_tipo'] : $id_grupo;

	$funciones = new funciones();

	if(isset($modulos["CONTENIDO"]['grupo'][$id_grupo]['contenidos'])){
		$idContJava = $modulos["CONTENIDO"]['grupo'][$id_grupo]['contenidos'];
	}else{
		$idContJava = 0;
	}
		$javaVal = "";
		$javaOnSubmit = "";

		$i = 0;
		for($i = 0; $i < count($contenidos[$idContJava]['fichas'][0]['campos']); $i++){
			$validarQue = "";
			$validarQue = $funciones->armarValidacionContenidos($idContJava, 0, $i);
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
	var enviado = false;
	function enviarFormulario(){

		<?php echo $javaOnSubmit; ?>

		if(!document.enviado){
			if(document.returnValue){

				document.enviado = true;

				if(document.getElementById('publicar_altaB')){document.getElementById('publicar_altaB').style.display = 'none';}
				if(document.getElementById('borrador_altaB')){document.getElementById('borrador_altaB').style.display = 'none';}

				if(document.getElementById('cancelar')){document.getElementById('cancelar').style.display = 'none';}
				if(document.getElementById('enviadoDatos')){document.getElementById('enviadoDatos').style.display = 'inline';}
				document.getElementById('ficha_0').submit();
			}else{
			document.getElementById('publicar_alta').value = false;
			document.getElementById('borrador_alta').value = false;
			}
			return document.returnValue;
		}else{
			document.getElementById('publicar_alta').value = false;
			document.getElementById('borrador_alta').value = false;
			document.enviado = false;
			return false;
		}

	}
	-->
	</script><div style="border:#3A70B8 solid 1px;"><form name="ficha_0" id="ficha_0" method="post" action="<? echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data" style="margin:0;"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
    <tr>
    <td height="22" style="background:url(../control_images/fondo_barra.jpg) repeat-x top;"><span class="titulo_ext" style="padding-left:3px;">&nbsp;</span></td>
  </tr>
  <tr>
    <td align="center" class="td_col_fondoLogin"><table width="97%"  border="0" cellspacing="0" cellpadding="0">
		<tr valign="bottom">
          <td colspan="5"><img src="contenido/images/menu_contenido.gif" width="45" height="45" align="absmiddle"><span class="titulo_cat"><? echo $modulos["CONTENIDO"]['grupo'][$id_grupo]['nombre'] ?></span></td>
        </tr>
        <tr>
          <td width="100%" valign="bottom" nowrap class="status"><? echo tex_ubicacion ?>:</td>
          <td width="1" valign="bottom" nowrap class="status"><? echo tex_orden ?>:</td>
		  <td width="1" valign="bottom" nowrap class="status" style="padding-left:10"><?php

		$rst = $conn->Execute("SELECT * FROM " . preDB . "idiomas WHERE 1 ORDER BY id_idioma");

		if($rst->RecordCount() > 1){

		echo tex_idioma . ":";
		}
		?></td>
        </tr>
        <tr>
          <td class="menu"><?
			$idioma						=	$_SESSION['sess_id_traduccion'];
			$param["div"]				=	"-";
			$param['nombreCombo']		=	"indice";
			$param['indice']			=	$id_cat;//$indice;
			$param['nuevaCat']			=	1;
			$activa = "";
			$disabled = "";

			categorias_menu_combo($id_grupo, $idioma, $param, $activa, $disabled);

			?></td>
			<td nowrap><input name="ord" type="text" class="box" value="<? if(isset($_POST['ord']) && $_POST['ord'] != ""){echo $_POST['ord'];}else{echo 1;} ?>" size="5"></td>
          <td nowrap class="menu"><?
		if($rst->RecordCount() > 1){
		?><img src="../control_images/div_vert.gif" width="2" height="17" hspace="5" align="absmiddle">
            <select name="traduccion" class="box">
              <? while(!$rst->EOF){ ?>
              <option value="<? echo $rst->fields['id_idioma'] ?>" <? if($_SESSION['sess_id_traduccion'] == $rst->fields['id_idioma']){echo "selected";} ?>><? echo $rst->fields['nombre'] ?></option>
              <?
			$rst->MoveNext();
			}
			?>
            </select>
            <?
		  }else if($rst->RecordCount() == 1){
		  	//echo "<strong>" . $rst->fields['nombre'] . "</strong>";
			echo "<input name=\"traduccion\" type=\"hidden\" id=\"traduccion\" value=\"" . $rst->fields['id_idioma'] . "\">";
		  }
		  
		  $rst->Close();
		  
		  ?></td>
        </tr>
        <tr>
          <td class="menu"><?

		  if($permisos['level'] == "root"){

		reset($modulos);
		$temp_modulo = $modulos;

		?><select name="id_tipo" id="id_tipo" class="box">
            <?
			while (list ($clave, $val) = each ($temp_modulo["CONTENIDO"]['grupo'])) {
				if((isset($modulos["CONTENIDO"]['grupo'][$clave]['interModular']) && $modulos["CONTENIDO"]['grupo'][$clave]['interModular']) || $clave == $id_grupo){
				$selected = "";
				if(isset($_POST['id_tipo']) && $_POST['id_tipo'] != "" && $_POST['id_tipo'] == $clave){
					$selected = "selected";
				}else if(isset($_GET['id_tipo']) && $_GET['id_tipo'] != "" && $_GET['id_tipo'] == $clave){
					$selected = "selected";
				}else if(isset($id_grupo) && $id_grupo == $clave){
					$selected = "selected";
				}
			?>
			<option value="<? echo $clave ?>" <? echo $selected ?>><? echo $modulos["CONTENIDO"]['grupo'][$clave]['nombre'] ?></option>
			<?
				}
			}
			?>
          </select><? }else{
			echo "<input name=\"id_tipo\" type=\"hidden\" id=\"id_tipo\" value=\"" . $id_grupo . "\">";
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

		if(isset($modulos["CONTENIDO"]['grupo'][$id_tipo]['contenidos'])){
			$idContenido = $modulos["CONTENIDO"]['grupo'][$id_tipo]['contenidos'];
		}else{
			$idContenido = 0;
		}

	$i = 0;
	for($i = 0; $i < count($contenidos[$idContenido]['fichas'][0]['campos']); $i++){ //// por cada campo de contenido
	if(!empty($contenidos[$idContenido]['fichas'][0]['campos'][$i]['nombre'])){
		$tagID = $contenidos[$idContenido]['fichas'][0]['campos'][$i]['nombre'];
	}else{
		$tagID = "";
	}
	?>
      <tr>
        <td align="right" valign="top" class="status"><?php  if(!empty($contenidos[$idContenido]['fichas'][0]['campos'][$i]['nombre'])){echo $contenidos[$idContenido]['fichas'][0]['campos'][$i]['nombre'] . ":";} ?>&nbsp;</td>
        <td valign="top" class="parrafo"><?

		$arrContenido = $contenidos[$idContenido];
		$arrContenidoTipo = $idContenido;
		$arr_id_ficha = 0;
		$arr_id_campo = $i;
		//$arrPrecarga = $arrCampo;

		$funciones->getInputField( $arrContenido, $arrContenidoTipo, $arr_id_ficha, $arr_id_campo );

		?></td>
      </tr>
      <?php

	} /// fin por cada campo de contenido

	?>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2">
		<input name="borrador_alta" type="hidden" id="borrador_alta" value="false">
		<input name="publicar_alta" type="hidden" id="publicar_alta" value="false">
		<input type="button" name="publicar_altaB" id="publicar_altaB" value="<? echo tex_publicar ?>" class="bot" onClick="document.getElementById('publicar_alta').value = true; return enviarFormulario();">
		<input type="button" name="borrador_altaB" id="borrador_altaB" value="<? echo fra_guardar_en_borrador ?>" class="bot" onClick="document.getElementById('borrador_alta').value = true; return enviarFormulario();">
		<input type="button" id="enviadoDatos" name="enviadoDatos" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none">
		<input name="idContenido" type="hidden" id="idContenido" value="<? echo $idContenido ?>">
		<input type="button" name="cancelar" id="cancelar" value="<? echo tex_cancelar ?>" class="bot" onClick="javascript: window.location='contenido.php?modAccion=CTDO_HOJAS'">
		</td>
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
