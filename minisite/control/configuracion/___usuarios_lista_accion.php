<?php
if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "listUsrLista") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "listUsrLista")){


if(!empty($_POST['tipoList'])){
	
	$tipoUser = $_POST['tipoUser'];
	$id_user = $_POST['id_user'];
	$id_traduccion = $_POST['id_traduccion'];
	
}else{
	
	$tipoUser = $_GET['tipoUser'];
	$id_user = $_GET['id_user'];
	$id_traduccion = $_GET['id_traduccion'];
	
}
	
	
	
if(isset($_GET['accion']) && $_GET['accion'] == "activar_ficha"){

	activar(preDB . "usuarios", "id_usuario", $_GET['id_item'], 1);
	
	$rs = $conn->Execute("SELECT dato FROM " . preDB . "usuarios_traduccion WHERE id_usuario = " . $_GET['id_item']);
	$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
	$nombre = $arrDatos[0];
	$rs->Close();
	logs("Activó ".$clientes[$tipoUser]['nombre'].": " . $nombre);
	
	echo "<VSD_MSGOK><".msg_cont_publicado."></VSD_MSGOK>";

}
if(isset($_GET['accion']) && $_GET['accion'] == "desactivar_ficha"){
   
	activar(preDB . "usuarios", "id_usuario", $_GET['id_item'], 0);
	
	$rs = $conn->Execute("SELECT dato FROM " . preDB . "usuarios_traduccion WHERE id_usuario = " . $_GET['id_item']);
	$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
	$nombre = $arrDatos[0];
	$rs->Close();
	logs("Desactivó ".$clientes[$tipoUser]['nombre'].": " . $nombre);
	
	echo "<VSD_MSGOK><".msg_cont_borrador."></VSD_MSGOK>";
	
	
}

if(isset($clientes[$tipoUser])){
if(tienePermisos("CONFIGURACION", "clientes", $tipoUser, "E")){
$accion_item = "accion_item" . $tipoUser;
$item = "item" . $tipoUser;
if((isset($_POST[$accion_item]) && $_POST[$accion_item] == "activar_ficha") || (isset($_POST[$accion_item]) && $_POST[$accion_item] == "desactivar_ficha")){
	
	$arrItems = isset($_POST[$item]) ? $_POST[$item] : "";
	if (is_array($arrItems) AND count($arrItems) > 0){
		for ($j = 0;$j < count($arrItems);$j++){
			if($_POST[$accion_item] == "activar_ficha"){
				$valorAct = 1;
				$accionLogs = "Activó ";
			}else{
				$valorAct = 0;
				$accionLogs = "Desactivó ";
			}
			activar(preDB . "usuarios", "id_usuario", $arrItems[$j], $valorAct);
			
			$rs = $conn->Execute("SELECT dato FROM " . preDB . "usuarios_traduccion WHERE id_usuario = " . $_GET['id_item']);
			$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
			$nombre = $arrDatos[0];
			$rs->Close();
			logs($accionLogs.$clientes[$tipoUser]['nombre'].": " . $nombre);
			
		}

		echo "<VSD_MSGOK><".msg_elementos_publicados."></VSD_MSGOK>";
		
	}
}
} // fin si tiene permisos editar
}



if(isset($_GET['accion']) && $_GET['accion'] == "borrar_ficha"){

	if(!empty($_GET['id_item'])){
	
	$id_user = $_GET['id_item'];
	borrarCliente($id_user);
	borrar(preDB . "usuarios_perfiles_asignacion", "usuarios_perfiles_asignacion_id_usuario", $id_user);
	
	echo "<VSD_MSGOK><".msg_elemento_eliminado."></VSD_MSGOK>";
	
	}

}


if(isset($clientes[$tipoUser])){
if(tienePermisos("CONFIGURACION", "clientes", $tipoUser, "B")){
$accion_item = "accion_item" . $tipoUser;
$item = "item" . $tipoUser;
if((isset($_POST[$accion_item]) && $_POST[$accion_item] == "borrar_ficha") || (isset($_POST[$accion_item]) && $_POST[$accion_item] == "borrar_ficha")){

	$arrItems = isset($_POST[$item]) ? $_POST[$item] : "";

	if (is_array($arrItems) AND count($arrItems) > 0){
		for ($j = 0;$j < count($arrItems);$j++){
			
			$id_user = $arrItems[$j];
			borrarCliente($id_user);

		}
		
		echo "<VSD_MSGOK><".msg_elementos_eliminados."></VSD_MSGOK>";
		
	}
}
} // fin si tiene permisos editar
}

	
		
		
	$camposf = $accionesf = $acciones_pief = $consultaf = $paramf = NULL;

	if(tienePermisos("CONFIGURACION", "clientes", $tipoUser, "E")){
		$accionesf["editar"] = "configuracion.php?modAccion=CFIG_CLIENTES_LISTA_EDICION";
		$accionesf["activar"] = "_ficha";

		$acciones_pief["activar"] = "_ficha";
		$acciones_pief["desactivar"] = "_ficha";
	}
	if(tienePermisos("CONFIGURACION", "clientes", $tipoUser, "B")){
		$accionesf["borrar"] = "_ficha";

		$acciones_pief["borrar"] = "_ficha";
	}
	if(!isset($accionesf)){
		$accionesf = array();
	}
	if(!isset($acciones_pief)){
		$acciones_pief = array();
	}
	////////////// array como origen de datos /////////////////////////////////
	$arrayOrigen = array();
	$ultB = 0;
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios," . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios_traduccion.id_ficha = 0 AND " . preDB . "usuarios.id_tipo = ".$tipoUser." AND " . preDB . "usuarios.level <> 'user' AND " . preDB . "usuarios.level <> 'admin' AND " . preDB . "usuarios.level <> 'root'");
	if($rs->RecordCount() > 0){
		$ca = 0;
		
		
		while(!$rs->EOF){

			$arrayOrigen[$ca]['id_user'] = $rs->fields['id_usuario'];
			$arrayOrigen[$ca]['activa'] = $rs->fields['activa'];
			$arrayOrigen[$ca]['email'] = $rs->fields['email'];
			$arrayOrigen[$ca]['user'] = $rs->fields['user'];
			$arrayOrigen[$ca]['pass'] = $rs->fields['pass'];
			$arrayOrigen[$ca]['fecha_alta'] = $rs->fields['fecha_alta'];
			$arrDatosP = split("\[_VSD_\]",$rs->fields['dato']);
			
			
			
			
			for($b=0;$b<count($clientes[$tipoUser]['fichas'][0]['campos']);$b++){
				//if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$b]['etiquetaListado']) || ($b == 0 && empty($clientes[$tipoUser]['fichas'][0]['campos'][$b]['etiquetaListado']))){


					$arrayOrigen[$ca]["campo_0_" . $b] = "";
					if(isset($arrDatosP[$b])){
						if($clientes[$tipoUser]['fichas'][0]['campos'][$b]['tipo'] == "checkBox"){
							
							$valoresCheckBox = split(";", $arrDatosP[$b]);
							while(list($id, $valor) = each($valoresCheckBox)){
								if($valor != ""){
									$arrayOrigen[$ca]["campo_0_" . $b] .= $clientes[$tipoUser]['fichas'][0]['campos'][$b]['origen'][$valor] . "<br>";
								}
							}
							
						}else if($clientes[$tipoUser]['fichas'][0]['campos'][$b]['tipo'] == "radioButton" || $clientes[$tipoUser]['fichas'][0]['campos'][$b]['tipo'] == "menuSelect"){
							$arrayOrigen[$ca]["campo_0_" . $b] = (!empty($clientes[$tipoUser]['fichas'][0]['campos'][$b]['origen'][$arrDatosP[$b]])) ? $clientes[$tipoUser]['fichas'][0]['campos'][$b]['origen'][$arrDatosP[$b]] : "";
						}else{
							$arrayOrigen[$ca]["campo_0_" . $b] = (!empty($arrDatosP[$b])) ? $arrDatosP[$b] : "";
						}
					}

					if(!empty($clientes[$tipoUser]['fichas'][0]['campos'][$b]['etiquetaListado']) || ($b == 0 && empty($clientes[$tipoUser]['fichas'][0]['campos'][$b]['etiquetaListado']))){
						$camposf[$b+1]["etiquetaListado"] = 1;
					}
					$camposf[$b+1]["nombre"] = "campo_0_" . $b;
					$camposf[$b+1]["etiqueta"] = (isset($clientes[$tipoUser]['fichas'][0]['campos'][$b]['nombre'])) ? $clientes[$tipoUser]['fichas'][0]['campos'][$b]['nombre'] : "";
					$camposf[$b+1]["tipo"] = $clientes[$tipoUser]['fichas'][0]['campos'][$b]['tipo'];
					if($b == 0 && (tienePermisos("CONFIGURACION", "clientes", $tipoUser, "V") || tienePermisos("CONFIGURACION", "clientes", $tipoUser, "E"))){
						$camposf[$b+1]["class"] = "link";
						$camposf[$b+1]["url"] = "configuracion.php?modAccion=CFIG_CLIENTES_LISTA_EDICION";
					}
					$ultB = $b+1;
				//}
			}
			
			

		$ca++;
		$rs->MoveNext();
		}
		
	}
	$rs->Close();
	
	$ultB++;
	
	$camposf[$ultB]["nombre"] = "email";
	$camposf[$ultB]["etiqueta"] = tex_email;
	$camposf[$ultB]["class"] = "link";
	$camposf[$ultB]["url"] = "configuracion.php?modAccion=CFIG_CLIENTES_LISTA_EDICION";
	$camposf[$ultB]["etiquetaListado"] = 1;
	$ultB++;
		
	$camposf[$ultB]["nombre"] = "user";
	$camposf[$ultB]["etiqueta"] = tex_usuario;
	$ultB++;
	$camposf[$ultB]["nombre"] = "pass";
	$camposf[$ultB]["etiqueta"] = tex_contrasenia;
	$ultB++;
	
	$camposf[$ultB]["nombre"] = "fecha_alta";
	$camposf[$ultB]["etiqueta"] = fra_fecha_alta;
	$camposf[$ultB]["class"] = "menu_sub";
	$camposf[$ultB]["etiquetaListado"] = 1;
	$ultB++;
	
			
	$consultaf["arrayOrigen"] = $arrayOrigen;
	///////////////////////////////////////////////////////////////////////////
	$paramf['orden'] = "fecha_alta";
	$paramf['ordenTipo'] = "DESC";
	$paramf['identificadorListado'] = "item" . $tipoUser;
	$paramf['identificadorSolapa'] = $tipoUser;
	$paramf['titulo'] = $clientes[$tipoUser]['nombre'];

	listado($consultaf, $camposf, $accionesf, $acciones_pief, $paramf);
	


}


