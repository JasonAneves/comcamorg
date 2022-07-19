<?php
include "../../../../privado/config_cliente.php";
include "../../../../privado/sistema/conexao.php";

$stRecupera = Conexao::chamar()->prepare("UPDATE $tabela SET status_registro = 'A' WHERE id = :id");
$stRecupera->bindValue("id", $id, PDO::PARAM_INT);
$recupera = $stRecupera->execute();

if ($recupera) {
	logAcesso("R", $tela, $id);
	echo "sucesso";
} else {
	echo "erro";
}
