<?php
class categorias extends funciones
{
	var $level = 0;
	var $num_cat = 0;
	var $idPrimerNivel = 0;
	var $idSegundoNivel = 0;
	var $cantidadNiveles = 1;
	var $primerIdContenido = 0;
		
	var $registro_total = 0; // cantidad sin paginar
	var $registro = 0; // id registro desde
	var $registro_al = 0; // id registro hasta
	
	var $mover_primero = 0;
	var $mover_anterior = 0;
	var $mover_siguiente = 0;
    var $mover_ultimo = 0;
	
	function categorias($id_grupo = 0, $idioma = 1, $activa = "-1")
	{
		global $conn;
		
			if($activa === "-1"){
				$activa = "AND activa = 1";
			}
			//$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido, " . preDB . "contenido_asignacion, " . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_asignacion.id_contenido AND " . preDB . "contenido_asignacion.id_traduccion = " . preDB . "contenido_traduccion.id_traduccion AND " . preDB . "contenido_traduccion.id_idioma = $idioma AND " . preDB . "contenido.id_grupo = $id_grupo AND " . preDB . "contenido.indice = 0 $activa ORDER BY " . preDB . "contenido.ord");
			//$this->primerIdContenido = $rs->fields['id_contenido'];
			//$rs->Close();
			/*if(empty($_SESSION['sess_id_cat']) || $_SESSION['sess_id_cat'] == 0){
				$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido_traduccion.id_idioma = $idioma AND " . preDB . "contenido_traduccion.id_ficha = 0 AND " . preDB . "contenido.indice = 0 AND " . preDB . "contenido.activa = 1 ORDER BY " . preDB . "contenido.ord, " . preDB . "contenido.id_contenido");
				$id_cat = $_SESSION['sess_id_cat'] = $rs->fields['id_contenido'];
				$rs->Close();
			}*/
		
	}
	
	function cat($id_grupo = 0, $level = 0, $idioma = 1, $activa = "-", $paginado = 0, $param = NULL)
	{
		global $conn;
		
		if($activa === "-1"){
			$activa = "AND activa = 1";
		}
		
		$this->level = $level;
			
		////// paginado /////////////////////////////////////////////////////////////////
		/////////////////////////////////////////////////////////////////////////////////
		if(!empty($paginado)){
			/////// mover
            if (empty($_SESSION['sess_mover_cat_' . $id_grupo . "_" . $idioma])){
                $_SESSION['sess_mover_cat_' . $id_grupo . "_" . $idioma] = 0;
            }
            if (isset($_GET['movercat']) AND $_SESSION['sess_mover_cat_' . $id_grupo . "_" . $idioma] != $_GET['movercat']){
               $_SESSION['sess_mover_cat_' . $id_grupo . "_" . $idioma] = $_GET['movercat'];
            }
            ///////////// fin mover
			$start_pag = $paginado * $_SESSION['sess_mover_cat_' . $id_grupo . "_" . $idioma];

			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido_traduccion.id_idioma = $idioma AND " . preDB . "contenido_traduccion.id_ficha = 0 AND " . preDB . "contenido.id_grupo = " . $id_grupo . " AND " . preDB . "contenido.indice = $level $activa GROUP BY " . preDB . "contenido.id_contenido ORDER BY " . preDB . "contenido.ord");
			$this->registro_total = $rs->RecordCount();
			$rs->Close();
			
            $this->registro = $start_pag + 1;
            $this->registro_al = min($start_pag + $paginado, $this->registro_total);

            $this->mover_primero = 0;
            $this->mover_anterior = $_SESSION['sess_mover_cat_' . $id_grupo . "_" . $idioma] >= 1 ? $_SESSION['sess_mover_cat_' . $id_grupo . "_" . $idioma] - 1 : 0;
            $this->mover_siguiente = ($_SESSION['sess_mover_cat_' . $id_grupo . "_" . $idioma] + 1) <= (ceil($this->registro_total/$paginado)-1) ? $_SESSION['sess_mover_cat_' . $id_grupo . "_" . $idioma] + 1 : ceil($this->registro_total/$paginado)-1;
            $this->mover_ultimo = ceil($this->registro_total/$paginado)-1;
			
			$LIMIT_QUERY = " LIMIT $start_pag, $paginado";
			
		}else{ //// si paginado vacio o igual a cero
			
			$LIMIT_QUERY = "";
			
		}
		////// fin paginado /////////////////////////////////////////////////////////////
		/////////////////////////////////////////////////////////////////////////////////
		
			if(!empty($param['ubicacion'])){
				$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido_traduccion.id_idioma = $idioma AND " . preDB . "contenido_traduccion.id_ficha = 0 AND " . preDB . "contenido.id_tipo = " . $id_grupo . " AND " . preDB . "contenido.indice = $level $activa ORDER BY " . preDB . "contenido.ord" . $LIMIT_QUERY);
			}else{
				$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido_traduccion.id_idioma = $idioma AND " . preDB . "contenido_traduccion.id_ficha = 0 AND " . preDB . "contenido.id_grupo = " . $id_grupo . " AND " . preDB . "contenido.indice = $level $activa ORDER BY " . preDB . "contenido.ord" . $LIMIT_QUERY);
			}
			$this->num_cat = $rs->RecordCount();
			
			return $rs;
			$rs->Close();
		
	} // fin cat
	
