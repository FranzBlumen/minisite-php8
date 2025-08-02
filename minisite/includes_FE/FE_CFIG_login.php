<?

function FE_newsletter(){
	/*
	global $conn;
	
	if(isset($_GET['accion']) && $_GET['accion'] == "newsletter"){
		
		$emailRepetido = false;
		$emailCheck = addslashes($_POST['email']);
		$emailRepetido = chequearEmailUsado($emailCheck, 0);
		if(!$emailRepetido){ /// si el email no esta repetido
		
			$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = -1");
			$array_add = array();
				$array_add["email"] = trim($_POST['email']);
				$array_add["idioma"] = (!empty($_SESSION['sess_idioma'])) ? $_SESSION['sess_idioma'] : 1;
				$array_add["fecha_alta"] = date("Y-m-d");
				$array_add["activa"] = 1;
				$array_add["level"] = "news";
			$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
			$conn->Execute($insertSQL);
			$rs->Close();
		
		}
		
		$mensaje = str_replace("<br />", " ", FE_fra_newsletter_ok);
		$mensaje = str_replace("<strong>", "", $mensaje);
		$mensaje = str_replace("</strong>", "", $mensaje);
		// registrar email de usuario y mostrar mensaje de ok
		?><script type="text/javascript" language="javascript1.2">
		<!--
		alert('<?php echo $mensaje ?>');
		-->
		</script><div style="background-color:#EEEEEE;margin-bottom:2px;padding:8px;" class="parrafo_obj"><?php echo FE_tex_newsletter; ?> <?php echo FE_fra_newsletter_ok; ?></div><?php
		
	}else{



	//////////////////////////////////////////////////////
	//////////////////////////////////////////////////////
	if(!empty($_SERVER['QUERY_STRING'])){
		$QUERY_STRING_ACTUAL = $_SERVER['PHP_SELF'] . urlConcat($_SERVER['PHP_SELF']) . str_replace("&", "&amp;", $_SERVER['QUERY_STRING']);
	}else{
		$QUERY_STRING_ACTUAL = $_SERVER['PHP_SELF'];
	}
	$skin["urlLogin"]			=	$QUERY_STRING_ACTUAL . urlConcat($QUERY_STRING_ACTUAL) . "accion=newsletter";
	
	
	
	?><form name="formn" method="post" action="<? echo $skin["urlLogin"] ?>" style="margin:0px" onsubmit="FE_validateForm('email','','RisEmail');return document.returnValue"><table width="90%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="center" valign="middle" class="etiquetas"><?php echo FE_tex_newsletter; ?>: </td>
    <td align="center" valign="middle"><input name="email" type="text" class="box" id="email" value="" /></td>
	<td align="center" valign="middle"><input name="registrar" type="image" class="bot" id="registrar" onclick="FE_validateForm('email','','RisEmail');return document.returnValue" value="<?php echo FE_tex_suscribir ?>" src="../images/b_newsletter_es.gif" /></td>
  </tr>
</table></form><?php
	
	
	
	}
	
	*/
}



function FE_login_mini($tipoUser = 0)
{
	
	//////////////////////////////////////////////////////
	//////////////////////////////////////////////////////
	if(!empty($_GET['url'])){
		$skin["urlLogin"]			=	"login.php?url=" . $_GET['url'];
	}else{
		$skin["urlLogin"]			=	"login.php";
	}
	
	$skin["align"]				=	"left";	//left, right, center. alineacion de las etiquetas
	$skin["estiloTexto"]		=	"etiquetas";	//estilo de las etiquetas
	$skin["estiloTitulo"]		=	"subtitulo";	//estilo de los subtitulos
	$skin["estiloCampo"]		=	"box";		//estilo de los campos de formulario
	$skin["estiloBoton"]		=	"bot";		//estilo de los botones
	//////////////////////////////////////////////////////
	//////////////////////////////////////////////////////
	
	if(empty($_SESSION['sess_id_usuario_FE'])){
	
	
	?><form name="form4" method="post" action="<? echo $skin["urlLogin"] . "?accion=login" ?>" style="margin:15px" onsubmit="FE_validateForm('user','','R','pass','','R');return document.returnValue">
        <table width="100%"  border="0" align="center" cellpadding="0" cellspacing="5">
          <tr>
            <td class="<?php echo $skin["estiloTexto"] ?>"><?php echo "Log In" ?></td>            
          </tr>
		  <tr>
            <td align="<?php echo $skin['align'] ?>" class="<?php echo $skin['estiloTexto'] ?>"><? echo tex_usuario ?>: </td>
            </tr>
            <tr>
            <td>
              <input name="user" type="text" class="<?php echo $skin['estiloCampo'] ?>" id="<? echo str_replace(" ", "_", tex_usuario) ?>" value="<? if(!empty($_POST['user'])){echo $_POST['user'];} ?>" size="37" />            </td>
          </tr>
          <tr>
            <td align="<?php echo $skin['align'] ?>" class="<?php echo $skin['estiloTexto'] ?>"><? echo tex_contrasenia ?>: </td>
          </tr>
            <tr>
            <td><input name="pass" type="password" class="<?php echo $skin['estiloCampo'] ?>" id="<? echo str_replace(" ", "_", tex_contrasenia) ?>" size="37" />            </td>
          </tr>
          <tr>
            <td>
              <input name="login" type="image" class="<?php echo $skin['estiloBoton'] ?>" id="login" onclick="FE_validateForm('user','','R','pass','','R');return document.returnValue" value="<?php echo clientes_tex_login ?>" src="../images/bot_entrar.jpg" />
			  <input name="tipoUser" type="hidden" id="tipoUser" value="<?php echo $tipoUser ?>" />
			  <script> document.form4.user.focus() </script>            
              &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="<? echo $skin["urlLogin"] ?>"><img src="../images/bot_registrate.jpg" width="68" height="22" border="0"></a></td>
          </tr>
          <tr>
            <td><a href="login.php?accion=login" class="<?php echo $skin['estiloTexto'] ?>"><?php echo clientes_fra_olvido_pass ?></a></td>
          </tr>
        </table>
      </form><?php
	
	}else{
	
	?><table width="100%"  border="0" cellspacing="10" cellpadding="0">
        <tr>
          <td class="<?php echo $skin["estiloTexto"] ?>">Hola, <a href="<?php echo $skin["urlLogin"] ."?accion=editar"; ?>" class="<?php echo $skin["estiloTexto"] ?>"><?php if(!empty($_SESSION['sess_nombre_usuario_FE'])){echo $_SESSION['sess_nombre_usuario_FE'];}else{echo tex_usuario;} ?></a> | <a href="panel.php" class="<?php echo $skin["estiloTexto"] ?>">Tu panel</a> | <a href="<? echo $skin["urlLogin"] . "?accion=logout" ?>" class="<?php echo $skin["estiloTexto"] ?>">Salir</a></td>
        </tr>        
      </table><?php
	  
	  }
	
	
}

