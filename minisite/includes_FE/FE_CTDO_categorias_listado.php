<?php

function FE_categorias_listado($id_cat = 0, $idConenidos = 0){

	global $conn, $contenidos, $modulos;
	
	//////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////
	$param['paginado'] = 10;
	
	$param['categoriasEnSubCategorias'] = 1; // 0 o 1. Mostrar las categorias y subcategorias
	//$param['categoriasEnSubCategoriasEtiquetas'] = 1; // 0 o 1. Mostrar las categorias y subcategorias agrupados por el nombre de la categoria principal

	$param['nombreCampoOrden'] = "ord"; // campo en tabla contenido por el cual ordenar
	//$param['idCampoOrden'] = 0; // id de campo en la ficha 0 por el cual ordenar
	$param['tipoCampoOrden'] = "ASC"; // tipo de ordenamiento: ASC, DESC, RAND
	
	//$param['idCampoOferta'] = 8; // selecciona si el campo = 'compCampoOferta'
	//$param['compCampoOferta'] = "0"; // valor de comparacion de oferta
	
	$skin["class"]				=	"menu";
	$skin["classOver"]			=	"menuOver";
	//////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////
	
	$id_cat = !empty($id_cat) ? $id_cat : $_SESSION['sess_id_cat'];
	$idConenidos = !empty($idConenidos) ? $idConenidos : 0;
	$param = isset($param) ? $param : array();
	
	$catList = new categorias_listado($id_cat, $idConenidos, $param);
	if($catList->RecordCount > 0){ /// si hay contenido

	
	switch ($idConenidos){
		
	
		case 0:

?><div id="objPaginadoStatus" class="etiquetas"><? if(!empty($param['paginado']) && $catList->registro_total > $param['paginado']){ ?>
	<? echo FE_tex_item ?> <strong><? echo $catList->registro ?></strong> <? echo FE_tex_al ?> 
    <strong><? echo $catList->registro_al ?></strong> <? echo FE_tex_de ?> <strong><? echo $catList->registro_total ?></strong>
	<? } ?></div><?php
	
	
	
	  if(!empty($param['categoriasEnSubCategorias'])){
	  	$catActual = $catAnterior = 0;
	  	$categorias = $catList->categorias;
		
	  }
	  
	  ?><div id="catListado"><?php
	  
	  while(list($clave, $fields) = each($catList->elementos)){ // listado de objetos
	  	
		if(!empty($param['categoriasEnSubCategoriasEtiquetas']) && !empty($param['categoriasEnSubCategorias'])){
			$catActual = $categorias[$clave]['id_categoria'];
			if($catActual != $catAnterior){
				$contAct = new contenido($catActual);
				
				?><div id="objPaginadoEtiquetaSubCat"><?php
				echo $contAct->campo_0_0;
				?><hr size='1' noshade='noshade' color='#FFCC00' /></div><?php
	
			}
		}
		
		
		
		
		if(!empty($param['categoriasEnSubCategorias'])){
			$catAnterior = $catActual;
		}
		$id_cat = $fields["id_contenido"];
		$tipo = "cat";
		include("../includes_FE/FE_CTDO_resultados_listado.php");
		
		
		
	  } // fin listado de objetos
	  
	  ?></div><?php
	  
	  
	  
   ?><? if(!empty($param['paginado']) && $catList->registro_total > $param['paginado']){ ?><div id="objPaginador"><? 
		
		if($catList->registro > 1){
		
		?><a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $catList->mover_primero ?>" title="<? echo FE_tex_primero ?>" class="btnPaginador">&laquo;&laquo;</a><? 
		
		}
		
		
		if($catList->registro > 1){
		
		?><a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $catList->mover_anterior ?>" title="<? echo FE_tex_anterior ?>" class="btnPaginador">&laquo;</a><? 
		
		}
		
		
		if($catList->registro_al < $catList->registro_total){
		
		?><a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $catList->mover_siguiente ?>" title="<? echo FE_tex_siguiente ?>" class="btnPaginador">&raquo;</a><? 
		
		}
		
		
		if($catList->registro_al < $catList->registro_total){
		
		?><a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $catList->mover_ultimo ?>" title="<? echo FE_tex_ultimo ?>" class="btnPaginador">&raquo;&raquo;</a><? 
		
		}
		
		?></div><? } ?><?php
	
		break;
	
	
	
	
	
	} /// fin switch grupos
	
	
	
	} // si hay contenido

}
?>