	//////// determina el id de la cat de primer nivel
	//////// para la categoria dada; si es 0 comienza desde nivel 0
	function primer_nivel($id_cat = 0)
	{
		global $conn;
			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE id_contenido = $id_cat ORDER BY ord");
			if($rs->RecordCount() > 0){
			if ($rs->fields['indice'] == 0){
				$this->idPrimerNivel = $rs->fields['id_contenido'];
			}else{
				$this->idSegundoNivel = $rs->fields['id_contenido'];
				$this->cantidadNiveles++;
				$this->primer_nivel($rs->fields['indice']);
			}
			}
			$rs->Close();
	} /// fin primer_nivel
	
	///// funcion consulta recursiva de subcategorias
	function sublevel($id_sub = 0, $activa = "-1", $i = 0, $arr_cat="")
	{
		global $conn;
		
		if($activa === "-1"){
			$activa = "AND activa = 1";
		}
		$sublevel = array();
		$idioma = (!empty($_SESSION['sess_idioma'])) ? $_SESSION['sess_idioma'] : $_SESSION['sess_id_traduccion'];
		if ($id_sub >= 0 AND isset($id_sub) AND !empty($id_sub)){
		
				$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = $id_sub AND " . preDB . "contenido_traduccion.id_idioma = $idioma AND " . preDB . "contenido_traduccion.id_ficha = 0 $activa ORDER BY " . preDB . "contenido.ord");
					
					if ($rs->RecordCount() > 0){
						if ($rs->fields['indice'] == $this->level){
							$sublevel[0] = $rs->fields['id_contenido'];
							if($arr_cat != ""){
								$sublevel[1] = $arr_cat;
							}
							return $sublevel;
						}else{
							$cat_siguiente = $this->ultima_cat($rs->fields['id_contenido'], $rs->fields['indice'], $activa);							
							if ($cat_siguiente == $rs->fields['id_contenido']){
							$arr_cat[$i][0] = $rs->fields['id_contenido'];
							$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
							$arr_cat[$i][1] = $arrDatos[0];
							$arr_cat[$i][2] = $rs->fields['id_tipo'];
							++$i;
							}							
						}
						$id_sublevel = $rs->fields['indice'];
						$rs->Close();		
						$sublevel = $this->sublevel($id_sublevel, $activa, $i, $arr_cat);
					}else{
						$arr_cat = array();
						$sublevel[0] = 0;
						$sublevel[1] = array();
					}
					$rs->Close();
					
			return $sublevel;
		
		}else{
			return 0;
		}
		
	} //// fin function sublevel
	
	
	//////// averigua si es la ultima categoria de la rama
	function ultima_cat($id_sub_ult, $id_cat = 0, $activa = "-1")
	{		
		global $conn;		
		if($activa === "-1"){
			$activa = "AND activa = 1";
		}
			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE indice = $id_sub_ult $activa ORDER BY ord");
				if ($rs->RecordCount() > 0){
					$rs->Close();
					return $id_sub_ult;
				}else{
					$rs->Close();
					$rs1 = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE id_contenido = $id_sub_ult $activa ORDER BY ord");
					if($rs1->fields['indice'] != $this->level){
						return $rs1->fields['indice'];
					}else{
						return $id_cat;
					}
					$rs1->Close();
				}
				$rs->Close();
			//$cat_ultima_cat->close();
	} /// fin ultima cat
	
	
	//////// subcategorias de la categoria
	function sub_cat($id_cat, $activa = "-1")
	{
		global $conn;
		
		if($activa === "-1"){
			$activa = "AND activa = 1";
		}
		$idioma = (!empty($_SESSION['sess_idioma'])) ? $_SESSION['sess_idioma'] : $_SESSION['sess_id_traduccion'];
			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.indice = $id_cat AND " . preDB . "contenido_traduccion.id_idioma = $idioma AND " . preDB . "contenido_traduccion.id_ficha = 0 $activa ORDER BY " . preDB . "contenido.ord");
			return $rs;
			$rs->Close();
	} /// fin sub_cat
	
	
	/////////// determina el nivel actual segun id_cat
	/////////// devuelve 1: primer nivel, 2: segundo, ...
	function nivel_actual($id_cat, $c = 2){

		global $conn;
			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE id_contenido = $id_cat");
			if($rs->fields['indice'] == 0){
				return $c;
			}else{
				$c++;
				$id_catc = $rs->fields['indice'];
			}
			$c = $this->nivel_actual($id_catc, $c);
			$rs->Close();
		return $c;
		
	}/// fin nivel_actual
	
	
	/////////// devuelve un array con los nombres y links de
	/////////// categorias que forman el path a la categoria actual
	function menu_path($id_cat, $c = 0, $arr = array()){

		global $conn;
			
			$id_traduccion = (!empty($_SESSION['sess_id_traduccion'])) ? $_SESSION['sess_id_traduccion'] : 1;
			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = ".$id_cat . "  AND " . preDB . "contenido_traduccion.id_ficha = 0 AND " . preDB . "contenido_traduccion.id_idioma = ".$id_traduccion);
			
			$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
			$arr[$c]['nombre'] = $arrDatos[0];
			$arr[$c]['id_contenido'] = $rs->fields['id_contenido'];
			$arr[$c]['id_tipo'] = $rs->fields['id_tipo'];
				
			if($rs->fields['indice'] == 0){
				return $arr;
			}else{
				$c++;
				$id_catc = $rs->fields['indice'];
			}
			$arr = $this->menu_path($id_catc, $c, $arr);
			$rs->Close();
		return $arr;
		
	}/// fin nivel_actual
	