function FE_login($tipoUser = 0)
{
	global $conn, $clientes;
	
	
		$skin["align"]				=	"right";	//left, right, center. alineacion de las etiquetas
		$skin["estiloTexto"]		=	"etiquetas";	//estilo de las etiquetas
		$skin["estiloTitulo"]		=	"titulo";	//estilo de los subtitulos
		$skin["estiloCampo"]		=	"box";		//estilo de los campos de formulario
		$skin["estiloBoton"]		=	"bot2";		//estilo de los botones

	
	if(isset($_GET['accion']) && $_GET['accion'] == "login"){

?>
<table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="46%" height="30" class="<?php echo $skin["estiloTitulo"] ?>" style="border-bottom:#CCCCCC dashed 1px;"><?php echo clientes_tex_login ?></td>
    <td width="54%" class="<?php echo $skin["estiloTitulo"] ?>" style="border-bottom:#CCCCCC dashed 1px;"><?php echo clientes_fra_olvido_pass ?></td>
  </tr>
  <tr>
    <td class="error"><?php if(!empty($_GET['msglogin'])){echo urldecode($_GET['msglogin']);}; ?>&nbsp;</td>
    <td width="54%" class="error"><?php if(!empty($_GET['msgolvido'])){echo urldecode($_GET['msgolvido']);}; ?>&nbsp;</td>
  </tr>
  <tr>
    <td align="center" valign="top">
      <form name="form2" method="post" action="<? echo $_SERVER['PHP_SELF'] ?>?accion=login" style="margin:0px" onsubmit="FE_validateForm('user','','R','pass','','R');return document.returnValue">
        <table width="95%"  border="0" cellspacing="2" cellpadding="0">
          <tr>
            <td width="34%" align="<?php echo $skin['align'] ?>" class="<?php echo $skin['estiloTexto'] ?>"><? echo tex_usuario ?>: </td>
            <td width="66%" align="left">
              <input name="user" type="text" class="<?php echo $skin['estiloCampo'] ?>" id="<? echo str_replace(" ", "_", tex_usuario) ?>" value="<? if(!empty($_POST['user'])){echo $_POST['user'];} ?>" size="20" tabindex="4" />
            </td>
          </tr>
          <tr>
            <td align="<?php echo $skin['align'] ?>" class="<?php echo $skin['estiloTexto'] ?>"><? echo tex_contrasenia ?>: </td>
            <td align="left"><input name="pass" type="password" class="<?php echo $skin['estiloCampo'] ?>" id="<? echo str_replace(" ", "_", tex_contrasenia) ?>" size="20" tabindex="4" />
            </td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td align="left">
              <input name="login" type="submit" class="<?php echo $skin['estiloBoton'] ?>_ampliado" id="login" value="<?php echo clientes_tex_login ?>" onclick="FE_validateForm('user','','R','pass','','R');return document.returnValue" />
              <?php
			  
			  if(!empty($_GET['url']) || !empty($_POST['url'])){
			  
			  ?><input name="url" type="hidden" id="url" value="<?php if(!empty($_GET['url'])){echo $_GET['url'];}else{echo $_POST['url'];} ?>" /><?php
			  
			  }
			  
			  ?><input name="tipoUser" type="hidden" id="tipoUser" value="<?php echo $tipoUser ?>" />
			  <script> document.form2.user.focus() </script>
            </td>
          </tr>
          <tr>
            <td><img src="../images/spacer.gif" width="10" height="1" alt="" /></td>
            <td align="left"><img src="../images/spacer.gif" width="10" height="1" alt="" /></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td align="left"><?php
			
			if(!empty($_POST['url'])){
				$urlGo = $_SERVER['PHP_SELF'] . "?url=".$_POST['url'];
			}else if(!empty($_GET['url'])){
				$urlGo = $_SERVER['PHP_SELF'] . "?url=".$_GET['url'];
			}else{
				$urlGo = $_SERVER['PHP_SELF'];
			}
			
			?>
              <input type="button" name="Button" value="<?php echo clientes_fra_nuevo_cliente ?>" class="<?php echo $skin['estiloBoton'] ?>_ampliado" onclick="javascript: window.location='<? echo $urlGo ?>'" />
            </td>
          </tr>
        </table>
      </form>
    </td>
    <td align="center" valign="top">
      <?php
			
			if(!empty($_POST['url'])){
				$urlGoOlvido = $_SERVER['PHP_SELF'] . "?accion=login&url=" . $_POST['url'];
			}else if(!empty($_GET['url'])){
				$urlGoOlvido = $_SERVER['PHP_SELF'] . "?accion=login&url=" . $_GET['url'];
			}else{
				$urlGoOlvido = $_SERVER['PHP_SELF'] . "?accion=login";
			}
			
	?>
      <form name="form3" method="post" action="<? echo $urlGoOlvido ?>" style="margin:0px" onsubmit="FE_validateForm('email','','RisEmail');return document.returnValue">
        <table width="95%"  border="0" cellspacing="2" cellpadding="0">
          <tr>
            <td width="23%" align="<?php echo $skin['align'] ?>" class="<?php echo $skin['estiloTexto'] ?>"><? echo tex_email ?>: </td>
            <td width="77%" align="left">
              <input name="email" type="text" class="<?php echo $skin['estiloCampo'] ?>" id="<? echo str_replace(" ", "_", tex_email) ?>" value="<? if(!empty($_POST['email'])){echo $_POST['email'];} ?>" size="50" tabindex="4" />
            </td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td align="left">
              <input name="recordar" type="submit" class="<?php echo $skin['estiloBoton'] ?>" id="recordar" value="<?php echo tex_enviar ?>" onclick="FE_validateForm('email','','RisEmail');return document.returnValue" />
              <?php
			  
			  if(!empty($_GET['url']) || !empty($_POST['url'])){
			  
			  ?>
              <input name="url" type="hidden" id="url" value="<?php if(!empty($_GET['url'])){echo $_GET['url'];}else{echo $_POST['url'];} ?>" />
			  
              <?php
			  
			  }
			  
			  ?><input name="tipoUser" type="hidden" id="tipoUser" value="<?php echo $tipoUser ?>" />
            </td>
          </tr>
        </table>
      </form>
    </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
<?php	
	
	}else{
	//if(isset($_GET['accion']) && ($_GET['accion'] == "alta" || ($_GET['accion'] == "editar" && !empty($_SESSION['sess_id_usuario_FE'])))){
	
	
	$javaValidar = "'email','','RisEmail'";
	if(!empty($clientes[$tipoUser]['password'])){
		$javaValidar .= ",'user','','R','pass','','isEqual rpass'";
		if(empty($_POST['id_usuario'])){
			$javaValidar .= ",'pass','','R'";
		}
	}
	  if(isset($clientes[$tipoUser]['fichas'][0])){
	  	for($j = 0; $j < count($clientes[$tipoUser]['fichas'][0]['campos']); $j++){
			$validarQue = "";
			if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$j]['esRequerido'])){
				$validarQue .= "R";
			}
			if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$j]['esEmail'])){
				$validarQue .= "isEmail";
			}
			if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$j]['esNumero'])){
				$validarQue .= "isNaN";
			}
			if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$j]['esFecha'])){
				$validarQue .= "isDate";
			}
			if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$j]['esNumeroEntre'])){
				$validarQue .= "inRange " . $clientes[$tipoUser]['fichas'][0]['campos'][$j]['esNumeroEntre'];
			}
			
			if(!empty($validarQue)){
			if(!empty($javaValidar)){
				$javaValidar .= ",";
			}
			$javaValidar .= "'campo_0_" . $j . "','','" . $validarQue . "'";
			}
		}
	  }
	
