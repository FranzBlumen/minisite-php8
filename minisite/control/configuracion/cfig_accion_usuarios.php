<?php
if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "itemUsuarios") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "itemUsuarios")){
	
if(!empty($_POST['tipoList'])){
	
	$id_traduccion = $_POST['id_traduccion'];
	
}else{
	
	$id_traduccion = $_GET['id_traduccion'];
	
}
	
	
if(isset($_POST['accion_itemUsuarios']) && $_POST['accion_itemUsuarios'] == "activar_user" && tienePermisos("CONFIGURACION", "usuarios", 0, "E")){
	$arrItems = isset($_POST['itemUsuarios']) ? $_POST['itemUsuarios'] : "";
	if (is_array($arrItems) AND count($arrItems) > 0){
		for ($i = 0;$i < count($arrItems);$i++){
			activar(preDB . "usuarios", "id_usuario", $arrItems[$i], 1);
			
			$rs = $conn->Execute("SELECT user FROM " . preDB . "usuarios WHERE id_usuario = " . $arrItems[$i]);
			$nombre = $rs->fields['user'];
			$rs->Close();
			logs("Activó al usuario " . $nombre);
		}
		echo "<VSD_MSGOK><".msg_elementos_publicados."></VSD_MSGOK>";
		
	}
}
if(isset($_POST['accion_itemUsuarios']) && $_POST['accion_itemUsuarios'] == "desactivar_user" && tienePermisos("CONFIGURACION", "usuarios", 0, "E")){
	$arrItems = isset($_POST['itemUsuarios']) ? $_POST['itemUsuarios'] : "";
	if (is_array($arrItems) AND count($arrItems) > 0){
		for ($i = 0;$i < count($arrItems);$i++){
			activar(preDB . "usuarios", "id_usuario", $arrItems[$i], 0);
			
			$rs = $conn->Execute("SELECT user FROM " . preDB . "usuarios WHERE id_usuario = " . $arrItems[$i]);
			$nombre = $rs->fields['user'];
			$rs->Close();
			logs("Desactivó al usuario " . $nombre);
		}
		echo "<VSD_MSGOK><".msg_elementos_borrador."></VSD_MSGOK>";		
	}
}

if(isset($_GET['accion']) && $_GET['accion'] == "activar_user" && tienePermisos("CONFIGURACION", "usuarios", 0, "E")){
	activar(preDB . "usuarios", "id_usuario", $_GET['id_item'], 1);
	
	$rs = $conn->Execute("SELECT user FROM " . preDB . "usuarios WHERE id_usuario = " . $_GET['id_item']);
	$nombre = $rs->fields['user'];
	$rs->Close();
	logs("Activó al usuario " . $nombre);
	
	echo "<VSD_MSGOK><".msg_usuarioPublicado."></VSD_MSGOK>";
}

if(isset($_GET['accion']) && $_GET['accion'] == "desactivar_user" && tienePermisos("CONFIGURACION", "usuarios", 0, "E")){
	activar(preDB . "usuarios", "id_usuario", $_GET['id_item'], 0);
	
	$rs = $conn->Execute("SELECT user FROM " . preDB . "usuarios WHERE id_usuario = " . $_GET['id_item']);
	$nombre = $rs->fields['user'];
	$rs->Close();
	logs("Desactivó al usuario " . $nombre);
	
	echo "<VSD_MSGOK><".msg_usuarioBorrador."></VSD_MSGOK>";
}

if(isset($_GET['accion']) && $_GET['accion'] == "borrar_user" && tienePermisos("CONFIGURACION", "usuarios", 0, "B")){
	
	$rs = $conn->Execute("SELECT user FROM " . preDB . "usuarios WHERE id_usuario = " . $_GET['id_item']);
	$nombre = $rs->fields['user'];
	$rs->Close();
	
	
	borrar(preDB . "usuarios", "id_usuario", $_GET['id_item']);
	borrar(preDB . "usuarios_asignacion", "id_usuario", $_GET['id_item']);
	borrar(preDB . "usuarios_traduccion", "id_usuario", $_GET['id_item']);
	
	if(NIVEL_PERMISOS == "avanzado"){
		borrar(preDB . "usuarios_perfiles_asignacion", "usuarios_perfiles_asignacion_id_usuario", $_GET['id_item']);
	}else{
		borrar(preDB . "usuarios_permisos", "id_usuario", $_GET['id_item']);
	}
	borrar(preDB . "news_grupos_asignacion", "id_usuario", $_GET['id_item']);
	
	logs("Eliminó al usuario " . $nombre);
	
	echo "<VSD_MSGOK><".msg_usuarioEliminado."></VSD_MSGOK>";
}
if(isset($_POST['accion_itemUsuarios']) && $_POST['accion_itemUsuarios'] == "borrar_user" && tienePermisos("CONFIGURACION", "usuarios", 0, "B")){
	$arrItems = isset($_POST['itemUsuarios']) ? $_POST['itemUsuarios'] : "";
	if (is_array($arrItems) AND count($arrItems) > 0){
		for ($i = 0;$i < count($arrItems);$i++){
			
			$rs = $conn->Execute("SELECT user FROM " . preDB . "usuarios WHERE id_usuario = " . $arrItems[$i]);
			$nombre = $rs->fields['user'];
			$rs->Close();
			
			borrar(preDB . "usuarios", "id_usuario", $arrItems[$i]);
			borrar(preDB . "usuarios_asignacion", "id_usuario", $arrItems[$i]);
			borrar(preDB . "usuarios_traduccion", "id_usuario", $arrItems[$i]);
			
			if(NIVEL_PERMISOS == "avanzado"){
				borrar(preDB . "usuarios_perfiles_asignacion", "usuarios_perfiles_asignacion_id_usuario", $arrItems[$i]);
			}else{
				borrar(preDB . "usuarios_permisos", "id_usuario", $arrItems[$i]);
			}
			borrar(preDB . "news_grupos_asignacion", "id_usuario", $arrItems[$i]);
			
			logs("Eliminó al usuario " . $nombre);
			
		}
		echo "<VSD_MSGOK><".msg_elementos_eliminados."></VSD_MSGOK>";
	}
}

	
	
	$campos[0]["nombre"] = "nombre";
	$campos[0]["etiqueta"] = tex_nombre;
	$campos[0]["class"] = "menu_sub";
	if(tienePermisos("CONFIGURACION", "usuarios", 0, "E")){
		$campos[0]["class"] = "link";
		$campos[0]["url"] = "configuracion.php?modAccion=CFIG_USUARIOS&accion=editar_user";
	}
	$campos[0]["etiquetaListado"] = 1;
	
	$campos[1]["nombre"] = "apellido";
	$campos[1]["etiqueta"] = tex_apellido;
	$campos[1]["class"] = "menu_sub";
	if(tienePermisos("CONFIGURACION", "usuarios", 0, "E")){
		$campos[1]["class"] = "link";
		$campos[1]["url"] = "configuracion.php?modAccion=CFIG_USUARIOS&accion=editar_user";
	}
	$campos[1]["etiquetaListado"] = 1;
	
	$campos[2]["nombre"] = "user";
	$campos[2]["etiqueta"] = tex_usuario;
	$campos[2]["class"] = "etiquetas";
	$campos[2]["etiquetaListado"] = 1;
	
	$campos[3]["nombre"] = "pass";
	$campos[3]["etiqueta"] = tex_contrasenia;
	
	$campos[4]["nombre"] = "email";
	$campos[4]["etiqueta"] = tex_email;
	
	$campos[5]["nombre"] = "fecha_alta";
	$campos[5]["etiqueta"] = fra_fecha_alta;
	$campos[5]["class"] = "parrafo";
	$campos[5]["tipo"] = "date";
	$campos[5]["etiquetaListado"] = 1;
	
	if(tienePermisos("CONFIGURACION", "usuarios", 0, "E")){
		$acciones["editar"] = "configuracion.php?modAccion=CFIG_USUARIOS&accion=editar_user";
		$acciones["activar"] = "_user";
	}
	if(tienePermisos("CONFIGURACION", "usuarios", 0, "B")){
		$acciones["borrar"] = "_user";
	}
	
	if(tienePermisos("CONFIGURACION", "usuarios", 0, "B")){
		$acciones_pie["borrar"] = "_user";
	}
	if(tienePermisos("CONFIGURACION", "usuarios", 0, "E")){
		$acciones_pie["activar"] = "_user";
		$acciones_pie["desactivar"] = "_user";
	}
	
	
	$consulta["tabla"] = preDB . "usuarios";
	if($permisos['level'] == "admin" || $permisos['level'] == "root"){
		$consulta["parametros"] = "(level = 'user' OR level = 'admin')";
	}else{
		$consulta["parametros"] = "level = 'user'";
	}
	
	$param['identificadorListado'] = "itemUsuarios";
	$param['identificadorSolapa'] = "";
	$param['ordenTipo'] = "ASC";
	$param['titulo'] = tex_usuarios;
	
	if(!isset($acciones)){
		$acciones = array();
	}
	if(!isset($acciones_pie)){
		$acciones_pie = array();
	}
	listado($consulta, $campos, $acciones, $acciones_pie, $param);
	





}














