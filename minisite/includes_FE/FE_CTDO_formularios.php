<?php
include("../editor_fck/fckeditor.php");


////////// funcion para guardar datos /////////////////////////////////////
function formContactoGuardaDatos(){

	global $conn, $formularios, $id_traduccion;

	$msgError = "";
	$campoDato = "";
	$funciones = new funciones();

	for($j = 0; $j < count($formularios[$_POST['id_form']]['campos']); $j++){

		if($formularios[$_POST['id_form']]['campos'][$j]['tipo'] == "image" || $formularios[$_POST['id_form']]['campos'][$j]['tipo'] == "file"){ // si es imagen
			if(!empty($formularios[$_POST['id_form']]['campos'][$j]['esRequerido'])){ // si es requerido
				if(!isset($_FILES['campo_0_' . $j]['name']) || !$_FILES['campo_0_' . $j]['name']){ // si viene vacio

					$msgError .= $formularios[$_POST['id_form']]['campos'][$j]['nombre'] . ": " . msg_valid_obligatorio . " ";

				}else{

					$tmp_nombreImagen = split("[.]", $_FILES['campo_0_' . $j]['name']);
					if($formularios[$_POST['id_form']]['campos'][$j]['tipo'] == "image"){
						$Arr_ext = array(".gif", ".jpg", ".jpeg",".png", ".swf", ".fla", ".ai", ".psd", ".cdr", ".tif", ".tiff", ".wmf", ".bmp", ".tga", ".art", ".eps", ".wbmp", ".wbm", ".dib", ".rle");
					}else{
						$Arr_ext = array(".gif", ".jpg", ".jpeg",".png", ".swf", ".fla", ".ai", ".psd", ".cdr", ".tif", ".tiff", ".wmf", ".bmp", ".tga", ".art", ".eps", ".wbmp", ".wbm", ".dib", ".rle", ".html", ".htm", ".txt", ".css", ".rtf", ".xml", ".csv", ".ini", ".doc", ".dot", ".ans", ".asc", ".mcw", ".xls", ".xlt", ".ppt", ".pps", ".pot", ".mht", ".pdf", ".mp3", ".wma", ".midi", ".wav", ".snd", ".au", ".aif", ".aifc", ".aiff", ".mid", ".rmi", ".mpeg", ".asf", ".mpg", ".avi", ".wmv", ".ra", ".zip", ".tar", ".rar", ".tgz", ".arc", ".arj", ".cab", ".taz", ".z");
					}
					if(!isset($tmp_nombreImagen[1]) || !in_array("." . $tmp_nombreImagen[1], $Arr_ext)){
						$tmp_nombreImagen[1] = isset($tmp_nombreImagen[1])?$tmp_nombreImagen[1]:'';
						$msgError .= $formularios[$_POST['id_form']]['campos'][$j]['nombre'] . ": (." . $tmp_nombreImagen[1] . ") " . err_file_archivoNoPerm . " ";
					}

				}
			}
		}

	}
	if(empty($msgError)){

		for($j = 0; $j < count($formularios[$_POST['id_form']]['campos']); $j++){
		if($formularios[$_POST['id_form']]['campos'][$j]['tipo'] != "separador"){

			if(($formularios[$_POST['id_form']]['campos'][$j]['tipo'] == "image" || $formularios[$_POST['id_form']]['campos'][$j]['tipo'] == "file") && $_FILES['campo_0_' . $j]['name']){ // si es image y no vacio
			
			
			$up_archivo = new fileupload;
			if(isset($formularios[$_POST['id_form']]['campos'][$j]['miniatura'])){
				reset($formularios[$_POST['id_form']]['campos'][$j]['miniatura']);
				$up_archivo->thumbs = array();
				while(list($id,$tam) = each($formularios[$_POST['id_form']]['campos'][$j]['miniatura'])){
					$up_archivo->thumbs[] = $tam;
				}
			}
			if($formularios[$_POST['id_form']]['campos'][$j]['tipo'] == "image"){
				$Arr_ext_accept = array(".gif", ".jpg", ".jpeg",".png", ".swf");
			}else if($formularios[$_POST['id_form']]['campos'][$j]['tipo'] == "file"){
				$Arr_ext_accept = array(".zip", ".tar", ".rar", ".tgz", ".arc", ".arj", ".cab", ".taz", ".z",".mp3", ".wma", ".midi", ".wav", ".snd", ".au", ".aif", ".aifc", ".aiff", ".mid", ".rmi", ".mpeg", ".asf", ".mpg", ".avi", ".wmv", ".ra",".gif", ".jpg", ".jpeg",".png", ".swf", ".doc", ".dot", ".ans", ".asc", ".mcw", ".xls", ".xlt", ".ppt", ".pps", ".pot", ".mht", ".pdf", ".html", ".htm", ".txt", ".css", ".rtf", ".xml", ".csv", ".ini");
			}
			$Upload_dir = "../contenido/formularios";
			
			if($up_archivo->upload($_FILES['campo_0_' . $j], $Upload_dir, $Arr_ext_accept)){
				
				$_POST['campo_0_' . $j] = $campoImage = $nombreImagen = $up_archivo->uploaded_file_name;
				
			} else {
				$_POST['campo_0_' . $j] = NULL;
				$msgError .= "<br />" . $up_archivo->msg;
	    	}

		}

		///////////////////////////////////////////////////////////////////////////////
		if($j > 0){
			$campoDato .= "[_VSD_]";
		}
		if(isset($_POST['campo_0_' . $j])){
		$dato = $_POST['campo_0_' . $j];
		$formato = $formularios[$_POST['id_form']]['campos'][$j]['tipo'];

		$campoDato .= $funciones->formatearDatoEscritura($dato, $formato);
		}
		///////////////////////////////////////////////////////////////////////////////


		///////////////////////////////////////////////////////
		///////////////////////////////////////////////////////



		}else{ ///es separador
			if($j > 0){
				$campoDato .= "[_VSD_]";
			}
			$campoDato .= "[_VSDseparador_]";
		} // fin si no es separador
		} /// fin for campos
		
		//$conn->Execute("INSERT INTO " . preDB . "formularios_traduccion (id_formulario,id_idioma,dato) values (".$_POST['id_form'].",".$id_traduccion.",'".$campoDato."')");
		$rs = $conn->Execute("SELECT * FROM " . preDB . "formularios_traduccion WHERE id_traduccion = -1");
		$array_add = array();
		$array_add["id_formulario"] = $_POST['id_form'];
		$array_add["id_idioma"] = $id_traduccion;
		$array_add["dato"] = $campoDato;
		$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
		$conn->Execute($insertSQL);
		$rs->Close();
		
	} /// fin si no hay mensaje de error

	return $msgError;

}
// fin funcion para guardar datos /////////////////////////////////////