?>
<table width="100%"  border="0" cellspacing="0" cellpadding="10">
  <tr>
    <td><form name="form1" method="post" action="<? echo $_SERVER['PHP_SELF'] ?>" enctype="multipart/form-data" onsubmit="FE_validateForm(<?php echo $javaValidar ?>);return document.returnValue" style="margin:0px">
	  <table width="98%"  border="0" cellspacing="2" cellpadding="0">
        <tr>
          <td height="30" colspan="2" align="left" class="<?php echo $skin["estiloTitulo"] ?>"><? if(!empty($_POST['id_usuario'])){echo clientes_fra_modificacion_datos;}else{echo clientes_fra_registro_cliente;} ?></td>
          </tr>
        <?php
		if(!empty($_GET['msg'])){
		?>
		<tr>
          <td colspan="2" align="left" class="error"><?php echo urldecode($_GET['msg']); ?></td>
        </tr>
		<?php
		}
		if(!empty($_GET['msgx'])){
		?>
		<tr>
          <td colspan="2" align="left" class="error"><?php echo urldecode($_GET['msgx']); ?></td>
        </tr>
		<?php
		}
		?>
		  <tr valign="top">
          <td align="<?php echo $skin['align'] ?>" class="<?php echo $skin['estiloTexto'] ?>"><? echo tex_email ?>: </td>
          <td nowrap="nowrap" class="error">
            <input name="email" type="text" class="<?php echo $skin['estiloCampo'] ?>" id="<? echo str_replace(" ", "_", tex_email) ?>" value="<? if(!empty($_POST['email'])){echo $_POST['email'];} ?>" size="25" tabindex="3" />
            *          </td>
          </tr>
		  <?php
		  if(!empty($clientes[$tipoUser]['password'])){
		  ?>
		  <tr>
		  <td width="24%" align="<?php echo $skin['align'] ?>" class="<?php echo $skin['estiloTexto'] ?>"><? echo tex_usuario ?>: </td>
          <td width="76%" nowrap="nowrap" class="error">
            <input name="user" type="text" class="<?php echo $skin['estiloCampo'] ?>" id="<? echo str_replace(" ", "_", tex_usuario) ?>" value="<? if(!empty($_POST['user'])){echo $_POST['user'];} ?>" size="20" tabindex="4" />
      * </td>
        </tr>
        <tr>
		  <td align="<?php echo $skin['align'] ?>" class="<?php echo $skin['estiloTexto'] ?>"><? echo str_replace(" ", "_", tex_contrasenia) ?>: </td>
          <td nowrap="nowrap" class="error">
            <input name="pass" type="password" class="<?php echo $skin['estiloCampo'] ?>" id="<? echo str_replace(" ", "_", tex_contrasenia) ?>" size="20" tabindex="5" />
      * </td>
        </tr>
		  <tr>
		  <td align="<?php echo $skin['align'] ?>" class="<?php echo $skin['estiloTexto'] ?>"><? echo fra_retipearContrasenia ?>: </td>
          <td nowrap="nowrap" class="error">
            <input name="rpass" type="password" class="<?php echo $skin['estiloCampo'] ?>" id="r<? echo str_replace(" ", "_", tex_contrasenia) ?>" size="20" tabindex="5" />
      * </td>
        </tr>
		  <?php
		  }
		  ?>
		  <tr>
		  <td>&nbsp;</td>
          <td class="error">
            <input name="level" type="hidden" value="<? if(!empty($_POST['level'])){echo $_POST['level'];}else{echo "customer";} ?>" />
      &nbsp; </td>
        </tr>
        <tr>
          <td colspan="3" align="right" class="<?php echo $skin['estiloTexto'] ?>">
            <table width="100%"  border="0" cellspacing="2" cellpadding="0">
              <?php
	if(isset($clientes[$tipoUser]['fichas'][0])){
	?>
              <tr>
                <td height="30" colspan="2" align="left"><hr style="color:#63616B; height:1px; margin:0px; padding:0px;"/></td>
              </tr>
              <tr>
                <td height="30" colspan="2" align="left" class="<?php echo $skin["estiloTitulo"] ?>"><?php echo clientes_fra_datos_personales ?></td>
                </tr>
              <?php
	for($i = 0; $i < count($clientes[$tipoUser]['fichas'][0]['campos']); $i++){
	
	$tagID = str_replace(" ", "_", $clientes[$tipoUser]['fichas'][0]['campos'][$i]['nombre']);
	?>
              <tr>
                <td align="<?php echo $skin['align'] ?>" valign="top" class="<?php echo $skin['estiloTexto'] ?>">&nbsp;</td>
                <td align="left" valign="top" class="parrafo_obj">&nbsp;</td>
              </tr>
              <tr>
                <td width="24%" align="<?php echo $skin['align'] ?>" valign="top" class="<?php echo $skin['estiloTexto'] ?>">
                  <?php  if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$i]['nombre']) && $clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] != "hidden"){
				  				/* HARD CODED */
								$tmp_hardcoded=$clientes[$tipoUser]['fichas'][0]['campos'][$i]['nombre'].":";
								$tmp_hardcoded= str_replace('&iquest;C&oacute;mo puedes ayudar?:','',$tmp_hardcoded);
								echo $tmp_hardcoded;
								/* END HARD CODED */
						} 
					?>
               </td>
                <td width="76%" align="left" valign="top" class="parrafo_obj">
                  <?
		if($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "hidden"){
		?>
				<input name="campo_0_<? echo $i ?>" id="<? echo $tagID; ?>" type="hidden" value="<? if(isset($_POST['campo_0_' . $i])){echo $_POST['campo_0_' . $i];} ?>">
		<?
		}if($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "text"){
		?>
                  <input name="campo_0_<? echo $i ?>" type="text" class="<?php echo $skin['estiloCampo'] ?>" id="<? echo $tagID; ?>" value="<? if(isset($_POST['campo_0_' . $i])){echo $_POST['campo_0_' . $i];} ?>" size="30" maxlength="250" tabindex="6" />
                  <?
		}else if($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "longText"){
		?>
                  <textarea name="campo_0_<? echo $i ?>" rows="4" class="<?php echo $skin['estiloCampo'] ?>" id="<? echo $tagID; ?>" style="width:80%;padding:5px 5px 5px 5px" cols="0" tabindex="6"><? if(!empty($_POST['campo_0_' . $i])){echo $_POST['campo_0_' . $i];} ?></textarea>
                  <?
		}else if($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "editorLongText"){
		echo "&nbsp;</td></tr><tr><td colspan=\"2\" class=\"menu\">";
		
		$args['contenido'] = isset($_POST['campo_0_' . $i])?$_POST['campo_0_' . $i]:'';
		$args['nombreCampo'] = 'campo_0_' . $i;
		$args['idioma'] = prefijoLen;
		$args['estiloEditor'] = $estiloEditorDefault;
		$args['tipoEditor'] = 'full';
		$args['altura'] = 200;
		$funciones = new funciones();
		$funciones->init_editor($args);
		
		
		}else if($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "image" || $clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "file"){
		
		
		
		if(isset($_POST['campo_0_' . $i]) && !empty($_POST['campo_0_' . $i])){
		
		$datoImageFile = $_POST['campo_0_' . $i];
		$dir = "../contenido/clientes/";
		if($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "image"){
			$funcionBorrarFile = "borrarimage";
		}else{
			$funcionBorrarFile = "borrarfile";
		}
		$iconoBorrar = "<img src=\"../control_images/div_vert.gif\" width=\"2\" height=\"17\" hspace=\"5\" align=\"middle\" /><a href=\"JavaScript: FE_rusure('" . msg_rusure_archivo . "','" . $datoImageFile . "','" . $_SERVER['PHP_SELF'] . "?accion=" . $funcionBorrarFile . "&id_item=" . $_POST['id_usuario'] . "&id_campo=" . $i . "')\" class=\"accion\"><img src=\"../control_images/icon_eliminar.gif\" alt=\"" . fra_eliminar . "\" border=\"0\" align=\"middle\" /></a>";
		
		if($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "image"){
			echo " <a href=\"Javascript: " . detalle_imagen($dir . $datoImageFile) . "\" class=\"" . $skin["estiloTexto"] . "\" title=\"" . tex_ver . "\"><b>" . $datoImageFile . "</b></a>";
			echo $iconoBorrar;
			echo "<input name=\"campo_0_" . $i . "\" type=\"hidden\" id=\"campo_0_" . $i . "\" value=\"" . $datoImageFile . "\" />";
		}else{
			echo " <b>" . $datoImageFile . "</b>";
			echo $iconoBorrar;
			echo "<input name=\"campo_0_" . $i . "\" type=\"hidden\" id=\"campo_0_" . $i . "\" value=\"" . $datoImageFile . "\" />";
		}
		
		}else{

		?>
                  <input name="campo_0_<? echo $i ?>" type="file" value="<? if(isset($_FILES['campo_0_' . $i]['name'])){echo $_FILES['campo_0_' . $i]['name'];} ?>" class="<?php echo $skin['estiloCampo'] ?>" id="<? echo $tagID; ?>" tabindex="6" />
                  <?
		
		}
		
		}else if($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "date"){
		?>
                  <script language="javascript" type="text/javascript">
		addCalendar("calendar_0_<? echo $i ?>", "<? echo $clientes[$tipoUser]['fichas'][0]['campos'][$i]['nombre']; ?>", "campo_0_<? echo $i ?>", "form1");
		setColor("#71A4D7", "#E6E0CA", "#ECE9D8", "#F9F8F2", "#23507C", "#E6E0CA", "#ffffff");
		setFontColor("#F9F8F2", "#000000", "#333333", "#ffffff", "#23507C");
		</script>
                  <input name="campo_0_<? echo $i ?>" onclick="Javascript: showCal('calendar_0_<? echo $i ?>')" type="text" value="<? if(isset($_POST['campo_0_' . $i])){echo $_POST['campo_0_' . $i];} ?>" class="<?php echo $skin['estiloCampo'] ?>" id="<? echo $tagID; ?>" size="15" maxlength="10" tabindex="6" />
                  <a href="Javascript: showCal('calendar_0_<? echo $i ?>')"><img src="../control/contenido/images/icon_cal_fe.gif" border="0" align="middle" /></a>
                  <? //echo formatoFechaEj ?>
                  <?
		}else if($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "int"){
		?>
                  <input name="campo_0_<? echo $i ?>" type="text" value="<? if(isset($_POST['campo_0_' . $i])){echo $_POST['campo_0_' . $i];} ?>" class="<?php echo $skin['estiloCampo'] ?>" id="<? echo $tagID; ?>" size="15" maxlength="150" tabindex="6" />
                  <?
		}else if($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "currency"){
		?>
                  <input name="campo_0_<? echo $i ?>" type="text" value="<? if(isset($_POST['campo_0_' . $i])){echo $_POST['campo_0_' . $i];} ?>" class="<?php echo $skin['estiloCampo'] ?>" id="<? echo $tagID; ?>" size="15" maxlength="150" tabindex="6" />
                  <?
		}else if($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "menuSelect" && isset($clientes[$tipoUser]['fichas'][0]['campos'][$i]['origen']) && is_array($clientes[$tipoUser]['fichas'][0]['campos'][$i]['origen'])){
		?>
                  <select name="campo_0_<? echo $i ?>" class="<?php echo $skin['estiloCampo'] ?>" tabindex="6">
                    <?php while(list($id, $valor) = each($clientes[$tipoUser]['fichas'][0]['campos'][$i]['origen'])){ ?>
                    <option value="<? echo $id ?>" <? if(isset($_POST['campo_0_' . $i]) && $_POST['campo_0_' . $i] == $id){echo "selected";} ?>><? echo $valor ?></option>
                    <? } ?>
                  </select>
                  <?
		}else if($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "radioButton" && isset($clientes[$tipoUser]['fichas'][0]['campos'][$i]['origen']) && is_array($clientes[$tipoUser]['fichas'][0]['campos'][$i]['origen'])){
		$control = true;
		while(list($id, $valor) = each($clientes[$tipoUser]['fichas'][0]['campos'][$i]['origen'])){
		?>
                  <input name="campo_0_<? echo $i ?>" id="<?php echo $i."_".$id ?>" type="radio" value="<?php echo $id ?>" <? if(isset($_POST['campo_0_' . $i])){if($_POST['campo_0_' . $i] == $id){echo "checked";};}else{if($control){echo "checked";}} ?> tabindex="6" />
                  <label for="<?php echo $i."_".$id ?>"><?php echo $valor ?></label>
                  <? $control = false;
		} 
		}else if($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "checkBox" && isset($clientes[$tipoUser]['fichas'][0]['campos'][$i]['origen']) && is_array($clientes[$tipoUser]['fichas'][0]['campos'][$i]['origen'])){
		?>
		<!-- **HARDCODED** --><span class="etiquetas">¿C&oacute;mo puedes ayudar?</span><!-- **END HARDCODED** -->
		<?php
		while(list($id, $valor) = each($clientes[$tipoUser]['fichas'][0]['campos'][$i]['origen'])){
		
		if(isset($_POST['campo_0_' . $i]) && is_array($_POST['campo_0_' . $i]) && in_array($id, $_POST['campo_0_' . $i])){
			$check = "checked";
		}else{
			$check = "";
		}
		
		?> <div>
		
		<table><tr>
		  <td>
		    <input name="campo_0_<? echo $i ?>[]" id="<?php echo $i."_".$id ?>" type="checkbox" value="<?php echo $id ?>" tabindex="6" <? echo $check ?> /></td>
		<td>
        <label for="<?php echo $i."_".$id ?>"><?php echo $valor ?></label></div></td></tr></table><? 
		
		} 
		} /// fin tipos de datos
		if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$i]['esRequerido'])){
		?>
                  <span class="error">*</span>
                  <? } ?>                </td>
              </tr>
              <?php
	
	} /// fin for
	} /// fin si esta seteado clientes
	?>
              <tr>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
            </table></td>
        </tr>
        <tr>
          <td align="right" class="status">
            <? if(!empty($_POST['id_usuario'])){ ?>
            <input name="id_usuario" type="hidden" value="<? echo $_POST['id_usuario'] ?>" />
            <? } ?>
            <input name="accion_u" type="hidden" value="<? if(!empty($_POST['id_usuario'])){echo "editar_u";}else{echo "alta_u";} ?>" />
			<?php
			  
			  if(!empty($_GET['url']) || !empty($_POST['url'])){
			  
			  ?><input name="url" type="hidden" id="url" value="<?php if(!empty($_GET['url'])){echo $_GET['url'];}else{echo $_POST['url'];} ?>" /><?php
			  
			  }
			  
			  ?><input name="tipoUser" type="hidden" id="tipoUser" value="<?php echo $tipoUser ?>" /></td>
          <td colspan="2" align="left">
            <input type="submit" name="publicar_usr" value="<? echo tex_guardar ?>" class="<?php echo $skin['estiloBoton'] ?>" onclick="FE_validateForm(<?php echo $javaValidar ?>);return document.returnValue" tabindex="10" />          </td>
          </tr>
        <tr>
          <td align="right" class="status">&nbsp;</td>
          <td>&nbsp;</td>
          </tr>
      </table>
    </form></td>
  </tr>
