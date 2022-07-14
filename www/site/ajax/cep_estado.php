<?php
include "../../../privado/site/conexao.php";

$uf = $_REQUEST['uf'];

$estado = Conexao::chamar()->query("SELECT id FROM estado WHERE uf = '$uf' AND status_registro = 'A'")->fetch();

echo $estado["id"];
?>