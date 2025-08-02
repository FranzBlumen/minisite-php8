<?php
function objeto()
{
	global $conn, $permisos, $objetos, $modulos, $formularios, $estiloEditorDefault;


	if(isset($_POST['solapa'])){
		$_GET['solapa'] = $_POST['solapa'];
	}
	$id_grupo = isset($_SESSION['sess_id_grupo']) ? (int) $_SESSION['sess_id_grupo'] : "";
	$id_tipo = isset($_SESSION['sess_id_tipo']) ? (int) $_SESSION['sess_id_tipo'] : "";

	$id_cat = $_SESSION['sess_id_cat_BO'];

	if(isset($_GET['id_prod'])){
		$id_producto = $_SESSION['sess_id_prod'] = (int) $_GET['id_prod'];
	}else if(isset($_SESSION['sess_id_prod'])){
		$id_producto = $_SESSION['sess_id_prod'];
	}else{
		$id_producto = 0;
	}
	$id_traduccion = $_SESSION['sess_id_traduccion'];

	$funciones = new funciones();

	if($id_producto > 0){

		//$idContenidos = $_SESSION['sess_idContenidos'];
		/*$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos WHERE id_contenido = " . $id_producto);
		$tipoObj = $rs->fields['id_tipo'];
		if(isset($_GET['id_prod'])){
			$_SESSION['sess_tipoObj'] = $tipoObj;
		}
		$rs->Close();
		*/
		///////////////////////////////////////////////////////////////////////////////////
		////////////////////////      FICHAS      /////////////////////////////////////////
		///////////////////////////////////////////////////////////////////////////////////
		$sqlMultiple = "";
		/*$arrCamposF = array();
		if(!empty($objetos[$tipoObj]['fichas'])){
		for($i = 0; $i < count($objetos[$tipoObj]['fichas']); $i++){
			if($objetos[$tipoObj]['fichas'][$i]['multiple'] == 1 || $objetos[$tipoObj]['fichas'][$i]['multiple'] == 2){
				$sqlMultiple .= " AND " . preDB . "objetos_traduccion.id_ficha <> " . $i;
			}
		}
		}*/
		$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = ".$id_producto." " . $sqlMultiple . " AND " . preDB . "objetos_traduccion.id_idioma = $id_traduccion ORDER BY " . preDB . "objetos_traduccion.id_ficha");

			if($rs->RecordCount() > 0){

				$tipoObj = $_SESSION['sess_tipoObj'] = $rs->fields['id_tipo'];
				
				$arrCampos['indice'] = $id_cat;
				$arrCampos['activa'] = $rs->fields['activa'];
				$arrCampos['ord'] = $rs->fields['ord'];
				$arrCampos['id_tipo'] = $rs->fields['id_tipo'];
				$arrCampos['fecha_alta'] = $rs->fields['fecha_alta'];
				$arrCampos['fecha_modificacion'] = $rs->fields['fecha_modificacion'];
				$arrCampos['usr_creador'] = $rs->fields['usr_creador'];
				$arrCampos['usr_modificador'] = $rs->fields['usr_modificador'];

				while(!$rs->EOF){

					
					if($objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['multiple'] != 1 && $objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['multiple'] != 2){
						
						
						$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
						$arrCamposF[$rs->fields['id_ficha']]['id_traduccion'] = $rs->fields['id_traduccion'];
						$arrCamposF[$rs->fields['id_ficha']]['id_multiple'] = $rs->fields['id_multiple'];
	
						for($j=0;$j<count($arrDatos);$j++){
	
						if($rs->fields['id_ficha'] == 0 && $j == 0){
							if(($objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$j]['tipo'] == "menuSelect" || $objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$j]['tipo'] == "checkBox" || $objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$j]['tipo'] == "radioButton") && isset($objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$j]['origen'][$arrDatos[$j]])){
								$arrCampos['nombre'] = $objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$j]['origen'][$arrDatos[$j]];
							}else{
								$arrCampos['nombre'] = $arrDatos[$j];
							}
						}
						$arrCamposF['id_multiple' . $rs->fields['id_ficha']] = $rs->fields['id_multiple'];
						///////////////////////////////////////////////////////////////////////////////
						if(isset($objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$j])){
						$dato = $arrDatos[$j];
						$formato = $objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$j]['tipo'];
	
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
		
		$usr_creador = "";
		$usr_modificador = "";
		$rsuc = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $arrCampos['usr_creador'] . " AND level <> 'root'");
		if($rsuc->RecordCount() > 0){
			$usr_creador = ". <strong>".tex_por.": </strong>" . $rsuc->fields['user'];
		}
		$rsuc->Close();
		if($arrCampos['usr_creador'] != $arrCampos['usr_modificador']){
			$rsum = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $arrCampos['usr_modificador'] . " AND level <> 'root'");
			if($rsum->RecordCount() > 0){
				$usr_modificador = ". <strong>".tex_por.": </strong>" . $rsum->fields['user'];
			}else{
				$usr_modificador = $usr_creador;
			}
			$rsum->Close();
		}else{
			$usr_modificador = $usr_creador;
		}


?><div style="border:#3A70B8 solid 1px;"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
    <tr>
    <td height="22" style="background:url(../control_images/fondo_barra.jpg) repeat-x top;"><span class="titulo_ext" style="padding-left:3px;">&nbsp;</span></td>
  </tr>