</table>
<?php

	}
	
	
	

} //fin funcion FE_login
/////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////







?>
<?php
if(isset($_GET['accion']) && ($_GET['accion'] == "borrarimage" || $_GET['accion'] == "borrarfile")){

	$id_item = (int) $_GET['id_item'];
	$id_campo = (int) $_GET['id_campo'];
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios, " . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios_traduccion.id_ficha = 0 AND " . preDB . "usuarios_traduccion.id_usuario = " . $id_item);
	$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
	$id_traduc = $rs->fields['id_traduccion'];
	
	$img_borrar = "../contenido/clientes/" . $arrDatos[$id_campo];
	@unlink($img_borrar);
	   
	$rs->Close();
	
   
   $arrDatos[$id_campo] = "";
   $arrDatos = implode("[_VSD_]",$arrDatos);
   $arrDatos = $conn->qstr($arrDatos);
   
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_traduccion = " . $id_traduc);
	$array_add = array();
		$array_add["dato"] = $arrDatos;
	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
	$conn->Execute($insertSQL);
	$rs->Close();
	
	
	if($_GET['accion'] == "borrarimage"){
		$msg = urlencode (msg_img_eliminada);
	}else{
		$msg = urlencode (msg_archivoEliminado);
	}
   	header("location:" . $_SERVER['PHP_SELF'] . "?msgx=$msg&accion=editar");
   	exit;	
}



