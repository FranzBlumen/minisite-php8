<?
/*
$id_grupo					= 	id de grupo de categorias
$idioma						=	id de idioma en session

$param['div']				=	caracter bullet de subcategorias
$param['nombreCombo']		=	nombre para tag SELECT
$param['nuevaCat']			=	1, 0. Control para no quitar item de id_cat = cat actual
$param['objeto']			=	1, 0. Control para no quitar item de id_cat = cat actual y quitar RAIZ
$param['tipoObj']			=	si $param['objeto'] = 1 envia el tipo de objeto
$activa						=	si es administrador pasar ""
$param['esObjetoTipo']		=	se genera dentro de esta funcion, guarda el tipo de hoja de contenido actual para no mostrar tipos de contenido que no corresponden si se trata de mover objetos.
*/

function categorias_menu_combo($id_grupo = 0, $idioma = 1, $param = NULL, $activa = "-1", $disabled = "")
{ 
		global $conn,$modulos;
		
		if($activa === "-1"){
			$activa = "AND activa = 1";
		}
		
		$categorias = new categorias;
		
		if(isset($param['id_cat'])){
			$id_cat = (int) $param['id_cat'];
		//}else if(isset($_SESSION[$_SESSION['sess_idioma'] . '_id_cat_' . $id_grupo])){
			//$id_cat = (int) $_SESSION[$_SESSION['sess_idioma'] . '_id_cat_' . $id_grupo];
		}else if(isset($_SESSION['sess_id_cat_BO'])){
			$id_cat = (int) $_SESSION['sess_id_cat_BO'];
		
		}else{
			$id_cat = 0;
		}
		if(isset($param['indice'])){
			$indice = $param['indice'];
		}else{
			$indice = $id_cat;
		}
		
		$cat = $categorias->cat($id_grupo, 0, $idioma, $activa, 0, $param);		
		if($cat->RecordCount() > 0){ //// si hay categorias
?>		
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><?
	if(isset($param['nombreCombo'])){
		$nombreCombo = $param['nombreCombo'];
	}else{
		$nombreCombo = "indice";
	}
	$onChange = "";
	if(!empty($param['id_cat'])){
		$onChange = "onChange=\"Javascript: ficha_0.campo_".$nombreCombo.".value=this.value\"";
	}
	?><select name="<? echo $nombreCombo ?>" class="box" id="<? echo $nombreCombo ?>" <? echo $disabled; ?> <? echo $onChange ?>>
	<?
	if(!empty($param['ubicacion'])){//es desde ubicacion
	
	
	?><option value="0" class="accion" SELECTED><? echo $param["nombreModulo"] ?></option>
	<option value="0" class="accion">-------------------------------------------------------</option>
	<? 
	
	
	}else if(empty($param['objeto'])){ /// si no es objeto
	?><option value="0" <? 
	if((isset($_POST[$nombreCombo]) && $_POST[$nombreCombo] == 0) || !empty($param['ubicacion'])){
			echo "SELECTED";
	}else{
		if($indice == 0 && empty($param['nuevaCat'])){
			echo "SELECTED";
		}else if(isset($param['nuevaCat']) && $param['nuevaCat'] && $id_cat == 0){
			echo "SELECTED";
		}
	} 
	?>
	><? echo tex_raiz ?></option>
	<? 
	} /// fin si no es objeto
	while(!$cat->EOF){ 
	
	$tipo = $cat->fields['id_tipo'];
	$permiteSubCat = !empty($modulos['CONTENIDO']['grupo'][$tipo]['crearCategorias'])?true:false;
	//if(($cat->fields['id_contenido'] != $id_cat && empty($param['nuevaCat']) && empty($param['objeto'])) || (!empty($param['nuevaCat']) && $permiteSubCat && empty($param['objeto'])) || (!empty($param['objeto']) && !empty($modulos['CONTENIDO']['grupo'][$tipo]['objetos'][$param['tipoObj']]))){
	if((!empty($param['nuevaCat']) && $permiteSubCat && empty($param['objeto'])) || ($cat->fields['id_contenido'] != $id_cat && empty($param['nuevaCat']) && empty($param['objeto']) && $permiteSubCat) || (!empty($param['objeto']) && !empty($modulos['CONTENIDO']['grupo'][$tipo]['objetos'][$param['tipoObj']]))){
	?>
		<option value="<? echo $cat->fields['id_contenido'] ?>" 
		<? 
		if(empty($param['ubicacion'])){
		
		if (isset($_POST[$nombreCombo])) {
			if($_POST[$nombreCombo] == $cat->fields['id_contenido']){
				echo "SELECTED";
			}
		}else{
			if($indice == $cat->fields['id_contenido'] && empty($param['nuevaCat']) && empty($param['objeto'])){
				echo "SELECTED";
			}else if(((isset($param['nuevaCat']) && $param['nuevaCat']) || (isset($param['objeto']) && $param['objeto'])) && $id_cat == $cat->fields['id_contenido']){
				echo "SELECTED";
			}
		}
		
		}
		$arrDatos = split("\[_VSD_\]",$cat->fields['dato']);
		if(strlen($arrDatos[0]) > 35){
			$opcionRecortada = substr ($arrDatos[0], 0, 35) . "...";
		}else{
			$opcionRecortada = $arrDatos[0];
		}
		?>
		><? echo $opcionRecortada ?></option>
	<? 
		echo $categorias->combo_subcat_indice($cat->fields['id_contenido'], $indice, $id_cat, $param, $activa);
		$div = "";
		
	}
	
	
	$cat->MoveNext();
	} //// fin while
	?>
	</select>
	<?
	if($disabled == "disabled"){ 
		if(isset($param['nuevaCat']) && $param['nuevaCat']){
			$idSelected = $id_cat;
		}else{
			$idSelected = $indice;
		}
		echo "<input name=\"$nombreCombo\" type=\"hidden\" id=\"$nombreCombo\" value=\"$idSelected\">";
	}
	?>
	</td>
  </tr>
</table>
<?		
	}else{ //// fin si hay categorias
		if(empty($param['ubicacion'])){
			echo "<strong>" . tex_raiz . "</strong>";
	    	echo "<input name=\"indice\" type=\"hidden\" id=\"indice\" value=\"0\">";
		}
	}
	
	
} /// fin funcion combo
?>