	/// subcategorias para el menu combo ///////////////////
	function combo_subcat_indice($id_cat_combo, $indice, $id_cat, $param, $activa = "-1", $div = ""){
	
		global $conn, $modulos;
		
		if($activa === "-1"){
			$activa = "AND activa = 1";
		}
		
		$option = "";
		$idioma = $_SESSION['sess_idioma'];
			
			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.indice = $id_cat_combo AND " . preDB . "contenido_traduccion.id_idioma = $idioma AND " . preDB . "contenido_traduccion.id_ficha = 0 $activa ORDER BY " . preDB . "contenido.ord");
			if($rs->RecordCount() > 0){
				while(!$rs->EOF){
				
				$tipo = $rs->fields['id_tipo'];
				$permiteSubCat = !empty($modulos['CONTENIDO']['grupo'][$tipo]['crearCategorias'])?true:false;
				
				//if(($rs->fields['id_contenido'] != $id_cat && empty($param['objeto'])) || (isset($param['nuevaCat']) && $param['nuevaCat'] && empty($param['objeto'])) || (!empty($param['objeto']) && !empty($modulos['CONTENIDO']['grupo'][$tipo]['objetos'][$param['tipoObj']]))){ // si no es cat actual
				if((!empty($param['nuevaCat']) && $permiteSubCat && empty($param['objeto'])) || ($rs->fields['id_contenido'] != $id_cat && empty($param['nuevaCat']) && empty($param['objeto']) && $permiteSubCat) || (!empty($param['relacionado'])) || (!empty($param['objeto']) && !empty($modulos['CONTENIDO']['grupo'][$tipo]['objetos'][$param['tipoObj']]))){
				
					$div .= "&nbsp;&nbsp;|";
					$option .= "<option value=" . $rs->fields['id_contenido'];
					
					if(empty($param['ubicacion'])){
					if(isset($param["nombreCombo"]) && !empty($_POST[$param["nombreCombo"]])){
						if($_POST[$param["nombreCombo"]] == $rs->fields['id_contenido']){
							$option .= " SELECTED";
						}
					}else if(isset($_POST['indice'])){
						if($_POST['indice'] == $rs->fields['id_contenido']){
							$option .= " SELECTED";
						}
					}else{
						if($indice == $rs->fields['id_contenido'] && empty($param['nuevaCat']) && empty($param['objeto']) && empty($param['relacionado'])){
							$option .= " SELECTED";
						}else if(empty($param['relacionado']) && ((isset($param['nuevaCat']) && $param['nuevaCat']) || (isset($param['objeto']) && $param['objeto'])) && $id_cat == $rs->fields['id_contenido']){
							$option .= " SELECTED";
						}
					}
					
					}
					$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
					$option .= ">" . $div . $param['div'] . " " . $arrDatos[0] . "</option>";
					
					//$option .= $this->combo_subcat_indice($rs->fields['id_contenido'], $indice, $id_cat, $param, $activa, $esObjeto, $div);
					$option .= $this->combo_subcat_indice($rs->fields['id_contenido'], $indice, $id_cat, $param, $activa, $div);
					$div = substr_replace ($div, '', 0, 13);
						
				} // fin si no es cat actual
				$rs->MoveNext();
				}
			} /// fin si hay resultados
		$rs->Close();
	return $option;
	
	} ///// fin funcion combo_subcat
	
	
	
