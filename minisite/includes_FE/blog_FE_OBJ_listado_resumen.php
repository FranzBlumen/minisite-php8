<?php



?><div style="border:#cccccc solid 1px;margin-top:10px;"><table width="100%" border="0" cellspacing="0" cellpadding="4">
  <tr>
    <td><a href="../system/blog_post.php?id_prod=<?php echo $id_prod; ?>" class="titulo_mouseover"><?php echo $fields["campo_0_0"]; ?></a></td>
  </tr>
  <tr>
    <td align="right" class="parrafo"><?php 
	
	$fecha = split("/", $fields["campo_0_2"]);
	$fechatimestamp = mktime(0,0,0,$fecha[1],$fecha[0],$fecha[2]);
	echo strftime( "%d de %B de %Y", $fechatimestamp ); 
	
	?></td>
  </tr>
  <tr>
    <td class="parrafo"><?php
    
	echo substr(strip_tags($fields["campo_0_1"]),0,300).'...';
	
	?></td>
  </tr>
  <tr>
    <td style="padding-top:10px;"><?php
    
	
	$param = array();
	$param['idCampoOrden'] = 2;
	$param['tipoCampoOrden'] = "DESC";
	
	$param['idCampoOferta'] = 3;
	$param['compCampoOferta'] = 1;
	
	$ficha = new fichas($id_prod, 1, $param);
	
	?><a class="enlaces" href="../system/blog_post.php?id_prod=<?php echo $id_prod; ?>#comentarios">Comentarios (<?php echo $ficha->RecordCount; ?>)</a></td>
  </tr>
</table>
</div><?php



?>