if(isset($_GET['accion']) && $_GET['accion'] == "editar" && !empty($_SESSION['sess_id_usuario_FE'])){
	
	$id_user = $_SESSION['sess_id_usuario_FE'];
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios, " . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios_traduccion.id_usuario = " . $id_user);
	if(!$rs->RecordCount() > 0){
		$rs->Close();
		$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $id_user);
	}
	$_POST['tipoUser'] = $rs->fields['id_tipo'];
	$_POST['nombre'] = $rs->fields['nombre'];
	$_POST['apellido'] = $rs->fields['apellido'];
	$_POST['user'] = $rs->fields['user'];
	$_POST['email'] = $rs->fields['email'];
	$_POST['level'] = $rs->fields['level'];
	
	$_POST['id_usuario'] = $id_user;
	
	if(!empty($rs->fields['dato'])){
	$funciones = new funciones();
	$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
					
	for($j=0;$j<count($arrDatos);$j++){
					
		///////////////////////////////////////////////////////////////////////////////
		if(isset($clientes[$rs->fields['id_tipo']]['fichas'][0]['campos'][$j])){
			$dato = $arrDatos[$j];
			$formato = $clientes[$rs->fields['id_tipo']]['fichas'][0]['campos'][$j]['tipo'];
					
			$_POST['campo_0_' . $j] = $funciones->formatearDatoLectura($dato, $formato);
		}
		///////////////////////////////////////////////////////////////////////////////
					
	} //fin for
	
	}
	
	$rs->Close();
	
	
}