///////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////
///////////////// formulario enviado //////////////////////////////////////
if(isset($_POST['enviarForm']) && $_POST['enviarForm'] == "true"){

	$id_form = $_POST['id_form'];
	
	if(!empty($formularios[$id_form]['guardarDatos'])){
		$msgError = $formularios[$id_form]['guardarDatos'](); //// llamada a la funcion que guarda los datos
	}
	
	$locacion = $_SERVER['PHP_SELF'] . "?";
	if(!empty($_SERVER['QUERY_STRING'])){
		$locacion .= $_SERVER['QUERY_STRING'] . "&";
	}
	
	if(empty($msgError)){

		ValidarMailInjection($_POST['id_form']);
		
		$rs = $conn->Execute("SELECT * FROM " . preDB . "formularios WHERE id_formulario = " . $id_form . " AND idioma = " . $id_traduccion);
		if($rs->RecordCount() > 0){ /// si existe el formulario


			/////////////// Contenido del mail //////////////////////
			include("../includes_FE/FE_mail_contacto.php");
			/////////////////////////////////////////////////////////
			/////////////////////////////////////////////////////////
			/////////////////////////////////////////////////////////


			//$rssys = $conn->Execute("SELECT * FROM " . preDB . "system WHERE 1");

			$mail = new phpmailer();
			if(isset($indiceCampoEmail)){
				
				ValidarMailInjection($_POST['campo_0_' . $indiceCampoEmail]);
				
				$mail->From = strtolower($_POST['campo_0_' . $indiceCampoEmail]);
				$mail->FromName = $_POST['campo_0_' . $indiceCampoEmail];
				/*if(isset($_POST['campo_0_0'])){
					$mail->FromName = $_POST['campo_0_0'];
				}else{
					$mail->FromName = $_POST['campo_0_' . $indiceCampoEmail];
				}*/
			}else if(isset($_POST['campo_0_0'])){
			
				ValidarMailInjection($_POST['campo_0_0']);
				$mail->FromName = $_POST['campo_0_0'];
				
			}

			if(!empty($rs->fields['PARA'])){
				$mail->AddAddress($rs->fields['PARA']);
			}else{
				$mail->AddAddress(emailSistema);
			}
			if(!empty($rs->fields['CC'])){
				$mail->AddCC($rs->fields['CC']);
			}

			$mail->Username = userEmailSistema;
			$mail->Password = passEmailSistema;
			$mail->WordWrap = 72;
			$mail->IsHTML(true);

			$mail->Subject = $rs->fields['asunto'];
			$mail->Body    = $buffer;

			$mail->Send();
			
			//echo $buffer;
			
			if(!empty($formularios[$id_form]['email']['copiaParaUsuario']) && isset($indiceCampoEmail)){

				$mail->ClearAddresses();
				$mail->ClearCCs();

				ValidarMailInjection($_POST['campo_0_' . $indiceCampoEmail]);
				$mail->AddAddress(strtolower($_POST['campo_0_' . $indiceCampoEmail]));
				
				if(!empty($rs->fields['PARA'])){
					$mail->From = strtolower($rs->fields['PARA']);
				}else{
					$mail->From = strtolower(emailSistema);
				}
				
				$mail->FromName = tit_pagina;

				$mail->Username = userEmailSistema;
				$mail->Password = passEmailSistema;
				$mail->WordWrap = 72;
				$mail->IsHTML(true);

				$mail->Subject = $rs->fields['asunto'];
				$mail->Body    = $buffer;

				$mail->Send();

			}



		}/// fin si existe el formulario
		$rs->Close();
		//echo $buffer;
		//exit;
		//// volver a hoja de confirmacion
		
		
		header("location:" . $locacion . "formEnviado=ok&id_cat=" . $_SESSION['sess_id_cat']);


	}else{
		$msg = urlencode($msgError);
		header("location:" . $locacion . "msg=$msg&id_cat=" . $_SESSION['sess_id_cat']);
	}

}
///////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////






