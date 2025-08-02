<?
header("Content-Type: multipart/form-data");
header("Content-Disposition: attachment; filename=".urldecode(html_entity_decode($_GET["titulo"])));
header("Pragma: no-cache");
header("Expires: 0");
readfile($_GET["down"]);
?>