<?php
if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "itemPerfilesPerm") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "itemPerfilesPerm")){
	
if(!empty($_POST['tipoList'])){
	
	$id_traduccion = $_POST['id_traduccion'];
	
}else{
	
	$id_traduccion = $_GET['id_traduccion'];
	
}

if(isset($_GET['accion']) && $_GET['accion'] == "borrar_perfil"){
	borrar(preDB . "usuarios_perfiles", "usuarios_perfiles_id", $_GET['id_item']);
	borrar(preDB . "usuarios_perfiles_asignacion", "usuarios_perfiles_asignacion_id_perfil", $_GET['id_item']);
	borrar(preDB . "usuarios_permisos", "id_perfil", $_GET['id_item']);
	
	logs("Eliminó un perfil de permisos");
	echo "<VSD_MSGOK><".cfig_perfil_eliminado."></VSD_MSGOK>";
	echo "<VSD_ACCION><action_itemPerfiles></VSD_ACCION>";
	
}
if(isset($_POST['accion_itemPerfiles']) && $_POST['accion_itemPerfiles'] == "borrar_perfil"){
	$arrItems = isset($_POST['itemPerfiles']) ? $_POST['itemPerfiles'] : "";
	if (is_array($arrItems) AND count($arrItems) > 0){
		for ($i = 0;$i < count($arrItems);$i++){
			borrar(preDB . "usuarios_perfiles", "usuarios_perfiles_id", $arrItems[$i]);
			borrar(preDB . "usuarios_perfiles_asignacion", "usuarios_perfiles_asignacion_id_perfil", $arrItems[$i]);
			borrar(preDB . "usuarios_permisos", "id_perfil", $arrItems[$i]);
		}
		
		echo "<VSD_MSGOK><".cfig_elementos_eliminados."></VSD_MSGOK>";
		
	logs("Eliminó un grupo de perfiles de permisos");
	}
	echo "<VSD_ACCION><action_itemPerfiles></VSD_ACCION>";
}


	
	
	
	$campos = $consulta	= $param = $acciones = $acciones_pie = array();
		
	$arrayOrigen = array();
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_perfiles WHERE 1");
	if($rs->RecordCount() > 0){
		$ca = 0;
		while(!$rs->EOF){
			
			$arrayOrigen[$ca]['id_perfil'] = $rs->fields['usuarios_perfiles_id'];
			$arrayOrigen[$ca]['usuarios_perfiles_nombre'] = $rs->fields['usuarios_perfiles_nombre'];
			
			$rsc = $conn->Execute("SELECT *, COUNT(DISTINCT " . preDB . "usuarios_perfiles_asignacion.usuarios_perfiles_asignacion_id_usuario) AS cantUsuarios FROM " . preDB . "usuarios_perfiles_asignacion," . preDB . "usuarios WHERE " . preDB . "usuarios_perfiles_asignacion.usuarios_perfiles_asignacion_id_usuario = " . preDB . "usuarios.id_usuario AND " . preDB . "usuarios_perfiles_asignacion.usuarios_perfiles_asignacion_id_perfil = " . $rs->fields['usuarios_perfiles_id'] . " GROUP BY " . preDB . "usuarios_perfiles_asignacion.usuarios_perfiles_asignacion_id_perfil");
			if(empty($rsc->fields['cantUsuarios'])){
				$rsc->fields['cantUsuarios'] = 0;
			}
			$arrayOrigen[$ca]['perfiles_usuarios'] = "<strong>" . $rsc->fields['cantUsuarios'] . "</strong> " . cfig_usuarios_asg;
			$arrayOrigen[$ca]['usuarios_perfiles_descripcion'] = $rs->fields['usuarios_perfiles_descripcion'];
			$rsc->Close();
			
		$ca++;
		$rs->MoveNext();
		}
	}
	$rs->Close();
	
	
	
	$campos[0]["nombre"] = "usuarios_perfiles_nombre";
	$campos[0]["etiqueta"] = cfig_nombre;
	$campos[0]["class"] = "menu_sub";
	$campos[0]["class"] = "link";
	$campos[0]["url"] = "configuracion.php?modAccion=CFIG_PERMISOS&accion=editar_perfil";
	$campos[0]["etiquetaListado"] = 1;
	
	$campos[2]["nombre"] = "perfiles_usuarios";
	$campos[2]["etiqueta"] = "";
	$campos[2]["class"] = "parrafo";
	$campos[2]["class"] = "link";
	$campos[2]["url"] = "configuracion.php?modAccion=CFIG_PERMISOS&accion=editar_perfil";
	$campos[2]["etiquetaListado"] = 1;

	$campos[3]["nombre"] = "usuarios_perfiles_descripcion";
	$campos[3]["etiqueta"] = cfig_descripcion;
	$campos[3]["class"] = "parrafo";
	$campos[3]["etiquetaListado"] = 1;
	
	$acciones["editar"] = "configuracion.php?modAccion=CFIG_PERMISOS&accion=editar_perfil";
	$acciones["borrar"] = "_perfil";
	$acciones_pie["borrar"] = "_perfil";
	
	$consulta["arrayOrigen"] = $arrayOrigen;
	
	$param['identificadorListado'] = "itemPerfiles";
	$param['identificadorSolapa'] = "";
	$param['ordenTipo'] = "ASC";
	$param['titulo'] = cfig_perfiles;

	listado($consulta, $campos, $acciones, $acciones_pie, $param);









}else if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "itemUsuariosPermAsg") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "itemUsuariosPermAsg")){




	
if(!empty($_POST['tipoList'])){
	
	$id_traduccion = $_POST['id_traduccion'];
	$id_perfil = $_POST['id_perfil'];
	
}else{
	
	$id_traduccion = $_GET['id_traduccion'];
	$id_perfil = $_GET['id_perfil'];
	
}
	
if(isset($_POST['accion_itemUsuariosAsg']) && $_POST['accion_itemUsuariosAsg'] == "borrar_user"){
	$arrItems = isset($_POST['itemUsuariosAsg']) ? $_POST['itemUsuariosAsg'] : "";
	if (is_array($arrItems) AND count($arrItems) > 0){
		for ($i = 0;$i < count($arrItems);$i++){

			$rs = $conn->Execute("DELETE FROM " . preDB . "usuarios_perfiles_asignacion WHERE usuarios_perfiles_asignacion_id_perfil = " . $id_perfil . " AND usuarios_perfiles_asignacion_id_usuario = " . $arrItems[$i]);
			$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "usuarios_perfiles_asignacion");
			
		}
		logs("Eliminó asignación de usuarios en perfil de permisos");
		echo "<VSD_MSGOK><".cfig_asignaciones_eliminado."></VSD_MSGOK>";
	}
	echo "<VSD_ACCION><action_itemPerfiles></VSD_ACCION>";
}
	
