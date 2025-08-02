<?
include('../includes/config_conexion.php');
	
	/*$ADODB_SESSION_DRIVER=DATABASE_DRIVER;
    $ADODB_SESSION_CONNECT=host;
    $ADODB_SESSION_USER =srv_user;
    $ADODB_SESSION_PWD =srv_pass;
    $ADODB_SESSION_DB =db;
	$ADODB_SESSION_TBL = preDB.'sessions';
	include('../connections/session/adodb-session.php');
	session_start();
	*/
	
	include_once("../connections/session/adodb-session2.php");
	$options['table'] = preDB.'sessions2';
	ADOdb_Session::config(DATABASE_DRIVER, host, srv_user, srv_pass, db, $options);
	session_start();
	
	
include("../includes/config.php");
if (!isset($permisos['level']) OR $permisos['level'] != "root" OR empty ($_SESSION['sess_user']) OR empty ($_SESSION['sess_id_usuario'])){
	$msg = urlencode("Usted no está habilitado para ingresar aquí");
	header("location:index.php?msg=$msg");
}

////////////////////////////////////////////////////////////
if(isset($_GET['accionPaso']) && $_GET['accionPaso'] == "modObj"){
	
	if($_POST['selectAccionObj'] == 2){ // si es mover
	
	$arrItemsAnterior = (isset($_POST['idAnterior'])) ? $_POST['idAnterior'] : NULL;
	$arrItemsNuevo = (isset($_POST['idNuevo'])) ? $_POST['idNuevo'] : NULL;
	$id_tipo = $_POST['tipoObj'];
	$id_ficha = $_POST['id_ficha'];
	$tipoFicha = $objetos[$id_tipo]['fichas'][$id_ficha]['multiple'];

	if (is_array($arrItemsAnterior) AND count($arrItemsAnterior) > 0 AND is_array($arrItemsNuevo) AND count($arrItemsNuevo) > 0){
	
	if($tipoFicha == 0 || $tipoFicha == 2){
		$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_tipo = ".$id_tipo." AND " . preDB . "objetos_traduccion.id_ficha = ".$id_ficha);
	}else{
		$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_ficha = ".$id_ficha);
	}
	
	if($rs->RecordCount() > 0){
	while(!$rs->EOF){
	
		$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
		$newArrDatos = array();
		$id_traduccion = $rs->fields['id_traduccion'];
		reset($arrItemsAnterior);
		reset($arrItemsNuevo);
		for ($j = 0;$j < count($arrItemsNuevo);$j++){
			$newArrDatos[$arrItemsNuevo[$j]] = isset($arrDatos[$arrItemsAnterior[$j]]) ? $arrDatos[$arrItemsAnterior[$j]] : "";
		}
		ksort($newArrDatos);
		$arrDatosFinal = implode("[_VSD_]",$newArrDatos);
		$arrDatosFinal = addslashes($arrDatosFinal);
		//$conn->Execute("UPDATE " . preDB . "objetos_traduccion SET dato = '".$arrDatosFinal."' WHERE id_traduccion = ". $id_traduccion);
		
		$rsa = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_traduccion = ". $id_traduccion);
	    $array_add = array();
			$array_add["dato"] = $arrDatosFinal;
	    $insertSQL = $conn->GetUpdateSQL($rsa, $array_add, false, get_magic_quotes_gpc());
	    $conn->Execute($insertSQL);
	    $rsa->Close();
		
		$rs->MoveNext();
	} // fin while
	}
	}
	
	}else if($_POST['selectAccionObj'] == 0){ /// si agregar
	
	$id_tipo = $_POST['tipoObj'];
	$id_ficha = $_POST['id_ficha'];
	$id_agregar = $_POST['agregarArriba'];
	$tipoFicha = $objetos[$id_tipo]['fichas'][$id_ficha]['multiple'];
	
	if($tipoFicha == 0 || $tipoFicha == 2){
		$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_tipo = ".$id_tipo." AND " . preDB . "objetos_traduccion.id_ficha = ".$id_ficha);
	}else{
		$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_ficha = ".$id_ficha);
	}
	if($rs->RecordCount() > 0){
	while(!$rs->EOF){
		
		$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
		$id_traduccion = $rs->fields['id_traduccion'];
		array_splice($arrDatos,$id_agregar,0,"");
		
		$arrDatosFinal = implode("[_VSD_]",$arrDatos);
		$arrDatosFinal = addslashes($arrDatosFinal);
		//$conn->Execute("UPDATE " . preDB . "objetos_traduccion SET dato = '".$arrDatosFinal."' WHERE id_traduccion = ". $id_traduccion);
		
		$rsa = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_traduccion = ". $id_traduccion);
	    $array_add = array();
			$array_add["dato"] = $arrDatosFinal;
	    $insertSQL = $conn->GetUpdateSQL($rsa, $array_add, false, get_magic_quotes_gpc());
	    $conn->Execute($insertSQL);
	    $rsa->Close();
		
		$rs->MoveNext();
	} // fin while
	}
	
	}else if($_POST['selectAccionObj'] == 1){ /// si quitar
	
	$id_tipo = $_POST['tipoObj'];
	$id_ficha = $_POST['id_ficha'];
	$id_quitar = $_POST['quitar'];
	$tipoFicha = $objetos[$id_tipo]['fichas'][$id_ficha]['multiple'];
	
	if($tipoFicha == 0 || $tipoFicha == 2){
		$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_tipo = ".$id_tipo." AND " . preDB . "objetos_traduccion.id_ficha = ".$id_ficha);
	}else{
		$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_ficha = ".$id_ficha);
	}
	if($rs->RecordCount() > 0){
	while(!$rs->EOF){
		
		$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
		$id_traduccion = $rs->fields['id_traduccion'];
		array_splice($arrDatos,$id_quitar,1);
		
		$arrDatosFinal = implode("[_VSD_]",$arrDatos);
		$arrDatosFinal = addslashes($arrDatosFinal);
		//$conn->Execute("UPDATE " . preDB . "objetos_traduccion SET dato = '".$arrDatosFinal."' WHERE id_traduccion = ". $id_traduccion);
		$rsa = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_traduccion = ". $id_traduccion);
	    $array_add = array();
			$array_add["dato"] = $arrDatosFinal;
	    $insertSQL = $conn->GetUpdateSQL($rsa, $array_add, false, get_magic_quotes_gpc());
	    $conn->Execute($insertSQL);
	    $rsa->Close();
		
		$rs->MoveNext();
	} // fin while
	}
	
	}
	
}
////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////
if(isset($_GET['accionPaso']) && $_GET['accionPaso'] == "modCat"){
	
	if($_POST['selectAccionObj'] == 2){ // si es mover
	
	$arrItemsAnterior = (isset($_POST['idAnterior'])) ? $_POST['idAnterior'] : NULL;
	$arrItemsNuevo = (isset($_POST['idNuevo'])) ? $_POST['idNuevo'] : NULL;
	$id_tipo = $_POST['tipoObj'];
	$id_ficha = $_POST['id_ficha'];
	$tipoFicha = $objetos[$id_tipo]['fichas'][$id_ficha]['multiple'];

	if (is_array($arrItemsAnterior) AND count($arrItemsAnterior) > 0 AND is_array($arrItemsNuevo) AND count($arrItemsNuevo) > 0){
	
	if($tipoFicha == 0 || $tipoFicha == 2){
		$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_tipo = ".$id_tipo." AND " . preDB . "contenido_traduccion.id_ficha = ".$id_ficha);
	}else{
		$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_traduccion WHERE id_ficha = ".$id_ficha);
	}
	if($rs->RecordCount() > 0){
	while(!$rs->EOF){
	
		$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
		$newArrDatos = array();
		$id_traduccion = $rs->fields['id_traduccion'];
		reset($arrItemsAnterior);
		reset($arrItemsNuevo);
		for ($j = 0;$j < count($arrItemsNuevo);$j++){
			$newArrDatos[$arrItemsNuevo[$j]] = isset($arrDatos[$arrItemsAnterior[$j]]) ? $arrDatos[$arrItemsAnterior[$j]] : "";
		}
		ksort($newArrDatos);
		$arrDatosFinal = implode("[_VSD_]",$newArrDatos);
		$arrDatosFinal = addslashes($arrDatosFinal);
		//$conn->Execute("UPDATE " . preDB . "contenido_traduccion SET dato = '".$arrDatosFinal."' WHERE id_traduccion = ". $id_traduccion);
		$rsa = $conn->Execute("SELECT * FROM " . preDB . "contenido_traduccion WHERE id_traduccion = ". $id_traduccion);
	    $array_add = array();
			$array_add["dato"] = $arrDatosFinal;
	    $insertSQL = $conn->GetUpdateSQL($rsa, $array_add, false, get_magic_quotes_gpc());
	    $conn->Execute($insertSQL);
	    $rsa->Close();
		
		$rs->MoveNext();
	} // fin while
	}
	}
	
	}else if($_POST['selectAccionObj'] == 0){ /// si agregar
	
	$id_tipo = $_POST['tipoObj'];
	$id_ficha = $_POST['id_ficha'];
	$id_agregar = $_POST['agregarArriba'];
	$tipoFicha = $objetos[$id_tipo]['fichas'][$id_ficha]['multiple'];
	
	if($tipoFicha == 0 || $tipoFicha == 2){
		$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_tipo = ".$id_tipo." AND " . preDB . "contenido_traduccion.id_ficha = ".$id_ficha);
	}else{
		$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_traduccion WHERE id_ficha = ".$id_ficha);
	}
	if($rs->RecordCount() > 0){
	while(!$rs->EOF){
		
		$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
		$id_traduccion = $rs->fields['id_traduccion'];
		array_splice($arrDatos,$id_agregar,0,"");
		
		$arrDatosFinal = implode("[_VSD_]",$arrDatos);
		$arrDatosFinal = addslashes($arrDatosFinal);
		//$conn->Execute("UPDATE " . preDB . "contenido_traduccion SET dato = '".$arrDatosFinal."' WHERE id_traduccion = ". $id_traduccion);
		$rsa = $conn->Execute("SELECT * FROM " . preDB . "contenido_traduccion WHERE id_traduccion = ". $id_traduccion);
	    $array_add = array();
			$array_add["dato"] = $arrDatosFinal;
	    $insertSQL = $conn->GetUpdateSQL($rsa, $array_add, false, get_magic_quotes_gpc());
	    $conn->Execute($insertSQL);
	    $rsa->Close();
		
		$rs->MoveNext();
	} // fin while
	}
	
	}else if($_POST['selectAccionObj'] == 1){ /// si quitar
	
	$id_tipo = $_POST['tipoObj'];
	$id_ficha = $_POST['id_ficha'];
	$id_quitar = $_POST['quitar'];
	$tipoFicha = $objetos[$id_tipo]['fichas'][$id_ficha]['multiple'];
	
	if($tipoFicha == 0 || $tipoFicha == 2){
		$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_tipo = ".$id_tipo." AND " . preDB . "contenido_traduccion.id_ficha = ".$id_ficha);
	}else{
		$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_traduccion WHERE id_ficha = ".$id_ficha);
	}
	if($rs->RecordCount() > 0){
	while(!$rs->EOF){
		
		$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
		$id_traduccion = $rs->fields['id_traduccion'];
		array_splice($arrDatos,$id_quitar,1);
		
		$arrDatosFinal = implode("[_VSD_]",$arrDatos);
		$arrDatosFinal = addslashes($arrDatosFinal);
		//$conn->Execute("UPDATE " . preDB . "contenido_traduccion SET dato = '".$arrDatosFinal."' WHERE id_traduccion = ". $id_traduccion);
		$rsa = $conn->Execute("SELECT * FROM " . preDB . "contenido_traduccion WHERE id_traduccion = ". $id_traduccion);
	    $array_add = array();
			$array_add["dato"] = $arrDatosFinal;
	    $insertSQL = $conn->GetUpdateSQL($rsa, $array_add, false, get_magic_quotes_gpc());
	    $conn->Execute($insertSQL);
	    $rsa->Close();
		
		$rs->MoveNext();
	} // fin while
	}
	
	}
	
}
////////////////////////////////////////////////////////////