if(isset($_POST['publicar_usr']) && $_POST['publicar_usr']){
	
	$tipoUser = (int) $_POST['tipoUser'];
	
	$emailRepetido = false;
	$usuarioRepetido = false;
	$emailCheck = (!empty($_POST['email'])) ? addslashes($_POST['email']) : "";
	$userCheck = (!empty($_POST['user'])) ? addslashes($_POST['user']) : "";
	$id_usuario = !empty($_SESSION['sess_id_usuario_FE']) ? $_SESSION['sess_id_usuario_FE'] : 0;
	if(!empty($emailCheck)){
		$emailRepetido = chequearEmailUsado($emailCheck, $id_usuario, $tipoUser);
	}
	if(!empty($userCheck)){
		$usuarioRepetido = chequearUsuarioUsado($userCheck, $id_usuario, $tipoUser);
	}
	if(!$emailRepetido && !$usuarioRepetido){ /// si el email no esta repetido
	
	
	$msgError = "";
	$funciones = new funciones();
	if(isset($clientes[$tipoUser])){
	for($i = 0; $i < count($clientes[$tipoUser]['fichas'][0]['campos']); $i++){
		if($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "image" || $clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "file"){ // si es imagen
			if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$i]['esRequerido'])){ // si es requerido
				if(!isset($_FILES['campo_0_' . $i]['name']) || !$_FILES['campo_0_' . $i]['name']){ // si viene vacio
					
					$msgError = $clientes[$tipoUser]['fichas'][0]['campos'][$i]['nombre'] . ": " . msg_valid_obligatorio . " ";
					$_GET['msg'] .= urlencode ($msgError);
					
				}else{
					
					$tmp_nombreImagen = split("[.]", $_FILES['campo_0_' . $i]['name']);
					if($clientes[$tipoUser]['fichas'][0]['campos'][$i]['tipo'] == "image"){
						$Arr_ext = array(".gif", ".jpg", ".jpeg",".png", ".swf", ".fla", ".ai", ".psd", ".cdr", ".tif", ".tiff", ".wmf", ".bmp", ".tga", ".art", ".eps", ".wbmp", ".wbm", ".dib", ".rle");
					}else{
						$Arr_ext = array(".gif", ".jpg", ".jpeg",".png", ".swf", ".fla", ".ai", ".psd", ".cdr", ".tif", ".tiff", ".wmf", ".bmp", ".tga", ".art", ".eps", ".wbmp", ".wbm", ".dib", ".rle", ".html", ".htm", ".txt", ".css", ".rtf", ".xml", ".csv", ".ini", ".doc", ".dot", ".ans", ".asc", ".mcw", ".xls", ".xlt", ".ppt", ".pps", ".pot", ".mht", ".pdf", ".mp3", ".wma", ".midi", ".wav", ".snd", ".au", ".aif", ".aifc", ".aiff", ".mid", ".rmi", ".mpeg", ".asf", ".mpg", ".avi", ".wmv", ".ra", ".zip", ".tar", ".rar", ".tgz", ".arc", ".arj", ".cab", ".taz", ".z");
					}
					if(!isset($tmp_nombreImagen[1]) || !in_array("." . $tmp_nombreImagen[1], $Arr_ext)){
						$tmp_nombreImagen[1] = isset($tmp_nombreImagen[1])?$tmp_nombreImagen[1]:'';
						$msgError = $clientes[$tipoUser]['fichas'][0]['campos'][$i]['nombre'] . ": (." . $tmp_nombreImagen[1] . ") " . err_file_archivoNoPerm . " ";
						$_GET['msg'] .= urlencode ($msgError);
					}
					
				}
			}
		}
	}
	}
	
	if(empty($_GET['msg'])){
	$campoDato = "";
	$_GET['msg'] = "";
	
	if(isset($clientes[$tipoUser])){
	for($j = 0; $j < count($clientes[$tipoUser]['fichas'][0]['campos']); $j++){
			
		if(($clientes[$tipoUser]['fichas'][0]['campos'][$j]['tipo'] == "image" || $clientes[$tipoUser]['fichas'][0]['campos'][$j]['tipo'] == "file") && isset($_FILES['campo_0_' . $j]['name']) && $_FILES['campo_0_' . $j]['name']){ // si es image y no vacio
			
			
			$up_archivo = new fileupload;
			if(isset($clientes[$tipoUser]['fichas'][0]['campos'][$j]['miniatura'])){
				reset($clientes[$tipoUser]['fichas'][0]['campos'][$j]['miniatura']);
				$up_archivo->thumbs = array();
				while(list($id,$tam) = each($clientes[$tipoUser]['fichas'][0]['campos'][$j]['miniatura'])){
					$up_archivo->thumbs[] = $tam;
				}
			}
			if($clientes[$tipoUser]['fichas'][0]['campos'][$j]['tipo'] == "image"){
				$Arr_ext_accept = array(".gif", ".jpg", ".jpeg",".png", ".swf");
			}else if($clientes[$tipoUser]['fichas'][0]['campos'][$j]['tipo'] == "file"){
				$Arr_ext_accept = array(".zip", ".tar", ".rar", ".tgz", ".arc", ".arj", ".cab", ".taz", ".z",".mp3", ".wma", ".midi", ".wav", ".snd", ".au", ".aif", ".aifc", ".aiff", ".mid", ".rmi", ".mpeg", ".asf", ".mpg", ".avi", ".wmv", ".ra",".gif", ".jpg", ".jpeg",".png", ".swf", ".doc", ".dot", ".ans", ".asc", ".mcw", ".xls", ".xlt", ".ppt", ".pps", ".pot", ".mht", ".pdf", ".html", ".htm", ".txt", ".css", ".rtf", ".xml", ".csv", ".ini");
			}
			$Upload_dir = "../contenido/clientes";
			
			if($up_archivo->upload($_FILES['campo_0_' . $j], $Upload_dir, $Arr_ext_accept)){
				
				$_POST['campo_0_' . $j] = $campoImage = $nombreImagen = $up_archivo->uploaded_file_name;
				
			} else {
				$_POST['campo_0_' . $j] = NULL;
				$msgError .= "<br />" . $up_archivo->msg;
				$_GET['msg'] .= urlencode($msgError);
	    	}
			
		
		}
		
		///////////////////////////////////////////////////////////////////////////////
		if($j > 0){
			$campoDato .= "[_VSD_]";
		}
		if(isset($_POST['campo_0_' . $j])){
		$dato = $_POST['campo_0_' . $j];
		$formato = $clientes[$tipoUser]['fichas'][0]['campos'][$j]['tipo'];
				
		$campoDato .= $funciones->formatearDatoEscritura($dato, $formato);
		}
		///////////////////////////////////////////////////////////////////////////////
		
	} // fin for
	}
	
	
	
	
	////////////////////////////////////////////////////////////////////////////////////
	if(isset($_POST['accion_u']) && $_POST['accion_u'] == "alta_u"){
	
	$_SESSION['sess_tipoUser_FE'] = $tipoUser;
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = -1");
    $array_add = array();
		$array_add["id_tipo"] = $tipoUser;
		$array_add["activa"] = 1;
		if(!empty($_POST['level'])){
			$array_add["level"] = $_POST['level'];
		}
		if(!empty($_POST['pass'])){
			$array_add["pass"] = trim($_POST['pass']);
		}
		if(!empty($_POST['user'])){
			$array_add["user"] = trim($_POST['user']);
		}
		$array_add["email"] = trim($_POST['email']);
		$array_add["idioma"] = (!empty($_SESSION['sess_idioma'])) ? $_SESSION['sess_idioma'] : 1;
		$array_add["fecha_alta"] = date("Y-m-d");
		$array_add["fecha_modificacion"] = date("Y-m-d");
    $insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
	$conn->Execute($insertSQL);
	$id_user = $conn->Insert_ID();
    $rs->Close();
	
	if(!empty($id_user) && isset($campoDato) && !empty($campoDato)){

		$microtime = gettimeofday();
		$microsegundos = time() . $microtime['usec'];
		$id_multiple = $microsegundos;

		$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_multiple = -1");
		$array_add = array();
		$array_add["id_usuario"] = $id_user;
		$array_add["id_multiple"] = $id_multiple;
		$array_add["id_ficha"] = 0;
		$array_add["dato"] = $campoDato;
		$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
		$conn->Execute($insertSQL);
		$rs->Close();
	}
	
	if(!empty($_POST['email'])){
		$conn->Execute("UPDATE " . preDB . "invitacion SET invitacion_estado = 1 WHERE invitacion_email = '".trim($_POST['email'])."'");
	}
	
	if(!empty($_POST['user'])){
		$_SESSION['sess_nombre_usuario_FE'] = $_POST['user'];
	}else{
		$_SESSION['sess_nombre_usuario_FE'] = "NN";
	}
	$_SESSION['sess_id_usuario_FE'] = $id_user;


			
			/////////////// Contenido del mail //////////////////////
			include("../includes_FE/FE_mail_user_alta.php");
			/////////////////////////////////////////////////////////
			/////////////////////////////////////////////////////////
			/////////////////////////////////////////////////////////
			
			//$rssys = $conn->Execute("SELECT * FROM " . preDB . "system WHERE 1");
			
			$mail = new phpmailer();
			$mail->From = emailSistema;
			$mail->FromName = tit_pagina; //ucfirst(strtolower($datos['nombre']));
			
			$mail->AddAddress(strtolower($_POST['email']));
			$mail->AddBCC(emailSistema);

			$mail->Username = userEmailSistema;
			$mail->Password = passEmailSistema;
			$mail->WordWrap = 72;
			$mail->IsHTML(true);
			
			$mail->Subject = clientes_fra_registro_cliente;
			$mail->Body    = $buffer;
			
			$mail->Send();
	///////////////////////////////////////////////////////////////////////////////////
	///////////////////////////////////////////////////////////////////////////////////
	
	
	if(!empty($_GET['msg'])){
		$msg = "?msg=" . $_GET['msg'] . "&msgx=" . urlencode(msg_datos_guardados);
	}else{
		$msg = "?msgx=" . urlencode(msg_datos_guardados);
	}
	if(!empty($_GET['url'])){
		$urlGo = urldecode($_GET['url']);
	}else if(!empty($_POST['url'])){
		$urlGo = urldecode($_POST['url']);
	}else{
		//$urlGo = $_SERVER['PHP_SELF'] . "$msg&accion=editar";
		$urlGo = "panel.php" . $msg;
	}
	//$msg = urlencode (msg_datos_guardados);
	header("location:" . $urlGo);
	exit;
	
	
	}else if(isset($_POST['accion_u']) && $_POST['accion_u'] == "editar_u"){
	
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $_POST['id_usuario']);
    if(!$rs->RecordCount() > 0){
		$rs->Close();
		header("location:login.php");
		exit;
	}
	
	$array_add = array();
		
		if(isset($rs->fields['id_tipo'])){
			$array_add["id_tipo"] = $rs->fields['id_tipo'];
		}else{
			$array_add["id_tipo"] = $tipoUser;
		}
		
		if(isset($_POST['borrador_usr']) && $_POST['borrador_usr']){
			$array_add["activa"] = 0;
		}else if(isset($_POST['publicar_usr']) && $_POST['publicar_usr']){
			$array_add["activa"] = 1;
		}
		if(!empty($_POST['level'])){
			$array_add["level"] = $_POST['level'];
		}
		if(!empty($_POST['pass'])){
			if(isset($_SESSION['sess_level']) && ($_SESSION['sess_level'] == "admin" || $_SESSION['sess_level'] == "root")){
				$array_add["pass"] = md5(trim($_POST['pass']));
			}else{
				$array_add["pass"] = trim($_POST['pass']);
			}
		}
		if(!empty($_POST['user'])){
			$array_add["user"] = trim($_POST['user']);
		}
		$array_add["email"] = trim($_POST['email']);
		$array_add["idioma"] = (!empty($_SESSION['sess_idioma'])) ? $_SESSION['sess_idioma'] : 1;
		$array_add["fecha_modificacion"] = date("Y-m-d");
    $insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
	$conn->Execute($insertSQL);
	$rs->Close();
	
	if(isset($campoDato) && !empty($campoDato)){
		$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_usuario = " . $_POST['id_usuario'] . " AND id_ficha = 0");
		$array_add = array();
			$array_add["dato"] = $campoDato;
		if($rs->RecordCount() > 0){
			$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
		}else{
			$microtime = gettimeofday();
			$microsegundos = time() . $microtime['usec'];
			$id_multiple = $microsegundos;
			$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_multiple = -1");
			$array_add["id_usuario"] = $_POST['id_usuario'];
			$array_add["id_multiple"] = $id_multiple;
			$array_add["id_ficha"] = 0;
			$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
		}
		$conn->Execute($insertSQL);
		$rs->Close();
	}
	
	if(!empty($_POST['user'])){
		$_SESSION['sess_nombre_usuario_FE'] = $_POST['user'];
	}else{
		$_SESSION['sess_nombre_usuario_FE'] = "NN";
	}
	$_SESSION['sess_id_usuario_FE'] = $_POST['id_usuario'];
	
	
			/////////////// Contenido del mail //////////////////////
			include("../includes_FE/FE_mail_user_edicion.php");
			/////////////////////////////////////////////////////////
			/////////////////////////////////////////////////////////
			/////////////////////////////////////////////////////////
			
			///////////// fin contenido del mail ////////////////////
			
			//$rssys = $conn->Execute("SELECT * FROM " . preDB . "system WHERE 1");
			
			$mail = new phpmailer();
			$mail->From = emailSistema;
			$mail->FromName = tit_pagina; //ucfirst(strtolower($datos['nombre']));
			
			$mail->AddAddress(strtolower($_POST['email']));
			$mail->AddBCC(emailSistema);

			$mail->Username = userEmailSistema;
			$mail->Password = passEmailSistema;
			$mail->WordWrap = 72;
			$mail->IsHTML(true);
			
			$mail->Subject = clientes_fra_modificacion_datos;
			$mail->Body    = $buffer;

			$mail->Send();
	///////////////////////////////////////////////////////////////////////////////////
	///////////////////////////////////////////////////////////////////////////////////

	if(!empty($_GET['msg'])){
		$msg = "?msg=" . $_GET['msg'] . "&msgx=" . urlencode(msg_datos_guardados);
	}else{
		$msg = "?msgx=" . urlencode(msg_datos_guardados);
	}
	if(!empty($_GET['url'])){
		$urlGo = urldecode($_GET['url']);
	}else if(!empty($_POST['url'])){
		$urlGo = urldecode($_POST['url']);
	}else{
		//$urlGo = $_SERVER['PHP_SELF'] . "$msg&accion=editar";
		$urlGo = "panel.php" . $msg;
	}
	header("location:" . $urlGo);
	exit;
	
	}
	
	} /// fin si no hay mensaje de error de image o file
	
	}else{ /// si el email esta repetido
		
		$_GET['msg'] = "";
		if($emailRepetido){
			$_GET['msg'] .= urlencode(clientes_msg_email_repetido) . "<br />";
		}
		if($usuarioRepetido){
			$_GET['msg'] .= urlencode(clientes_msg_usuario_repetido) . "<br />";
		}
		$_GET['accion'] = "editar";
		
	}
}

