<?
if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "listFichas2") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "listFichas2")){
	

if(!empty($_POST['tipoList'])){
	
	$id_grupo = $_POST['id_grupo'];
	$id_cat = $_POST['id_cat'];
	$id_traduccion = $_POST['id_traduccion'];
	$i_ajax = $_POST['i'];
	$idContenidos = $_POST['idContenidos'];
	
}else{
	
	$id_grupo = $_GET['id_grupo'];
	$id_cat = $_GET['id_cat'];
	$id_traduccion = $_GET['id_traduccion'];
	$i_ajax = $_GET['i'];
	$idContenidos = $_GET['idContenidos'];
}
	
	
if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && isset($_GET['accion']) && $_GET['accion'] == "borrar_ficha2")
{
	
	//$solapa = $_GET['solapa'];
	$id_multiple = (int) $_GET['id_item'];

	borrar_ficha($id_multiple, "CTDO");
	$rsdf2 = $conn->Execute("DELETE FROM " . preDB . "contenido_traduccion WHERE id_multiple = " . $id_multiple);
	$rsdf3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "contenido_traduccion");

	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE id_contenido = " . $id_cat);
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






////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////
if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E"))
{
	
	if(isset($idContenidos) && $idContenidos !== ""){
	}else if(isset($_SESSION['sess_idContenidos']) && isset($contenidos[$_SESSION['sess_idContenidos']])){
		$idContenidos = (int) $_SESSION['sess_idContenidos'];
	}else{
		header("location:../control/logout.php");
	}
	//$idContenidos = !empty($_SESSION['sess_idContenidos']) ? $_SESSION['sess_idContenidos'] : 0;
	
	if(isset($contenidos[$idContenidos]['fichas']))
	{
		for($i = 0; $i < count($contenidos[$idContenidos]['fichas']); $i++)
		{
			$accion_item = "accion_item_ficha" . $i;
			$item = "item_ficha" . $i;
			if(isset($_POST[$accion_item]) && $_POST[$accion_item] == "borrar_ficha2")
			{

				$arrItems = isset($_POST[$item]) ? $_POST[$item] : "";

				if (is_array($arrItems) AND count($arrItems) > 0)
				{
				
					for ($j = 0;$j < count($arrItems);$j++)
					{

						$id_multiple = (int) $arrItems[$j];

						borrar_ficha($id_multiple, "CTDO");
						$rsdf2 = $conn->Execute("DELETE FROM " . preDB . "contenido_traduccion WHERE id_multiple = " . $id_multiple);

	
					}
					$rsdf3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "contenido_traduccion");

					echo "<VSD_MSGOK><".msg_elementos_eliminados."></VSD_MSGOK>";
				
				}
			}
		}
	}
} /// fin si tiene permisos editar


	
	
	$camposf = $accionesf = $acciones_pief = $consultaf = $paramf = NULL;
		
	if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E")){
		$accionesf["editar"] = "contenido.php?accion=editar_ficha&solapa=" . $contenidos[$idContenidos]['fichas'][$i_ajax]['solapa'];
		$accionesf["borrar"] = "_ficha2";
		$acciones_pief["borrar"] = "_ficha2";
	}else{
		$accionesf = array();
		$acciones_pief = array();
	}
	
	$arrayOrigen = array();
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . $id_cat . " AND " . preDB . "contenido_traduccion.id_ficha = " . $i_ajax . " AND " . preDB . "contenido_traduccion.id_idioma = " . $id_traduccion);
	if($rs->RecordCount() > 0){
		$ca = 0;
		while(!$rs->EOF){
			
			$arrayOrigen[$ca]['id_dato'] = $rs->fields['id_multiple'];
			$arrDatosF2 = split("\[_VSD_\]",$rs->fields['dato']);
			
			for($b=0;$b<count($contenidos[$idContenidos]['fichas'][$i_ajax]['campos']);$b++){

				//if(!empty($contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['etiquetaListado'])){
					
					
					$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = "";
					if(isset($arrDatosF2[$b])){
						if($contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "checkBox"){
							
							$valoresCheckBox = split(";", $arrDatosF2[$b]);
							while(list($id, $valor) = each($valoresCheckBox)){
								if($valor != ""){
									$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] .= $contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['origen'][$valor] . "<br>";
								}
							}
							
						}else if($contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "radioButton" || $contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "menuSelect"){
							$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = (!empty($contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['origen'][$arrDatosF2[$b]])) ? $contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['origen'][$arrDatosF2[$b]] : "";
						}else{
							$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = (!empty($arrDatosF2[$b])) ? $arrDatosF2[$b] : "";
						}
					}
					
					if(!empty($contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['etiquetaListado'])){
						$camposf[$b]["etiquetaListado"] = 1;
					}
					$camposf[$b]["nombre"] = "campo_" . $i_ajax . "_" . $b;
					$camposf[$b]["etiqueta"] = (isset($contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['nombre'])) ? $contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['nombre'] : "";
					$camposf[$b]["tipo"] = $contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['tipo'];
					if($b == 0){
						$camposf[$b]["class"] = "link";
						$camposf[$b]["url"] = "contenido.php?accion=editar_ficha&solapa=" . $contenidos[$idContenidos]['fichas'][$i_ajax]['solapa'];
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
	$paramf['identificadorSolapa'] = $contenidos[$idContenidos]['fichas'][$i_ajax]['solapa'];
	$paramf['titulo'] = $contenidos[$idContenidos]['fichas'][$i_ajax]['nombre'];
	
	listado($consultaf, $camposf, $accionesf, $acciones_pief, $paramf);
	
	
	
	



}else if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "listFichas1") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "listFichas1")){
	
if(!empty($_POST['tipoList'])){
	
	$id_grupo = $_POST['id_grupo'];
	$id_cat = $_POST['id_cat'];
	$id_traduccion = $_POST['id_traduccion'];
	$i_ajax = $_POST['i'];
	$idContenidos = $_POST['idContenidos'];
	
}else{
	
	$id_grupo = $_GET['id_grupo'];
	$id_cat = $_GET['id_cat'];
	$id_traduccion = $_GET['id_traduccion'];
	$i_ajax = $_GET['i'];
	$idContenidos = $_GET['idContenidos'];
}
	

if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && isset($_GET['accion']) && $_GET['accion'] == "borrar_ficha1_disp")
{
	
	$id_multiple = (int) $_GET['id_item'];

	borrar_ficha($id_multiple, "CTDO");
	$rsdf2 = $conn->Execute("DELETE FROM " . preDB . "contenido_asignacion WHERE id_multiple = " . $id_multiple);
	$rsdf2 = $conn->Execute("DELETE FROM " . preDB . "contenido_traduccion WHERE id_multiple = " . $id_multiple);
	$rsdf3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "contenido_asignacion," . preDB . "contenido_traduccion");
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE id_contenido = " . $id_cat);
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


