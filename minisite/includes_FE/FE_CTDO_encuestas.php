<?
function FE_encuesta($id_encuesta = 0)
{
	global $conn, $id_cat;
		
	//////////////////////////////////////////////////////
	//////////////////////////////////////////////////////
	$skin["urlVotar"]			=	"encuestas_votar.php";
	//$skin["urlHistoria"]		=	"encuestas_historia.php";
	
	$skin["estiloTexto"]		=	"copete_obj";	//estilo de las etiquetas
	$skin["estiloLink"]			=	"enlaces";	//estilo de las etiquetas
	$skin["estiloTitulo"]		=	"titulo";	//estilo de los subtitulos
	$skin["estiloCampo"]		=	"box";		//estilo de los campos de formulario
	$skin["estiloBoton"]		=	"bot";		//estilo de los botones
	//////////////////////////////////////////////////////
	//////////////////////////////////////////////////////
	
	
	$id_cat = (!empty($id_cat)) ? $id_cat : 0;
	$yaVoto = false;
	$ip = $_SERVER['REMOTE_ADDR'];
	$id_traduccion = $_SESSION['sess_id_traduccion'];
	
	if(!empty($id_encuesta)){
		$rs = $conn->Execute("SELECT * FROM " . preDB . "encuestas, " . preDB . "encuestas_opciones WHERE " . preDB . "encuestas.encuestas_id = " . preDB . "encuestas_opciones.encuestas_opciones_id_encuesta AND " . preDB . "encuestas.encuestas_id = " . $id_encuesta);
	}else{
		if(!empty($id_cat)){
			$rs = $conn->Execute("SELECT * FROM " . preDB . "encuestas, " . preDB . "encuestas_opciones WHERE " . preDB . "encuestas.encuestas_id = " . preDB . "encuestas_opciones.encuestas_opciones_id_encuesta AND " . preDB . "encuestas.activa = 1 AND " . preDB . "encuestas.encuestas_fecha_cierre = '0000-00-00' AND " . preDB . "encuestas.encuestas_idioma = " . $id_traduccion . " AND " . preDB . "encuestas.encuestas_id_cat = ".$id_cat." ORDER BY " . preDB . "encuestas.encuestas_fecha_alta DESC");
			if(!$rs->RecordCount() > 0){
				$rs = $conn->Execute("SELECT * FROM " . preDB . "encuestas, " . preDB . "encuestas_opciones WHERE " . preDB . "encuestas.encuestas_id = " . preDB . "encuestas_opciones.encuestas_opciones_id_encuesta AND " . preDB . "encuestas.activa = 1 AND " . preDB . "encuestas.encuestas_fecha_cierre = '0000-00-00' AND " . preDB . "encuestas.encuestas_idioma = " . $id_traduccion . " AND " . preDB . "encuestas.encuestas_id_cat = 0 ORDER BY " . preDB . "encuestas.encuestas_fecha_alta DESC");
			}
		}else{
			$rs = $conn->Execute("SELECT * FROM " . preDB . "encuestas, " . preDB . "encuestas_opciones WHERE " . preDB . "encuestas.encuestas_id = " . preDB . "encuestas_opciones.encuestas_opciones_id_encuesta AND " . preDB . "encuestas.activa = 1 AND " . preDB . "encuestas.encuestas_fecha_cierre = '0000-00-00' AND " . preDB . "encuestas.encuestas_idioma = " . $id_traduccion . " AND " . preDB . "encuestas.encuestas_id_cat = 0 ORDER BY " . preDB . "encuestas.encuestas_fecha_alta DESC");
		}
	}

	if($rs->RecordCount() > 0){
	
	$id_encuesta = $rs->fields['encuestas_id'];
	if ( isset( $_COOKIE['vsd_ip_voting'] ) ) {
		while( list( $id_enc, $value ) = each( $_COOKIE['vsd_ip_voting'] ) ) {
			$_SESSION[$id_enc] = $value;
		}
	}
	if(!empty( $_SESSION['encuesta_'.$id_encuesta]) && $_SESSION['encuesta_'.$id_encuesta] == $ip){
	
		$yaVoto = true;
		
	}
	
	
	$id_encontrada = $rs->fields['encuestas_id'];
	
	?><script language="javascript" type="text/javascript">
	<!--
	function VerResultados(id_encuesta){
	
		openBrWindow('<?php echo $skin["urlVotar"]; ?>?id_encuesta='+id_encuesta,'Resultados','scrollbars=auto,resizable=yes,width=500,height=400,top=100,left=200')
		return;
		
	}
	
	function enviarVoto(id_encuesta){
		
		var opcionelegida = 0;
		if(!window.document.yavoto || window.document.yavoto != 'havotado'){
		
		var radioGrp = window.document.form_encuesta<?php echo $rs->fields['encuestas_id'] ?>.opcion;
		if(radioGrp.length > 0){
		for (var i = 0; i< radioGrp.length; i++) {
			if (radioGrp[i].checked) {
				//alert("La opcion seleccionada es " + radioGrp.value);
				opcionelegida = radioGrp[i].value;
				
				openBrWindow('<?php echo $skin["urlVotar"]; ?>?accion=votar&id_encuesta='+id_encuesta+'&opcion='+opcionelegida,'Votar','scrollbars=auto,resizable=yes,width=500,height=400,top=100,left=200');
			}
		}
		}else{
			if (radioGrp.checked) {
				//alert("La opcion seleccionada es " + radioGrp.value);
				opcionelegida = radioGrp.value;
				
				openBrWindow('<?php echo $skin["urlVotar"]; ?>?accion=votar&id_encuesta='+id_encuesta+'&opcion='+opcionelegida,'Votar','scrollbars=auto,resizable=yes,width=500,height=400,top=100,left=200');
			}
		}
		
		if(opcionelegida == 0){
			window.document.getElementById('votar').style.display = 'inline';
			window.alert("<?php echo enc_fra_seleccioneopcion; ?>");
		}else{
			window.document.getElementById('votar').value = '<?php echo enc_tex_yavoto ?>';
			window.document.yavoto = 'havotado';
		}
		
		}else{
			openBrWindow('<?php echo $skin["urlVotar"]; ?>?id_encuesta='+id_encuesta,'Resultados','scrollbars=auto,resizable=yes,width=500,height=400,top=100,left=200');
			return;
		}
		
	}
	-->
	</script><form name="form_encuesta<?php echo $rs->fields['encuestas_id'] ?>" method="post" action="" style="margin:0px"><table width="100%" border="0" cellspacing="4" cellpadding="0">
  <tr>
    <td class="<?php echo $skin["estiloTitulo"]; ?>"><?php echo enc_tex_encuesta ?></td>
  </tr>
  <tr>
    <td class="<?php echo $skin["estiloLink"]; ?>"><strong><?php echo $rs->fields['encuestas_titulo']; ?></strong></td>
  </tr>
  <tr>
    <td class="<?php echo $skin["estiloTexto"]; ?>"><?php
	
	while(!$rs->EOF){
	if($id_encontrada != $rs->fields['encuestas_id']){
		//break;
	}else{
	?><div class="status" style="display:block;width:100%;clear:both;">
      <div style="float:left"><input name="opcion" id="opcion<?php echo $rs->fields['encuestas_opciones_id']; ?>" type="radio" value="<?php echo $rs->fields['encuestas_opciones_id']; ?>" />
      </div><div style="margin-left:23px;padding-top:3px">
	<label for="opcion<?php echo $rs->fields['encuestas_opciones_id']; ?>"><? echo $rs->fields['encuestas_opciones_opcion']; ?></label></div>
	</div><?php
	}
	$rs->MoveNext();
	}
	
	?></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><input name="id_encuesta" class="bot" type="hidden" id="id_encuesta" value="<?php echo $id_encontrada; ?>" />
      <?php if($yaVoto){ ?>
	  <input name="yavoto" class="bot" type="button" id="yavoto" value="<?php echo enc_tex_yavoto ?>" onclick="Javascript: VerResultados(<?php echo $id_encontrada; ?>)" />
	  <?php }else{ ?>
	  <input name="votar" class="bot" type="button" id="votar" value="<?php echo enc_tex_votar ?>" onclick="Javascript: enviarVoto(<?php echo $id_encontrada; ?>)" />
	  <input name="yavoto" class="bot" type="button" id="yavoto" value="<?php echo enc_tex_yavoto ?>" onclick="Javascript: return false;" style="display:none" />
	  <?php } ?>
      <input name="verresultados" class="bot" type="button" id="verresultados" value="<?php echo enc_tex_verresultados ?>" onclick="Javascript: VerResultados(<?php echo $id_encontrada; ?>);" />
    </td>
  </tr>
  <tr>
    <td><?php
	
	if(!empty($skin["urlHistoria"])){
	
	?><a href="<?php echo $skin["urlHistoria"] ?>" class="<?php echo $skin["estiloLink"] ?>"><?php echo enc_tex_anteriores ?></a><?php
	
	}
	
	?></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table></form>
<?php
	
	}
	$rs->Close();
	
	
} // fin funcion FE_encuesta
/////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////