if(isset($_POST['recordar']) && $_POST['recordar']){
	
	if(!empty($_GET['url'])){
		$urlGo = "&url=" . $_GET['url'];
	}else if(!empty($_POST['url'])){
		$urlGo = "&url=" . $_POST['url'];
	}else{
		$urlGo = "";
	}
	
	if(!empty($_POST['email'])){
		
		$tipoUser = (int) $_POST['tipoUser'];
		$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE email = '" . addslashes(trim($_POST['email'])) . "' AND id_tipo = " . $tipoUser);
		if($rs->RecordCount() > 0){
			
			
			
	///////////////////////////////////////////////////////////////////////////////////
	///////////////////////////////////////////////////////////////////////////////////
	///// contenido del mail ///////////////////////////////
	include("../includes_FE/FE_mail_olvido_pass.php");
	///////////// fin contenido del mail ////////////////////
			
			//$rssys = $conn->Execute("SELECT * FROM " . preDB . "system WHERE 1");
			
			$mail = new phpmailer();
			$mail->From = emailSistema;
			$mail->FromName = tit_pagina; //ucfirst(strtolower($datos['nombre']));
			
			$mail->AddAddress($rs->fields['email']);

			$mail->Username = userEmailSistema;
			$mail->Password = passEmailSistema;
			$mail->WordWrap = 72;
			$mail->IsHTML(true);
			
			$mail->Subject = clientes_fra_solicitud_datos;
			$mail->Body    = $buffer;
			
			$mail->Send();
	///////////////////////////////////////////////////////////////////////////////////
	///////////////////////////////////////////////////////////////////////////////////
			
	$rs->Close();
	$msg = "?msgolvido=" . urlencode(clientes_msg_datos_enviados);
	header("location:" . $_SERVER['PHP_SELF'] . $msg . "&accion=login" . $urlGo);
	exit;
	
			
		}else{ ///si existe el usuario 
			
		$msg = "?msgolvido=" . urlencode(clientes_msg_email_noExiste);
		header("location:" . $_SERVER['PHP_SELF'] . $msg . "&accion=login" . $urlGo);
		exit;
	
			
		}
	
	}else{ /// si viene el email
		header("location:" . $_SERVER['PHP_SELF'] . "?accion=login" . $urlGo);
		exit;
	}
	
}

