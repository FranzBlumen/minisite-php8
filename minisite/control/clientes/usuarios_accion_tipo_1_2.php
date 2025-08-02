<?
if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "UsrlistFichas2") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "UsrlistFichas2")){
	
if(!empty($_POST['tipoList'])){
	
	$id_user = $_POST['id_user'];
	$id_traduccion = $_POST['id_traduccion'];
	$i_ajax = $_POST['i'];
	$tipoUser = $_POST['tipoUser'];
	
}else{
	
	$id_user = $_GET['id_user'];
	$id_traduccion = $_GET['id_traduccion'];
	$i_ajax = $_GET['i'];
	$tipoUser = $_GET['tipoUser'];
}
	
	
if(tienePermisos("CLIENTES", "clientes", $tipoUser, "E") && isset($_GET['accion']) && $_GET['accion'] == "borrar_ficha2")
{
	
	$id_multiple = (int) $_GET['id_item'];

	borrar_ficha($id_multiple, "USER");
	$rsdf2 = $conn->Execute("DELETE FROM " . preDB . "usuarios_traduccion WHERE id_multiple = " . $id_multiple);
	$rsdf3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "usuarios_traduccion");
	
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $id_user);
    if($rs->RecordCount()>0){
	$array_add = array();
	$array_add["fecha_modificacion"] = date("Y-m-d");
	$array_add["usr_modificador"] = $_SESSION['sess_id_usuario'];
	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
	$conn->Execute($insertSQL);
	}
    $rs->Close();
	
	echo "<VSD_MSGOK><".msg_elemento_eliminado."></VSD_MSGOK>";
	
}

if(tienePermisos("CLIENTES", "clientes", $tipoUser, "E") && isset($clientes[$tipoUser]['fichas']))
{
	for($i = 0; $i < count($clientes[$tipoUser]['fichas']); $i++)
	{
			$accion_item = "accion_item_ficha" . $i;
			$item = "item_ficha" . $i;

			if(isset($_POST[$accion_item]) && $_POST[$accion_item] == "borrar_ficha2"){
	
				$arrItems = isset($_POST[$item]) ? $_POST[$item] : "";
	
				if (is_array($arrItems) AND count($arrItems) > 0){
					
					for ($j = 0;$j < count($arrItems);$j++){
	
						$id_multiple = (int) $arrItems[$j];
	
						borrar_ficha($id_multiple, "USER");
						$rsdf2 = $conn->Execute("DELETE FROM " . preDB . "usuarios_traduccion WHERE id_multiple = " . $id_multiple);
	
		
					}
					$rsdf3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "usuarios_traduccion");

					echo "<VSD_MSGOK><".msg_elementos_eliminados."></VSD_MSGOK>";
					
				}
			}
	}
}

	
	
	$camposf = $accionesf = $acciones_pief = $consultaf = $paramf = NULL;

	if(tienePermisos("CLIENTES", "clientes", $tipoUser, "E")){
		$accionesf["editar"] = "clientes.php?accion=editar_ficha&solapa=" . $clientes[$tipoUser]['fichas'][$i_ajax]['solapa'];
		$accionesf["borrar"] = "_ficha2";
		$acciones_pief["borrar"] = "_ficha2";
	}else{
		$accionesf = array();
		$acciones_pief = array();
	}

	$arrayOrigen = array();
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios," . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios.id_usuario = " . $id_user . " AND " . preDB . "usuarios_traduccion.id_ficha = " . $i_ajax);
	if($rs->RecordCount() > 0){
		$ca = 0;
		while(!$rs->EOF){

			$arrayOrigen[$ca]['id_dato'] = $rs->fields['id_multiple'];
			$arrDatosF2 = split("\[_VSD_\]",$rs->fields['dato']);

			for($b=0;$b<count($clientes[$tipoUser]['fichas'][$i_ajax]['campos']);$b++){

				//if(!empty($clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['etiquetaListado'])){


					$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = "";
					if(isset($arrDatosF2[$b])){
						if($clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "checkBox"){
							
							$valoresCheckBox = split(";", $arrDatosF2[$b]);
							while(list($id, $valor) = each($valoresCheckBox)){
								if($valor != ""){
									$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] .= $clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['origen'][$valor] . "<br>";
								}
							}
							
						}else if($clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "radioButton" || $clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "menuSelect"){
							$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = (!empty($clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['origen'][$arrDatosF2[$b]])) ? $clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['origen'][$arrDatosF2[$b]] : "";
						}else{
							$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = (!empty($arrDatosF2[$b])) ? $arrDatosF2[$b] : "";
						}
					}

					if(!empty($clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['etiquetaListado'])){
						$camposf[$b]["etiquetaListado"] = 1;
					}
					$camposf[$b]["nombre"] = "campo_" . $i_ajax . "_" . $b;
					$camposf[$b]["etiqueta"] = (isset($clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['nombre'])) ? $clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['nombre'] : "";
					$camposf[$b]["tipo"] = $clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['tipo'];
					if($b == 0){
						$camposf[$b]["class"] = "link";
						$camposf[$b]["url"] = "clientes.php?accion=editar_ficha&solapa=" . $clientes[$tipoUser]['fichas'][$i_ajax]['solapa'];
					}
				//}///fin si es etiqueta listado
			}

		$ca++;
		$rs->MoveNext();
		}
	}
	$rs->Close();
	
	$consultaf["arrayOrigen"] = $arrayOrigen;

	$paramf['identificadorListado'] = "item_ficha" . $i_ajax;
	$paramf['identificadorSolapa'] = $clientes[$tipoUser]['fichas'][$i_ajax]['solapa'];
	$paramf['titulo'] = $clientes[$tipoUser]['fichas'][$i_ajax]['nombre'];

	listado($consultaf, $camposf, $accionesf, $acciones_pief, $paramf);