if(isset($_GET['accion']) && $_GET['accion'] == "borrar_user"){

	$rs = $conn->Execute("DELETE FROM " . preDB . "usuarios_perfiles_asignacion WHERE usuarios_perfiles_asignacion_id_perfil = " . $id_perfil . " AND usuarios_perfiles_asignacion_id_usuario = " . $_GET['id_item']);
	$rs = $conn->Execute("OPTIMIZE TABLE " . preDB . "usuarios_perfiles_asignacion");
	
	logs("Eliminó asignación de usuario en perfil de permisos");
	echo "<VSD_MSGOK><".cfig_asignacion_eliminado."></VSD_MSGOK>";
	echo "<VSD_ACCION><action_itemPerfiles></VSD_ACCION>";
	
}

	
	
	$campos = $consulta	= $param = $acciones = $acciones_pie = array();
	

	$campos[0]["nombre"] = "email";
	$campos[0]["etiqueta"] = tex_email;
	$campos[0]["etiquetaListado"] = 1;
	
	$campos[1]["nombre"] = "user";
	$campos[1]["etiqueta"] = tex_usuario;
	$campos[1]["etiquetaListado"] = 1;
	
	$campos[2]["nombre"] = "pass";
	$campos[2]["etiqueta"] = tex_contrasenia;
	
	$campos[3]["nombre"] = "datousuario";
	$campos[3]["etiqueta"] = "";
	$campos[3]["etiquetaListado"] = 1;
	
	$campos[4]["nombre"] = "tipousuario";
	$campos[4]["etiqueta"] = cfig_clase_usuarios;
	$campos[4]["class"] = "etiquetas";
	$campos[4]["etiquetaListado"] = 1;

	$arrayOrigen = array();
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_perfiles_asignacion," . preDB . "usuarios," . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios_perfiles_asignacion.usuarios_perfiles_asignacion_id_usuario = " . preDB . "usuarios.id_usuario AND " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios_traduccion.id_ficha = 0 AND " . preDB . "usuarios_perfiles_asignacion.usuarios_perfiles_asignacion_id_perfil = " . $id_perfil . " GROUP BY " . preDB . "usuarios.id_usuario");
	if($rs->RecordCount() > 0){
		$ca = 0;
		while(!$rs->EOF){
			
			$arrayOrigen[$ca]['id_usuario'] = $rs->fields['id_usuario'];
			
			$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
			$tipoUser = $rs->fields['id_tipo'];
			
			if($rs->fields['level'] == "user" || $rs->fields['level'] == "admin"){
				$arrayOrigen[$ca]['tipousuario'] = menuUsuarios;
			}else{
				$arrayOrigen[$ca]['tipousuario'] = $clientes[$tipoUser]['nombre'];
			}
			
			$arrayOrigen[$ca]['datousuario'] = "";
			for($i = 0; $i < count($clientes[$tipoUser]['fichas'][0]['campos']); $i++){
				if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$i]['etiquetaListado'])){
					$arrayOrigen[$ca]['datousuario'] = (!empty($arrDatos[$i])) ? $arrDatos[$i] : "";
					break;
				}
			}			
			
			$arrayOrigen[$ca]['usuarios_perfiles_asignacion_id'] = $rs->fields['usuarios_perfiles_asignacion_id'];
			$arrayOrigen[$ca]['nombre'] = $rs->fields['nombre'];
			$arrayOrigen[$ca]['apellido'] = $rs->fields['apellido'];
			$arrayOrigen[$ca]['user'] = $rs->fields['user'];
			$arrayOrigen[$ca]['pass'] = $rs->fields['pass'];
			$arrayOrigen[$ca]['email'] = $rs->fields['email'];
			$arrayOrigen[$ca]['fecha_alta'] = $rs->fields['fecha_alta'];
			
			
		$ca++;
		$rs->MoveNext();
		}
	}
	$rs->Close();

	$campos[5]["nombre"] = "fecha_alta";
	$campos[5]["etiqueta"] = fra_fecha_alta;
	$campos[5]["class"] = "parrafo";
	$campos[5]["tipo"] = "date";
	$campos[5]["etiquetaListado"] = 1;
	
	$acciones["borrar"] = "_user";
	$acciones_pie["borrar"] = "_user";
	
	$consulta["arrayOrigen"] = $arrayOrigen;

	$param['identificadorListado'] = "itemUsuariosAsg";
	$param['identificadorSolapa'] = "";
	$param['ordenTipo'] = "ASC";
	
	$rsnombre = $conn->Execute("SELECT * FROM " . preDB . "usuarios_perfiles WHERE usuarios_perfiles_id = " . $id_perfil);
	if($rsnombre->RecordCount() > 0){
		$param['titulo'] = $rsnombre->fields['usuarios_perfiles_nombre'] . " - " . cfig_usuarios;
	}else{
		$param['titulo'] = cfig_usuarios;
	}
	$rsnombre->Close();
	
	listado($consulta, $campos, $acciones, $acciones_pie, $param);
	





}