function FE_encuestas_historia()
{
	global $conn;
	
	//////////////////////////////////////////////////////
	//////////////////////////////////////////////////////
	$skin["estiloTexto"]		=	"parrafo";	//estilo de las etiquetas
	$skin["estiloTitulo"]		=	"titulo";	//estilo de los subtitulos
	//////////////////////////////////////////////////////
	//////////////////////////////////////////////////////
	
	
	$id_traduccion = $_SESSION['sess_id_traduccion'];
	$rs = $conn->Execute("SELECT * FROM " . preDB . "encuestas WHERE activa = 1 AND encuestas_fecha_cierre <> '0000-00-00' AND encuestas_idioma = " . $id_traduccion . " ORDER BY encuestas_fecha_cierre DESC");
	
	
	
	?><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <?php
  
  if($rs->RecordCount() > 0){
  
  ?><tr>
    <td height="40" class="<?php echo $skin["estiloTitulo"]; ?>">Encuestas anteriores</td>
  </tr>
  <?php
  
  while(!$rs->EOF){
	
	$id_encontrada = $rs->fields['encuestas_id'];
	
  ?>
  <tr>
    <td class="<?php echo $skin["estiloTexto"]; ?>"><?php echo enc_tex_fecha_cierre . ": " . $conn->UserDate($rs->fields['encuestas_fecha_cierre'], formatoFechaMostrarCorta); ?></td>
  </tr>
  <tr>
    <td><?php FE_encuesta_votar($id_encontrada); ?></td>
  </tr>
  <?php
  
  $rs->MoveNext();
  }
  }
  $rs->Close();
  
  ?>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
<?php
	
	

} //fin funcion FE_encuestas_historia
/////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////