////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////
if(isset($_GET['accionPaso']) && $_GET['accionPaso'] == "modUsr"){
	
	if($_POST['selectAccionObj'] == 2){ // si es mover
	
	$arrItemsAnterior = (isset($_POST['idAnterior'])) ? $_POST['idAnterior'] : NULL;
	$arrItemsNuevo = (isset($_POST['idNuevo'])) ? $_POST['idNuevo'] : NULL;
	$id_tipo = $_POST['tipoObj'];

	if (is_array($arrItemsAnterior) AND count($arrItemsAnterior) > 0 AND is_array($arrItemsNuevo) AND count($arrItemsNuevo) > 0){
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE 1");
	if($rs->RecordCount() > 0){
	while(!$rs->EOF){
	
		$arrDatos = split("\[_VSD_\]",$rs->fields['datos']);
		$newArrDatos = array();
		$id_usuario = $rs->fields['id_usuario'];
		reset($arrItemsAnterior);
		reset($arrItemsNuevo);
		for ($j = 0;$j < count($arrItemsNuevo);$j++){
			$newArrDatos[$arrItemsNuevo[$j]] = isset($arrDatos[$arrItemsAnterior[$j]]) ? $arrDatos[$arrItemsAnterior[$j]] : "";
		}
		ksort($newArrDatos);
		$arrDatosFinal = implode("[_VSD_]",$newArrDatos);
		$arrDatosFinal = addslashes($arrDatosFinal);
		//$conn->Execute("UPDATE " . preDB . "usuarios SET datos = '".$arrDatosFinal."' WHERE id_usuario = ". $id_usuario);
		$rsa = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = ". $id_usuario);
	    $array_add = array();
			$array_add["datos"] = $arrDatosFinal;
	    $insertSQL = $conn->GetUpdateSQL($rsa, $array_add, false, get_magic_quotes_gpc());
	    $conn->Execute($insertSQL);
	    $rsa->Close();		
		
		$rs->MoveNext();
	} // fin while
	}
	}
	
	}else if($_POST['selectAccionObj'] == 0){ /// si agregar
	
	$id_tipo = $_POST['tipoObj'];
	$id_agregar = $_POST['agregarArriba'];
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE 1");
	if($rs->RecordCount() > 0){
	while(!$rs->EOF){
		
		$arrDatos = split("\[_VSD_\]",$rs->fields['datos']);
		$id_usuario = $rs->fields['id_usuario'];
		array_splice($arrDatos,$id_agregar,0,"");
		
		$arrDatosFinal = implode("[_VSD_]",$arrDatos);
		$arrDatosFinal = addslashes($arrDatosFinal);
		//$conn->Execute("UPDATE " . preDB . "usuarios SET datos = '".$arrDatosFinal."' WHERE id_usuario = ". $id_usuario);
		$rsa = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = ". $id_usuario);
	    $array_add = array();
			$array_add["datos"] = $arrDatosFinal;
	    $insertSQL = $conn->GetUpdateSQL($rsa, $array_add, false, get_magic_quotes_gpc());
	    $conn->Execute($insertSQL);
	    $rsa->Close();	
		
		$rs->MoveNext();
	} // fin while
	}
	
	}else if($_POST['selectAccionObj'] == 1){ /// si quitar
	
	$id_tipo = $_POST['tipoObj'];
	$id_quitar = $_POST['quitar'];
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE 1");
	if($rs->RecordCount() > 0){
	while(!$rs->EOF){
		
		$arrDatos = split("\[_VSD_\]",$rs->fields['datos']);
		$id_usuario = $rs->fields['id_usuario'];
		array_splice($arrDatos,$id_quitar,1);
		
		$arrDatosFinal = implode("[_VSD_]",$arrDatos);
		$arrDatosFinal = addslashes($arrDatosFinal);
		//$conn->Execute("UPDATE " . preDB . "usuarios SET datos = '".$arrDatosFinal."' WHERE id_usuario = ". $id_usuario);
		$rsa = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = ". $id_usuario);
	    $array_add = array();
			$array_add["datos"] = $arrDatosFinal;
	    $insertSQL = $conn->GetUpdateSQL($rsa, $array_add, false, get_magic_quotes_gpc());
	    $conn->Execute($insertSQL);
	    $rsa->Close();	
		
		$rs->MoveNext();
	} // fin while
	}
	
	}
	
}
////////////////////////////////////////////////////////////
?>
<html>
<head>
<title><? echo tit_pagina ?> | Administraci&oacute;n</title>
<meta http-equiv="Content-Type" content="text/html; charset=<?php echo charset; ?>">
<link href="../style/style.css" rel="stylesheet" type="text/css">
</head>
<body>
<table width="750"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td width="1"><img src="../control_images/som_1.jpg" width="8" height="9"></td>
    <td width="100%" background="../control_images/som_2.jpg"><img src="../control_images/som_2.jpg" width="8" height="9"></td>
    <td width="1"><img src="../control_images/som_3.jpg" width="8" height="9"></td>
  </tr>
  <tr>
    <td background="../control_images/som_4.jpg"><img src="../control_images/som_4.jpg" width="8" height="9"></td>
    <td class="td_col_hoja"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td class="td_col_encabezado"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="100%" align="center"><table width="98%"  border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td align="left" class="titulo"><? echo "Control Tools" ?></td>
              </tr>
            </table>
			</td>
            <td width="1" align="right" valign="top"><img src="../control_images/logo.jpg"></td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td height="1" background="../control_images/sol_4.jpg" style="background-repeat:repeat-x">&nbsp;</td>
      </tr>
      <tr>
        <td height="250" align="center"><table width="98%" height="250"  border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="40%" height="100%" valign="top"><table width="98%"  border="0" cellpadding="4" cellspacing="0">
                <tr class="td_col_fondoOscuro">
                  <td valign="top">&nbsp;</td>
                </tr>
                <tr class="td_col_fondoOscuro">
                  <td valign="top"><a href="<?php echo $_SERVER['PHP_SELF'] . "?accion=modObj" ?>" class="accion">&middot; Modificar
                      estructura de OBJETOS</a> </td>
                </tr>
				<tr class="td_col_fondoOscuro">
                  <td valign="top"><a href="<?php echo $_SERVER['PHP_SELF'] . "?accion=modCat" ?>" class="accion">&middot; Modificar
                      estructura de CATEGORIAS </a></td>
                </tr>
                <tr class="td_col_fondoOscuro">
                  <td valign="top"><a href="<?php echo $_SERVER['PHP_SELF'] . "?accion=modUsr" ?>" class="accion">&middot; Modificar
                      estructura de CLIENTES </a></td>
                </tr>
                <tr class="td_col_fondoOscuro">
                  <td valign="top">&nbsp;</td>
                </tr>
                <tr class="td_col_fondoOscuro">
                  <td valign="top"><a href="logout.php" class="menu">Salir</a></td>
                </tr>
            </table></td>
            <td width="1" background="../control_images/div_vert.gif" style="background-repeat:repeat-y"><img src="../control_images/spacer.gif" width="2" height="1"></td>
            <td width="60%" valign="top">
			<?php
			//////////////////////////////////////////////////////////////////////////////
			//////////////////////////////////////////////////////////////////////////////
			if(isset($_GET['accion']) && $_GET['accion'] == "modObj"){
			//////////////////////////////////////////////////////////////////////////////
			//////////////////////////////////////////////////////////////////////////////
			?>
			<?php
			if(!isset($_POST['paso']) || $_POST['paso'] < 2){
			?>
			<table width="100%"  border="0" cellspacing="2" cellpadding="0">
              <form name="form1" method="post" action="<?php echo $_SERVER['PHP_SELF'] . "?accion=modObj" ?>">
			  <tr>
                <td width="41%">&nbsp;</td>
                <td width="19%">&nbsp;</td>
                <td width="35%">&nbsp;</td>
                <td width="5%">&nbsp;</td>
              </tr>
              <tr valign="top">
                <td height="60" colspan="4" class="menu_categorias"><strong>Modificar estructura de objetos</strong> - Paso 1.<br>
                  <br>
				Modificar
                  el orden de los datos en la base de datos para
                  que encajen con la nueva estructura en config.</td>
                </tr>
			  <tr>
                <td align="right" class="status">Id de Objeto: </td>
                <td><input name="tipoObj" type="text" id="tipoObj" value="0" size="5" maxlength="5" class="box"></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
              <tr>
                <td align="right" class="status">Id de Ficha: </td>
                <td><input name="id_ficha" type="text" id="id_ficha" value="0" size="5" maxlength="5" class="box"></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
			  <tr>
                <td align="right" class="status">Acci&oacute;n: </td>
                <td>
                  <select name="selectAccionObj" class="box" id="selectAccionObj">
                    <option value="0" selected>Agregar Campo</option>
                    <option value="1">Quitar Campo</option>
                    <option value="2">Mover Campos</option>
                  </select>
                </td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
              <tr>
                <td align="right" class="status">&nbsp;</td>
                <td><span class="status">
                  <input name="paso" type="hidden" id="paso" value="2">
                  <br>                  
                  <input name="Submit" type="submit" class="bot" value="Siguiente / Preview">
</span></td>
                <td><span class="status">
                </span></td>
                <td>&nbsp;</td>
              </tr>
              </form>
            </table>
			<?php
			}elseif($_POST['paso'] == 2){
			?>
			<table width="100%"  border="0" cellspacing="2" cellpadding="0">
              <form name="form1" method="post" action="<?php echo $_SERVER['PHP_SELF'] . "?accion=modObj&accionPaso=modObj" ?>">
                <tr>
                  <td width="39%">&nbsp;</td>
                  <td width="15%">&nbsp;</td>
                  <td width="36%">&nbsp;</td>
                  <td width="10%">&nbsp;</td>
                </tr>
                <tr valign="top">
                  <td height="40" colspan="4" class="menu_categorias">
                    <p><strong>Modificar estructura de objetos</strong> - Paso 2.<br>
                        <br>
				    Modificar
                      el orden de los datos en la base de datos para que
                      encajen con la nueva estructura en config.<br>
                      <br>
                      Estructura actual según config:<br>
                      <?php
					  if(isset($objetos[$_POST['tipoObj']]['fichas'][$_POST['id_ficha']])){
					  
					$tempObjetos = $objetos[$_POST['tipoObj']]['fichas'][$_POST['id_ficha']];
					echo "<font color=\"#FF0000\" size=\"2\"><strong>" . $objetos[$_POST['tipoObj']]['nombre'] . "</strong></font><br>";
					echo "<font color=\"#000000\" size=\"1\"><strong>" . $objetos[$_POST['tipoObj']]['fichas'][$_POST['id_ficha']]['nombre'] . "</strong></font>";
					echo "<pre class=\"status\">";
					while (list ($clave, $valor) = each ($objetos[$_POST['tipoObj']]['fichas'][$_POST['id_ficha']]['campos'])) {
						
						echo "Id " . $clave . " - " . $valor['nombre'] . "  ········· '" . $valor['tipo'] . "'<br>";
						
					}
					echo "</pre>";
					
					}else{
					echo "<font color=\"#FF0000\" size=\"2\"><strong>La Ficha solicitada no existe !</strong></font><br>";
					}
					?>
                      <input name="selectAccionObj" type="hidden" id="selectAccionObj" value="<?php echo $_POST['selectAccionObj'] ?>">
                      </p>
                    </td>
                </tr>
                <?
				
				if($_POST['selectAccionObj'] == 2){ /// mover
				if(isset($objetos[$_POST['tipoObj']]['fichas'][$_POST['id_ficha']])){
				?>
				<tr>
                  <td align="right" class="status"><strong>Id de Campo Anterior: </strong></td>
                  <td>&nbsp;</td>
                  <td class="status"><strong>Nuevo Id de Campo: </strong></td>
                  <td>&nbsp;</td>
                </tr>
				<?php
				
				for($i=0; $i<count($tempObjetos['campos']);$i++){
				?>
				<tr>
                  <td align="right" class="status">
                    <input name="idAnterior[]" type="text" class="box" value="<?php echo $i ?>" size="5" maxlength="5">
                  </td>
                  <td align="center" class="status">---&gt;</td>
                  <td class="status"><input name="idNuevo[]" type="text" value="<?php echo $i ?>" size="5" maxlength="5" class="box" tabindex="<?php echo $i+1 ?>"></td>
                  <td>&nbsp;</td>
                </tr>
				<?php
				}
				} // si existe la ficha
				?>
                <tr>
                  <td height="40" align="right" valign="bottom" class="status" style="padding-right:10"><input type="button" name="cancelar" value="Volver" class="bot" onClick="javascript: window.location='<?php echo $_SERVER['PHP_SELF'] . "?accion=modObj" ?>'"></td>
                  <td valign="bottom"><span class="status">
                    <?php
				if(isset($objetos[$_POST['tipoObj']]['fichas'][$_POST['id_ficha']])){
				?>
					<input name="paso" type="hidden" id="paso" value="3">
					<input name="tipoObj" type="hidden" id="tipoObj" value="<?php echo $_POST['tipoObj'] ?>">
					<input name="id_ficha" type="hidden" id="id_ficha" value="<?php echo $_POST['id_ficha'] ?>">
                    <input name="Submit" type="submit" class="bot" value="Cambiar">
					<?php
				}
				?>
</span></td>
                  <td><span class="status">                  </span></td>
                  <td>&nbsp;</td>
                </tr>
				<?
				
				}else if($_POST['selectAccionObj'] == 0){ /// agregar
				
				if(isset($objetos[$_POST['tipoObj']]['fichas'][$_POST['id_ficha']])){
				
				?>
                <tr>
                  <td colspan="3" align="center" class="status">
                    <select name="agregarArriba" class="box" id="agregarArriba">
                      <?php
						for($i=0; $i<count($tempObjetos['campos']);$i++){
						?>
					  <option value="<? echo $i ?>">Arriba de <? echo $i . " " . $tempObjetos['campos'][$i]['nombre'] ?></option>
					  <?php
					  }
					  ?>
					  <option value="<? echo $i ?>">Al final - id <? echo $i; ?></option>
                    </select>
                  </td>
                  <td>&nbsp;</td>
                </tr>
				<?
				}
				?>
                <tr>
                  <td height="40" align="right" valign="bottom" class="status" style="padding-right:10"><input type="button" name="cancelar" value="Volver" class="bot" onClick="javascript: window.location='<?php echo $_SERVER['PHP_SELF'] . "?accion=modObj" ?>'"></td>
                  <td valign="bottom"><span class="status">
                    <?php
				if(isset($objetos[$_POST['tipoObj']]['fichas'][$_POST['id_ficha']])){
				?>
					<input name="paso" type="hidden" id="paso" value="3">
					<input name="tipoObj" type="hidden" id="tipoObj" value="<?php echo $_POST['tipoObj'] ?>">
					<input name="id_ficha" type="hidden" id="id_ficha" value="<?php echo $_POST['id_ficha'] ?>">
                    <input name="Submit" type="submit" class="bot" value="Cambiar">
					<?php
				}
				?>
</span></td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
				<?
				}else if($_POST['selectAccionObj'] == 1){ /// quitar
				
				if(isset($objetos[$_POST['tipoObj']]['fichas'][$_POST['id_ficha']])){
				
				?>
                <tr>
                  <td colspan="3" align="center" class="status">
                    <select name="quitar" class="box" id="quitar">
                      <?php
						for($i=0; $i<count($tempObjetos['campos']);$i++){
						?>
					  <option value="<? echo $i ?>">Quitar <? echo $i . " " . $tempObjetos['campos'][$i]['nombre'] ?></option>
					  <?php
					  }
					  ?>
                    </select>
                  </td>
                  <td>&nbsp;</td>
                </tr>
				<?
				}
				?>
                <tr>
                  <td height="40" align="right" valign="bottom" class="status" style="padding-right:10"><input type="button" name="cancelar" value="Volver" class="bot" onClick="javascript: window.location='<?php echo $_SERVER['PHP_SELF'] . "?accion=modObj" ?>'"></td>
                  <td valign="bottom"><span class="status">
                    <?php
				if(isset($objetos[$_POST['tipoObj']]['fichas'][$_POST['id_ficha']])){
				?>
					<input name="paso" type="hidden" id="paso" value="3">
					<input name="tipoObj" type="hidden" id="tipoObj" value="<?php echo $_POST['tipoObj'] ?>">
					<input name="id_ficha" type="hidden" id="id_ficha" value="<?php echo $_POST['id_ficha'] ?>">
                    <input name="Submit" type="submit" class="bot" value="Cambiar">
					<?php
				}
				?>
</span></td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
				<?
				}// fin quitar
				
				?>
                <tr>
                  <td align="right" class="status">&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td align="right" class="status">&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
              </form>
			  </table>
			<?php
			}elseif($_POST['paso'] == 3){
			?>
			<table width="100%"  border="0" cellspacing="2" cellpadding="0">
              <tr>
                  <td width="41%">&nbsp;</td>
                  <td width="19%">&nbsp;</td>
                  <td width="35%">&nbsp;</td>
                  <td width="5%">&nbsp;</td>
                </tr>
                <tr valign="top">
                  <td height="60" colspan="4" class="menu_categorias"><strong>Modificar
                      estructura de objetos</strong> - Paso 3.<br>
                      <br>
                      <font size="+1"><strong>Tarea realizada.</strong></font></td>
                </tr>
                <tr valign="top">
                  <td colspan="4" class="menu_categorias">&nbsp;</td>
                </tr>
			  </table>
			<?php
			}
			?>
			<?php
			
			//////////////////////////////////////////////////////////////////////////////
			//////////////////////////////////////////////////////////////////////////////
			} // fin si accion modObj
			
			
			if(isset($_GET['accion']) && $_GET['accion'] == "modCat"){
			//////////////////////////////////////////////////////////////////////////////
			//////////////////////////////////////////////////////////////////////////////
			?>
			<?php
			if(!isset($_POST['paso']) || $_POST['paso'] < 2){
			?>
			<table width="100%"  border="0" cellspacing="2" cellpadding="0">
              <form name="form1" method="post" action="<?php echo $_SERVER['PHP_SELF'] . "?accion=modCat" ?>">
			  <tr>
                <td width="41%">&nbsp;</td>
                <td width="19%">&nbsp;</td>
                <td width="35%">&nbsp;</td>
                <td width="5%">&nbsp;</td>
              </tr>
              <tr valign="top">
                <td height="60" colspan="4" class="menu_categorias"><strong>Modificar estructura de categorias</strong> - Paso 1.<br>
                  <br>
				Modificar
                  el orden de los datos en la base de datos para
                  que encajen con la nueva estructura en config.</td>
                </tr>
			  <tr>
                <td align="right" class="status">Id de Contenido: </td>
                <td><input name="tipoObj" type="text" id="tipoObj" value="0" size="5" maxlength="5" class="box"></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
              <tr>
                <td align="right" class="status">Id de Ficha: </td>
                <td><input name="id_ficha" type="text" id="id_ficha" value="0" size="5" maxlength="5" class="box"></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
			  <tr>
                <td align="right" class="status">Acci&oacute;n: </td>
                <td>
                  <select name="selectAccionObj" class="box" id="selectAccionObj">
                    <option value="0" selected>Agregar Campo</option>
                    <option value="1">Quitar Campo</option>
                    <option value="2">Mover Campos</option>
                  </select>
                </td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
              <tr>
                <td align="right" class="status">&nbsp;</td>
                <td><span class="status">
                  <input name="paso" type="hidden" id="paso" value="2">
                  <br>                  
                  <input name="Submit" type="submit" class="bot" value="Siguiente / Preview">
</span></td>
                <td><span class="status">
                </span></td>
                <td>&nbsp;</td>
              </tr>
              </form>
            </table>
			<?php
			}elseif($_POST['paso'] == 2){
			?>
			<table width="100%"  border="0" cellspacing="2" cellpadding="0">
              <form name="form1" method="post" action="<?php echo $_SERVER['PHP_SELF'] . "?accion=modCat&accionPaso=modCat" ?>">
                <tr>
                  <td width="39%">&nbsp;</td>
                  <td width="15%">&nbsp;</td>
                  <td width="36%">&nbsp;</td>
                  <td width="10%">&nbsp;</td>
                </tr>
                <tr valign="top">
                  <td height="40" colspan="4" class="menu_categorias">
                    <p><strong>Modificar estructura de categorias</strong> - Paso 2.<br>
                        <br>
				    Modificar
                      el orden de los datos en la base de datos para que
                      encajen con la nueva estructura en config.<br>
                      <br>
                      Estructura actual según config:<br>
                      <?php
					  if(isset($contenidos[$_POST['tipoObj']]['fichas'][$_POST['id_ficha']])){
					  
					$tempObjetos = $contenidos[$_POST['tipoObj']]['fichas'][$_POST['id_ficha']];
					//echo "<font color=\"#FF0000\" size=\"2\"><strong>" . $contenidos[$_POST['tipoObj']]['nombre'] . "</strong></font><br>";
					echo "<font color=\"#000000\" size=\"1\"><strong>" . $contenidos[$_POST['tipoObj']]['fichas'][$_POST['id_ficha']]['nombre'] . "</strong></font>";
					echo "<pre class=\"status\">";
					while (list ($clave, $valor) = each ($contenidos[$_POST['tipoObj']]['fichas'][$_POST['id_ficha']]['campos'])) {
						
						echo "Id " . $clave . " - " . $valor['nombre'] . "  ········· '" . $valor['tipo'] . "'<br>";
						
					}
					echo "</pre>";
					
					}else{
					echo "<font color=\"#FF0000\" size=\"2\"><strong>La Ficha solicitada no existe !</strong></font><br>";
					}
					?>
                      <input name="selectAccionObj" type="hidden" id="selectAccionObj" value="<?php echo $_POST['selectAccionObj'] ?>">
                      </p>
                    </td>
                </tr>
                <?
				
				if($_POST['selectAccionObj'] == 2){ /// mover
				if(isset($contenidos[$_POST['tipoObj']]['fichas'][$_POST['id_ficha']])){
				?>
				<tr>
                  <td align="right" class="status"><strong>Id de Campo Anterior: </strong></td>
                  <td>&nbsp;</td>
                  <td class="status"><strong>Nuevo Id de Campo: </strong></td>
                  <td>&nbsp;</td>
                </tr>
				<?php
				
				for($i=0; $i<count($tempObjetos['campos']);$i++){
				?>
				<tr>
                  <td align="right" class="status">
                    <input name="idAnterior[]" type="text" class="box" value="<?php echo $i ?>" size="5" maxlength="5">
                  </td>
                  <td align="center" class="status">---&gt;</td>
                  <td class="status"><input name="idNuevo[]" type="text" value="<?php echo $i ?>" size="5" maxlength="5" class="box" tabindex="<?php echo $i+1 ?>"></td>
                  <td>&nbsp;</td>
                </tr>
				<?php
				}
				} // si existe la ficha
				?>
                <tr>
                  <td height="40" align="right" valign="bottom" class="status" style="padding-right:10"><input type="button" name="cancelar" value="Volver" class="bot" onClick="javascript: window.location='<?php echo $_SERVER['PHP_SELF'] . "?accion=modCat" ?>'"></td>
                  <td valign="bottom"><span class="status">
                    <?php
				if(isset($contenidos[$_POST['tipoObj']]['fichas'][$_POST['id_ficha']])){
				?>
					<input name="paso" type="hidden" id="paso" value="3">
					<input name="tipoObj" type="hidden" id="tipoObj" value="<?php echo $_POST['tipoObj'] ?>">
					<input name="id_ficha" type="hidden" id="id_ficha" value="<?php echo $_POST['id_ficha'] ?>">
                    <input name="Submit" type="submit" class="bot" value="Cambiar">
					<?php
				}
				?>
</span></td>
                  <td><span class="status">                  </span></td>
                  <td>&nbsp;</td>
                </tr>
				<?
				
				}else if($_POST['selectAccionObj'] == 0){ /// agregar
				
				if(isset($contenidos[$_POST['tipoObj']]['fichas'][$_POST['id_ficha']])){
				
				?>
                <tr>
                  <td colspan="3" align="center" class="status">
                    <select name="agregarArriba" class="box" id="agregarArriba">
                      <?php
						for($i=0; $i<count($tempObjetos['campos']);$i++){
						?>
					  <option value="<? echo $i ?>">Arriba de <? echo $i . " " . $tempObjetos['campos'][$i]['nombre'] ?></option>
					  <?php
					  }
					  ?>
					  <option value="<? echo $i ?>">Al final - id <? echo $i; ?></option>
                    </select>
                  </td>
                  <td>&nbsp;</td>
                </tr>
				<?php
				}
				?>
                <tr>
                  <td height="40" align="right" valign="bottom" class="status" style="padding-right:10"><input type="button" name="cancelar" value="Volver" class="bot" onClick="javascript: window.location='<?php echo $_SERVER['PHP_SELF'] . "?accion=modCat" ?>'"></td>
                  <td valign="bottom"><span class="status">
                    <?php
				if(isset($contenidos[$_POST['tipoObj']]['fichas'][$_POST['id_ficha']])){
				?>
					<input name="paso" type="hidden" id="paso" value="3">
					<input name="tipoObj" type="hidden" id="tipoObj" value="<?php echo $_POST['tipoObj'] ?>">
					<input name="id_ficha" type="hidden" id="id_ficha" value="<?php echo $_POST['id_ficha'] ?>">
                    <input name="Submit" type="submit" class="bot" value="Cambiar">
					<?php
				}
				?>
</span></td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
				<?

				}else if($_POST['selectAccionObj'] == 1){ /// quitar
				
				if(isset($contenidos[$_POST['tipoObj']]['fichas'][$_POST['id_ficha']])){
				
				?>
                <tr>
                  <td colspan="3" align="center" class="status">
                    <select name="quitar" class="box" id="quitar">
                      <?php
						for($i=0; $i<count($tempObjetos['campos']);$i++){
						?>
					  <option value="<? echo $i ?>">Quitar <? echo $i . " " . $tempObjetos['campos'][$i]['nombre'] ?></option>
					  <?php
					  }
					  ?>
                    </select>
                  </td>
                  <td>&nbsp;</td>
                </tr>
				<?php
				}
				?>
                <tr>
                  <td height="40" align="right" valign="bottom" class="status" style="padding-right:10"><input type="button" name="cancelar" value="Volver" class="bot" onClick="javascript: window.location='<?php echo $_SERVER['PHP_SELF'] . "?accion=modCat" ?>'"></td>
                  <td valign="bottom"><span class="status">
                    <?php
				if(isset($contenidos[$_POST['tipoObj']]['fichas'][$_POST['id_ficha']])){
				?>
					<input name="paso" type="hidden" id="paso" value="3">
					<input name="tipoObj" type="hidden" id="tipoObj" value="<?php echo $_POST['tipoObj'] ?>">
					<input name="id_ficha" type="hidden" id="id_ficha" value="<?php echo $_POST['id_ficha'] ?>">
                    <input name="Submit" type="submit" class="bot" value="Cambiar">
					<?php
				}
				?>
</span></td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
				<?

				}// fin quitar
				
				?>
                <tr>
                  <td align="right" class="status">&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td align="right" class="status">&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
              </form>
			  </table>
			<?php
			}elseif($_POST['paso'] == 3){
			?>
			<table width="100%"  border="0" cellspacing="2" cellpadding="0">
              <tr>
                  <td width="41%">&nbsp;</td>
                  <td width="19%">&nbsp;</td>
                  <td width="35%">&nbsp;</td>
                  <td width="5%">&nbsp;</td>
                </tr>
                <tr valign="top">
                  <td height="60" colspan="4" class="menu_categorias"><strong>Modificar
                      estructura de categorias</strong> - Paso 3.<br>
                      <br>
                      <font size="+1"><strong>Tarea realizada.</strong></font></td>
                </tr>
                <tr valign="top">
                  <td colspan="4" class="menu_categorias">&nbsp;</td>
                </tr>
			  </table>
			<?php
			}
			?>
			<?php
			
			//////////////////////////////////////////////////////////////////////////////
			//////////////////////////////////////////////////////////////////////////////
			} // fin si accion modCat
			//////////////////////////////////////////////////////////////////////////////
			//////////////////////////////////////////////////////////////////////////////
			
			
			
			if(isset($_GET['accion']) && $_GET['accion'] == "modUsr"){
			//////////////////////////////////////////////////////////////////////////////
			//////////////////////////////////////////////////////////////////////////////
			?>
			<?php
			if(!isset($_POST['paso']) || $_POST['paso'] < 2){
			?>
			<table width="100%"  border="0" cellspacing="2" cellpadding="0">
              <form name="form1" method="post" action="<?php echo $_SERVER['PHP_SELF'] . "?accion=modUsr" ?>">
			  <tr>
                <td width="41%">&nbsp;</td>
                <td width="19%">&nbsp;</td>
                <td width="35%">&nbsp;</td>
                <td width="5%">&nbsp;</td>
              </tr>
              <tr valign="top">
                <td height="60" colspan="4" class="menu_categorias"><strong>Modificar estructura de clientes</strong> - Paso 1.<br>
                  <br>
				Modificar
                  el orden de los datos en la base de datos para
                  que encajen con la nueva estructura en config.</td>
                </tr>
			  <tr>
                <td align="right" class="status">Id de Cliente: </td>
                <td><input name="tipoObj" type="text" id="tipoObj" value="0" size="5" maxlength="5" class="box"></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
			  <tr>
                <td align="right" class="status">Acci&oacute;n: </td>
                <td>
                  <select name="selectAccionObj" class="box" id="selectAccionObj">
                    <option value="0" selected>Agregar Campo</option>
                    <option value="1">Quitar Campo</option>
                    <option value="2">Mover Campos</option>
                  </select>
                </td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
              <tr>
                <td align="right" class="status">&nbsp;</td>
                <td><span class="status">
                  <input name="paso" type="hidden" id="paso" value="2">
                  <br>                  
                  <input name="Submit" type="submit" class="bot" value="Siguiente / Preview">
</span></td>
                <td><span class="status">
                </span></td>
                <td>&nbsp;</td>
              </tr>
              </form>
            </table>
			<?php
			}elseif($_POST['paso'] == 2){
			?>
			<table width="100%"  border="0" cellspacing="2" cellpadding="0">
              <form name="form1" method="post" action="<?php echo $_SERVER['PHP_SELF'] . "?accion=modUsr&accionPaso=modUsr" ?>">
                <tr>
                  <td width="39%">&nbsp;</td>
                  <td width="15%">&nbsp;</td>
                  <td width="36%">&nbsp;</td>
                  <td width="10%">&nbsp;</td>
                </tr>
                <tr valign="top">
                  <td height="40" colspan="4" class="menu_categorias">
                    <p><strong>Modificar estructura de clientes</strong> - Paso 2.<br>
                        <br>
				    Modificar
                      el orden de los datos en la base de datos para que
                      encajen con la nueva estructura en config.<br>
                      <br>
                      Estructura actual según config:<br>
                      <?php
					  if(isset($clientes[$_POST['tipoObj']])){
					  
					$tempObjetos = $clientes[$_POST['tipoObj']];
					echo "<pre class=\"status\">";
					while (list ($clave, $valor) = each ($clientes[$_POST['tipoObj']]['campos'])) {
						
						echo "Id " . $clave . " - " . $valor['nombre'] . "  ········· '" . $valor['tipo'] . "'<br>";
						
					}
					echo "</pre>";
					
					}else{
					echo "<font color=\"#FF0000\" size=\"2\"><strong>El tipo de Cliente solicitado no existe !</strong></font><br>";
					}
					?>
                      <input name="selectAccionObj" type="hidden" id="selectAccionObj" value="<?php echo $_POST['selectAccionObj'] ?>">
                      </p>
                    </td>
                </tr>
                <?
				
				if($_POST['selectAccionObj'] == 2){ /// mover
				if(isset($clientes[$_POST['tipoObj']])){
				?>
				<tr>
                  <td align="right" class="status"><strong>Id de Campo Anterior: </strong></td>
                  <td>&nbsp;</td>
                  <td class="status"><strong>Nuevo Id de Campo: </strong></td>
                  <td>&nbsp;</td>
                </tr>
				<?php
				
				for($i=0; $i<count($tempObjetos['campos']);$i++){
				?>
				<tr>
                  <td align="right" class="status">
                    <input name="idAnterior[]" type="text" class="box" value="<?php echo $i ?>" size="5" maxlength="5">
                  </td>
                  <td align="center" class="status">---&gt;</td>
                  <td class="status"><input name="idNuevo[]" type="text" value="<?php echo $i ?>" size="5" maxlength="5" class="box" tabindex="<?php echo $i+1 ?>"></td>
                  <td>&nbsp;</td>
                </tr>
				<?php
				}
				} // si existe la ficha
				?>
                <tr>
                  <td height="40" align="right" valign="bottom" class="status" style="padding-right:10"><input type="button" name="cancelar" value="Volver" class="bot" onClick="javascript: window.location='<?php echo $_SERVER['PHP_SELF'] . "?accion=modUsr" ?>'"></td>
                  <td valign="bottom"><span class="status">
                    <?php
				if(isset($clientes[$_POST['tipoObj']])){
				?>
					<input name="paso" type="hidden" id="paso" value="3">
					<input name="tipoObj" type="hidden" id="tipoObj" value="<?php echo $_POST['tipoObj'] ?>">
                    <input name="Submit" type="submit" class="bot" value="Cambiar">
					<?php
				}
				?>
</span></td>
                  <td><span class="status">                  </span></td>
                  <td>&nbsp;</td>
                </tr>
				<?
				
				}else if($_POST['selectAccionObj'] == 0){ /// agregar
				
				if(isset($clientes[$_POST['tipoObj']])){
				
				?>
                <tr>
                  <td colspan="3" align="center" class="status">
                    <select name="agregarArriba" class="box" id="agregarArriba">
                      <?php
						for($i=0; $i<count($tempObjetos['campos']);$i++){
						?>
					  <option value="<? echo $i ?>">Arriba de <? echo $i . " " . $tempObjetos['campos'][$i]['nombre'] ?></option>
					  <?php
					  }
					  ?>
					  <option value="<? echo $i ?>">Al final - id <? echo $i; ?></option>
                    </select>
                  </td>
                  <td>&nbsp;</td>
                </tr>
				<?php
				}
				?>
                <tr>
                  <td height="40" align="right" valign="bottom" class="status" style="padding-right:10"><input type="button" name="cancelar" value="Volver" class="bot" onClick="javascript: window.location='<?php echo $_SERVER['PHP_SELF'] . "?accion=modUsr" ?>'"></td>
                  <td valign="bottom"><span class="status">
                    <?php
				if(isset($clientes[$_POST['tipoObj']])){
				?>
					<input name="paso" type="hidden" id="paso" value="3">
					<input name="tipoObj" type="hidden" id="tipoObj" value="<?php echo $_POST['tipoObj'] ?>">
                    <input name="Submit" type="submit" class="bot" value="Cambiar">
					<?php
				}
				?>
</span></td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
				<?

				}else if($_POST['selectAccionObj'] == 1){ /// quitar
				
				if(isset($clientes[$_POST['tipoObj']])){
				
				?>
                <tr>
                  <td colspan="3" align="center" class="status">
                    <select name="quitar" class="box" id="quitar">
                      <?php
						for($i=0; $i<count($tempObjetos['campos']);$i++){
						?>
					  <option value="<? echo $i ?>">Quitar <? echo $i . " " . $tempObjetos['campos'][$i]['nombre'] ?></option>
					  <?php
					  }
					  ?>
                    </select>
                  </td>
                  <td>&nbsp;</td>
                </tr>
				<?php
				}
				?>
                <tr>
                  <td height="40" align="right" valign="bottom" class="status" style="padding-right:10"><input type="button" name="cancelar" value="Volver" class="bot" onClick="javascript: window.location='<?php echo $_SERVER['PHP_SELF'] . "?accion=modUsr" ?>'"></td>
                  <td valign="bottom"><span class="status">
                    <?php
				if(isset($clientes[$_POST['tipoObj']])){
				?>
					<input name="paso" type="hidden" id="paso" value="3">
					<input name="tipoObj" type="hidden" id="tipoObj" value="<?php echo $_POST['tipoObj'] ?>">
                    <input name="Submit" type="submit" class="bot" value="Cambiar">
					<?php
				}
				?>
</span></td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
				<?

				}// fin quitar
				
				?>
                <tr>
                  <td align="right" class="status">&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td align="right" class="status">&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
              </form>
			  </table>
			<?php
			}elseif($_POST['paso'] == 3){
			?>
			<table width="100%"  border="0" cellspacing="2" cellpadding="0">
              <tr>
                  <td width="41%">&nbsp;</td>
                  <td width="19%">&nbsp;</td>
                  <td width="35%">&nbsp;</td>
                  <td width="5%">&nbsp;</td>
                </tr>
                <tr valign="top">
                  <td height="60" colspan="4" class="menu_categorias"><strong>Modificar
                      estructura de clientes</strong> - Paso 3.<br>
                      <br>
                      <font size="+1"><strong>Tarea realizada.</strong></font></td>
                </tr>
                <tr valign="top">
                  <td colspan="4" class="menu_categorias">&nbsp;</td>
                </tr>
			  </table>
			<?php
			}
			?>
			<?php
			
			//////////////////////////////////////////////////////////////////////////////
			//////////////////////////////////////////////////////////////////////////////
			} // fin si accion modUsr
			//////////////////////////////////////////////////////////////////////////////
			//////////////////////////////////////////////////////////////////////////////
			
			?>
			</td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td background="../control_images/div_hor_pie.gif"><img src="../control_images/div_hor_pie.gif" width="12" height="2"></td>
      </tr>
      <tr>
        <td background="../control_images/pie.jpg" style="background-repeat:repeat-x"><? include("../includes/pie.php"); ?></td>
      </tr>
    </table></td>
    <td background="../control_images/som_5.jpg">&nbsp;</td>
  </tr>
  <tr>
    <td><img src="../control_images/som_6.jpg" width="8" height="9"></td>
    <td background="../control_images/som_7.jpg"><img src="../control_images/som_7.jpg" width="8" height="9"></td>
    <td><img src="../control_images/som_8.jpg" width="8" height="9"></td>
  </tr>
</table>
</body>
</html>