if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "itemUsuariosPerm") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "itemUsuariosPerm")){
	
if(!empty($_POST['tipoList'])){
	
	$id_traduccion = $_POST['id_traduccion'];
	
}else{
	
	$id_traduccion = $_GET['id_traduccion'];
	
}
	
	
	$campos = $consulta	= $param = $acciones = $acciones_pie = array();
	
	
	$campos[0]["nombre"] = "email";
	$campos[0]["etiqueta"] = tex_email;
	$campos[0]["etiquetaListado"] = 1;
	
	$campos[1]["nombre"] = "user";
	$campos[1]["etiqueta"] = tex_usuario;
	$campos[1]["etiquetaListado"] = 1;
	
	$campos[2]["nombre"] = "pass";
	$campos[2]["etiqueta"] = tex_contrasenia;
	
	$campos[3]["nombre"] = "datousuario";
	$campos[3]["etiqueta"] = "";
	$campos[3]["etiquetaListado"] = 1;
	
	$campos[4]["nombre"] = "tipousuario";
	$campos[4]["etiqueta"] = cfig_clase_usuarios;
	$campos[4]["class"] = "etiquetas";
	$campos[4]["etiquetaListado"] = 1;
	
	$arrayOrigen = array();
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios, " . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios_traduccion.id_ficha = 0 AND (" . preDB . "usuarios.level <> 'root' AND " . preDB . "usuarios.level <> 'admin')");
	if($rs->RecordCount() > 0){
		$ca = 0;
		while(!$rs->EOF){
			
			$arrayOrigen[$ca]['id_usuario'] = $rs->fields['id_usuario'];
			
			$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
			$tipoUser = $rs->fields['id_tipo'];
			
			if($rs->fields['level'] == "user" || $rs->fields['level'] == "admin"){
				$arrayOrigen[$ca]['tipousuario'] = menuUsuarios;
			}else{
				$arrayOrigen[$ca]['tipousuario'] = $clientes[$tipoUser]['nombre'];
			}
			
			$arrayOrigen[$ca]['datousuario'] = "";
			for($i = 0; $i < count($clientes[$tipoUser]['fichas'][0]['campos']); $i++){
				if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$i]['etiquetaListado'])){
					$arrayOrigen[$ca]['datousuario'] = (!empty($arrDatos[$i])) ? $arrDatos[$i] : "";
					break;
				}
			}
			
			$arrayOrigen[$ca]['nombre'] = $rs->fields['nombre'];
			$arrayOrigen[$ca]['apellido'] = $rs->fields['apellido'];
			$arrayOrigen[$ca]['user'] = $rs->fields['user'];
			$arrayOrigen[$ca]['pass'] = $rs->fields['pass'];
			$arrayOrigen[$ca]['email'] = $rs->fields['email'];
			$arrayOrigen[$ca]['fecha_alta'] = $rs->fields['fecha_alta'];
		
		$ca++;
		$rs->MoveNext();
		}
	}
	$rs->Close();
	
	$campos[5]["nombre"] = "fecha_alta";
	$campos[5]["etiqueta"] = fra_fecha_alta;
	$campos[5]["class"] = "parrafo";
	$campos[5]["tipo"] = "date";
	$campos[5]["etiquetaListado"] = 1;
	
	
	
	$acciones_pie = 1;
	
	$consulta["arrayOrigen"] = $arrayOrigen;

	$param['identificadorListado'] = "itemPermUsuarios";
	$param['identificadorSolapa'] = "";
	$param['ordenTipo'] = "ASC";
	$param['titulo'] = cfig_todos_usuarios; //menuReceptores;

	listado($consulta, $campos, $acciones, $acciones_pie, $param);






}