if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E"))
{

if(isset($idContenidos) && $idContenidos !== ""){
}else if(isset($_SESSION['sess_idContenidos']) && isset($contenidos[$_SESSION['sess_idContenidos']])){
	$idContenidos = (int) $_SESSION['sess_idContenidos'];
}else{
	header("location:../control/logout.php");
}
//$idContenidos = !empty($_SESSION['sess_idContenidos']) ? $_SESSION['sess_idContenidos'] : 0;

if(isset($contenidos[$idContenidos]['fichas'])){
for($i = 0; $i < count($contenidos[$idContenidos]['fichas']); $i++){
		$accion_item = "accion_item_ficha" . $i . "_disp";
		$item = "item_ficha" . $i . "_disp";
		if(isset($_POST[$accion_item]) && $_POST[$accion_item] == "borrar_ficha1_disp"){
			
			$arrItems = isset($_POST[$item]) ? $_POST[$item] : "";
			
			if (is_array($arrItems) AND count($arrItems) > 0){
				
				for ($j = 0;$j < count($arrItems);$j++){

					$id_multiple = (int) $arrItems[$j];

					borrar_ficha($id_multiple, "CTDO");
					$rsdf2 = $conn->Execute("DELETE FROM " . preDB . "contenido_asignacion WHERE id_multiple = " . $id_multiple);
					$rsdf2 = $conn->Execute("DELETE FROM " . preDB . "contenido_traduccion WHERE id_multiple = " . $id_multiple);

	
				}
				$rsdf3 = $conn->Execute("OPTIMIZE TABLE " . preDB . "contenido_asignacion," . preDB . "contenido_traduccion");

				echo "<VSD_MSGOK><".msg_elementos_eliminados."></VSD_MSGOK>";
				echo "<VSD_ACCION><action_item_ficha" . $i_ajax . "></VSD_ACCION>";
				
			}
		}
}
}
}



	
	$camposf = $accionesf = $acciones_pief = $consultaf = $paramf = NULL;

	if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E")){
		$accionesf["editar"] = "contenido.php?accion=editar_ficha&solapa=" . $contenidos[$idContenidos]['fichas'][$i_ajax]['solapa'];
		$accionesf["borrar"] = "_ficha1_disp";
		$acciones_pief["borrar"] = "_ficha1_disp";
	}else{
		$accionesf = array();
		$acciones_pief = array();
	}
	
	$arrayOrigen = array();
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_traduccion WHERE id_ficha = " . $i_ajax . " AND id_idioma = " . $id_traduccion);
	if($rs->RecordCount() > 0){
		$ca = 0;
		while(!$rs->EOF){
			
			$arrayOrigen[$ca]['id_dato'] = $rs->fields['id_multiple'];
			$arrDatosF1d = split("\[_VSD_\]",$rs->fields['dato']);
			
			for($b=0;$b<count($contenidos[$idContenidos]['fichas'][$i_ajax]['campos']);$b++){
				//if(!empty($contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['etiquetaListado'])){
					
					$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = "";
					if(isset($arrDatosF1d[$b])){
						if($contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "checkBox"){
							
							$valoresCheckBox = split(";", $arrDatosF1d[$b]);
							while(list($id, $valor) = each($valoresCheckBox)){
								if($valor != ""){
									$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] .= $contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['origen'][$valor] . "<br>";
								}
							}
							
						}else if($contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "radioButton" || $contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "menuSelect"){
							$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = (!empty($contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['origen'][$arrDatosF1d[$b]])) ? $contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['origen'][$arrDatosF1d[$b]] : "";
						}else{
							$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = (!empty($arrDatosF1d[$b])) ? $arrDatosF1d[$b] : "";
						}
					}

					if(!empty($contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['etiquetaListado'])){
						$camposf[$b]["etiquetaListado"] = 1;
					}
					$camposf[$b]["nombre"] = "campo_" . $i_ajax . "_" . $b;
					$camposf[$b]["etiqueta"] = (isset($contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['nombre'])) ? $contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['nombre'] : "";
					$camposf[$b]["tipo"] = $contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['tipo'];
					if($b == 0){
						$camposf[$b]["class"] = "link";
						$camposf[$b]["url"] = "contenido.php?accion=editar_ficha&solapa=" . $contenidos[$idContenidos]['fichas'][$i_ajax]['solapa'];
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
	$paramf['identificadorSolapa'] = $contenidos[$idContenidos]['fichas'][$i_ajax]['solapa'];
	$paramf['titulo'] = fra_elementos_disponibles;
	
	listado($consultaf, $camposf, $accionesf, $acciones_pief, $paramf);
	
	
	
	
	


}else if((!empty($_GET['tipoList']) && $_GET['tipoList'] == "listFichas1actual") || (!empty($_POST['tipoList']) && $_POST['tipoList'] == "listFichas1actual")){
	
if(!empty($_POST['tipoList'])){
	
	$id_grupo = $_POST['id_grupo'];
	$id_cat = $_POST['id_cat'];
	$id_traduccion = $_POST['id_traduccion'];
	$i_ajax = $_POST['i'];
	$idContenidos = $_POST['idContenidos'];
	
}else{
	
	$id_grupo = $_GET['id_grupo'];
	$id_cat = $_GET['id_cat'];
	$id_traduccion = $_GET['id_traduccion'];
	$i_ajax = $_GET['i'];
	$idContenidos = $_GET['idContenidos'];
}
	
	

if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && isset($_GET['accion']) && $_GET['accion'] == "borrar_ficha1")
{
	
	desvincular_ficha($_GET['id_item'], $id_cat, "CTDO");
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE id_contenido = " . $id_cat);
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
if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E"))
{
	if(isset($idContenidos) && $idContenidos !== ""){
	}else if(isset($_SESSION['sess_idContenidos']) && isset($contenidos[$_SESSION['sess_idContenidos']])){
		$idContenidos = (int) $_SESSION['sess_idContenidos'];
	}else{
		header("location:../control/logout.php");
	}
	//$idContenidos = !empty($_SESSION['sess_idContenidos']) ? $_SESSION['sess_idContenidos'] : 0;
	
	if(isset($contenidos[$idContenidos]['fichas']))
	{
		for($i = 0; $i < count($contenidos[$idContenidos]['fichas']); $i++)
		{
			$accion_item = "accion_item_ficha" . $i;
			$item = "item_ficha" . $i;
			if(isset($_POST[$accion_item]) && $_POST[$accion_item] == "borrar_ficha1")
			{
			
				$arrItems = isset($_POST[$item]) ? $_POST[$item] : "";
			
				if (is_array($arrItems) AND count($arrItems) > 0)
				{
				
					for ($j = 0;$j < count($arrItems);$j++)
					{

						desvincular_ficha($arrItems[$j], $id_cat, "CTDO");

					}

					$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE id_contenido = " . $id_cat);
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
} // fin si tiene permisos editar

	
	


	
	
	$camposf = $accionesf = $acciones_pief = $consultaf = $paramf = NULL;

	if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E")){
		$accionesf["borrar"] = "_ficha1";
		$acciones_pief["borrar"] = "_ficha1";
	}else{
		$accionesf = array();
		$acciones_pief = array();
	}
	
	$arrayOrigen = array();

	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_asignacion, " . preDB . "contenido_traduccion WHERE " . preDB . "contenido_asignacion.id_multiple = " . preDB . "contenido_traduccion.id_multiple AND " . preDB . "contenido_asignacion.id_contenido = " . $id_cat . " AND " . preDB . "contenido_traduccion.id_ficha = " . $i_ajax . " AND " . preDB . "contenido_traduccion.id_idioma = " . $id_traduccion);
	if($rs->RecordCount() > 0){
		
		$ca = 0;
		while(!$rs->EOF){
			$arrayOrigen[$ca]['id_dato'] = $rs->fields['id_multiple'];
			$arrDatosF1 = split("\[_VSD_\]",$rs->fields['dato']);
			
			for($b=0;$b<count($contenidos[$idContenidos]['fichas'][$i_ajax]['campos']);$b++){
				//if(!empty($contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['etiquetaListado'])){


					$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = "";
					if(isset($arrDatosF1[$b])){
						if($contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "checkBox"){
							
							$valoresCheckBox = split(";", $arrDatosF1[$b]);
							while(list($id, $valor) = each($valoresCheckBox)){
								if($valor != ""){
									$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] .= $contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['origen'][$valor] . "<br>";
								}
							}
							
						}else if($contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "radioButton" || $contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['tipo'] == "menuSelect"){
							$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = (!empty($contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['origen'][$arrDatosF1[$b]])) ? $contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['origen'][$arrDatosF1[$b]] : "";
						}else{
							$arrayOrigen[$ca]["campo_" . $i_ajax . "_" . $b] = (!empty($arrDatosF1[$b])) ? $arrDatosF1[$b] : "";
						}
					}
					if(!empty($contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['etiquetaListado'])){
						$camposf[$b]["etiquetaListado"] = 1;
					}
					$camposf[$b]["nombre"] = "campo_" . $i_ajax . "_" . $b;
					$camposf[$b]["etiqueta"] = (isset($contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['nombre'])) ? $contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['nombre'] : "";
					$camposf[$b]["tipo"] = $contenidos[$idContenidos]['fichas'][$i_ajax]['campos'][$b]['tipo'];
											
				//}
			}
			
		$ca++;
		$rs->MoveNext();
		}
	}
	$rs->Close();
	
	$consultaf["arrayOrigen"] = $arrayOrigen;
	
	$paramf['identificadorListado'] = "item_ficha" . $i_ajax;
	$paramf['identificadorSolapa'] = $contenidos[$idContenidos]['fichas'][$i_ajax]['solapa'];
	$paramf['titulo'] = $contenidos[$idContenidos]['fichas'][$i_ajax]['nombre'];
	
	listado($consultaf, $camposf, $accionesf, $acciones_pief, $paramf);

	
	


}



















if(isset($idContenidos) && $idContenidos !== ""){
}else if(isset($_SESSION['sess_idContenidos']) && isset($contenidos[$_SESSION['sess_idContenidos']])){
	$idContenidos = (int) $_SESSION['sess_idContenidos'];
}else{
	header("location:../control/logout.php");
}
//$idContenidos = isset($_SESSION['sess_idContenidos']) ? $_SESSION['sess_idContenidos'] : 0;

if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && (isset($_GET['accion']) && ($_GET['accion'] == "borrarimage2" || $_GET['accion'] == "borrarfile2" || $_GET['accion'] == "borrarimage1" || $_GET['accion'] == "borrarfile1")))
{

	$id_multiple = $_GET['id_multiple'];
	$id_item = $_GET['id_item'];
	$id_ficha = (int) $_GET['id_ficha'];
	$id_campo = (int) $_GET['id_campo'];
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_traduccion WHERE id_traduccion = " . $id_item);
	if(!$rs->RecordCount() > 0){
		$rs->Close();
		header("location:contenido.php?modAccion=CTDO_HOJAS");
		exit;
	}
	$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
	
	if($_GET['accion'] == "borrarimage2" || $_GET['accion'] == "borrarfile2")
	{
		$rsa = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = ".$id_cat." AND " . preDB . "contenido_traduccion.id_multiple = " . $id_multiple . " AND " . preDB . "contenido_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "contenido_traduccion.dato LIKE '%".$arrDatos[$id_campo]."%' AND " . preDB . "contenido_traduccion.id_traduccion <> ".$id_item);
	}
	else if($_GET['accion'] == "borrarimage1" || $_GET['accion'] == "borrarfile1")
	{
		$rsa = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_asignacion," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_asignacion.id_contenido AND " . preDB . "contenido_asignacion.id_multiple = " . preDB . "contenido_traduccion.id_multiple AND " . preDB . "contenido.id_contenido = ".$id_cat." AND " . preDB . "contenido_traduccion.id_multiple = " . $id_multiple . " AND " . preDB . "contenido_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "contenido_traduccion.dato LIKE '%".$arrDatos[$id_campo]."%' AND " . preDB . "contenido_traduccion.id_traduccion <> ".$id_item);
    }
	
	$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . (int) $id_cat);
	$arrDatosL = split("\[_VSD_\]",$rsc->fields['dato']);
	$nombrecat = $arrDatosL[0];
	$idTipoCat = $rsc->fields['id_tipo'];
	$rsc->Close();
	
	if($rsa->RecordCount() < 1){

	 	$arrDatos[$id_campo] = (isset($arrDatos[$id_campo])) ? $arrDatos[$id_campo] : "";
		$img_borrar = "../contenido/categorias/" . $arrDatos[$id_campo];
		@unlink($img_borrar);
		
		if(isset($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
			while(list($id,$tam) = each($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$id_campo]['miniatura'])){
				$tamaniomini = split("x",$tam);
				$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
				$img_borrar = "../contenido/categorias/mini_" . $tam . "/" . $arrDatos[$id_campo];
				@unlink($img_borrar);
			}
			
		}
		
	   
	}
	$rsa->Close();
	$rs->Close();
	
	logs("Eliminó archivo ".$arrDatos[$id_campo]." de " . $modulos['CONTENIDO']['grupo'][$idTipoCat]['nombre'] . ": ".$nombrecat." - " . $contenidos[$idContenidos]['fichas'][$id_ficha]['nombre']);
   
   $arrDatos[$id_campo] = "";
   $arrDatos = implode("[_VSD_]",$arrDatos);
   $arrDatos = addslashes($arrDatos);
   
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_traduccion WHERE id_traduccion = " . $id_item);
    if($rs->RecordCount() > 0){
	$array_add = array();
	$array_add["dato"] = $arrDatos;
	$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
	$conn->Execute($insertSQL);
    $rs->Close();
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE id_contenido = " . $id_cat);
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





if(tienePermisos("CONTENIDO", "grupos", $id_grupo, "E") && ((isset($_POST['publicar_tipo2']) && $_POST['publicar_tipo2'] === "true") || ((isset($_POST['publicar_tipo1']) && $_POST['publicar_tipo1'] === "true") || (isset($_POST['vincular_tipo1']) && $_POST['vincular_tipo1'] === "true") || (isset($_POST['guardar_tipo1']) && $_POST['guardar_tipo1'] === "true"))) && !empty($id_cat))
{
	
	if(isset($_POST['idContenidos']) && isset($contenidos[$_POST['idContenidos']])){
		$idContenidos = (int) $_POST['idContenidos'];
	}else{
		header("location:../control/logout.php");
	}
	//$idContenidos = (!empty($_POST['idContenidos']) && isset($contenidos[$_POST['idContenidos']])) ? $_POST['idContenidos'] : 0;
	
	$id_ficha = (!empty($_POST['id_ficha']) && isset($contenidos[$idContenidos]['fichas'][$_POST['id_ficha']])) ? $_POST['id_ficha'] : 0;
	$solapa = $contenidos[$idContenidos]['fichas'][$id_ficha]['solapa'];
	$_GET['msg'] = "";
	
	$funciones = new funciones();
	$campoIdTraduccion = (!empty($_POST["trad_campo_" . $id_ficha])) ? $_POST["trad_campo_" . $id_ficha] : 0;
	$nombreCategoria = "";
	
	$campoDato = "";
	
	for($j = 0; $j < count($contenidos[$idContenidos]['fichas'][$id_ficha]['campos']); $j++)
	{
		
		//// si el dato no existe //////////////////////////////////////////////////////////
			if(!empty($_POST['id_multiple' . $id_ficha])){
				$id_multiple = $_POST['id_multiple' . $id_ficha];
			}
			
			///////////////////////////////////////////////////////
			if($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "longText" || $contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "editorLongText")
			{ /// si tipoEditor es flash reemplazar <strong> con <b> etc....
				
				
				if(!empty($contenidos[$idContenidos]['editor']['tipoEditor']) && $contenidos[$idContenidos]['editor']['tipoEditor'] == "flash"){
					$_POST["campo_" . $id_ficha . "_" . $j] = str_replace($PATRON_BUSCAR, $PATRON_REEMPLAZAR, $_POST["campo_" . $id_ficha . "_" . $j]);
				}
				
			}
			else if($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "image" || $contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "file")
			{ // si es image o file
			
				if(!empty($_FILES["campo_" . $id_ficha . "_" . $j]['name']))
				{ /// si no es vacio

					$tmp_nombre_img = split("[.]", $_FILES["campo_" . $id_ficha . "_" . $j]['name']);
					$tmp_nombre_campo = "campo_" . $id_ficha . "_" . $j;
					$nombre_img = $tmp_nombre_img[0];
					
					////// subir imagen ///////////////////////////////////////
					$subirImagen = true;
					if(!empty($_POST["trad_campo_" . $id_ficha]) && !empty($id_multiple))
					{ /// si el dato existe
					
						////// si modificar todas las traducciones
						//////////////////////////////////////////
						if(!empty($_POST['modificar_traduccion']) && $_POST['modificar_traduccion'] == "todas")
						{ /// si modificar en todas las traducciones
						
							if(isset($_POST['publicar_tipo2']) && $_POST['publicar_tipo2'] === "true")
							{
								$rsTodas = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = ".$id_cat." AND " . preDB . "contenido_traduccion.id_multiple = ".$id_multiple." AND " . preDB . "contenido_traduccion.id_ficha = " . $id_ficha . " ORDER BY " . preDB . "contenido_traduccion.id_ficha");
							}
							else
							{
								$rsTodas = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_asignacion," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_asignacion.id_contenido AND " . preDB . "contenido_asignacion.id_multiple = " . preDB . "contenido_traduccion.id_multiple AND " . preDB . "contenido_asignacion.id_multiple = ".$id_multiple." AND " . preDB . "contenido.id_contenido = ".$id_cat."  AND " . preDB . "contenido_traduccion.id_ficha = " . $id_ficha . " ORDER BY " . preDB . "contenido_traduccion.id_ficha");
							}
							if($rsTodas->RecordCount() > 0)
							{
								while(!$rsTodas->EOF)
								{
								
									$arrDatos = split("\[_VSD_\]",$rsTodas->fields['dato']);
									$arrDatos[$j] = (isset($arrDatos[$j])) ? $arrDatos[$j] : "";
									$img_borrar = "../contenido/categorias/" . $arrDatos[$j];
									@unlink($img_borrar);
								
									if(isset($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$j]['miniatura']))
									{
										while(list($id,$tam) = each($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$j]['miniatura']))
										{
											$tamaniomini = split("x",$tam);
											$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
											$img_borrar = "../contenido/categorias/mini_" . $tam . "/" . $arrDatos[$j];
											@unlink($img_borrar);
										}
									}
								
									$rsTodas->MoveNext();
								}
							}
							$rsTodas->Close();
						
						}
						else
						{ /// modificar solo esta traduccion
						
							$nombreImgSubir = strtolower (ereg_replace( " ", "_", $tmp_nombre_img[0])) . "." . $tmp_nombre_img[1];
							$img_subir = "../contenido/categorias/" . $nombreImgSubir;
						
							if(isset($_POST['publicar_tipo2']) && $_POST['publicar_tipo2'] === "true")
							{
								$rsse = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = ".$id_cat." AND " . preDB . "contenido_traduccion.id_multiple = ".$id_multiple." AND " . preDB . "contenido_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "contenido_traduccion.dato LIKE '%".$nombreImgSubir."%' AND " . preDB . "contenido_traduccion.id_traduccion <> ".$campoIdTraduccion);
							}
							else
							{
								$rsse = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_asignacion," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_asignacion.id_contenido AND " . preDB . "contenido_asignacion.id_multiple = " . preDB . "contenido_traduccion.id_multiple AND " . preDB . "contenido_asignacion.id_multiple = ".$id_multiple." AND " . preDB . "contenido.id_contenido = ".$id_cat."  AND " . preDB . "contenido_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "contenido_traduccion.dato LIKE '%".$nombreImgSubir."%' AND " . preDB . "contenido_traduccion.id_traduccion <> ".$campoIdTraduccion);
							}
							if($rsse->RecordCount() > 0 && is_file($img_subir))
							{ 
								$subirImagen = false;
							}
							$rsse->Close();
						}
					
					} /// fin si el dato existe
					//////////////////////////////////////////
					if($subirImagen)
					{
					
						$up_archivo = new fileupload;
						if(isset($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
							reset($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$j]['miniatura']);
							$up_archivo->thumbs = array();
							while(list($id,$tam) = each($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$j]['miniatura'])){
								$up_archivo->thumbs[] = $tam;
							}
						}
						if($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "image"){
							$Arr_ext_accept = array(".gif", ".mov", ".jpg", ".jpeg",".png", ".swf", ".flv", ".asf", ".asx", ".avi", ".mpeg", ".mpa", ".mpe", ".mpg", ".wav", ".wmv", ".mov", ".mp3", ".mp4", ".qt", ".ra", ".ram", ".rm");
						}else if($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "file"){
							$Arr_ext_accept = array(".zip", ".mov", ".tar", ".rar", ".tgz", ".arc", ".arj", ".cab", ".taz", ".z",".mp3", ".wma", ".midi", ".wav", ".snd", ".au", ".aif", ".aifc", ".aiff", ".mid", ".rmi", ".mpeg", ".asf", ".mpg", ".avi", ".wmv", ".ra",".gif", ".jpg", ".jpeg",".png",".ai", ".swf", ".flv", ".doc", ".docx", ".dot", ".ans", ".asc", ".mcw", ".xls", ".xlsx", ".xlt", ".ppt", ".pptx", ".pps", ".ppsx", ".pot", ".mht", ".pdf", ".html", ".htm", ".txt", ".css", ".rtf", ".xml", ".csv", ".ini");
						}
						$Upload_dir = "../contenido/categorias";
						
						if($up_archivo->upload($_FILES["campo_" . $id_ficha . "_" . $j], $Upload_dir, $Arr_ext_accept)){
			
							$_POST["campo_" . $id_ficha . "_" . $j] = $campoImage = $up_archivo->uploaded_file_name;
							if(!empty($up_archivo->msg)){
								$_GET['msg'] = urlencode($up_archivo->msg);
							}
						}else{
							$_GET['msg'] = urlencode($up_archivo->msg);
						}
					
					}	
					else
					{ /// si no subirImagen
					
						$_POST["campo_" . $id_ficha . "_" . $j] = $campoImage = strtolower (ereg_replace( " ", "_", $tmp_nombre_img[0])) . "." . $tmp_nombre_img[1];
						
					} /// fin si no subirImagen
					
				
				}
				else
				{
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
			$formato = $contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$j]['tipo'];
			
			if($j > 0){
				$campoDato .= "[_VSD_]";
			}
			$campoDato .= $funciones->formatearDatoEscritura($dato, $formato);
			///////////////////////////////////////////////////////////////////////////////
			
			
		////////////////////////////////////////////////////////////////////////////////////
		////////////////////////////////////////////////////////////////////////////////////
	} // fin for
	
	
	
	
	////////////////EJECUTAR ACTUALIZACION ////////////////////////////


	if(!empty($_POST['trad_campo_' . $id_ficha]))
	{ //// si el dato existe
	
		///////////////////////////////////////////////////////
		/// si modificar en todas las traducciones
		///////////////////////////////////////////////////////
		if(!empty($_POST['modificar_traduccion']) && $_POST['modificar_traduccion'] == "todas")
		{ 
			
			if(isset($_POST['publicar_tipo2']) && $_POST['publicar_tipo2'] === "true")
			{
				$rs_mtc = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = ".$id_cat." AND " . preDB . "contenido_traduccion.id_multiple = ".$id_multiple." AND " . preDB . "contenido_traduccion.id_ficha = ".$id_ficha);
			}
			else
			{
				$rs_mtc = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_asignacion," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_asignacion.id_contenido AND " . preDB . "contenido_asignacion.id_multiple = " . preDB . "contenido_traduccion.id_multiple AND " . preDB . "contenido_asignacion.id_multiple = ".$id_multiple." AND " . preDB . "contenido.id_contenido = ".$id_cat." AND " . preDB . "contenido_traduccion.id_ficha = ".$id_ficha);
			}
			if($rs_mtc->RecordCount() > 0)
			{
			
				while(!$rs_mtc->EOF)
				{
					$nuevoCampoDato = "";
					$arrDatoVerificar = split("\[_VSD_\]",$rs_mtc->fields['dato']);
					$arrDatoGuardar = split("\[_VSD_\]",$campoDato);
					while(list($j,$vguardar) = each($arrDatoGuardar))
					{

						if($j > 0){ $nuevoCampoDato .= "[_VSD_]";}
						//echo $vguardar ." <--> ". $arrDatoVerificar[$j] . "<br>";
						if(isset($arrDatoVerificar[$j]) && $vguardar == $arrDatoVerificar[$j])
						{ /// si son iguales queda el que esta
							$nuevoCampoDato .= $arrDatoVerificar[$j];
						}
						else
						{ 									/// si son distintos va el nuevo
							//// si es imagen borrar el archivo
							if($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "image" || $contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$j]['tipo'] == "file")
							{
								$arrDatoVerificar[$j] = (isset($arrDatoVerificar[$j])) ? $arrDatoVerificar[$j] : "";
								$img_borrar = "../contenido/categorias/" . $arrDatoVerificar[$j];
								@unlink($img_borrar);
								
								if(isset($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$j]['miniatura']))
								{
									while(list($id,$tam) = each($contenidos[$idContenidos]['fichas'][$id_ficha]['campos'][$j]['miniatura']))
									{
										$tamaniomini = split("x",$tam);
										$tam = (empty($tamaniomini[0])) ? $tamaniomini[1] : $tamaniomini[0];
										$img_borrar = "../contenido/categorias/mini_" . $tam . "/" . $arrDatoVerificar[$j];
										@unlink($img_borrar);
									}
								}
								
							}
							$nuevoCampoDato .= $vguardar;
						}
					}

					$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_traduccion WHERE id_traduccion = " . $rs_mtc->fields['id_traduccion']);
			    	if($rs->RecordCount() > 0){
					$array_add = array();
					$array_add["dato"] = $nuevoCampoDato;
					$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
					$conn->Execute($insertSQL);
					}
			    	$rs->Close();
				
					$rs_mtc->MoveNext();
				}
			
			}// fin if
			$rs_mtc->Close();
			
		}
		else
		{
			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_traduccion WHERE id_traduccion = " . $campoIdTraduccion);
		    if($rs->RecordCount() > 0){
			$array_add = array();
			$array_add["dato"] = $campoDato;
			$insertSQL = $conn->GetUpdateSQL($rs, $array_add, false, get_magic_quotes_gpc());
			$conn->Execute($insertSQL);
			}
		    $rs->Close();
		}
		
		$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . (int) $id_cat);
		$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
		$nombrecat = $arrDatos[0];
		$idTipoCat = $rsc->fields['id_tipo'];
		$rsc->Close();
		
		logs("Modificó " . $nombreCategoria . " en " . $modulos['CONTENIDO']['grupo'][$idTipoCat]['nombre'] . ": " . $nombrecat . " - " . $contenidos[$idContenidos]['fichas'][$id_ficha]['nombre']);
		
		if(isset($_POST['vincular_tipo1']) && $_POST['vincular_tipo1'] === "true" && !empty($id_multiple))
		{
			$rsv = $conn->Execute("SELECT * FROM " . preDB . "contenido_asignacion WHERE id_contenido = " . $id_cat . " AND id_multiple = " . $id_multiple);
			if($rsv->RecordCount() < 1){
				$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_asignacion WHERE id_asignacion = -1");
				$array_add = array();
				$array_add["id_contenido"] = $id_cat;
				$array_add["id_multiple"] = $id_multiple;
				$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
				$conn->Execute($insertSQL);
				$rs->Close();
			}
			$rsv->Close();
		}
		///////////////////////////////////////////////////////
		///////////////////////////////////////////////////////
	
	}
	else
	{ //// si el dato no existe
	
		$id_multiple = time();
		
		$rs_mtc = $conn->Execute("SELECT * FROM " . preDB . "idiomas WHERE 1");
		while(!$rs_mtc->EOF){

			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_traduccion WHERE id_traduccion = -1");
			$array_add = array();
			if(isset($_POST['publicar_tipo2']) && $_POST['publicar_tipo2'] === "true")
			{
				$array_add["id_contenido"] = $id_cat;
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
		
		$rsc = $conn->Execute("SELECT id_tipo,dato FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . (int) $id_cat);
		$arrDatos = split("\[_VSD_\]",$rsc->fields['dato']);
		$nombrecat = $arrDatos[0];
		$idTipoCat = $rsc->fields['id_tipo'];
		$rsc->Close();
		
		logs("Creó " . $nombreCategoria . " en " . $modulos['CONTENIDO']['grupo'][$idTipoCat]['nombre'] . ": " . $nombrecat . " - " . $contenidos[$idContenidos]['fichas'][$id_ficha]['nombre']);
		
		if((isset($_POST['publicar_tipo1']) && $_POST['publicar_tipo1'] === "true") || (isset($_POST['vincular_tipo1']) && $_POST['vincular_tipo1'] === "true") || (isset($_POST['guardar_tipo1']) && $_POST['guardar_tipo1'] === "true"))
		{
			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_asignacion WHERE id_asignacion = -1");
			$array_add = array();
			$array_add["id_contenido"] = $id_cat;
			$array_add["id_multiple"] = $id_multiple;
			$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
			$conn->Execute($insertSQL);
			$rs->Close();
		}
		
	} //// fin si el dato no existe
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE id_contenido = " . $id_cat);
    if($rs->RecordCount() > 0){
	$array_add = array();
	$array_add["fecha_modificacion"] = date("Y-m-d");
	$array_add["usr_modificador"] = $_SESSION['sess_id_usuario'];
	if(isset($_POST['campo_indice']) && $_POST['campo_indice'] != $id_cat){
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
	
	$solapa = $contenidos[$idContenidos]['fichas'][$id_ficha]['solapa'];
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
	
}


////////////////////////////////////////////////////////////////////////////
// carga de ficha a editar / vincular
if(isset($_GET['accion']) && $_GET['accion'] == "editar_ficha")
{
	
	$id_multiple = !empty($_GET['id_dato']) ? $_GET['id_dato'] : 0;
	if(empty($id_multiple)){
		$_GET['accion'] = "";
	}else{
	$funciones = new funciones();
	$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido_traduccion WHERE id_multiple = " . $id_multiple . " AND id_idioma = " . $id_traduccion);
		
		if(!$rs->RecordCount() > 0){
			$rs->Close();
			header("location:contenido.php?modAccion=CTDO_HOJAS");
			exit;
		}
		$i = $rs->fields['id_ficha'];
		$idContenidos = $_SESSION['sess_idContenidos'];
		$_POST['trad_campo_' . $i] = $rs->fields['id_traduccion'];
		$_POST['id_multiple' . $i] = $id_multiple;
		
		$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
		while(list($j,$valor) = each($arrDatos)){
		///////////////////////////////////////////////////////////////////////////////
		$dato = $valor;
		$formato = (isset($contenidos[$idContenidos]['fichas'][$i]['campos'][$j]['tipo'])) ? $contenidos[$idContenidos]['fichas'][$i]['campos'][$j]['tipo'] : "";
					
		$_POST['campo_' . $i . '_' . $j] = $funciones->formatearDatoLectura($dato, $formato);
		///////////////////////////////////////////////////////////////////////////////
		}
		$rs->Close();
	}
}

?>