/////////////// FICHAS TIPO 1 EN OBJETOS
///////////////////////////////////////////////////
///////////////////////////////////////////////////
}else if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "UsrlistFichas1") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "UsrlistFichas1")){
	
if(!empty($_POST['tipoList'])){
	
	$id_user = $_POST['id_user'];
	$id_traduccion = $_POST['id_traduccion'];
	$i_ajax = $_POST['i'];
	$tipoUser = $_POST['tipoUser'];
	
}else{
	
	$id_user = $_GET['id_user'];
	$id_traduccion = $_GET['id_traduccion'];
	$i_ajax = $_GET['i'];
	$tipoUser = $_GET['tipoUser'];
}
	
	
	
if(tienePermisos("CLIENTES", "clientes", $tipoUser, "E") && isset($_GET['accion']) && $_GET['accion'] == "borrar_ficha1_disp")
{

	$id_multiple = (int) $_GET['id_item'];

	borrar_ficha($id_multiple, "USER");
	$rsdf2 = $conn->Execute("DELETE FROM " . preDB . "usuarios_asignacion WHERE id_multiple = " . $id_multiple);
	$rsdf2 = $conn->Execute("DELETE FROM " . preDB . "usuarios_traduccion WHERE id_multiple = " . $id_multiple);
	$rsdf3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "usuarios_asignacion," . preDB . "usuarios_traduccion");
	
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $id_user);
    if($rs->RecordCount()>0){
	$array_add = array();
	$array_add["fecha_modificacion"] = date("Y-m-d");
	$array_add["usr_modificador"] = $_SESSION['sess_id_usuario'];
	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
	$conn->Execute($insertSQL);
	}
    $rs->Close();
	
	echo "<VSD_MSGOK><".msg_elemento_eliminado."></VSD_MSGOK>";
	echo "<VSD_ACCION><action_item_ficha" . $i_ajax . "></VSD_ACCION>";
	
}


