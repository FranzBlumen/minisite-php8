<?php
if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "itemUsuariosPerm") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "itemUsuariosPerm")){
	
if(!empty($_POST['tipoList'])){
	
	$id_traduccion = $_POST['id_traduccion'];
	
}else{
	
	$id_traduccion = $_GET['id_traduccion'];
	
}
	
	
	$campos[0]["nombre"] = "nombre";
	$campos[0]["etiqueta"] = tex_nombre;
	$campos[0]["class"] = "menu_sub";
	$campos[0]["class"] = "link";
	$campos[0]["url"] = "configuracion.php?modAccion=CFIG_PERMISOS&accion=editar_user";
	$campos[0]["etiquetaListado"] = 1;
	
	$campos[1]["nombre"] = "apellido";
	$campos[1]["etiqueta"] = tex_apellido;
	$campos[1]["class"] = "menu_sub";
	$campos[1]["class"] = "link";
	$campos[1]["url"] = "configuracion.php?modAccion=CFIG_PERMISOS&accion=editar_user";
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
	
	$acciones["editar"] = "configuracion.php?modAccion=CFIG_PERMISOS&accion=editar_user";
	
	$consulta["tabla"] = preDB . "usuarios";
	$consulta["parametros"] = "level = 'user'";
	
	
	$param['identificadorListado'] = "itemUsuarios";
	$param['identificadorSolapa'] = "";
	$param['ordenTipo'] = "ASC";
	$param['titulo'] = tex_usuarios;

	$acciones_pie = array();

	listado($consulta, $campos, $acciones, $acciones_pie, $param);
	






}









if(isset($_GET['accion']) && $_GET['accion'] == "editar_user"){
	
	$id_user = (int) $_GET['id_usuario'];
	$_POST['id_usuario'] = $id_user;
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios," . preDB . "usuarios_permisos WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_permisos.id_usuario AND " . preDB . "usuarios_permisos.id_usuario = " . $id_user);
	if($rs->RecordCount() > 0){
	$_POST['nombre'] = $rs->fields['nombre'];
	$_POST['apellido'] = $rs->fields['apellido'];
	$_POST['user'] = $rs->fields['user'];
	$_POST['level'] = $rs->fields['level'];
		while(!$rs->EOF){

			$arrayPermisosConf[$rs->fields['modulo']][$rs->fields['tipo']][$rs->fields['ID']] = $rs->fields['permiso'];
			$rs->MoveNext();
			
		}
	}else{
		$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $id_user);
		$_POST['nombre'] = $rs->fields['nombre'];
		$_POST['apellido'] = $rs->fields['apellido'];
		$_POST['user'] = $rs->fields['user'];
		$_POST['level'] = $rs->fields['level'];
	}
	$rs->Close();
}

function guardarPermisos($param = array()){
	
	global $conn;
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_permisos WHERE id_permiso = -1");
	$array_add = array();
		$array_add["id_usuario"] = $param['id_user'];
		$array_add["modulo"] = $param['modulo'];
		$array_add["tipo"] = $param['tipo'];
		if(isset($param['ID'])){
			$array_add["ID"] = $param['ID'];
		}
		$array_add["permiso"] = $param['permiso'];
	$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
	$conn->Execute($insertSQL);
   	$rs->Close();
	
}