if(!empty($_GET['accion']) && $_GET['accion'] == "votar" && !empty($_GET['id_encuesta']) && !empty($_GET['opcion'])){
	
	$yaVoto = false;
	$ip = $_SERVER['REMOTE_ADDR'];
	
	if(!empty( $_SESSION['encuesta_'.$_GET["id_encuesta"]]) && $_SESSION['encuesta_'.$_GET["id_encuesta"]] == $ip){
	
		$yaVoto = true;
		
	}else{

	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "encuestas_respuestas WHERE encuestas_respuestas_id = -1");
	$array_add = array();
		$array_add["encuestas_respuestas_id_opcion"] = (int) $_GET['opcion'];
		$array_add["encuestas_respuestas_id_encuesta"] = (int) $_GET['id_encuesta'];
		if(!empty($_SESSION['sess_id_usuario_FE'])){
			$array_add["encuestas_respuestas_id_usr"] = $_SESSION['sess_id_usuario_FE'];
		}
	
	$insertSQL = $conn->GetInsertSQL($rs, $array_add, get_magic_quotes_gpc());
	$conn->Execute($insertSQL);
	$rs->Close();
	
	if(!eregi("homero",$_SERVER['HTTP_HOST'])){
		setcookie( "vsd_ip_voting[encuesta_".$_GET['id_encuesta']."]", $ip, time()+86400 , "/");
	}
	header("location:" . $_SERVER['PHP_SELF'] . "?id_encuesta=" . $_GET['id_encuesta']);
	exit;
	
	}

}
	
	
function FE_encuesta_votar($id_encuesta = 0)
{
	global $conn;
	
	//////////////////////////////////////////////////////
	//////////////////////////////////////////////////////
	$skin["estiloTexto"]		=	"parrafo";	//estilo de las etiquetas
	$skin["estiloTitulo"]		=	"subtitulo";	//estilo de los subtitulos
	//////////////////////////////////////////////////////
	//////////////////////////////////////////////////////
	if(!empty($id_encuesta)){
		$_GET['id_encuesta'] = (int) $id_encuesta;
	}
	
	if(!empty($_GET['id_encuesta'])){	
	
	$rs = $conn->Execute("SELECT * FROM " . preDB . "encuestas, " . preDB . "encuestas_opciones WHERE " . preDB . "encuestas.encuestas_id = " . preDB . "encuestas_opciones.encuestas_opciones_id_encuesta AND " . preDB . "encuestas.encuestas_id = " . $_GET['id_encuesta']);
	
	//echo "SELECT *, COUNT(DISTINCT encuestas_respuestas_id) AS parcialganador FROM " . preDB . "encuestas_respuestas WHERE encuestas_respuestas_id_encuesta = " . $_GET['id_encuesta'] . " GROUP BY encuestas_respuestas_id_opcion ORDER BY parcialganador DESC";
	$rstmax = $conn->Execute("SELECT *, COUNT(DISTINCT encuestas_respuestas_id) AS parcialganador FROM " . preDB . "encuestas_respuestas WHERE encuestas_respuestas_id_encuesta = " . $_GET['id_encuesta'] . " GROUP BY encuestas_respuestas_id_opcion ORDER BY parcialganador DESC");
	$id_opcion_ganadora = 0;
	$parcial_ganador = 0;
	if($rstmax->RecordCount()){
	while(!$rstmax->EOF){
		if(!empty($rstmax->fields['parcialganador'])){
			if($parcial_ganador == $rstmax->fields['parcialganador']){
				$id_opcion_ganadora = 0;
				break;
			}else if($parcial_ganador < $rstmax->fields['parcialganador']){
				$parcial_ganador = $rstmax->fields['parcialganador'];
				$id_opcion_ganadora = $rstmax->fields['encuestas_respuestas_id_opcion'];
			}
		}
	$rstmax->MoveNext();
	}
	}
	$rstmax->Close();
	
	$rst = $conn->Execute("SELECT * FROM " . preDB . "encuestas_respuestas WHERE encuestas_respuestas_id_encuesta = " . $_GET['id_encuesta']);
	$total = $rst->RecordCount();
	$rst->Close();
	
	?>
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
	  <tr>
		<td class="enlaces"><?php echo $rs->fields['encuestas_titulo']; ?></td>
	  </tr>
	  <tr>
		<td class="<?php echo $skin["estiloTexto"]; ?>"><?php echo enc_fra_cantvotos . ": <strong>" . $total . "</strong>"; ?></td>
	  </tr>
	  <tr>
		<td>&nbsp;</td>
	  </tr>
	  <tr>
	    <td bgcolor="#f5f5f5"><div><table width="100%" border="0" cellspacing="1" cellpadding="4">
            <tr>
              <td width="30%" bgcolor="#682E78" class="fecha_trip_noticias"><strong><?php echo enc_tex_opciones ?></strong></td>
              <td width="70%" bgcolor="#682E78">
                <table width="100%" border="0" cellspacing="0" cellpadding="0">
                  <tr class="fecha_trip_noticias">
                    <td width="20%">0%</td>
                    <td width="20%">25%</td>
                    <td width="20%">50%</td>
                    <td width="20%">75%</td>
                    <td width="20%">100%</td>
                  </tr>
                  <tr class="fecha_trip_noticias">
                    <td>|</td>
                    <td>|</td>
                    <td>|</td>
                    <td>|</td>
                    <td>|</td>
                  </tr>
                </table>
              </td>
            </tr>
			</table></div><table width="100%" border="0" cellspacing="1" cellpadding="4">
            <?php
			
			
			
			
			while(!$rs->EOF){
			
			$rstp = $conn->Execute("SELECT * FROM " . preDB . "encuestas_respuestas WHERE encuestas_respuestas_id_encuesta = " . $_GET['id_encuesta'] . " AND encuestas_respuestas_id_opcion = " . $rs->fields['encuestas_opciones_id']);
			$totalParcial = $rstp->RecordCount();
			$rstp->Close();
			$porcetiqueta = $porcentaje = 0;
			if(!empty($totalParcial)){
				$porcentaje = round(($totalParcial * 80) / $total);
				$porcetiqueta = ($totalParcial * 100) / $total;
			}
			
			$grafico = "icon_encuesta.gif";
			if($id_opcion_ganadora == $rs->fields['encuestas_opciones_id']){
				$grafico = "icon_encuesta_ganadora.gif";
			}
			
			
			?>
			<tr>
              <td width="30%" bgcolor="#CCCCCC" class="copete_obj"><? echo $rs->fields['encuestas_opciones_opcion']; ?></td>
              <td width="70%" bgcolor="#FFFFFF" class="parrafo"><img src="../control/contenido/images/<?php echo $grafico; ?>" alt="" width="<?php echo $porcentaje . "%"; ?>" height="16" /> <strong><?php echo number_format($porcetiqueta,2,',','') . " %"; ?></strong></td>
            </tr>
			<?php
			$rs->MoveNext();
			}
			$rs->Close();
			?>
          </table>
	    </td>
      </tr>
	  <tr>
	    <td>&nbsp;</td>
      </tr>
	</table>
<?php
	
	
	}
	
			
} //fin funcion FE_encuesta_votar
/////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////




?>