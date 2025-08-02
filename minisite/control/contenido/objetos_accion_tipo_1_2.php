<?
if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "ObjlistFichas2") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "ObjlistFichas2")){
	
if(!empty($_POST['tipoList'])){
	
	$id_producto = $_POST['id_producto'];
	$id_cat = $_POST['id_cat'];
	$id_traduccion = $_POST['id_traduccion'];
	$i_ajax = $_POST['i'];
	$tipoObj = $_POST['tipoObj'];
	
}else{
	
	$id_producto = $_GET['id_producto'];
	$id_cat = $_GET['id_cat'];
	$id_traduccion = $_GET['id_traduccion'];
	$i_ajax = $_GET['i'];
	$tipoObj = $_GET['tipoObj'];
}
	
	
if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E") && isset($_GET['accion']) && $_GET['accion'] == "borrar_ficha2")
{
	
	$id_multiple = (int) $_GET['id_item'];

	borrar_ficha($id_multiple, "PROD");
	$rsdf2 = $conn->Execute("DELETE FROM " . preDB . "objetos_traduccion WHERE id_multiple = " . $id_multiple);
	$rsdf3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "objetos_traduccion");
	
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos WHERE id_contenido = " . $id_producto);
    if($rs->RecordCount() > 0){
	$array_add = array();
	$array_add["fecha_modificacion"] = date("Y-m-d");
	$array_add["usr_modificador"] = $_SESSION['sess_id_usuario'];
	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
	$conn->Execute($insertSQL);
	}
    $rs->Close();
	
	echo "<VSD_MSGOK><".msg_elemento_eliminado."></VSD_MSGOK>";
	
}

