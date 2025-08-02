<?php

ob_start ();

?><table width="550" border="0" cellspacing="0" cellpadding="0">
  <tr> 
    <td width="100%" align="center" valign="top"><?php include("../includes_FE/FE_mail_header.php"); ?></td>
  </tr>
  <tr> 
    <td align="center" valign="top"><table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td colspan="2"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo ecom_mensaje_compra ?></font></td>
  </tr>
  <tr>
    <td width="50%">&nbsp;</td>
    <td width="50%"></td>
  </tr>
  <tr bgcolor="#F3F3F3">
    <td height="40" colspan="2"><font size="5" face="Arial, Helvetica, sans-serif"><strong>&nbsp;<?php echo ecom_solicitud ?></strong></font></td>
  </tr>
  <tr>
  <?php
		
		$rsf = $conn->Execute("SELECT * FROM " . preDB . "usuarios," . preDB . "usuarios_traduccion WHERE " . preDB . "usuarios.id_usuario = " . preDB . "usuarios_traduccion.id_usuario AND " . preDB . "usuarios.id_usuario = " . $_SESSION['sess_id_usuario_FE']);
		$arrDatosf = split("\[_VSD_\]",$rsf->fields['dato']);
		
		?>
    <td valign="top">
      <table width="100%"  border="0" cellspacing="0" cellpadding="0">
        <tr bgcolor="#E5E5E5">
          <td colspan="2"><strong><font size="3" face="Verdana, Arial, Helvetica, sans-serif"><?php echo ecom_direccion_pago ?></font></strong></td>
        </tr>
        <tr>
          <td width="19%">&nbsp;</td>
          <td width="81%">&nbsp;</td>
        </tr>
        <tr>
          <td></td>
          <td><strong><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $rsf->fields['nombre'] . " " . $rsf->fields['apellido'] ?></font></strong></td>
        </tr>
        <?php
		while(list($ip,$vp)=each($arrDatosf)){
		?>
        <tr>
          <td></td>
          <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $vp ?></font></td>
        </tr>
        <?php
		
		}
		
		?>
        <tr>
          <td></td>
          <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $rsf->fields['email'] ?></font></td>
        </tr>
      </table>
</td>
	<td valign="top">
	  <table width="100%"  border="0" cellspacing="0" cellpadding="0">
        <tr bgcolor="#E5E5E5">
          <td colspan="2"><strong><font size="3" face="Verdana, Arial, Helvetica, sans-serif"><?php echo ecom_direccion_entrega ?></font></strong>
        </tr>
        <tr>
          <td width="19%">&nbsp;</td>
          <td width="81%">&nbsp;</td>
        </tr>
        <?php
		reset($clientes[0]['fichas'][0]['campos']);
		while(list($is,$vs)=each($clientes[0]['fichas'][0]['campos'])){
		
		?>
        <tr>
          <td></td>
          <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $_SESSION['sess_cliente'][$clientes[0]['fichas'][0]['campos'][$is]['ecomDatoFactura']] ?></font></td>
        </tr>
        <?php
		
		}
		
		?>
        <tr>
          <td></td>
          <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $_SESSION['sess_cliente']['email'] ?></font></td>
        </tr>
      </table>
    </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;    </td>
  </tr>
  <tr bgcolor="#F3F3F3">
    <td><strong><font size="5" face="Arial, Helvetica, sans-serif"><?php echo ecom_forma_pago ?></font></strong></td>
    <td>&nbsp;</td>
  </tr>
  <tr valign="top">
    <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $_SESSION['sess_cliente']['formaPago'] ?></font></td>
    <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif">&nbsp;</font></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr bgcolor="#F3F3F3">
    <td><strong><font size="5" face="Arial, Helvetica, sans-serif"><?php echo ecom_detalles ?></font></strong></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td colspan="2">
      <table width="100%"  border="0" cellspacing="0" cellpadding="0">
	<tr bgcolor="#E5E5E5">
    <td><strong><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo ecom_cantidad ?></font></strong></td>
    <td><strong><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo ecom_nombre ?></font></strong></td>
    <td align="right"><strong><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo ecom_precio_unitario ?></font></strong></td>
    <td align="right"><strong><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo ecom_precio_total ?></font></strong></td>
  </tr>
  <?php
  if(!empty($carrito->cantItems)){
  $carro = $carrito->carro;
  $total = 0;
  while(list($i,$v)=each($carro['items'])){
  ?>
  <tr>
    <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $carro['items'][$i]['cantidad'] ?></font></td>
    <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $carro['items'][$i]['nombre'] ?></font></td>
    <td align="right"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $carro['moneda'] . " " . number_format($carro['items'][$i]['punitario'],2,".","") ?></font></td>
    <td align="right"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $carro['moneda'] . " " . (number_format(($carro['items'][$i]['punitario'] * $carro['items'][$i]['cantidad']),2,".","")) ?> 
	<?php 
	
	
	$total += ($carro['items'][$i]['punitario'] * $carro['items'][$i]['cantidad']);
	
	?>
    </font></td>
  </tr>
  <?php
  } //fin while
  }else{ // si no hay elementos
  ?>
  <tr align="center">
    <td height="40" colspan="4"><strong><font color="#FF0000" size="2" face="Arial, Helvetica, sans-serif"><?php echo ecom_no_items ?></font></strong></td>
  </tr>
  <?php
  }
  
  ?>
  <tr bgcolor="#F3F3F3">
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td align="right"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo ecom_subtotal ?>:&nbsp; </font></td>
    <td align="right"><strong><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo number_format($total,2,".","") ?></font></strong></td>
  </tr>
  <tr bgcolor="#F3F3F3">
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <?php
  
  if(!empty($skin["gastosEnvio"])){
  ?>
  <tr bgcolor="#F3F3F3">
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td align="right"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo ecom_costo_envio ?>:&nbsp; </font></td>
    <td align="right"><strong><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo number_format($skin["gastosEnvio"],2,".","") ?></font></strong></td>
  </tr>
  <?php
  
	$total += $skin["gastosEnvio"];
  }
  
  ?>
  <tr bgcolor="#F3F3F3">
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td align="right"><strong><font size="3" face="Verdana, Arial, Helvetica, sans-serif"><?php echo ecom_total ?>:&nbsp; </font></strong></td>
    <td align="right"><strong><font size="3" face="Verdana, Arial, Helvetica, sans-serif"><?php echo number_format($total,2,".","") ?></font></strong></td>
  </tr>
  <tr bgcolor="#F3F3F3">
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
    </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td colspan="2"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong><?php echo ecom_mensaje_compra_id ?> <font size="4"><?php echo $id_compra ?></font> </strong></font></td>
  </tr>
  <tr>
    <td colspan="2"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo ecom_mensaje_compra_pie ?></font></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table></td>
  </tr>
  <tr>
    <td align="center" valign="top"><?php include("../includes_FE/FE_mail_pie.php"); ?></td>
  </tr>
</table><?php

$rsf->Close();


$buffer = ob_get_contents();
ob_end_clean ();


//echo $buffer;

?>