if(tienePermisos("CLIENTES", "clientes", $tipoUser, "E") && isset($clientes[$tipoUser]['fichas']))
{
	for($i = 0; $i < count($clientes[$tipoUser]['fichas']); $i++)
	{
			$accion_item = "accion_item_ficha" . $i . "_disp";
			$item = "item_ficha" . $i . "_disp";
			if(isset($_POST[$accion_item]) && $_POST[$accion_item] == "borrar_ficha1_disp"){
				
				$arrItems = isset($_POST[$item]) ? $_POST[$item] : "";
				
				if (is_array($arrItems) AND count($arrItems) > 0){
					
					for ($j = 0;$j < count($arrItems);$j++){
	
						$id_multiple = (int) $arrItems[$j];
	
						borrar_ficha($id_multiple, "USER");
						$rsdf2 = $conn->Execute("DELETE FROM " . preDB . "usuarios_asignacion WHERE id_multiple = " . $id_multiple);
						$rsdf2 = $conn->Execute("DELETE FROM " . preDB . "usuarios_traduccion WHERE id_multiple = " . $id_multiple);
	
		
					}
					$rsdf3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "usuarios_asignacion," . preDB . "usuarios_traduccion");
					
					echo "<VSD_MSGOK><".msg_elementos_eliminados."></VSD_MSGOK>";
					echo "<VSD_ACCION><action_item_ficha" . $i_ajax . "></VSD_ACCION>";
					
				}
			}
	}
}
	
	




	
	
	$camposf = $accionesf = $acciones_pief = $consultaf = $paramf = NULL;

	if(tienePermisos("CLIENTES", "clientes", $tipoUser, "E")){
		$accionesf["editar"] = "clientes.php?accion=editar_ficha&solapa=" . $clientes[$tipoUser]['fichas'][$i_ajax]['solapa'];
		$accionesf["borrar"] = "_ficha1_disp";
		$acciones_pief["borrar"] = "_ficha1_disp";
	}else{
		$accionesf = array();
		$acciones_pief = array();
	}

	$arrayOrigen = array();

	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_ficha = " . $i_ajax);
	if($rs->RecordCount() > 0){
		$ca = 0;
		while(!$rs->EOF){

			$arrayOrigen[$ca]['id_dato'] = $rs->fields['id_multiple'];
			$arrDatosF1d = split("\[_VSD_\]",$rs->fields['dato']);

			for($b=0;$b<count($clientes[$tipoUser]['fichas'][$i_ajax]['campos']);$b++){
				//if(!empty($clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['etiquetaListado'])){

					$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = "";
					if(isset($arrDatosF1d[$b])){
						if($clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "checkBox"){
							
							$valoresCheckBox = split(";", $arrDatosF1d[$b]);
							while(list($id, $valor) = each($valoresCheckBox)){
								if($valor != ""){
									$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] .= $clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['origen'][$valor] . "<br>";
								}
							}
							
						}else if($clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "radioButton" || $clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "menuSelect"){
							$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = (!empty($clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['origen'][$arrDatosF1d[$b]])) ? $clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['origen'][$arrDatosF1d[$b]] : "";
						}else{
							$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = (!empty($arrDatosF1d[$b])) ? $arrDatosF1d[$b] : "";
						}
					}


					if(!empty($clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['etiquetaListado'])){
						$camposf[$b]["etiquetaListado"] = 1;
					}
					$camposf[$b]["nombre"] = "campo_" . $i_ajax . "_" . $b;
					$camposf[$b]["etiqueta"] = (isset($clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['nombre'])) ? $clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['nombre'] : "";
					$camposf[$b]["tipo"] = $clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['tipo'];
					if($b == 0){
						$camposf[$b]["class"] = "link";
						$camposf[$b]["url"] = "clientes.php?accion=editar_ficha&solapa=" . $clientes[$tipoUser]['fichas'][$i_ajax]['solapa'];
					}

				//}
			}

		$ca++;
		$rs->MoveNext();
		}
	}
	$rs->Close();

	$consultaf["arrayOrigen"] = $arrayOrigen;

	$paramf['identificadorListado'] = "item_ficha" . $i_ajax . "_disp";
	$paramf['identificadorSolapa'] = $clientes[$tipoUser]['fichas'][$i_ajax]['solapa'];
	$paramf['titulo'] = fra_elementos_disponibles;

	listado($consultaf, $camposf, $accionesf, $acciones_pief, $paramf);
	
	





}else if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "UsrlistFichas1actual") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "UsrlistFichas1actual")){
	
if(!empty($_POST['tipoList'])){
	
	$id_user = $_POST['id_user'];
	$id_traduccion = $_POST['id_traduccion'];
	$i_ajax = $_POST['i'];
	$tipoUser = $_POST['tipoUser'];
	
}else{
	
	$id_user = $_GET['id_user'];
	$id_traduccion = $_GET['id_traduccion'];
	$i_ajax = $_GET['i'];
	$tipoUser = $_GET['tipoUser'];
}
	
if(tienePermisos("CLIENTES", "clientes", $tipoUser, "E") && isset($_GET['accion']) && $_GET['accion'] == "borrar_ficha1")
{
	
	desvincular_ficha($_GET['id_item'], $id_user, "USER");
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $id_user);
    if($rs->RecordCount()>0){
	$array_add = array();
	$array_add["fecha_modificacion"] = date("Y-m-d");
	$array_add["usr_modificador"] = $_SESSION['sess_id_usuario'];
	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
	$conn->Execute($insertSQL);
	}
    $rs->Close();
	
	echo "<VSD_MSGOK><".msg_elemento_desvinculado."></VSD_MSGOK>";
	
}

if(tienePermisos("CLIENTES", "clientes", $tipoUser, "E") && isset($clientes[$tipoUser]['fichas']))
{
	for($i = 0; $i < count($clientes[$tipoUser]['fichas']); $i++)
	{
			$accion_item = "accion_item_ficha" . $i;
			$item = "item_ficha" . $i;
			if(isset($_POST[$accion_item]) && $_POST[$accion_item] == "borrar_ficha1"){
				
				$arrItems = isset($_POST[$item]) ? $_POST[$item] : "";
				
				if (is_array($arrItems) AND count($arrItems) > 0){
					
					for ($j = 0;$j < count($arrItems);$j++){
	
						desvincular_ficha($arrItems[$j], $id_user, "USER");
	
					}
	
					//$conn->Execute("UPDATE " . preDB . "usuarios SET fecha_modificacion = '" . date("Y-m-d") . "', usr_modificador = " . $_SESSION['sess_id_usuario'] . " WHERE id_usuario = " . $id_user);
					$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $id_user);
				    if($rs->RecordCount()>0){
					$array_add = array();
					$array_add["fecha_modificacion"] = date("Y-m-d");
					$array_add["usr_modificador"] = $_SESSION['sess_id_usuario'];
					$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
					$conn->Execute($insertSQL);
					}
				    $rs->Close();
					
					echo "<VSD_MSGOK><".msg_elementos_eliminados."></VSD_MSGOK>";
					
				}
			}
	}
}


	$camposf = $accionesf = $acciones_pief = $consultaf = $paramf = NULL;

	if(tienePermisos("CLIENTES", "clientes", $tipoUser, "E")){
		$accionesf["borrar"] = "_ficha1";
		$acciones_pief["borrar"] = "_ficha1";
	}else{
		$accionesf = array();
		$acciones_pief = array();
	}

	$arrayOrigen = array();

	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_asignacion, " . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios_asignacion.id_multiple = " . preDB . "usuarios_traduccion.id_multiple AND " . preDB . "usuarios_asignacion.id_usuario = " . $id_user . " AND " . preDB . "usuarios_traduccion.id_ficha = " . $i_ajax);
	if($rs->RecordCount() > 0){

		$ca = 0;
		while(!$rs->EOF){
			$arrayOrigen[$ca]['id_dato'] = $rs->fields['id_multiple'];
			$arrDatosF1 = split("\[_VSD_\]",$rs->fields['dato']);

			for($b=0;$b<count($clientes[$tipoUser]['fichas'][$i_ajax]['campos']);$b++){
				//if(!empty($clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['etiquetaListado'])){

					$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = "";
					if(isset($arrDatosF1[$b])){
						if($clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "checkBox"){
							
							$valoresCheckBox = split(";", $arrDatosF1[$b]);
							while(list($id, $valor) = each($valoresCheckBox)){
								if($valor != ""){
									$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] .= $clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['origen'][$valor] . "<br>";
								}
							}
							
						}else if($clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "radioButton" || $clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "menuSelect"){
							$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = (!empty($clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['origen'][$arrDatosF1[$b]])) ? $clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['origen'][$arrDatosF1[$b]] : "";
						}else{
							$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = (!empty($arrDatosF1[$b])) ? $arrDatosF1[$b] : "";
						}
					}


					if(!empty($clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['etiquetaListado'])){
						$camposf[$b]["etiquetaListado"] = 1;
					}
					$camposf[$b]["nombre"] = "campo_" . $i_ajax . "_" . $b;
					$camposf[$b]["etiqueta"] = (isset($clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['nombre'])) ? $clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['nombre'] : "";
					$camposf[$b]["tipo"] = $clientes[$tipoUser]['fichas'][$i_ajax]['campos'][$b]['tipo'];

				//}
			}

		$ca++;
		$rs->MoveNext();
		}
	}
	$rs->Close();

	$consultaf["arrayOrigen"] = $arrayOrigen;

	$paramf['identificadorListado'] = "item_ficha" . $i_ajax;
	$paramf['identificadorSolapa'] = $clientes[$tipoUser]['fichas'][$i_ajax]['solapa'];
	$paramf['titulo'] = $clientes[$tipoUser]['fichas'][$i_ajax]['nombre'];

	listado($consultaf, $camposf, $accionesf, $acciones_pief, $paramf);
	
	









}

















