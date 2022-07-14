<?php
include"../../../privado/site/conexao.php";

$id_estado = $_REQUEST['id_estado'];
$municipio = retira_acentos($_REQUEST['municipio']);

try{
    $busca = Conexao::chamar()->query("SELECT id FROM municipio WHERE id_estado = '$id_estado' AND nome LIKE '%$municipio%' AND status_registro = 'A'")->fetch();
}
catch (PDOException $e) {

    echo $e;

    echo " <script>console.log('ERRO " . $e . "')</script>";

}

echo $busca["id"];

