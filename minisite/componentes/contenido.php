<?php
class contenido
{
	
	var $RecordCount = 0;
	
	function contenido($id_cat = 0)
	{
		global $conn, $contenidos, $modulos;//, $id_cat;
		
		$id_traduccion = $_SESSION['sess_id_traduccion'];
		$funciones = new funciones();
		
			if($id_cat == 0){

				$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido_traduccion.id_idioma = $id_traduccion AND " . preDB . "contenido.indice = 0 AND " . preDB . "contenido.id_tipo = 0 AND " . preDB . "contenido_traduccion.id_ficha = 0 AND " . preDB . "contenido.activa = 1 ORDER BY " . preDB . "contenido.ord, " . preDB . "contenido.id_contenido");


				$this->RecordCount = $rs->RecordCount();
				if($rs->RecordCount() > 0){
				
					$this->id_tipo = $rs->fields['id_tipo'];
					$this->id_grupo = $rs->fields['id_grupo'];
					$id_contenido = $modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos'];
					$id_cat = $_SESSION['sess_id_cat'] = $rs->fields['id_contenido'];
					$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
					
					for($i = 0; $i < count($contenidos[$id_contenido]['fichas'][0]['campos']); $i++){
						
						$dato = (isset($arrDatos[$i])) ? $arrDatos[$i] : "";
						$formato = $contenidos[$id_contenido]['fichas'][$rs->fields['id_ficha']]['campos'][$i]['tipo'];
						
						$nombreCampo = "campo_0_" . $i;
						$this->$nombreCampo = $funciones->formatearDatoLectura($dato, $formato);
						
					}
				}
				$rs->Close();
				
			}else{ //// si id_cat > 0
				
				$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE id_contenido = ".$id_cat);
				$sqlMultiple = "";
				if($rs->RecordCount() > 0){
				
				$this->id_tipo = $rs->fields['id_tipo'];
				$this->id_grupo = $rs->fields['id_grupo'];
				$id_contenido = $_SESSION['sess_idContenidos'] = $modulos['CONTENIDO']['grupo'][$rs->fields['id_tipo']]['contenidos'];
				for($i = 0; $i < count($contenidos[$id_contenido]['fichas']); $i++){
					// excluir las fichas tipo 1 y 2 porque son multiples
					if($contenidos[$id_contenido]['fichas'][$i]['multiple'] == 1 || $contenidos[$id_contenido]['fichas'][$i]['multiple'] == 2){
						$sqlMultiple .= " AND " . preDB . "contenido_traduccion.id_ficha <> " . $i;
					}else{ /// generar campos vacios para las fichas tipo 0
				
						for($j = 0; $j < count($contenidos[$id_contenido]['fichas'][$i]['campos']); $j++){
							$nombreCampo = "campo_" . $i . "_" . $j;
							$this->$nombreCampo = "";
						}
				
					}
			
				}
				}
				$rs->Close();
				//$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = ".$id_cat . $sqlMultiple." AND " . preDB . "contenido_traduccion.id_idioma = ".$id_traduccion." AND " . preDB . "contenido.activa = 1 ORDER BY " . preDB . "contenido.ord, " . preDB . "contenido.id_contenido");
				$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = ".$id_cat . $sqlMultiple." AND " . preDB . "contenido_traduccion.id_idioma = ".$id_traduccion." ORDER BY " . preDB . "contenido.ord, " . preDB . "contenido.id_contenido");
				$this->RecordCount = $rs->RecordCount();
				if($rs->RecordCount() > 0){
				while(!$rs->EOF){
					
					$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
					while(list($ia,$v)=each($arrDatos)){
						///////////////////////////////////////////////////////////////////////////////
						if(isset($contenidos[$id_contenido]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'])){
							$dato = $arrDatos[$ia];
							$formato = $contenidos[$id_contenido]['fichas'][$rs->fields['id_ficha']]['campos'][$ia]['tipo'];
				
							$nombreCampo = "campo_" . $rs->fields['id_ficha'] . "_" . $ia;
							$this->$nombreCampo = $funciones->formatearDatoLectura($dato, $formato);
						}
						///////////////////////////////////////////////////////////////////////////////
					}
					
				$rs->MoveNext();
				}///fin while
				}
				$rs->Close();
			} /// fin si id_cat > 0
			
	} /// fin funcion contenido
	
} /// fin clase








////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////
/*//////////////////////////////////////////////////////////////////////////

	Devuelve un array con los elementos/items
	de la ficha idicada en el parametro $id_ficha de la categoria $id_cat

	$fichas->RecordCount
	$fichas->elementos[n][campo_n]


IMPLEMENTACION
$fichas = new fichasCat($id_cat,2);
if($fichas->RecordCount > 0){
	echo $fichas->RecordCount . "<br>";
	while(list($clave, $fields) = each($fichas->elementos)){
		echo $fields["campo_0"] . "<br>";
		echo $fields["campo_1"] . "<br><br>";
	}
}
//////////////////////////////////////////////////////////////////////////*/
class fichasCat
{
	
	var $RecordCount = 0;
	
	var $registro_total = 0; // cantidad sin paginar
	var $registro = 0; // id registro desde
	var $registro_al = 0; // id registro hasta
	
	var $mover_primero = 0;
	var $mover_anterior = 0;
	var $mover_siguiente = 0;
    var $mover_ultimo = 0;
	
