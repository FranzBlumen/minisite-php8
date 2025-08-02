<?php
function categoria()
{
        global $conn, $permisos, $objetos, $formularios, $contenidos, $modulos, $estiloEditorDefault;
        
        
        if(isset($_POST['solapa'])){
                $_GET['solapa'] = $_POST['solapa'];
        }
        $id_grupo = isset($_SESSION['sess_id_grupo']) ? (int) $_SESSION['sess_id_grupo'] : "";
        //$id_tipo = isset($_SESSION['sess_id_tipo']) ? (int) $_SESSION['sess_id_tipo'] : "";
        
        $id_cat = $_SESSION['sess_id_cat_BO'];
        $id_traduccion = $_SESSION['sess_id_traduccion'];
        
        $funciones = new funciones();

        if($id_cat > 0){
                
                //$idContenidos = $_SESSION['sess_idContenidos'] = $modulos['CONTENIDO']['grupo'][$id_tipo]['contenidos'];
                ///////////////////////////////////////////////////////////////////////////////////
                ////////////////////////      FICHAS      /////////////////////////////////////////
                ///////////////////////////////////////////////////////////////////////////////////
                $sqlMultiple = "";
                /*$arrCamposF = array();
                if(!empty($contenidos[$idContenidos]['fichas'])){
                for($i = 0; $i < count($contenidos[$idContenidos]['fichas']); $i++){
                        if($contenidos[$idContenidos]['fichas'][$i]['multiple'] == 1 || $contenidos[$idContenidos]['fichas'][$i]['multiple'] == 2){
                                $sqlMultiple .= " AND " . preDB . "contenido_traduccion.id_ficha <> " . $i;
                        }
                }
                }*/
                
                $rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = ".$id_cat." " . $sqlMultiple . " AND " . preDB . "contenido_traduccion.id_idioma = $id_traduccion ORDER BY " . preDB . "contenido_traduccion.id_ficha");

                        if($rs->RecordCount() > 0){
                                
                                $id_grupo = $_SESSION['sess_id_grupo'] = $rs->fields['id_grupo'];
                                $id_tipo = $_SESSION['sess_id_tipo'] = $rs->fields['id_tipo'];
                                $arrCampos['id_grupo'] = $rs->fields['id_grupo'];
                                
                                $arrCampos['indice'] = $rs->fields['indice'];
                                $arrCampos['activa'] = $rs->fields['activa'];
                                $arrCampos['ord'] = $rs->fields['ord'];
                                $arrCampos['id_tipo'] = $rs->fields['id_tipo'];
                                $arrCampos['fecha_alta'] = $rs->fields['fecha_alta'];
                                $arrCampos['fecha_modificacion'] = $rs->fields['fecha_modificacion'];
                                $arrCampos['usr_creador'] = $rs->fields['usr_creador'];
                                $arrCampos['usr_modificador'] = $rs->fields['usr_modificador'];
                                
                                $idContenidos = $_SESSION['sess_idContenidos'] = $modulos['CONTENIDO']['grupo'][$id_tipo]['contenidos'];
                                
                                while(!$rs->EOF){
                                        
                                        if($contenidos[$idContenidos]['fichas'][$rs->fields['id_ficha']]['multiple'] != 1 && $contenidos[$idContenidos]['fichas'][$rs->fields['id_ficha']]['multiple'] != 2){
                                        
                                        
                                                $arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
                                                $arrCamposF[$rs->fields['id_ficha']]['id_traduccion'] = $rs->fields['id_traduccion'];
                                                $arrCamposF[$rs->fields['id_ficha']]['id_multiple'] = $rs->fields['id_multiple'];
                                                
                                                for($j=0;$j<count($arrDatos);$j++){
                                                
                                                if($rs->fields['id_ficha'] == 0 && $j == 0){
                                                        if(($contenidos[$idContenidos]['fichas'][$rs->fields['id_ficha']]['campos'][$j]['tipo'] == "menuSelect" || $contenidos[$idContenidos]['fichas'][$rs->fields['id_ficha']]['campos'][$j]['tipo'] == "checkBox" || $contenidos[$idContenidos]['fichas'][$rs->fields['id_ficha']]['campos'][$j]['tipo'] == "radioButton") && isset($contenidos[$idContenidos]['fichas'][$rs->fields['id_ficha']]['campos'][$j]['origen'][$arrDatos[$j]])){
                                                                $arrCampos['nombre'] = $contenidos[$idContenidos]['fichas'][$rs->fields['id_ficha']]['campos'][$j]['origen'][$arrDatos[$j]];
                                                        }else{
                                                                $arrCampos['nombre'] = $arrDatos[$j];
                                                        }
                                                }
                                                $arrCamposF['id_multiple' . $rs->fields['id_ficha']] = $rs->fields['id_multiple'];
                                                ///////////////////////////////////////////////////////////////////////////////
                                                if(isset($contenidos[$idContenidos]['fichas'][$rs->fields['id_ficha']]['campos'][$j])){
                                                $dato = $arrDatos[$j];
                                                $formato = $contenidos[$idContenidos]['fichas'][$rs->fields['id_ficha']]['campos'][$j]['tipo'];
                                                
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
                echo $arrCampos['usr_creador'];
                $rsuc = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $arrCampos['usr_creador'] . " AND level <> 'root'");
                if($rsuc->RecordCount() > 0){
                        $usr_creador = ". <strong>".tex_por.": </strong>" . $rsuc->fields['user'];
                }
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
                $rsuc->Close();
        
?><div style="border:#3A70B8 solid 1px;"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
    <tr>
    <td height="22" style="background:url(../control_images/fondo_barra.jpg) repeat-x top;"><span class="titulo_ext" style="padding-left:3px;">&nbsp;</span></td>
  </tr>
<form name="encabezado" method="post" action="<?php echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data">
  <tr class="td_col_fondoLogin">
    <td align="center"><table width="97%"  border="0" cellspacing="0" cellpadding="0">
      <tr valign="bottom">
        <td colspan="7"><img src="contenido/images/menu_contenido.gif" width="45" height="45" align="left"><span class="titulo_cat"><?php echo $arrCampos['nombre'] ?></span><span class="status_bis"><br>
              <strong><?php echo tex_creado ?></strong>: <?php echo $rs->UserDate($arrCampos['fecha_alta'], formatoFechaMostrar) ?><?php echo $usr_creador; ?> / <strong><?php echo tex_modificado ?></strong>: <?php echo $rs->UserDate($arrCampos['fecha_modificacion'], formatoFechaMostrar) ?><?php echo $usr_modificador; ?></span></td>
      </tr>
      <tr>
        <td width="100%" height="20" valign="bottom" nowrap class="status"><?php echo tex_ubicacion ?>:<input name="dummy_envio" type="text" id="dummy_envio" style="visibility:hidden" value="false" size="2"></td>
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
                        if(isset($_POST['campo_indice'])){
                                $_POST['indice'] = $_POST['campo_indice'];
                        }
                        
                        $idioma                                                =        $_SESSION['sess_id_traduccion'];
                        $param["div"]                                =        "-";
                        $param['id_cat']                        =        $id_cat;
                        $param['indice']                        =        $arrCampos['indice'];
                        $activa = "";
                        $disabled = "";
                        
                        categorias_menu_combo($arrCampos['id_grupo'], $idioma, $param, $activa, $disabled);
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
        <td nowrap class="status"><?php $query_activa = "&" . stripURL("accion,msg,msgx,solapa,id_cat,id_item,id_traduccion_actual");
                        
                        if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "V") && !empty($modulos["CONTENIDO"]['grupo'][$id_tipo]['url'])){
                        
                        
                        $link_ver = "Javascript: openBrWindow('../system/".$modulos["CONTENIDO"]['grupo'][$id_tipo]['url']."?id_cat=".$id_cat."','Preview','scrollbars=yes,width=800,height=600');";
                        $icono_ver = "<img src=\"../control_images/icon_preview.gif\" border=\"0\" alt=\"".FE_tex_preview."\" align=\"absmiddle\">";
                        
                        ?>
            <img src="../control_images/div_vert.gif" width="2" height="17" hspace="5" align="absmiddle"> <a href="<?php echo $link_ver ?>"><?php echo $icono_ver ?></a>
            <?php
                        
                        }
                        if($arrCampos['activa'] == 1){
                                $link_activa = sprintf("%s?accion=desactivar_cat&id_item=$id_cat%s", $_SERVER['PHP_SELF'], $query_activa);
                                $icono_activa = "<img src=\"../control_images/icon_activa.gif\" border=\"0\" alt=\"" . fra_pasar_a_borrador . "\" align=\"absmiddle\">";
                        }else{
                                $link_activa = sprintf("%s?accion=activar_cat&id_item=$id_cat%s", $_SERVER['PHP_SELF'], $query_activa);
                                $icono_activa = "<img src=\"../control_images/icon_desactiva.gif\" border=\"0\" alt=\"" . tex_publicar . "\" align=\"absmiddle\">";
                        }
                        
                        if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E")){
                        ?>
            <img src="../control_images/div_vert.gif" width="2" height="17" hspace="5" align="absmiddle"> <a href="<?php echo $link_activa ?>"><?php echo $icono_activa ?></a>
            <?php
                        }
                        if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "B")){
                        if($arrCampos['id_grupo'] == $arrCampos['id_tipo'] || $_SESSION['sess_nivel'] == "root"){
                        ?>
                        <img src="../control_images/div_vert.gif" width="2" height="17" hspace="5" align="absmiddle"> <a href="JavaScript: rusure('<?php echo msg_rusure_cont_cat ?>','<?php echo addslashes($arrCampos['nombre']) ?>','<?php echo $_SERVER['PHP_SELF'] . "?accion=borrar_cat&id_item=$id_cat" ?>');" class="accion"><img src="../control_images/icon_eliminar.gif" alt="<?php echo msg_eliminar_hoja ?>" border="0" align="absmiddle"></a>
                        <?php
                        }
                        }
                        ?>
            </td>
      </tr>
          <tr>
        <td class="status"><?php 
                        
                        if($permisos['level'] == "root"){
                                
                                reset($modulos);
                                $temp_modulo = $modulos;
                        ?>
                    <select name="id_tipo" id="id_tipo" class="box" <?php if(!empty($modulos["CONTENIDO"]['grupo'][$id_tipo]['nivelEditable']) && $permisos['level'] != "root"){echo "disabled";} ?> onChange="Javascript: ficha_0.id_tipo.value=this.value">
              <?php 
                          
                          while (list ($clave, $val) = each ($temp_modulo["CONTENIDO"]['grupo'])) {
                                if((isset($modulos["CONTENIDO"]['grupo'][$clave]['interModular']) && $modulos["CONTENIDO"]['grupo'][$clave]['interModular']) || $clave == $id_grupo){
                                        $selected = "";
                                        if(isset($_POST['id_tipo']) && $_POST['id_tipo'] != "" && $_POST['id_tipo'] == $clave){
                                                $selected = "selected";
                                        }else if(isset($_GET['id_tipo']) && $_GET['id_tipo'] != "" && $_GET['id_tipo'] == $clave){
                                                $selected = "selected";
                                        }else if($clave == $arrCampos['id_tipo']){
                                                $selected = "selected";
                                        }else if($clave == $id_grupo){
                                                $selected = "selected";
                                        }
                                ?>
              <option value="<?php echo $clave ?>" <?php echo $selected ?>><?php echo $modulos["CONTENIDO"]['grupo'][$clave]['nombre'] ?></option>
        <?php }
                        }
                ?>
            </select><?php 
                  
                  }else{ /// si nivel no es root
        
                          echo "<input name=\"id_tipo\" type=\"hidden\" id=\"id_tipo\" value=\"" . $arrCampos['id_tipo'] . "\">";
                  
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
                if(!empty($contenidos[$idContenidos]['fichas'])){
                for($i = 0; $i < count($contenidos[$idContenidos]['fichas']); $i++){
                ?>
          <td id="boti_<? echo $contenidos[$idContenidos]['fichas'][$i]['solapa'] ?>" <? if((isset($_GET['solapa']) && $_GET['solapa'] == $contenidos[$idContenidos]['fichas'][$i]['solapa']) || ($i == 0 && !isset($_GET['solapa']))){echo "class=\"botiVisible\"";}else{echo "class=\"botiOculto\"";} ?>><img src="../control_images/spacer.gif" width="7" height="21"></td>
          <td id="bot_<? echo $contenidos[$idContenidos]['fichas'][$i]['solapa'] ?>" <? if((isset($_GET['solapa']) && $_GET['solapa'] == $contenidos[$idContenidos]['fichas'][$i]['solapa']) || ($i == 0 && !isset($_GET['solapa']))){echo "class=\"botVisible\"";}else{echo "class=\"botOculto\"";} ?> width="100%" height="20" nowrap><a href="Javascript: mostrarSpan('<? echo $contenidos[$idContenidos]['fichas'][$i]['solapa'] ?>');" class="accion"><? echo $contenidos[$idContenidos]['fichas'][$i]['nombre'] ?></a></td>
          <td id="botd_<? echo $contenidos[$idContenidos]['fichas'][$i]['solapa'] ?>" <? if((isset($_GET['solapa']) && $_GET['solapa'] == $contenidos[$idContenidos]['fichas'][$i]['solapa']) || ($i == 0 && !isset($_GET['solapa']))){echo "class=\"botdVisible\"";}else{echo "class=\"botdOculto\"";} ?>><img src="../control_images/spacer.gif" width="11" height="21"></td>
                <?
                }
                }
                
                ////////// formularios ////////////////////////////////////////////////////
                if(isset($modulos["CONTENIDO"]['grupo'][$id_tipo]['formularios'])){
                $tempFormularios1 = $tempFormularios2 = $modulos["CONTENIDO"]['grupo'][$id_tipo]['formularios'];
                while (list ($i, $vals) = each ($tempFormularios1)) {
                        if(count($modulos["CONTENIDO"]['grupo'][$id_tipo]['formularios']) > 1){
                                $nombreFormulario = !empty($formularios[$i]['nombre']) ? $formularios[$i]['nombre'] : tex_formulario . " " . $i;
                        }else{
                                $nombreFormulario = !empty($formularios[$i]['nombre']) ? $formularios[$i]['nombre'] : tex_formulario;
                        }
                        if(!empty($modulos["CONTENIDO"]['grupo'][$id_tipo]['formularios'][$i])){
                ?>
          <td width="1" id="boti_<?php echo $formularios[$i]['solapa'] ?>" <?php if(isset($_GET['solapa']) && $_GET['solapa'] == $formularios[$i]['solapa']){echo "class=\"botiVisible\"";}else{echo "class=\"botiOculto\"";} ?>><img src="../control_images/spacer.gif" width="7" height="21"></td>
          <td nowrap id="bot_<?php echo $formularios[$i]['solapa'] ?>" <?php if(isset($_GET['solapa']) && $_GET['solapa'] == $formularios[$i]['solapa']){echo "class=\"botVisible\"";}else{echo "class=\"botOculto\"";} ?>><a href="Javascript: mostrarSpan('<?php echo $formularios[$i]['solapa'] ?>');" class="accion"><?php echo $nombreFormulario ?></a></td>
          <td width="1" id="botd_<?php echo $formularios[$i]['solapa'] ?>" <?php if(isset($_GET['solapa']) && $_GET['solapa'] == $formularios[$i]['solapa']){echo "class=\"botdVisible\"";}else{echo "class=\"botdOculto\"";} ?>><img src="../control_images/spacer.gif" width="11" height="21"></td>
                <?php }
                } // fin while
                } // fin si formularios
                ///////////////////////////////////////////////////////////////////////////
                ?>
                <?php if(isset($modulos["CONTENIDO"]['grupo'][$id_tipo]['contenido_relacionado']) && $modulos["CONTENIDO"]['grupo'][$id_tipo]['contenido_relacionado']){ ?>
                <td width="1" id="boti_contRel" <?php if(isset($_GET['solapa']) && $_GET['solapa'] == "contRel"){echo "class=\"botiVisible\"";}else{echo "class=\"botiOculto\"";} ?>><img src="../control_images/spacer.gif" width="7" height="21"></td>
                <td nowrap id="bot_contRel" <?php if(isset($_GET['solapa']) && $_GET['solapa'] == "contRel"){echo "class=\"botVisible\"";}else{echo "class=\"botOculto\"";} ?>><a href="Javascript: mostrarSpan('contRel');" class="accion"><?php echo fra_cont_relacionado ?></a></td>
                <td width="1" id="botd_contRel" <?php if(isset($_GET['solapa']) && $_GET['solapa'] == "contRel"){echo "class=\"botdVisible\"";}else{echo "class=\"botdOculto\"";} ?>><img src="../control_images/spacer.gif" width="11" height="21"></td>
                <?php } ?>
                <?php if(isset($modulos["CONTENIDO"]['grupo'][$id_tipo]['banners']) && $modulos["CONTENIDO"]['grupo'][$id_tipo]['banners']){ ?>
                <td width="1" id="boti_banners" <?php if(isset($_GET['solapa']) && $_GET['solapa'] == "banners"){echo "class=\"botiVisible\"";}else{echo "class=\"botiOculto\"";} ?>><img src="../control_images/spacer.gif" width="7" height="21"></td>
                <td nowrap id="bot_banners" <?php if(isset($_GET['solapa']) && $_GET['solapa'] == "banners"){echo "class=\"botVisible\"";}else{echo "class=\"botOculto\"";} ?>><a href="Javascript: mostrarSpan('banners');" class="accion"><?php echo tex_banners ?></a></td>
                <td width="1" id="botd_banners" <?php if(isset($_GET['solapa']) && $_GET['solapa'] == "banners"){echo "class=\"botdVisible\"";}else{echo "class=\"botdOculto\"";} ?>><img src="../control_images/spacer.gif" width="11" height="21"></td>
                <?php }
                ////////// objetos fichas /////////////////////////////////////////////////
                if(isset($modulos["CONTENIDO"]['grupo'][$id_tipo]['objetos'])){
                $tempModulos1 = $tempModulos2 = $modulos["CONTENIDO"]['grupo'][$id_tipo]['objetos'];
                while (list ($i, $vals) = each ($tempModulos1)) {
                        
                        if(empty($objetos[$i]['noAsignable'])){
                        
                        if(!empty($modulos["CONTENIDO"]['grupo'][$id_tipo]['objetos'][$i]) && (tienePermisos("CONTENIDO", "objetos", $i, "V") || tienePermisos("CONTENIDO", "objetos", $i, "E"))){
                ?>
          <td width="1" id="boti_<?php echo $objetos[$i]['solapa'] ?>" <?php if(isset($_GET['solapa']) && $_GET['solapa'] == $objetos[$i]['solapa']){echo "class=\"botiVisible\"";}else{echo "class=\"botiOculto\"";} ?>><img src="../control_images/spacer.gif" width="7" height="21"></td>
          <td nowrap id="bot_<?php echo $objetos[$i]['solapa'] ?>" <?php if(isset($_GET['solapa']) && $_GET['solapa'] == $objetos[$i]['solapa']){echo "class=\"botVisible\"";}else{echo "class=\"botOculto\"";} ?>><a href="Javascript: mostrarSpan('<?php echo $objetos[$i]['solapa'] ?>');" class="accion"><?php echo $objetos[$i]['nombre'] ?></a></td>
          <td width="1" id="botd_<?php echo $objetos[$i]['solapa'] ?>" <?php if(isset($_GET['solapa']) && $_GET['solapa'] == $objetos[$i]['solapa']){echo "class=\"botdVisible\"";}else{echo "class=\"botdOculto\"";} ?>><img src="../control_images/spacer.gif" width="11" height="21"></td>
                <?php }
                
                        }
                }
                }
                ///////////////////////////////////////////////////////////////////////////
                ?>
      </tr>
    </table></td>
  </tr></form><tr>
    <td align="center" bgcolor="#FFFFFF">
  <?php
        
        
        

        if(!empty($contenidos[$idContenidos]['fichas'])){
        for($i = 0; $i < count($contenidos[$idContenidos]['fichas']); $i++){
                
                
                                ///////////////////////////////////////////////////////////////////////////////////
                                ///////////////////////////////////////////////////////////////////////////////////
                                ///// validaciones ////////////////////////////////////////////////////////////////
                                $javaVal = "";
                                $javaOnSubmit = "";
                                
                                //for($i = 0; $i < count($contenidos[$idContenidos]['fichas']); $i++){
                                        for($j = 0; $j < count($contenidos[$idContenidos]['fichas'][$i]['campos']); $j++){
                                                $validarQue = "";
                                                $validarQue = $funciones->armarValidacionContenidos($idContenidos, $i, $j);
                                                if(!empty($validarQue)){
                                                        if(!empty($javaVal)){
                                                                $javaVal .= ",";
                                                        }
                                                        $javaVal .= "'campo_" . $i . "_" . $j . "','','" . $validarQue . "'";
                                                }
                                        } // for
                                //} //for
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
        </script><div id="<? echo $contenidos[$idContenidos]['fichas'][$i]['solapa'] ?>" <? if((isset($_GET['solapa']) && $_GET['solapa'] == $contenidos[$idContenidos]['fichas'][$i]['solapa']) || ($i == 0 && !isset($_GET['solapa']))){echo "class=\"solapaVisible\"";}else{echo "class=\"solapaOculta\"";} ?>>
        <form name="ficha_<? echo $i ?>" id="ficha_<? echo $i ?>" method="post" action="<? echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data" style="margin:0">
        <table width="97%"  border="0" cellspacing="0" cellpadding="1">
          <tr>
        <td width="25%" align="right" class="status"><input name="idContenidos" type="hidden" id="idContenidos" value="<? echo $idContenidos ?>">
          <? if($i == 0){ ?>
                  <input name="campo_indice" type="hidden" id="campo_indice" value="<? if(isset($_POST['campo_indice'])){ echo $_POST['campo_indice'];}else{echo $arrCampos['indice'];} ?>">
                  <input name="campo_ord" type="hidden" id="campo_ord" value="<? if(isset($_POST['campo_ord'])){ echo $_POST['campo_ord'];}else{echo $arrCampos['ord'];} ?>">
                  <? 
                  }
                  ?>
                  <input name="id_cat" type="hidden" id="id_cat" value="<? echo $id_cat ?>">
                  <input name="id_tipo" type="hidden" id="id_tipo<? echo $i ?>" value="<? if(isset($_POST['id_tipo'])){ echo $_POST['id_tipo'];}else{echo $arrCampos['id_tipo'];} ?>">
          <input name="id_ficha" type="hidden" id="id_ficha<? echo $i ?>" value="<? echo $i ?>">
          <img src="../control_images/spacer.gif" width="10" height="<? if($contenidos[$idContenidos]['fichas'][$i]['multiple'] > 0){echo "7";}else{echo "17";} ?>"></td>
        <td width="75%" class="status"><img src="../control_images/spacer.gif" width="10" height="7"></td>
      </tr>
          <? if($contenidos[$idContenidos]['fichas'][$i]['multiple'] > 0){ ?>
          <tr>
            <td colspan="2" class="subtitulo"><? 
                if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E")){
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
          if($contenidos[$idContenidos]['fichas'][$i]['multiple'] == 0 || tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") || (tienePermisos("CONTENIDO", "grupos", $id_grupo, "V") && (isset($_GET['accion']) && $_GET['accion'] == "editar_ficha" && isset($_GET['id_dato']) && !empty($_POST['id_multiple' . $i]) && $_GET['id_dato'] == $_POST['id_multiple' . $i]))){

          
          for($j = 0; $j < count($contenidos[$idContenidos]['fichas'][$i]['campos']); $j++){ /// por cada campo
          if(!empty($contenidos[$idContenidos]['fichas'][$i]['campos'][$j]['nombre'])){
                  $tagID = $contenidos[$idContenidos]['fichas'][$i]['nombre'] . " - " . $contenidos[$idContenidos]['fichas'][$i]['campos'][$j]['nombre'];
          }else{
                  $tagID = $contenidos[$idContenidos]['fichas'][$i]['nombre'];
          }
  
          ?>
          <tr>
            <td align="right" valign="top" class="status" nowrap><? if(!empty($contenidos[$idContenidos]['fichas'][$i]['campos'][$j]['nombre'])){echo $contenidos[$idContenidos]['fichas'][$i]['campos'][$j]['nombre'] . ":";} ?>&nbsp;</td>
            <td class="parrafo"><?
                
                $arrContenido = $contenidos[$idContenidos];
                $arrContenidoTipo = $idContenidos;
                $arr_id_ficha = $i;
                $arr_id_campo = $j;
                //$arrCamposF['esObjeto'] = 1;
                $arrPrecarga = $arrCamposF;

                $funciones->getInputField($arrContenido, $arrContenidoTipo, $arr_id_ficha, $arr_id_campo, $arrPrecarga);
                
                ?></td>
          </tr>
          <?
          
          } /// fin por cada campo
          } // fin si tiene permisos editar
                    
          if(!empty($contenidos[$idContenidos]['fichas'][$i]['multiple']) && $contenidos[$idContenidos]['fichas'][$i]['multiple'] == 1){
                
                if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E")){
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
                  <input name="vincular_tipo1" type="hidden" id="vincular_tipo1" value="false">
                  <input name="guardar_tipo1" type="hidden" id="guardar_tipo1" value="false">
                  <input type="button" name="vincular_tipo1b<?php echo $i ?>" id="vincular_tipo1b<?php echo $i ?>" value="<? echo tex_vincular ?>" class="bot" onClick="Javascript: document.getElementById('vincular_tipo1').value=true;return enviarFormulario_<?php echo $i; ?>();">&nbsp;
                  <input type="button" name="guardar_tipo1b<?php echo $i ?>" id="guardar_tipo1b<?php echo $i ?>" value="<? echo fra_guardar_cambios ?>" class="bot" onClick="Javascript: document.getElementById('guardar_tipo1').value=true;return enviarFormulario_<?php echo $i; ?>();">&nbsp;
                  <input type="button" id="enviadoDatos<?php echo $i ?>" name="enviadoDatos<?php echo $i ?>" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none">
                  <input type="button" name="cancelar<?php echo $i ?>" id="cancelar<?php echo $i ?>" value="<? echo fra_ir_nuevo ?>" class="bot" onClick="javascript: window.location='<? echo $_SERVER['PHP_SELF'] . "?solapa=" . $contenidos[$idContenidos]['fichas'][$i]['solapa'] ?>'">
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
                <?
                } // fin si tiene permisos editar
                ?>
                <tr>
            <td align="right" class="status">&nbsp;</td>
            <td class="menu">&nbsp;</td>
          </tr>
          <tr>
            <td colspan="2" class="status"><?

                                
                $var_listado = "item_ficha" . $i;
                $var_listado_accion = "listFichas1actual";
                
                $urlArgumentos = "urlModulo=../control/contenido/categorias_accion_tipo_1_2.php&tipoList=".$var_listado_accion."&id_grupo=".$id_grupo."&id_traduccion=".$id_traduccion."&id_cat=".$id_cat."&i=".$i."&idContenidos=".$idContenidos;
                listadoAJAX($var_listado, $urlArgumentos);
                
                
                
                ?></td>
            </tr>
          <tr>
            <td colspan="2" class="status">&nbsp;</td>
            </tr>
          <tr>
            <td colspan="2" class="status"><?
                
                
                $var_listado = "item_ficha" . $i . "_disp";
                $var_listado_accion = "listFichas1";
                
                $urlArgumentos = "urlModulo=../control/contenido/categorias_accion_tipo_1_2.php&tipoList=".$var_listado_accion."&id_grupo=".$id_grupo."&id_traduccion=".$id_traduccion."&id_cat=".$id_cat."&i=".$i."&idContenidos=".$idContenidos;
                listadoAJAX($var_listado, $urlArgumentos);
                
                
                
                ?></td>
            </tr>
                <?

                }else if(!empty($contenidos[$idContenidos]['fichas'][$i]['multiple']) && $contenidos[$idContenidos]['fichas'][$i]['multiple'] == 2){
                
                if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E")){
                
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
                  <input name="publicar_tipo2" type="hidden" id="publicar_tipo2" value="false">
                  <input type="button" id="enviadoDatos<?php echo $i ?>" name="enviadoDatos<?php echo $i ?>" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none">
                  <input type="button" name="cancelar<?php echo $i ?>" id="cancelar<?php echo $i ?>" value="<? echo fra_ir_nuevo ?>" class="bot" onClick="javascript: window.location='<? echo $_SERVER['PHP_SELF'] . "?solapa=" . $contenidos[$idContenidos]['fichas'][$i]['solapa'] ?>'">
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
                <?
                } // fin si tiene permisos editar
                ?>
                <tr>
            <td align="right" class="status">&nbsp;</td>
            <td class="menu">&nbsp;</td>
          </tr>
          <tr>
            <td colspan="2" class="status"><input name="dummy_envio" type="text" id="dummy_envio" style="visibility:hidden" value="false" size="2"><? 

                
                $var_listado = "item_ficha" . $i;
                $var_listado_accion = "listFichas2";
                
                $urlArgumentos = "urlModulo=../control/contenido/categorias_accion_tipo_1_2.php&tipoList=".$var_listado_accion."&id_grupo=".$id_grupo."&id_traduccion=".$id_traduccion."&id_cat=".$id_cat."&i=".$i."&idContenidos=".$idContenidos;
                listadoAJAX($var_listado, $urlArgumentos);
                
                
                
                ?></td>
            </tr>
                <?
                
                }else{
                
                if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E")){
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
          <tr>
            <td colspan="2" class="status">
                  <input type="submit" name="publicarB<?php echo $i ?>" id="publicarB<?php echo $i ?>" value="<? echo tex_publicar ?>" class="bot" onClick="return enviarFormulario_<?php echo $i; ?>();">
                  <input name="publicar" type="hidden" id="publicar" value="false">
                  <input type="button" id="enviadoDatos<?php echo $i ?>" name="enviadoDatos<?php echo $i ?>" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none">
                  <input name="trad_campo_<? echo $i ?>" type="hidden" id="trad_campo_<? echo $i ?>" value="<? if(isset($_POST['trad_campo_' . $i])){echo $_POST['trad_campo_' . $i];}else{if(isset($arrCamposF[$i]['id_traduccion'])){echo $arrCamposF[$i]['id_traduccion'];}else{echo 0;}} ?>">
                  <input name="id_multiple<? echo $i ?>" type="hidden" id="id_multiple<? echo $i ?>" value="<? if(isset($_POST['id_multiple' . $i])){echo $_POST['id_multiple' . $i];}else{if(isset($arrCamposF[$i]['id_multiple'])){echo $arrCamposF[$i]['id_multiple'];}else{echo "-1";}} ?>">
                  &nbsp;</td>
          </tr>
          <?
          } // fin si tiene permisos editar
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
                        
                        if(!empty($contenidos[$idContenidos]['editor'])){
                        
                        $args['contenido'] = !empty($_POST['contenido'])?$_POST['contenido']:$rsForm->fields['contenido'];
                        $args['nombreCampo'] = 'contenido';
                        $args['IDCampo'] = tex_contenido;
                        $args['idioma'] = prefijoLen;
                        $args['estiloEditor'] = (!empty($contenidos[$idContenidos]['editor']['estiloEditor'])) ? $contenidos[$idContenidos]['editor']['estiloEditor'] : $estiloEditorDefault;
                        $args['tipoEditor'] = (!empty($contenidos[$idContenidos]['editor']['tipoEditor'])) ? $contenidos[$idContenidos]['editor']['tipoEditor'] : 'full';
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
                        
                        if(!empty($contenidos[$idContenidos]['editor'])){
                        
                        $args['contenido'] = !empty($_POST['mensaje'])?$_POST['mensaje']:$rsForm->fields['mensaje'];
                        $args['nombreCampo'] = 'mensaje';
                        $args['IDCampo'] = tex_mensaje;
                        $args['idioma'] = prefijoLen;
                        $args['estiloEditor'] = (!empty($contenidos[$idContenidos]['editor']['estiloEditor'])) ? $contenidos[$idContenidos]['editor']['estiloEditor'] : $estiloEditorDefault;
                        $args['tipoEditor'] = (!empty($contenidos[$idContenidos]['editor']['tipoEditor'])) ? $contenidos[$idContenidos]['editor']['tipoEditor'] : 'full';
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
            <td><?php if(!empty($contenidos[$idContenidos]['editor'])){ 
                
                $args['contenido'] = !empty($_POST['confirmacion'])?$_POST['confirmacion']:$rsForm->fields['confirmacion'];
                $args['nombreCampo'] = 'confirmacion';
                $args['IDCampo'] = fra_hoja_confirmacion;
                $args['idioma'] = prefijoLen;
                $args['estiloEditor'] = (!empty($contenidos[$idContenidos]['editor']['estiloEditor'])) ? $contenidos[$idContenidos]['editor']['estiloEditor'] : $estiloEditorDefault;
                $args['tipoEditor'] = (!empty($contenidos[$idContenidos]['editor']['tipoEditor'])) ? $contenidos[$idContenidos]['editor']['tipoEditor'] : 'full';
                $args['altura'] = 200;
                $funciones->init_editor($args);
                
                }else{
                ?><textarea name="confirmacion" id="confirmacion" class="box" style="width:100%;height:200;padding:5 5 5 5"><?php if(!empty($_POST['confirmacion'])){echo $_POST['confirmacion'];}else{echo $rsForm->fields['confirmacion'];} ?></textarea><?php
                }
                ?></td>
    </tr>
          <?php
          if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E")){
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
                  <input name="id_tipo" type="hidden" id="id_tipo" value="<? echo $id_grupo ?>">            </td>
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

?><?php

if(isset($modulos["CONTENIDO"]['grupo'][$id_tipo]['contenido_relacionado']) && $modulos["CONTENIDO"]['grupo'][$id_tipo]['contenido_relacionado']){
?><div id="contRel" <?php if(isset($_GET['solapa']) && $_GET['solapa'] == "contRel"){echo "class=\"solapaVisible\"";}else{echo "class=\"solapaOculta\"";} ?>>
        <form name="form_contRel" id="form_contRel" method="post" action="<?php echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data" style="margin:0">
        <table width="97%"  border="0" cellspacing="0" cellpadding="0">
      <tr>
    <td><img src="../control_images/spacer.gif" width="100" height="7"></td>
    </tr>
          <?php
                if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E")){
                ?>
                <tr>
        <td class="subtitulo"><?php echo fra_relacionar_con ?></td>
        </tr>
      <tr>
        <td align="center">
          <table width="95%"  border="0" cellspacing="2" cellpadding="0">
          <tr>
            <td width="5%" align="right"><img src="../control_images/spacer.gif" width="10" height="3"></td>
            <td width="95%"><img src="../control_images/spacer.gif" width="10" height="3"></td>
          </tr>
                  <?php 
                  $relModulos = $modulos;
                  reset($relModulos);
                  while (list ($clave, $val) = each ($relModulos["CONTENIDO"]['grupo'])) {
                        if(!empty($relModulos["CONTENIDO"]['grupo'][$clave]['crearCategorias'])){
                  ?>
                  <tr>
            <td align="right" class="status"></td>
            <td class="status"><?php 
                        
                        $idioma                                                =        $_SESSION['sess_id_traduccion'];
                        $param["div"]                                =        "-";
                        $param["nombreCombo"]                =        "relacion_" . $clave;
                        $param["nombreModulo"]                =        $relModulos["CONTENIDO"]['grupo'][$clave]['nombre'];
                        $param["idCat"]                                =        $id_cat;
                        $param['indice']                        =        $arrCampos['indice'];
                        $activa = "";
                        categorias_combo_relaciones($clave, $idioma, $param, $activa);
                        
                        ?></td>
          </tr>
                  <?php        }
                  }
                  if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E")){
                  ?>
          <tr>
            <td colspan="2" align="right" class="status"><img src="../control_images/spacer.gif" width="100" height="7"></td>
          </tr>
          <tr>
            <td align="right" class="error">&nbsp;</td>
            <td><input name="relacionar" id="relacionar" type="hidden" value="false">
              <input type="button" name="relacionarB" value="<?php echo tex_relacionar ?>" class="bot" onClick="Javascript: document.getElementById('relacionar').value=true;document.getElementById('form_contRel').submit();"></td>
          </tr>
                  <?php
                  } // fin si tiene permisos editar
                  ?>
          <tr>
            <td align="right" class="status">&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
        </table></td>
        </tr>
                <?php
                }else{ // fin si tiene permisos editar
                echo "<tr><td><img src=\"../control_images/spacer.gif\" width=\"10\" height=\"12\"></td></tr>";
                }
                ?>
      <tr>
        <td><input name="dummy_envio" type="text" id="dummy_envio" style="visibility:hidden" value="false" size="2"><?php                 
                
                
                $var_listado = "itemRelaciones";
                $var_listado_accion = "listRelaciones";
                
                $urlArgumentos = "urlModulo=../control/contenido/categorias_accion_relaciones.php&tipoList=".$var_listado_accion."&id_grupo=".$id_grupo."&id_traduccion=".$id_traduccion."&id_cat=".$id_cat;
                listadoAJAX($var_listado, $urlArgumentos);
                
                
                
                ?></td>
      </tr>
      <tr>
        <td>&nbsp;</td>
      </tr>
    </table></form>
        </div><?php 

        }
        if(isset($modulos["CONTENIDO"]['grupo'][$id_tipo]['banners']) && $modulos["CONTENIDO"]['grupo'][$id_tipo]['banners']){

?><script language="javascript">
        <!--
        function enviarBanner(){
                                                        
                if(document.getElementById('publicar_bb')){
                        document.getElementById('publicar_bb').style.display = 'none';
                }
                if(document.getElementById('borrador_bb')){
                        document.getElementById('borrador_bb').style.display = 'none';
                }                
                if(document.getElementById('cancelar_b')){
                        document.getElementById('cancelar_b').style.display = 'none';
                }
                
                if(document.getElementById('enviadoDatosF<?php echo $i ?>')){document.getElementById('enviadoDatosF<?php echo $i ?>').style.display = 'inline';}
                
                document.getElementById('form_banners').submit();
                return true;
        
        }
        -->
        </script><div id="banners" <?php if(isset($_GET['solapa']) && $_GET['solapa'] == "banners"){echo "class=\"solapaVisible\"";}else{echo "class=\"solapaOculta\"";} ?>>
        <form name="form_banners" id="form_banners" method="post" action="<?php echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data" style="margin:0">
        <table width="97%"  border="0" cellspacing="0" cellpadding="0">
    <tr>
    <td><img src="../control_images/spacer.gif" width="100" height="7"></td>
    </tr>
        <tr>
    <td class="subtitulo"><?php if(!empty($_POST['id_banner'])){echo fra_editar_banner;}else{if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E")){echo fra_nuevo_banner;};} ?></td>
    </tr>
        <?php
        if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") || !empty($_POST['id_banner'])){
        ?>
        <tr>
      <td align="center"><table width="95%"  border="0" cellspacing="2" cellpadding="0">
        <tr>
            <td width="15%" align="right"><img src="../control_images/spacer.gif" width="10" height="3"></td>
            <td width="85%"><img src="../control_images/spacer.gif" width="10" height="3"></td>
          </tr>
                <tr>
          <td align="right" class="status"><?php echo tex_nombre ?>: </td>
          <td><input name="nombre_b" id="<?php echo tex_nombre ?>" type="text" class="box" value="<?php if(!empty($_POST['nombre_b'])){echo $_POST['nombre_b'];} ?>" size="30"></td>
        </tr>
        <tr>
          <td align="right" class="status">http:// </td>
          <td><input name="link_b" id="<?php echo tex_url ?>" type="text" class="box" value="<?php if(!empty($_POST['link_b'])){echo $_POST['link_b'];} ?>" size="35"></td>
        </tr>
        <tr>
          <td align="right" class="status"><?php echo tex_target; ?>: </td>
          <td><select name="target_b" class="box" id="<?php echo tex_target; ?>">
                  <option value="" <?php if(empty($_POST['target_b'])){echo "selected";} ?>><?php echo tex_target_ninguno; ?></option>
            <option value="_self" <?php if(isset($_POST['target_b']) && $_POST['target_b'] == "_self"){echo "selected";} ?>><?php echo tex_target_ventanaactual; ?></option>
                  <option value="_blank" <?php if(isset($_POST['target_b']) && $_POST['target_b'] == "_blank"){echo "selected";} ?>><?php echo tex_target_ventananueva; ?></option>
          </select></td>
        </tr>
        <tr>
          <td align="right" class="status"><?php echo tex_tamano ?>:</td>
          <td><select name="formato_b" class="box" id="formato_b">
            <?php
                        
                        if(isset($modulos["CONTENIDO"]['grupo'][$id_tipo]['banners'])){
                        
                        /*
                        $query_formatoBanner = "";
                        $query_formatoBanner .= "(";
                        while (list ($claveb, $valb) = each ($modulos["CONTENIDO"]['grupo'][$id_tipo]['banners'])) {
                        $varFormato = split("x", $claveb);
                        $varFormatoCompuesta = $varFormato[0] . " x " . $varFormato[1] . " px.";
                        
                        $nex = ($query_formatoBanner != "(") ? " || " : "";
                        $query_formatoBanner .= $nex . "formato = '" . $varFormatoCompuesta . "'";
                        */
                        
                        $query_formatoBanner = "";
                        $query_formatoBanner .= "(";
                        while (list ($claveb, $valb) = each ($modulos["CONTENIDO"]['grupo'][$id_tipo]['banners'])) {
                        $varFormatoCompuesta = $claveb;
                        
                        $nex = ($query_formatoBanner != "(") ? " || " : "";
                        $query_formatoBanner .= $nex . "formato = '" . $varFormatoCompuesta . "'";
                        
                        /*
                        ?>
                        <option value="<?php echo $varFormatoCompuesta; ?>" <?php if(!empty($_POST['formato_b']) && $_POST['formato_b'] == $varFormatoCompuesta){echo "selected";} ?>><?php echo $varFormatoCompuesta; ?></option>
                        <?php
                        */
                        ?>
                        <option value="<?php echo $varFormatoCompuesta; ?>" <?php if(isset($_POST['formato_b']) && $_POST['formato_b'] == $varFormatoCompuesta){echo "selected";} ?>><?php echo $valb; ?></option>
                        <?php
                        
                        }
                        
                        $query_formatoBanner .= ")";
                        }
                        ?>
          </select></td>
        </tr>
        <tr>
          <td align="right" class="status"><?php echo tex_archivo ?>: </td>
          <td><?php 
                  
                  if(!empty($_POST['id_banner']) && !empty($_POST['archivo_b'])){

                        echo " <a href=\"Javascript: " . detalle_imagen("../contenido/banners/" . $_POST['archivo_b']) . "\" class=\"menu\" title=\"" . tex_ver . "\"><b>" . $_POST['archivo_b'] . "</b></a>";
                        
                        if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E")){
                        ?>
                    <img src="../control_images/div_vert.gif" width="2" height="17" hspace="5" align="absmiddle"><a href="JavaScript: rusure('<?php echo msg_rusure_archivo ?>','<?php echo $_POST['archivo_b'] ?>','<?php echo $_SERVER['PHP_SELF'] . "?accion=borrarimgBanner&id_banner=" . $_POST['id_banner'] ?>')" class="accion"><img src="../control_images/icon_eliminar.gif" alt="<?php echo fra_eliminar ?>" border="0" align="absmiddle"></a>
            <?php
                        }
                        }else{
                        
                  ?><input name="archivo_b" type="file" class="box" id="archivo_b"> <span class="error">*</span><?php 
                  
                  }
                  
                  ?></td>
        </tr>
                <?php
                if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E")){
                ?>
        <tr>
          <td colspan="2" align="right" class="status"><img src="../control_images/spacer.gif" width="100" height="7"></td>
          </tr>
        <tr>
          <td align="right" class="status">&nbsp;</td>
          <td><input name="accion_b" type="hidden" value="<?php if(!empty($_POST['id_banner'])){echo "editar_b";}else{echo "alta_b";} ?>">
                <?php
                
                if(!empty($_POST['id_banner'])){
                
                ?>
                <input name="publicar_b" id="publicar_b" type="hidden" value="false">
                <input name="borrador_b" id="borrador_b" type="hidden" value="false">
                
                <input type="button" name="publicar_bb" id="publicar_bb" value="<?php echo tex_vincular ?>" class="bot" onClick="Javascript: document.getElementById('publicar_b').value=true;return enviarBanner();">
                <input type="button" name="borrador_bb" id="borrador_bb" value="<?php echo fra_guardar_cambios ?>" class="bot" onClick="Javascript: document.getElementById('borrador_b').value=true;return enviarBanner();">
                <input type="button" id="enviadoDatosF<?php echo $i ?>" name="enviadoDatosF<?php echo $i ?>" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none">
                <input type="button" name="cancelar_b" id="cancelar_b" value="<?php echo tex_cancelar ?>" class="bot" onClick="javascript: window.location='<?php echo $_SERVER['PHP_SELF'] . "?solapa=banners" ?>'">
                <input name="id_banner" type="hidden" value="<?php echo $_POST['id_banner'] ?>">
                <?php
                
                }else{
                
                ?>
                <input name="publicar_b" id="publicar_b" type="hidden" value="false">
                <input name="borrador_b" id="borrador_b" type="hidden" value="false">
                
                <input type="button" name="publicar_bb" id="publicar_bb" value="<?php echo tex_publicar ?>" class="bot" onClick="Javascript: document.getElementById('publicar_b').value=true;return enviarBanner();">
                <input type="button" name="borrador_bb" id="borrador_bb" value="<?php echo fra_guardar_en_borrador ?>" class="bot" onClick="Javascript: document.getElementById('borrador_b').value=true;return enviarBanner();">
                <input type="button" id="enviadoDatosF<?php echo $i ?>" name="enviadoDatosF<?php echo $i ?>" value="<?php echo fra_guardando_datos ?>" class="bot" style="display:none">
                <?php
                
                }
                
                ?></td>
        </tr>
                <?php
                } // fin si tiene permisos editar
                ?>
        <tr>
          <td align="right" class="status">&nbsp;</td>
          <td>&nbsp;</td>
        </tr>
      </table></td>
    </tr>
        <?php
        } // fin si tiene permisos editar o esta viendo
        ?>
  <tr>
    <td><?php
                
                $var_listado = "itemBannerActual";
                $var_listado_accion = "listBannersActual";
                
                $urlArgumentos = "urlModulo=../control/contenido/categorias_accion_banners.php&tipoList=".$var_listado_accion."&id_grupo=".$id_grupo."&id_tipo=".$id_tipo."&id_traduccion=".$id_traduccion."&id_cat=".$id_cat;
                listadoAJAX($var_listado, $urlArgumentos);
                
                
                ?></td>
    </tr>
  <tr>
    <td>&nbsp;</td>
    </tr>
  <tr>
    <td><?php
                
                $var_listado = "itemBanner";
                $var_listado_accion = "listBanners";
                
                $urlArgumentos = "urlModulo=../control/contenido/categorias_accion_banners.php&tipoList=".$var_listado_accion."&id_grupo=".$id_grupo."&id_tipo=".$id_tipo."&id_traduccion=".$id_traduccion."&id_cat=".$id_cat."&query_formatoBanner=".$query_formatoBanner;
                listadoAJAX($var_listado, $urlArgumentos);
                
                ?></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table></form></div><?php }
        //reset($modulos);
        if(isset($tempModulos2) && is_array($tempModulos2)){
        while (list ($i, $vals) = each ($tempModulos2)) {
        $tipoObj = $i;
                
                if(empty($objetos[$i]['noAsignable'])){
                
                if(!empty($tempModulos2[$i]) && (tienePermisos("CONTENIDO", "objetos", $i, "V") || tienePermisos("CONTENIDO", "objetos", $i, "E"))){
        ?><div id="<?php echo $objetos[$i]['solapa'] ?>" <?php if(isset($_GET['solapa']) && $_GET['solapa'] == $objetos[$i]['solapa']){echo "class=\"solapaVisible\"";}else{echo "class=\"solapaOculta\"";} ?>>
        <form name="form_<?php echo $i ?>" id="form_<?php echo $i ?>" method="post" action="<?php echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data" style="margin:0">
        <table width="97%"  border="0" cellspacing="0" cellpadding="0">
          <?php
          if(tienePermisos("CONTENIDO", "objetos", $i, "C")){
          ?>
          <tr>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td><input type="button" name="Button" value="<?php echo $objetos[$i]['textoNuevo'] ?>" onClick="javascript: window.location='contenido.php?modAccion=CTDO_OBJETOS_ALTA&tipoObj=<?php echo $tipoObj ?>'" class="bot"></td>
            </tr>
                <?php
                } // fin si tiene permisos crear
                ?>
          <tr>
            <td>&nbsp;</td>
            </tr>
          <tr>
            <td><input name="dummy_envio" type="text" id="dummy_envio" style="visibility:hidden" value="false" size="2"><?php 
                

                $var_listado = "item" . $objetos[$i]['solapa'];
                $var_listado_accion = "listObj";
                
                $urlArgumentos = "urlModulo=../control/contenido/categorias_accion_contenido.php&tipoList=".$var_listado_accion."&id_grupo=".$id_grupo."&id_traduccion=".$id_traduccion."&i=".$i."&tipoObj=".$tipoObj."&id_cat=".$id_cat;
                listadoAJAX($var_listado, $urlArgumentos);

                
                ?></td>
            </tr>
          <tr>
            <td>&nbsp;</td>
            </tr>
        </table>
        </form>
        </div>
        <?php }
        } // fin for each
        }
        } // fin si tempModulos2 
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
