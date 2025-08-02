<table width="25%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><img src="../images/b_tupuedesayudar.jpg" width="263" height="41" border="0"></td>
  </tr>
  <tr>
    <td><img src="../images/bot_div.gif" width="263" height="4"></td>
  </tr>
 
  <tr>
    <td><a href="login.php"><img src="../images/b_unete.jpg" width="263" height="28" border="0"></a></td>
  </tr>
  <tr>
    <td><img src="../images/bot_div.gif" width="263" height="4"></td>
  </tr>
 
  <tr>
    <td><a href="eventos.php"><img src="../images/b_eventos.jpg" width="263" height="28" border="0"></a></td>
  </tr>
  <tr>
    <td><img src="../images/bot_div.gif" width="263" height="4"></td>
  </tr>
  <tr>
    <td><a href="blog.php"><img src="../images/b_blogs.jpg" width="263" height="28" border="0"></a></td>
  </tr>
  <tr>
    <td><img src="../images/bot_div.gif" width="263" height="4"></td>
  </tr>
  <!--
  <tr>
    <td><a href="padroncillo.php"><img src="../images/b_creatupadroncillo.jpg" width="263" height="32" border="0"></a></td>
  </tr>
  
  <tr>
    <td><img src="../images/bot_div.gif" width="263" height="4"></td>
  </tr>-->
  <tr>
    <td><a href="encuestas.php"><img src="../images/b_encuestas.jpg" width="263" height="25" border="0"></a></td>
  </tr>
  <tr>
    <td><img src="../images/bot_div.gif" width="263" height="4"></td>
  </tr>
  <tr>
    <td><a href="donaciones.php"><img src="../images/b_donaciones.jpg" width="263" height="28" border="0"></a></td>
  </tr>
  <tr>
    <td><img src="../images/bot_pie.gif" width="263" height="6"></td>
  </tr>
  <?php /* JSA 10-01
  if(!eregi("index.php", $_SERVER['PHP_SELF']) && (!eregi("login.php", $_SERVER['PHP_SELF']) || !empty($_SESSION['sess_id_usuario_FE']))){
  ?>
  <tr>
    <td><?php FE_login_mini(); ?></td>
  </tr>
  <tr>
    <td align="center"><img src="../images/linea.gif" width="237" height="2" /></td>
  </tr>
  <?php
	
  }*/
	
  if(eregi("blog.php",$_SERVER['PHP_SELF']) || eregi("blog_post.php",$_SERVER['PHP_SELF'])){
  
  ?>
  <tr>
    <td style="padding:10px;" class="titulo_obj">Los m&aacute;s le&iacute;dos</td>
  </tr>
  <tr>
    <td><?php 
	
	$skin = array();
	$skin['paginado'] = 4;
	$skin['columnas'] = 1;
	$skin['objetosEnSubCategorias'] = 0;
	$skin['nombreCampoOrden'] = "vista";
	//$skin['idCampoOrden'] = 1; // id de campo en la ficha 0 por el cual ordenar
	$skin['tipoCampoOrden'] = "DESC"; // tipo de ordenamiento: ASC, DESC, RAND
	$skin['noPaginar'] = 1; // tipo de ordenamiento: ASC, DESC, RAND
	FE_objetos(0,5,$skin); 
	
	?></td>
  </tr>
  <?php
  
  }else{
  
  /*
  ?>
  <tr>
    <td align="center"><?php
    
	usuarios en linea
	
	?></td>
  </tr>
  <tr>
    <td align="center"><img src="../images/linea.gif" width="237" height="2" /></td>
  </tr>
  <?php
  
  */
  
  ?>
  <tr>
    <td><?php FE_buscador(); ?></td>
  </tr>
  <?php
  if(!ereg("musica.php",$_SERVER['PHP_SELF'])){
  ?>
  <tr>
    <td align="center"><img src="../images/tit_musica.jpg" width="244" height="68" /><?php 
	
	$skin = array(); 
  $skin['paginado'] = 3;
  $skin['objetosEnSubCategorias'] = 0;
  $skin['objetosEnSubCategorias'] = 0;
  $skin['idCampoOrden'] = 1; // id de campo en la ficha 0 por el cual ordenar
  $skin['tipoCampoOrden'] = "DESC"; // tipo de ordenamiento: ASC, DESC, RAND
  $skin['columnas'] = 0;
  $skin['noPaginar'] = 1;
  FE_objetos(0,7,$skin); 
  
  ?></td>
  </tr>
  <?php
  }
  ?>
  <tr>
    <td align="right"><a href="chat.php"><img src="../images/b_chat.jpg" width="215" height="80" hspace="16" border="0" /></a></td>
  </tr>
  
  <?php
  /*
  ?>
  <tr>
    <td align="center"><img src="../images/linea.gif" width="237" height="2" /></td>
  </tr>
  <tr>
    <td align="center"><img src="../images/b_leonelfernandez.com.jpg" width="199" height="49" vspace="10" /></td>
  </tr>
  <tr>
    <td align="center"><img src="../images/linea.gif" width="237" height="2" /></td>
  </tr>
  <tr>
    <td align="center"><img src="../images/b_comando.jpg" width="199" height="49" vspace="10" /></td>
  </tr>
  <?php
  */
  
  }
  
  ?>
   <tr>
    <td align="right"><a href="http://www.leonel2008.com.do/" target="_blank"><img src="../images/btn_link_padroncillo.jpg" width="215" height="80" hspace="16" border="0" /></a></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr> 
</table>
