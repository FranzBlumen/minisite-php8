<?php

if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "listLogsLista") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "listLogsLista")){


if(isset($_GET['accion']) && $_GET['accion'] == "borrar_logs"){

	if(!empty($_GET['id_item'])){
	
	$id_logs = $_GET['id_item'];
	borrar(preDB . "logs", "logs_id", $id_logs);
	
	echo "<VSD_MSGOK><".msg_elemento_eliminado."></VSD_MSGOK>";
	
	}

}


if(tienePermisos("CONFIGURACION", "logs", 0, "B")){
$accion_item = "accion_itemLogs";
$item = "itemLogs";
if((isset($_POST[$accion_item]) && $_POST[$accion_item] == "borrar_logs") || (isset($_POST[$accion_item]) && $_POST[$accion_item] == "borrar_logs")){

	$arrItems = isset($_POST[$item]) ? $_POST[$item] : "";

	if (is_array($arrItems) AND count($arrItems) > 0){
		for ($j = 0;$j < count($arrItems);$j++){
			
			$id_logs = $arrItems[$j];
			borrar(preDB . "logs", "logs_id", $id_logs);

		}
		
		echo "<VSD_MSGOK><".msg_elementos_eliminados."></VSD_MSGOK>";
		
	}
}
} // fin si tiene permisos editar

	
	$camposr[0]["nombre"] = "logs_fecha";
	$camposr[0]["etiqueta"] = tex_fecha;
	$camposr[0]["class"] = "parrafo";
	$camposr[0]["tipo"] = "datetime";
	$camposr[0]["etiquetaListado"] = 1;
	
	$camposr[1]["nombre"] = "logs_usuario";
	$camposr[1]["etiqueta"] = tex_usuario;
	$camposr[1]["class"] = "etiquetas";
	$camposr[1]["etiquetaListado"] = 1;
	
	$camposr[2]["nombre"] = "logs_descripcion";
	$camposr[2]["etiqueta"] = tex_descripcion;
	$camposr[2]["class"] = "parrafo";
	$camposr[2]["etiquetaListado"] = 1;
	
	$camposr[3]["nombre"] = "logs_ip";
	$camposr[3]["etiqueta"] = "IP";
	$camposr[3]["class"] = "etiquetas";
	$camposr[3]["etiquetaListado"] = 1;
	
	if(tienePermisos("CONFIGURACION", "logs", 0, "B")){
		$accionesr["borrar"] = "_logs";
		$acciones_pier["borrar"] = "_logs";
	}else{
		$accionesr = array();
		$acciones_pier = array();
	}

	$arrayOrigen = array();
	$QUERY = "SELECT * FROM " . preDB . "logs WHERE 1";
	$rs = $conn->Execute($QUERY);
	if($rs->RecordCount() > 0){
		$ca = 0;
		
		
		while(!$rs->EOF){

			$arrayOrigen[$ca]['logs_id'] = $rs->fields['logs_id'];
			$arrayOrigen[$ca]['logs_fecha'] = $rs->fields['logs_fecha'];
			$arrayOrigen[$ca]['logs_descripcion'] = $rs->fields['logs_descripcion'];
			$arrayOrigen[$ca]['logs_ip'] = $rs->fields['logs_ip'];
			$arrayOrigen[$ca]['logs_usuario'] = $rs->fields['logs_usuario'];
			$arrayOrigen[$ca]['logs_usuario_id'] = $rs->fields['logs_usuario_id'];

		$ca++;
		$rs->MoveNext();
		}
		
	}
	$rs->Close();
	
	$consultar["arrayOrigen"] = $arrayOrigen;
	$paramr['identificadorListado'] = "itemLogs";
	$paramr['titulo'] = "Logs";
	$paramr['orden'] = "logs_fecha";
	$paramr['ordenTipo'] = "DESC";
	
	$paramr['varPaginado'] = 100;
	
	listado($consultar, $camposr, $accionesr, $acciones_pier, $paramr);

}


?>