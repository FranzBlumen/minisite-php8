<?
/*
$id_grupo					= 	id de grupo de categorias
$idioma						=	id de idioma en session

$param['div']				=	caracter bullet de subcategorias
$param['nombreCombo']		=	nombre para tag SELECT
$param['nombreModulo']		=	nombre para primer item del tag SELECT
$param['idCat']				=	id de categoria actual
$activa						=	si es administrador pasar ""
*/

function categorias_combo_relaciones($id_grupo = 0, $idioma = 1, $param, $activa = "-1")
{ 
		global $conn;
		
		if($activa === "-1"){
			$activa = "AND activa = 1";
		}
		
		$categorias = new categorias;
		
		$id_cat = (int) $param['idCat'];
		if(isset($param['indice'])){
			$indice = $param['indice'];
		}else{
			$indice = $id_cat;
		}
		
		$param['relacionado'] = 1;
		
		$cat = $categorias->cat($id_grupo, 0, $idioma, $activa);
		
		if($cat->RecordCount() > 0){ //// si hay categorias
		if($cat->RecordCount() == 1 && $cat->fields['id_contenido'] == $id_cat){
		}else{
?>		
<?
	if(isset($param['nombreCombo'])){
		$nombreCombo = $param['nombreCombo'];
	}else{
		$nombreCombo = "indice";
	}
	?><select name="<? echo $nombreCombo ?>" class="box" id="<? echo $nombreCombo ?>">
	<option value="0" <? 
	if(empty($_POST[$nombreCombo])){
		echo "SELECTED";
	}
	?> class="accion"><? echo $param["nombreModulo"] ?></option>
	<option value="0" class="accion">-------------------------------------------------------</option>
	<? 
	while(!$cat->EOF){ 
	?>
		<option value="<? echo $cat->fields['id_contenido'] ?>" 
		<? 
		if (isset($_POST[$nombreCombo])) {
			if($_POST[$nombreCombo] == $cat->fields['id_contenido']){
				echo "SELECTED";
			}
		}
		$arrDatos = split("\[_VSD_\]",$cat->fields['dato']);
		if(strlen($arrDatos[0]) > 40){
			$opcionRecortada = substr ($arrDatos[0], 0, 40) . "...";
		}else{
			$opcionRecortada = $arrDatos[0];
		}
		?>
		><? echo $opcionRecortada ?></option>
		<? 
		echo $categorias->combo_subcat_indice($cat->fields['id_contenido'], $indice, $id_cat, $param);
		$div = "";

	$cat->MoveNext();
	} //// fin while
	?>
	</select>
	<input name="bidireccional_<?php echo $nombreCombo ?>" type="checkbox" id="bidireccional_<?php echo $nombreCombo ?>" value="1" checked> 
              <label for="bidireccional_<?php echo $nombreCombo ?>"><?php echo tex_bidireccional ?></label>
<?		
	}
	}//// fin si hay categorias
	
} /// fin funcion combo
?>