	function fichasCat($id_cat = 0, $id_ficha = 1, $paginado = 0)
	{
		global $conn, $contenidos, $modulos;

		if(!empty($id_cat)){
		
		$id_traduccion = $_SESSION['sess_id_traduccion'];
			$funciones = new funciones();
			
			$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido WHERE id_contenido = " . $id_cat);
			$tipoCat = $rs->fields['id_tipo'];
			$rs->Close();
			$id_contenido = $modulos['CONTENIDO']['grupo'][$tipoCat]['contenidos'];
			$tipoFicha = (isset($contenidos[$id_contenido]['fichas'][$id_ficha]['multiple'])) ? $contenidos[$id_contenido]['fichas'][$id_ficha]['multiple'] : "";


		////// paginado /////////////////////////////////////////////////////////////////
		/////////////////////////////////////////////////////////////////////////////////
		if(!empty($paginado)){
			/////// mover
            if (empty($_SESSION['sess_mover_ficha_' . $id_cat . "_" . $id_ficha])){
                $_SESSION['sess_mover_ficha_' . $id_cat . "_" . $id_ficha] = 0;
            }
            if (isset($_GET['mover']) AND $_SESSION['sess_mover_ficha_' . $id_cat . "_" . $id_ficha] != $_GET['mover']){
               $_SESSION['sess_mover_ficha_' . $id_cat . "_" . $id_ficha] = $_GET['mover'];
            }
            ///////////// fin mover
			
			if($tipoFicha == 0 || $tipoFicha == 2){
				$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . $id_cat . " AND " . preDB . "contenido_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "contenido_traduccion.id_idioma = " . $id_traduccion);
			}else{
				$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_asignacion," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_asignacion.id_contenido AND " . preDB . "contenido_asignacion.id_multiple = " . preDB . "contenido_traduccion.id_multiple AND " . preDB . "contenido.id_contenido = " . $id_cat . " AND " . preDB . "contenido_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "contenido_traduccion.id_idioma = " . $id_traduccion);
			}
			$this->registro_total = $rs->RecordCount();
			$start_pag = $paginado * $_SESSION['sess_mover_ficha_' . $id_cat . "_" . $id_ficha];
			
			if($start_pag > $this->registro_total){
				if((ceil($this->registro_total/$paginado)-1) > 0){
					$start_pag = $paginado * (ceil($this->registro_total/$paginado)-1);
					$_SESSION['sess_mover_ficha_' . $id_cat . "_" . $id_ficha] = ceil($this->registro_total/$paginado)-1;
				}else{
					$start_pag = 0;
					$_SESSION['sess_mover_ficha_' . $id_cat . "_" . $id_ficha] = 0;
				}
			//} elseif ($start_pag < 0 || $start_pag <= $this->registro_total){
			} elseif ($start_pag < 0){
				$start_pag = 0;
				$_SESSION['sess_mover_ficha_' . $id_cat . "_" . $id_ficha] = 0;
			}
			
            $this->registro = $start_pag + 1;
            $this->registro_al = min($start_pag + $paginado, $this->registro_total);

            $this->mover_primero = 0;
            $this->mover_anterior = $_SESSION['sess_mover_ficha_' . $id_cat . "_" . $id_ficha] >= 1 ? $_SESSION['sess_mover_ficha_' . $id_cat . "_" . $id_ficha] - 1 : 0;
            $this->mover_siguiente = ($_SESSION['sess_mover_ficha_' . $id_cat . "_" . $id_ficha] + 1) <= (ceil($this->registro_total/$paginado)-1) ? $_SESSION['sess_mover_ficha_' . $id_cat . "_" . $id_ficha] + 1 : ceil($this->registro_total/$paginado)-1;
            $this->mover_ultimo = ceil($this->registro_total/$paginado)-1;
			
			$LIMIT_QUERY = " LIMIT $start_pag, $paginado";
			
		}else{ //// si paginado vacio o igual a cero
			
			$LIMIT_QUERY = "";
			
		}
		$rs->Close();
		////// fin paginado /////////////////////////////////////////////////////////////
		/////////////////////////////////////////////////////////////////////////////////
			if($tipoFicha == 0 || $tipoFicha == 2){
				$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_traduccion.id_contenido AND " . preDB . "contenido.id_contenido = " . $id_cat . " AND " . preDB . "contenido_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "contenido_traduccion.id_idioma = " . $id_traduccion . $LIMIT_QUERY);
			}else{
				$rs = $conn->Execute("SELECT * FROM " . preDB . "contenido," . preDB . "contenido_asignacion," . preDB . "contenido_traduccion WHERE " . preDB . "contenido.id_contenido = " . preDB . "contenido_asignacion.id_contenido AND " . preDB . "contenido_asignacion.id_multiple = " . preDB . "contenido_traduccion.id_multiple AND " . preDB . "contenido.id_contenido = " . $id_cat . " AND " . preDB . "contenido_traduccion.id_ficha = " . $id_ficha . " AND " . preDB . "contenido_traduccion.id_idioma = " . $id_traduccion . $LIMIT_QUERY);
			}
			if($rs->RecordCount() > 0){
				$ca = 0;
				while(!$rs->EOF){
					
					$arrDatos = split("\[_VSD_\]",$rs->fields['dato']);

					for($b=0;$b<count($contenidos[$id_contenido]['fichas'][$id_ficha]['campos']);$b++){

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
			$rs->Close();
		} /// fin si id_cat > 0
		
	} // fin funcion
	
} /// fin clase fichasCat
?>