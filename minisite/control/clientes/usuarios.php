<?php
function usuarios()
{
	global $conn, $permisos, $clientes, $estiloEditorDefault;


	if(isset($_POST['solapa'])){
		$_GET['solapa'] = $_POST['solapa'];
	}
	//$tipoUser = isset($_SESSION['sess_tipoUser']) ? (int) $_SESSION['sess_tipoUser'] : "";
	$id_user = $_SESSION['sess_id_user'];

	if(isset($_GET['id_user'])){
		$id_user = $_SESSION['sess_id_user'] = (int) $_GET['id_user'];
	}else if(isset($_SESSION['sess_id_user'])){
		$id_user = $_SESSION['sess_id_user'];
	}else{
		$id_user = 0;
	}
	$id_traduccion = (isset($_SESSION['sess_id_traduccion'])) ? $_SESSION['sess_id_traduccion'] : 1;

	$funciones = new funciones();

	if($id_user > 0){

		/*$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $id_user);
		$tipoUser = $rs->fields['id_tipo'];
		if(isset($_GET['id_user'])){
			$_SESSION['sess_tipoUser'] = $tipoUser;
		}
		*/
		///////////////////////////////////////////////////////////////////////////////////
		////////////////////////      FICHAS      /////////////////////////////////////////
		///////////////////////////////////////////////////////////////////////////////////
		$sqlMultiple = "";
		/*$arrCamposF = array();
		if(!empty($clientes[$tipoUser]['fichas'])){
		for($i = 0; $i < count($clientes[$tipoUser]['fichas']); $i++){
			if($clientes[$tipoUser]['fichas'][$i]['multiple'] == 1 || $clientes[$tipoUser]['fichas'][$i]['multiple'] == 2){
				$sqlMultiple .= " AND " . preDB . "usuarios_traduccion.id_ficha <> " . $i;
			}
		}
		}
		$rs->Close();
		*/
		$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios," . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios.id_usuario = ".$id_user." " . $sqlMultiple . " ORDER BY " . preDB . "usuarios_traduccion.id_ficha");

			if($rs->RecordCount() > 0){
				
				$_SESSION['sess_tipoUser'] = $tipoUser = $rs->fields['id_tipo'];
				
				$arrCampos['user'] = $rs->fields['user'];
				$arrCampos['email'] = $rs->fields['email'];
				$arrCampos['activa'] = $rs->fields['activa'];
				$arrCampos['id_tipo'] = $rs->fields['id_tipo'];
				$arrCampos['fecha_alta'] = $rs->fields['fecha_alta'];
				$arrCampos['fecha_modificacion'] = $rs->fields['fecha_modificacion'];
				$arrCampos['level'] = $rs->fields['level'];

				while(!$rs->EOF){
					
					if($clientes[$tipoUser]['fichas'][$rs->fields['id_ficha']]['multiple'] != 1 && $clientes[$tipoUser]['fichas'][$rs->fields['id_ficha']]['multiple'] != 2){
	

						$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
						$arrCamposF[$rs->fields['id_ficha']]['id_traduccion'] = $rs->fields['id_traduccion'];
						$arrCamposF[$rs->fields['id_ficha']]['id_multiple'] = $rs->fields['id_multiple'];
	
						for($j=0;$j<count($arrDatos);$j++){
	
						if($rs->fields['id_ficha'] == 0 && $j == 0){
							if(($clientes[$tipoUser]['fichas'][$rs->fields['id_ficha']]['campos'][$j]['tipo'] == "menuSelect" || $clientes[$tipoUser]['fichas'][$rs->fields['id_ficha']]['campos'][$j]['tipo'] == "checkBox" || $clientes[$tipoUser]['fichas'][$rs->fields['id_ficha']]['campos'][$j]['tipo'] == "radioButton") && isset($clientes[$tipoUser]['fichas'][$rs->fields['id_ficha']]['campos'][$j]['origen'][$arrDatos[$j]])){
								$arrCampos['nombre'] = $clientes[$tipoUser]['fichas'][$rs->fields['id_ficha']]['campos'][$j]['origen'][$arrDatos[$j]];
							}else{
								$arrCampos['nombre'] = $arrDatos[$j];
							}
						}
						$arrCamposF['id_multiple' . $rs->fields['id_ficha']] = $rs->fields['id_multiple'];
						///////////////////////////////////////////////////////////////////////////////
						if(isset($clientes[$tipoUser]['fichas'][$rs->fields['id_ficha']]['campos'][$j])){
						$dato = $arrDatos[$j];
						$formato = $clientes[$tipoUser]['fichas'][$rs->fields['id_ficha']]['campos'][$j]['tipo'];
	
						$arrCamposF[$rs->fields['id_ficha']][$j]['dato'] = $funciones->formatearDatoLectura($dato, $formato);
						}
						///////////////////////////////////////////////////////////////////////////////
	
						} //fin for
						
						
					
					}
					
				$rs->MoveNext();
				}
			} // fin si hay registros

		$rs->Close();
		///////////////////////////////////////////////////////////////////////////////////
		///////////////////////////////////////////////////////////////////////////////////
		///////////////////////////////////////////////////////////////////////////////////



?><div style="border:#3A70B8 solid 1px;"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
<tr>
    <td height="22" style="background:url(../control_images/fondo_barra.jpg) repeat-x top;"><span class="titulo_ext" style="padding-left:3px;">&nbsp;</span></td>
  </tr>
<form name="encabezado" method="post" action="<?php echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data">
  <tr class="td_col_fondoLogin">
    <td align="center"><table width="97%"  border="0" cellspacing="0" cellpadding="0">
      <?php
	  if($_SESSION['sess_modAccion'] != "CLIENTES_LISTA_EDICION"){
	  ?>
	  <tr>
		<td colspan="6" class="status_bis"><? echo $clientes[$tipoUser]['nombre'] ?> &raquo; <? echo $clientes[$tipoUser]['nombre'] ?></td>
	  </tr><?php
	  }
	  ?>
	  <tr valign="bottom">
        <td colspan="7"><?php /* ?><img src="contenido/images/menu_productos.gif" width="45" height="45" align="left"><?php */ ?><span class="titulo_cat"><?php echo $arrCampos['nombre'] ?></span><span class="status_bis"><br>
              <strong><?php echo tex_creado ?></strong>: <?php echo $rs->UserDate($arrCampos['fecha_alta'], formatoFechaMostrar) ?> / <strong><?php echo tex_modificado ?></strong>: <?php echo $rs->UserDate($arrCampos['fecha_modificacion'], formatoFechaMostrar) ?></span></td>
      </tr>
      <tr>
        <td width="100%" valign="bottom" nowrap></td>
        <td width="1" valign="bottom" nowrap></td>
        <td width="1" valign="bottom" nowrap></td>
        <td width="1" valign="bottom" nowrap></td>
      </tr>
      <tr>
        <td class="status"><input name="dummy_envio2" type="text" id="dummy_envio2" style="visibility:hidden" value="false" size="2" /></td>
        <td nowrap class="status">&nbsp;</td>
        <td nowrap class="menu">&nbsp;</td>
        <td nowrap class="status"><?php $query_activa = "&" . stripURL("accion,msg,msgx,solapa,id_user,id_item,id_traduccion_actual");
			
			if($arrCampos['activa'] == 1){
				$link_activa = sprintf("%s?accion=desactivar_user&id_item=$id_user%s", $_SERVER['PHP_SELF'], $query_activa);
				$icono_activa = "<img src=\"../control_images/icon_activa.gif\" border=\"0\" alt=\"" . fra_pasar_a_borrador . "\" align=\"absmiddle\">";
			}else{
				$link_activa = sprintf("%s?accion=activar_user&id_item=$id_user%s", $_SERVER['PHP_SELF'], $query_activa);
				$icono_activa = "<img src=\"../control_images/icon_desactiva.gif\" border=\"0\" alt=\"" . tex_publicar . "\" align=\"absmiddle\">";
			}
			if(tienePermisos("CLIENTES", "clientes", $tipoUser, "E")){
			?>
            <img src="../control_images/div_vert.gif" width="2" height="17" hspace="5" align="absmiddle"> <a href="<?php echo $link_activa ?>"><?php echo $icono_activa ?></a>
            <?php
			}
			if(tienePermisos("CLIENTES", "clientes", $tipoUser, "B")){
			?>
			<img src="../control_images/div_vert.gif" width="2" height="17" hspace="5" align="absmiddle"> <a href="JavaScript: rusure('<?php echo msg_rusure_cont ?>','<?php echo addslashes($arrCampos['nombre']) ?>','<?php echo $_SERVER['PHP_SELF'] . "?accion=borrar_user&id_item=$id_user" ?>');" class="accion"><img src="../control_images/icon_eliminar.gif" alt="<?php echo msg_eliminar_hoja ?>" border="0" align="absmiddle"></a>
            <?php
			}
			?></td>
      </tr>
      <tr>
        <td class="status"><?php

		if($permisos['level'] == "root" && count($clientes) > 1){

		reset($clientes);
		$temp_clientes = $clientes;

			?><select name="tipoUsr" id="tipoUsr" class="box" onChange="Javascript: ficha_0.tipoUsr.value=this.value;"><?php

			  while (list ($clave, $val) = each ($temp_clientes)) {
				if(!empty($clientes[$clave]) || $clave == $tipoUser){
					$selected = "";
					if(isset($_POST['tipoUsr']) && $_POST['tipoUsr'] != "" && $_POST['tipoUsr'] == $clave){
							$selected = "selected";
					}else if(isset($_GET['tipoUsr']) && $_GET['tipoUsr'] != "" && $_GET['tipoUsr'] == $clave){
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
        <td nowrap class="status"></td>
        <td nowrap class="menu"></td>
        <td nowrap class="status"></td>
      </tr>
    </table></td>
  </tr>
  <tr class="td_col_fondoLogin">
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td valign="bottom" background="../control_images/fondo_solapa.jpg"><table width="10%"  border="0" cellspacing="0" cellpadding="0">
      <tr align="center">
		<?php
		if(!empty($clientes[$tipoUser]['fichas'])){
		for($i = 0; $i < count($clientes[$tipoUser]['fichas']); $i++){
		?>
          <td id="boti_<? echo $clientes[$tipoUser]['fichas'][$i]['solapa'] ?>" <? if((isset($_GET['solapa']) && $_GET['solapa'] == $clientes[$tipoUser]['fichas'][$i]['solapa']) || ($i == 0 && !isset($_GET['solapa']))){echo "class=\"botiVisible\"";}else{echo "class=\"botiOculto\"";} ?>><img src="../control_images/spacer.gif" width="7" height="21"></td>
          <td id="bot_<? echo $clientes[$tipoUser]['fichas'][$i]['solapa'] ?>" <? if((isset($_GET['solapa']) && $_GET['solapa'] == $clientes[$tipoUser]['fichas'][$i]['solapa']) || ($i == 0 && !isset($_GET['solapa']))){echo "class=\"botVisible\"";}else{echo "class=\"botOculto\"";} ?> width="100%" height="20" nowrap class="accion"><a href="Javascript: mostrarSpan('<? echo $clientes[$tipoUser]['fichas'][$i]['solapa'] ?>');" class="accion"><? echo $clientes[$tipoUser]['fichas'][$i]['nombre'] ?></a></td>
          <td id="botd_<? echo $clientes[$tipoUser]['fichas'][$i]['solapa'] ?>" <? if((isset($_GET['solapa']) && $_GET['solapa'] == $clientes[$tipoUser]['fichas'][$i]['solapa']) || ($i == 0 && !isset($_GET['solapa']))){echo "class=\"botdVisible\"";}else{echo "class=\"botdOculto\"";} ?>><img src="../control_images/spacer.gif" width="11" height="21"></td>
		<?
		}
		}

		?>
      </tr>
    </table></td>
  </tr></form><tr>
    <td align="center" bgcolor="#FFFFFF">
  <?php




	if(!empty($clientes[$tipoUser]['fichas'])){
	for($i = 0; $i < count($clientes[$tipoUser]['fichas']); $i++){


				///////////////////////////////////////////////////////////////////////////////////
				///////////////////////////////////////////////////////////////////////////////////
				///// validaciones ////////////////////////////////////////////////////////////////
				$javaVal = "";
				$javaOnSubmit = "";
				if($i==0){
					if(!empty($clientes[$tipoUser]['password'])){
						$javaVal .= "'pass','','isEqual rpass','email','','isEmail'";
					}else{
						$javaVal .= "'email','','isEmail'";
					}
				}
				
				for($j = 0; $j < count($clientes[$tipoUser]['fichas'][$i]['campos']); $j++){
					$validarQue = "";
					$validarQue = $funciones->armarValidacionClientes($tipoUser, $i, $j);
					if(!empty($validarQue)){
						if(!empty($javaVal)){
							$javaVal .= ",";
						}
						$javaVal .= "'campo_" . $i . "_" . $j . "','','" . $validarQue . "'";
					}
				} // for
				//$javaOnSubmit = "validateForm(" . $javaVal . ");return document.returnValue;";
				$javaOnSubmit = "validateForm(" . $javaVal . ");";
				///////////////////////////////////////////////////////////////////////////////////
				///////////////////////////////////////////////////////////////////////////////////



	?><script language="javascript">
	<!--
	function enviarFormulario_<?php echo $i; ?>(){

		<?php echo $javaOnSubmit; ?>


			if(document.returnValue){


				if(document.getElementById('publicar_tipo1B<?php echo $i ?>')){
					document.getElementById('publicar_tipo1B<?php echo $i ?>').style.display = 'none';
					//document.getElementById('publicar_tipo1').value=true;
					document.ficha_<? echo $i ?>.publicar_tipo1.value = true;
				}
				if(document.getElementById('vincular_tipo1b<?php echo $i ?>')){
					document.getElementById('vincular_tipo1b<?php echo $i ?>').style.display = 'none';
				}
				if(document.getElementById('guardar_tipo1b<?php echo $i ?>')){
					document.getElementById('guardar_tipo1b<?php echo $i ?>').style.display = 'none';
				}

				if(document.getElementById('publicar_tipo2B<?php echo $i ?>')){
					document.getElementById('publicar_tipo2B<?php echo $i ?>').style.display = 'none';
					//document.getElementById('publicar_tipo2').value=true;
					document.ficha_<? echo $i ?>.publicar_tipo2.value = true;
				}

				if(document.getElementById('publicarB<?php echo $i ?>')){
					document.getElementById('publicarB<?php echo $i ?>').style.display = 'none';
					//document.getElementById('publicar').value=true;
					document.ficha_<? echo $i ?>.publicar.value = true;
				}

				if(document.getElementById('cancelar<?php echo $i ?>')){
					document.getElementById('cancelar<?php echo $i ?>').style.display = 'none';
				}
				if(document.getElementById('enviadoDatos<?php echo $i ?>')){
					document.getElementById('enviadoDatos<?php echo $i ?>').style.display = 'inline';
				}
				document.getElementById('ficha_<? echo $i ?>').submit();

			}else if(document.getElementById('vincular_tipo1b<?php echo $i ?>') || document.getElementById('guardar_tipo1b<?php echo $i ?>')){
				//document.getElementById('vincular_tipo1').value=false;
				//document.getElementById('guardar_tipo1').value=false;
				document.ficha_<? echo $i ?>.vincular_tipo1.value = true;
				document.ficha_<? echo $i ?>.guardar_tipo1.value = true;
			}
			return document.returnValue;



	}
	-->
	</script><div id="<? echo $clientes[$tipoUser]['fichas'][$i]['solapa'] ?>" <? if((isset($_GET['solapa']) && $_GET['solapa'] == $clientes[$tipoUser]['fichas'][$i]['solapa']) || ($i == 0 && !isset($_GET['solapa']))){echo "class=\"solapaVisible\"";}else{echo "class=\"solapaOculta\"";} ?>>
	<form name="ficha_<? echo $i ?>" id="ficha_<? echo $i ?>" method="post" action="<? echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data" style="margin:0">
	<table width="97%"  border="0" cellspacing="0" cellpadding="1">
	  <tr>
        <td width="25%" align="right" class="status"><input name="tipoUser" type="hidden" id="tipoUser" value="<? echo $tipoUser ?>">
		  <input name="level" type="hidden" id="level" value="<? if(isset($_POST['level'])){echo $_POST['level'];}else{if(isset($arrCampos['level'])){echo $arrCampos['level'];}else{echo "customer";};} ?>">
          <input name="id_user" type="hidden" id="id_user" value="<? echo $id_user ?>">
		  <input name="tipoUsr" type="hidden" id="tipoUsr<? echo $i ?>" value="<? echo $tipoUser ?>">
          <input name="id_ficha" type="hidden" id="id_ficha<? echo $i ?>" value="<? echo $i ?>">
          <img src="../control_images/spacer.gif" width="10" height="<? if($clientes[$tipoUser]['fichas'][$i]['multiple'] > 0){echo "7";}else{echo "17";} ?>"></td>
        <td width="75%" class="status"><img src="../control_images/spacer.gif" width="10" height="7"></td>
      </tr>
	  <? if($clientes[$tipoUser]['fichas'][$i]['multiple'] > 0){ ?>
	  <tr>
	    <td colspan="2" class="subtitulo"><?
		if(tienePermisos("CLIENTES", "clientes", $tipoUser, "E")){
		 if(isset($_GET['accion']) && $_GET['accion'] == "editar_ficha" && isset($_GET['id_dato']) && !empty($_POST['id_multiple' . $i]) && $_GET['id_dato'] == $_POST['id_multiple' . $i]){
		 	echo fra_editar_elemento;
		 }else{
		 	echo fra_nuevo_elemento;
		 }
		}else{
			echo "<img src=\"../control_images/spacer.gif\" width=\"10\" height=\"1\">";
		}
		 ?></td>
	    </tr>
	  <?
	  }
	  if($clientes[$tipoUser]['fichas'][$i]['multiple'] == 0 || tienePermisos("CLIENTES", "clientes", $tipoUser, "E") || (tienePermisos("CLIENTES", "clientes", $tipoUser, "V") && (isset($_GET['accion']) && $_GET['accion'] == "editar_ficha" && isset($_GET['id_dato']) && !empty($_POST['id_multiple' . $i]) && $_GET['id_dato'] == $_POST['id_multiple' . $i]))){
	  // si tiene permisos para editar
	  if($i == 0){
	  
	  if(!empty($clientes[$tipoUser]['password'])){
	  ?><tr>
        	<td align="right" valign="top" class="status" nowrap="nowrap"><? echo tex_usuario . ":"; ?>&nbsp;</td>
        	<td class="parrafo"><input name="user" type="text" class="box" id="<? echo tex_usuario; ?>" value="<? if(isset($_POST['user'])){echo $_POST['user'];}else{if(isset($arrCampos['user'])){echo $arrCampos['user'];};} ?>" size="20" maxlength="30" /></td>
        </tr>
		<tr>
        	<td align="right" valign="top" class="status" nowrap="nowrap"><? echo tex_contrasenia . ":"; ?>&nbsp;</td>
        	<td class="parrafo"><input name="pass" type="password" class="box" id="<? echo tex_contrasenia; ?>" value="" size="20" maxlength="150" /></td>
        </tr>
		<tr>
        	<td align="right" valign="top" class="status" nowrap="nowrap"><? echo fra_retipearContrasenia . ":"; ?>&nbsp;</td>
        	<td class="parrafo"><input name="rpass" type="password" class="box" id="r<? echo tex_contrasenia; ?>" value="" size="20" maxlength="150" /></td>
        </tr>
		<?php
		}
		?>
		<tr>
        	<td align="right" valign="top" class="status" nowrap="nowrap"><? echo tex_email . ":"; ?>&nbsp;</td>
        	<td class="parrafo"><input name="email" type="text" class="box" id="<? echo tex_email; ?>" value="<? if(isset($_POST['email'])){echo $_POST['email'];}else{if(isset($arrCampos['email'])){echo $arrCampos['email'];};} ?>" size="30" maxlength="250" /></td>
        </tr>
		<tr>
        	<td align="right" valign="top" class="status" nowrap="nowrap"></td>
        	<td class="parrafo">&nbsp;</td>
        </tr><?php
	  
	  }
	  
	  for($j = 0; $j < count($clientes[$tipoUser]['fichas'][$i]['campos']); $j++){ /// por cada campo
	  if(!empty($clientes[$tipoUser]['fichas'][$i]['campos'][$j]['nombre'])){
	  		$tagID = $clientes[$tipoUser]['fichas'][$i]['nombre'] . " - " . $clientes[$tipoUser]['fichas'][$i]['campos'][$j]['nombre'];
	  }else{
	  		$tagID = $clientes[$tipoUser]['fichas'][$i]['nombre'];
	  }


	  ?>
	  <tr>
	    <td align="right" valign="top" class="status" nowrap><? if(!empty($clientes[$tipoUser]['fichas'][$i]['campos'][$j]['nombre'])){echo $clientes[$tipoUser]['fichas'][$i]['campos'][$j]['nombre'] . ":";} ?>&nbsp;</td>
	    <td class="parrafo"><?

		$arrContenido = $clientes[$tipoUser];
		$arrContenidoTipo = $tipoUser;
		$arr_id_ficha = $i;
		$arr_id_campo = $j;
		$arrCamposF['esCliente'] = 1;
		$arrPrecarga = $arrCamposF;

		$funciones->getInputField( $arrContenido, $arrContenidoTipo, $arr_id_ficha, $arr_id_campo, $arrPrecarga);

		?></td>
	  </tr>
	  <?

	  } /// fin por cada campo
	  } // fin si tiene permisos editar

	  if(!empty($clientes[$tipoUser]['fichas'][$i]['multiple']) && $clientes[$tipoUser]['fichas'][$i]['multiple'] == 1)
	  {

		if(tienePermisos("CLIENTES", "clientes", $tipoUser, "E")){
		?>
	  <tr>
	    <td align="right" class="status">&nbsp;</td>
	    <td class="status">&nbsp;<input name="modificar_traduccion" type="hidden" value="todas"></td>
	  </tr>
		<tr>
		  <td align="right" class="status">&nbsp;</td>
		  <td class="menu"><?

		  if(isset($_GET['accion']) && $_GET['accion'] == "editar_ficha" && isset($_GET['id_dato']) && !empty($_POST['id_multiple' . $i]) && $_GET['id_dato'] == $_POST['id_multiple' . $i]){
		  ?>
		  <input name="vincular_tipo1" type="hidden" id="vincular_tipo1" value="false">
		  <input name="guardar_tipo1" type="hidden" id="guardar_tipo1" value="false">
		  <input type="button" name="vincular_tipo1b<?php echo $i ?>" id="vincular_tipo1b<?php echo $i ?>" value="<? echo tex_vincular ?>" class="bot" onClick="Javascript: document.getElementById('vincular_tipo1').value=true;return enviarFormulario_<?php echo $i; ?>();">&nbsp;
		  <input type="button" name="guardar_tipo1b<?php echo $i ?>" id="guardar_tipo1b<?php echo $i ?>" value="<? echo fra_guardar_cambios ?>" class="bot" onClick="Javascript: document.getElementById('guardar_tipo1').value=true;return enviarFormulario_<?php echo $i; ?>();">&nbsp;
		  <input type="button" id="enviadoDatos<?php echo $i ?>" name="enviadoDatos<?php echo $i ?>" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none">
		  <input type="button" name="cancelar<?php echo $i ?>" id="cancelar<?php echo $i ?>" value="<? echo fra_ir_nuevo ?>" class="bot" onClick="javascript: window.location='<? echo $_SERVER['PHP_SELF'] . "?solapa=" . $clientes[$tipoUser]['fichas'][$i]['solapa'] ?>'">
		  <?

		  }else{

		  ?>
		  <input type="button" name="publicar_tipo1B<?php echo $i ?>" id="publicar_tipo1B<?php echo $i ?>" value="<? echo tex_publicar ?>" class="bot" onClick="return enviarFormulario_<?php echo $i; ?>();">
		  <input name="publicar_tipo1" type="hidden" id="publicar_tipo1" value="false">
		  <input type="button" id="enviadoDatos<?php echo $i ?>" name="enviadoDatos<?php echo $i ?>" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none">
		  <?

		  }

		  ?>
		  <input name="trad_campo_<? echo $i ?>" type="hidden" id="trad_campo_<? echo $i ?>" value="<? if(isset($_POST['trad_campo_' . $i])){echo $_POST['trad_campo_' . $i];}else{if(isset($arrCamposF[$i]['id_traduccion'])){echo $arrCamposF[$i]['id_traduccion'];}else{echo 0;}} ?>">
		  <input name="id_multiple<? echo $i ?>" type="hidden" id="id_multiple<? echo $i ?>" value="<? if(isset($_POST['id_multiple' . $i])){echo $_POST['id_multiple' . $i];}else{if(isset($arrCamposF[$i]['id_multiple'])){echo $arrCamposF[$i]['id_multiple'];}else{echo 0;}} ?>"></td>
		</tr>
		<?php
		} /// fin si tiene permisos editar
		?>
		<tr>
	    <td align="right" class="status">&nbsp;</td>
	    <td class="menu">&nbsp;</td>
	  </tr>
	  <tr>
	    <td colspan="2" class="status"><?

				
		$var_listado = "item_ficha" . $i;
		$var_listado_accion = "UsrlistFichas1actual";
		
		$urlArgumentos = "urlModulo=../control/clientes/usuarios_accion_tipo_1_2.php&tipoList=".$var_listado_accion."&id_user=".$id_user."&id_traduccion=".$id_traduccion."&i=".$i."&tipoUser=".$tipoUser;
		listadoAJAX($var_listado, $urlArgumentos);
		
		
		
		?></td>
	    </tr>
	  <tr>
	    <td colspan="2" class="status">&nbsp;</td>
	    </tr>
	  <tr>
	    <td colspan="2" class="status"><?

		$var_listado = "item_ficha" . $i . "_disp";
		$var_listado_accion = "UsrlistFichas1";
		
		$urlArgumentos = "urlModulo=../control/clientes/usuarios_accion_tipo_1_2.php&tipoList=".$var_listado_accion."&id_user=".$id_user."&id_traduccion=".$id_traduccion."&i=".$i."&tipoUser=".$tipoUser;
		listadoAJAX($var_listado, $urlArgumentos);
		
		
		
		?></td>
	    </tr>
		<?

		}
		else if(!empty($clientes[$tipoUser]['fichas'][$i]['multiple']) && $clientes[$tipoUser]['fichas'][$i]['multiple'] == 2)
	  {

		if(tienePermisos("CLIENTES", "clientes", $tipoUser, "E")){
		?>
		<tr>
	    <td align="right" class="status">&nbsp;</td>
	    <td class="status">&nbsp;<input name="modificar_traduccion" type="hidden" value="todas"></td>
	  </tr>
		<tr>
		  <td align="right" class="status">&nbsp;</td>
		  <td class="menu"><?

		  if(isset($_GET['accion']) && $_GET['accion'] == "editar_ficha" && isset($_GET['id_dato']) && !empty($_POST['id_multiple' . $i]) && $_GET['id_dato'] == $_POST['id_multiple' . $i]){

		  ?>
		  <input type="button" name="publicar_tipo2B<?php echo $i ?>" id="publicar_tipo2B<?php echo $i ?>" value="<? echo fra_guardar_cambios ?>" class="bot" onClick="return enviarFormulario_<?php echo $i; ?>();">&nbsp;
		  <input name="publicar_tipo2" type="hidden" id="publicar_tipo2" value="false">
		  <input type="button" id="enviadoDatos<?php echo $i ?>" name="enviadoDatos<?php echo $i ?>" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none">
		  <input type="button" name="cancelar<?php echo $i ?>" id="cancelar<?php echo $i ?>" value="<? echo fra_ir_nuevo ?>" class="bot" onClick="javascript: window.location='<? echo $_SERVER['PHP_SELF'] . "?solapa=" . $clientes[$tipoUser]['fichas'][$i]['solapa'] ?>'">
		  <?

		  }else{

		  ?>
          <input type="button" name="publicar_tipo2B<?php echo $i ?>" id="publicar_tipo2B<?php echo $i ?>" value="<? echo tex_publicar ?>" class="bot" onClick="return enviarFormulario_<?php echo $i; ?>();">
          <input name="publicar_tipo2" type="hidden" id="publicar_tipo2" value="false">
		  <input type="button" id="enviadoDatos<?php echo $i ?>" name="enviadoDatos<?php echo $i ?>" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none">
		  <?

		  }

		  ?>
		  <input name="trad_campo_<? echo $i ?>" type="hidden" id="trad_campo_<? echo $i ?>" value="<? if(isset($_POST['trad_campo_' . $i])){echo $_POST['trad_campo_' . $i];}else{if(isset($arrCamposF[$i]['id_traduccion'])){echo $arrCamposF[$i]['id_traduccion'];}else{echo 0;}} ?>">
		  <input name="id_multiple<? echo $i ?>" type="hidden" id="id_multiple<? echo $i ?>" value="<? if(isset($_POST['id_multiple' . $i])){echo $_POST['id_multiple' . $i];}else{if(isset($arrCamposF[$i]['id_multiple'])){echo $arrCamposF[$i]['id_multiple'];}else{echo 0;}} ?>"></td>
		</tr>
		<?php
		} // fin si tiene permisos editar
		?>
		<tr>
	    <td align="right" class="status">&nbsp;</td>
	    <td class="menu">&nbsp;</td>
	  </tr>
	  <tr>
	    <td colspan="2" class="status"><input name="dummy_envio" type="text" id="dummy_envio" style="visibility:hidden" value="false" size="2"><?

		
		$var_listado = "item_ficha" . $i;
		$var_listado_accion = "UsrlistFichas2";
		
		$urlArgumentos = "urlModulo=../control/clientes/usuarios_accion_tipo_1_2.php&tipoList=".$var_listado_accion."&id_user=".$id_user."&id_traduccion=".$id_traduccion."&i=".$i."&tipoUser=".$tipoUser;
		listadoAJAX($var_listado, $urlArgumentos);
		

		?></td>
	    </tr>
		<?

		}
		else
	  {

		if(tienePermisos("CLIENTES", "clientes", $tipoUser, "E")){
	  ?>
	  <tr>
	    <td colspan="2" class="status"><input name="modificar_traduccion" type="hidden" value="todas">&nbsp;</td>
	    </tr>
		<?php
		} // fin si tiene permisos editar
		?>
	  <tr>
	    <td colspan="2" class="status">
		  <?php
		  if(tienePermisos("CLIENTES", "clientes", $tipoUser, "E")){
		  ?>
		  <input type="submit" name="publicarB<?php echo $i ?>" id="publicarB<?php echo $i ?>" value="<? echo tex_publicar ?>" class="bot" onClick="return enviarFormulario_<?php echo $i; ?>();">
		  <input name="publicar" type="hidden" id="publicar" value="false">
		  <input type="button" id="enviadoDatos<?php echo $i ?>" name="enviadoDatos<?php echo $i ?>" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none">
		  <input name="trad_campo_<? echo $i ?>" type="hidden" id="trad_campo_<? echo $i ?>" value="<? if(isset($_POST['trad_campo_' . $i])){echo $_POST['trad_campo_' . $i];}else{if(isset($arrCamposF[$i]['id_traduccion'])){echo $arrCamposF[$i]['id_traduccion'];}else{echo 0;}} ?>">
		  <input name="id_multiple<? echo $i ?>" type="hidden" id="id_multiple<? echo $i ?>" value="<? if(isset($_POST['id_multiple' . $i])){echo $_POST['id_multiple' . $i];}else{if(isset($arrCamposF[$i]['id_multiple'])){echo $arrCamposF[$i]['id_multiple'];}else{echo "-1";}} ?>">
		  <?php
		  }else{
		  	echo "<br><br>";
		  }
		  if(tienePermisos("CLIENTES", "clientes", $tipoUser, "V")){

		  if($_SESSION['sess_modAccion'] == "CLIENTES_LISTA_EDICION"){
		  	$preModAccion = "?modAccion=CLIENTES_LISTA";
		  }else{
		  	$preModAccion = "?modAccion=CLIENTES_LISTA&solapa=" . $clientes[$tipoUser]['solapa'];
		  }
		  ?>
		  <input type="button" name="cancelar<?php echo $i ?>" id="cancelar<?php echo $i ?>" value="<? echo tex_volver ?>" class="bot" onClick="javascript: window.location='clientes.php<? echo $preModAccion; ?>'">
		  &nbsp;
		  <?php
		  } // si tiene permisos para ver
		  ?></td>
	  </tr>
	  <?
	  }

	  ?>
	  <tr>
	    <td align="right" class="status">&nbsp;</td>
	    <td class="menu">&nbsp;</td>
	    </tr>
	</table>
	</form>
	</div>
	<?

	} /////// fin FICHAS
	}

	?>
	</td>
  </tr>
  <tr>
    <td height="1" background="../control_images/div_hor_pie.gif"><img src="../control_images/div_hor_pie.gif" width="12" height="2"></td>
  </tr>
      <tr>
        <td height="22" background="../control_images/pie.jpg" style="background-repeat:repeat-x">&nbsp;</td>
      </tr>          
    </table></div>
<?php

	} // fin si id_cat > 0

} // fin funcion categoria
?>