if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E") && isset($objetos[$tipoObj]['fichas']))
{
	for($i = 0; $i < count($objetos[$tipoObj]['fichas']); $i++)
	{
			$accion_item = "accion_item_ficha" . $i;
			$item = "item_ficha" . $i;

			if(isset($_POST[$accion_item]) && $_POST[$accion_item] == "borrar_ficha2"){
	
				$arrItems = isset($_POST[$item]) ? $_POST[$item] : "";
	
				if (is_array($arrItems) AND count($arrItems) > 0){
					
					for ($j = 0;$j < count($arrItems);$j++){
	
						$id_multiple = (int) $arrItems[$j];
	
						borrar_ficha($id_multiple, "PROD");
						$rsdf2 = $conn->Execute("DELETE FROM " . preDB . "objetos_traduccion WHERE id_multiple = " . $id_multiple);
	
		
					}
					$rsdf3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "objetos_traduccion");

					echo "<VSD_MSGOK><".msg_elementos_eliminados."></VSD_MSGOK>";
					
				}
			}
	}
}

	
	
	$camposf = $accionesf = $acciones_pief = $consultaf = $paramf = NULL;

	if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E")){
		$accionesf["editar"] = "contenido.php?accion=editar_ficha&solapa=" . $objetos[$tipoObj]['fichas'][$i_ajax]['solapa'];
		$accionesf["borrar"] = "_ficha2";
		$acciones_pief["borrar"] = "_ficha2";
	}else{
		$accionesf = array();
		$acciones_pief = array();
	}

	$arrayOrigen = array();
	$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . $id_producto . " AND " . preDB . "objetos_traduccion.id_ficha = " . $i_ajax . " AND " . preDB . "objetos_traduccion.id_idioma = " . $id_traduccion);
	if($rs->RecordCount() > 0){
		$ca = 0;
		while(!$rs->EOF){

			$arrayOrigen[$ca]['id_dato'] = $rs->fields['id_multiple'];
			$arrDatosF2 = split("\[_VSD_\]",$rs->fields['dato']);

			for($b=0;$b<count($objetos[$tipoObj]['fichas'][$i_ajax]['campos']);$b++){

				//if(!empty($objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['etiquetaListado'])){


					$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = "";
					if(isset($arrDatosF2[$b])){
						if($objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "checkBox"){
							
							$valoresCheckBox = split(";", $arrDatosF2[$b]);
							while(list($id, $valor) = each($valoresCheckBox)){
								if($valor != ""){
									$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] .= $objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['origen'][$valor] . "<br>";
								}
							}
							
						}else if($objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "radioButton" || $objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "menuSelect"){
							$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = (!empty($objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['origen'][$arrDatosF2[$b]])) ? $objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['origen'][$arrDatosF2[$b]] : "";
						}else{
							$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = (!empty($arrDatosF2[$b])) ? $arrDatosF2[$b] : "";
						}
					}

					if(!empty($objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['etiquetaListado'])){
						$camposf[$b]["etiquetaListado"] = 1;
					}
					$camposf[$b]["nombre"] = "campo_" . $i_ajax . "_" . $b;
					$camposf[$b]["etiqueta"] = (isset($objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['nombre'])) ? $objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['nombre'] : "";
					$camposf[$b]["tipo"] = $objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['tipo'];
					if($b == 0){
						$camposf[$b]["class"] = "link";
						$camposf[$b]["url"] = "contenido.php?accion=editar_ficha&solapa=" . $objetos[$tipoObj]['fichas'][$i_ajax]['solapa'];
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
	$paramf['identificadorSolapa'] = $objetos[$tipoObj]['fichas'][$i_ajax]['solapa'];
	$paramf['titulo'] = $objetos[$tipoObj]['fichas'][$i_ajax]['nombre'];

	listado($consultaf, $camposf, $accionesf, $acciones_pief, $paramf);






/////////////// FICHAS TIPO 1 EN OBJETOS
///////////////////////////////////////////////////
///////////////////////////////////////////////////
}else if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "ObjlistFichas1") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "ObjlistFichas1")){
	
if(!empty($_POST['tipoList'])){
	
	$id_producto = $_POST['id_producto'];
	$id_cat = $_POST['id_cat'];
	$id_traduccion = $_POST['id_traduccion'];
	$i_ajax = $_POST['i'];
	$tipoObj = $_POST['tipoObj'];
	
}else{
	
	$id_producto = $_GET['id_producto'];
	$id_cat = $_GET['id_cat'];
	$id_traduccion = $_GET['id_traduccion'];
	$i_ajax = $_GET['i'];
	$tipoObj = $_GET['tipoObj'];
}
	
	
	
if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E") && isset($_GET['accion']) && $_GET['accion'] == "borrar_ficha1_disp")
{

	$id_multiple = (int) $_GET['id_item'];

	borrar_ficha($id_multiple, "PROD");
	$rsdf2 = $conn->Execute("DELETE FROM " . preDB . "objetos_asignacion WHERE id_multiple = " . $id_multiple);
	$rsdf2 = $conn->Execute("DELETE FROM " . preDB . "objetos_traduccion WHERE id_multiple = " . $id_multiple);
	$rsdf3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "objetos_asignacion," . preDB . "objetos_traduccion");
	
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos WHERE id_contenido = " . $id_producto);
    if($rs->RecordCount() > 0){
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


if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E") && isset($objetos[$tipoObj]['fichas']))
{
	for($i = 0; $i < count($objetos[$tipoObj]['fichas']); $i++)
	{
			$accion_item = "accion_item_ficha" . $i . "_disp";
			$item = "item_ficha" . $i . "_disp";
			if(isset($_POST[$accion_item]) && $_POST[$accion_item] == "borrar_ficha1_disp"){
				
				$arrItems = isset($_POST[$item]) ? $_POST[$item] : "";
				
				if (is_array($arrItems) AND count($arrItems) > 0){
					
					for ($j = 0;$j < count($arrItems);$j++){
	
						$id_multiple = (int) $arrItems[$j];
	
						borrar_ficha($id_multiple, "PROD");
						$rsdf2 = $conn->Execute("DELETE FROM " . preDB . "objetos_asignacion WHERE id_multiple = " . $id_multiple);
						$rsdf2 = $conn->Execute("DELETE FROM " . preDB . "objetos_traduccion WHERE id_multiple = " . $id_multiple);
	
		
					}
					$rsdf3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "objetos_asignacion," . preDB . "objetos_traduccion");
					
					echo "<VSD_MSGOK><".msg_elementos_eliminados."></VSD_MSGOK>";
					echo "<VSD_ACCION><action_item_ficha" . $i_ajax . "></VSD_ACCION>";
					
				}
			}
	}
}
	
	




	
	
	$camposf = $accionesf = $acciones_pief = $consultaf = $paramf = NULL;

	if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E")){
		$accionesf["editar"] = "contenido.php?accion=editar_ficha&solapa=" . $objetos[$tipoObj]['fichas'][$i_ajax]['solapa'];
		$accionesf["borrar"] = "_ficha1_disp";
		$acciones_pief["borrar"] = "_ficha1_disp";
	}else{
		$accionesf = array();
		$acciones_pief = array();
	}

	$arrayOrigen = array();

	$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_ficha = " . $i_ajax . " AND id_idioma = " . $id_traduccion);
	if($rs->RecordCount() > 0){
		$ca = 0;
		while(!$rs->EOF){

			$arrayOrigen[$ca]['id_dato'] = $rs->fields['id_multiple'];
			$arrDatosF1d = split("\[_VSD_\]",$rs->fields['dato']);

			for($b=0;$b<count($objetos[$tipoObj]['fichas'][$i_ajax]['campos']);$b++){
				//if(!empty($objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['etiquetaListado'])){

					$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = "";
					if(isset($arrDatosF1d[$b])){
						if($objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "checkBox"){
							
							$valoresCheckBox = split(";", $arrDatosF1d[$b]);
							while(list($id, $valor) = each($valoresCheckBox)){
								if($valor != ""){
									$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] .= $objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['origen'][$valor] . "<br>";
								}
							}
							
						}else if($objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "radioButton" || $objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "menuSelect"){
							$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = (!empty($objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['origen'][$arrDatosF1d[$b]])) ? $objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['origen'][$arrDatosF1d[$b]] : "";
						}else{
							$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = (!empty($arrDatosF1d[$b])) ? $arrDatosF1d[$b] : "";
						}
					}


					if(!empty($objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['etiquetaListado'])){
						$camposf[$b]["etiquetaListado"] = 1;
					}
					$camposf[$b]["nombre"] = "campo_" . $i_ajax . "_" . $b;
					$camposf[$b]["etiqueta"] = (isset($objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['nombre'])) ? $objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['nombre'] : "";
					$camposf[$b]["tipo"] = $objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['tipo'];
					if($b == 0){
						$camposf[$b]["class"] = "link";
						$camposf[$b]["url"] = "contenido.php?accion=editar_ficha&solapa=" . $objetos[$tipoObj]['fichas'][$i_ajax]['solapa'];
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
	$paramf['identificadorSolapa'] = $objetos[$tipoObj]['fichas'][$i_ajax]['solapa'];
	$paramf['titulo'] = fra_elementos_disponibles;

	listado($consultaf, $camposf, $accionesf, $acciones_pief, $paramf);
	
	





}else if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "ObjlistFichas1actual") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "ObjlistFichas1actual")){
	
if(!empty($_POST['tipoList'])){
	
	$id_producto = $_POST['id_producto'];
	$id_cat = $_POST['id_cat'];
	$id_traduccion = $_POST['id_traduccion'];
	$i_ajax = $_POST['i'];
	$tipoObj = $_POST['tipoObj'];
	
}else{
	
	$id_producto = $_GET['id_producto'];
	$id_cat = $_GET['id_cat'];
	$id_traduccion = $_GET['id_traduccion'];
	$i_ajax = $_GET['i'];
	$tipoObj = $_GET['tipoObj'];
}
	
if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E") && isset($_GET['accion']) && $_GET['accion'] == "borrar_ficha1")
{
	
	desvincular_ficha($_GET['id_item'], $id_producto, "PROD");
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos WHERE id_contenido = " . $id_producto);
    if($rs->RecordCount() > 0){
	$array_add = array();
	$array_add["fecha_modificacion"] = date("Y-m-d");
	$array_add["usr_modificador"] = $_SESSION['sess_id_usuario'];
	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
	$conn->Execute($insertSQL);
	}
    $rs->Close();
	
	echo "<VSD_MSGOK><".msg_elemento_desvinculado."></VSD_MSGOK>";
	
}

$id_prod = $id_producto;
if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E") && isset($objetos[$tipoObj]['fichas']))
{
	for($i = 0; $i < count($objetos[$tipoObj]['fichas']); $i++)
	{
			$accion_item = "accion_item_ficha" . $i;
			$item = "item_ficha" . $i;
			if(isset($_POST[$accion_item]) && $_POST[$accion_item] == "borrar_ficha1"){
				
				$arrItems = isset($_POST[$item]) ? $_POST[$item] : "";
				
				if (is_array($arrItems) AND count($arrItems) > 0){
					
					for ($j = 0;$j < count($arrItems);$j++){
	
						desvincular_ficha($arrItems[$j], $id_prod, "PROD");
	
					}
	
					//$conn->Execute("UPDATE " . preDB . "objetos SET fecha_modificacion = '" . date("Y-m-d") . "', usr_modificador = " . $_SESSION['sess_id_usuario'] . " WHERE id_contenido = " . $id_prod);
					$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos WHERE id_contenido = " . $id_prod);
				    if($rs->RecordCount() > 0){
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

	if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E")){
		$accionesf["borrar"] = "_ficha1";
		$acciones_pief["borrar"] = "_ficha1";
	}else{
		$accionesf = array();
		$acciones_pief = array();
	}

	$arrayOrigen = array();

	$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_asignacion, " . preDB . "objetos_traduccion WHERE " . preDB . "objetos_asignacion.id_multiple = " . preDB . "objetos_traduccion.id_multiple AND " . preDB . "objetos_asignacion.id_contenido = " . $id_producto . " AND " . preDB . "objetos_traduccion.id_ficha = " . $i_ajax . " AND " . preDB . "objetos_traduccion.id_idioma = " . $id_traduccion);
	if($rs->RecordCount() > 0){

		$ca = 0;
		while(!$rs->EOF){
			$arrayOrigen[$ca]['id_dato'] = $rs->fields['id_multiple'];
			$arrDatosF1 = split("\[_VSD_\]",$rs->fields['dato']);

			for($b=0;$b<count($objetos[$tipoObj]['fichas'][$i_ajax]['campos']);$b++){
				//if(!empty($objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['etiquetaListado'])){

					$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = "";
					if(isset($arrDatosF1[$b])){
						if($objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "checkBox"){
							
							$valoresCheckBox = split(";", $arrDatosF1[$b]);
							while(list($id, $valor) = each($valoresCheckBox)){
								if($valor != ""){
									$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] .= $objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['origen'][$valor] . "<br>";
								}
							}
							
						}else if($objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "radioButton" || $objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "menuSelect"){
							$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = (!empty($objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['origen'][$arrDatosF1[$b]])) ? $objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['origen'][$arrDatosF1[$b]] : "";
						}else{
							$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = (!empty($arrDatosF1[$b])) ? $arrDatosF1[$b] : "";
						}
					}


					if(!empty($objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['etiquetaListado'])){
						$camposf[$b]["etiquetaListado"] = 1;
					}
					$camposf[$b]["nombre"] = "campo_" . $i_ajax . "_" . $b;
					$camposf[$b]["etiqueta"] = (isset($objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['nombre'])) ? $objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['nombre'] : "";
					$camposf[$b]["tipo"] = $objetos[$tipoObj]['fichas'][$i_ajax]['campos'][$b]['tipo'];

				//}
			}

		$ca++;
		$rs->MoveNext();
		}
	}
	$rs->Close();

	$consultaf["arrayOrigen"] = $arrayOrigen;

	$paramf['identificadorListado'] = "item_ficha" . $i_ajax;
	$paramf['identificadorSolapa'] = $objetos[$tipoObj]['fichas'][$i_ajax]['solapa'];
	$paramf['titulo'] = $objetos[$tipoObj]['fichas'][$i_ajax]['nombre'];

	listado($consultaf, $camposf, $accionesf, $acciones_pief, $paramf);
	
	









}

















if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E") && (isset($_GET['accion']) && ($_GET['accion'] == "borrarimage2" || $_GET['accion'] == "borrarfile2" || $_GET['accion'] == "borrarimage1" || $_GET['accion'] == "borrarfile1")))
{

	if(isset($tipoObj) && $tipoObj !== ""){
	}else if(isset($_SESSION['sess_tipoObj']) && $_SESSION['sess_tipoObj'] != ""){
		$tipoObj = $_SESSION['sess_tipoObj'];
	}else{
		header("location:../control/logout.php");
	}
	//$tipoObj = isset($_SESSION['sess_tipoObj']) ? $_SESSION['sess_tipoObj'] : 0;

	$id_producto = (!empty($_GET['id_prod'])) ? $_GET['id_prod'] : (!empty($_SESSION['sess_id_prod'])) ? $_SESSION['sess_id_prod'] : 0;
	$id_multiple = $_GET['id_multiple'];
	$id_item = $_GET['id_item'];
	$id_ficha = (int) $_GET['id_ficha'];
	$id_campo = (int) $_GET['id_campo'];
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_traduccion = " . $id_item);
	$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
	
	
	if($_GET['accion'] == "borrarimage2" || $_GET['accion'] == "borrarfile2")
	{
		$rsa = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = ".$id_producto." AND " . preDB . "objetos_traduccion.id_multiple = " . $id_multiple . " AND " . preDB . "objetos_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "objetos_traduccion.dato LIKE '%".$arrDatos[$id_campo]."%' AND " . preDB . "objetos_traduccion.id_traduccion <> ".$id_item);
	}
	else if($_GET['accion'] == "borrarimage1" || $_GET['accion'] == "borrarfile1")
	{
    	$rsa = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_asignacion," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_asignacion.id_contenido AND " . preDB . "objetos_asignacion.id_multiple = " . preDB . "objetos_traduccion.id_multiple AND " . preDB . "objetos.id_contenido = ".$id_producto." AND " . preDB . "objetos_traduccion.id_multiple = " . $id_multiple . " AND " . preDB . "objetos_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "objetos_traduccion.dato LIKE '%".$arrDatos[$id_campo]."%' AND " . preDB . "objetos_traduccion.id_traduccion <> ".$id_item);
	}
	
	$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . (int) $id_producto);
	$arrDatosL = split("\[_VSD_\]",$rsc->fields['dato']);
	$nombreobj = $arrDatosL[0];
	$idTipo = $rsc->fields['id_tipo'];
	$rsc->Close();
	
	if($rsa->RecordCount() < 1){

	 	$arrDatos[$id_campo] = (isset($arrDatos[$id_campo])) ? $arrDatos[$id_campo] : "";
		$img_borrar = "../contenido/objetos/" . $arrDatos[$id_campo];
		@unlink($img_borrar);
		
		if(isset($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
			while(list($id,$tam) = each($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
				$tamaniomini = split("x",$tam);
				$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
				$img_borrar = "../contenido/objetos/mini_" . $tam . "/" . $arrDatos[$id_campo];
				@unlink($img_borrar);
			}
			
			
			
		}
		
	   
	}
	$rsa->Close();
	$rs->Close();
	
   logs("Eliminó archivo ".$arrDatos[$id_campo]." de " . $objetos[$idTipo]['nombre'].": " . $nombreobj." - " . $objetos[$tipoObj]['fichas'][$id_ficha]['nombre']);
   
   $arrDatos[$id_campo] = "";
   $arrDatos = implode("[_VSD_]",$arrDatos);
   $arrDatos = addslashes($arrDatos);
   
	$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_traduccion = " . $id_item);
    if($rs->RecordCount() > 0){
	$array_add = array();
	$array_add["dato"] = $arrDatos;
	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
	$conn->Execute($insertSQL);
    $rs->Close();
   
	$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos WHERE id_contenido = " . $id_producto);
    if($rs->RecordCount() > 0){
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





if((isset($_POST['publicar_tipo2_OBJ']) && $_POST['publicar_tipo2_OBJ'] === "true") || ((isset($_POST['publicar_tipo1_OBJ']) && $_POST['publicar_tipo1_OBJ'] === "true") || (isset($_POST['vincular_tipo1_OBJ']) && $_POST['vincular_tipo1_OBJ'] === "true") || (isset($_POST['guardar_tipo1_OBJ']) && $_POST['guardar_tipo1_OBJ'] === "true")))
{
	
	if(isset($_POST['tipoObj']) && isset($objetos[$_POST['tipoObj']])){
		$tipoObj = (int) $_POST['tipoObj'];
	}else{
		header("location:../control/logout.php");
	}
	//$tipoObj = (!empty($_POST['tipoObj']) && isset($objetos[$_POST['tipoObj']])) ? $_POST['tipoObj'] : 0;
	
	$id_producto = (!empty($_POST['id_prod'])) ? $_POST['id_prod'] : (!empty($_SESSION['sess_id_prod'])) ? $_SESSION['sess_id_prod'] : 0;
		
	if(tienePermisos("CONTENIDO", "objetos", $tipoObj, "E") && $id_producto > 0)
	{
	
	$id_ficha = (!empty($_POST['id_ficha']) && isset($objetos[$tipoObj]['fichas'][$_POST['id_ficha']])) ? $_POST['id_ficha'] : 0;
	$solapa = $objetos[$tipoObj]['fichas'][$id_ficha]['solapa'];
	$_GET['msg'] = "";
	
	$funciones = new funciones();
	$campoIdTraduccion = (!empty($_POST["trad_campo_" . $id_ficha])) ? $_POST["trad_campo_" . $id_ficha] : 0;
	$nombreCategoria = "";
	
	$campoDato = "";
	for($j = 0; $j < count($objetos[$tipoObj]['fichas'][$id_ficha]['campos']); $j++){
		
		//// si el dato no existe //////////////////////////////////////////////////////////
			if(!empty($_POST['id_multiple' . $id_ficha])){
				$id_multiple = $_POST['id_multiple' . $id_ficha];
			}
			
			///////////////////////////////////////////////////////
			if($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "longText" || $objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "editorLongText"){
				
				if(!empty($objetos[$tipoObj]['editor']['tipoEditor']) && $objetos[$tipoObj]['editor']['tipoEditor'] == "flash"){
					$_POST["campo_" . $id_ficha . "_" . $j] = str_replace($PATRON_BUSCAR, $PATRON_REEMPLAZAR, $_POST["campo_" . $id_ficha . "_" . $j]);
				}
				
			}else if($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "image" || $objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "file"){ // si es image o file
			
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
						
						if(isset($_POST['publicar_tipo2_OBJ']) && $_POST['publicar_tipo2_OBJ'] === "true")
						{
							$rsTodas = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = ".$id_producto." AND " . preDB . "objetos_traduccion.id_multiple = ".$id_multiple." AND " . preDB . "objetos_traduccion.id_ficha = " . $id_ficha . " ORDER BY " . preDB . "objetos_traduccion.id_ficha");
						}
						else
						{
							$rsTodas = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_asignacion," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_asignacion.id_contenido AND " . preDB . "objetos_asignacion.id_multiple = " . preDB . "objetos_traduccion.id_multiple AND " . preDB . "objetos_asignacion.id_multiple = ".$id_multiple." AND " . preDB . "objetos.id_contenido = ".$id_producto."  AND " . preDB . "objetos_traduccion.id_ficha = " . $id_ficha . " ORDER BY " . preDB . "objetos_traduccion.id_ficha");
						}
						if($rsTodas->RecordCount() > 0){
							while(!$rsTodas->EOF){
								
								$arrDatos = split("\[_VSD_\]",$rsTodas->fields['dato']);
								$arrDatos[$j] = (isset($arrDatos[$j])) ? $arrDatos[$j] : "";
								$img_borrar = "../contenido/objetos/" . $arrDatos[$j];
								@unlink($img_borrar);
								
								if(isset($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
									while(list($id,$tam) = each($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
										$tamaniomini = split("x",$tam);
										$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
										$img_borrar = "../contenido/objetos/mini_" . $tam . "/" . $arrDatos[$j];
										@unlink($img_borrar);
									}
								}
								
							$rsTodas->MoveNext();
							}
						}
						$rsTodas->Close();
						
					}else{ /// modificar solo esta traduccion
						
						$nombreImgSubir = strtolower (ereg_replace( " ", "_", $tmp_nombre_img[0])) . "." . $tmp_nombre_img[1];
						$img_subir = "../contenido/objetos/" . $nombreImgSubir;
						
						if(isset($_POST['publicar_tipo2_OBJ']) && $_POST['publicar_tipo2_OBJ'] === "true")
						{
							$rsse = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_multiple = ".$id_multiple." AND " . preDB . "objetos.id_contenido = ".$id_producto."  AND " . preDB . "objetos_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "objetos_traduccion.dato LIKE '%".$nombreImgSubir."%' AND " . preDB . "objetos_traduccion.id_traduccion <> ".$campoIdTraduccion);
						}
						else
						{
							$rsse = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_asignacion," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_asignacion.id_contenido AND " . preDB . "objetos_asignacion.id_multiple = " . preDB . "objetos_traduccion.id_multiple AND " . preDB . "objetos_asignacion.id_multiple = ".$id_multiple." AND " . preDB . "objetos.id_contenido = ".$id_producto."  AND " . preDB . "objetos_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "objetos_traduccion.dato LIKE '%".$nombreImgSubir."%' AND " . preDB . "objetos_traduccion.id_traduccion <> ".$campoIdTraduccion);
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
					if(isset($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
						reset($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['miniatura']);
						$up_archivo->thumbs = array();
		    			while(list($id,$tam) = each($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
							$up_archivo->thumbs[] = $tam;
						}
					}
					if($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "image"){
						//$Arr_ext_accept = array(".gif", ".jpg", ".jpeg",".png", ".swf");
						$Arr_ext_accept = array(".gif", ".mov", ".jpg", ".jpeg",".png", ".swf", ".flv", ".asf", ".asx", ".avi", ".mpeg", ".mpa", ".mpe", ".mpg", ".wav", ".wmv", ".mov", ".mp3", ".mp4", ".qt", ".ra", ".ram", ".rm");
		    		}else if($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "file"){
						$Arr_ext_accept = array(".zip", ".mov", ".tar", ".rar", ".tgz", ".arc", ".arj", ".cab", ".taz", ".z",".mp3", ".wma", ".midi", ".wav", ".snd", ".au", ".aif", ".aifc", ".aiff", ".mid", ".rmi", ".mpeg", ".asf", ".mpg", ".avi", ".wmv", ".ra",".gif", ".jpg", ".jpeg",".png",".ai", ".swf", ".flv", ".doc", ".docx", ".dot", ".ans", ".asc", ".mcw", ".xls", ".xlsx", ".xlt", ".ppt", ".pptx", ".pps", ".ppsx", ".pot", ".mht", ".pdf", ".html", ".htm", ".txt", ".css", ".rtf", ".xml", ".csv", ".ini");
					}
					$Upload_dir = "../contenido/objetos";
					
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
			if($j == 0){
				$nombreCategoria = isset($_POST["campo_" . $id_ficha . "_" . $j]) ? $_POST["campo_" . $id_ficha . "_" . $j] : "";
			}
				
			$dato = isset($_POST["campo_" . $id_ficha . "_" . $j]) ? $_POST["campo_" . $id_ficha . "_" . $j] : NULL;
			$formato = $objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['tipo'];
			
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
			
			if(isset($_POST['publicar_tipo2_OBJ']) && $_POST['publicar_tipo2_OBJ'] === "true")
			{
				$rs_mtc = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_multiple = ".$id_multiple." AND " . preDB . "objetos.id_contenido = ".$id_producto." AND " . preDB . "objetos_traduccion.id_ficha = ".$id_ficha);
			}
			else
			{
				$rs_mtc = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_asignacion," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_asignacion.id_contenido AND " . preDB . "objetos_asignacion.id_multiple = " . preDB . "objetos_traduccion.id_multiple AND " . preDB . "objetos_asignacion.id_multiple = ".$id_multiple." AND " . preDB . "objetos.id_contenido = ".$id_producto." AND " . preDB . "objetos_traduccion.id_ficha = ".$id_ficha);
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
							if($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "image" || $objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "file"){
								$arrDatoVerificar[$j] = (isset($arrDatoVerificar[$j])) ? $arrDatoVerificar[$j] : "";
								$img_borrar = "../contenido/objetos/" . $arrDatoVerificar[$j];
								@unlink($img_borrar);
								
								if(isset($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
									while(list($id,$tam) = each($objetos[$tipoObj]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
										$tamaniomini = split("x",$tam);
										$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
										$img_borrar = "../contenido/objetos/mini_" . $tam . "/" . $arrDatoVerificar[$j];
										@unlink($img_borrar);
									}
								}
								
							}
							$nuevoCampoDato .= $vguardar;
						}
					}
					$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_traduccion = " . $rs_mtc->fields['id_traduccion']);
				    if($rs->RecordCount() > 0){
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

			$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_traduccion = " . $campoIdTraduccion);
		    if($rs->RecordCount() > 0){
			$array_add = array();
			$array_add["dato"] = $campoDato;
			$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
			$conn->Execute($insertSQL);
			}
		    $rs->Close();
			
		}
		
		$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . (int) $id_producto);
		$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
		$nombreobj = $arrDatos[0];
		$rsc->Close();
	
		logs("Modificó ". $nombreCategoria . " en " . $objetos[$tipoObj]['nombre'].": " . $nombreobj." - " . $objetos[$tipoObj]['fichas'][$id_ficha]['nombre']);
	
		if(isset($_POST['vincular_tipo1_OBJ']) && $_POST['vincular_tipo1_OBJ'] === "true" && !empty($id_multiple)){
			$rsv = $conn->Execute("SELECT * FROM " . preDB . "objetos_asignacion WHERE id_contenido = " . $id_producto . " AND id_multiple = " . $id_multiple);
			if($rsv->RecordCount() < 1){
				$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_asignacion WHERE id_asignacion = -1");
				$array_add = array();
				$array_add["id_contenido"] = $id_producto;
				$array_add["id_multiple"] = $id_multiple;
				$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
				$conn->Execute($insertSQL);
				$rs->Close();
			}
			$rsv->Close();
		}
		///////////////////////////////////////////////////////
		///////////////////////////////////////////////////////
	
	}else{ //// si el dato no existe
	
		$id_multiple = time();
		
		$rs_mtc = $conn->Execute("SELECT * FROM " . preDB . "idiomas WHERE 1");
		while(!$rs_mtc->EOF){

			$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_traduccion = -1");
			$array_add = array();
			if(isset($_POST['publicar_tipo2_OBJ']) && $_POST['publicar_tipo2_OBJ'] === "true")
			{
				$array_add["id_contenido"] = $id_producto;
			}
			$array_add["id_multiple"] = $id_multiple;
			$array_add["id_ficha"] = $id_ficha;
			$array_add["id_idioma"] = $rs_mtc->fields['id_idioma'];
			$array_add["dato"] = $campoDato;
			$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
			$conn->Execute($insertSQL);
			$rs->Close();

			$rs_mtc->MoveNext();

		}
		$rs_mtc->Close();
		
		$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . (int) $id_producto);
		$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
		$nombreobj = $arrDatos[0];
		$rsc->Close();
	
		logs("Creó ". $nombreCategoria . " en " . $objetos[$tipoObj]['nombre'].": " . $nombreobj." - " . $objetos[$tipoObj]['fichas'][$id_ficha]['nombre']);
		
		if((isset($_POST['publicar_tipo1_OBJ']) && $_POST['publicar_tipo1_OBJ'] === "true") || (isset($_POST['vincular_tipo1_OBJ']) && $_POST['vincular_tipo1_OBJ'] === "true") || (isset($_POST['guardar_tipo1_OBJ']) && $_POST['guardar_tipo1_OBJ'] === "true"))
		{
			$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_asignacion WHERE id_asignacion = -1");
			$array_add = array();
			$array_add["id_contenido"] = $id_producto;
			$array_add["id_multiple"] = $id_multiple;
			$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
			$conn->Execute($insertSQL);
			$rs->Close();
		}
		
		
		
	} //// fin si el dato no existe
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos WHERE id_contenido = " . $id_producto);
    if($rs->RecordCount() > 0){
	$array_add = array();
	$array_add["fecha_modificacion"] = date("Y-m-d");
	$array_add["usr_modificador"] = $_SESSION['sess_id_usuario'];
	if(isset($_POST['campo_indice'])){
		$array_add["indice"] = $_POST['campo_indice'];
	}
	if(isset($_POST['id_tipo'])){
		$array_add["id_tipo"] = $_POST['id_tipo'];
	}
	if(isset($_POST['campo_ord'])){
		$array_add["ord"] = $_POST['campo_ord'];
	}
	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
	$conn->Execute($insertSQL);
	}
    $rs->Close();
	
	
	$solapa = $objetos[$tipoObj]['fichas'][$id_ficha]['solapa'];
	if(!empty($_GET['msg'])){
		$msg = "msg=" . urlencode($_GET['msg']) . "&msgx=" . urlencode (msg_datos_guardados);
	}else{
		if(isset($_POST['vincular_tipo1_OBJ']) && $_POST['vincular_tipo1_OBJ'] === "true"){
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
	
	if(isset($tipoObj) && $tipoObj !== ""){
	}else if(isset($_SESSION['sess_tipoObj']) && $_SESSION['sess_tipoObj'] != ""){
		$tipoObj = $_SESSION['sess_tipoObj'];
	}else{
		header("location:../control/logout.php");
	}


	$id_multiple = !empty($_GET['id_dato']) ? $_GET['id_dato'] : 0;
	if(empty($id_multiple)){
		$_GET['accion'] = "";
	}else{
	$funciones = new funciones();
	$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE id_multiple = " . $id_multiple . " AND id_idioma = " . $id_traduccion);
		
		if(!$rs->RecordCount() > 0){
			$rs->Close();
			header("location:contenido.php?modAccion=CTDO_OBJETOS");
			exit;
		}
		
		$i = $rs->fields['id_ficha'];
		//$tipoObj = $_SESSION['sess_tipoObj'];
		$_POST['trad_campo_' . $i] = $rs->fields['id_traduccion'];
		$_POST['id_multiple' . $i] = $id_multiple;
		
		$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
		while(list($j,$valor) = each($arrDatos)){
		///////////////////////////////////////////////////////////////////////////////
		$dato = $valor;
		$formato = (isset($objetos[$tipoObj]['fichas'][$i]['campos'][$j]['tipo'])) ? $objetos[$tipoObj]['fichas'][$i]['campos'][$j]['tipo'] : "";
					
		$_POST['campo_' . $i . '_' . $j] = $funciones->formatearDatoLectura($dato, $formato);
		///////////////////////////////////////////////////////////////////////////////
		}
		$rs->Close();
	}
}


?>