if(tienePermisos("CLIENTES", "clientes", $tipoUser, "E") && (isset($_GET['accion']) && ($_GET['accion'] == "borrarimage2" || $_GET['accion'] == "borrarfile2" || $_GET['accion'] == "borrarimage1" || $_GET['accion'] == "borrarfile1")))
{

	if(isset($tipoUser) && $tipoUser !== ""){
	}else if(isset($_SESSION['sess_tipoUser']) && $_SESSION['sess_tipoUser'] != ""){
		$tipoUser = $_SESSION['sess_tipoUser'];
	}else{
		header("location:../control/logout.php");
	}
	//$tipoUser = isset($_SESSION['sess_tipoUser']) ? $_SESSION['sess_tipoUser'] : 0;


	$id_user = (!empty($_GET['id_user'])) ? $_GET['id_user'] : (!empty($_SESSION['sess_id_user'])) ? $_SESSION['sess_id_user'] : 0;
	$id_multiple = $_GET['id_multiple'];
	$id_item = $_GET['id_item'];
	$id_ficha = (int) $_GET['id_ficha'];
	$id_campo = (int) $_GET['id_campo'];
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_traduccion = " . $id_item);
	$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
	
	
	if($_GET['accion'] == "borrarimage2" || $_GET['accion'] == "borrarfile2")
	{
		$rsa = $conn->Execute("SELECT * FROM " . preDB . "usuarios," . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios.id_usuario = ".$id_user." AND " . preDB . "usuarios_traduccion.id_multiple = " . $id_multiple . " AND " . preDB . "usuarios_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "usuarios_traduccion.dato LIKE '%".$arrDatos[$id_campo]."%' AND " . preDB . "usuarios_traduccion.id_traduccion <> ".$id_item);
	}
	else if($_GET['accion'] == "borrarimage1" || $_GET['accion'] == "borrarfile1")
	{
    	$rsa = $conn->Execute("SELECT * FROM " . preDB . "usuarios," . preDB . "usuarios_asignacion," . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_asignacion.id_usuario AND " . preDB . "usuarios_asignacion.id_multiple = " . preDB . "usuarios_traduccion.id_multiple AND " . preDB . "usuarios.id_usuario = ".$id_user." AND " . preDB . "usuarios_traduccion.id_multiple = " . $id_multiple . " AND " . preDB . "usuarios_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "usuarios_traduccion.dato LIKE '%".$arrDatos[$id_campo]."%' AND " . preDB . "usuarios_traduccion.id_traduccion <> ".$id_item);
	}
	
	if($rsa->RecordCount() < 1){

	 	$arrDatos[$id_campo] = (isset($arrDatos[$id_campo])) ? $arrDatos[$id_campo] : "";
		$img_borrar = "../contenido/clientes/" . $arrDatos[$id_campo];
		@unlink($img_borrar);
		
		if(isset($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
			while(list($id,$tam) = each($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
				$tamaniomini = split("x",$tam);
				$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
				$img_borrar = "../contenido/clientes/mini_" . $tam . "/" . $arrDatos[$id_campo];
				@unlink($img_borrar);
			}
		}
	   
	}
	$rsa->Close();
	$rs->Close();
	
   logs("Eliminó el archivo ".$clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$id_campo]['nombre'].": ".$arrDatos[$id_campo]." de " . $clientes[$tipoUser]['nombre'] . " - " . $clientes[$tipoUser]['fichas'][$id_ficha]['nombre']);
   
   $arrDatos[$id_campo] = "";
   $arrDatos = implode("[_VSD_]",$arrDatos);
   $arrDatos = addslashes($arrDatos);
   
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_traduccion = " . $id_item);
    if($rs->RecordCount()>0){
	$array_add = array();
	$array_add["dato"] = $arrDatos;
	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
	$conn->Execute($insertSQL);
    $rs->Close();
   
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $id_user);
    if($rs->RecordCount()>0){
	$array_add = array();
	$array_add["fecha_modificacion"] = date("Y-m-d");
	$array_add["usr_modificador"] = $_SESSION['sess_id_usuario'];
	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
	$conn->Execute($insertSQL);
	}
    $rs->Close();
	
	if($_GET['accion'] == "borrarImage"){
		$msg = urlencode (msg_img_eliminada);
	}else{
		$msg = urlencode (msg_archivoEliminado);
	}
	$solapa = $_GET['solapa'];
	
   	header("location:" . $_SERVER['PHP_SELF'] . "?msgx=$msg&solapa=".$solapa."&accion=editar_ficha&id_dato=" . $id_multiple);
   	exit;	
	}
}





