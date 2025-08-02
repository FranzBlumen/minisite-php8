<?
include("../includes/session.php");
include("../includes/config.php");

if(isset($_POST['cidioma']) && $_POST['cidioma']){
	
	setcookie( "versado[sess_idioma]", $_POST['len'], time()+2592000, "/");
	$_SESSION['sess_idioma'] = (int) $_POST['len'];
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "idiomas WHERE id_idioma = " . $_POST['len']);
	setcookie( "versado[sess_idioma_diccionario]", $rs->fields["diccionario"], time()+2592000, "/");
	$_SESSION['sess_idioma_diccionario'] = $rs->fields['diccionario'];
	
	$rs->Close();
	
	$magicq = (get_magic_quotes_gpc()) ? true : false;
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $_SESSION['sess_id_usuario']);
	$array_add = array();
           $array_add["idioma"] = $_POST['len'];
	$insertSQL = $conn->GetUpdateSQL($rs, $array_add,$magicq);
	$conn->Execute($insertSQL);
	$rs->Close();
	
	header("location:" . $_SERVER['PHP_SELF'] . "?accion=cidiomam");
	exit;
}
if(isset($_GET['accion']) && $_GET['accion'] == "cidiomam"){

	$_GET['msgx'] = urlencode (msg_idioma_cambiado);
	
}


if(isset($_POST['cambiar']) && $_POST['cambiar']){
	
	$emailRepetido = false;
	$usuarioRepetido = false;
	$emailCheck = $_POST['email'];
	$userCheck = $_POST['user'];
	$id_usuario = !empty($_SESSION['sess_id_usuario']) ? $_SESSION['sess_id_usuario'] : 0;
	if(!empty($emailCheck)){
		$emailRepetido = chequearEmailUsado($emailCheck, $id_usuario);
	}
	$usuarioRepetido = chequearUsuarioUsado($userCheck, $id_usuario);
	if(!$emailRepetido && !$usuarioRepetido){ /// si el email no esta repetido
	
	
	$magicq = (get_magic_quotes_gpc()) ? true : false;
    $rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $_SESSION['sess_id_usuario']);
    $array_add = array();
		$array_add["nombre"] = $_POST['nombre'];
		$array_add["apellido"] = $_POST['apellido'];
		$array_add["email"] = trim($_POST['email']);
		$array_add["user"] = trim($_POST['user']);
		if(!empty($_POST['pass'])){
		$array_add["pass"] = md5($_POST['pass']);
		}
    $insertSQL = $conn->GetUpdateSQL($rs, $array_add,$magicq);
    $conn->Execute($insertSQL);
    $rs->Close();
	
	$msg = urlencode (msg_datos_guardados);
	header("location:" . $_SERVER['PHP_SELF'] . "?msgx=$msg");
	exit;
	
	
	}else{ //// fin si usuario y email no repetido
		
		$_GET['msg'] = "";
		if($emailRepetido){
			$_GET['msg'] .= urlencode(cfig_msg_email_repetido) . "<br>";
		}
		if($usuarioRepetido){
			$_GET['msg'] .= urlencode(cfig_msg_usuario_repetido) . "<br>";
		}
	
	}
	
	
}