if(isset($_POST['login_x']) || (isset($_POST['login']) && $_POST['login'])){
	
	if(!empty($_GET['url'])){
		$urlGo = "&url=" . $_GET['url'];
	}else if(!empty($_POST['url'])){
		$urlGo = "&url=" . $_POST['url'];
	}else{
		$urlGo = "";
	}
	if(!empty($_POST['user']) || !empty($_POST['pass'])){
		
		$tipoUser = (int) $_POST['tipoUser'];
		$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE user = '" . addslashes(trim($_POST['user'])) . "' AND pass = '" . addslashes(trim($_POST['pass'])) . "' AND id_tipo = " . $tipoUser);
		if(!($rs->RecordCount() > 0)){
			$rs->Close();
			$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE user = '" . addslashes(trim($_POST['user'])) . "' AND pass = '" . md5(addslashes(trim($_POST['pass']))) . "'");
		}
		
		if($rs->RecordCount() > 0){
			
			if($rs->fields['activa'] == 1){
			
				$_SESSION['sess_nombre_usuario_FE'] = $rs->fields['user'];
				$_SESSION['sess_email_usuario_FE'] = $rs->fields['email'];
				$_SESSION['sess_id_usuario_FE'] = $rs->fields['id_usuario'];
				$_SESSION['sess_tipoUser_FE'] = $rs->fields['id_tipo'];
				
				if(!empty($_GET['url'])){
					$urlGo = urldecode($_GET['url']);
				}else if(!empty($_POST['url'])){
					$urlGo = urldecode($_POST['url']);
				}else{
					//$urlGo = $_SERVER['PHP_SELF'] . "?accion=editar";
					$urlGo = "panel.php" . $msg;
				}
				$rs->Close();
				header("location:" . $urlGo);
				exit;
			
			}else{
			
				$rs->Close();
				$msg = "?msglogin=" . urlencode(clientes_msg_login_desactivado);
				header("location:" . $_SERVER['PHP_SELF'] . $msg . "&accion=login".$urlGo);
				exit;
				
			}
	
		}else{
		
			$rs->Close();
			$msg = "?msglogin=" . urlencode(clientes_msg_login_erroneo);
			header("location:" . $_SERVER['PHP_SELF'] . $msg . "&accion=login".$urlGo);
			exit;
	
		}
	}else{
		header("location:" . $_SERVER['PHP_SELF'] . "?accion=login".$urlGo);
		exit;
	}
	
}

if(isset($_GET['accion']) && $_GET['accion'] == "logout"){
	
	session_unset();
	session_destroy();


	/*if ( isset( $_COOKIE['versado'] ) ) {
		while( list( $name, $value ) = each( $_COOKIE['versado'] ) ) {
			$_SESSION[$name] = NULL;
			setcookie( "versado[".$name."]", "", time()-3600 , "/");
		}
	}*/
	
	unset($_GET);
	unset($_POST);
	unset($_COOKIE);
	unset($_SESSION);
              
	header("location:" . $_SERVER['PHP_SELF'] . "?accion=login");
	exit;
	/*unset($_SESSION['sess_nombre_usuario_FE']);
	unset($_SESSION['sess_id_usuario_FE']);
	unset($_SESSION['sess_cliente']);
	header("location:" . $_SERVER['PHP_SELF'] . "?accion=login");
	exit;*/
	
}
?>