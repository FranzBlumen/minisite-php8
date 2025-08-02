<?php

function FE_objetos_blog($id_cat = 0, $tipoObj = 0,$skin=array()){

	global $conn, $objetos;
	
	//////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////
	$param['paginado'] = 10;
	$param['columnas'] = 1;
	
	// // 0. Desactivado; 1. Mostrar siempre los objetos de subcategorias; 2. Mostrar en subcategorias si no hay objetos asignados
	//$param['objetosEnSubCategoriasEtiquetas'] = 1; // 0 o 1. Mostrar los objetos de subcategorias agrupados por el nombre de la categoria
	// campo en tabla objetos por el cual ordenar
	$param['idCampoOrden'] = 2; // id de campo en la ficha 0 por el cual ordenar
	$param['tipoCampoOrden'] = "DESC"; // tipo de ordenamiento: ASC, DESC, RAND
	
	//$param['idCampoOferta'] = 8; // selecciona si el campo = 'compCampoOferta'
	//$param['compCampoOferta'] = "0"; // valor de comparacion de oferta
	//$param['objetosEnSubCategorias'] = 0;
	//$param['objetosEnSubCategoriasEtiquetas'] = 0;
	
	//////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////
	$skin["class"]				=	"menu";
	$skin["classOver"]			=	"menuOver";
	$param = $skin;
	//$param['nombreCampoOrden'] = "fecha_alta";
	$id_cat = !empty($id_cat) ? $id_cat : 0;
	$tipoObj = !empty($tipoObj) ? $tipoObj : 0;
	$param = isset($param) ? $param : array();
	
	$objList = new objetos_listado($id_cat, $tipoObj, $param);
	
	if($objList->RecordCount > 0){ /// si hay contenido

	
	/*switch ($tipoObj){
		
	
		case 0:*/

?><? if(!empty($param['paginado']) && $objList->registro_total > $param['paginado'] && empty($skin['noPaginar'])){ ?><div id="objPaginadoStatus" class="etiquetas">
	<? echo FE_tex_item ?> <strong><? echo $objList->registro ?></strong> <? echo FE_tex_al ?> 
    <strong><? echo $objList->registro_al ?></strong> <? echo FE_tex_de ?> <strong><? echo $objList->registro_total ?></strong>
	</div><? } ?><?php
	
	
	
	  if(!empty($param['objetosEnSubCategorias'])){
	  	$catActual = $catAnterior = 0;
	  	$categorias = $objList->categorias;
	  }
	  
	  
	  ?><div id="objListado"><?php
	  
	  $cbr = 0;
	  while(list($clave, $fields) = each($objList->elementos)){ // listado de objetos
	  	
		if(!empty($param['objetosEnSubCategoriasEtiquetas']) && !empty($param['objetosEnSubCategorias'])){
			$catActual = $categorias[$clave]['id_categoria'];
			if($catActual != $catAnterior && $catActual != $id_cat){
				$contAct = new contenido($catActual);
				$cbr = 0;
				
				?><div id="objPaginadoEtiquetaSubCat"><?php
				echo $contAct->campo_0_0;
				?><hr size='1' noshade='noshade' color='#FFCC00' /></div><?php
	
			}
		}
		
		
		
		
		if(!empty($param['objetosEnSubCategorias'])){
			$catAnterior = $catActual;
		}
		
		$id_prod = $fields["id_contenido"];
		include("../includes_FE/blog_FE_OBJ_listado_resumen.php"); //// plantilla de objeto
		
		
		$cbr++;
		if(isset($param['columnas']) && $cbr == $param['columnas']){
			echo "<br clear=\"all\" />";
			$cbr = 0;
		}
				
		
	  } // fin listado de objetos
	  
	  ?></div><?php
	  
	  
	  
   ?><? if(!empty($param['paginado']) && $objList->registro_total > $param['paginado'] && empty($skin['noPaginar'])){ ?><div id="objPaginador"><? 
		
		if($objList->registro > 1){
		
		?><a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $objList->mover_primero ?>" title="<? echo FE_tex_primero ?>" class="btnPaginador">&laquo;&laquo;</a><? 
		
		}
		
		
		if($objList->registro > 1){
		
		?><a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $objList->mover_anterior ?>" title="<? echo FE_tex_anterior ?>" class="btnPaginador">&laquo;</a><? 
		
		}
		
		
		if($objList->registro_al < $objList->registro_total){
		
		?><a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $objList->mover_siguiente ?>" title="<? echo FE_tex_siguiente ?>" class="btnPaginador">&raquo;</a><? 
		
		}
		
		
		if($objList->registro_al < $objList->registro_total){
		
		?><a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $objList->mover_ultimo ?>" title="<? echo FE_tex_ultimo ?>" class="btnPaginador">&raquo;&raquo;</a><? 
		
		}
		
		?></div><? } ?><?php
	
		/*break;
	
	
	} *//// fin switch grupos
	
	
	
	} // si hay contenido

}
?>