if(isset($_GET['accion']) && $_GET['accion'] == "editar_perfil"){
	
	$id_perfil = (int) $_GET['id_perfil'];
	$_POST['id_perfil'] = $id_perfil;
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_perfiles," . preDB . "usuarios_permisos WHERE " . preDB . "usuarios_perfiles.usuarios_perfiles_id = " . preDB . "usuarios_permisos.id_perfil AND " . preDB . "usuarios_perfiles.usuarios_perfiles_id = " . $id_perfil);
	if($rs->RecordCount() > 0){
		
		$_POST['usuarios_perfiles_nombre'] = $rs->fields['usuarios_perfiles_nombre'];
		$_POST['usuarios_perfiles_descripcion'] = $rs->fields['usuarios_perfiles_descripcion'];
		while(!$rs->EOF){

			$arrayPermisosConf[$rs->fields['modulo']][$rs->fields['tipo']][$rs->fields['ID']] = $rs->fields['permiso'];
			$rs->MoveNext();
			
		}
	}else{
		$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_perfiles WHERE " . preDB . "usuarios_perfiles.usuarios_perfiles_id = " . $id_perfil);
		$_POST['usuarios_perfiles_nombre'] = $rs->fields['usuarios_perfiles_nombre'];
		$_POST['usuarios_perfiles_descripcion'] = $rs->fields['usuarios_perfiles_descripcion'];
		
	}
	$rs->Close();
	
}