if(tienePermisos("CONFIGURACION", "clientes", $tipoUser, "E") && isset($_GET['accion']) && $_GET['accion'] == "activar_user"){

	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $_GET['id_item']);
   	if($rs->RecordCount()>0){
	$array_add = array();
		$array_add["activa"] = 1;
   	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
   	$conn->Execute($insertSQL);
   	$rs->Close();
	
	$rs = $conn->Execute("SELECT dato FROM " . preDB . "usuarios_traduccion WHERE id_usuario = " . $_GET['id_item']);
	$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
	$nombre = $arrDatos[0];
	$rs->Close();
	logs("Activó ".$clientes[$tipoUser]['nombre'].": " . $nombre);
	
	$msg = urlencode (msg_cont_publicado);
   	header("location:" . $_SERVER['PHP_SELF'] . "?msgx=$msg");
   	exit;
	}
}

if(tienePermisos("CONFIGURACION", "clientes", $tipoUser, "E") && isset($_GET['accion']) && $_GET['accion'] == "desactivar_user"){

   	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $_GET['id_item']);
	if($rs->RecordCount()>0){
	$array_add = array();
		$array_add["activa"] = 0;
   	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
   	$conn->Execute($insertSQL);
   	$rs->Close();
	
	$rs = $conn->Execute("SELECT dato FROM " . preDB . "usuarios_traduccion WHERE id_usuario = " . $_GET['id_item']);
	$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
	$nombre = $arrDatos[0];
	$rs->Close();
	logs("Desactivó ".$clientes[$tipoUser]['nombre'].": " . $nombre);
	
	$msg = urlencode (msg_cont_borrador);
   	header("location:" . $_SERVER['PHP_SELF'] . "?msgx=$msg");
   	exit;	
	}
}


if(tienePermisos("CONFIGURACION", "clientes", $tipoUser, "B") && isset($_GET['accion']) && $_GET['accion'] == "borrar_user"){
	
	if(!empty($_GET['id_item'])){
	
	$id_user = $_GET['id_item'];
	borrarCliente($id_user);
	
	$msg = urlencode (msg_elemento_eliminado);
   	header("location:" . $_SERVER['PHP_SELF'] . "?modAccion=CFIG_CLIENTES_LISTA&msgx=$msg");
   	exit;
	
	}
	
}


?>