///////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////
/////// funcion formulario ////////////////////////////////////////////////
function FE_formulario($id_form = 0, $nombreProdServ = ""){

	global $conn, $formularios, $estiloEditorDefault;

		$id_traduccion = $_SESSION['sess_id_traduccion'];
		$rs = $conn->Execute("SELECT * FROM " . preDB . "formularios WHERE id_formulario = " . $id_form . " AND idioma = " . $id_traduccion);
		if($rs->RecordCount() > 0){ /// si existe el formulario


		$skin["align"]				=	"right";	//left, right, center. alineacion de las etiquetas
		$skin["estiloTexto"]		=	"etiquetas";	//estilo de las etiquetas
		$skin["estiloCampo"]		=	"box";		//estilo de los campos de formulario
		$skin["estiloBoton"]		=	"bot";		//estilo de los botones


///////////////////////////////////////////////////////////////////////////
////////////////////// si formulario no enviado ///////////////////////////
if(empty($_GET['formEnviado'])){


  $javaValidar = "";
  if(isset($formularios[$id_form])){
  	for($j = 0; $j < count($formularios[$id_form]['campos']); $j++){
		$validarQue = "";
		if(!empty($formularios[$id_form]['campos'][$j]['esRequerido'])){
			$validarQue .= "R";
		}
		if(!empty($formularios[$id_form]['campos'][$j]['esEmail'])){
			$validarQue .= "isEmail";
		}
		if(!empty($formularios[$id_form]['campos'][$j]['esNumero'])){
			$validarQue .= "isNaN";
		}
		if(!empty($formularios[$id_form]['campos'][$j]['esFecha'])){
			$validarQue .= "isDate";
		}
		if(!empty($formularios[$id_form]['campos'][$j]['esNumeroEntre'])){
			$validarQue .= "inRange " . $formularios[$id_form]['campos'][$j]['esNumeroEntre'];
		}

		if(!empty($validarQue)){
		if(!empty($javaValidar)){
			$javaValidar .= ",";
		}
		$javaValidar .= "'campo_0_" . $j . "','','" . $validarQue . "'";
		}
	}
  }

?><div class="parrafo"><?php echo $rs->fields['contenido'] ?></div><?php 

if(!empty($_GET['msg'])){  

?><div class="error"><?php echo urldecode($_GET['msg']); ?></div><?php 

}

?><script language="javascript">
<!--
	function enviarFormulario_<?php echo $id_form; ?>(){
							
		FE_validateForm(<? echo $javaValidar ?>);

		if(document.returnValue){
			
			document.getElementById('enviarForm').value=true;
			document.getElementById('enviarForm<?php echo $id_form; ?>').disabled='disabled';
			document.getElementById('enviarForm<?php echo $id_form; ?>').value= '<?php echo fra_guardando_datos ?>';
			document.getElementById('formulario<?php echo $id_form; ?>').submit();
			
		}else{
		
			document.getElementById('enviarForm').value=false;
			
		}
		return document.returnValue;
		
	}
-->
</script><form name="formulario<?php echo $id_form; ?>" method="post" action="<? 

if(!empty($_SERVER['QUERY_STRING'])){
	echo $_SERVER['PHP_SELF'] . "?" . $_SERVER['QUERY_STRING'];
}else{
	echo $_SERVER['PHP_SELF'];
}


?>" enctype="multipart/form-data" style="margin:0;">
  <table width="100%"  border="0" cellspacing="1" cellpadding="0">
    <tr>
      <td colspan="2"><div id="objPaginadoStatus">&nbsp;</div></td>
    </tr>
	<?php
	
	for($i = 0; $i < count($formularios[$id_form]['campos']); $i++){

	if($formularios[$id_form]['campos'][$i]['tipo'] == "separador"){ // si es separador
	?>
	<tr>
      <td colspan="2"><hr width="50%" size="1" noshade color="#99ccff"></td>
    </tr>
	<?php
	}else{
	$tagID = str_replace(" ", "_", $formularios[$id_form]['campos'][$i]['nombre']);
	?>
	<tr>
      <td width="38%" style="padding:0px 10px 0px 10px" align="<?php echo $skin['align'] ?>" valign="top" class="<?php echo $skin['estiloTexto'] ?>"><?php  if(!empty($formularios[$id_form]['campos'][$i]['nombre']) && $formularios[$id_form]['campos'][$i]['tipo'] != "hidden"){echo $formularios[$id_form]['campos'][$i]['nombre'] . ":";} ?></td>
      <td width="62%" valign="top" class="<?php echo $skin['estiloTexto'] ?>"><?
		
		if($formularios[$id_form]['campos'][$i]['tipo'] == "hidden"){
		if(!empty($_SESSION['sess_id_prod_reserva'])){
		?>
		<input name="campo_0_<? echo $i ?>" type="hidden" value="<? echo $nombreProdServ . " (ID. " . $_SESSION['sess_id_prod_reserva'] . ")"; ?>">
		<?
		}
		}else if($formularios[$id_form]['campos'][$i]['tipo'] == "text"){
		?>
		<input name="campo_0_<? echo $i ?>" type="text" class="<?php echo $skin['estiloCampo'] ?>" id="<? echo $tagID; ?>" value="<? if(isset($_POST['campo_0_' . $i])){echo $_POST['campo_0_' . $i];} ?>" size="30" maxlength="250" />
		<?
		}else if($formularios[$id_form]['campos'][$i]['tipo'] == "longText"){
		?>
		<textarea name="campo_0_<? echo $i ?>" rows="4" class="<?php echo $skin['estiloCampo'] ?>" id="<? echo $tagID; ?>" style="width:80%;padding:5px 5px 5px 5px" cols="0"><? if(isset($_POST['campo_0_' . $i])){echo $_POST['campo_0_' . $i];} ?></textarea>
		<?
		}else if($formularios[$id_form]['campos'][$i]['tipo'] == "editorLongText"){
		echo "&nbsp;</td></tr><tr><td colspan=\"2\" class=\"menu\">";

		$args['contenido'] = isset($_POST['campo_0_' . $i])?$_POST['campo_0_' . $i]:'';
		$args['nombreCampo'] = 'campo_0_' . $i;
		$args['idioma'] = prefijoLen;
		$args['estiloEditor'] = $estiloEditorDefault;
		$args['tipoEditor'] = 'full';
		$args['altura'] = 200;
		$funciones = new funciones();
		$funciones->init_editor($args);

		}else if($formularios[$id_form]['campos'][$i]['tipo'] == "image" || $formularios[$id_form]['campos'][$i]['tipo'] == "file"){
		?>
		<input name="campo_0_<? echo $i ?>" type="file" value="<? if(isset($_FILES['campo_0_' . $i]['name'])){echo $_FILES['campo_0_' . $i]['name'];} ?>" class="<?php echo $skin['estiloCampo'] ?>" id="<? echo $tagID; ?>" />
		<?
		}else if($formularios[$id_form]['campos'][$i]['tipo'] == "date"){
		?>
		<script language="javascript" type="text/javascript">
		addCalendar("calendar_0_<? echo $i ?>", "<? echo $formularios[$id_form]['campos'][$i]['nombre']; ?>", "campo_0_<? echo $i ?>", "formulario<?php echo $id_form; ?>");
		setColor("#B5CBE2", "#EBF2F8", "#EBF2F8", "#FFFFFF", "#23507C", "#EBF2F8", "#ffffff");
		setFontColor("#FFFFFF", "#000000", "#333333", "#ffffff", "#23507C");
		</script>
		<input name="campo_0_<? echo $i ?>" onclick="Javascript: showCal('calendar_0_<? echo $i ?>')" type="text" value="<? if(isset($_POST['campo_0_' . $i])){echo $_POST['campo_0_' . $i];} ?>" class="<?php echo $skin['estiloCampo'] ?>" id="<? echo $tagID; ?>" size="15" maxlength="10" />
		<a href="Javascript: showCal('calendar_0_<? echo $i ?>')"><img src="../control/contenido/images/icon_cal_fe.gif" border="0" align="middle" /></a> <span class="status"><? //echo formatoFechaEj ?></span>
		<?
		}else if($formularios[$id_form]['campos'][$i]['tipo'] == "int"){
		?>
		<input name="campo_0_<? echo $i ?>" type="text" value="<? if(isset($_POST['campo_0_' . $i])){echo $_POST['campo_0_' . $i];} ?>" class="<?php echo $skin['estiloCampo'] ?>" id="<? echo $tagID; ?>" size="15" maxlength="150" />
		<?
		}else if($formularios[$id_form]['campos'][$i]['tipo'] == "currency"){
		?>
		<input name="campo_0_<? echo $i ?>" type="text" value="<? if(isset($_POST['campo_0_' . $i])){echo $_POST['campo_0_' . $i];} ?>" class="<?php echo $skin['estiloCampo'] ?>" id="<? echo $tagID; ?>" size="15" maxlength="150" />
		<?
		}else if($formularios[$id_form]['campos'][$i]['tipo'] == "menuSelect" && isset($formularios[$id_form]['campos'][$i]['origen']) && is_array($formularios[$id_form]['campos'][$i]['origen'])){
		?>
		<select name="campo_0_<? echo $i ?>" class="<?php echo $skin['estiloCampo'] ?>">
		  <?php while(list($id, $valor) = each($formularios[$id_form]['campos'][$i]['origen'])){ ?>
		  <option value="<? echo $id ?>" <? if(isset($_POST['campo_0_' . $i]) && $_POST['campo_0_' . $i] == $id){echo "selected";} ?>><? echo $valor ?></option>
		  <? } ?>
		</select>
		<?
		}else if($formularios[$id_form]['campos'][$i]['tipo'] == "radioButton" && isset($formularios[$id_form]['campos'][$i]['origen']) && is_array($formularios[$id_form]['campos'][$i]['origen'])){
		$control = true;
		while(list($id, $valor) = each($formularios[$id_form]['campos'][$i]['origen'])){
		?>
		<input name="campo_0_<? echo $i ?>" id="<?php echo $i."_".$id ?>" type="radio" value="<?php echo $id ?>" <? if(isset($_POST['campo_0_' . $i])){if($_POST['campo_0_' . $i] == $id){echo "checked=\"checked\"";};}else{if($control){echo "checked=\"checked\"";}} ?> />
		<label for="<?php echo $i."_".$id ?>"><?php echo $valor ?></label>
		<? $control = false;
		}
		}else if($formularios[$id_form]['campos'][$i]['tipo'] == "checkBox" && isset($formularios[$id_form]['campos'][$i]['origen']) && is_array($formularios[$id_form]['campos'][$i]['origen'])){
		while(list($id, $valor) = each($formularios[$id_form]['campos'][$i]['origen'])){
		?>
		<input name="campo_0_<? echo $i ?>[]" id="<?php echo $i."_".$id ?>" type="checkbox" value="<?php echo $id ?>" />
		<label for="<?php echo $i."_".$id ?>"><?php echo $valor ?></label>
		<? }
		} /// fin tipos de datos
		if(!empty($formularios[$id_form]['campos'][$i]['esRequerido'])){
		?>
		<span class="error">&nbsp;*</span>
	  <? } 
	  
	  if(!empty($formularios[$id_form]['campos'][$i]['texto'])){

		?><span class="<?php echo $skin['estiloTexto'] ?>">&nbsp;<?php echo $formularios[$id_form]['campos'][$i]['texto']; ?></span><?

		}
	  ?></td>
    </tr>
	<?php
	} // fin si no es separador

	} /// fin for

	?>
	<tr>
      <td colspan="2"><div id="objPaginadoStatus">&nbsp;</div></td>
    </tr>
	<tr>
	  <td>&nbsp;</td>
	  <td><input name="enviarForm" type="hidden" id="enviarForm" value="false">
	  <input type="button" name="enviarForm<?php echo $id_form; ?>" id="enviarForm<?php echo $id_form; ?>" value="<? echo $formularios[$id_form]['boton'] ?>" class="<?php echo $skin['estiloBoton'] ?>" onclick="Javascript: return enviarFormulario_<?php echo $id_form; ?>();" />
      <input name="id_form" type="hidden" id="id_form" value="<?php echo $id_form; ?>" /></td>
    </tr>
	<tr>
	  <td>&nbsp;</td>
	  <td>&nbsp;</td>
    </tr>
  </table>
</form>
<?php

///////////////////////////////////////////////////////////////////////////
}else{ //////////// si formulario enviado /////////////////////////////////

?><div class="parrafo"><?php echo $rs->fields['confirmacion'] ?></div><?php

} /// fin si formulario enviado ///////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////
} /// fin si existe el formulario
$rs->Close();

} // fin funcion

?>
