<?php
////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////
/*//////////////////////////////////////////////////////////////////////////

	Devuelve un array con los objetos $tipoObj pertenecientes a $id_cat 
	Si esta definido $param['idCampoOferta'] devuelve un array con los objetos $tipoObj
	cuyo campo 'idCampoOferta' = 'compCampoOferta' o sea un campo marcado como oferta
	
	$objListado->RecordCount
	$objListado->elementos[n][id_prod]


IMPLEMENTACION
$param['paginado'] = 4;				limitar los resultados a 4
$param['nombreCampoOrden'] = 'ord'; campo en tabla contenido por el cual ordenar
$param['idCampoOrden'] = 1; 		ordenar por el campo 1 de la ficha 0
$param['tipoCampoOrden'] = 'DESC';	ordenar descendentemente
$param['idCampoOferta'] = 5; 		mostrar si el campo 5 = "0" (compCampoOferta)
$param['compCampoOferta'] = "0";    comparacion anterior

$objListado= new objetos_listado($id_cat,0,$param);
if($objListado->RecordCount > 0){
	echo $objListado->RecordCount . "<br>";
	while(list($clave, $fields) = each($objListado->elementos)){
		echo $fields["id_contenido"] . "<br>";
	}
}
//////////////////////////////////////////////////////////////////////////*/
class objetos_listado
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
	
	
	function objetos_listado($id_cat = 0, $tipoObj = 0, $param = array())
	{
		global $conn, $objetos;
		
		$id_traduccion = $_SESSION['sess_id_traduccion'];
		if(!empty($param['nombreCampoOrden']) && !empty($param['tipoCampoOrden'])){
			$queryOrden = preDB . "objetos." . $param['nombreCampoOrden'] . " " . $param['tipoCampoOrden'];
		}else{
			$queryOrden = preDB . "objetos.ord ASC";
		}
		
		$arrayOrigen = $temp_arrOrigen = $arrayOrigenOrdenado = array();
		
		if(empty($id_cat)){
			//echo "SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_ficha = 0 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "objetos.id_tipo = ".$tipoObj." AND " . preDB . "objetos.activa = 1 ORDER BY " . $queryOrden;
			if(isset($param['tipoFiltroEvento']) && !empty($param['tipoFiltroEvento'])){
				switch($param['tipoFiltroEvento']){
					case 1:
						$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion INNER JOIN " . preDB . "usuarios ON " . preDB . "objetos.usr_creador = " . preDB . "usuarios.id_usuario WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_ficha = 0 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "objetos.id_tipo = ".$tipoObj." AND " . preDB . "objetos.activa = 1 AND " . preDB . "usuarios.level <> 'customer' ORDER BY " . $queryOrden);
						//echo "SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion INNER JOIN " . preDB . "usuarios ON " . preDB . "objetos.usr_creador = " . preDB . "usuarios.id_usuario WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_ficha = 0 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "objetos.id_tipo = ".$tipoObj." AND " . preDB . "objetos.activa = 1 AND " . preDB . "usuarios.level <> 'customer' ORDER BY " . $queryOrden;
					break;
					case 2:
						$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion INNER JOIN " . preDB . "usuarios ON " . preDB . "objetos.usr_creador = " . preDB . "usuarios.id_usuario WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_ficha = 0 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "objetos.id_tipo = ".$tipoObj." AND " . preDB . "objetos.activa = 1 AND " . preDB . "usuarios.level = 'customer' ORDER BY " . $queryOrden);
						//echo "SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion INNER JOIN " . preDB . "usuarios ON " . preDB . "objetos.usr_creador = " . preDB . "usuarios.id_usuario WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_ficha = 0 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "objetos.id_tipo = ".$tipoObj." AND " . preDB . "objetos.activa = 1 AND " . preDB . "usuarios.level = 'customer' ORDER BY " . $queryOrden;
					break;
					case 3:
						$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_ficha = 0 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "objetos.id_tipo = ".$tipoObj." AND " . preDB . "objetos.activa = 1 ORDER BY " . $queryOrden);
					break;
				}
			}
			else{
				$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_ficha = 0 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "objetos.id_tipo = ".$tipoObj." AND " . preDB . "objetos.activa = 1 ORDER BY " . $queryOrden);
			}
			$QUERYSub = "SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_ficha = 0 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "objetos.id_tipo = ".$tipoObj." AND " . preDB . "objetos.activa = 1 ORDER BY " . $queryOrden;
			
		}else if(!empty($id_cat)){
		
		///////////////////////////////////////////////////////////////////////
		///////////////////////////////////////////////////////////////////////
		if(!empty($param['objetosEnSubCategorias']) && $param['objetosEnSubCategorias'] == 2){
			
			////////////////////////////////////////////////////////////////////////////
			/// AGRUPADO POR CATEGORIAS SOLO SI NO HAY OBJETOS EN CAT PRINCIPAL  ///////
			////////////////////////////////////////////////////////////////////////////
			$QUERYSub = "SELECT * FROM " . preDB . "asignacion," . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "asignacion.id_obj = " . preDB . "objetos.id_contenido AND " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_ficha = 0 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "asignacion.tipo = 'PDTO' AND " . preDB . "objetos.id_tipo = ".$tipoObj." AND " . preDB . "asignacion.id_cat = ".$id_cat." AND " . preDB . "objetos.activa = 1 GROUP BY " . preDB . "objetos.id_contenido ORDER BY " . $queryOrden;
			$rs = $conn->Execute($QUERYSub);
			if(!($rs->RecordCount() > 0) && !empty($param['objetosEnSubCategorias'])){
				
				$busquedaSub = preDB . "asignacion.id_cat = ".$id_cat;
				$busquedaSub = $this->busqueda_enSub($id_cat, $busquedaSub, " || ");
				if($busquedaSub != ""){
					$busquedaSub = " AND (" . $busquedaSub . ")";
					$rs = $conn->Execute("SELECT *," . preDB . "contenido.id_contenido AS id_categoria FROM " . preDB . "contenido," . preDB . "asignacion," . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "asignacion.id_cat AND " . preDB . "asignacion.id_obj = " . preDB . "objetos.id_contenido AND " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_ficha = 0 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "asignacion.tipo = 'PDTO' AND " . preDB . "objetos.id_tipo = ".$tipoObj." AND " . preDB . "objetos.activa = 1 " . $busquedaSub . " GROUP BY " . preDB . "objetos.id_contenido ORDER BY " . preDB . "contenido.ord ASC," . preDB . "contenido.id_contenido ASC," . $queryOrden);
					$QUERYSub = "SELECT *," . preDB . "contenido.id_contenido AS id_categoria  FROM " . preDB . "contenido," . preDB . "asignacion," . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "asignacion.id_cat AND " . preDB . "asignacion.id_obj = " . preDB . "objetos.id_contenido AND " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_ficha = 0 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "asignacion.tipo = 'PDTO' AND " . preDB . "objetos.id_tipo = ".$tipoObj." AND " . preDB . "objetos.activa = 1 " . $busquedaSub . " GROUP BY " . preDB . "objetos.id_contenido ORDER BY " . preDB . "contenido.ord ASC," . preDB . "contenido.id_contenido ASC," . $queryOrden;
				}
				
			}
			
		}else{
			
			////////////////////////////////////////////////////////////////////////////
			/// AGRUPADO POR CATEGORIAS SIEMPRE  ///////////////////////////////////////
			////////////////////////////////////////////////////////////////////////////
			$QUERYSub = "SELECT * FROM " . preDB . "asignacion," . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "asignacion.id_obj = " . preDB . "objetos.id_contenido AND " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_ficha = 0 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "asignacion.tipo = 'PDTO' AND " . preDB . "objetos.id_tipo = ".$tipoObj." AND " . preDB . "asignacion.id_cat = ".$id_cat." AND " . preDB . "objetos.activa = 1 GROUP BY " . preDB . "objetos.id_contenido ORDER BY " . $queryOrden;
			if(!empty($param['objetosEnSubCategorias'])){
				
				$busquedaSub = preDB . "asignacion.id_cat = ".$id_cat;
				$busquedaSub = $this->busqueda_enSub($id_cat, $busquedaSub, " || ");
				if($busquedaSub != ""){
					$busquedaSub = " AND (" . $busquedaSub . ")";
					$rs = $conn->Execute("SELECT *," . preDB . "contenido.id_contenido AS id_categoria FROM " . preDB . "contenido," . preDB . "asignacion," . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "asignacion.id_cat AND " . preDB . "asignacion.id_obj = " . preDB . "objetos.id_contenido AND " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_ficha = 0 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "asignacion.tipo = 'PDTO' AND " . preDB . "objetos.id_tipo = ".$tipoObj." AND " . preDB . "objetos.activa = 1 " . $busquedaSub . " GROUP BY " . preDB . "objetos.id_contenido ORDER BY " . preDB . "contenido.ord ASC," . preDB . "contenido.id_contenido ASC," . $queryOrden);
					$QUERYSub = "SELECT *," . preDB . "contenido.id_contenido AS id_categoria  FROM " . preDB . "contenido," . preDB . "asignacion," . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "asignacion.id_cat AND " . preDB . "asignacion.id_obj = " . preDB . "objetos.id_contenido AND " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_ficha = 0 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "asignacion.tipo = 'PDTO' AND " . preDB . "objetos.id_tipo = ".$tipoObj." AND " . preDB . "objetos.activa = 1 " . $busquedaSub . " GROUP BY " . preDB . "objetos.id_contenido ORDER BY " . preDB . "contenido.ord ASC," . preDB . "contenido.id_contenido ASC," . $queryOrden;
				}
				
			}else{
				$rs = $conn->Execute("SELECT * FROM " . preDB . "asignacion," . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "asignacion.id_obj = " . preDB . "objetos.id_contenido AND " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_ficha = 0 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "asignacion.tipo = 'PDTO' AND " . preDB . "objetos.id_tipo = ".$tipoObj." AND " . preDB . "asignacion.id_cat = ".$id_cat." AND " . preDB . "objetos.activa = 1 GROUP BY " . preDB . "objetos.id_contenido ORDER BY " . $queryOrden);
			}
			
		}
		///////////////////////////////////////////////////////////////////////
		///////////////////////////////////////////////////////////////////////
		
		} // fin si id_cat no vacio
		
		if($rs->RecordCount() > 0){  // si hay registros
			
			
			$funciones = new funciones;
			
			/*for($ia=0;$ia<count($objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos']);$ia++){
				$nombreCampo = "campo_" . $rs->fields['id_ficha'] . "_" . $ia;
				$this->$nombreCampo = "";
			}*/
			
			
			//$this->RecordCount = $this->registro_total = $rs->RecordCount();
			if(isset($param['compCampoOferta']) && isset($param['idCampoOferta']))
			{
			
			
				////////////// si hay que ordenar /////////////////////////////////////////
				///////////////////////////////////////////////////////////////////////////
				$ca=0;
				while(!$rs->EOF){
					
					$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
					if(isset($arrDatos[$param['idCampoOferta']]) && $arrDatos[$param['idCampoOferta']] == $param['compCampoOferta']){
						
						$arrayOrigen[$ca]['id_contenido'] = $rs->fields['id_contenido'];
						$arrayOrigen[$ca]['id_categoria'] = (!empty($rs->fields['id_categoria'])) ? $rs->fields['id_categoria'] : 0;
						
						for($ia=0;$ia<count($objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos']);$ia++){
							if(isset($objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'])){
								$dato = (isset($arrDatos[$ia])) ? $arrDatos[$ia] : "";
								$formato = $objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'];
						
								$nombreCampo = "campo_" . $rs->fields['id_ficha'] . "_" . $ia;
								$arrayOrigen[$ca][$nombreCampo] = $funciones->formatearDatoLectura($dato, $formato);;
							}
						}
						
						if(isset($param['idCampoOrden'])){ /// si existe campo de orden
							$arrayOrigen[$ca]['orden'] = $arrDatos[$param['idCampoOrden']];
						}
						$ca++;
					}
					
					
					$rs->MoveNext();
				} // fin while
				
				if(isset($param['idCampoOrden'])){ /// si existe campo de orden
					///// ordenar /////////////////////////////////////////////////////////	
					reset($arrayOrigen);
					
					while(list($i, $v) = each($arrayOrigen)){
						$temp_arrOrigen[$i] = $arrayOrigen[$i]['orden'];
					}
					
					if(isset($param['tipoCampoOrden'])){
						if($param['tipoCampoOrden'] == "DESC"){
							arsort($temp_arrOrigen);
						}else if($param['tipoCampoOrden'] == "ASC"){
							asort($temp_arrOrigen);
						}else if($param['tipoCampoOrden'] == "RAND"){
							srand (time());
							shuffle($arrayOrigen);
						}
					}
					///////////////////////////////////////////////////////////////////////	
				}
				$this->RecordCount = $this->registro_total = $ca;
				
			
			
			}else{ // si no hay campo oferta
				
				$this->RecordCount = $this->registro_total = $rs->RecordCount();
				////////////// si hay que ordenar /////////////////////////////////////////
				///////////////////////////////////////////////////////////////////////////
				if(isset($param['idCampoOrden'])){ /// si existe campo de orden
					$ca = 0;
					while(!$rs->EOF){
						
						$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
						$arrayOrigen[$ca]['id_contenido'] = $rs->fields['id_contenido'];
						$arrayOrigen[$ca]['id_categoria'] = (!empty($rs->fields['id_categoria'])) ? $rs->fields['id_categoria'] : 0;
						$arrayOrigen[$ca]['orden'] = $arrDatos[$param['idCampoOrden']];
						
						for($ia=0;$ia<count($objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos']);$ia++){
							if(isset($objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'])){
								$dato = (isset($arrDatos[$ia])) ? $arrDatos[$ia] : "";
								$formato = $objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'];
						
								$nombreCampo = "campo_" . $rs->fields['id_ficha'] . "_" . $ia;
								$arrayOrigen[$ca][$nombreCampo] = $funciones->formatearDatoLectura($dato, $formato);;
							}
						}
						
						$ca++;
						
						$rs->MoveNext();
					} // fin while
					
					///// ordenar /////////////////////////////////////////////////////////	
					reset($arrayOrigen);
					
					while(list($i, $v) = each($arrayOrigen)){
						$temp_arrOrigen[$i] = $arrayOrigen[$i]['orden'];
					}
					if(isset($param['tipoCampoOrden'])){
						if($param['tipoCampoOrden'] == "DESC"){
							arsort($temp_arrOrigen);
						}else if($param['tipoCampoOrden'] == "ASC"){
							asort($temp_arrOrigen);
						}else if($param['tipoCampoOrden'] == "RAND"){
							srand (time());
							shuffle($arrayOrigen);
						}
					}
					///////////////////////////////////////////////////////////////////////	
				
				} // fin si existe campo de orden
				////////////// fin si hay que ordenar /////////////////////////////////////
				///////////////////////////////////////////////////////////////////////////
	
			} // fin si no hay campo oferta
			
			
		} // fin si hay registros
		$rs->Close();
		////// paginado /////////////////////////////////////////////////////////////////
		/////////////////////////////////////////////////////////////////////////////////
		if(!empty($param['paginado'])){
			
			
			/////// mover
			if (isset($_GET['mover']) && empty($param['noPaginar'])){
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
			
			$LIMIT_QUERY = " LIMIT $start_pag, " . $param['paginado'];
			
			
			
			
			
		}else{ //// si paginado vacio o igual a cero
			
			$LIMIT_QUERY = "";
			
		}
		////// fin paginado /////////////////////////////////////////////////////////////
		/////////////////////////////////////////////////////////////////////////////////
		
		
		if(isset($param['idCampoOrden'])){

			/*echo "<pre>";
			print_r($temp_arrOrigen);
			echo "</pre>";*/

			$vuelta = 0;
			while (list ($i, $valor) = each ($temp_arrOrigen)) {
				if(!isset($param['paginado']) || empty($param['paginado']) || ($vuelta >= $start_pag && $vuelta < ($start_pag+$param['paginado']))){
					//echo "<br>" . $i . " - " . $valor;
					$this->elementos[$i]["id_contenido"] = $arrayOrigen[$i]["id_contenido"];
					$this->elementos[$i]["tipoObj"] = $tipoObj;
					
					for($ia=0;$ia<count($objetos[$tipoObj]['fichas'][0]['campos']);$ia++){
						if(isset($objetos[$tipoObj]['fichas'][0]['campos'][$ia]['tipo'])){
						
							$nombreCampo = "campo_0_" . $ia;
							$this->elementos[$i][$nombreCampo] = $arrayOrigen[$i][$nombreCampo];
							$this->categorias[$i]["id_categoria"] = (!empty($arrayOrigen[$i]['id_categoria'])) ? $arrayOrigen[$i]['id_categoria'] : 0;
						}
					}
					
				}
				$vuelta++;
			}
		
		
		}else if(isset($param['compCampoOferta']) && isset($param['idCampoOferta'])){
			
			$vuelta = 0;
			while (list ($i, $valor) = each ($arrayOrigen)) {
				if(!isset($param['paginado']) || empty($param['paginado']) || ($vuelta >= $start_pag && $vuelta < ($start_pag+$param['paginado']))){
					//echo "<br>" . $i . " - " . $valor;
					$this->elementos[$i]["id_contenido"] = $arrayOrigen[$i]["id_contenido"];
					$this->elementos[$i]["tipoObj"] = $tipoObj;
					
					for($ia=0;$ia<count($objetos[$tipoObj]['fichas'][0]['campos']);$ia++){
						if(isset($objetos[$tipoObj]['fichas'][0]['campos'][$ia]['tipo'])){
						
							$nombreCampo = "campo_0_" . $ia;
							$this->elementos[$i][$nombreCampo] = $arrayOrigen[$i][$nombreCampo];
							$this->categorias[$i]["id_categoria"] = (!empty($arrayOrigen[$i]['id_categoria'])) ? $arrayOrigen[$i]['id_categoria'] : 0;
						}
					}
					
				}
					
				$vuelta++;
			}
			
		}else{
			
			$rs->Close();
			$rs = $conn->Execute($QUERYSub . $LIMIT_QUERY);
			$vuelta = 0;
			while(!$rs->EOF){
				
				$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
				if(isset($param['compCampoOferta']) && isset($param['idCampoOferta'])){
					if(isset($arrDatos[$param['idCampoOferta']]) && $arrDatos[$param['idCampoOferta']] == $param['compCampoOferta']){
						$this->elementos[$vuelta]["tipoObj"] = $tipoObj;
						$this->elementos[$vuelta]["id_contenido"] = $rs->fields["id_contenido"];
						$this->categorias[$vuelta]["id_categoria"] = (!empty($rs->fields["id_categoria"])) ? $rs->fields["id_categoria"] : 0;
						for($ia=0;$ia<count($objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos']);$ia++){
							if(isset($objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'])){
								
								$dato = (isset($arrDatos[$ia])) ? $arrDatos[$ia] : "";
								$formato = $objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'];
								$nombreCampo = "campo_" . $rs->fields['id_ficha'] . "_" . $ia;
								$this->elementos[$vuelta][$nombreCampo] = $funciones->formatearDatoLectura($dato, $formato);
								
							}
						}
						$vuelta++;
					}
				}else{
					$this->elementos[$vuelta]["tipoObj"] = $tipoObj;
					$this->elementos[$vuelta]["id_contenido"] = $rs->fields["id_contenido"];
					$this->categorias[$vuelta]["id_categoria"] = (!empty($rs->fields["id_categoria"])) ? $rs->fields["id_categoria"] : 0;
					for($ia=0;$ia<count($objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos']);$ia++){
						if(isset($objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'])){
							
							$dato = (isset($arrDatos[$ia])) ? $arrDatos[$ia] : "";
							$formato = $objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'];
							$nombreCampo = "campo_" . $rs->fields['id_ficha'] . "_" . $ia;
							$this->elementos[$vuelta][$nombreCampo] = $funciones->formatearDatoLectura($dato, $formato);
							
						}
					}
					$vuelta++;
				}
				
				
			
			
			$rs->MoveNext();
			}
			$rs->Close();
		}
		
		//} // fin si id_cat no vacio
	
		
	} /// fin funcion 
	
} // fin clase objetos_listado




////////////////////////////////////////////////////////////////////////////
/*//////////////////////////////////////////////////////////////////////////

	Devuelve los elementos de las fichas tipo 0 del objeto $id_prod

	$objetos->tipoObj
	$objetos->campo_f_c    ... f = id_ficha; c = id_campo

//////////////////////////////////////////////////////////////////////////*/
class objetos
{
	
	function objetos($id_prod = 0, $id_cat = 0, $tipoObj = 0)
	{
		global $conn, $objetos;
		
		$id_traduccion = $_SESSION['sess_id_traduccion'];
		$funciones = new funciones();
		
		if(empty($id_prod) && !empty($id_cat)){
			
			$rs = $conn->Execute("SELECT * FROM " . preDB . "asignacion," . preDB . "objetos WHERE " . preDB . "asignacion.id_obj = " . preDB . "objetos.id_contenido AND " . preDB . "asignacion.tipo = 'PDTO' AND " . preDB . "asignacion.id_cat = ".$id_cat." AND " . preDB . "objetos.activa = 1 AND " . preDB . "objetos.id_tipo = ".$tipoObj." ORDER BY " . preDB . "objetos.ord," . preDB . "objetos.id_contenido");
			if($rs->RecordCount() > 0){
				$id_prod = $rs->fields["id_contenido"];
			}
			$rs->Close();
			
		}
		
		if(!empty($id_prod)){
		$rsic = $conn->Execute("SELECT * FROM " . preDB . "asignacion," . preDB . "objetos WHERE " . preDB . "asignacion.id_obj = " . preDB . "objetos.id_contenido AND " . preDB . "objetos.id_contenido = " . $id_prod);
		if($rsic->RecordCount() > 0){
			$this->id_cat = $rsic->fields["id_cat"];
		}else{
			$this->id_cat = 0;
		}
		$rsic->Close();
		
		$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos WHERE " . preDB . "objetos.id_contenido = " . $id_prod);
		if($rs->RecordCount() > 0){
			$this->id_contenido = $rs->fields["id_contenido"];
			$this->tipoObj = $tipoObj = $rs->fields["id_tipo"];
			$this->fecha_modificacion = $rs->fields["fecha_modificacion"];
		}else{
			$this->tipoObj = $tipoObj = 0;
		}
		$rs->Close();
		
		$sqlMultiple = "";
		$arrCampos = array();
		if(isset($objetos[$tipoObj]['fichas'])){
		for($i = 0; $i < count($objetos[$tipoObj]['fichas']); $i++){
			// excluir las fichas tipo 1 y 2 porque son multiples
			if($objetos[$tipoObj]['fichas'][$i]['multiple'] == 1 || $objetos[$tipoObj]['fichas'][$i]['multiple'] == 2){
				$sqlMultiple .= " AND " . preDB . "objetos_traduccion.id_ficha <> " . $i;
			}else{ /// generar campos vacios para las fichas tipo 0
				
				for($j = 0; $j < count($objetos[$tipoObj]['fichas'][$i]['campos']); $j++){
					$nombreCampo = "campo_" . $i . "_" . $j;
					$this->$nombreCampo = "";
				}
				
			}
			
		}
		}

		$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = $id_prod " . $sqlMultiple . " AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "objetos.id_tipo = ".$tipoObj." ORDER BY " . preDB . "objetos.ord ASC");
		if($rs->RecordCount() > 0){ /// si existe el producto
		while(!$rs->EOF){
			
			$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
			while(list($ia,$v)=each($arrDatos)){
			
				$nombreCampo = "id_multiple_" . $rs->fields['id_ficha'];
				$this->$nombreCampo = $rs->fields['id_multiple'];
				
				///////////////////////////////////////////////////////////////////////////////
				if(isset($objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'])){
					$dato = $arrDatos[$ia];
					$formato = $objetos[$tipoObj]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'];
					
					$nombreCampo = "campo_" . $rs->fields['id_ficha'] . "_" . $ia;
					$this->$nombreCampo = $funciones->formatearDatoLectura($dato, $formato);
				}
				///////////////////////////////////////////////////////////////////////////////
					
			}
		
		$rs->MoveNext();
		}	
		} /// si existe el producto
		$rs->Close();
		} /// fin si id_prod > 0
	
	}
	
	
	
} /// fin clase objetos


////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////
/*//////////////////////////////////////////////////////////////////////////

	Devuelve un array con los elementos/items
	de la ficha idicada en el parametro $id_ficha del producto $id_prod

	$fichas->RecordCount
	$fichas->elementos[n][campo_n]


IMPLEMENTACION
$param['paginado'] = 1;
$param['idCampoOrden'] = 3;  id de campo por el cual ordenar
$param['tipoCampoOrden'] = "DESC"; tipo de orden: ASC, DESC, RAND
$param['id_multiple'] = 1; id de multiple de ficha para mostrar solo determinada entrada en la ficha

$fichas = new fichas($id_prod,2);
if($fichas->RecordCount > 0){
	echo $fichas->RecordCount . "<br>";
	while(list($clave, $fields) = each($fichas->elementos)){
		echo $fields["campo_0"] . "<br>";
		echo $fields["campo_1"] . "<br><br>";
	}
}
//////////////////////////////////////////////////////////////////////////*/
class fichas
{
	
	var $RecordCount = 0;
	
	var $registro_total = 0; // cantidad sin paginar
	var $registro = 0; // id registro desde
	var $registro_al = 0; // id registro hasta
	
	var $mover_primero = 0;
	var $mover_anterior = 0;
	var $mover_siguiente = 0;
    var $mover_ultimo = 0;
	
	function fichas($id_prod = 0, $id_ficha = 1, $param = array())
	{
		global $conn, $objetos;
		
		if(!empty($id_prod)){
		$arrayOrigen = $temp_arrOrigen = $arrayOrigenOrdenado = array();
		
		$id_traduccion = $_SESSION['sess_id_traduccion'];
			$funciones = new funciones();
			
			$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos WHERE id_contenido = " . $id_prod);
			$tipoObj = $rs->fields['id_tipo'];
			$tipoFicha = (isset($objetos[$tipoObj]['fichas'][$id_ficha]['multiple'])) ? $objetos[$tipoObj]['fichas'][$id_ficha]['multiple'] : "";
			$rs->Close();




			if(!empty($param['id_multiple'])){
				
				$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos_traduccion WHERE " . preDB . "objetos_traduccion.id_multiple = " . $param['id_multiple'] . " AND " . preDB . "objetos_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "objetos_traduccion.id_idioma = " . $id_traduccion);
				
			}else{
				if($tipoFicha == 0 || $tipoFicha == 2){
					$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . $id_prod . " AND " . preDB . "objetos_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "objetos_traduccion.id_idioma = " . $id_traduccion);
				}else{
					$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_asignacion," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_asignacion.id_contenido AND " . preDB . "objetos_asignacion.id_multiple = " . preDB . "objetos_traduccion.id_multiple AND " . preDB . "objetos.id_contenido = " . $id_prod . " AND " . preDB . "objetos_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "objetos_traduccion.id_idioma = " . $id_traduccion);
				}
				$this->registro_total = $rs->RecordCount();
			}
			
			if($rs->RecordCount() > 0){
			
			
			
			
			
			
			
			
			if(isset($param['compCampoOferta']) && isset($param['idCampoOferta']))
			{
			
			
				////////////// si hay que ordenar /////////////////////////////////////////
				///////////////////////////////////////////////////////////////////////////
				$ca=0;
				while(!$rs->EOF){
					
					$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
					if(isset($arrDatos[$param['idCampoOferta']]) && $arrDatos[$param['idCampoOferta']] == $param['compCampoOferta']){
						
						$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
						
						for($b=0;$b<count($objetos[$tipoObj]['fichas'][$id_ficha]['campos']);$b++){
							$arrayOrigen[$ca]["campo_" . $b] = $arrDatos[$b];
						}
						$arrayOrigen[$ca]['id_multiple'] = $rs->fields['id_multiple'];
						
						if(isset($param['idCampoOrden'])){ /// si existe campo de orden
							$arrayOrigen[$ca]['orden'] = $arrDatos[$param['idCampoOrden']];
						}
						$ca++;
					}
					
					
					$rs->MoveNext();
				} // fin while
				
				if(isset($param['idCampoOrden'])){ /// si existe campo de orden
					///// ordenar /////////////////////////////////////////////////////////	
					reset($arrayOrigen);
					
					while(list($i, $v) = each($arrayOrigen)){
						$temp_arrOrigen[$i] = $arrayOrigen[$i]['orden'];
					}
					
					if(isset($param['tipoCampoOrden'])){
						if($param['tipoCampoOrden'] == "DESC"){
							arsort($temp_arrOrigen);
						}else if($param['tipoCampoOrden'] == "ASC"){
							asort($temp_arrOrigen);
						}else if($param['tipoCampoOrden'] == "RAND"){
							srand (time());
							shuffle($arrayOrigen);
						}
					}
					///////////////////////////////////////////////////////////////////////	
				}
				$this->RecordCount = $this->registro_total = $ca;
				
			
			
			}else{
			
			////////////// si hay que ordenar /////////////////////////////////////////
			///////////////////////////////////////////////////////////////////////////
			if(isset($param['idCampoOrden'])){ /// si existe campo de orden
			$ca = 0;
			while(!$rs->EOF){
				
				$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
				
				for($b=0;$b<count($objetos[$tipoObj]['fichas'][$id_ficha]['campos']);$b++){
					$arrayOrigen[$ca]["campo_" . $b] = $arrDatos[$b];
				}
				$arrayOrigen[$ca]['orden'] = $arrDatos[$param['idCampoOrden']];
				$arrayOrigen[$ca]['id_multiple'] = $rs->fields['id_multiple'];
				$ca++;
				
				
				$rs->MoveNext();
			} // fin while
			
			///// ordenar /////////////////////////////////////////////////////////	
				//reset($arrayOrigen);
				for($i=0; $i<count($arrayOrigen); $i++){
					$temp_arrOrigen[$i] = $arrayOrigen[$i]['orden'];
				}
			
				if(isset($param['tipoCampoOrden']) && $param['tipoCampoOrden'] == "DESC"){
					arsort($temp_arrOrigen);
				}else{
					asort($temp_arrOrigen);
				}
				reset($temp_arrOrigen);
			///////////////////////////////////////////////////////////////////////	
			
			} // fin si existe campo de orden
			////////////// fin si hay que ordenar /////////////////////////////////////
			///////////////////////////////////////////////////////////////////////////
			
			}
			
			
			
			
			
			////// paginado /////////////////////////////////////////////////////////////////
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
				
				$LIMIT_QUERY = " LIMIT $start_pag, " . $param['paginado'];
				
				
				
				
				
			}else{ //// si paginado vacio o igual a cero
				
				$LIMIT_QUERY = "";
				
			}
			////// fin paginado /////////////////////////////////////////////////////////////
			/////////////////////////////////////////////////////////////////////////////////
		
		
			if(isset($param['idCampoOrden'])){
				while (list ($i, $valor) = each ($temp_arrOrigen)) {
					$arrayOrigenOrdenado[] = $arrayOrigen[$i];
				}
				
				if(isset($param['tipoCampoOrden']) && $param['tipoCampoOrden'] == "RAND"){
					srand (time());
					shuffle($arrayOrigenOrdenado);
				}

				if(!empty($param['paginado'])){
					$temp_arrOrigen = array_slice ($arrayOrigenOrdenado, $start_pag, $param['paginado']);
				}else{
					$temp_arrOrigen = $arrayOrigenOrdenado;
				}
				
				$this->RecordCount = count($temp_arrOrigen);
				
				while (list ($i, $valor) = each ($temp_arrOrigen)) {
					/*echo "<pre>";
					print_r($valor);
					echo "</pre>";*/
					$this->elementos[$i] = $temp_arrOrigen[$i];
				}
				//print_r($this->elementos);
			}else{
				
				if($tipoFicha == 0 || $tipoFicha == 2){
					$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos.id_contenido = " . $id_prod . " AND " . preDB . "objetos_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "objetos_traduccion.id_idioma = " . $id_traduccion . $LIMIT_QUERY);
				}else{
					$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_asignacion," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_asignacion.id_contenido AND " . preDB . "objetos_asignacion.id_multiple = " . preDB . "objetos_traduccion.id_multiple AND " . preDB . "objetos.id_contenido = " . $id_prod . " AND " . preDB . "objetos_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "objetos_traduccion.id_idioma = " . $id_traduccion . $LIMIT_QUERY);
				}
				if($rs->RecordCount() > 0){
					$ca = 0;
					while(!$rs->EOF){
						
						$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
						
						for($b=0;$b<count($objetos[$tipoObj]['fichas'][$id_ficha]['campos']);$b++){
	
							$this->elementos[$ca]["campo_" . $b] = $arrDatos[$b];
							
						}
					
					$ca++;
					$rs->MoveNext();
					}
					
					if($this->registro_total == 0){
						$this->registro_total = count($this->elementos);
					}
					$this->RecordCount = count($this->elementos);
				} /// fin si hay datos
				
				
				
			}
		
		}
		$rs->Close();
		} /// fin si id_prod > 0
		
	} // fin funcion
	
} /// fin clase fichas

?>