if(tienePermisos("CONFIGURACION", "usuarios", 0, "C") && ((isset($_POST['publicar_usr']) && $_POST['publicar_usr'] === "true") || (isset($_POST['borrador_usr']) && $_POST['borrador_usr'] === "true"))){

	
	$msgError = "";
	$emailRepetido = false;
	$usuarioRepetido = false;
	$emailCheck = $_POST['email'];
	$userCheck = $_POST['user'];
	$id_usuario = !empty($_POST['id_usuario']) ? $_POST['id_usuario'] : 0;
	if(!empty($emailCheck)){
		$emailRepetido = chequearEmailUsado($emailCheck, $id_usuario, 0);
	}
	$usuarioRepetido = chequearUsuarioUsado($userCheck, $id_usuario, 0);
	if(!$emailRepetido && !$usuarioRepetido){ /// si el email no esta repetido
	
	
	
	
	if(isset($_POST['accion_u']) && $_POST['accion_u'] == "alta_u"){

    $rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = -1");
    $array_add = array();
		$array_add["nombre"] = $_POST['nombre'];
		$array_add["apellido"] = $_POST['apellido'];
		$array_add["email"] = trim($_POST['email']);
		$array_add["user"] = trim($_POST['user']);
		$array_add["pass"] = md5($_POST['pass']);
		$array_add["idioma"] = (!empty($_SESSION['sess_idioma'])) ? $_SESSION['sess_idioma'] : 1;
		$array_add["fecha_alta"] = date("Y-m-d");
		$array_add["fecha_modificacion"] = date("Y-m-d");
		if(isset($_POST['borrador_usr']) && $_POST['borrador_usr'] === "true"){
			$array_add["activa"] = 0;
		}else if(isset($_POST['publicar_usr']) && $_POST['publicar_usr'] === "true"){
			$array_add["activa"] = 1;
		}
		if(!empty($_POST['level'])){
			$array_add["level"] = $_POST['level'];
		}
    $insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
    $conn->Execute($insertSQL);
	$id_user = $conn->Insert_ID();
    $rs->Close();
	
	
	if(!empty($id_user))
	{

		$id_multiple = time();
		
			$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_multiple = -1");
			$array_add = array();
			$array_add["id_usuario"] = $id_user;
			$array_add["id_multiple"] = $id_multiple;
			$array_add["id_ficha"] = 0;
			$array_add["dato"] = "";
			$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
			$conn->Execute($insertSQL);
			$rs->Close();
		
	}
	
	
	//exit;
	logs("Creó el usuario " . $_POST['user']);

	$msg = urlencode (msg_datos_guardados);
	header("location:" . $_SERVER['PHP_SELF'] . "?msgx=$msg");
	exit;


	}else if(isset($_POST['accion_u']) && $_POST['accion_u'] == "editar_u" && !empty($_POST['id_usuario'])){


    $rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $_POST['id_usuario']);
    if(!$rs->RecordCount() > 0){
		$rs->Close();
		header("location:configuracion.php?modAccion=CFIG_USUARIOS");
		exit;
	}
	$array_add = array();
		$array_add["nombre"] = $_POST['nombre'];
		$array_add["apellido"] = $_POST['apellido'];
		$array_add["email"] = trim($_POST['email']);
		$array_add["user"] = trim($_POST['user']);
		if(!empty($_POST['pass'])){
		$array_add["pass"] = md5($_POST['pass']);
		}
		if(isset($_POST['borrador_usr']) && $_POST['borrador_usr'] === "true"){
			$array_add["activa"] = 0;
		}else if(isset($_POST['publicar_usr']) && $_POST['publicar_usr'] === "true"){
			$array_add["activa"] = 1;
		}
		$array_add["fecha_modificacion"] = date("Y-m-d");
		if(!empty($_POST['level'])){
			$array_add["level"] = $_POST['level'];
		}
    $insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
    $conn->Execute($insertSQL);
    $rs->Close();

	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_usuario = " . $_POST['id_usuario']);
	if(!$rs->RecordCount() > 0){
		$id_multiple = time();
		$array_add = array();
		$array_add["id_usuario"] = $_POST['id_usuario'];
		$array_add["id_multiple"] = $id_multiple;
		$array_add["id_ficha"] = 0;
		$array_add["dato"] = "";
		$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
		$conn->Execute($insertSQL);
	}
	$rs->Close();
	

	logs("Modificó al usuario " . $_POST['user']);
	
	$msg = urlencode (msg_datos_guardados);
	header("location:" . $_SERVER['PHP_SELF'] . "?msgx=$msg");
	exit;

	}
	
	}else{ //// fin si usuario y email no repetido
		
		$_GET['msg'] = "";
		if($emailRepetido){
			$_GET['msg'] .= urlencode(cfig_msg_email_repetido) . "<br>";
		}
		if($usuarioRepetido){
			$_GET['msg'] .= urlencode(cfig_msg_usuario_repetido) . "<br>";
		}
		
		if(isset($_POST['accion_u']) && $_POST['accion_u'] == "editar_u"){
			$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_permisos WHERE id_usuario = " . $_POST['id_usuario']);
			if($rs->RecordCount() > 0){
				while(!$rs->EOF){
					$_POST['permiso_' . $rs->fields['modulo']] = 1;
					$rs->MoveNext();
				}
			}
			$rs->Close();
		}
	
	}
	
	
}


if(isset($_GET['accion']) && $_GET['accion'] == "editar_user" && tienePermisos("CONFIGURACION", "usuarios", 0, "E")){

	$id_user = $_GET['id_usuario'];
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $id_user);
	if(!$rs->RecordCount() > 0){
		$rs->Close();
		header("location:configuracion.php?modAccion=CFIG_USUARIOS");
		exit;
	}
	
	$_POST['nombre'] = $rs->fields['nombre'];
	$_POST['apellido'] = $rs->fields['apellido'];
	$_POST['user'] = $rs->fields['user'];
	$_POST['email'] = $rs->fields['email'];
	$_POST['level'] = $rs->fields['level'];

	$_POST['id_usuario'] = $id_user;
	$rs->Close();

	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_permisos WHERE id_usuario = " . $id_user);
	if($rs->RecordCount() > 0){
		while(!$rs->EOF){
			$_POST['permiso_' . $rs->fields['modulo']] = 1;
			$rs->MoveNext();
		}
	}
	$rs->Close();

}


?>