if(isset($_POST['guardar_permisos']) && $_POST['guardar_permisos'] === "true"){
	
	//$arrItems = $_POST['permiso'];
	$id_user = (int) $_POST['id_usuario'];
	
	
	
	///////////////////// CONFIGURACION //////////////////////////////////////
	
	$rs = $conn->Execute("DELETE FROM " . preDB . "usuarios_permisos WHERE id_usuario = " . $id_user . " AND modulo = 'CONFIGURACION'");
	$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "usuarios_permisos");

	//////////////////////////////////////////////
	$permiso = "";
	$arrPerfil = isset($_POST['perfil']) ? $_POST['perfil'] : "";
	if (is_array($arrPerfil) AND count($arrPerfil) > 0){
		//for ($i = 0;$i <= count($arrPerfil);$i++){
		while(list($i, $valor) = each($arrPerfil)){
			$permiso .= (isset($arrPerfil[$i])) ? $arrPerfil[$i] : "";
		}
		$tipo = "perfil";
	}
	if($permiso != ""){
		$param = array();
		$param['id_user'] = $id_user;
		$param['modulo'] = "CONFIGURACION";
		$param['tipo'] = $tipo;
		$param['permiso'] = $permiso;
		guardarPermisos($param);
	}
	
	//////////////////////////////////////////////
	$permiso = "";
	$arrPerfil = isset($_POST['usuarios']) ? $_POST['usuarios'] : "";
	if (is_array($arrPerfil) AND count($arrPerfil) > 0){
		//for ($i = 0;$i <= count($arrPerfil);$i++){
		while(list($i, $valor) = each($arrPerfil)){
			$permiso .= (isset($arrPerfil[$i])) ? $arrPerfil[$i] : "";
		}
		$tipo = "usuarios";
	}
	if($permiso != ""){
		$param = array();
		$param['id_user'] = $id_user;
		$param['modulo'] = "CONFIGURACION";
		$param['tipo'] = $tipo;
		$param['permiso'] = $permiso;
		guardarPermisos($param);
	}
	
	//////////////////////////////////////////////
	$permiso = "";
	$arrPerfil = isset($_POST['idiomas']) ? $_POST['idiomas'] : "";
	if (is_array($arrPerfil) AND count($arrPerfil) > 0){
		//for ($i = 0;$i <= count($arrPerfil);$i++){
		while(list($i, $valor) = each($arrPerfil)){
			$permiso .= (isset($arrPerfil[$i])) ? $arrPerfil[$i] : "";
		}
		$tipo = "idiomas";
	}
	if($permiso != ""){
		$param = array();
		$param['id_user'] = $id_user;
		$param['modulo'] = "CONFIGURACION";
		$param['tipo'] = $tipo;
		$param['permiso'] = $permiso;
		guardarPermisos($param);
	}
	
	//////////////////////////////////////////////
	$permiso = "";
	$arrPerfil = isset($_POST['backups']) ? $_POST['backups'] : "";
	if (is_array($arrPerfil) AND count($arrPerfil) > 0){
		//for ($i = 0;$i <= count($arrPerfil);$i++){
		while(list($i, $valor) = each($arrPerfil)){
			$permiso .= (isset($arrPerfil[$i])) ? $arrPerfil[$i] : "";
		}
		$tipo = "backups";
	}
	if($permiso != ""){
		$param = array();
		$param['id_user'] = $id_user;
		$param['modulo'] = "CONFIGURACION";
		$param['tipo'] = $tipo;
		$param['permiso'] = $permiso;
		guardarPermisos($param);
	}
	
	
	//////////////////////////////////////////////
	$permiso = "";
	$arrPerfil = isset($_POST['logs']) ? $_POST['logs'] : "";
	if (is_array($arrPerfil) AND count($arrPerfil) > 0){
		//for ($i = 0;$i <= count($arrPerfil);$i++){
		while(list($i, $valor) = each($arrPerfil)){
			$permiso .= (isset($arrPerfil[$i])) ? $arrPerfil[$i] : "";
		}
		$tipo = "logs";
	}
	if($permiso != ""){
		$param = array();
		$param['id_user'] = $id_user;
		$param['modulo'] = "CONFIGURACION";
		$param['tipo'] = $tipo;
		$param['permiso'] = $permiso;
		guardarPermisos($param);
	}
	
	
	
	
	///////////////////// CLIENTES //////////////////////////////////////
	
	$rs = $conn->Execute("DELETE FROM " . preDB . "usuarios_permisos WHERE id_usuario = " . $id_user . " AND modulo = 'CLIENTES'");
	$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "usuarios_permisos");

	
	//////////////////////////////////////////////
	$permiso = "";
	$arrPerfil = isset($_POST['clientes']) ? $_POST['clientes'] : "";
	if (is_array($arrPerfil) AND count($arrPerfil) > 0){
		//for ($i = 0;$i <= count($arrPerfil);$i++){
		while(list($i, $valor) = each($arrPerfil)){
			if(isset($arrPerfil[$i])){
			for ($j = 0;$j <= count($arrPerfil[$i]);$j++){
				
				$permiso .= (isset($arrPerfil[$i][$j])) ? $arrPerfil[$i][$j] : "";
				
			}
			$tipo = "clientes";
			if($permiso != ""){
				$param = array();
				$param['id_user'] = $id_user;
				$param['modulo'] = "CLIENTES";
				$param['tipo'] = $tipo;
				$param['ID'] = $i;
				$param['permiso'] = $permiso;
				guardarPermisos($param);
				$permiso = "";
			}
			}
		}
		
	}
	
	
	
	
	///////////////////// CONTENIDO //////////////////////////////////////
	if(is_file("../control/contenido/config.php")){
	
	$rs = $conn->Execute("DELETE FROM " . preDB . "usuarios_permisos WHERE id_usuario = " . $id_user . " AND modulo = 'CONTENIDO'");
	$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "usuarios_permisos");

	//////////////////////////////////////////////
	$permiso = "";
	$arrGrupo = isset($_POST['grupos']) ? $_POST['grupos'] : "";
	if (is_array($arrGrupo) AND count($arrGrupo) > 0){
		//for ($i = 0;$i <= count($arrGrupo);$i++){
		while(list($i, $valor) = each($arrGrupo)){
			if(isset($arrGrupo[$i])){
			for ($j = 0;$j <= count($arrGrupo[$i]);$j++){
				
				$permiso .= (isset($arrGrupo[$i][$j])) ? $arrGrupo[$i][$j] : "";
				
			}
			$tipo = "grupos";
			if($permiso != ""){
				$param = array();
				$param['id_user'] = $id_user;
				$param['modulo'] = "CONTENIDO";
				$param['tipo'] = $tipo;
				$param['ID'] = $i;
				$param['permiso'] = $permiso;
				guardarPermisos($param);
				$permiso = "";
			}
			}
		}
		
	}
	
	//////////////////////////////////////////////
	$permiso = "";
	$arrGrupo = isset($_POST['objetos']) ? $_POST['objetos'] : "";
	if (is_array($arrGrupo) AND count($arrGrupo) > 0){
		//for ($i = 0;$i <= count($arrGrupo);$i++){
		while(list($i, $valor) = each($arrGrupo)){
			if(isset($arrGrupo[$i])){
			for ($j = 0;$j <= count($arrGrupo[$i]);$j++){
				
				$permiso .= (isset($arrGrupo[$i][$j])) ? $arrGrupo[$i][$j] : "";
				
			}
			
			$tipo = "objetos";
			if($permiso != ""){
				$param = array();
				$param['id_user'] = $id_user;
				$param['modulo'] = "CONTENIDO";
				$param['tipo'] = $tipo;
				$param['ID'] = $i;
				$param['permiso'] = $permiso;
				guardarPermisos($param);
				$permiso = "";
			}
			}
		}
		
	}
	//////////////////////////////////////////////
	$permiso = "";
	$arrEncuesta = isset($_POST['encuestas']) ? $_POST['encuestas'] : "";
	if (is_array($arrEncuesta) AND count($arrEncuesta) > 0){
		//for ($i = 0;$i <= count($arrEncuesta);$i++){
		while(list($i, $valor) = each($arrEncuesta)){
			$permiso .= (isset($arrEncuesta[$i])) ? $arrEncuesta[$i] : "";
		}
		$tipo = "encuestas";
	}
	if($permiso != ""){
		$param = array();
		$param['id_user'] = $id_user;
		$param['modulo'] = "CONTENIDO";
		$param['tipo'] = $tipo;
		$param['permiso'] = $permiso;
		guardarPermisos($param);
	}
	
	
	}
	///////////////////// NEWSLETTER //////////////////////////////////////
	if(is_file("../control/newsletter/config.php")){
	
	
	
	
	$rs = $conn->Execute("DELETE FROM " . preDB . "usuarios_permisos WHERE id_usuario = " . $id_user . " AND modulo = 'NEWSLETTER'");
	$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "usuarios_permisos");

	//////////////////////////////////////////////
	$permiso = "";
	$arrPerfil = isset($_POST['newsgrupos']) ? $_POST['newsgrupos'] : "";
	if (is_array($arrPerfil) AND count($arrPerfil) > 0){
		//for ($i = 0;$i <= count($arrPerfil);$i++){
		while(list($i, $valor) = each($arrPerfil)){
			$permiso .= (isset($arrPerfil[$i])) ? $arrPerfil[$i] : "";
		}
		$tipo = "grupos";
	}
	if($permiso != ""){
		$param = array();
		$param['id_user'] = $id_user;
		$param['modulo'] = "NEWSLETTER";
		$param['tipo'] = $tipo;
		$param['permiso'] = $permiso;
		guardarPermisos($param);
	}
	
	//////////////////////////////////////////////
	$permiso = "";
	$arrPerfil = isset($_POST['receptores']) ? $_POST['receptores'] : "";
	if (is_array($arrPerfil) AND count($arrPerfil) > 0){
		//for ($i = 0;$i <= count($arrPerfil);$i++){
		while(list($i, $valor) = each($arrPerfil)){
			$permiso .= (isset($arrPerfil[$i])) ? $arrPerfil[$i] : "";
		}
		$tipo = "receptores";
	}
	if($permiso != ""){
		$param = array();
		$param['id_user'] = $id_user;
		$param['modulo'] = "NEWSLETTER";
		$param['tipo'] = $tipo;
		$param['permiso'] = $permiso;
		guardarPermisos($param);
	}
	
	//////////////////////////////////////////////
	$permiso = "";
	$arrPerfil = isset($_POST['campanias']) ? $_POST['campanias'] : "";
	if (is_array($arrPerfil) AND count($arrPerfil) > 0){
		//for ($i = 0;$i <= count($arrPerfil);$i++){
		while(list($i, $valor) = each($arrPerfil)){
			$permiso .= (isset($arrPerfil[$i])) ? $arrPerfil[$i] : "";
		}
		$tipo = "campanias";
	}
	if($permiso != ""){
		$param = array();
		$param['id_user'] = $id_user;
		$param['modulo'] = "NEWSLETTER";
		$param['tipo'] = $tipo;
		$param['permiso'] = $permiso;
		guardarPermisos($param);
	}
	
	
	
	
	}
	///////////////////// ECOMMERCE //////////////////////////////////////
	if(is_file("../control/ecommerce/config.php")){
	
	
	$rs = $conn->Execute("DELETE FROM " . preDB . "usuarios_permisos WHERE id_usuario = " . $id_user . " AND modulo = 'ECOMMERCE'");
	$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "usuarios_permisos");

	//////////////////////////////////////////////
	$permiso = "";
	$arrPerfil = isset($_POST['compras']) ? $_POST['compras'] : "";
	if (is_array($arrPerfil) AND count($arrPerfil) > 0){
		//for ($i = 0;$i < count($arrPerfil);$i++){
		while(list($i, $valor) = each($arrPerfil)){
			$permiso .= $arrPerfil[$i];
		}
		$tipo = "compras";
	}
	if($permiso != ""){
		$param['id_user'] = $id_user;
		$param['modulo'] = "ECOMMERCE";
		$param['tipo'] = $tipo;
		$param['permiso'] = $permiso;
		guardarPermisos($param);
	}
	
	//////////////////////////////////////////////
	$permiso = "";
	$arrPerfil = isset($_POST['impuestos']) ? $_POST['impuestos'] : "";
	if (is_array($arrPerfil) AND count($arrPerfil) > 0){
		//for ($i = 0;$i < count($arrPerfil);$i++){
		while(list($i, $valor) = each($arrPerfil)){
			$permiso .= $arrPerfil[$i];
		}
		$tipo = "impuestos";
	}
	if($permiso != ""){
		$param['id_user'] = $id_user;
		$param['modulo'] = "ECOMMERCE";
		$param['tipo'] = $tipo;
		$param['permiso'] = $permiso;
		guardarPermisos($param);
	}
	
	
	}
	
	logs("Modificó permisos de un usuario");
	
	$msg = urlencode (msg_datos_guardados);
	header("location:" . $_SERVER['PHP_SELF'] . "?modAccion=CFIG_PERMISOS&accion=editar_user&msgx=$msg&id_usuario=$id_user");
	exit;
	
}
?>