<form name="encabezado" method="post" action="<?php echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data">
  <tr class="td_col_fondoLogin">
    <td align="center"><table width="97%"  border="0" cellspacing="0" cellpadding="0">
      <?php
	  if($_SESSION['sess_modAccion'] != "CTDO_OBJETOS_LISTA_EDICION"){
	  ?>
	  <tr>
		<td colspan="6" class="status_bis"><? echo $modulos['CONTENIDO']['grupo'][$id_grupo]['nombre'] ?> &raquo; <? echo $objetos[$tipoObj]['nombre'] ?></td>
	  </tr><?php
	  }
	  ?>
	  <tr valign="bottom">
        <td colspan="7"><img src="contenido/images/menu_productos.gif" width="45" height="45" align="left"><span class="titulo_cat"><?php echo $arrCampos['nombre'] ?></span><span class="status_bis"><br>
              <strong><?php echo tex_creado ?></strong>: <?php echo $rs->UserDate($arrCampos['fecha_alta'], formatoFechaMostrar) ?><?php echo $usr_creador; ?> / <strong><?php echo tex_modificado ?></strong>: <?php echo $rs->UserDate($arrCampos['fecha_modificacion'], formatoFechaMostrar) ?><?php echo $usr_modificador; ?></span></td>
      </tr>
      <tr>
        <td width="100%" height="20" valign="bottom" nowrap class="status"><?php
		if($_SESSION['sess_modAccion'] != "CTDO_OBJETOS_LISTA_EDICION"){

		echo tex_ubicacion . ":";

		}
		?><input name="dummy_envio" type="text" id="dummy_envio" style="visibility:hidden" value="false" size="2"></td>
        <td width="1" valign="bottom" nowrap class="status"><?php echo tex_orden ?>:</td>
        <td width="1" valign="bottom" nowrap class="status" style="padding-left:10"><?php

		$rst = $conn->Execute("SELECT * FROM " . preDB . "idiomas WHERE 1 ORDER BY id_idioma");

		if($rst->RecordCount() > 1){

		echo tex_traduccion . ":";
		}
		?></td>
        <td width="1" valign="bottom" nowrap class="status">&nbsp;</td>
      </tr>
      <tr>
        <td class="status"><?php

		if($_SESSION['sess_modAccion'] != "CTDO_OBJETOS_LISTA_EDICION"){

			if(isset($_POST['campo_indice'])){
				$_POST['indice'] = $_POST['campo_indice'];
			}
			$idioma						=	$_SESSION['sess_id_traduccion'];
			$param["div"]				=	"-";
			$param['id_cat']			=	$id_cat;
			$param['objeto']			=	1;
			$param['tipoObj']			=	$tipoObj;
			//$param['indice']			=	$arrCampos['indice'];
			$activa = "";
			$disabled = "";

			categorias_menu_combo($id_grupo, $idioma, $param, $activa, $disabled);


			}else if(empty($objetos[$tipoObj]['noAsignable'])){

			?><input type="button" name="cambiar_ubicacion" value="<? echo tex_ubicacion ?>" class="bot" onClick="javascript: window.location='contenido.php?modAccion=CTDO_OBJETOS_LISTA_UBICACION&id_prod=<?php echo $id_producto; ?>'"><?php

			}
			?></td>
        <td nowrap class="status"><input name="ord" type="text" class="box" value="<?php if(!empty($_POST['ord'])){echo $_POST['ord'];}elseif(isset($_POST['campo_ord'])){echo $_POST['campo_ord'];}else{echo $arrCampos['ord'];} ?>" size="5" onBlur="Javascript: ficha_0.campo_ord.value=this.value"></td>
        <td nowrap class="menu"><?php

		if($rst->RecordCount() > 1){

		?>
            <img src="../control_images/div_vert.gif" width="2" height="17" hspace="5" align="absmiddle">
            <select name="traduccion" onChange="location='<?php echo $_SERVER['PHP_SELF'] . "?solapa=" ?>'+ solapaSeleccionada() +'<?php echo "&id_traduccion=" ?>'+this.options[this.selectedIndex].value;" class="box">
              <?php while(!$rst->EOF){ ?>
              <option value="<?php echo $rst->fields['id_idioma'] ?>" <?php if($id_traduccion == $rst->fields['id_idioma']){echo "selected";} ?>><?php echo $rst->fields['nombre'] ?></option>
              <?php
			$rst->MoveNext();
			}
			?>
            </select>
            <?php }else{

			echo "<input name=\"traduccion\" type=\"hidden\" id=\"traduccion\" value=\"" . $rst->fields['id_idioma'] . "\">";

		  }
		  $rst->Close();
		  
		  ?></td>
        <td nowrap class="status"><?php $query_activa = "&" . stripURL("accion,msg,msgx,solapa,id_cat,id_prod,id_item,id_traduccion_actual");
			
			if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "V") && !empty($objetos[$tipoObj]['url'])){
			
			
			$link_ver = "Javascript: openBrWindow('../system/".$objetos[$tipoObj]['url']."?id_prod=".$id_producto."','Preview','scrollbars=yes,width=800,height=600');";
			$icono_ver = "<img src=\"../control_images/icon_preview.gif\" border=\"0\" alt=\"".FE_tex_preview."\" align=\"absmiddle\">";
			
			?>
            <img src="../control_images/div_vert.gif" width="2" height="17" hspace="5" align="absmiddle"> <a href="<?php echo $link_ver ?>"><?php echo $icono_ver ?></a>
            <?php
			
			}
			if($arrCampos['activa'] == 1){
				$link_activa = sprintf("%s?accion=desactivar_obj&id_item=$id_producto%s", $_SERVER['PHP_SELF'], $query_activa);
				$icono_activa = "<img src=\"../control_images/icon_activa.gif\" border=\"0\" alt=\"" . fra_pasar_a_borrador . "\" align=\"absmiddle\">";
			}else{
				$link_activa = sprintf("%s?accion=activar_obj&id_item=$id_producto%s", $_SERVER['PHP_SELF'], $query_activa);
				$icono_activa = "<img src=\"../control_images/icon_desactiva.gif\" border=\"0\" alt=\"" . tex_publicar . "\" align=\"absmiddle\">";
			}
			if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E")){
			?>
            <img src="../control_images/div_vert.gif" width="2" height="17" hspace="5" align="absmiddle"> <a href="<?php echo $link_activa ?>"><?php echo $icono_activa ?></a>
            <?php
			}
			if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "B")){
			?>
			<img src="../control_images/div_vert.gif" width="2" height="17" hspace="5" align="absmiddle"> <a href="JavaScript: rusure('<?php echo msg_rusure_cont ?>','<?php echo addslashes($arrCampos['nombre']) ?>','<?php echo $_SERVER['PHP_SELF'] . "?accion=borrar_obj&id_item=$id_producto" ?>');" class="accion"><img src="../control_images/icon_eliminar.gif" alt="<?php echo msg_eliminar_hoja ?>" border="0" align="absmiddle"></a>
            <?php
			}
			?></td>
      </tr>
      <tr>
        <td class="status"><?php

		if($permisos['level'] == "root" && $_SESSION['sess_modAccion'] != "CTDO_OBJETOS_LISTA_EDICION"){

		reset($modulos);
		$temp_modulo = $modulos;

			?><select name="id_tipo" id="id_tipo" class="box" onChange="Javascript: ficha_0.id_tipo.value=this.value"><?php

			  while (list ($clave, $val) = each ($temp_modulo["CONTENIDO"]['grupo'][$id_tipo]['objetos'])) {
				if(!empty($modulos["CONTENIDO"]['grupo'][$id_tipo]['objetos'][$clave]) || $clave == $tipoObj){
					$selected = "";
					if(isset($_POST['id_tipo']) && $_POST['id_tipo'] != "" && $_POST['id_tipo'] == $clave){
							$selected = "selected";
					}else if(isset($_GET['id_tipo']) && $_GET['id_tipo'] != "" && $_GET['id_tipo'] == $clave){
							$selected = "selected";
					}else if($clave == $tipoObj){
						$selected = "selected";
					}
				?>
              <option value="<?php echo $clave ?>" <?php echo $selected ?>><?php echo $objetos[$clave]['nombre'] ?></option>
        <?php }
			}
		?>
            </select>
            <?php

		  }else{ /// si nivel no es root

			  echo "<input name=\"tipoObj\" type=\"hidden\" id=\"tipoObj\" value=\"" . $tipoObj . "\">";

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
		if(!empty($objetos[$tipoObj]['fichas'])){
		for($i = 0; $i < count($objetos[$tipoObj]['fichas']); $i++){
		?>
          <td id="boti_<? echo $objetos[$tipoObj]['fichas'][$i]['solapa'] ?>" <? if((isset($_GET['solapa']) && $_GET['solapa'] == $objetos[$tipoObj]['fichas'][$i]['solapa']) || ($i == 0 && !isset($_GET['solapa']))){echo "class=\"botiVisible\"";}else{echo "class=\"botiOculto\"";} ?>><img src="../control_images/spacer.gif" width="7" height="21"></td>
          <td id="bot_<? echo $objetos[$tipoObj]['fichas'][$i]['solapa'] ?>" <? if((isset($_GET['solapa']) && $_GET['solapa'] == $objetos[$tipoObj]['fichas'][$i]['solapa']) || ($i == 0 && !isset($_GET['solapa']))){echo "class=\"botVisible\"";}else{echo "class=\"botOculto\"";} ?> width="100%" height="20" nowrap class="accion"><a href="Javascript: mostrarSpan('<? echo $objetos[$tipoObj]['fichas'][$i]['solapa'] ?>');" class="accion"><? echo $objetos[$tipoObj]['fichas'][$i]['nombre'] ?></a></td>
          <td id="botd_<? echo $objetos[$tipoObj]['fichas'][$i]['solapa'] ?>" <? if((isset($_GET['solapa']) && $_GET['solapa'] == $objetos[$tipoObj]['fichas'][$i]['solapa']) || ($i == 0 && !isset($_GET['solapa']))){echo "class=\"botdVisible\"";}else{echo "class=\"botdOculto\"";} ?>><img src="../control_images/spacer.gif" width="11" height="21"></td>
		<?
		}
		}

		////////// formularios ////////////////////////////////////////////////////
		if(isset($objetos[$tipoObj]['formularios'])){
		$tempFormularios1 = $tempFormularios2 = $objetos[$tipoObj]['formularios'];
		while (list ($i, $vals) = each ($tempFormularios1)) {
			if(count($objetos[$tipoObj]['formularios']) > 1){
				$nombreFormulario = !empty($formularios[$i]['nombre']) ? $formularios[$i]['nombre'] : tex_formulario . " " . $i;
			}else{
				$nombreFormulario = !empty($formularios[$i]['nombre']) ? $formularios[$i]['nombre'] : tex_formulario;
			}
			if(!empty($objetos[$tipoObj]['formularios'][$i])){
		?>
          <td width="1" id="boti_<?php echo $formularios[$i]['solapa'] ?>" <?php if(isset($_GET['solapa']) && $_GET['solapa'] == $formularios[$i]['solapa']){echo "class=\"botiVisible\"";}else{echo "class=\"botiOculto\"";} ?>><img src="../control_images/spacer.gif" width="7" height="21"></td>
          <td width="1" nowrap id="bot_<?php echo $formularios[$i]['solapa'] ?>" <?php if(isset($_GET['solapa']) && $_GET['solapa'] == $formularios[$i]['solapa']){echo "class=\"botVisible\"";}else{echo "class=\"botOculto\"";} ?>><a href="Javascript: mostrarSpan('<?php echo $formularios[$i]['solapa'] ?>');" class="accion"><?php echo $nombreFormulario ?></a></td>
          <td width="1" id="botd_<?php echo $formularios[$i]['solapa'] ?>" <?php if(isset($_GET['solapa']) && $_GET['solapa'] == $formularios[$i]['solapa']){echo "class=\"botdVisible\"";}else{echo "class=\"botdOculto\"";} ?>><img src="../control_images/spacer.gif" width="11" height="21"></td>
		<?php }
		} // fin while
		} // fin si formularios
		///////////////////////////////////////////////////////////////////////////
		?>
      </tr>
    </table></td>
  </tr></form><tr>
    <td align="center" bgcolor="#FFFFFF">
  <?php




	if(!empty($objetos[$tipoObj]['fichas'])){
	for($i = 0; $i < count($objetos[$tipoObj]['fichas']); $i++){


				///////////////////////////////////////////////////////////////////////////////////
				///////////////////////////////////////////////////////////////////////////////////
				///// validaciones ////////////////////////////////////////////////////////////////
				$javaVal = "";
				$javaOnSubmit = "";

				for($j = 0; $j < count($objetos[$tipoObj]['fichas'][$i]['campos']); $j++){
					$validarQue = "";
					$validarQue = $funciones->armarValidacionObjetos($tipoObj, $i, $j);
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
	//var enviado<?php echo $i; ?> = false;
	function enviarFormulario_<?php echo $i; ?>(){

		<?php echo $javaOnSubmit; ?>


			if(document.returnValue){


				if(document.getElementById('publicar_tipo1B<?php echo $i ?>')){
					document.getElementById('publicar_tipo1B<?php echo $i ?>').style.display = 'none';
					document.ficha_<? echo $i ?>.publicar_tipo1_OBJ.value = true;
				}
				if(document.getElementById('vincular_tipo1b<?php echo $i ?>')){
					document.getElementById('vincular_tipo1b<?php echo $i ?>').style.display = 'none';
				}
				if(document.getElementById('guardar_tipo1b<?php echo $i ?>')){
					document.getElementById('guardar_tipo1b<?php echo $i ?>').style.display = 'none';
				}

				if(document.getElementById('publicar_tipo2B<?php echo $i ?>')){
					document.getElementById('publicar_tipo2B<?php echo $i ?>').style.display = 'none';
					document.ficha_<? echo $i ?>.publicar_tipo2_OBJ.value = true;
				}

				if(document.getElementById('publicarB<?php echo $i ?>')){
					document.getElementById('publicarB<?php echo $i ?>').style.display = 'none';
					document.ficha_<? echo $i ?>.publicar_OBJ.value = true;
				}

				if(document.getElementById('cancelar<?php echo $i ?>')){
					document.getElementById('cancelar<?php echo $i ?>').style.display = 'none';
				}
				if(document.getElementById('enviadoDatos<?php echo $i ?>')){
					document.getElementById('enviadoDatos<?php echo $i ?>').style.display = 'inline';
				}
				///////////   AGREGADO SWF UPLOAD ///////////
					if(SWFUpload.movieCount==0){
						//alert("no hay objetos swfupload");
						document.getElementById('ficha_<? echo $i ?>').submit();
					}
					else{
						swfu_doSubmit();
						return false;
					}
				///////////FIN    AGREGADO SWF UPLOAD ///////////
				

			}else if(document.getElementById('vincular_tipo1b<?php echo $i ?>') || document.getElementById('guardar_tipo1b<?php echo $i ?>')){
				document.ficha_<? echo $i ?>.vincular_tipo1_OBJ.value = true;
				document.ficha_<? echo $i ?>.guardar_tipo1_OBJ.value = true;
			}
			return document.returnValue;


	}
	-->
	</script><div id="<? echo $objetos[$tipoObj]['fichas'][$i]['solapa'] ?>" <? if((isset($_GET['solapa']) && $_GET['solapa'] == $objetos[$tipoObj]['fichas'][$i]['solapa']) || ($i == 0 && !isset($_GET['solapa']))){echo "class=\"solapaVisible\"";}else{echo "class=\"solapaOculta\"";} ?>>
	<form name="ficha_<? echo $i ?>" id="ficha_<? echo $i ?>" method="post" action="<? echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data" style="margin:0">
	<table width="97%"  border="0" cellspacing="0" cellpadding="1">
	  <tr>
        <td width="25%" align="right" class="status"><input name="tipoObj" type="hidden" id="tipoObj" value="<? echo $tipoObj ?>">
          <? if($i == 0){

		  if($_SESSION['sess_modAccion'] != "CTDO_OBJETOS_LISTA_EDICION" && $_SESSION['sess_modAccion'] != "CTDO_OBJETOS_LISTA_ALTA"){
		  ?>
		  <input name="campo_indice" type="hidden" id="campo_indice" value="<? if(isset($_POST['campo_indice'])){ echo $_POST['campo_indice'];}else{echo $arrCampos['indice'];} ?>">
		  <?php
		  } //fin si no es objeto lista edicion
		  ?>
		  <input name="campo_ord" type="hidden" id="campo_ord" value="<? if(isset($_POST['campo_ord'])){ echo $_POST['campo_ord'];}else{echo $arrCampos['ord'];} ?>">
		  <?
		  }
		  ?>
		  <input name="id_prod" type="hidden" id="id_prod" value="<? echo $id_producto ?>">
		  <input name="id_tipo" type="hidden" id="id_tipo<? echo $i ?>" value="<? echo $tipoObj ?>">
          <input name="id_ficha" type="hidden" id="id_ficha<? echo $i ?>" value="<? echo $i ?>">
          <img src="../control_images/spacer.gif" width="10" height="<? if($objetos[$tipoObj]['fichas'][$i]['multiple'] > 0){echo "7";}else{echo "17";} ?>"></td>
        <td width="75%" class="status"><img src="../control_images/spacer.gif" width="10" height="7"></td>
      </tr>
	  <? if($objetos[$tipoObj]['fichas'][$i]['multiple'] > 0){ ?>
	  <tr>
	    <td colspan="2" class="subtitulo"><?
		if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E")){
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
	  if($objetos[$tipoObj]['fichas'][$i]['multiple'] == 0 || tienePermisos("CONTENIDO", "objetos", $tipoObj, "E") || (tienePermisos("CONTENIDO", "objetos", $tipoObj, "V") && (isset($_GET['accion']) && $_GET['accion'] == "editar_ficha" && isset($_GET['id_dato']) && !empty($_POST['id_multiple' . $i]) && $_GET['id_dato'] == $_POST['id_multiple' . $i]))){
	  // si tiene permisos para editar

	  for($j = 0; $j < count($objetos[$tipoObj]['fichas'][$i]['campos']); $j++){ /// por cada campo
	  if(!empty($objetos[$tipoObj]['fichas'][$i]['campos'][$j]['nombre'])){
	  		$tagID = $objetos[$tipoObj]['fichas'][$i]['nombre'] . " - " . $objetos[$tipoObj]['fichas'][$i]['campos'][$j]['nombre'];
	  }else{
	  		$tagID = $objetos[$tipoObj]['fichas'][$i]['nombre'];
	  }


	  ?>
	  <tr>
	    <td align="right" valign="top" class="status" nowrap><? if(!empty($objetos[$tipoObj]['fichas'][$i]['campos'][$j]['nombre'])){echo $objetos[$tipoObj]['fichas'][$i]['campos'][$j]['nombre'] . ":";} ?>&nbsp;</td>
	    <td class="parrafo"><?
		
		$arrContenido = $objetos[$tipoObj];
		$arrContenidoTipo = $tipoObj;
		$arr_id_ficha = $i;
		$arr_id_campo = $j;
		$arrCamposF['esObjeto'] = 1;
		$arrPrecarga = $arrCamposF;
		
		$funciones->getInputField( $arrContenido, $arrContenidoTipo, $arr_id_ficha, $arr_id_campo, $arrPrecarga);
		/*echo $tipoObj;
		echo $arr_id_campo;*/
		if($tipoObj==1 && $arr_id_campo==2){
			$oMod=new moduloGeografia(NULL,NULL,NULL,$conn);
			echo '&nbsp;&nbsp;<a onClick="'.$oMod->getLinkAdmin().'" style="cursor:pointer;">Cargar nueva Ciudad</a>';
		}
		?></td>
	  </tr>
	  <?

	  } /// fin por cada campo
	  } // fin si tiene permisos editar

	  if(!empty($objetos[$tipoObj]['fichas'][$i]['multiple']) && $objetos[$tipoObj]['fichas'][$i]['multiple'] == 1){

		if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E")){
		?>
	  <tr>
	    <td align="right" class="status">&nbsp;</td>
	    <td class="status">&nbsp;
		<?
		if(isset($_GET['accion']) && $_GET['accion'] == "editar_ficha" && isset($_GET['id_dato']) && !empty($_POST['id_multiple' . $i]) && $_GET['id_dato'] == $_POST['id_multiple' . $i]){
		if($rst->RecordCount() > 1){ /////// beta modificar traducciones selectivas ?>
		<table width="280"  border="0" cellspacing="0" cellpadding="0">
            <tr valign="top" class="status" height="40">
              <td width="1" nowrap><strong><?php echo tex_modificar ?></strong>: &nbsp;&nbsp;&nbsp;</td>
              <td align="right" style="padding:0 2 0 5"><input name="modificar_traduccion" type="radio" value="actual" <?php if(isset($_SESSION['sess_modificar_traduccion']) && $_SESSION['sess_modificar_traduccion'] == "actual"){echo "checked";} ?> id="modEstaficha_<? echo $i ?>"></td>
              <td width="100"><label for="modEstaficha_<? echo $i ?>"><?php echo fra_mod_solo_esta_trad ?></label></td>
              <td align="right" style="padding:0 2 0 5"><input name="modificar_traduccion" type="radio" value="todas" <?php if(isset($_SESSION['sess_modificar_traduccion']) && $_SESSION['sess_modificar_traduccion'] == "todas"){echo "checked";} ?> id="modTodasficha_<? echo $i ?>"></td>
              <td width="100"><label for="modTodasficha_<? echo $i ?>"><?php echo fra_mod_todas_trad ?></label></td>
            </tr>
          </table><?php
		} /////// fin beta modificar traducciones selectivas
		}else{ /// si es nuevo ?>
		<input name="modificar_traduccion" type="hidden" value="todas">
		<?php }  ?>
		</td>
	  </tr>
		<tr>
		  <td align="right" class="status">&nbsp;</td>
		  <td class="menu"><?

		  if(isset($_GET['accion']) && $_GET['accion'] == "editar_ficha" && isset($_GET['id_dato']) && !empty($_POST['id_multiple' . $i]) && $_GET['id_dato'] == $_POST['id_multiple' . $i]){
		  ?>
		  <input name="vincular_tipo1_OBJ" type="hidden" id="vincular_tipo1_OBJ" value="false">
		  <input name="guardar_tipo1_OBJ" type="hidden" id="guardar_tipo1_OBJ" value="false">
		  <input type="button" name="vincular_tipo1b<?php echo $i ?>" id="vincular_tipo1b<?php echo $i ?>" value="<? echo tex_vincular ?>" class="bot" onClick="Javascript: document.getElementById('vincular_tipo1').value=true;return enviarFormulario_<?php echo $i; ?>();">&nbsp;
		  <input type="button" name="guardar_tipo1b<?php echo $i ?>" id="guardar_tipo1b<?php echo $i ?>" value="<? echo fra_guardar_cambios ?>" class="bot" onClick="Javascript: document.getElementById('guardar_tipo1').value=true;return enviarFormulario_<?php echo $i; ?>();">&nbsp;
		  <input type="button" id="enviadoDatos<?php echo $i ?>" name="enviadoDatos<?php echo $i ?>" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none">
		  <input type="button" name="cancelar<?php echo $i ?>" id="cancelar<?php echo $i ?>" value="<? echo fra_ir_nuevo ?>" class="bot" onClick="javascript: window.location='<? echo $_SERVER['PHP_SELF'] . "?solapa=" . $objetos[$tipoObj]['fichas'][$i]['solapa'] ?>'">
		  <?

		  }else{

		  ?>
		  <input type="button" name="publicar_tipo1B<?php echo $i ?>" id="publicar_tipo1B<?php echo $i ?>" value="<? echo tex_publicar ?>" class="bot" onClick="return enviarFormulario_<?php echo $i; ?>();">
		  <input name="publicar_tipo1_OBJ" type="hidden" id="publicar_tipo1_OBJ" value="false">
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
		$var_listado_accion = "ObjlistFichas1actual";
		
		$urlArgumentos = "urlModulo=../control/contenido/objetos_accion_tipo_1_2.php&tipoList=".$var_listado_accion."&id_producto=".$id_producto."&id_traduccion=".$id_traduccion."&id_cat=".$id_cat."&i=".$i."&tipoObj=".$tipoObj;
		listadoAJAX($var_listado, $urlArgumentos);
		
		
		
		?></td>
	    </tr>
	  <tr>
	    <td colspan="2" class="status">&nbsp;</td>
	    </tr>
	  <tr>
	    <td colspan="2" class="status"><?

		$var_listado = "item_ficha" . $i . "_disp";
		$var_listado_accion = "ObjlistFichas1";
		
		$urlArgumentos = "urlModulo=../control/contenido/objetos_accion_tipo_1_2.php&tipoList=".$var_listado_accion."&id_producto=".$id_producto."&id_traduccion=".$id_traduccion."&id_cat=".$id_cat."&i=".$i."&tipoObj=".$tipoObj;
		listadoAJAX($var_listado, $urlArgumentos);
		
		
		
		?></td>
	    </tr>
		<?

		}else if(!empty($objetos[$tipoObj]['fichas'][$i]['multiple']) && $objetos[$tipoObj]['fichas'][$i]['multiple'] == 2){

		if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E")){
		?>
		<tr>
	    <td align="right" class="status">&nbsp;</td>
	    <td class="status">&nbsp;
		<?
		if(isset($_GET['accion']) && $_GET['accion'] == "editar_ficha" && isset($_GET['id_dato']) && !empty($_POST['id_multiple' . $i]) && $_GET['id_dato'] == $_POST['id_multiple' . $i]){
		if($rst->RecordCount() > 1){ /////// beta modificar traducciones selectivas ?>
		<table width="280"  border="0" cellspacing="0" cellpadding="0">
            <tr valign="top" class="status" height="40">
              <td width="1" nowrap><strong><?php echo tex_modificar ?></strong>: &nbsp;&nbsp;&nbsp;</td>
              <td align="right" style="padding:0 2 0 5"><input name="modificar_traduccion" type="radio" value="actual" <?php if(isset($_SESSION['sess_modificar_traduccion']) && $_SESSION['sess_modificar_traduccion'] == "actual"){echo "checked";} ?> id="modEstaficha_<? echo $i ?>"></td>
              <td width="100"><label for="modEstaficha_<? echo $i ?>"><?php echo fra_mod_solo_esta_trad ?></label></td>
              <td align="right" style="padding:0 2 0 5"><input name="modificar_traduccion" type="radio" value="todas" <?php if(isset($_SESSION['sess_modificar_traduccion']) && $_SESSION['sess_modificar_traduccion'] == "todas"){echo "checked";} ?> id="modTodasficha_<? echo $i ?>"></td>
              <td width="100"><label for="modTodasficha_<? echo $i ?>"><?php echo fra_mod_todas_trad ?></label></td>
            </tr>
          </table><?php
		} /////// fin beta modificar traducciones selectivas
		}else{ /// si es nuevo ?>
		<input name="modificar_traduccion" type="hidden" value="todas">
		<?php }  ?>
		</td>
	  </tr>
		<tr>
		  <td align="right" class="status">&nbsp;</td>
		  <td class="menu"><?

		  if(isset($_GET['accion']) && $_GET['accion'] == "editar_ficha" && isset($_GET['id_dato']) && !empty($_POST['id_multiple' . $i]) && $_GET['id_dato'] == $_POST['id_multiple' . $i]){

		  ?>
		  <input type="button" name="publicar_tipo2B<?php echo $i ?>" id="publicar_tipo2B<?php echo $i ?>" value="<? echo fra_guardar_cambios ?>" class="bot" onClick="return enviarFormulario_<?php echo $i; ?>();">&nbsp;
		  <input name="publicar_tipo2_OBJ" type="hidden" id="publicar_tipo2_OBJ" value="false">
		  <input type="button" id="enviadoDatos<?php echo $i ?>" name="enviadoDatos<?php echo $i ?>" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none">
		  <input type="button" name="cancelar<?php echo $i ?>" id="cancelar<?php echo $i ?>" value="<? echo fra_ir_nuevo ?>" class="bot" onClick="javascript: window.location='<? echo $_SERVER['PHP_SELF'] . "?solapa=" . $objetos[$tipoObj]['fichas'][$i]['solapa'] ?>'">
		  <?

		  }else{

		  ?>
          <input type="button" name="publicar_tipo2B<?php echo $i ?>" id="publicar_tipo2B<?php echo $i ?>" value="<? echo tex_publicar ?>" class="bot" onClick="return enviarFormulario_<?php echo $i; ?>();">
          <input name="publicar_tipo2_OBJ" type="hidden" id="publicar_tipo2_OBJ" value="false">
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
		$var_listado_accion = "ObjlistFichas2";
		
		$urlArgumentos = "urlModulo=../control/contenido/objetos_accion_tipo_1_2.php&tipoList=".$var_listado_accion."&id_producto=".$id_producto."&id_traduccion=".$id_traduccion."&id_cat=".$id_cat."&i=".$i."&tipoObj=".$tipoObj;
		listadoAJAX($var_listado, $urlArgumentos);
		

		?></td>
	    </tr>
		<?

		}else{

		if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E")){
	  ?>
	  <tr>
	    <td colspan="2" class="status">
		<?php if($rst->RecordCount() > 1){ /////// beta modificar traducciones selectivas ?>
		  <table width="280"  border="0" cellspacing="0" cellpadding="0">
            <tr valign="middle" class="status" height="40">
              <td width="1" height="60" nowrap><strong><?php echo tex_modificar ?></strong>: &nbsp;&nbsp;&nbsp;</td>
              <td height="60" align="right" style="padding:0 2 0 5"><input name="modificar_traduccion" type="radio" value="actual" <?php if(isset($_SESSION['sess_modificar_traduccion']) && $_SESSION['sess_modificar_traduccion'] == "actual"){echo "checked";} ?> id="modEstaficha_<? echo $i ?>"></td>
              <td width="100" height="60"><label for="modEstaficha_<? echo $i ?>"><?php echo fra_mod_solo_esta_trad ?></label></td>
              <td height="60" align="right" style="padding:0 2 0 5"><input name="modificar_traduccion" type="radio" value="todas" <?php if(isset($_SESSION['sess_modificar_traduccion']) && $_SESSION['sess_modificar_traduccion'] == "todas"){echo "checked";} ?> id="modTodasficha_<? echo $i ?>"></td>
              <td width="100" height="60"><label for="modTodasficha_<? echo $i ?>"><?php echo fra_mod_todas_trad ?></label></td>
            </tr>
          </table><?php }else{ /// si es nuevo ?>
		<input name="modificar_traduccion" type="hidden" value="todas">
		<?php } /////// fin beta modificar traducciones selectivas ?>&nbsp;</td>
	    </tr>
		<?php
		} // fin si tiene permisos editar
		?>
	  <tr>
	    <td colspan="2" class="status">
		  <?php
		  if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E")){
		  ?>
		  <input type="submit" name="publicarB<?php echo $i ?>" id="publicarB<?php echo $i ?>" value="<? echo tex_publicar ?>" class="bot" onClick="return enviarFormulario_<?php echo $i; ?>();">
		  <input name="publicar_OBJ" type="hidden" id="publicar_OBJ" value="false">
		  <input type="button" id="enviadoDatos<?php echo $i ?>" name="enviadoDatos<?php echo $i ?>" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none">
		  <input name="trad_campo_<? echo $i ?>" type="hidden" id="trad_campo_<? echo $i ?>" value="<? if(isset($_POST['trad_campo_' . $i])){echo $_POST['trad_campo_' . $i];}else{if(isset($arrCamposF[$i]['id_traduccion'])){echo $arrCamposF[$i]['id_traduccion'];}else{echo 0;}} ?>">
		  <input name="id_multiple<? echo $i ?>" type="hidden" id="id_multiple<? echo $i ?>" value="<? if(isset($_POST['id_multiple' . $i])){echo $_POST['id_multiple' . $i];}else{if(isset($arrCamposF[$i]['id_multiple'])){echo $arrCamposF[$i]['id_multiple'];}else{echo "-1";}} ?>">
		  <?php
		  }else{
		  	echo "<br><br>";
		  }
		  if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "V")){

		  if($_SESSION['sess_modAccion'] == "CTDO_OBJETOS_LISTA_EDICION"){
		  	$preModAccion = "?modAccion=CTDO_OBJETOS_LISTA";
		  }else{
		  	$preModAccion = "?modAccion=CTDO_HOJAS&solapa=" . $objetos[$tipoObj]['solapa'];
		  }
		  ?>
		  <input type="button" name="cancelar<?php echo $i ?>" id="cancelar<?php echo $i ?>" value="<? echo tex_volver ?>" class="bot" onClick="javascript: window.location='contenido.php<? echo $preModAccion; ?>'">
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




	if(isset($tempFormularios2) && is_array($tempFormularios2)){
	while (list ($i, $vals) = each ($tempFormularios2)) {
		if(!empty($tempFormularios2[$i])){

		$rsForm = $conn->Execute("SELECT * FROM " . preDB . "formularios WHERE id_formulario = $i AND idioma = $id_traduccion");

	?><script language="javascript">
	<!--

	function enviarFormularioF_<?php echo $i; ?>(){

		validateForm('PARA','','isEmail','CC','','isEmail');


			if(document.returnValue){

				if(document.getElementById('guardar_formMailB<?php echo $i ?>')){document.getElementById('guardar_formMailB<?php echo $i ?>').style.display = 'none';}
				if(document.getElementById('enviadoDatosF<?php echo $i ?>')){document.getElementById('enviadoDatosF<?php echo $i ?>').style.display = 'inline';}
				//document.getElementById('guardar_formMail').value=true;
				document.form_<? echo $i ?>.guardar_formMail.value = true;
				
				document.getElementById('form_<?php echo $i ?>').submit();

			}
			return document.returnValue;


	}
	-->
	</script><div id="<?php echo $formularios[$i]['solapa'] ?>" <?php if(isset($_GET['solapa']) && $_GET['solapa'] == $formularios[$i]['solapa']){echo "class=\"solapaVisible\"";}else{echo "class=\"solapaOculta\"";} ?>>
	<form name="form_<?php echo $i ?>" id="form_<?php echo $i ?>" method="post" action="<?php echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data" style="margin:0">
	<table width="97%"  border="0" cellspacing="0" cellpadding="0">
	  <tr>
        <td><img src="../control_images/spacer.gif" width="100" height="7"></td>
      </tr>
	  <?php if(isset($formularios[$i]['email'])){ ?>
	  <tr>
	    <td align="center"><table width="100%"  border="0" cellspacing="2" cellpadding="0">
          <tr>
            <td width="15%" align="right"><img src="../control_images/spacer.gif" width="10" height="3"></td>
            <td width="85%"><img src="../control_images/spacer.gif" width="10" height="3"></td>
          </tr>
		  <tr>
		    <td colspan="2" class="subtitulo"><?php echo tex_contenido ?></td>
		  </tr>
		  <tr>
		    <td colspan="2" class="status"><?php

			if(!empty($objetos[$tipoObj]['editor'])){

			$args['contenido'] = !empty($_POST['contenido'])?$_POST['contenido']:$rsForm->fields['contenido'];
			$args['nombreCampo'] = 'contenido';
			$args['IDCampo'] = tex_contenido;
			$args['idioma'] = prefijoLen;
			$args['estiloEditor'] = (!empty($objetos[$tipoObj]['editor']['estiloEditor'])) ? $objetos[$tipoObj]['editor']['estiloEditor'] : $estiloEditorDefault;
			$args['tipoEditor'] = (!empty($objetos[$tipoObj]['editor']['tipoEditor'])) ? $objetos[$tipoObj]['editor']['tipoEditor'] : 'full';
			$args['altura'] = 200;
			$funciones->init_editor($args);

			}else{
			?><textarea name="contenido" id="contenido" class="box" style="width:100%;height:200;padding:5 5 5 5"><?php if(!empty($_POST['contenido'])){echo $_POST['contenido'];}else{echo $rsForm->fields['contenido'];} ?></textarea><?php
			}
			?></td>
		  </tr>
		  <tr>
		    <td height="17" colspan="2"><img src="../control_images/div_hor_pie.gif" width="100%" height="2"></td>
		  </tr>
		  <?php if(!empty($formularios[$i]['email']['asunto'])){ ?>
		  <tr>
		    <td colspan="2" class="subtitulo"><?php echo fra_datos_email ?></td>
		  </tr>
		  <tr>
            <td align="right" class="status"><?php echo tex_asunto ?>: </td>
            <td><input name="asunto" type="text" id="<?php echo tex_asunto ?>" value="<?php if(!empty($_POST['asunto'])){echo $_POST['asunto'];}else{echo $rsForm->fields['asunto'];} ?>" size="50" maxlength="250" class="box"></td>
          </tr>
		  <?php } // fin si asunto ?>
		  <?php if(!empty($formularios[$i]['email']['PARA'])){ ?>
		  <tr>
            <td align="right" class="status"><?php echo tex_para ?>: </td>
            <td><input name="PARA" type="text" id="<?php echo tex_para ?>" value="<?php if(!empty($_POST['PARA'])){echo $_POST['PARA'];}else{echo $rsForm->fields['PARA'];} ?>" size="50" maxlength="250" class="box"></td>
          </tr>
		  <?php } // fin si PARA ?>
		  <?php if(!empty($formularios[$i]['email']['CC'])){ ?>
		  <tr>
            <td align="right" class="status"><?php echo tex_cc ?>: </td>
            <td><input name="CC" type="text" id="<?php echo tex_cc ?>" value="<?php if(!empty($_POST['CC'])){echo $_POST['CC'];}else{echo $rsForm->fields['CC'];} ?>" size="50" maxlength="250" class="box"></td>
          </tr>
		  <?php } // fin si CC ?>
		  <?php if(!empty($formularios[$i]['email']['mensaje'])){ ?>
		  <tr>
            <td align="right" class="status"><?php echo tex_mensaje ?>: </td>
            <td>&nbsp;</td>
          </tr>
		  <tr>
		    <td colspan="2" class="status"><?php

			if(!empty($objetos[$tipoObj]['editor'])){

			$args['contenido'] = !empty($_POST['mensaje'])?$_POST['mensaje']:$rsForm->fields['mensaje'];
			$args['nombreCampo'] = 'mensaje';
			$args['IDCampo'] = tex_mensaje;
			$args['idioma'] = prefijoLen;
			$args['estiloEditor'] = (!empty($objetos[$tipoObj]['editor']['estiloEditor'])) ? $objetos[$tipoObj]['editor']['estiloEditor'] : $estiloEditorDefault;
			$args['tipoEditor'] = (!empty($objetos[$tipoObj]['editor']['tipoEditor'])) ? $objetos[$tipoObj]['editor']['tipoEditor'] : 'full';
			$args['altura'] = 200;
			$funciones->init_editor($args);

			}else{
			?><textarea name="mensaje" id="mensaje" class="box" style="width:100%;height:200;padding:5 5 5 5"><?php if(!empty($_POST['mensaje'])){echo $_POST['mensaje'];}else{echo $rsForm->fields['mensaje'];} ?></textarea><?php
			}
			?></td>
		  </tr>
		  <?php } // fin si mensaje ?>
        </table></td>
	    </tr>
		<tr>
	      <td>&nbsp;</td>
	    </tr>
		<tr>
		    <td height="17"><img src="../control_images/div_hor_pie.gif" width="100%" height="2"></td>
		  </tr>
		<?php } // fin si enviar email
		?>
	  <tr>
	    <td class="subtitulo"><?php echo fra_hoja_confirmacion ?></td>
	    </tr>
	  <tr>
	    <td><?php if(!empty($objetos[$tipoObj]['editor'])){

		$args['contenido'] = !empty($_POST['confirmacion'])?$_POST['confirmacion']:$rsForm->fields['confirmacion'];
		$args['nombreCampo'] = 'confirmacion';
		$args['IDCampo'] = fra_hoja_confirmacion;
		$args['idioma'] = prefijoLen;
		$args['estiloEditor'] = (!empty($objetos[$tipoObj]['editor']['estiloEditor'])) ? $objetos[$tipoObj]['editor']['estiloEditor'] : $estiloEditorDefault;
		$args['tipoEditor'] = (!empty($objetos[$tipoObj]['editor']['tipoEditor'])) ? $objetos[$tipoObj]['editor']['tipoEditor'] : 'full';
		$args['altura'] = 200;
		$funciones->init_editor($args);

		}else{
		?><textarea name="confirmacion" id="confirmacion" class="box" style="width:100%;height:200;padding:5 5 5 5"><?php if(!empty($_POST['confirmacion'])){echo $_POST['confirmacion'];}else{echo $rsForm->fields['confirmacion'];} ?></textarea><?php
		}
		?></td>
    </tr>
	<?php
	if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E")){
	?>
	  <tr>
	    <td>&nbsp;</td>
	    </tr>
		<?php if($rst->RecordCount() > 1){ /////// beta modificar traducciones selectivas ?>
		<tr>
          <td class="status"><table width="280"  border="0" cellspacing="0" cellpadding="0">
            <tr valign="top" class="status" height="40">
              <td width="1" nowrap><strong><?php echo tex_modificar ?></strong>: &nbsp;&nbsp;&nbsp;</td>
              <td align="right" style="padding:0 2 0 5"><input name="modificar_traduccion" type="radio" value="actual" <?php if(isset($_SESSION['sess_modificar_traduccion']) && $_SESSION['sess_modificar_traduccion'] == "actual"){echo "checked";} ?> id="modEsta_form_<?php echo $i ?>"></td>
              <td width="100"><label for="modEsta_form_<?php echo $i ?>"><?php echo fra_mod_solo_esta_trad ?></label></td>
              <td align="right" style="padding:0 2 0 5"><input name="modificar_traduccion" type="radio" value="todas" <?php if(isset($_SESSION['sess_modificar_traduccion']) && $_SESSION['sess_modificar_traduccion'] == "todas"){echo "checked";} ?> id="modTodas_form_<?php echo $i ?>"></td>
              <td width="100"><label for="modTodas_form_<?php echo $i ?>"><?php echo fra_mod_todas_trad ?></label></td>
            </tr>
          </table></td>
          </tr>
		  <?php } /////// fin beta modificar traducciones selectivas ?>
	  <tr>
	    <td><input type="submit" name="guardar_formMailB<?php echo $i ?>" id="guardar_formMailB<?php echo $i ?>" value="<?php echo tex_guardar ?>" class="bot" onClick="return enviarFormularioF_<?php echo $i; ?>();">
	      <input name="guardar_formMail" type="hidden" id="guardar_formMail" value="false">
		  <input type="button" id="enviadoDatosF<?php echo $i ?>" name="enviadoDatosF<?php echo $i ?>" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none">
		  <input name="id_formulario" type="hidden" id="id_formulario" value="<?php echo $i ?>">
		  <input name="id_tipo" type="hidden" id="id_tipo" value="<? echo $id_grupo ?>"></td>
	    </tr>
		<?
		} // fin si tiene permisos editar
		?>
		<tr>
	    <td height="40">&nbsp;</td>
	    </tr>
	  <tr>
	    <td><?

		
		if(isset($_GET['accion']) && $_GET['accion'] == "editar_form" && !empty($_GET['id_dato'])){
			
			?><script language="javascript1.2" type="text/javascript">
			<!--
			openBrWindow('../control/print_formularios.php?id_dato=<?php echo $_GET['id_dato'] ?>','Print','scrollbars=yes,width=600,height=600');
			-->
			</script><?php
			
		}
		
		$var_listado = "item_form" . $i;
		$var_listado_accion = "listForms";
		
		$urlArgumentos = "urlModulo=../control/contenido/categorias_accion_formularios.php&tipoList=".$var_listado_accion."&id_form=".$i."&id_grupo=".$id_grupo."&id_traduccion=".$id_traduccion;
		listadoAJAX($var_listado, $urlArgumentos);
		
		
		
		?></td>
	    </tr>
	  <tr>
	    <td>&nbsp;</td>
	    </tr>
	</table>
	</form>
	</div>
	<?php 
	
	$rsForm->Close();
	} // fin si formularios[$i] no esta vacio
	} // fin for each
	} // fin si tempFormularios2



	//} // fin for each
	//} // fin si tempModulos2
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
