<?php
// ejemplo de tag imagen
/*
$paramTagImg['src'] = "../contenido/categorias/" . $cont->campo_2;
$paramTagImg['width'] = 320;
//$paramTagImg['height'] = 100;
$paramTagImg['align'] = "";
$paramTagImg['vspace'] = 10;
$paramTagImg['hspace'] = 10;
$paramTagImg['alt'] = "Esto es texto alt";
  
echo tagIMG($paramTagImg);
*/


function FE_contenido($id_cat = 0, $id_grupo = 0){

	$cont = new contenido($id_cat);
	if($cont->RecordCount > 0){



switch ($id_grupo){
	
	
	
	
	case 0:
	
?>
<table width="98%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <?php
  if($cont->campo_0_1 != ""){
  ?>
  <tr>
    <td class="parrafo"><?php echo $cont->campo_0_0 ?></td>
  </tr>
  <tr>
    <td class="titulo"><?php echo $cont->campo_0_1 ?></td>
  </tr>
  <?php
  }else{
  ?>
  <tr>
    <td class="titulo"><?php echo $cont->campo_0_0 ?></td>
  </tr>
  <?php
  }
  ?>
  <tr>
    <td><?php 
	
	$skin = array();
	$skin["id_grupo"]			=	$id_grupo;
	$skin["level"]				=	0;
	$skin["idioma"]				=	$_SESSION['sess_id_traduccion'];
	//$skin["paginado"]			=	8;							//paginado
	//$skin["paginaHome"]			=	"index.php";				//link a home
	$skin["classActual"]		=	"menuHActual";				//estilo celda seleccionada 1º nivel
	$skin["class"]				=	"menuH";						//estilo celda normal 1º nivel
	$skin["paginaDeContenido"]	=	"productos.php";			//hoja de contenido default
	
	FE_categorias_topint($skin);
	
	
	?></td>
  </tr>
  <tr>
    <td class="parrafo"><?php echo $cont->campo_0_2; ?></td>
  </tr>
</table>
<?php
	break;
	
	
	
	
	
	
	
	case 1:
	?>
<table width="98%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <?php
  if($cont->campo_0_1 != ""){
  ?>
  <tr>
    <td class="parrafo"><?php echo $cont->campo_0_0 ?></td>
  </tr>
  <tr>
    <td class="titulo"><?php echo $cont->campo_0_1 ?></td>
  </tr>
  <?php
  }else{
  ?>
  <tr>
    <td class="titulo"><?php echo $cont->campo_0_0 ?></td>
  </tr>
  <?php
  }
  ?>
</table>
<?php
	break;
	
	
	
	
	} /// fin switch grupos
	
	
	
	} // si hay contenido

}
?>