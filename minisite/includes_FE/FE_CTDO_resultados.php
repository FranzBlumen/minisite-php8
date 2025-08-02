<?php

function FE_resultados(){

	global $conn, $objetos, $contenidos, $modulos;
	
	$tipo = (!empty($_GET['tipo'])) ? $_GET['tipo'] : "gral";
	
	
	//////////////////////////////////////////////////////////////////////////////////
	//																				//
	//																				//
	//								GENERAL											//
	//																				//
	//																				//
	//////////////////////////////////////////////////////////////////////////////////
	
	
	
	
	if($tipo == "gral"){
		
	
	//////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////
	$param['paginado'] = 15;
	//////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////
	
	$id_cat = (!empty($_GET['id_cat'])) ? $_GET['id_cat'] . "&tipo=gral" : "0&tipo=gral";
	
	//$param = isset($param) ? $param : array();
	$param['buscador'] = isset($_SESSION['sess_paramBuscador']) ? $_SESSION['sess_paramBuscador'] : array();
	
	$objList = new buscador($param);

	if($objList->RecordCount > 0){ /// si hay contenido
		


	?><div id="objPaginadoStatus" class="etiquetas"><? if(!empty($param['paginado']) && $objList->registro_total > $param['paginado']){ ?>
	<? echo FE_tex_item ?> <strong><? echo $objList->registro ?></strong> <? echo FE_tex_al ?> 
    <strong><? echo $objList->registro_al ?></strong> <? echo FE_tex_de ?> <strong><? echo $objList->registro_total ?></strong>
	<? } ?></div><?php

	
	?><div id="objListado"><?php
		//print_r($objList->elementos);
		while(list($clave, $fields) = each($objList->elementos)){ // listado de objetos
		
			
			$tipo = $fields["tipo"];
			if($tipo == "obj"){
				$id_prod = $fields["id_contenido"];
			}else if($tipo == "cat"){
				$id_cat = $fields["id_contenido"];
			}
			include("../includes_FE/FE_CTDO_resultados_listado.php");
		
		} // fin listado de objetos
		
		?></div><?php
		
		
	  
   ?><? if(!empty($param['paginado']) && $objList->registro_total > $param['paginado']){ ?><div id="objPaginador"><? 
		if($objList->registro > 1){
		?><a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $objList->mover_primero ?>" title="<? echo FE_tex_primero ?>" class="enlaces_relacionados"><img src="../images/ico_principio.gif" alt="<? echo FE_tex_primero ?>"  border="0" /> &nbsp;<? echo FE_tex_primero ?></a>&nbsp;&nbsp;
	  <? 
		}
		if($objList->registro > 1){
		?>
    <a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $objList->mover_anterior ?>" title="<? echo FE_tex_anterior ?>" class="enlaces_relacionados"><img src="../images/ico_anterior.gif" alt="<? echo FE_tex_anterior ?>" width="14" height="14" border="0" />&nbsp;<? echo FE_tex_anterior ?></a>&nbsp;&nbsp;<? 
		}
		if($objList->registro_al < $objList->registro_total){
		?>&nbsp;&nbsp;<a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $objList->mover_siguiente ?>" title="<? echo FE_tex_siguiente ?>" class="enlaces_relacionados"><? echo FE_tex_siguiente ?>&nbsp;<img src="../images/ico_siguiente.gif" alt="<? echo FE_tex_siguiente ?>" width="14" height="14"  border="0" /></a><? 
		}
		if($objList->registro_al < $objList->registro_total){
		?>&nbsp;&nbsp;<a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $objList->mover_ultimo ?>" title="<? echo FE_tex_ultimo ?>" class="enlaces_relacionados"><? echo FE_tex_ultimo ?>&nbsp;<img src="../images/ico_ultimo.gif" alt="<? echo FE_tex_ultimo ?>" width="21" height="14" border="0" /></a><? 
		}
		?></div><? } ?><?php
		
		
		
		
	}else{ // si hay contenido
	
	?>
<table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="100" align="center" class="parrafo"><? echo FE_tex_no_resultados ?><br /><br /><?php
	
	if(!empty($param['buscador']['linkNoResult'])){
	
	?><a href="<?php echo $param['buscador']['linkNoResult']; ?>" class="idiomaActual"><?php echo FE_tex_busqueda_avanzada ?></a><?php
	
	}
	
	?></td>
  </tr>
  <tr>
    <td><? FE_buscador("avanzado"); ?></td>
  </tr>
</table>
<?php	
	
	} // si hay contenido
	
	
	
	
	
	
	
	
		
	//////////////////////////////////////////////////////////////////////////////////
	//																				//
	//																				//
	//								OBJETOS											//
	//																				//
	//																				//
	//////////////////////////////////////////////////////////////////////////////////
	
	
	
	
	
	
	
		
	}else if($tipo == "obj"){
	
	
	//////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////
	$param['paginado'] = 8;
	
	//$param['nombreCampoOrden'] = "ord"; // campo en tabla objetos por el cual ordenar
	//$param['idCampoOrden'] = 5; // id de campo en la ficha 0 por el cual ordenar
	//$param['tipoCampoOrden'] = "DESC"; // tipo de ordenamiento
	//////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////
	
	
	$id_cat = (!empty($_GET['id_cat'])) ? $_GET['id_cat'] . "&tipo=obj" : "0&tipo=obj";
	//$param = isset($param) ? $param : array();
	$param['buscador'] = isset($_SESSION['sess_paramBuscador']) ? $_SESSION['sess_paramBuscador'] : array();
	
	$objList = new objetos_buscador($param);
	
	if($objList->RecordCount > 0){ /// si hay contenido

	

?><div id="objPaginadoStatus" class="etiquetas"><? if(!empty($param['paginado']) && $objList->registro_total > $param['paginado']){ ?>
	<? echo FE_tex_item ?> <strong><? echo $objList->registro ?></strong> <? echo FE_tex_al ?> 
    <strong><? echo $objList->registro_al ?></strong> <? echo FE_tex_de ?> <strong><? echo $objList->registro_total ?></strong>
	<? } ?></div><?php

		
		?><div id="objListado"><?php
		
		while(list($clave, $fields) = each($objList->elementos)){ // listado de objetos
		
			$id_prod = $fields["id_contenido"];
			include("../includes_FE/FE_CTDO_resultados_listado.php"); //// plantilla de objeto
		
		} // fin listado de objetos
		
		?></div><?php
		
		
	  
   ?><? if(!empty($param['paginado']) && $objList->registro_total > $param['paginado']){ ?><div id="objPaginador"><? 
		if($objList->registro > 1){
		?><a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $objList->mover_primero ?>" title="<? echo FE_tex_primero ?>" class="enlaces_relacionados"><img src="../images/ico_principio.gif" alt="<? echo FE_tex_primero ?>"  border="0" /> &nbsp;<? echo FE_tex_primero ?></a>&nbsp;&nbsp;
	  <? 
		}
		if($objList->registro > 1){
		?>
    <a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $objList->mover_anterior ?>" title="<? echo FE_tex_anterior ?>" class="enlaces_relacionados"><img src="../images/ico_anterior.gif" alt="<? echo FE_tex_anterior ?>" width="14" height="14" border="0" />&nbsp;<? echo FE_tex_anterior ?></a>&nbsp;&nbsp;<? 
		}
		if($objList->registro_al < $objList->registro_total){
		?>&nbsp;&nbsp;<a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $objList->mover_siguiente ?>" title="<? echo FE_tex_siguiente ?>" class="enlaces_relacionados"><? echo FE_tex_siguiente ?>&nbsp;<img src="../images/ico_siguiente.gif" alt="<? echo FE_tex_siguiente ?>" width="14" height="14"  border="0" /></a><? 
		}
		if($objList->registro_al < $objList->registro_total){
		?>&nbsp;&nbsp;<a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $objList->mover_ultimo ?>" title="<? echo FE_tex_ultimo ?>" class="enlaces_relacionados"><? echo FE_tex_ultimo ?>&nbsp;<img src="../images/ico_ultimo.gif" alt="<? echo FE_tex_ultimo ?>" width="21" height="14" border="0" /></a><? 
		}
		?></div><? } ?><?php
		
	
		//break;
	
	
	
	
	
	//} /// fin switch grupos
	
	
	
	}else{ // si hay contenido
	
	?>
<table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="100" align="center" class="parrafo"><? echo FE_tex_no_resultados ?><br /><br /><?php
	
	if(!empty($param['buscador']['linkNoResult'])){
	
	?><a href="<?Php echo $_SERVER['HTTP_REFERER']; ?>" class="idiomaActual"><?php echo tex_volver ?></a><?php
	
	}
	
	?></td>
  </tr>
  <tr>
    <td><? FE_buscador("avanzado"); ?></td>
  </tr>
</table>
<?php	
	
	} // si hay contenido
	
	
	
	
	
	
	
	
	//////////////////////////////////////////////////////////////////////////////////
	//																				//
	//																				//
	//								CATEGORIAS										//
	//																				//
	//																				//
	//////////////////////////////////////////////////////////////////////////////////
	
	
	
	
	
	
	
	
	
	
	}else if($tipo == "cat"){
	
		//////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////
	$param['paginado'] = 15;
	//////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////
	
	//$param = isset($param) ? $param : array();
	$param['buscador'] = isset($_SESSION['sess_paramBuscador']) ? $_SESSION['sess_paramBuscador'] : array();
	
	$catList = new contenido_buscador($param);
	//print_r($catList);
	if($catList->RecordCount > 0){ /// si hay contenido
		


	?><div id="objPaginadoStatus" class="etiquetas"><? if(!empty($param['paginado']) && $catList->registro_total > $param['paginado']){ ?>
	<? echo FE_tex_item ?> <strong><? echo $catList->registro ?></strong> <? echo FE_tex_al ?> 
    <strong><? echo $catList->registro_al ?></strong> <? echo FE_tex_de ?> <strong><? echo $catList->registro_total ?></strong>
	<? } ?></div><?php

	
	?><div id="catListado"><?php
		//print_r($catList->elementos);
		while(list($clave, $fields) = each($catList->elementos)){ // listado de objetos
		
			$id_cat = $fields["id_contenido"];
			include("../includes_FE/FE_CTDO_resultados_listado.php");
		
		} // fin listado de objetos
		
		?></div><?php
		
		
	  
   ?><? if(!empty($param['paginado']) && $catList->registro_total > $param['paginado']){ ?><div id="objPaginador"><? 
		if($catList->registro > 1){
		?><a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $catList->mover_primero ?>" title="<? echo FE_tex_primero ?>" class="enlaces_relacionados"><img src="../images/ico_principio.gif" alt="<? echo FE_tex_primero ?>"  border="0" /> &nbsp;<? echo FE_tex_primero ?></a>&nbsp;&nbsp;
	  <? 
		}
		if($catList->registro > 1){
		?>
    <a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $catList->mover_anterior ?>" title="<? echo FE_tex_anterior ?>" class="enlaces_relacionados"><img src="../images/ico_anterior.gif" alt="<? echo FE_tex_anterior ?>" width="14" height="14" border="0" />&nbsp;<? echo FE_tex_anterior ?></a>&nbsp;&nbsp;<? 
		}
		if($catList->registro_al < $catList->registro_total){
		?>&nbsp;&nbsp;<a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $catList->mover_siguiente ?>" title="<? echo FE_tex_siguiente ?>" class="enlaces_relacionados"><? echo FE_tex_siguiente ?>&nbsp;<img src="../images/ico_siguiente.gif" alt="<? echo FE_tex_siguiente ?>" width="14" height="14"  border="0" /></a><? 
		}
		if($catList->registro_al < $catList->registro_total){
		?>&nbsp;&nbsp;<a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $catList->mover_ultimo ?>" title="<? echo FE_tex_ultimo ?>" class="enlaces_relacionados"><? echo FE_tex_ultimo ?>&nbsp;<img src="../images/ico_ultimo.gif" alt="<? echo FE_tex_ultimo ?>" width="21" height="14" border="0" /></a><? 
		}
		?></div><? } ?><?php
		
		
		
		
	}else{ // si hay contenido
	
	?>
<table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="100" align="center" class="parrafo"><? echo FE_tex_no_resultados ?><br /><br /><?php
	
	if(!empty($param['buscador']['linkNoResult'])){
	
	?><a href="<?php echo $param['buscador']['linkNoResult']; ?>" class="idiomaActual"><?php echo FE_tex_busqueda_avanzada ?></a><?php
	
	}
	
	?></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
<?php	
	
	} // si hay contenido

		
	
	}
	
	
}
?>