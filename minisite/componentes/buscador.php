<?php

class buscador
{
	
	var $RecordCount = 0;
	
	var $registro_total = 0; // cantidad sin paginar
	var $registro = 0; // id registro desde
	var $registro_al = 0; // id registro hasta
	
	var $mover_primero = 0;
	var $mover_anterior = 0;
	var $mover_siguiente = 0;
    var $mover_ultimo = 0;
	
	var $largoPalabraMinimo = 2; // cantidad de caracteres minimos que debe tener la palabra de busqueda
	
	function busqueda_enSub($id_catSub=0, $busquedaSub="", $or = " || "){
		global $conn;
		
		$rsCat = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE indice = " . $id_catSub . " AND activa = 1 ORDER BY ord");
		if($rsCat->RecordCount() > 0){
		while(!$rsCat->EOF){

			$busquedaSub .= $or . preDB . "asignacion.id_cat = " . $rsCat->fields['id_contenido'];
			$or = " || ";
			$id_catSub = $rsCat->fields['id_contenido'];
			$busquedaSub = $this->busqueda_enSub($id_catSub, $busquedaSub);
			
			$rsCat->MoveNext();
		}
		}
		$rsCat->Close();
		return $busquedaSub;
		
	}
	
	function __construct($param = array()){

		global $conn, $objetos, $modulos, $contenidos;
		
		$funciones = new funciones();
		$id_traduccion = $_SESSION['sess_id_traduccion'];
		
		if(!isset($_GET['mover'])){
			$_SESSION['sess_mover_buscador'] = 0;
		}
		
		// consulta para toda la tabla traduccion con id_contenido entre las columnas
		if(!empty($param['buscador']['campo'])){
		
			$arr_resultados = array();
			$palabra = $param['buscador']['campo'];
			
			//////////////////////////////////////////////////////////////////
			//////////////////////////////////////////////////////////////////
			$palabra = split(" ", $palabra);
			$fraseBuscadoraObj = $fraseBuscadoraCat = "";
			
			while(list($idp, $pal) = each($palabra)){
				if(strlen($pal) > $this->largoPalabraMinimo){
					$nexo = "";
					if(!empty($fraseBuscadoraObj)){
						$nexo = " AND ";
					}
					$fraseBuscadoraObj .= $nexo . preDB . "objetos_traduccion.dato LIKE '%".$pal."%'";
					$fraseBuscadoraCat .= $nexo . preDB . "contenido_traduccion.dato LIKE '%".$pal."%'";
					
				}
				
			}
			if(!empty($fraseBuscadoraObj)){
				$fraseBuscadoraObj = " AND (" . $fraseBuscadoraObj . ")";
			}
			if(!empty($fraseBuscadoraCat)){
				$fraseBuscadoraCat = " AND (" . $fraseBuscadoraCat . ")";
			}
			//////////////////////////////////////////////////////////////////
			//////////////////////////////////////////////////////////////////
			if(!empty($fraseBuscadoraObj)){ // si existe frase a buscar
			
			$i = 0;
			
			
			$tipos_excluidos = "";
			if(isset($param['buscador']['noObj'])){
			while(list($i, $tipo) = each($param['buscador']['noObj'])){
				$nexo = "";
				if(!empty($tipos_excluidos)){
					$nexo = " AND ";
				}
				$tipos_excluidos .= $nexo . preDB . "objetos.id_tipo <> " . $tipo;
			}
			}
			if(!empty($tipos_excluidos)){
				$tipos_excluidos = " AND (" . $tipos_excluidos . ")";
			}
			
			if(!empty($param['buscador']['idCat'])){
				
				$busquedaSub = preDB . "asignacion.id_cat = ".$param['buscador']['idCat'];
				$busquedaSub = $this->busqueda_enSub($param['buscador']['idCat'], $busquedaSub, " || ");
				if($busquedaSub != ""){
					$busquedaSub = "(" . $busquedaSub . ") AND ";
					$QUERY = "SELECT *," . preDB . "objetos.id_contenido AS IDCONTENIDO FROM " . preDB . "asignacion," . preDB . "objetos," . preDB . "objetos_traduccion WHERE ".$busquedaSub." " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido ".$tipos_excluidos." AND " . preDB . "objetos.activa = 1 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion. $fraseBuscadoraObj . " GROUP BY IDCONTENIDO";
				}
				
			}else{
				$QUERY = "SELECT *," . preDB . "objetos.id_contenido AS IDCONTENIDO FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido ".$tipos_excluidos." AND " . preDB . "objetos.activa = 1 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion. $fraseBuscadoraObj . " GROUP BY IDCONTENIDO";
			}
						
			//$QUERY = "SELECT *," . preDB . "objetos.id_contenido AS IDCONTENIDO FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido ".$tipos_excluidos." AND " . preDB . "objetos.activa = 1 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion. $fraseBuscadoraObj . " GROUP BY IDCONTENIDO";
			$rs = $conn->Execute($QUERY);

			if($rs->RecordCount() > 0){ // si hay resultados parciales
			while(!$rs->EOF){
				
				
				$id = $rs->fields['IDCONTENIDO'];
				$arr_resultados[$i]['id'] = $id;
				$arr_resultados[$i]['tipo'] = "obj";
				
				$arrDatos = split("\[_VSD_\]",strip_tags($rs->fields['dato']));
				$arr_resultados[$i]['tipoObj'] = $tipoObj = $rs->fields['id_tipo'];
				$arr_resultados[$i]['id_ficha'] = $rs->fields['id_ficha'];
				for($ia=0;$ia<count($objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos']);$ia++){
					if(isset($objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'])){
						$dato = (isset($arrDatos[$ia])) ? $arrDatos[$ia] : "";
						$formato = $objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'];
						$nombreCampo = "campo_" . $rs->fields['id_ficha'] . "_" . $ia;
						$arr_resultados[$i][$nombreCampo] = $funciones->formatearDatoLectura($dato, $formato);
					}
				}
				
				$i++;
				
			$rs->MoveNext();
			}
			} // fin si hay resultados parciales
			$rs->Close();
			
			$tipos_excluidos = "";
			if(isset($param['buscador']['noCat'])){
			while(list($i, $tipo) = each($param['buscador']['noCat'])){
				$nexo = "";
				if(!empty($tipos_excluidos)){
					$nexo = " AND ";
				}
				$tipos_excluidos .= $nexo . preDB . "contenido.id_tipo <> " . $tipo;
			}
			}
			if(!empty($tipos_excluidos)){
				$tipos_excluidos = " AND (" . $tipos_excluidos . ")";
			}
			
			$QUERY = "SELECT *," . preDB . "contenido.id_contenido AS IDCONTENIDO FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido ".$tipos_excluidos." AND " . preDB . "contenido.activa = 1 AND " . preDB . "contenido_traduccion.id_idioma = ".$id_traduccion. $fraseBuscadoraCat . " GROUP BY IDCONTENIDO";
			$rs = $conn->Execute($QUERY);

			if($rs->RecordCount() > 0){ // si hay resultados parciales
			while(!$rs->EOF){
				
				$id = $rs->fields['IDCONTENIDO'];
				$arr_resultados[$i]['id'] = $id;
				$arr_resultados[$i]['tipo'] = "cat";
				
				$arrDatos = split("\[_VSD_\]",strip_tags($rs->fields['dato']));
				$arr_resultados[$i]['id_grupo'] = $rs->fields['id_tipo'];
				$arr_resultados[$i]['id_tipo'] = $id_tipo = (!empty($modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos'])) ? $modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos'] : 0;
				$arr_resultados[$i]['id_ficha'] = $rs->fields['id_ficha'];
				for($ia=0;$ia<count($contenidos[$id_tipo]['fichas'][$rs->fields['id_ficha']]['campos']);$ia++){
					if(isset($contenidos[$id_tipo]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'])){
						$dato = (isset($arrDatos[$ia])) ? $arrDatos[$ia] : "";
						$formato = $contenidos[$id_tipo]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'];
						$nombreCampo = "campo_" . $rs->fields['id_ficha'] . "_" . $ia;
						$arr_resultados[$i][$nombreCampo] = $funciones->formatearDatoLectura($dato, $formato);
					}
				}
				
				$i++;
				
			$rs->MoveNext();
			}
			} // fin si hay resultados parciales
			$rs->Close();
			
			if(isset($arr_resultados) && is_array($arr_resultados) && count($arr_resultados) > 0){ /// si hay resultados
				$this->RecordCount = $this->registro_total = count($arr_resultados);
			}
			
			/*echo "<pre>";
			print_r($arr_resultados);
			echo "</pre>";
			*/
			
			
			////////// paginado /////////////////////////////////////////////////////////////
			/////////////////////////////////////////////////////////////////////////////////
			if(!empty($param['paginado'])){
				/////// mover
				if (isset($_GET['mover'])){
					$mover = $_GET['mover'];
				}else{
					$mover = 0;
				}
				///////////// fin mover
				$start_pag = $param['paginado'] * $mover;
				if($start_pag > $this->registro_total){
					$start_pag = $param['paginado'] * (ceil($this->registro_total/$param['paginado'])-1);
					if($start_pag < 0){
						$start_pag = 0;
					}
					$mover = ceil($this->registro_total/$param['paginado'])-1;
				} elseif ($start_pag < 0){
					$start_pag = 0;
					$mover = 0;
				}
				
				$this->registro = $start_pag + 1;
				$this->registro_al = min($start_pag + $param['paginado'], $this->registro_total);
	
				$this->mover_primero = 0;
				$this->mover_anterior = $mover >= 1 ? $mover - 1 : 0;
				$this->mover_siguiente = ($mover + 1) <= (ceil($this->registro_total/$param['paginado'])-1) ? $mover + 1 : ceil($this->registro_total/$param['paginado'])-1;
				$this->mover_ultimo = ceil($this->registro_total/$param['paginado'])-1;
				
				
			}
			////// fin paginado /////////////////////////////////////////////////////////////
			/////////////////////////////////////////////////////////////////////////////////
			if(isset($arr_resultados) && is_array($arr_resultados) && count($arr_resultados) > 0){ /// si hay resultados
				
				
				
				/// guardar parametros de busqueda en session
				$_SESSION['sess_query_buscador'] = $param['buscador'];
			
				if(!empty($param['paginado'])){
					$temp_arrOrigen = array_slice ($arr_resultados, $start_pag, $param['paginado']);
				}else{
					$temp_arrOrigen = $arr_resultados;
				}
			
				while (list ($i, $valor) = each ($temp_arrOrigen)) {
					$this->elementos[$i]["id_contenido"] = $valor['id'];
					$this->elementos[$i]["tipo"] = $valor['tipo'];
					
					if($valor['tipo'] == "obj"){
					
						$this->elementos[$i]["tipoObj"] = $valor['tipoObj'];
						$this->elementos[$i]["id_ficha"] = $valor['id_ficha'];
						
						for($ia=0;$ia<count($objetos[$valor['tipoObj']]['fichas'][$valor['id_ficha']]['campos']);$ia++){
							$nombreCampo = "campo_" . $valor['id_ficha'] . "_" . $ia;
							$this->elementos[$i][$nombreCampo] = $valor[$nombreCampo];							
						}
					}else if($valor['tipo'] == "cat"){
						
						$this->elementos[$i]["id_tipo"] = $valor['id_tipo'];
						$this->elementos[$i]["id_grupo"] = $valor['id_grupo'];
						$this->elementos[$i]["id_ficha"] = $valor['id_ficha'];
						
						for($ia=0;$ia<count($contenidos[$valor['id_tipo']]['fichas'][$valor['id_ficha']]['campos']);$ia++){
							$nombreCampo = "campo_" . $valor['id_ficha'] . "_" . $ia;
							$this->elementos[$i][$nombreCampo] = $valor[$nombreCampo];							
						}
					}
					
				}
			
			} //// fin si hay resultados
			
			
			
		} // fin si hay frase a buscar	
		} // fin si hay parametros de busqueda
				
		
	} // fin function buscador
	
	function buscador($param = array()){
		$this->__construct($param);
	}
	
} // fin class buscador







//////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////
////////////////// OBJETOS ///////////////////////////////////////
class objetos_buscador
{

	var $RecordCount = 0;
	
	var $registro_total = 0; // cantidad sin paginar
	var $registro = 0; // id registro desde
	var $registro_al = 0; // id registro hasta
	
	var $mover_primero = 0;
	var $mover_anterior = 0;
	var $mover_siguiente = 0;
    var $mover_ultimo = 0;
	
	
	function busqueda_enSub($id_catSub=0, $busquedaSub="", $or = " || "){
		global $conn;
		
		$rsCat = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE indice = " . $id_catSub . " AND activa = 1 ORDER BY ord");
		if($rsCat->RecordCount() > 0){
		while(!$rsCat->EOF){

			$busquedaSub .= $or . preDB . "asignacion.id_cat = " . $rsCat->fields['id_contenido'];
			$or = " || ";
			$id_catSub = $rsCat->fields['id_contenido'];
			$busquedaSub = $this->busqueda_enSub($id_catSub, $busquedaSub);
			
			$rsCat->MoveNext();
		}
		}
		$rsCat->Close();
		return $busquedaSub;
		
	}
	
	
	function objetos_buscador($param = array())
	{
		global $conn, $objetos;
		
		$funciones = new funciones();
		$id_traduccion = $_SESSION['sess_id_traduccion'];
		
		///////////////////////////////////////////////////////
		/////////// armado de QUERY de buscador ///////////////
		///////////////////////////////////////////////////////
		if(!isset($_GET['mover'])){
			$_SESSION['sess_mover_buscador'] = 0;
		}

		$arrIdsFichas = array();
		/////////////////////////////////////////////////////////////////////////////
		if(isset($param['buscador']['buscar'])){ //// si se presiono el boton buscar

			$tipoObj = $param['buscador']['buscarTipo'];
			
			while (list ($i, $busca) = each ($param['buscador']['buscar'])) { // por cada parametro de busqueda
	
					if(isset($busca[7])){
						$arrIdsFichas[] = preDB . "objetos_traduccion.id_ficha = " . $busca[7];
					}else if(isset($busca[3])){
						$arrIdsFichas[] = preDB . "objetos_traduccion.id_ficha = " . $busca[3];
					}
					if(isset($param['buscador']['campo'][$i]) && $param['buscador']['campo'][$i] != ""){
						$arrParcial[$i] = array();
					}

			}	// fin while por cada parametro de busqueda
			
			/////////////////////////////////
			/////////////////////////////////
			
			
			$arrIdsFichas = array_unique($arrIdsFichas);
			$queryArrIdsFichas = "(" . implode(" OR ",$arrIdsFichas) . ")";

			
			
			///////////////////////////////////////////////////////////////////////
			///////////////////////////////////////////////////////////////////////
			if(!empty($param['buscador']['idCat'])){
				
				$busquedaSub = preDB . "asignacion.id_cat = ".$param['buscador']['idCat'];
				$busquedaSub = $this->busqueda_enSub($param['buscador']['idCat'], $busquedaSub, " || ");
				if($busquedaSub != ""){
					$busquedaSub = " AND (" . $busquedaSub . ")";
					//echo "SELECT * FROM " . preDB . "asignacion," . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "asignacion.id_obj = " . preDB . "objetos.id_contenido AND " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "asignacion.tipo = 'PDTO' AND " . preDB . "objetos.id_tipo = ".$tipoObj." AND " . preDB . "objetos.activa = 1 " . $busquedaSub . " AND " . $queryArrIdsFichas . " AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." ORDER BY " . preDB . "objetos_traduccion.id_ficha ASC";
					$rs = $conn->Execute("SELECT * FROM " . preDB . "asignacion," . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "asignacion.id_obj = " . preDB . "objetos.id_contenido AND " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "asignacion.tipo = 'PDTO' AND " . preDB . "objetos.id_tipo = ".$tipoObj." AND " . preDB . "objetos.activa = 1 " . $busquedaSub . " AND " . $queryArrIdsFichas . " AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." ORDER BY " . preDB . "objetos_traduccion.id_ficha ASC");
				}
				
			}else{
				$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . $queryArrIdsFichas . " AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "objetos.id_tipo = ".$tipoObj." AND " . preDB . "objetos.activa = 1 ORDER BY " . preDB . "objetos_traduccion.id_ficha ASC");
			}
			///////////////////////////////////////////////////////////////////////
			///////////////////////////////////////////////////////////////////////
			
			if($rs->RecordCount() > 0){ // si hay resultados parciales
			
				$arrContFichas = $arrayOrigen = array();
				
				while(!$rs->EOF){
					
					$arrDatos = split("\[_vsd_\]",traducirCaracterEspecial(html_entity_decode(strip_tags($rs->fields['dato']))));
					$arrDatosOri = split("\[_VSD_\]",$rs->fields['dato']);
					
					$id_ficha = $rs->fields['id_ficha'];
					$id_prod = $rs->fields['id_contenido'];
					
					
					for($ia=0;$ia<count($objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos']);$ia++){
						if(isset($objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'])){
							
							//$dato = (isset($arrDatos[$ia])) ? $arrDatos[$ia] : "";
							$dato = (isset($arrDatosOri[$ia])) ? $arrDatosOri[$ia] : "";
							
							$formato = $objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'];
					
							$nombreCampo = "campo_" . $rs->fields['id_ficha'] . "_" . $ia;
							$arrayOrigen[$id_prod][$nombreCampo] = $funciones->formatearDatoLectura($dato, $formato);
						}
					}
					
					if(!isset($arrContFichas[$id_prod][$id_ficha])){ ///id y cantidad de fichas de un producto
						$arrContFichas[$id_prod][$id_ficha] = 0;
					}
					$arrContFichas[$id_prod][$id_ficha]++;
					
					reset($param['buscador']['buscar']);
					if(isset($param['buscador']['campo']) && is_array($param['buscador']['campo'])){
						reset($param['buscador']['campo']);
					}
					//echo count($param['buscador']['buscar']);
					//print_r($param['buscador']['buscar']);
					while (list ($i, $busca) = each ($param['buscador']['buscar'])) {   // por cada BUSCAR
							
							if(isset($param['buscador']['campo'][$i][1])){
								$countCampos = split("[;]", $busca[1]);
								while(list($j, $nombreCampo)=each($countCampos)){
									if(isset($param['buscador']['campo'][$i][$j]) && $param['buscador']['campo'][$i][$j] != ""){
										$datoABuscarAA[$j] = $param['buscador']['campo'][$i][$j];
									}else{
										$datoABuscarAA[$j] = "";
									}
								}
							}elseif(isset($param['buscador']['campo'][$i][0]) && $param['buscador']['campo'][$i][0] != ""){
								$datoABuscar = $param['buscador']['campo'][$i][0];
								$datoABuscarAA = "";
							}else{
								$datoABuscar = "";
								$datoABuscarAA = "";
							}
							
							//// buscador especial, serie
							if(isset($busca[7]) && $rs->fields['id_ficha'] == $busca[7] && isset($arrDatos[$busca[3]]) && $arrDatos[$busca[3]] != "" && isset($arrDatos[$busca[6]]) && $arrDatos[$busca[6]] != ""){
								
								if(isset($datoABuscarAA) && $datoABuscarAA != "" && is_array($datoABuscarAA) && count($datoABuscarAA) > 0){ /// vienen dos campos de busqueda
									
										$arr1 = $arrDatos[$busca[3]];
										$arr2 = $arrDatos[$busca[6]];
										$ba2 = $busca[2];
										$ba4 = $busca[4];
										$ba5 = $busca[5];
										$contenido = $rs->fields['id_contenido'];
										$queryEval1 = "";
										$queryEval2 = "";
										reset($datoABuscarAA);
										$formato = $objetos[$param['buscador']['buscarTipo']]['fichas'][$busca[7]]['campos'][$busca[3]]['tipo'];
										

										while(list($l,$campoABuscarSub)=each($datoABuscarAA)){ //campos a buscar
											
											
											$campoABuscarSub = $funciones->formatearDatoEscritura($datoABuscarAA[$l], $formato);
											
											if($campoABuscarSub != ""){
												if($queryEval1 != ""){
													$queryEval1 .= " && ";
													$queryEval2 .= " && ";
												}
												if($formato == "date"){
													$queryEval1 .= "('$campoABuscarSub' $ba2 '$arr1')";
													$queryEval2 .= "('$campoABuscarSub' $ba5 '$arr2')";
												}else{
													$queryEval1 .= "($campoABuscarSub $ba2 $arr1)";
													$queryEval2 .= "($campoABuscarSub $ba5 $arr2)";
												}
											}
										
										} // fin while campos a buscar
										
										//echo "($queryEval1) $ba4 ($queryEval2)<br>";
										eval("\$codigo2 = ($queryEval1) $ba4 ($queryEval2);");
										
										if($codigo2){
											$arrParcial[$i][] = $contenido;
											if(isset($param['idCampoOrden'])){
												$arrParcialOrd[$contenido] = (isset($arrDatos[$param['idCampoOrden']])) ? $arrDatos[$param['idCampoOrden']] : "";
											}else if(!empty($param['nombreCampoOrden'])){
												$arrParcialOrd[$contenido] = (isset($rs->fields[$param['nombreCampoOrden']])) ? $rs->fields[$param['nombreCampoOrden']] : "";
											}
											//echo "LIBREEEEE   -> $contenido<br><br>";
										}else{
											//echo "OCUPADOOOOO   -> $contenido<br><br>";
										}
										
								///////////////////////// si viene solo un campo de busqueda
								}elseif($datoABuscar != ""){
										
										
										$arr1 = $arrDatos[$busca[3]];
										$arr2 = $arrDatos[$busca[6]];
										$ba2 = $busca[2];
										$ba4 = $busca[4];
										$ba5 = $busca[5];
										$contenido = $rs->fields['id_contenido'];
										
										
										if($objetos[$param['buscador']['buscarTipo']]['fichas'][$busca[7]]['campos'][$busca[3]]['tipo'] == "date" || $objetos[$param['buscador']['buscarTipo']]['fichas'][$busca[7]]['campos'][$busca[6]]['tipo'] == "date"){
											$datoABuscar = $funciones->formatearDatoEscritura($datoABuscar, "date");
											//echo "('$datoABuscar' $ba2 '$arr1') $ba4 ('$datoABuscar' $ba5 '$arr2')<br>";
											eval("\$codigo = ('$datoABuscar' $ba2 '$arr1') $ba4 ('$datoABuscar' $ba5 '$arr2');");
										}else{
											$formato = $objetos[$param['buscador']['buscarTipo']]['fichas'][$busca[7]]['campos'][$busca[3]]['tipo'];
											$datoABuscar = $funciones->formatearDatoEscritura($datoABuscar, $formato);
											//echo "($datoABuscar $ba2 $arr1) $ba4 ($datoABuscar $ba5 $arr2)<br>";
											eval("\$codigo = ($datoABuscar $ba2 $arr1) $ba4 ($datoABuscar $ba5 $arr2);");
										}
										
										if($codigo){
											$arrParcial[$i][] = $contenido;
											if(isset($param['idCampoOrden'])){
												$arrParcialOrd[$contenido] = (isset($arrDatos[$param['idCampoOrden']])) ? $arrDatos[$param['idCampoOrden']] : "";
											}else if(!empty($param['nombreCampoOrden'])){
												$arrParcialOrd[$contenido] = (isset($rs->fields[$param['nombreCampoOrden']])) ? $rs->fields[$param['nombreCampoOrden']] : "";
											}
											//echo "LIBREEEEE   -> $contenido<br><br>";
										}else{
											//echo "OCUPADOOOOO   -> $contenido<br><br>";
										}

								}/// fin viene un solo campo de busqueda
								
							/////////////////// si no es serie
							}else if(isset($busca[3]) && !isset($busca[7]) && $rs->fields['id_ficha'] == $busca[3] && isset($arrDatos[$busca[4]]) && $arrDatos[$busca[4]] != "" && $datoABuscar != ""){ /// si es de la ficha que quiero buscar
								
								//echo $i . "---" .$param['buscador']['campo'][$i][0] . "---" . $arrDatos[$busca[4]] . "|<br>";
								//echo $busca[3] . " >ficha< ".$busca[4]."   ".$busca[2]."<br><br><br>";
								//if($objetos[$param['buscador']['buscarTipo']]['fichas'][$busca[3]]['campos'][$busca[4]]['tipo'] == "date"){
									$formato = $objetos[$param['buscador']['buscarTipo']]['fichas'][$busca[3]]['campos'][$busca[4]]['tipo'];
									$datoABuscar = $funciones->formatearDatoEscritura($datoABuscar, $formato);
								//}
								
								if($busca[2] == "LIKE"){
									if( stristr ($arrDatos[$busca[4]], $datoABuscar) !== false ){
										$arrParcial[$i][] = $rs->fields['id_contenido'];
										if(isset($param['idCampoOrden'])){
											$arrParcialOrd[$rs->fields['id_contenido']] = (isset($arrDatos[$param['idCampoOrden']])) ? $arrDatos[$param['idCampoOrden']] : "";
										}else if(!empty($param['nombreCampoOrden'])){
											$arrParcialOrd[$rs->fields['id_contenido']] = (isset($rs->fields[$param['nombreCampoOrden']])) ? $rs->fields[$param['nombreCampoOrden']] : "";
										}
										//echo "" . $arrDatos[$busca[4]] ."  ".$busca[2]." ". $datoABuscar . "<br>";
									}
								}elseif($busca[2] == "NOT LIKE"){
									if( stristr ($arrDatos[$busca[4]], $datoABuscar) === false ){
										if(isset($param['idCampoOrden'])){
											$arrParcialOrd[$rs->fields['id_contenido']] = (isset($arrDatos[$param['idCampoOrden']])) ? $arrDatos[$param['idCampoOrden']] : "";
										}else if(!empty($param['nombreCampoOrden'])){
											$arrParcialOrd[$rs->fields['id_contenido']] = (isset($rs->fields[$param['nombreCampoOrden']])) ? $rs->fields[$param['nombreCampoOrden']] : "";
										}
										$arrParcial[$i][] = $rs->fields['id_contenido'];
										//echo "" . $arrDatos[$busca[4]] ."  ".$busca[2]." ". $datoABuscar . "<br>";
									}
								}elseif($busca[2] == "==" || $busca[2] == "<" || $busca[2] == ">" || $busca[2] == "<=" || $busca[2] == ">=" || $busca[2] == "<>"){
									
									//echo "" . $arrDatos[$busca[4]] ."  ".$busca[2]." ". $datoABuscar . "<br>";
									$arr = $arrDatos[$busca[4]];
									$ba = $busca[2];
									$contenido = $rs->fields['id_contenido'];

									if($objetos[$param['buscador']['buscarTipo']]['fichas'][$busca[3]]['campos'][$busca[4]]['tipo'] == "date" || $objetos[$param['buscador']['buscarTipo']]['fichas'][$busca[3]]['campos'][$busca[4]]['tipo'] == "text" || $objetos[$param['buscador']['buscarTipo']]['fichas'][$busca[3]]['campos'][$busca[4]]['tipo'] == "longText" || $objetos[$param['buscador']['buscarTipo']]['fichas'][$busca[3]]['campos'][$busca[4]]['tipo'] == "editorLongText"){
										//echo "'$datoABuscar' $ba '$arr'<br>";
										eval("\$paramConsulta = '$datoABuscar' $ba '$arr';");
									}else{
										//echo "$datoABuscar $ba $arr<br>";
										eval("\$paramConsulta = $datoABuscar $ba $arr;");
									}

									if($paramConsulta){
										$arrParcial[$i][] = $contenido;
										if(isset($param['idCampoOrden'])){
											$arrParcialOrd[$contenido] = (isset($arrDatos[$param['idCampoOrden']])) ? $arrDatos[$param['idCampoOrden']] : "";
										}else if(!empty($param['nombreCampoOrden'])){
											$arrParcialOrd[$contenido] = (isset($rs->fields[$param['nombreCampoOrden']])) ? $rs->fields[$param['nombreCampoOrden']] : "";
										}
										//echo "CONCUERDA   -> $contenido<br><br>";
									}else{
										//echo "NO CONCUERDA   -> $contenido<br><br>";
									}
								
								}

								
							
							} //// fin buscador
						
					} ///////////// fin por cada BUSCAR
				
				$rs->MoveNext();
				} // fin while consulta
			
			
				/*reset($arrContFichas);
				echo "<pre>";
				print_r($arrContFichas);
				echo "</pre>";*/
								
				reset($param['buscador']['buscar']);
				if(isset($arrParcial)){
					reset($arrParcial);
				}
				
				
				ksort ($arrContFichas);
				$arrParcialGrupo = array();
				
				while (list ($i, $busca) = each ($param['buscador']['buscar'])) {
					
					
					if($busca[0] == "("){
						
						$arrParcialGrupo = array();
						unset($arrIntersectado);
						
					}else if($busca[0] == ")OR(" || $busca[0] == ")AND("){
						
						$arrParcialGrupo[$i]['nexo'] = (!empty($nexoGrupo)) ? $nexoGrupo : ")AND(";
						$arrParcialGrupo[$i]['array'] = (isset($arrIntersectado)) ? $arrIntersectado : array();
						unset($arrIntersectado);
						
						$nexoGrupo = $busca[0];
						
					}else if($busca[0] == ")"){
					
						$arrParcialGrupo[$i]['nexo'] = (!empty($nexoGrupo)) ? $nexoGrupo : ")AND(";
						$arrParcialGrupo[$i]['array'] = (isset($arrIntersectado)) ? $arrIntersectado : array();
						unset($arrIntersectado);
						
					}
					
					
					
					
					
					
					if(isset($arrParcial[$i]) && is_array($arrParcial[$i])){
						
						sort($arrParcial[$i]);
						$arrFichasRep = array_count_values ($arrParcial[$i]);
						
						/*echo "<br>$i era antes<pre>";
						print_r($arrParcial[$i]);
						echo "---------------";
						//print_r($arrContFichas);
						//echo "---------------";
						print_r($arrFichasRep);
						echo "</pre>";*/
						reset($arrParcial[$i]);

						if(isset($busca[7])){
							reset($arrContFichas);
							while(list($id_prod,$v)=each($arrContFichas)){
								
								if(isset($v[$busca[7]]) && isset($arrFichasRep[$id_prod]) && $arrFichasRep[$id_prod] != $v[$busca[7]]){
									///eliminar las entradas de $id_prod en $arrParcial[$i]
									//echo $id_prod . "<--> " . $v[$busca[7]] . " ><br><br>";
									//echo "<br><<<$id_prod posicion " . array_search($id_prod, $arrParcial[$i]) .  "  frep hay ->".$arrFichasRep[$id_prod] . "  debehaber -> ".$v[$busca[7]];
									array_splice($arrParcial[$i], array_search($id_prod, $arrParcial[$i]), $arrFichasRep[$id_prod]);
				
								}
								
							}
						}
						
						/*echo "<br>$i es ahora<pre>";
						print_r($arrParcial[$i]);
						echo "---------------";
						echo "</pre>";
						*/						
						if(isset($arrIntersectado)){
						
							if(!empty($busca[0]) && !empty($busca[1])){
							if(!empty($busca[0])){/// si existe nexo en parametros
								
								if($busca[0] == "OR"){
									$arrIntersectado = array_unique(array_merge($arrIntersectado, $arrParcial[$i]));
								}else{
									$arrIntersectado = array_intersect($arrIntersectado, $arrParcial[$i]);
								}
								
							}else{/// si se usa el nexo general OR
								
								$arrIntersectado = array_unique(array_merge($arrIntersectado, $arrParcial[$i]));

							}/// fin si se usa el nexo general
							}
						}else{
						
							$arrIntersectado = $arrParcial[$i];
						
						}
						
						

					} //fin si existe el array
						
					
				}// fin while 
				
				/*
				echo "<pre>";
				print_r($arrParcial);
				echo "</pre>";
				
				echo "<pre>";
				print_r($arrParcialGrupo);
				echo "</pre>";
				*/
				////////////////////////////////////
				// intersectar agrupamientos ///////
				////////////////////////////////////
				if(isset($arrParcialGrupo) && count($arrParcialGrupo) > 0){
					while (list ($i, $arrPG) = each ($arrParcialGrupo)){
						
						if(isset($arrIntersectadoGrupo)){
							if(!empty($arrParcialGrupo[$i]['nexo']) && $arrParcialGrupo[$i]['nexo'] == ")OR("){
								$arrIntersectadoGrupo = array_unique(array_merge($arrIntersectadoGrupo, $arrParcialGrupo[$i]['array']));
							}else{
								$arrIntersectadoGrupo = array_intersect($arrIntersectadoGrupo, $arrParcialGrupo[$i]['array']);
							}
						}else{
							$arrIntersectadoGrupo = $arrParcialGrupo[$i]['array'];
						}
											
					}
					$arrIntersectado = $arrIntersectadoGrupo;
				}
				////////////////////////////////////
				////////////////////////////////////
				////////////////////////////////////
				
				
			}// fin si hay resultados parciales
			$rs->Close();
			
		} //// fin si se presiono el boton buscar
		///////////////////////////////////////////////////////////////////////////////////////
		
		//exit;
		if(isset($param['idCampoOrden']) || isset($param['nombreCampoOrden'])){
			if(isset($arrParcialOrd) && is_array($arrParcialOrd)){
				if(isset($param['tipoCampoOrden']) && $param['tipoCampoOrden'] == "DESC"){
					arsort($arrParcialOrd);
				}else{
					asort($arrParcialOrd);
				}
				reset($arrParcialOrd);
			}
		}
		////// paginado /////////////////////////////////////////////////////////////////
		/////////////////////////////////////////////////////////////////////////////////
		if(isset($arrIntersectado) && is_array($arrIntersectado) && count($arrIntersectado) > 0){ /// si hay resultados
			$arrIntersectado = array_unique($arrIntersectado);
			$this->RecordCount = $this->registro_total = count($arrIntersectado);
		}else{
			if(!empty($param['buscador']['idCat']) && isset($arrContFichas)){
				
				/*echo "<pre>";
				print_r($arrContFichas);
				echo "</pre>";
				*/
				$this->RecordCount = $this->registro_total = count($arrContFichas);
		
				while (list ($i, $valor) = each ($arrContFichas)) {
					$arrIntersectado[] = $i;
				}
			}
			//$this->RecordCount = $this->registro_total = 0;
		}
		
		/*
		echo "Array Intersectado antes:<br>///////////////////////<pre>";
		print_r($arrIntersectado);
		echo "</pre>///////////////////////";
		*/
		
		if(isset($param['idCampoOrden']) || isset($param['nombreCampoOrden'])){
			if(isset($arrParcialOrd) && is_array($arrParcialOrd)){
				if(isset($param['tipoCampoOrden']) && $param['tipoCampoOrden'] == "DESC"){
					arsort($arrParcialOrd);
				}else{
					asort($arrParcialOrd);
				}
				reset($arrParcialOrd);
				
				$temp_arrIntersectado = $arrIntersectado;
				$arrIntersectado = array();
				while(list($id_prod_ord, $cont_ord) = each($arrParcialOrd)){
					if(array_search($id_prod_ord, $temp_arrIntersectado) !== false){
						$arrIntersectado[] = $id_prod_ord;
					}
				}
			}
			
		}
		
		
		/*
		echo "Array Intersectado despues:<br>///////////////////////<pre>";
		print_r($arrIntersectado);
		echo "</pre>///////////////////////";
		*/
		
		
		
		if(!empty($param['paginado'])){
			/////// mover
            if (isset($_GET['mover'])){
				$mover = $_GET['mover'];
			}else{
				$mover = 0;
			}
            ///////////// fin mover
			$start_pag = $param['paginado'] * $mover;
			if($start_pag > $this->registro_total){
				$start_pag = $param['paginado'] * (ceil($this->registro_total/$param['paginado'])-1);
				if($start_pag < 0){
					$start_pag = 0;
				}
				$mover = ceil($this->registro_total/$param['paginado'])-1;
			} elseif ($start_pag < 0){
				$start_pag = 0;
				$mover = 0;
			}
			
            $this->registro = $start_pag + 1;
            $this->registro_al = min($start_pag + $param['paginado'], $this->registro_total);

            $this->mover_primero = 0;
            $this->mover_anterior = $mover >= 1 ? $mover - 1 : 0;
            $this->mover_siguiente = ($mover + 1) <= (ceil($this->registro_total/$param['paginado'])-1) ? $mover + 1 : ceil($this->registro_total/$param['paginado'])-1;
            $this->mover_ultimo = ceil($this->registro_total/$param['paginado'])-1;
			
			
		}
		////// fin paginado /////////////////////////////////////////////////////////////
		/////////////////////////////////////////////////////////////////////////////////
		
		if(isset($arrIntersectado) && is_array($arrIntersectado) && count($arrIntersectado) > 0){ /// si hay resultados
			
			/// guardar parametros de busqueda en session
			$_SESSION['sess_query_buscador'] = $param['buscador'];
		
			if(!empty($param['paginado'])){
				$temp_arrOrigen = array_slice ($arrIntersectado, $start_pag, $param['paginado']);
			}else{
				$temp_arrOrigen = $arrIntersectado;
			}
		
			while (list ($i, $valor) = each ($temp_arrOrigen)) {
				//$this->elementos[$i]["id_prod"] = $temp_arrOrigen[$i]["id_prod"];
				$this->elementos[$i]["id_contenido"] = $valor;
				$this->elementos[$i]["tipoObj"] = $tipoObj;
				
				for($ia=0;$ia<count($objetos[$tipoObj]['fichas'][0]['campos']);$ia++){
					$nombreCampo = "campo_0_" . $ia;
					$this->elementos[$i][$nombreCampo] = $arrayOrigen[$valor][$nombreCampo];
				}
			}
		
		} //// fin si hay resultados
			
			
			
				
	} /// fin funcion 
	
} // fin clase objetos_buscador
//////////////////////////////////////////////////////////////////
////////////////// fin buscador //////////////////////////////////
//////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////










//////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////
////////////////// CONTENIDO /////////////////////////////////////
class contenido_buscador
{

	var $RecordCount = 0;
	
	var $registro_total = 0; // cantidad sin paginar
	var $registro = 0; // id registro desde
	var $registro_al = 0; // id registro hasta
	
	var $mover_primero = 0;
	var $mover_anterior = 0;
	var $mover_siguiente = 0;
    var $mover_ultimo = 0;

	function contenido_buscador($param = array())
	{
		global $conn, $contenidos, $modulos;
		
		$funciones = new funciones();
		$id_traduccion = $_SESSION['sess_id_traduccion'];
		
		///////////////////////////////////////////////////////
		/////////// armado de QUERY de buscador ///////////////
		///////////////////////////////////////////////////////
		if(!isset($_GET['mover'])){
			$_SESSION['sess_mover_buscador'] = 0;
		}
		
		$arrIdsFichas = array();
		/////////////////////////////////////////////////////////////////////////////
		if(isset($param['buscador']['buscar'])){ //// si se presiono el boton buscar

			$tipoObj = $param['buscador']['buscarTipo'];
			
			while (list ($i, $busca) = each ($param['buscador']['buscar'])) { // por cada parametro de busqueda
	
					if(isset($busca[7])){
						$arrIdsFichas[] = preDB . "contenido_traduccion.id_ficha = " . $busca[7];
					}else{
						$arrIdsFichas[] = preDB . "contenido_traduccion.id_ficha = " . $busca[3];
					}
					if(isset($param['buscador']['campo'][$i]) && $param['buscador']['campo'][$i] != ""){
						$arrParcial[$i] = array();
					}

			}	// fin while por cada parametro de busqueda
			
			/////////////////////////////////
			/////////////////////////////////
			
			
			$arrIdsFichas = array_unique($arrIdsFichas);
			$queryArrIdsFichas = "(" . implode(" OR ",$arrIdsFichas) . ")";

			$QUERY_TIPOS = "";
			while(list($ig, $g) = each($modulos['CONTENIDO']['grupo'])){
				if(isset($modulos['CONTENIDO']['grupo'][$ig]['contenidos'])){
					if(!empty($QUERY_TIPOS)){
						$QUERY_TIPOS .= " || ";
					}
					$QUERY_TIPOS .= preDB . "contenido.id_tipo = ".$modulos['CONTENIDO']['grupo'][$ig]['contenidos'];
				}
			}
			if(!empty($QUERY_TIPOS)){
				$QUERY_TIPOS = " AND (" . $QUERY_TIPOS . ")";
			}
			
			//echo "SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . $queryArrIdsFichas . " AND " . preDB . "contenido_traduccion.id_idioma = ".$id_traduccion." " . $QUERY_TIPOS . " AND " . preDB . "contenido.activa = 1 ORDER BY " . preDB . "contenido_traduccion.id_ficha ASC";
			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . $queryArrIdsFichas . " AND " . preDB . "contenido_traduccion.id_idioma = ".$id_traduccion." " . $QUERY_TIPOS . " AND " . preDB . "contenido.activa = 1 ORDER BY " . preDB . "contenido_traduccion.id_ficha ASC");
			if($rs->RecordCount() > 0){ // si hay resultados parciales
				$arrContFichas = array();

				while(!$rs->EOF){
					
					$arrDatos = split("\[_vsd_\]",traducirCaracterEspecial(html_entity_decode(strip_tags($rs->fields['dato']))));
					$arrDatosOri = split("\[_VSD_\]",$rs->fields['dato']);
					
					$id_ficha = $rs->fields['id_ficha'];
					$id_cat = $rs->fields['id_contenido'];
					$id_tipo = $rs->fields['id_tipo'];
					
					$arrayOrigen[$id_cat]['id_tipo'] = $id_tipo;
					for($ia=0;$ia<count($contenidos[$id_tipo]['fichas'][$rs->fields['id_ficha']]['campos']);$ia++){
						if(isset($contenidos[$id_tipo]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'])){
							
							//$dato = (isset($arrDatos[$ia])) ? $arrDatos[$ia] : "";
							$dato = (isset($arrDatosOri[$ia])) ? $arrDatosOri[$ia] : "";
							
							$formato = $contenidos[$id_tipo]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'];
					
							$nombreCampo = "campo_" . $rs->fields['id_ficha'] . "_" . $ia;
							$arrayOrigen[$id_cat][$nombreCampo] = $funciones->formatearDatoLectura($dato, $formato);
						}
					}
					
					
					if(!isset($arrContFichas[$id_cat][$id_ficha])){ ///id y cantidad de fichas de un producto
						$arrContFichas[$id_cat][$id_ficha] = 0;
					}
					$arrContFichas[$id_cat][$id_ficha]++;
					
					reset($param['buscador']['buscar']);
					if(isset($param['buscador']['campo']) && is_array($param['buscador']['campo'])){
						reset($param['buscador']['campo']);
					}
					//echo count($param['buscador']['buscar']);
					while (list ($i, $busca) = each ($param['buscador']['buscar'])) {   // por cada BUSCAR
						
							//if(strstr($busca[1],";") === true){
							if(isset($param['buscador']['campo'][$i][1])){
								$countCampos = split("[;]", $busca[1]);
								while(list($j, $nombreCampo)=each($countCampos)){
									if(isset($param['buscador']['campo'][$i][$j]) && $param['buscador']['campo'][$i][$j] != ""){
										$datoABuscarAA[$j] = $param['buscador']['campo'][$i][$j];
									}else{
										$datoABuscarAA[$j] = "";
									}
								}
							}elseif(isset($param['buscador']['campo'][$i][0]) && $param['buscador']['campo'][$i][0] != ""){
								$datoABuscar = $param['buscador']['campo'][$i][0];
								$datoABuscarAA = "";
							}else{
								$datoABuscar = "";
								$datoABuscarAA = "";
							}
							
							//// buscador especial, serie
							if(isset($busca[7]) && $rs->fields['id_ficha'] == $busca[7] && isset($arrDatos[$busca[3]]) && $arrDatos[$busca[3]] != "" && isset($arrDatos[$busca[6]]) && $arrDatos[$busca[6]] != ""){
								
								if(isset($datoABuscarAA) && $datoABuscarAA != "" && is_array($datoABuscarAA) && count($datoABuscarAA) > 0){ /// vienen dos campos de busqueda
									
										$arr1 = $arrDatos[$busca[3]];
										$arr2 = $arrDatos[$busca[6]];
										$ba2 = $busca[2];
										$ba4 = $busca[4];
										$ba5 = $busca[5];
										$contenido = $rs->fields['id_contenido'];
										$queryEval1 = "";
										$queryEval2 = "";
										reset($datoABuscarAA);
										$formato = $contenidos[$param['buscador']['buscarTipo']]['fichas'][$busca[7]]['campos'][$busca[3]]['tipo'];
										

										while(list($l,$campoABuscarSub)=each($datoABuscarAA)){ //campos a buscar
											
											
											$campoABuscarSub = $funciones->formatearDatoEscritura($datoABuscarAA[$l], $formato);
											
											if($campoABuscarSub != ""){
												if($queryEval1 != ""){
													$queryEval1 .= " && ";
													$queryEval2 .= " && ";
												}
												if($formato == "date"){
													$queryEval1 .= "('$campoABuscarSub' $ba2 '$arr1')";
													$queryEval2 .= "('$campoABuscarSub' $ba5 '$arr2')";
												}else{
													$queryEval1 .= "($campoABuscarSub $ba2 $arr1)";
													$queryEval2 .= "($campoABuscarSub $ba5 $arr2)";
												}
											}
										
										} // fin while campos a buscar
										
										//echo "($queryEval1) $ba4 ($queryEval2)<br>";
										eval("\$codigo2 = ($queryEval1) $ba4 ($queryEval2);");
										
										if($codigo2){
											$arrParcial[$i][] = $contenido;
											if(isset($param['idCampoOrden'])){
												$arrParcialOrd[$contenido] = (isset($arrDatos[$param['idCampoOrden']])) ? $arrDatos[$param['idCampoOrden']] : "";
											}else if(!empty($param['nombreCampoOrden'])){
												$arrParcialOrd[$contenido] = (isset($rs->fields[$param['nombreCampoOrden']])) ? $rs->fields[$param['nombreCampoOrden']] : "";
											}
											//echo "LIBREEEEE   -> $contenido<br><br>";
										}else{
											//echo "OCUPADOOOOO   -> $contenido<br><br>";
										}
										
								///////////////////////// si viene solo un campo de busqueda
								}elseif($datoABuscar != ""){
										
										
										$arr1 = $arrDatos[$busca[3]];
										$arr2 = $arrDatos[$busca[6]];
										$ba2 = $busca[2];
										$ba4 = $busca[4];
										$ba5 = $busca[5];
										$contenido = $rs->fields['id_contenido'];
										
										
										if($contenidos[$param['buscador']['buscarTipo']]['fichas'][$busca[7]]['campos'][$busca[3]]['tipo'] == "date" || $contenidos[$param['buscador']['buscarTipo']]['fichas'][$busca[7]]['campos'][$busca[6]]['tipo'] == "date"){
											$datoABuscar = $funciones->formatearDatoEscritura($datoABuscar, "date");
											//echo "('$datoABuscar' $ba2 '$arr1') $ba4 ('$datoABuscar' $ba5 '$arr2')<br>";
											eval("\$codigo = ('$datoABuscar' $ba2 '$arr1') $ba4 ('$datoABuscar' $ba5 '$arr2');");
										}else{
											$formato = $contenidos[$param['buscador']['buscarTipo']]['fichas'][$busca[7]]['campos'][$busca[3]]['tipo'];
											$datoABuscar = $funciones->formatearDatoEscritura($datoABuscar, $formato);
											//echo "($datoABuscar $ba2 $arr1) $ba4 ($datoABuscar $ba5 $arr2)<br>";
											eval("\$codigo = ($datoABuscar $ba2 $arr1) $ba4 ($datoABuscar $ba5 $arr2);");
										}
										
										if($codigo){
											$arrParcial[$i][] = $contenido;
											if(isset($param['idCampoOrden'])){
												$arrParcialOrd[$contenido] = (isset($arrDatos[$param['idCampoOrden']])) ? $arrDatos[$param['idCampoOrden']] : "";
											}else if(!empty($param['nombreCampoOrden'])){
												$arrParcialOrd[$contenido] = (isset($rs->fields[$param['nombreCampoOrden']])) ? $rs->fields[$param['nombreCampoOrden']] : "";
											}
											//echo "LIBREEEEE   -> $contenido<br><br>";
										}else{
											//echo "OCUPADOOOOO   -> $contenido<br><br>";
										}

								}/// fin viene un solo campo de busqueda
								
							/////////////////// si no es serie
							}else if(!isset($busca[7]) && $rs->fields['id_ficha'] == $busca[3] && isset($arrDatos[$busca[4]]) && $arrDatos[$busca[4]] != "" && $datoABuscar != ""){ /// si es de la ficha que quiero buscar
								
								//echo $i . "---" .$param['buscador']['campo'][$i][0] . "---" . $arrDatos[$busca[4]] . "|<br>";
								//echo $busca[3] . " >ficha< ".$busca[4]."   ".$busca[2]."<br><br><br>";
								//if($contenidos[$param['buscador']['buscarTipo']]['fichas'][$busca[3]]['campos'][$busca[4]]['tipo'] == "date"){
									$formato = $contenidos[$param['buscador']['buscarTipo']]['fichas'][$busca[3]]['campos'][$busca[4]]['tipo'];
									$datoABuscar = $funciones->formatearDatoEscritura($datoABuscar, $formato);
								//}
								if($busca[2] == "LIKE"){
									if( stristr ($arrDatos[$busca[4]], $datoABuscar) !== false ){
										$arrParcial[$i][] = $rs->fields['id_contenido'];
										if(isset($param['idCampoOrden'])){
											$arrParcialOrd[$rs->fields['id_contenido']] = (isset($arrDatos[$param['idCampoOrden']])) ? $arrDatos[$param['idCampoOrden']] : "";
										}else if(!empty($param['nombreCampoOrden'])){
											$arrParcialOrd[$rs->fields['id_contenido']] = (isset($rs->fields[$param['nombreCampoOrden']])) ? $rs->fields[$param['nombreCampoOrden']] : "";
										}
										//echo "" . $arrDatos[$busca[4]] ."  ".$busca[2]." ". $datoABuscar . "<br>";
									}
								}elseif($busca[2] == "NOT LIKE"){
									if( stristr ($arrDatos[$busca[4]], $datoABuscar) === false ){
										if(isset($param['idCampoOrden'])){
											$arrParcialOrd[$rs->fields['id_contenido']] = (isset($arrDatos[$param['idCampoOrden']])) ? $arrDatos[$param['idCampoOrden']] : "";
										}else if(!empty($param['nombreCampoOrden'])){
											$arrParcialOrd[$rs->fields['id_contenido']] = (isset($rs->fields[$param['nombreCampoOrden']])) ? $rs->fields[$param['nombreCampoOrden']] : "";
										}
										$arrParcial[$i][] = $rs->fields['id_contenido'];
										//echo "" . $arrDatos[$busca[4]] ."  ".$busca[2]." ". $datoABuscar . "<br>";
									}
								}elseif($busca[2] == "==" || $busca[2] == "<" || $busca[2] == ">" || $busca[2] == "<=" || $busca[2] == ">=" || $busca[2] == "<>"){
									
									//echo "" . $arrDatos[$busca[4]] ."  ".$busca[2]." ". $datoABuscar . "<br>";
									$arr = $arrDatos[$busca[4]];
									$ba = $busca[2];
									$contenido = $rs->fields['id_contenido'];

									if($contenidos[$param['buscador']['buscarTipo']]['fichas'][$busca[3]]['campos'][$busca[4]]['tipo'] == "date" || $contenidos[$param['buscador']['buscarTipo']]['fichas'][$busca[3]]['campos'][$busca[4]]['tipo'] == "text" || $contenidos[$param['buscador']['buscarTipo']]['fichas'][$busca[3]]['campos'][$busca[4]]['tipo'] == "longText" || $contenidos[$param['buscador']['buscarTipo']]['fichas'][$busca[3]]['campos'][$busca[4]]['tipo'] == "editorLongText"){
										//echo "'$datoABuscar' $ba '$arr'<br>";
										eval("\$paramConsulta = '$datoABuscar' $ba '$arr';");
									}else{
										//echo "$datoABuscar $ba $arr<br>";
										eval("\$paramConsulta = $datoABuscar $ba $arr;");
									}

									if($paramConsulta){
										$arrParcial[$i][] = $contenido;
										if(isset($param['idCampoOrden'])){
											$arrParcialOrd[$contenido] = (isset($arrDatos[$param['idCampoOrden']])) ? $arrDatos[$param['idCampoOrden']] : "";
										}else if(!empty($param['nombreCampoOrden'])){
											$arrParcialOrd[$contenido] = (isset($rs->fields[$param['nombreCampoOrden']])) ? $rs->fields[$param['nombreCampoOrden']] : "";
										}
										//echo "CONCUERDA   -> $contenido<br><br>";
									}else{
										//echo "NO CONCUERDA   -> $contenido<br><br>";
									}
								
								}

								
							
							} //// fin buscador
						
					} ///////////// fin por cada BUSCAR
				
				$rs->MoveNext();
				} // fin while consulta
			
			
				/*reset($arrContFichas);
				echo "<pre>";
				print_r($arrContFichas);
				echo "</pre>";*/

				reset($param['buscador']['buscar']);
				if(isset($arrParcial)){
					reset($arrParcial);
				}
				ksort ($arrContFichas);
				
				while (list ($i, $busca) = each ($param['buscador']['buscar'])) {
					
					if(isset($arrParcial[$i]) && is_array($arrParcial[$i])){
						
						sort($arrParcial[$i]);
						$arrFichasRep = array_count_values ($arrParcial[$i]);
						
						/*echo "<br>$i era antes<pre>";
						print_r($arrParcial[$i]);
						echo "---------------";
						//print_r($arrContFichas);
						//echo "---------------";
						print_r($arrFichasRep);
						echo "</pre>";*/
						reset($arrParcial[$i]);

						if(isset($busca[7])){
							reset($arrContFichas);
							while(list($id_cat,$v)=each($arrContFichas)){
								
								if(isset($v[$busca[7]]) && isset($arrFichasRep[$id_cat]) && $arrFichasRep[$id_cat] != $v[$busca[7]]){
									///eliminar las entradas de $id_cat en $arrParcial[$i]
									//echo $id_cat . "<--> " . $v[$busca[7]] . " ><br><br>";
									//echo "<br><<<$id_cat posicion " . array_search($id_cat, $arrParcial[$i]) .  "  frep hay ->".$arrFichasRep[$id_cat] . "  debehaber -> ".$v[$busca[7]];
									array_splice($arrParcial[$i], array_search($id_cat, $arrParcial[$i]), $arrFichasRep[$id_cat]);
				
								}
								
							}
						}
						
						/*echo "<br>$i es ahora<pre>";
						print_r($arrParcial[$i]);
						echo "---------------";
						echo "</pre>";
						*/
						if(isset($arrIntersectado)){
						
							if(!empty($busca[0])){/// si existe nexo en parametros
								
								if($busca[0] == "OR"){
									$arrIntersectado = array_unique(array_merge($arrIntersectado, $arrParcial[$i]));
								}else{
									$arrIntersectado = array_intersect($arrIntersectado, $arrParcial[$i]);
								}
								
							}else{/// si se usa el nexo general OR
								
								$arrIntersectado = array_unique(array_merge($arrIntersectado, $arrParcial[$i]));

							}/// fin si se usa el nexo general
						
						}else{
						
							$arrIntersectado = $arrParcial[$i];
						
						}
						

					} //fin si existe el array
						
					
				}// fin while 

			}// fin si hay resultados parciales
			$rs->Close();
		} //// fin si se presiono el boton buscar
		///////////////////////////////////////////////////////////////////////////////////////
		
		//exit;
		if(isset($param['idCampoOrden']) || isset($param['nombreCampoOrden'])){
			if(isset($arrParcialOrd) && is_array($arrParcialOrd)){
				if(isset($param['tipoCampoOrden']) && $param['tipoCampoOrden'] == "DESC"){
					arsort($arrParcialOrd);
				}else{
					asort($arrParcialOrd);
				}
				reset($arrParcialOrd);
			}
		}
		////// paginado /////////////////////////////////////////////////////////////////
		/////////////////////////////////////////////////////////////////////////////////
		if(isset($arrIntersectado) && is_array($arrIntersectado) && count($arrIntersectado) > 0){ /// si hay resultados
			$arrIntersectado = array_unique($arrIntersectado);
			$this->RecordCount = $this->registro_total = count($arrIntersectado);
		}else{
			//$this->RecordCount = $this->registro_total = 0;
		}
		
		/*
		echo "Array Intersectado antes:<br>///////////////////////<pre>";
		print_r($arrIntersectado);
		echo "</pre>///////////////////////";
		*/
		
		if(isset($param['idCampoOrden']) || isset($param['nombreCampoOrden'])){
			if(isset($arrParcialOrd) && is_array($arrParcialOrd)){
				if(isset($param['tipoCampoOrden']) && $param['tipoCampoOrden'] == "DESC"){
					arsort($arrParcialOrd);
				}else{
					asort($arrParcialOrd);
				}
				reset($arrParcialOrd);
				
				$temp_arrIntersectado = $arrIntersectado;
				$arrIntersectado = array();
				while(list($id_cat_ord, $cont_ord) = each($arrParcialOrd)){
					if(array_search($id_cat_ord, $temp_arrIntersectado) !== false){
						$arrIntersectado[] = $id_cat_ord;
					}
				}
			}
			
		}
		
		
		/*
		echo "Array Intersectado despues:<br>///////////////////////<pre>";
		print_r($arrIntersectado);
		echo "</pre>///////////////////////";
		*/
		
		
		
		if(!empty($param['paginado'])){
			/////// mover
            if (isset($_GET['mover'])){
				$mover = $_GET['mover'];
			}else{
				$mover = 0;
			}
            ///////////// fin mover
			$start_pag = $param['paginado'] * $mover;
			if($start_pag > $this->registro_total){
				$start_pag = $param['paginado'] * (ceil($this->registro_total/$param['paginado'])-1);
				if($start_pag < 0){
					$start_pag = 0;
				}
				$mover = ceil($this->registro_total/$param['paginado'])-1;
			} elseif ($start_pag < 0){
				$start_pag = 0;
				$mover = 0;
			}
			
            $this->registro = $start_pag + 1;
            $this->registro_al = min($start_pag + $param['paginado'], $this->registro_total);

            $this->mover_primero = 0;
            $this->mover_anterior = $mover >= 1 ? $mover - 1 : 0;
            $this->mover_siguiente = ($mover + 1) <= (ceil($this->registro_total/$param['paginado'])-1) ? $mover + 1 : ceil($this->registro_total/$param['paginado'])-1;
            $this->mover_ultimo = ceil($this->registro_total/$param['paginado'])-1;
			
			
		}
		////// fin paginado /////////////////////////////////////////////////////////////
		/////////////////////////////////////////////////////////////////////////////////
		
		if(isset($arrIntersectado) && is_array($arrIntersectado) && count($arrIntersectado) > 0){ /// si hay resultados
			
			/// guardar parametros de busqueda en session
			$_SESSION['sess_query_buscador'] = $param['buscador'];
		
			if(!empty($param['paginado'])){
				$temp_arrOrigen = array_slice ($arrIntersectado, $start_pag, $param['paginado']);
			}else{
				$temp_arrOrigen = $arrIntersectado;
			}
		
			while (list ($i, $valor) = each ($temp_arrOrigen)) {
				//$this->elementos[$i]["id_cat"] = $temp_arrOrigen[$i]["id_cat"];
				$this->elementos[$i]["id_contenido"] = $valor;
				
				$this->elementos[$i]["id_tipo"] = $id_tipo = $arrayOrigen[$valor]['id_tipo'];
				
				for($ia=0;$ia<count($contenidos[$id_tipo]['fichas'][0]['campos']);$ia++){
					$nombreCampo = "campo_0_" . $ia;
					$this->elementos[$i][$nombreCampo] = $arrayOrigen[$valor][$nombreCampo];
				}
				
			}
		
		} //// fin si hay resultados
		
		
	} /// fin funcion 
	
} // fin clase objetos_buscador
//////////////////////////////////////////////////////////////////
////////////////// fin buscador //////////////////////////////////
//////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////





?>