?>
<html>
<head>
<?php include("../includes/meta_tags.php"); ?>
<title><? echo tit_pagina ?> | Administraci&oacute;n</title>
</head>
<body>
<table width="100%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="100%" class="td_col_hoja"><table width="100%" height="100%"  border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td colspan="3" bgcolor="#000000" class="titulo_ext" style="padding:5px;"><? echo tit_pagina ?></td>
      </tr>
      <tr>
        <td height="1" colspan="3"><? include("../includes/menu.php"); ?></td>
      </tr>
      <tr>
        <td height="50" colspan="3" align="center" class="td_col_encabezado"><table width="98%"  border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td align="left" class="titulo"><? echo $tit_modulo; ?></td>
          </tr>
          <tr>
            <td align="left" class="titulo_ext"><? if(!empty($subtit_modulo)){echo $subtit_modulo;} ?></td>
          </tr>
          <tr>
            <td><? include("../includes/menu_msg.php"); ?></td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td width="100%" align="center" valign="top"><table width="98%" height="100%"  border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="50%" height="100%" valign="top" style="padding-top:10px;"><table width="98%" height="100%"  border="0" cellpadding="4" cellspacing="0">
                <tr class="td_col_fondoOscuro">
                  <td valign="top"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
                      <?
					reset($menu);
					$temptempMenu = $menu;
					while (list ($claves, $vals) = each ($menu)) {
					    if(!empty($menu[$claves]['nombre']) && $menu[$claves]['indice'] == 0){
				  ?>
                      <tr>
                        <td width="21%" align="center" valign="top"><?
					
					if(isset($menu[$claves]["icono"]) && is_file($menu[$claves]["icono"])){
					
					?>
                            <img src="<? echo $menu[$claves]["icono"] ?>" hspace="4">
                          <?
					
					}else{
						echo "&nbsp;";
					}
					
					?></td>
                        <td width="79%" valign="middle"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <?php
					  
					if($menu[$claves]["url"] == ""){
						
						while (list ($clavesT, $valsT) = each ($temptempMenu)) {
							if(!empty($menu[$clavesT]['nombre']) && $menu[$clavesT]['indice'] == $claves){
								$urlTemp = $menu[$clavesT]["url"] . urlConcat($menu[$clavesT]["url"]) . "idm=" . $clavesT;
								break;
							}
						}
						$linkMenu = $urlTemp;
		
					}else{
						$linkMenu = $menu[$claves]["url"] . urlConcat($menu[$claves]["url"]) . "idm=" . $claves;
					}
					  
					  ?>
                              <td><a href="<? echo $linkMenu ?>" class="titulo_cat"><? echo $menu[$claves]["nombre"] ?></a></td>
                            </tr>
                        </table></td>
                      </tr>
                      <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                      </tr>
                      <?
				  	}
				  }
				  ?>
                  </table></td>
                </tr>
            </table></td>
            <td width="1" background="../control_images/div_vert.gif" style="background-repeat:repeat-y"><img src="../control_images/spacer.gif" width="2" height="1"></td>
            <td width="50%" align="right" valign="top"><table width="99%"  border="0" cellspacing="0" cellpadding="0">
                <?php
				
				$rs = $conn->Execute("SELECT * FROM " . preDB . "idiomas ORDER BY id_idioma");
				if($rs->RecordCount() > 1){
				
				?>
                <tr>
                  <td height="40" class="subtitulo"><? echo fra_idioma_admin ?></td>
                </tr>
                <tr>
                  <td><table width="98%"  border="0" cellspacing="2" cellpadding="0">
                      <form name="form2" method="post" action="<? echo $_SERVER['PHP_SELF'] ?>">
                        <tr>
                          <td width="35%" align="right" class="status"><? echo fra_idiomas_disponibles ?>: </td>
                          <td width="65%"><select name="len" id="len" class="box">
                              <?
					  while(!$rs->EOF){
					  ?>
                              <option value="<? echo $rs->fields['id_idioma'] ?>" <? if($_SESSION['sess_idioma'] == $rs->fields['id_idioma']){echo "selected";} ?>><? echo $rs->fields['nombre'] ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</option>
                              <?
					  $rs->MoveNext();
					  }
					  ?>
                          </select></td>
                        </tr>
                        <tr>
                          <td>&nbsp;</td>
                          <td><input name="cidioma" type="submit" id="cidioma" value="<? echo tex_cambiar ?>" class="bot"></td>
                        </tr>
                      </form>
                  </table></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td background="../control_images/div_hor_pie.gif" style="background-repeat:repeat-x">&nbsp;</td>
                </tr>
                <?php
				
				} // fin si hay mas de un idioma
				$rs->Close();
				?>
                <tr>
                  <td><table width="98%"  border="0" cellspacing="1" cellpadding="0">
                      <form name="form1" method="post" action="<? echo $_SERVER['PHP_SELF'] ?>" onSubmit="validateForm('user','','R','email','','isEmail','pass','','isEqual rpass');return document.returnValue">
                        <?
				$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $_SESSION['sess_id_usuario']);
				if($rs->RecordCount() > 0){
			  ?>
                        <tr>
                          <td colspan="2" class="subtitulo"><? echo fra_mi_perfil ?></td>
                        </tr>
                        <tr>
                          <td width="35%" align="right" class="status"><? echo tex_nombre ?>: </td>
                          <td width="65%"><input name="nombre" type="text" class="box" id="<? echo tex_nombre ?>" value="<? if(isset($_POST['nombre'])){echo $_POST['nombre'];}else{echo $rs->fields['nombre'];} ?>" size="25"></td>
                        </tr>
                        <tr>
                          <td align="right" class="status"><? echo tex_apellido ?>: </td>
                          <td><input name="apellido" type="text" class="box" id="<? echo tex_apellido ?>" value="<? if(isset($_POST['apellido'])){echo $_POST['apellido'];}else{echo $rs->fields['apellido'];} ?>" size="25"></td>
                        </tr>
                        <tr>
                          <td align="right" class="status"><? echo tex_email ?>: </td>
                          <td><input name="email" type="text" class="box" id="<? echo tex_email ?>" value="<? if(isset($_POST['email'])){echo $_POST['email'];}else{echo $rs->fields['email'];} ?>" size="30"></td>
                        </tr>
                        <tr>
                          <td align="right" class="status">&nbsp;</td>
                          <td>&nbsp;</td>
                        </tr>
                        <tr>
                          <td align="right" class="status"><? echo tex_usuario ?>: </td>
                          <td class="error"><input name="user" type="text" class="box" id="<? echo tex_usuario ?>" value="<? if(isset($_POST['user'])){echo $_POST['user'];}else{echo $rs->fields['user'];} ?>" size="20">
                            * </td>
                        </tr>
                        <tr>
                          <td align="right" class="status"><? echo tex_contrasenia ?>: </td>
                          <td class="error"><input name="pass" type="password" class="box" id="<? echo tex_contrasenia ?>" size="20">
                            * </td>
                        </tr>
                        <tr>
                          <td align="right" class="status"><? echo fra_retipearContrasenia ?>: </td>
                          <td class="error"><input name="rpass" type="password" class="box" id="r<? echo tex_contrasenia ?>" size="20">
                            * </td>
                        </tr>
                        <tr>
                          <td align="right" class="status">&nbsp;</td>
                          <td><input name="cambiar" type="submit" class="bot" id="cambiar" value="<? echo tex_cambiar ?>"></td>
                        </tr>
                        <?
			  }
			  $rs->Close();
			  ?>
                      </form>
                  </table></td>
                </tr>
            </table></td>
          </tr>
        </table></td>
        <td width="1" background="../control_images/div_vert.gif" style="background-repeat:repeat-y"><img src="../control_images/spacer.gif" width="2" height="1"></td>
        <td align="center" valign="top"><? include("../includes/menu_sub.php"); ?></td>
      </tr>
      <tr>
        <td height="1" colspan="3" background="../control_images/div_hor_pie.gif"><img src="../control_images/div_hor_pie.gif" width="12" height="2"></td>
      </tr>
      <tr>
        <td height="1" colspan="3" background="../control_images/pie.jpg" style="background-repeat:repeat-x"><? include("../includes/pie.php"); ?></td>
      </tr>
      <tr>
        <td height="1" colspan="3" background="../control_images/div_hor_pie.gif"><img src="../control_images/div_hor_pie.gif" width="12" height="2"></td>
      </tr>      
    </table></td>
  </tr>
</table>
</body>
</html>