	// genera el path de id_contenido desde id_cat de primer nivel hasta id_cat actual
	function arbol($id_cat, $arr = array()){

		global $conn;
			
			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE " . preDB . "contenido.id_contenido = ".$id_cat);
			
			array_unshift($arr, $rs->fields['id_contenido']);
			
			if($rs->fields['indice'] == 0){
				return $arr;
			}else{
				$id_catc = $rs->fields['indice'];
			}
			$arr = $this->arbol($id_catc, $arr);
		$rs->Close();
		
		return $arr;
		
	}/// fin arbol
	
	
	
}





////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////
/*//////////////////////////////////////////////////////////////////////////

	Devuelve un array con las categorias $idContenidos pertenecientes a $id_cat 
	Si esta definido $param['idCampoOferta'] devuelve un array con las categorias $idContenidos
	cuyo campo 'idCampoOferta' = 'compCampoOferta' o sea un campo marcado como oferta
	
	$catListado->RecordCount
	$catListado->elementos[n][id_contenido]


IMPLEMENTACION
$param['paginado'] = 4;				limitar los resultados a 4
$param['nombreCampoOrden'] = 'ord'; campo en tabla contenido por el cual ordenar
$param['idCampoOrden'] = 1; 		ordenar por el campo 1 de la ficha 0
$param['tipoCampoOrden'] = 'DESC';	ordenar descendentemente
$param['idCampoOferta'] = 5; 		mostrar si el campo 5 = "0" (compCampoOferta)
$param['compCampoOferta'] = "0";    comparacion anterior

$catListado= new categorias_listado($id_cat,0);
if($catListado->RecordCount > 0){
	echo $catListado->RecordCount . "<br>";
	while(list($clave, $fields) = each($catListado->elementos)){
		echo $fields["id_contenido"] . "<br>";
	}
}
//////////////////////////////////////////////////////////////////////////*/
class categorias_listado
{

