<?php
if(isset($_POST['cambiar_perfil']) && $_POST['cambiar_perfil'] && tienePermisos("CONFIGURACION", "perfil", 0, "E")){
	
    $rs = $conn->Execute("SELECT * FROM " . preDB . "system WHERE id = 1");
    $array_add = array();
		$array_add["nombre"] = $_POST['nombre'];
		$array_add["url"] = $_POST['url'];
		$array_add["calle"] = $_POST['calle'];
		$array_add["nro"] = $_POST['nro'];
		$array_add["piso"] = $_POST['piso'];
		$array_add["depto"] = $_POST['depto'];
		$array_add["ciudad"] = $_POST['ciudad'];
		$array_add["codpostal"] = $_POST['codpostal'];
		$array_add["provincia"] = $_POST['provincia'];
		$array_add["pais"] = $_POST['pais'];
		$array_add["telefono"] = $_POST['telefono'];
		$array_add["telefono2"] = $_POST['telefono2'];
		$array_add["email"] = trim($_POST['email']);
		$array_add["page_title"] = $_POST['page_title'];
		$array_add["description"] = $_POST['description'];
		$array_add["keywords"] = $_POST['keywords'];
		if(isset($_POST['email_user'])){
			$array_add["email_user"] = $_POST['email_user'];
		}
		if(isset($_POST['email_pass'])){
			$array_add["email_pass"] = $_POST['email_pass'];
		}
		if(isset($_POST['power'])){
			$array_add["power"] = $_POST['power'];
		}
		if(isset($_POST['power_web'])){
			$array_add["power_web"] = $_POST['power_web'];
		}
		if(isset($_POST['power_mail'])){
			$array_add["power_mail"] = $_POST['power_mail'];
		}

    if($rs->RecordCount()>0){
		$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
	}else{
		$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
	}
    $conn->Execute($insertSQL);
    $rs->Close();
	
	logs("Modificó datos de Perfil de la empresa");
	
	$msg = urlencode (msg_datos_guardados);
	header("location:" . $_SERVER['PHP_SELF'] . "?msgx=$msg");
	exit;
	
}
?>