<?
/*
ORIGEN DE DATOS
$consulta["select"] = campos de SELECT, si vacio -> * 
$consulta["tabla"] = tabla de la cual leer los datos
$consulta["parametros"] = parametros de la clausula WHERE
$consulta["arrayOrigen"] = array a usar como origen de datos en vez de una tabla.

CAMPOS DEL ORIGEN DE DATOS
$campos[0][nombre] = nombre del campo en base de datos
$campos[0][etiqueta] = nombre para mostrar
$campos[0][alineacion] = left, right, center
$campos[0][tipo] = date, datetime, currency
$campos[0][nowrap] = 0, 1
$campos[0][class] = nombre del estilo css del campo, en blanco toma un estilo default
$campos[0][url] = si posee link de accion, url destino
$campos[0][etiquetaListado] = 1, 0 - Mostrar columna en listado

ACCIONES A LA DERECHA DEL LISTADO
$acciones[ver] = url para la accion
$acciones[editar] = url para la accion  // reemplaza [_ID_DATO_] en la cadena por el id_dato a editar
$acciones[activar] = sufijo para accion activar. ej: _listado
$acciones[borrar] = sufijo para accion borrar. ej: _listado


ACCIONES EN MENU DESPLEGABLE AL PIE DEL LISTADO
$acciones_pie[activar] = sufijo para accion activar. ej: _listado
$acciones_pie[desactivar] = sufijo para accion desactivar. ej: _listado
$acciones_pie[borrar] = sufijo para accion borrar. ej: _listado

PARAMETROS EXTRA
$param['identificadorListado'] = identificador unico para las variables del listado
$param['identificadorSolapa'] = identificador unico para la solapa
$param['orden'] = campo por el cual ordenar por default; NO_ORDENAR impide el ordenamiento
$param['ordenTipo'] = direccion de ordenamiento default: ASC, DESC
$param['titulo'] = nombre/titulo del listado

*/
function listado($consulta = NULL, $campos = NULL, $acciones = NULL, $acciones_pie = NULL, $param = NULL)
{
	global $conn, $id_grupo;
	
	
	if(!empty($consulta["arrayOrigen"])){
		$arrayOrigen = $consulta["arrayOrigen"];
	}
	$var_listado = (!empty($param['identificadorListado'])) ? $param['identificadorListado'] : "Listado";
	$var_solapa = (!empty($param['identificadorSolapa'])) ? $param['identificadorSolapa'] : "general";
	$tit_var_listado = (!empty($param['titulo'])) ? $param['titulo'] : "Listado";
	
	if(empty($arrayOrigen) && !empty($consulta["tabla"])){
		$consultaTablas = split("[,]", $consulta["tabla"]);
	}
	
	if(!empty($consulta["select"])){
		$query_select = $consulta["select"];
	}else{
		$query_select = "*";
	}
	if(!empty($consulta["parametros"])){
		$query_param = " WHERE " . $consulta["parametros"];
	}else{
		$query_param = "";
	}
	
	if(!empty($arrayOrigen)){
			
		$rs_list_total = count($arrayOrigen);
		$campo_ID = array_keys ($arrayOrigen[0]);
		$nombreCampo_ID = $campo_ID[0];
			
	}else if(!empty($consulta["tabla"])){ /// si arrayOrigen es vacio
		$query = "SELECT " . $query_select . " FROM " . $consulta["tabla"] . $query_param;
		$rs_list = $conn->Execute($query);
		$rs_list_total = $rs_list->RecordCount();
		
		//$nombreCampo_ID = $conn->NombreColumnaPrimaria;
		 
		 $tablasCS = split(",",$consulta["tabla"]);
		 end($tablasCS);
		 $nombreCampoPrimario = $conn->MetaPrimaryKeys(current($tablasCS));
		 $nombreCampo_ID = $nombreCampoPrimario[0];
	
	}else{ /// fin si arrayOrigen es vacio
		$rs_list_total = 0;
		$nombreCampo_ID = "";
	}
	
	////////////////////////////////////////////////////////////////////////////////////
	//////////////// Buscador //////////////////////////////////////////////////////////
	////////////////////////////////////////////////////////////////////////////////////
	if(isset($_GET['buscador']) && $_GET['buscador'] == $param['identificadorListado']){
		if(isset($_GET['buscar']) && $_GET['buscar'] != ""){
			
			$arr_buscadorListado = array();
			$arr_count = 0;
			if(isset($_SESSION['sess_buscadorListado_'. $param['identificadorListado']])){
				$arr_buscadorListado = unserialize($_SESSION['sess_buscadorListado_'. $param['identificadorListado']]);
				$arr_count = count($arr_buscadorListado);
			}
			if($arr_count > 9){ /// ultimas 10 busquedas
				array_shift($arr_buscadorListado);
			}
			if(!in_array($_GET['buscar'], $arr_buscadorListado) && $_GET['buscar'] != ""){
				array_push($arr_buscadorListado, $_GET['buscar']);
				$_SESSION['sess_buscadorListado_'. $param['identificadorListado']] = serialize($arr_buscadorListado);
			}
			
			/*
			echo "<pre>";
			print_r($campos);
			echo "</pre>";
			*/
			
			$arrayOrigenResultados = array();
			
			while ((isset($rs_list) && !$rs_list->EOF) || (!empty($arrayOrigen) && (list ($clave, $fields) = each ($arrayOrigen)))){
				
				reset($campos);
				
				while(list ($i, $vfield) = each ($campos)){
				//for($i=0;$i<=count($campos);$i++){ // por cada campo
					
					if(isset($campos[$i]["nombre"])){
						if(!empty($arrayOrigen)){ /// origen es array
							
							if(isset($campos[$i]['tipo']) && $campos[$i]['tipo'] == "date"){
								$valor_campo = $conn->UserDate($fields[$campos[$i]["nombre"]], formatoFechaMostrar);
							}else{
								$valor_campo = $fields[$campos[$i]["nombre"]];
							}
							if(isset($campos[$i]['tipo']) && $campos[$i]['tipo'] == "currency"){
								if($valor_campo == $_GET['buscar']){
									$arrayOrigenResultados[$clave] = $fields;
								}
							}else if(stristr(traducirCaracterEspecial($valor_campo), traducirCaracterEspecial($_GET['buscar'])) !== false){
								$arrayOrigenResultados[$clave] = $fields;
							}
							//echo traducirCaracterEspecial($_GET['buscar']) . "/////" . stristr(traducirCaracterEspecial($valor_campo), traducirCaracterEspecial($_GET['buscar']));
							
						}else{ /// origen es consulta a base de datos
							
							
							if(isset($campos[$i]['tipo']) && $campos[$i]['tipo'] == "date"){
								$valor_campo = $conn->UserDate($rs_list->fields[$campos[$i]["nombre"]], formatoFechaMostrar);
							}else{
								$valor_campo = $rs_list->fields[$campos[$i]["nombre"]];
							}
							if(isset($campos[$i]['tipo']) && $campos[$i]['tipo'] == "currency"){
								if($valor_campo == $_GET['buscar']){
									$clave = $rs_list->fields[$nombreCampo_ID];
									$arrayOrigenResultados[$clave] = $rs_list->fields;
								}
							}else if(stristr(traducirCaracterEspecial($valor_campo), traducirCaracterEspecial($_GET['buscar'])) !== false){
								$clave = $rs_list->fields[$nombreCampo_ID];
								$arrayOrigenResultados[$clave] = $rs_list->fields;
							}
							
						}
						
					}
					
				} // fin por cada campo
				
				if(empty($arrayOrigen)){
					$rs_list->MoveNext();
				}
			} // fin while
			reset($arrayOrigenResultados);
			
			/*echo "<br><br><pre>";
			print_r($arrayOrigenResultados);
			echo "</pre>";
			*/
			
			$arrayOrigen = array();
			unset($rs_list);
			$rs_list_total = count($arrayOrigenResultados);
			if(count($arrayOrigenResultados) > 0){
				$arrayOrigen = $arrayOrigenResultados;
			}
			
			/*echo "<br><br><pre>";
			print_r($arrayOrigen);
			echo "</pre>";
			*/
			reset($campos);
		}
	}
	////////////////////////////////////////////////////////////////////////////////////
	//////////// fin buscador //////////////////////////////////////////////////////////
	////////////////////////////////////////////////////////////////////////////////////
	
	
	
		
		
		if(!empty($param['varPaginado'])){
			$list_paging = new paging($param['varPaginado'],4);
		}else{
			$list_paging = new paging(10,4);
		}

		$num_rows = (isset($_GET["num_rows_" . $var_listado])) ? $_GET["num_rows_" . $var_listado] : NULL;
		$num_page = (isset($_GET["num_page_" . $var_listado])) ? $_GET["num_page_" . $var_listado] : NULL;

		//if(isset($id_grupo) && isset($_SESSION[$_SESSION['sess_idioma'] . '_id_cat_' . $id_grupo])){
		//	$nomSessList = "list_" . $var_listado . "_" . $_SESSION[$_SESSION['sess_idioma'] . '_id_cat_' . $id_grupo];
		//	$nomSessPage = "page_" . $var_listado . "_" . $_SESSION[$_SESSION['sess_idioma'] . '_id_cat_' . $id_grupo];
		if(isset($_SESSION['sess_id_cat_BO'])){
			$nomSessList = "list_" . $var_listado . "_" . $_SESSION['sess_id_cat_BO'];
			$nomSessPage = "page_" . $var_listado . "_" . $_SESSION['sess_id_cat_BO'];
		}else{
			$nomSessList = "list_" . $var_listado . "_" . $_SESSION['sess_idioma'];
			$nomSessPage = "page_" . $var_listado . "_" . $_SESSION['sess_idioma'];
		}
		$list_page = (isset($_SESSION[$nomSessList])) ? $_SESSION[$nomSessList] : NULL;
		$page_page = (isset($_SESSION[$nomSessPage])) ? $_SESSION[$nomSessPage] : NULL;
		
		$_SESSION[$nomSessList] = $list_paging->StartNumRows($list_page, $num_rows);
		$_SESSION[$nomSessPage] = $list_paging->StartNumPage($page_page, $num_page);
		
		$list_paging->InitPaging($rs_list_total);
		
		if(empty($param['orden']) || $param['orden'] != "NO_ORDENAR"){
		
			if(!empty($_GET["orden_" . $var_listado])){ 
				$_SESSION["sess_orden_" . $var_listado] = $_GET["orden_" . $var_listado]; 
			}else if(empty($_SESSION["sess_orden_" . $var_listado]) && !empty($param['orden'])){
				$_SESSION["sess_orden_" . $var_listado] = $param['orden'];
			}else if(empty($_SESSION["sess_orden_" . $var_listado]) && empty($param['orden'])){
				$_SESSION["sess_orden_" . $var_listado] = $nombreCampo_ID;
			}
			
			if(!empty($_GET["orden_tipo_" . $var_listado])){ 
				$_SESSION["sess_orden_tipo_" . $var_listado] = $_GET["orden_tipo_" . $var_listado]; 
			}else if(empty($_SESSION["sess_orden_tipo_" . $var_listado]) && !empty($param['ordenTipo'])){
				$_SESSION["sess_orden_tipo_" . $var_listado] = $param['ordenTipo'];
			}else if(empty($_SESSION["sess_orden_tipo_" . $var_listado]) && empty($param['ordenTipo'])){
				$_SESSION["sess_orden_tipo_" . $var_listado] = "ASC";
			}
		
		}/// fin si NO_ORDENAR vacio
		
		if(!empty($arrayOrigen)){ // ordenar y paginar arrayOrigen
		///////////////////////////////////////////////////////////////////////	
		///////////////////////////////////////////////////////////////////////	
		
		
			if(!empty($_SESSION["sess_orden_" . $var_listado])){
			
			while(list($i,$valor)=each($arrayOrigen)){
				$temp_arrOrigen[$i] = (isset($arrayOrigen[$i][$_SESSION["sess_orden_" . $var_listado]])) ? $arrayOrigen[$i][$_SESSION["sess_orden_" . $var_listado]] : "";
			}
					
			if($_SESSION["sess_orden_tipo_" . $var_listado] == "DESC"){
				arsort($temp_arrOrigen);
			}else{
				asort($temp_arrOrigen);
			}
	
			reset($temp_arrOrigen);
			
	
			
			}else{
				$temp_arrOrigen = $arrayOrigen;
			}
			
			$arrayOrigenOrdenado = array();
			
			while (list ($i, $valor) = each ($temp_arrOrigen)) {
				$arrayOrigenOrdenado[] = $arrayOrigen[$i];
			}
			
			
			$arrayOrigen = array_slice ($arrayOrigenOrdenado, $list_paging->OffSet, $list_paging->NumRows);
			
			
			////////// exportar CSV //////////////////////////
			if(!empty($_GET['exportCSV']) && $_GET['exportCSV'] == $param['identificadorListado']){
				if(!empty($_GET['tipoCSV']) && $_GET['tipoCSV'] == "vista"){
					$arrayOrigenCSV = array_slice ($arrayOrigenOrdenado, $list_paging->OffSet, $list_paging->NumRows);
				}else{
					$arrayOrigenCSV = $arrayOrigenOrdenado;
				}
			}
			//////////////////////////////////////////////////
			
		///////////////////////////////////////////////////////////////////////	
		///////////////////////////////////////////////////////////////////////	
		}else if(!empty($consulta["tabla"])){ // ordenar y paginar consulta a BD
			
			if(!empty($_SESSION["sess_orden_" . $var_listado])){
				$query .= " ORDER BY " . $_SESSION["sess_orden_" . $var_listado] . " " . $_SESSION["sess_orden_tipo_" . $var_listado];
			}
			
			$rs = $conn->SelectLimit($query, $list_paging->NumRows, $list_paging->OffSet);
			
			////////// exportar CSV //////////////////////////
			if(!empty($_GET['exportCSV']) && $_GET['exportCSV'] == $param['identificadorListado']){
				if(!empty($_GET['tipoCSV']) && $_GET['tipoCSV'] == "vista"){
					$rsCSV = $conn->SelectLimit($query, $list_paging->NumRows, $list_paging->OffSet);
				}else{
					$rsCSV = $conn->Execute($query);
				}
			}
			

		///////////////////////////////////////////////////////////////////////	
		///////////////////////////////////////////////////////////////////////	
		} // fin orden
		

	////////////////////////////////////////////////////////////////////////////////////
	//////////// exportar //////////////////////////////////////////////////////////////
	////////////////////////////////////////////////////////////////////////////////////
	if(!empty($_GET['exportCSV']) && $_GET['exportCSV'] == $param['identificadorListado']){

		$caracterSeparador = ';';
		if(!empty($_GET['comma'])){
			$caracterSeparador = ',';
		}
		
		$enclosed = '"';
		$escaped = '"';
		
		$archivoExportado = $param['titulo'] . "_" . $param['identificadorListado'] . ".csv";
		$archivoExportado = ereg_replace(" ", "_", $archivoExportado);
		$archivoExportado = ereg_replace("[^0-9,a-z,A-Z,\.,\_]*", "",$archivoExportado);
		$archivoExportado = strtolower($archivoExportado);
		/*
		$archivoExportado = strtolower($archivoExportado);
		$archivoExportado = ereg_replace(" ", "_", $archivoExportado);
		$archivoExportado = ereg_replace("#", "_", $archivoExportado);
		$archivoExportado = ereg_replace("&", "_", $archivoExportado);
		$archivoExportado = ereg_replace("/", "-", $archivoExportado);
		$archivoExportado = ereg_replace("%20", " ", $archivoExportado);
		*/
		
		$camposCSV = $campos;
		$buffer = "";
		while(list($iCSV, $valoresCSV)=each($camposCSV)){
			
			////////////////////////////////////
			//$camposEtiqueta = ereg_replace("\015(\012)?", "\012", $campos[$iCSV]["etiqueta"]);
			$camposEtiqueta = $enclosed . str_replace($enclosed, $escaped . $enclosed, $campos[$iCSV]["etiqueta"]) . $enclosed;
			
			if($buffer == ""){
				$buffer = $camposEtiqueta;
			}else{
				$buffer .= $caracterSeparador . $camposEtiqueta;
			}
		}
		$buffer .= "\n";
		
		while ((isset($rsCSV) && !$rsCSV->EOF) || (!empty($arrayOrigenCSV) && (list ($claveCSV, $fieldsCSV) = each ($arrayOrigenCSV)))){
			$bufferLinea = "";
			reset($camposCSV);
			while(list($iCSV, $valoresCSV)=each($camposCSV)){
			
				if(!empty($arrayOrigenCSV)){
					$valor_campoCSV = $fieldsCSV[$campos[$iCSV]["nombre"]];
				}else{
					$valor_campoCSV = $rsCSV->fields[$campos[$iCSV]["nombre"]];
				}
				
				////////////////////////////////////
				//$valor_campoCSV = ereg_replace("\015(\012)?", "\012", $valor_campoCSV);
				$valor_campoCSV = $enclosed . str_replace($enclosed, $escaped . $enclosed, $valor_campoCSV) . $enclosed;
				
				
				if($bufferLinea == ""){
					$bufferLinea = $valor_campoCSV;
				}else{
					$bufferLinea .= $caracterSeparador . $valor_campoCSV;
				}
			}
			$buffer .= $bufferLinea . "\n";
		
		if(empty($arrayOrigenCSV)){
		  	$rsCSV->MoveNext();
		}
		}
		
		//echo $buffer;
		$fp = @fopen("../contenido/csv/" . $archivoExportado, "w");
		fwrite ( $fp, $buffer);
		fclose ($fp);
		
		
		echo "<VSD_MSG_CSV></VSD_MSG_CSV>";
		
		
	}
	////////////////////////////////////////////////////////////////////////////////////
	//////////// fin exportar //////////////////////////////////////////////////////////
	////////////////////////////////////////////////////////////////////////////////////
	



		?><?php include("../includes/listado_buscador.php"); ?>
		<?php include("../includes/listado_exportar.php"); ?>
		<div style="border:#3A70B8 solid 1px;"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
          <tr>
          	<td height="22" style="background:url(../control_images/fondo_barra.jpg) repeat-x top;"><span class="titulo_ext" style="padding-left:3px;"><? echo $tit_var_listado ?></span></td>
          </tr>
          <tr>
		    <td class="td_col_fondoLogin" style="padding-left:5"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td><?php
				  
				  if(isset($_GET['buscador']) && $_GET['buscador'] == $param['identificadorListado']){
				  	echo "<span class='accion'> - " . fra_resultados_busqueda . "</span>";
				  }
				  
				  ?></td>
                  <td align="center" class="status"><? if($rs_list_total > 0){echo $list_paging->StatusNav(tex_items);} ?></td>
                  <?php /* ?><td align="center" class="status"><a href="Javascript: action_<?php echo $var_listado ?>('exportar=on')">Exportar</a></td><?php */ ?>
				  <td align="right" onMouseOver="trOver(this, 'fuckingIE1', 'fuckingIE')" onMouseOut="trOut(this, 'fuckingIE', 'fuckingIE1')"><?php if($rs_list_total > 0){ 
				
					?><a href="Javascript: mostrarBuscador('msgExportar_<?php echo $param['identificadorListado']; ?>');"><img src="../control_images/ico_exportcsv.gif" width="25" height="27" border="0" alt="<?php echo tex_exportar_csv ?>" align="absmiddle"></a> | <?php
					
					}
					if($rs_list_total > 0 || (isset($_GET['buscador']) && $_GET['buscador'] == $param['identificadorListado'])){ 
					
					if(isset($_GET['buscador']) && $_GET['buscador'] == $param['identificadorListado']){
					
					$urlStripedl = stripURL("solapa,buscar,buscador");
					if(!empty($urlStripedl)){
						$urlStripedl = "?" . $urlStripedl . "&";
					}else{
						$urlStripedl = "?";
					}
				  
				  ?><a href="<?php echo "Javascript: action_" . $var_listado . "('')"; ?>" class="accion"><?php echo tex_todo; ?></a> | <?php } ?><a href="Javascript: mostrarBuscador('msgBuscador_<?php echo $param['identificadorListado']; ?>');"><img src="../control_images/icon_buscar.gif" width="25" height="27" alt="<?php echo tex_buscar ?>" border="0" align="absmiddle"></a><?php } ?></td>
                </tr>
              </table>
		    </td>
		  </tr>
		  <tr class="td_col_fondoLogin">
            <td style="padding-left:5"><?php
			
			if($rs_list_total > 0){
			
			?><table width="100%" height="30" border="0" cellpadding="0" cellspacing="0" class="pag_nav">
              <tr>
                <td align="left" nowrap class="status"><? echo tex_mostrar ?>: <? echo $list_paging->JumpNumRows($_SERVER["PHP_SELF"],"num_rows_" . $var_listado,"box",$var_listado); ?></td>
                <td align="center" class="status"><? echo $list_paging->StatusPage();?>&nbsp;|&nbsp;<? echo $list_paging->SkipPage($_SERVER["PHP_SELF"],"num_page_" . $var_listado,"etiquetas",$var_listado)?></td>
                <td align="right">
                  <table border="0" cellpadding="0" cellspacing="2">
                  <tr align="center" class="trNormal2">
                    <? if (!$list_paging->ISFirst()){ ?>
                    <label for="primero"><td  width="25"><a href="<? echo $list_paging->PageFirst($_SERVER["PHP_SELF"],"num_page_" . $var_listado,$var_listado); ?>" class="parrafo" id="primero">&lt;&lt;</a></td></label>
                    <label for="anterior"><td  width="25"><a href="<? echo $list_paging->PagePrev($_SERVER["PHP_SELF"],"num_page_" . $var_listado,$var_listado); ?>" class="parrafo" id="anterior">&lt;</a></td></label>
                    <? } if (!$list_paging->ISLast()){ ?>
                    <label for="siguiente"><td  width="25"><a href="<? echo $list_paging->PageNext($_SERVER["PHP_SELF"],"num_page_" . $var_listado,$var_listado); ?>" class="parrafo" id="siguiente">&gt;</a></td></label>
                    <label for="ultimo"><td  width="25"><a href="<? echo $list_paging->PageLast($_SERVER["PHP_SELF"],"num_page_" . $var_listado,$var_listado); ?>" class="parrafo" id="ultimo">&gt;&gt;</a></td></label>
                    <? } ?>
                  </tr>
                </table></td>
              </tr>
            </table><?php
			
			}
			
			?></td>
          </tr>
		  <tr>
		    <td background="../control_images/div_hor_pie.gif"><img src="../control_images/div_hor_pie.gif" width="12" height="2"></td>
		  </tr>
		  <tr>
            <td><table width="100%"  border="0" cellspacing="0" cellpadding="3">
			  <? 
			  
			  if($rs_list_total > 0){
			  
			  ?>
			  <tr class="td_col_fondoLogin">
				<?
				
				if(count($acciones_pie) > 0){
				//echo "<label for=\"_$var_listado\">";
				
				?>
				<td><input name="todos_<? echo $var_listado ?>" type="checkbox" id="todos_<? echo $var_listado ?>" value="todos" onClick="seleccionar_todos(this, '<? echo "lista_" . $var_listado . $var_listado ?>', 'trNormal1', 'trNormal2', 'trSelected')"></td>
                <?
				
				//echo "</label>";
				}
				//for($i=0;$i<count($campos);$i++){
				if(!isset($campos)){
					echo "<td class=\"error\">NO ESTA DEFINIDO EL CAMPO ETIQUETA DE LISTADO</td>";
				}else{
				while(list($i, $valores)=each($campos)){
				if(!empty($campos[$i]["etiquetaListado"])){
				
				if(isset($_SESSION["sess_orden_" . $var_listado]) && $_SESSION["sess_orden_" . $var_listado] == $campos[$i]["nombre"]){
					if($_SESSION["sess_orden_tipo_" . $var_listado] == "ASC"){
						$ord = "DESC";
						$icono_orden = " <img src=\"../control_images/orden_a.gif\" width=\"9\" height=\"9\" align=\"absmiddle\" border=\"0\">";
					}else{
						$ord = "ASC";
						$icono_orden = " <img src=\"../control_images/orden_d.gif\" width=\"9\" height=\"9\" align=\"absmiddle\" border=\"0\">";
					}
				}else{
					$ord = "ASC";
					$icono_orden = "";
				}
				$query_orden = stripURL("msg,orden_" . $var_listado . ",orden_tipo_" . $var_listado . ",solapa");
				//$link_orden = $_SERVER['PHP_SELF'] . "?orden_" . $var_listado . "=" . $campos[$i]["nombre"] . "&orden_tipo_" . $var_listado . "=" . $ord . "&" . $query_orden . "&solapa=" . $var_solapa;
				$link_orden = "Javascript: action_" . $var_listado . "('orden_" . $var_listado . "=" . $campos[$i]["nombre"] . "&orden_tipo_" . $var_listado . "=" . $ord . "');";

				?>
				<td <? if(!empty($campos[$i]["alineacion"])){echo "align=\"" . $campos[$i]["alineacion"] . "\"";} ?> class="etiquetas"><a href="<? echo $link_orden ?>" class="etiquetas"><? echo $campos[$i]["etiqueta"] ?>&nbsp; <? echo $icono_orden; ?></a></td>
				<?
				
				}
				} // fin while
				}
				?>
				<?
				if(!empty($acciones["activar"])){
				
				?>
				<td class="etiquetas">&nbsp;</td>
				<?
				
				}
				if(!empty($acciones["ver"])){
				
				?>
				<td class="etiquetas">&nbsp;</td>
				<?
				
				}
				if(!empty($acciones["editar"])){
				
				?>
				<td class="etiquetas">&nbsp;</td>
				<?
				
				}
				if(!empty($acciones["borrar"])){
				
				?>
				<td class="etiquetas">&nbsp;</td>
				<?
				
				}
				
				?>
              </tr>
              <?
			  
			  $j = 0;
			  $siFondo = false;
			  
			  while ((isset($rs) && !$rs->EOF) || (!empty($arrayOrigen) && (list ($clave, $fields) = each ($arrayOrigen)))){
			  //while (list ($clave, $val) = each ($arrayOrigen)){

			  $siFondo = !$siFondo;
			  $j++;
			  if($siFondo){
			  	$colFondoCelda = "trNormal1"; //col_fondoClaro;
			  }else{
			  	$colFondoCelda = "trNormal2"; //col_fondoOscuro;
			  }
			  $lista = "lista_" . $var_listado . $var_listado . $j;
			  
			  if(count($acciones_pie) > 0){
			  ?>
			  <tr class="<? echo $colFondoCelda ?>" onMouseOver="trOver(this, 'trOver', 'trSelected')" onMouseOut="trOut(this, '<? echo $colFondoCelda ?>', 'trSelected')" onClick="trClick(this, '<? echo $colFondoCelda ?>', 'trSelected');">
              <?
			}else{
				?>
			  <tr class="<? echo $colFondoCelda ?>" onMouseOver="trOver(this, 'trOver', 'trSelected')" onMouseOut="trOut(this, '<? echo $colFondoCelda ?>', 'trSelected')">
              <?
			}
			
				if(!empty($arrayOrigen)){
					$valor_nombreCampo_ID = $fields[$nombreCampo_ID];
				}else{
					$valor_nombreCampo_ID = $rs->fields[$nombreCampo_ID];
				}
				
				if(count($acciones_pie) > 0){
					
				?>
				<td><input type="checkbox" name="<? echo $var_listado ?>[]" id="<? echo $lista ?>" value="<? echo $valor_nombreCampo_ID ?>" style="height:17;"></td>
				<?
				
				}
				//for($i=0;$i<count($campos);$i++){
				if(!isset($campos)){
					echo "<td class=\"error\">NO ESTA DEFINIDO EL CAMPO ETIQUETA DE LISTADO</td>";
				}else{
				reset($campos);
				
				while(list($i, $valoes)=each($campos)){
				if(!empty($campos[$i]["etiquetaListado"])){
				
				if(!empty($campos[$i]["class"])){
					$classStyle = "class=\"" . $campos[$i]["class"] . "\"";
				}else{
					$classStyle = "class=\"parrafo\"";
				}
				
				?>
				<td <? if(isset($campos[$i]["nowrap"]) && $campos[$i]["nowrap"]){echo "nowrap";} ?> <? if(!empty($campos[$i]["alineacion"])){echo "align=\"" . $campos[$i]["alineacion"] . "\"";} ?> <? echo $classStyle; ?>>
				<?
				
				if(!empty($campos[$i]["url"])){
					if(ereg("[?]", $campos[$i]["url"])){
						$nexo = "&";
					}else{
						$nexo = "?";
					}
					
					$acciones__editar__url = str_replace("[_ID_DATO_]", $valor_nombreCampo_ID, $campos[$i]["url"]);
					
					echo "<a href=\"" . $acciones__editar__url . $nexo . $nombreCampo_ID . "=" . $valor_nombreCampo_ID . "\" " . $classStyle . ">";
				}
				if(!empty($arrayOrigen)){
					$valor_campo = $fields[$campos[$i]["nombre"]];
				}else{
					$valor_campo = $rs->fields[$campos[$i]["nombre"]];
				}
				
				
				//////// tipo de campo //////////////////////////////////
				if(isset($campos[$i]['tipo']) && $campos[$i]['tipo'] == "date"){
					echo $conn->UserDate($valor_campo, formatoFechaMostrarCorta);
				}else if(isset($campos[$i]['tipo']) && $campos[$i]['tipo'] == "datetime"){
					echo $conn->UserDate($valor_campo, formatoFechaHoraMostrarCorta);
				}else if(isset($campos[$i]['tipo']) && $campos[$i]['tipo'] == "currency"){
					printf ("%0.2f",  $valor_campo);
				//}else if(isset($campos[$i]['tipo']) && $campos[$i]['tipo'] == "image"){
					//echo "<img src=\"../contenido/objetos/" . $valor_campo . "\" width=\"100\" border=\"0\" alt=\"" . $valor_campo . "\" />";
				}else if(isset($campos[$i]['tipo']) && ($campos[$i]['tipo'] == "checkBox" || $campos[$i]['tipo'] == "radioButton")){
					echo $valor_campo;
				}else{
					echo nl2br(strip_tags($valor_campo));
				}
				//////////////////////////////////////////////////
				
				
				if(!empty($campos[$i]["url"])){
					echo "</a>";
				}
				
				?>
				</td>
				<?
				}
				}// fin while
				}
				// acciones //////////////////////////////////////////
				$func_nombre_idCampo = $nombreCampo_ID;
				//$func_idCampo = $rs->fields[$nombreCampo_ID];
				if(!empty($arrayOrigen)){
					$func_idCampo = $fields[$nombreCampo_ID];
				}else{
					$func_idCampo = $rs->fields[$nombreCampo_ID];
				}
				?>
				<?
				if(!empty($acciones["activar"])){
				
				$query_activa = stripURL("accion,msg,id_item,id_cat,solapa");
				if((isset($rs) && $rs->fields['activa'] == 1) || (!empty($arrayOrigen) && ($fields['activa'] == 1))){
				//if($rs->fields['activa'] == 1){
					//$link_activa = $_SERVER['PHP_SELF'] . "?solapa=" . $var_solapa . "&accion=desactivar" . $acciones["activar"] . "&" . $query_activa . "&id_item=" . $func_idCampo;
					$link_activa = "Javascript: action_".$var_listado."('accion=desactivar" . $acciones["activar"] . "&id_item=" . $func_idCampo . "')";
					$icono_activa = "<img src=\"../control_images/icon_activa.gif\" border=\"0\" alt=\"" . fra_pasar_a_borrador . "\">";
				}else{
					//$link_activa = $_SERVER['PHP_SELF'] . "?solapa=" . $var_solapa . "&accion=activar" . $acciones["activar"] . "&" . $query_activa . "&id_item=" . $func_idCampo;
					$link_activa = "Javascript: action_".$var_listado."('accion=activar" . $acciones["activar"] . "&id_item=" . $func_idCampo . "')";
					$icono_activa = "<img src=\"../control_images/icon_desactiva.gif\" border=\"0\" alt=\"" . tex_publicar . "\">";
				}
				
				?>
				<td class="link"><a href="<? echo $link_activa; ?>" class="link"><? echo $icono_activa ?></a></td>
				<?
				
				} // fin Activar
				if(!empty($acciones["ver"])){
				$query_ver = stripURL("accion,msg,id_item,id_cat");
				
				?>
				<td class="link"><a href="<? echo $acciones["ver"] . "?" . $func_nombre_idCampo . "=" . $func_idCampo . "&" . $query_ver; ?>" class="accion"><? echo tex_ver ?></a></td>
				<?
				
				} // fin Ver
				if(!empty($acciones["editar"])){
				if(ereg("[?]", $acciones["editar"])){
					$nexo = "&";
				}else{
					$nexo = "?";
				}
				$acciones__editar = str_replace("[_ID_DATO_]", $func_idCampo, $acciones["editar"]);
				
				?>
				<td class="link"><a href="<? echo $acciones__editar . $nexo . $func_nombre_idCampo . "=" . $func_idCampo; ?>" class="accion"><img src="../control_images/icon_editar.gif" alt="<? echo tex_editar ?>" border="0" align="absmiddle"></a></td>
				<?
				
				} // fin Editar
				if(!empty($acciones["borrar"])){
				
				$link_borrar = "accion=borrar" . $acciones["borrar"] . "&id_item=" . $func_idCampo;
				
				?>
				<td class="link"><a href="JavaScript: rusure_ajax('<? echo msg_rusure_elemento ?>','','<? echo $link_borrar; ?>', 'action_<?php echo $var_listado ?>')" class="accion"><img src="../control_images/icon_eliminar.gif" alt="<? echo tex_eliminar ?>" border="0" align="absmiddle"></a></td>
				<?
				
				} // fin borrar
				
				?>
              </tr>
			  <?
			 
			  if(empty($arrayOrigen)){
			  	$rs->MoveNext();
			  }
			  } // fin while
			  
			  }else{ ///si no hay registros
			  
			  ?>
			  <tr>
				<td align="center" class="error"><? echo msg_no_elementos ?></td>
			  </tr>
			  <?
			
			  } /// fin si no hay registros
			  
			  ?>
            </table></td>
          </tr>
          <?
		  
		  if(is_array($acciones_pie) && count($acciones_pie) > 0){
		  
		  ?>
		  <tr class="td_col_fondoLogin">
            <td><? if($rs_list_total > 0){ ?><table width="100%"  border="0" cellspacing="0" cellpadding="2">
			  <tr class="menu_sub">
                <td width="1"><input name="inv_<? echo $var_listado ?>" type="checkbox" id="inv_<? echo $var_listado ?>" value="inv" onClick="seleccionar_invertir(this, '<? echo "lista_" . $var_listado . $var_listado ?>', 'trNormal1', 'trNormal2', 'trSelected');"></td>
                <td width="1" nowrap ><label for="inv_<? echo $var_listado ?>"><? echo tex_invertir ?>&nbsp;&nbsp;&nbsp;</label></td>
                <td valign="middle"><select name="accion_<? echo $var_listado ?>" id="accion_<? echo $var_listado ?>" class="box" onFocus="Javascript: selectedIndex=0;" onChange="
				
				Javascript: 
				if(this.options[selectedIndex].value == '<? if(isset($acciones_pie["borrar"])){echo "borrar" . $acciones_pie["borrar"];} ?>'){
					rusure_items_ajax('<? echo msg_rusure_elementos_sel ?>',actionCheckBox(this.form),'action_<?php  echo $var_listado; ?>_Post');
				}else{
					if(selectedIndex > 0){
						action_<?php  echo $var_listado; ?>_Post(actionCheckBox(this.form));
					}
				};
				">
                  <option selected><? echo fra_con_selec ?></option>
                  <?
				  
				  if(isset($acciones_pie["activar"]) && $acciones_pie["activar"] != ""){
				  
				  ?>
				  <option value="<? echo "activar" . $acciones_pie["activar"] ?>"><? echo tex_publicar ?></option>
                  <? 
				  
				  }
				  if(isset($acciones_pie["desactivar"]) && $acciones_pie["desactivar"] != ""){
				  
				  ?>
				  <option value="<? echo "desactivar" . $acciones_pie["desactivar"] ?>"><? echo fra_pasar_a_borrador ?></option>
				  <? 
				  
				  }
				  if(isset($acciones_pie["borrar"]) && $acciones_pie["borrar"] != ""){
				  
				  ?>
                  <option value="<? echo "borrar" . $acciones_pie["borrar"] ?>"><? echo tex_eliminar ?></option>
				  <? 
				  
				  }
				  
				  ?>
                </select></td>
		      </tr>
            </table>
            <? } ?></td>
          </tr>
		  <?
		  
		  }
		  
		  ?>
          <tr>
		    <td background="../control_images/div_hor_pie.gif"><img src="../control_images/div_hor_pie.gif" width="12" height="2"></td>
		  </tr>
		  <tr class="td_col_fondoLogin">
            <td style="padding-left:5"><?php
			
			if($rs_list_total > 0){
			
			?><table width="100%" height="30" border="0" cellpadding="0" cellspacing="0" class="pag_nav">
              <tr>
                <td align="left" nowrap class="status"><? echo tex_mostrar ?>: <? echo $list_paging->JumpNumRows($_SERVER["PHP_SELF"],"num_rows_" . $var_listado,"box",$var_listado); ?></td>
                <td align="center" class="status"><? echo $list_paging->StatusPage();?>&nbsp;|&nbsp;<? echo $list_paging->SkipPage($_SERVER["PHP_SELF"],"num_page_" . $var_listado,"etiquetas",$var_listado)?></td>
                <td align="right"><table border="0" cellpadding="0" cellspacing="2">
                    <tr align="center" class="trNormal2">
                      <? if (!$list_paging->ISFirst()){ ?>
                      <label for="primero"></label>
                      <td  width="25"><a href="<? echo $list_paging->PageFirst($_SERVER["PHP_SELF"],"num_page_" . $var_listado,$var_listado); ?>" class="parrafo" id="primero">&lt;&lt;</a></td>
                      <label for="anterior"></label>
                      <td  width="25"><a href="<? echo $list_paging->PagePrev($_SERVER["PHP_SELF"],"num_page_" . $var_listado,$var_listado); ?>" class="parrafo" id="anterior">&lt;</a></td>
                      <? } if (!$list_paging->ISLast()){ ?>
                      <label for="siguiente"></label>
                      <td  width="25"><a href="<? echo $list_paging->PageNext($_SERVER["PHP_SELF"],"num_page_" . $var_listado,$var_listado); ?>" class="parrafo" id="siguiente">&gt;</a></td>
                      <label for="ultimo"></label>
                      <td  width="25"><a href="<? echo $list_paging->PageLast($_SERVER["PHP_SELF"],"num_page_" . $var_listado,$var_listado); ?>" class="parrafo" id="ultimo">&gt;&gt;</a></td>
                      <? } ?>
                    </tr>
                </table></td>
              </tr>
            </table><?php
			
			}else{
			echo "&nbsp;";
			}
			
			?></td>
          </tr>
		  <tr>
        <td height="1" background="../control_images/div_hor_pie.gif"><img src="../control_images/div_hor_pie.gif" width="12" height="2"></td>
      </tr>
          <tr>
          	<td height="22" background="../control_images/pie.jpg" style="background-repeat:repeat-x">&nbsp;</td>
          </tr>          
        </table></div>
		<?	
		
		if(empty($arrayOrigen) && !empty($consulta["tabla"])){
			$rs->Close();
			$rs_list->Close();
		}
		
	//}// fin si existe la tabla
}/// fin funcion listado

?>