	var $RecordCount = 0;
	
	var $registro_total = 0; // cantidad sin paginar
	var $registro = 0; // id registro desde
	var $registro_al = 0; // id registro hasta
	
	var $mover_primero = 0;
	var $mover_anterior = 0;
	var $mover_siguiente = 0;
    var $mover_ultimo = 0;
	
	var $categorias = array();
	var $elementos = array();
	
	function busqueda_enSub($id_catSub=0, $busquedaSub="", $or = " || "){
		global $conn;
		
		$rsCat = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE indice = " . $id_catSub . " AND activa = 1 ORDER BY ord");
		if($rsCat->RecordCount() > 0){
		while(!$rsCat->EOF){

			$busquedaSub .= $or . preDB . "contenido.indice = " . $rsCat->fields['id_contenido'];
			$or = " || ";
			$id_catSub = $rsCat->fields['id_contenido'];
			$busquedaSub = $this->busqueda_enSub($id_catSub, $busquedaSub);
			
			$rsCat->MoveNext();
		}
		}
		$rsCat->Close();
		return $busquedaSub;
		
	}
	
	
	function categorias_listado($id_cat = 0, $idContenidos = 0, $param = array())
	{
		global $conn, $contenidos;

		$id_traduccion = $_SESSION['sess_id_traduccion'];
		
		if(!empty($param['nombreCampoOrden'])){
			$queryOrden = preDB . "contenido." . $param['nombreCampoOrden'] . " " . $param['tipoCampoOrden'];
		}else{
			$queryOrden = preDB . "contenido.ord ASC";
		}
		
		$arrayOrigen = $temp_arrOrigen = $arrayOrigenOrdenado = array();
		
		if(empty($id_cat)){
			
			$QUERYSub = "SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido_traduccion.id_ficha = 0 AND " . preDB . "contenido_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "contenido.id_tipo = ".$idContenidos." AND " . preDB . "contenido.indice = 0 AND " . preDB . "contenido.activa = 1 ORDER BY " . $queryOrden;
			
		}else if(!empty($id_cat)){
		
			$QUERYSub = "SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido_traduccion.id_ficha = 0 AND " . preDB . "contenido_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "contenido.id_tipo = ".$idContenidos." AND " . preDB . "contenido.indice = ".$id_cat." AND " . preDB . "contenido.activa = 1 GROUP BY " . preDB . "contenido.id_contenido ORDER BY " . $queryOrden;
		
		} // fin si id_cat no vacio
		if(!empty($param['categoriasEnSubCategorias'])){
			
			$busquedaSub = preDB . "contenido.indice = ".$id_cat;
			$busquedaSub = $this->busqueda_enSub($id_cat, $busquedaSub, " || ");
			if($busquedaSub != ""){
				$busquedaSub = " AND (" . $busquedaSub . ")";
				$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido_traduccion.id_ficha = 0 AND " . preDB . "contenido_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "contenido.id_tipo = ".$idContenidos." AND " . preDB . "contenido.activa = 1 " . $busquedaSub . " GROUP BY " . preDB . "contenido.id_contenido ORDER BY " . $queryOrden);
				$QUERYSub = "SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido_traduccion.id_ficha = 0 AND " . preDB . "contenido_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "contenido.id_tipo = ".$idContenidos." AND " . preDB . "contenido.activa = 1 " . $busquedaSub . " GROUP BY " . preDB . "contenido.id_contenido ORDER BY " . $queryOrden;
			}
			
		}else{
			$rs = $conn->Execute($QUERYSub);
		}
		
		
		
