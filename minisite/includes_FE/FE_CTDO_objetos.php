<?php

function FE_objetos($id_cat = 0, $tipoObj = 0,$skin=array()){
	
	global $conn, $objetos, $id_traduccion;
	
	//////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////
	//$param['paginado'] = 10;
	//$param['columnas'] = 1;
	
	// // 0. Desactivado; 1. Mostrar siempre los objetos de subcategorias; 2. Mostrar en subcategorias si no hay objetos asignados
	//$param['objetosEnSubCategoriasEtiquetas'] = 1; // 0 o 1. Mostrar los objetos de subcategorias agrupados por el nombre de la categoria
	 // campo en tabla objetos por el cual ordenar
	//$param['idCampoOrden'] = 3; // id de campo en la ficha 0 por el cual ordenar
	//$param['tipoCampoOrden'] = "ASC"; // tipo de ordenamiento: ASC, DESC, RAND
	
	//$param['idCampoOferta'] = 8; // selecciona si el campo = 'compCampoOferta'
	//$param['compCampoOferta'] = "0"; // valor de comparacion de oferta
	//$param['objetosEnSubCategorias'] = 0;
	//$param['objetosEnSubCategoriasEtiquetas'] = 0;
	
	//////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////
	$skin["class"]				=	"menu";
	$skin["classOver"]			=	"menuOver";
	$param['columnas'] = 6;
	$param = $skin;
	
	if(!isset($param['columnas'])){
		$param['columnas'] = 0;
	}
	//$param['nombreCampoOrden'] = "fecha_alta";
	
	$id_cat = !empty($id_cat) ? $id_cat : 0;
	$tipoObj = !empty($tipoObj) ? $tipoObj : 0;
	$param = isset($param) ? $param : array();
	$objList = new objetos_listado($id_cat, $tipoObj, $param);
	//print_r($objList->elementos);
	//echo "CANT:".$objList->RecordCount;
	//print_r($objList->elementos);
	if($objList->RecordCount > 0){ /// si hay contenido
	/*switch ($tipoObj){
		case 0:*/
?><? 
if(empty($param['noStatus'])){
if(!empty($param['paginado']) && $objList->registro_total > $param['paginado'] && empty($skin['noPaginar'])){ ?>
<div id="objPaginadoStatus" class="etiquetas" style="padding-right:14px">
	<div align="right"><? echo FE_tex_item ?> <strong><? echo $objList->registro ?></strong> <? echo FE_tex_al ?> 
	    <strong><? echo $objList->registro_al ?></strong> <? echo FE_tex_de ?> <strong><? echo $objList->registro_total ?></strong>
  </div>
</div><? }
}
 ?>
 <?php if(isset($skin['especialTiraImagen']) && $skin['especialTiraImagen']==1){ ?>
 <div style="width:100%; background-image:url(../images/div_blanco.jpg); background-repeat:repeat-x;"><img src="../images/div_blanco.jpg" /></div>
<?php } ?>
 <?php
	  if(!empty($param['objetosEnSubCategorias'])){
	  	$catActual = $catAnterior = 0;
	  	$categorias = $objList->categorias;
	  }
	  
	  ?><div id="objListado"><?php
	  
	  $cbr = $vuelta = 0;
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
		include("../includes_FE/FE_OBJ_listado.php"); //// plantilla de objeto
		
		$vuelta++;
		
		$cbr++;
		if($cbr == $param['columnas']){
			echo "<br clear=\"all\" />";
			$cbr = 0;
		}
				
		
	  } // fin listado de objetos
	  
	  ?>
	  <br clear="all" />
	  </div>
	<?php if(isset($skin['especialTiraImagen']) && $skin['especialTiraImagen']==1){ ?>
 <div style="width:100%; background-image:url(../images/div_blanco.jpg); background-repeat:repeat-x;"><img src="../images/div_blanco.jpg" /></div>
<?php } ?>
	  <?php
   
   if(!empty($param['paginado']) && $objList->registro_total > $param['paginado'] && empty($skin['noPaginar']) && (!isset($skin['especialTiraImagen']) || $skin['especialTiraImagen']==0)){ ?>
	<div id="objPaginador"><? 
		if($objList->registro > 1){
		?><a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $objList->mover_primero ?>" title="<? echo FE_tex_primero ?>" class="enlaces_relacionados"><img src="../images/ico_principio.gif" alt="<? echo FE_tex_primero ?>"  border="0" align="middle" /> &nbsp;<? echo FE_tex_primero ?></a>&nbsp;&nbsp;
	  <? 
		}
		if($objList->registro > 1){
		?>
    <a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $objList->mover_anterior ?>" title="<? echo FE_tex_anterior ?>" class="enlaces_relacionados"><img src="../images/ico_anterior.gif" alt="<? echo FE_tex_anterior ?>" width="14" height="14" border="0" align="middle" />&nbsp;<? echo FE_tex_anterior ?></a>&nbsp;&nbsp;<? 
		}
		if($objList->registro_al < $objList->registro_total){
		?>&nbsp;&nbsp;<a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $objList->mover_siguiente ?>" title="<? echo FE_tex_siguiente ?>" class="enlaces_relacionados"><? echo FE_tex_siguiente ?>&nbsp;<img src="../images/ico_siguiente.gif" alt="<? echo FE_tex_siguiente ?>" width="14" height="14"  border="0" align="middle" /></a><? 
		}
		if($objList->registro_al < $objList->registro_total){
		?>&nbsp;&nbsp;<a href="<? echo $_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $objList->mover_ultimo ?>" title="<? echo FE_tex_ultimo ?>" class="enlaces_relacionados"><? echo FE_tex_ultimo ?>&nbsp;<img src="../images/ico_ultimo.gif" alt="<? echo FE_tex_ultimo ?>" width="21" height="14" border="0" align="middle" /></a><? 
		}
		?></div>
	<? }
	
	if(!empty($param['paginado']) && $objList->registro_total > $param['paginado'] && empty($skin['noPaginar']) && isset($skin['especialTiraImagen']) && $skin['especialTiraImagen']==1){ ?>
		<div id="objPaginador"><table width="100%" border="0" cellpadding="0" cellspacing="0">
		  <tr>
			<td width="20%" align="left" valign="middle">&nbsp;
		
		&nbsp;<a <?php if($objList->registro > 1){  echo 'href="'.$_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $objList->mover_anterior.'"';  }else{ echo 'style="cursor:pointer;"'; } ?> title="<? echo FE_tex_anterior ?> " class="enlaces_relacionados"><img src="../images/ico_principio.gif" alt="<? echo FE_tex_anterior ?>" width="14" height="14" border="0" align="absmiddle" />&nbsp;<? echo FE_tex_anterior ?></a>
		</td>
			<td width="60%" align="center" valign="middle">
			<?php 	
			$j=0;
			if($id_cat==7){
				$pagina='galeria_detalle';
			}
			elseif($id_cat==8){
				$pagina='videos';
			}
			$i=$objList->registro;
			foreach($objList->elementos as $elem){
			?>
				<a class="enlaces_relacionados" href="<? echo $pagina; ?>.php?id_prod=<?php echo $elem['id_contenido']; ?>&id_cat=<? echo $id_cat; ?>" style="padding-left:10px; padding-right:10px;"><? echo $i; ?></a>
			<?php 
				if($i!=$objList->registro_al){
					echo '-';
				}
				$j++;
				if($i>$objList->registro_al){
					break;
				}
				$i++;
			} 
		?>		</td>
			<td width="20%" align="right" valign="middle">
			
		<a <?php if($objList->registro_al < $objList->registro_total){  echo 'href="'.$_SERVER['PHP_SELF'] ?>?id_cat=<? echo $id_cat ?>&mover=<? echo $objList->mover_siguiente.'"'; }else{ echo 'style="cursor:pointer;"'; } ?> title="<? echo FE_tex_siguiente ?>" class="enlaces_relacionados"><? echo FE_tex_siguiente ?>&nbsp;<img src="../images/ico_ultimo.gif" alt="<? echo FE_tex_siguiente ?>" width="14" height="14"  border="0" align="absmiddle" /></a>&nbsp;
		</td>
		  </tr>
		</table></div>
		
		<!--<div>
		  	<div style="width:200px; float:left">
			</div>
		  <div>
				<div style="text-align:center; float:left; width:270px;">
		
				</div>
			  <div style="text-align:right; width:200px; margin-left:470px;">
		
			  &nbsp;</div>
		  </div>
		</div>-->
	
	<?php } 
		/*break;
	} *//// fin switch grupos
	} // si hay contenido
	if(isset($skin['especialTiraImagen']) && $skin['especialTiraImagen']==1){ ?>
 		<div style="width:100%; background-image:url(../images/div_blanco.jpg); background-repeat:repeat-x;"><img src="../images/div_blanco.jpg" /></div>
	<?php 
	} 
}
?>