function guardarPermisos($param = array()){
	
	global $conn;
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_permisos WHERE id_permiso = -1");
	$array_add = array();
		$array_add["id_perfil"] = $param['id_perfil'];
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

if((isset($_POST['publicar_perfil']) && $_POST['publicar_perfil'] === "true") || (isset($_POST['modificar_perfil']) && $_POST['modificar_perfil'] === "true")){
	
	//$arrItems = $_POST['permiso'];
	
	
	if(isset($_POST['publicar_perfil']) && $_POST['publicar_perfil'] === "true"){
	
		$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_perfiles WHERE usuarios_perfiles_id = -1");
		$array_add = array();
			$array_add["usuarios_perfiles_nombre"] = $_POST['usuarios_perfiles_nombre'];
			$array_add["usuarios_perfiles_descripcion"] = $_POST['usuarios_perfiles_descripcion'];
	
		$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());		
		$conn->Execute($insertSQL);
		$id_perfil = $_POST['id_perfil'] = $conn->Insert_ID();
		$rs->Close();
		
		logs("Creó el perfil de permisos " . $_POST['usuarios_perfiles_nombre']);
		
	}else if(isset($_POST['modificar_perfil']) && $_POST['modificar_perfil'] === "true" && !empty($_POST['id_perfil'])){
		
		$id_perfil = (int) $_POST['id_perfil'];
		$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_perfiles WHERE usuarios_perfiles_id = " . $_POST['id_perfil']);
		if($rs->RecordCount()>0){
		$array_add = array();
			$array_add["usuarios_perfiles_nombre"] = $_POST['usuarios_perfiles_nombre'];
			$array_add["usuarios_perfiles_descripcion"] = $_POST['usuarios_perfiles_descripcion'];
	
		$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
		$conn->Execute($insertSQL);
		}
		$rs->Close();
		
		logs("Modificó permisos del perfil " . $_POST['usuarios_perfiles_nombre']);
		
	}
	
	///////////////////// CONFIGURACION //////////////////////////////////////
	
	$rs = $conn->Execute("DELETE FROM " . preDB . "usuarios_permisos WHERE id_perfil = " . $id_perfil . " AND modulo = 'CONFIGURACION'");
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
		$param['id_perfil'] = $id_perfil;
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
		$param['id_perfil'] = $id_perfil;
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
		$param['id_perfil'] = $id_perfil;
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
		$param['id_perfil'] = $id_perfil;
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
		$param['id_perfil'] = $id_perfil;
		$param['modulo'] = "CONFIGURACION";
		$param['tipo'] = $tipo;
		$param['permiso'] = $permiso;
		guardarPermisos($param);
	}
	
	
	
	
	///////////////////// CLIENTES //////////////////////////////////////
	
	$rs = $conn->Execute("DELETE FROM " . preDB . "usuarios_permisos WHERE id_perfil = " . $id_perfil . " AND modulo = 'CLIENTES'");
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
				$param['id_perfil'] = $id_perfil;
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
	
	$rs = $conn->Execute("DELETE FROM " . preDB . "usuarios_permisos WHERE id_perfil = " . $id_perfil . " AND modulo = 'CONTENIDO'");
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
				$param['id_perfil'] = $id_perfil;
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
				$param['id_perfil'] = $id_perfil;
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
		$param['id_perfil'] = $id_perfil;
		$param['modulo'] = "CONTENIDO";
		$param['tipo'] = $tipo;
		$param['permiso'] = $permiso;
		guardarPermisos($param);
	}
	
	
	}
	///////////////////// NEWSLETTER //////////////////////////////////////
	if(is_file("../control/newsletter/config.php")){
	
	
	
	
	$rs = $conn->Execute("DELETE FROM " . preDB . "usuarios_permisos WHERE id_perfil = " . $id_perfil . " AND modulo = 'NEWSLETTER'");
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
		$param['id_perfil'] = $id_perfil;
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
		$param['id_perfil'] = $id_perfil;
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
		$param['id_perfil'] = $id_perfil;
		$param['modulo'] = "NEWSLETTER";
		$param['tipo'] = $tipo;
		$param['permiso'] = $permiso;
		guardarPermisos($param);
	}
	
	
	
	
	}
	///////////////////// ECOMMERCE //////////////////////////////////////
	if(is_file("../control/ecommerce/config.php")){
	
	
	$rs = $conn->Execute("DELETE FROM " . preDB . "usuarios_permisos WHERE id_perfil = " . $id_perfil . " AND modulo = 'ECOMMERCE'");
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
		$param['id_perfil'] = $id_perfil;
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
		$param['id_perfil'] = $id_perfil;
		$param['modulo'] = "ECOMMERCE";
		$param['tipo'] = $tipo;
		$param['permiso'] = $permiso;
		guardarPermisos($param);
	}
	
	
	}
	
	
	$msg = urlencode (msg_datos_guardados);
	header("location:" . $_SERVER['PHP_SELF'] . "?modAccion=CFIG_PERMISOS&accion=editar_perfil&msgx=$msg&id_perfil=$id_perfil");
	exit;
	
}