		if($rs->RecordCount() > 0){  // si hay registros
			
			
			$funciones = new funciones;
			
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
						
						for($ia=0;$ia<count($contenidos[$idContenidos]['fichas'][$rs->fields['id_ficha']]['campos']);$ia++){
							if(isset($contenidos[$idContenidos]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'])){
								$dato = (isset($arrDatos[$ia])) ? $arrDatos[$ia] : "";
								$formato = $contenidos[$idContenidos]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'];
						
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
				
				
				$ca = 0;
				while(!$rs->EOF){
					
					$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
					$arrayOrigen[$ca]['id_contenido'] = $rs->fields['id_contenido'];
					
					if(isset($param['idCampoOrden'])){
						$arrayOrigen[$ca]['orden'] = $arrDatos[$param['idCampoOrden']];
					}
					
					for($ia=0;$ia<count($contenidos[$idContenidos]['fichas'][$rs->fields['id_ficha']]['campos']);$ia++){
						if(isset($contenidos[$idContenidos]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'])){
							$dato = (isset($arrDatos[$ia])) ? $arrDatos[$ia] : "";
							$formato = $contenidos[$idContenidos]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'];
					
							$nombreCampo = "campo_" . $rs->fields['id_ficha'] . "_" . $ia;
							$arrayOrigen[$ca][$nombreCampo] = $funciones->formatearDatoLectura($dato, $formato);;
						}
					}
					
					$ca++;
					
					$rs->MoveNext();
				} // fin while
				
				////////////// si hay que ordenar /////////////////////////////////////////
				///////////////////////////////////////////////////////////////////////////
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
							shuffle($temp_arrOrigen);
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

			echo "<pre>";
			print_r($temp_arrOrigen);
			echo "</pre>";

			$vuelta = 0;
			while (list ($i, $valor) = each ($temp_arrOrigen)) {
				if(!isset($param['paginado']) || empty($param['paginado']) || ($vuelta >= $start_pag && $vuelta < ($start_pag+$param['paginado']))){
					//echo "<br>" . $i . " - " . $valor;
					$this->elementos[$i]["id_contenido"] = $arrayOrigen[$i]["id_contenido"];
					$this->elementos[$i]["id_tipo"] = $idContenidos;
					
					for($ia=0;$ia<count($contenidos[$idContenidos]['fichas'][0]['campos']);$ia++){
						if(isset($contenidos[$idContenidos]['fichas'][0]['campos'][$ia]['tipo'])){
						
							$nombreCampo = "campo_0_" . $ia;
							$this->elementos[$i][$nombreCampo] = $arrayOrigen[$i][$nombreCampo];
							$this->categorias[$i]["id_categoria"] = (!empty($arrayOrigen[$i]['id_contenido'])) ? $arrayOrigen[$i]['id_contenido'] : 0;
						}
					}
					
				}
				$vuelta++;
			}

		}else{
			
			/*echo "<pre>";
			print_r($arrayOrigen);
			echo "</pre>";*/
			
			$vuelta = 0;
			while (list ($i, $valor) = each ($arrayOrigen)) {
				if(!isset($param['paginado']) || empty($param['paginado']) || ($vuelta >= $start_pag && $vuelta < ($start_pag+$param['paginado']))){
					//echo "<br>" . $i . " - " . $valor;
					$this->elementos[$i]["id_contenido"] = $arrayOrigen[$i]["id_contenido"];
					$this->elementos[$i]["id_tipo"] = $idContenidos;
					
					for($ia=0;$ia<count($contenidos[$idContenidos]['fichas'][0]['campos']);$ia++){
						if(isset($contenidos[$idContenidos]['fichas'][0]['campos'][$ia]['tipo'])){
						
							$nombreCampo = "campo_0_" . $ia;
							$this->elementos[$i][$nombreCampo] = $arrayOrigen[$i][$nombreCampo];
							$this->categorias[$i]["id_categoria"] = (!empty($arrayOrigen[$i]['id_contenido'])) ? $arrayOrigen[$i]['id_contenido'] : 0;
						}
					}
					
				}
				$vuelta++;
			}
			
		}
		
	
		
	} /// fin funcion 
	
	
	
	
	
	
} // fin clase categorias_listado







?>