if((isset($_POST['publicar_tipo2']) && $_POST['publicar_tipo2'] === "true") || ((isset($_POST['publicar_tipo1']) && $_POST['publicar_tipo1'] === "true") || (isset($_POST['vincular_tipo1']) && $_POST['vincular_tipo1'] === "true") || (isset($_POST['guardar_tipo1']) && $_POST['guardar_tipo1'] === "true")))
{
	
	$id_user = (!empty($_POST['id_user'])) ? $_POST['id_user'] : (!empty($_SESSION['sess_id_user'])) ? $_SESSION['sess_id_user'] : 0;
	if(isset($_POST['tipoUsr']) && isset($clientes[$_POST['tipoUsr']])){
		$tipoUser = (int) $_POST['tipoUsr'];
	}else{
		header("location:../control/logout.php");
	}
	//$tipoUser = (!empty($_POST['tipoUser']) && isset($clientes[$_POST['tipoUser']])) ? $_POST['tipoUser'] : 0;
	$nombreFichaUsuarios = "";
	
	if(tienePermisos("CLIENTES", "clientes", $tipoUser, "E") && $id_user > 0)
	{
	
	$id_ficha = (!empty($_POST['id_ficha']) && isset($clientes[$tipoUser]['fichas'][$_POST['id_ficha']])) ? $_POST['id_ficha'] : 0;
	$solapa = $clientes[$tipoUser]['fichas'][$id_ficha]['solapa'];
	$_GET['msg'] = "";
	
	$funciones = new funciones();
	$campoIdTraduccion = (!empty($_POST["trad_campo_" . $id_ficha])) ? $_POST["trad_campo_" . $id_ficha] : 0;

	$campoDato = "";
	for($j = 0; $j < count($clientes[$tipoUser]['fichas'][$id_ficha]['campos']); $j++){
		
		//// si el dato no existe //////////////////////////////////////////////////////////
			if(!empty($_POST['id_multiple' . $id_ficha])){
				$id_multiple = $_POST['id_multiple' . $id_ficha];
			}
			
			///////////////////////////////////////////////////////
			if($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "longText" || $clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "editorLongText"){
				
				if(!empty($clientes[$tipoUser]['editor']['tipoEditor']) && $clientes[$tipoUser]['editor']['tipoEditor'] == "flash"){
					$_POST["campo_" . $id_ficha . "_" . $j] = str_replace($PATRON_BUSCAR, $PATRON_REEMPLAZAR, $_POST["campo_" . $id_ficha . "_" . $j]);
				}
				
			}else if($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "image" || $clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "file"){ // si es image o file
			
				if(!empty($_FILES["campo_" . $id_ficha . "_" . $j]['name'])){ /// si no es vacio

					$tmp_nombre_img = split("[.]", $_FILES["campo_" . $id_ficha . "_" . $j]['name']);
					$tmp_nombre_campo = "campo_" . $id_ficha . "_" . $j;
					$nombre_img = $tmp_nombre_img[0];
					
					////// subir imagen ///////////////////////////////////////
					$subirImagen = true;
					if(!empty($_POST["trad_campo_" . $id_ficha]) && !empty($id_multiple)){ /// si el dato existe
					
					////// si modificar todas las traducciones
					//////////////////////////////////////////
					if(!empty($_POST['modificar_traduccion']) && $_POST['modificar_traduccion'] == "todas"){ /// si modificar en todas las traducciones
						
						if(isset($_POST['publicar_tipo2']) && $_POST['publicar_tipo2'] === "true")
						{
							$rsTodas = $conn->Execute("SELECT * FROM " . preDB . "usuarios," . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios.id_usuario = ".$id_user." AND " . preDB . "usuarios_traduccion.id_multiple = ".$id_multiple." AND " . preDB . "usuarios_traduccion.id_ficha = " . $id_ficha . " ORDER BY " . preDB . "usuarios_traduccion.id_ficha");
						}
						else
						{
							$rsTodas = $conn->Execute("SELECT * FROM " . preDB . "usuarios," . preDB . "usuarios_asignacion," . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_asignacion.id_usuario AND " . preDB . "usuarios_asignacion.id_multiple = " . preDB . "usuarios_traduccion.id_multiple AND " . preDB . "usuarios_asignacion.id_multiple = ".$id_multiple." AND " . preDB . "usuarios.id_usuario = ".$id_user."  AND " . preDB . "usuarios_traduccion.id_ficha = " . $id_ficha . " ORDER BY " . preDB . "usuarios_traduccion.id_ficha");
						}
						if($rsTodas->RecordCount() > 0){
							while(!$rsTodas->EOF){
								
								$arrDatos = split("\[_VSD_\]",$rsTodas->fields['dato']);
								$arrDatos[$j] = (isset($arrDatos[$j])) ? $arrDatos[$j] : "";
								$img_borrar = "../contenido/clientes/" . $arrDatos[$j];
								@unlink($img_borrar);
								
								if(isset($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
									while(list($id,$tam) = each($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
										$tamaniomini = split("x",$tam);
										$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
										$img_borrar = "../contenido/clientes/mini_" . $tam . "/" . $arrDatos[$j];
										@unlink($img_borrar);
									}
								}
								
							$rsTodas->MoveNext();
							}
						}
						$rsTodas->Close();
						
					}else{ /// modificar solo esta traduccion
						
						$nombreImgSubir = strtolower (ereg_replace( " ", "_", $tmp_nombre_img[0])) . "." . $tmp_nombre_img[1];
						$img_subir = "../contenido/clientes/" . $nombreImgSubir;
						
						if(isset($_POST['publicar_tipo2']) && $_POST['publicar_tipo2'] === "true")
						{
							$rsse = $conn->Execute("SELECT * FROM " . preDB . "usuarios," . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios_traduccion.id_multiple = ".$id_multiple." AND " . preDB . "usuarios.id_usuario = ".$id_user."  AND " . preDB . "usuarios_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "usuarios_traduccion.dato LIKE '%".$nombreImgSubir."%' AND " . preDB . "usuarios_traduccion.id_traduccion <> ".$campoIdTraduccion);
						}
						else
						{
							$rsse = $conn->Execute("SELECT * FROM " . preDB . "usuarios," . preDB . "usuarios_asignacion," . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_asignacion.id_usuario AND " . preDB . "usuarios_asignacion.id_multiple = " . preDB . "usuarios_traduccion.id_multiple AND " . preDB . "usuarios_asignacion.id_multiple = ".$id_multiple." AND " . preDB . "usuarios.id_usuario = ".$id_user."  AND " . preDB . "usuarios_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "usuarios_traduccion.dato LIKE '%".$nombreImgSubir."%' AND " . preDB . "usuarios_traduccion.id_traduccion <> ".$campoIdTraduccion);
						}
						if($rsse->RecordCount() > 0 && is_file($img_subir)){ 
							$subirImagen = false;
						}
						$rsse->Close();
					}
					
					} /// fin si el dato existe
					//////////////////////////////////////////
					if($subirImagen){
					
					$up_archivo = new fileupload;
					if(isset($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
						reset($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['miniatura']);
						$up_archivo->thumbs = array();
		    			while(list($id,$tam) = each($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
							$up_archivo->thumbs[] = $tam;
						}
					}
					if($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "image"){
						$Arr_ext_accept = array(".gif", ".mov", ".jpg", ".jpeg",".png", ".swf", ".flv", ".asf", ".asx", ".avi", ".mpeg", ".mpa", ".mpe", ".mpg", ".wav", ".wmv", ".mov", ".mp3", ".mp4", ".qt", ".ra", ".ram", ".rm");
		    		}else if($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "file"){
						$Arr_ext_accept = array(".zip", ".mov", ".tar", ".rar", ".tgz", ".arc", ".arj", ".cab", ".taz", ".z",".mp3", ".wma", ".midi", ".wav", ".snd", ".au", ".aif", ".aifc", ".aiff", ".mid", ".rmi", ".mpeg", ".asf", ".mpg", ".avi", ".wmv", ".ra",".gif", ".jpg", ".jpeg",".png",".ai", ".swf", ".flv", ".doc", ".docx", ".dot", ".ans", ".asc", ".mcw", ".xls", ".xlsx", ".xlt", ".ppt", ".pptx", ".pps", ".ppsx", ".pot", ".mht", ".pdf", ".html", ".htm", ".txt", ".css", ".rtf", ".xml", ".csv", ".ini");
					}
					$Upload_dir = "../contenido/clientes";
					
					if($up_archivo->upload($_FILES["campo_" . $id_ficha . "_" . $j], $Upload_dir, $Arr_ext_accept)){
		
						$_POST["campo_" . $id_ficha . "_" . $j] = $campoImage = $up_archivo->uploaded_file_name;
						if(!empty($up_archivo->msg)){
							$_GET['msg'] = urlencode($up_archivo->msg);
						}
					}else{
						$_GET['msg'] = urlencode($up_archivo->msg);
					}

					} else{ /// si no subirImagen
					
						$_POST["campo_" . $id_ficha . "_" . $j] = $campoImage = strtolower (ereg_replace( " ", "_", $tmp_nombre_img[0])) . "." . $tmp_nombre_img[1];
						
					} /// fin si no subirImagen
					
				
				}else{
					if(!isset($_POST["campo_" . $id_ficha . "_" . $j])){
						$campoImage = $_POST["campo_" . $id_ficha . "_" . $j] = "";
					}
				} //////// 
		
			}
			
			///////////////////////////////////////////////////////////////////////////////
			if($j==0){
				$nombreFichaUsuarios = isset($_POST["campo_" . $id_ficha . "_" . $j]) ? $_POST["campo_" . $id_ficha . "_" . $j] : "";
			}
			$dato = isset($_POST["campo_" . $id_ficha . "_" . $j]) ? $_POST["campo_" . $id_ficha . "_" . $j] : NULL;
			$formato = $clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['tipo'];
			
			if($j > 0){
				$campoDato .= "[_VSD_]";
			}
			$campoDato .= $funciones->formatearDatoEscritura($dato, $formato);
			///////////////////////////////////////////////////////////////////////////////
			
			
		////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////
	} // fin for
	////////////////EJECUTAR ACTUALIZACION ////////////////////////////


	if(!empty($_POST['trad_campo_' . $id_ficha])){ //// si el dato existe
	
		///////////////////////////////////////////////////////
		/// si modificar en todas las traducciones
		///////////////////////////////////////////////////////
		if(!empty($_POST['modificar_traduccion']) && $_POST['modificar_traduccion'] == "todas"){ 
			
			if(isset($_POST['publicar_tipo2']) && $_POST['publicar_tipo2'] === "true")
			{
				$rs_mtc = $conn->Execute("SELECT * FROM " . preDB . "usuarios," . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios_traduccion.id_multiple = ".$id_multiple." AND " . preDB . "usuarios.id_usuario = ".$id_user." AND " . preDB . "usuarios_traduccion.id_ficha = ".$id_ficha);
			}
			else
			{
				$rs_mtc = $conn->Execute("SELECT * FROM " . preDB . "usuarios," . preDB . "usuarios_asignacion," . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_asignacion.id_usuario AND " . preDB . "usuarios_asignacion.id_multiple = " . preDB . "usuarios_traduccion.id_multiple AND " . preDB . "usuarios_asignacion.id_multiple = ".$id_multiple." AND " . preDB . "usuarios.id_usuario = ".$id_user." AND " . preDB . "usuarios_traduccion.id_ficha = ".$id_ficha);
			}
			
			if($rs_mtc->RecordCount() > 0){
				while(!$rs_mtc->EOF){
					$nuevoCampoDato = "";
					$arrDatoVerificar = split("\[_VSD_\]",$rs_mtc->fields['dato']);
					$arrDatoGuardar = split("\[_VSD_\]",$campoDato);
					while(list($j,$vguardar) = each($arrDatoGuardar)){

						if($j > 0){ $nuevoCampoDato .= "[_VSD_]";}
						//echo $vguardar ." <--> ". $arrDatoVerificar[$j] . "<br>";
						if(isset($arrDatoVerificar[$j]) && $vguardar == $arrDatoVerificar[$j]){ /// si son iguales queda el que esta
							$nuevoCampoDato .= $arrDatoVerificar[$j];
						}else{ 									/// si son distintos va el nuevo
							//// si es imagen borrar el archivo
							if($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "image" || $clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "file"){
								$arrDatoVerificar[$j] = (isset($arrDatoVerificar[$j])) ? $arrDatoVerificar[$j] : "";
								$img_borrar = "../contenido/clientes/" . $arrDatoVerificar[$j];
								@unlink($img_borrar);
								
								if(isset($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
									while(list($id,$tam) = each($clientes[$tipoUser]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
										$tamaniomini = split("x",$tam);
										$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
										$img_borrar = "../contenido/clientes/mini_" . $tam . "/" . $arrDatoVerificar[$j];
										@unlink($img_borrar);
									}
								}
								
							}
							$nuevoCampoDato .= $vguardar;
						}
					}
					$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_traduccion = " . $rs_mtc->fields['id_traduccion']);
				    if($rs->RecordCount()>0){
					$array_add = array();
					$array_add["dato"] = $nuevoCampoDato;
					$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
					$conn->Execute($insertSQL);
					}
				    $rs->Close();
					
					$rs_mtc->MoveNext();
				}
			}
			$rs_mtc->Close();

		}else{

			$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_traduccion = " . $campoIdTraduccion);
		    if($rs->RecordCount()>0){
			$array_add = array();
			$array_add["dato"] = $campoDato;
			$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
			$conn->Execute($insertSQL);
			}
		    $rs->Close();
			
		}
	
		if(isset($_POST['vincular_tipo1']) && $_POST['vincular_tipo1'] === "true" && !empty($id_multiple)){
			$rsv = $conn->Execute("SELECT * FROM " . preDB . "usuarios_asignacion WHERE id_usuario = " . $id_user . " AND id_multiple = " . $id_multiple);
			if($rsv->RecordCount() < 1){
				$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_asignacion WHERE id_asignacion = -1");
				$array_add = array();
				$array_add["id_usuario"] = $id_user;
				$array_add["id_multiple"] = $id_multiple;
				$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
				$conn->Execute($insertSQL);
				$rs->Close();
			}
			$rsv->Close();
		}
		///////////////////////////////////////////////////////
		///////////////////////////////////////////////////////
		
		logs("Modificó ".$clientes[$tipoUser]['nombre'] . ": " . $clientes[$tipoUser]['fichas'][$id_ficha]['nombre'] . " - " . $nombreFichaUsuarios);
		
	
	}else{ //// si el dato no existe
	
		$id_multiple = time();
		
			$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_traduccion = -1");
			$array_add = array();
			if(isset($_POST['publicar_tipo2']) && $_POST['publicar_tipo2'] === "true")
			{
				$array_add["id_usuario"] = $id_user;
			}
			$array_add["id_multiple"] = $id_multiple;
			$array_add["id_ficha"] = $id_ficha;
			$array_add["dato"] = $campoDato;
			$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
			$conn->Execute($insertSQL);
			$rs->Close();


		if((isset($_POST['publicar_tipo1']) && $_POST['publicar_tipo1'] === "true") || (isset($_POST['vincular_tipo1']) && $_POST['vincular_tipo1'] === "true") || (isset($_POST['guardar_tipo1']) && $_POST['guardar_tipo1'] === "true"))
		{
			$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_asignacion WHERE id_asignacion = -1");
			$array_add = array();
			$array_add["id_usuario"] = $id_user;
			$array_add["id_multiple"] = $id_multiple;
			$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
			$conn->Execute($insertSQL);
			$rs->Close();
		}
		
		logs("Creó ".$clientes[$tipoUser]['nombre'] . ": " . $clientes[$tipoUser]['fichas'][$id_ficha]['nombre'] . " - " . $nombreFichaUsuarios);
		
	} //// fin si el dato no existe
	
	
	
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios WHERE id_usuario = " . $id_user);
    if($rs->RecordCount()>0){
	$array_add = array();
	$array_add["fecha_modificacion"] = date("Y-m-d");
	$array_add["usr_modificador"] = $_SESSION['sess_id_usuario'];
	if(isset($_POST['campo_indice'])){
		$array_add["indice"] = $_POST['campo_indice'];
	}
	if(isset($_POST['tipoUsr'])){
		$array_add["id_tipo"] = $_POST['tipoUsr'];
	}
	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
	$conn->Execute($insertSQL);
	}
    $rs->Close();
	
	
	$solapa = $clientes[$tipoUser]['fichas'][$id_ficha]['solapa'];
	if(!empty($_GET['msg'])){
		$msg = "msg=" . urlencode($_GET['msg']) . "&msgx=" . urlencode (msg_datos_guardados);
	}else{
		if(isset($_POST['vincular_tipo1']) && $_POST['vincular_tipo1'] === "true"){
			$msg = "msgx=" . urlencode (msg_datos_vinculados);
		}else{
			$msg = "msgx=" . urlencode (msg_datos_guardados);
		}
	}

	$urlAd = "&accion=editar_ficha&id_dato=" . $id_multiple;
	header("location:" . $_SERVER['PHP_SELF'] . "?".$msg."&solapa=$solapa&id_traduccion=" . $id_traduccion . $urlAd);
	exit;
	
	} // fin si tiene permisos editar
	
}


////////////////////////////////////////////////////////////////////////////
// carga de ficha a editar / vincular
if(isset($_GET['accion']) && $_GET['accion'] == "editar_ficha")
{
	
	if(isset($tipoUser) && $tipoUser !== ""){
	}else if(isset($_SESSION['sess_tipoUser']) && $_SESSION['sess_tipoUser'] != ""){
		$tipoUser = $_SESSION['sess_tipoUser'];
	}else{
		header("location:../control/logout.php");
	}
	
	
	$id_multiple = !empty($_GET['id_dato']) ? $_GET['id_dato'] : 0;
	if(empty($id_multiple)){
		$_GET['accion'] = "";
	}else{
	$funciones = new funciones();
	$rs = $conn->Execute("SELECT * FROM " . preDB . "usuarios_traduccion WHERE id_multiple = " . $id_multiple);
		
		if(!$rs->RecordCount() > 0){
			$rs->Close();
			header("location:clientes.php?modAccion=CLIENTES_LISTA");
			exit;
		}
		
		$i = $rs->fields['id_ficha'];
		//$tipoUser = $_SESSION['sess_tipoUser'];
		$_POST['trad_campo_' . $i] = $rs->fields['id_traduccion'];
		$_POST['id_multiple' . $i] = $id_multiple;
		
		$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
		while(list($j,$valor) = each($arrDatos)){
		///////////////////////////////////////////////////////////////////////////////
		$dato = $valor;
		$formato = (isset($clientes[$tipoUser]['fichas'][$i]['campos'][$j]['tipo'])) ? $clientes[$tipoUser]['fichas'][$i]['campos'][$j]['tipo'] : "";
					
		$_POST['campo_' . $i . '_' . $j] = $funciones->formatearDatoLectura($dato, $formato);
		///////////////////////////////////////////////////////////////////////////////
		}
		$rs->Close();
	}
}


?>