if(isset($_POST['accion_perfilar']) && $_POST['accion_perfilar'] != "0"){
	$arrItems = isset($_POST['itemPermUsuarios']) ? $_POST['itemPermUsuarios'] : "";
	if (is_array($arrItems) AND count($arrItems) > 0){
		for ($i = 0;$i < count($arrItems);$i++){
			
			$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_perfiles_asignacion WHERE usuarios_perfiles_asignacion_id_perfil = " . $_POST['accion_perfilar'] . " AND usuarios_perfiles_asignacion_id_usuario = " . $arrItems[$i]);
			if($rs->RecordCount() < 1){
			
				$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_perfiles_asignacion WHERE usuarios_perfiles_asignacion_id = -1");
				$array_add = array();
					$array_add["usuarios_perfiles_asignacion_id_perfil"] = $_POST['accion_perfilar'];
					$array_add["usuarios_perfiles_asignacion_id_usuario"] = $arrItems[$i];
				$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
				$conn->Execute($insertSQL);
			
			}
			$rs->Close();
			
		}
		logs("Asignó usuarios a un perfil de permisos");
		$msg = urlencode(cfig_usuarios_asignados);
		header("location:" . $_SERVER['PHP_SELF'] . "?msgx=$msg");
		exit;
	}
	
}



?>