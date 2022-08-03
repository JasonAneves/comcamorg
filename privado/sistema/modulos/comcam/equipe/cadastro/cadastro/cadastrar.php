<?php
$id 				= filter_input(INPUT_GET, 'id');
$tabela             = 'equipe';
$tabelacargo        = 'equipe_cargo';

if($_POST) {
	include_once "includes/02-sqlCadastrar.php";
}

if($servico == 'alterar') {
	try {
		$stObject = Conexao::chamar()->prepare("SELECT $tabela.*,
													   $tabelacargo.descricao AS cargo
												  FROM $tabela
											 LEFT JOIN $tabelacargo ON $tabela.id_cargo = $tabelacargo.id
												 WHERE $tabela.id 							    = :id
												   AND $tabela.status_registro 					= :status_registro
												   AND $tabela.id_cliente                       = :id_cliente");
		$stObject->bindValue("id", $id, PDO::PARAM_INT);
		$stObject->bindValue("status_registro", 'A', PDO::PARAM_STR);
		$stObject->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
		$stObject->execute();
		$object = $stObject->fetch(PDO::FETCH_ASSOC);
	} catch (PDOException $e) {
		echo alerta("danger", "<i class=\"fa fa-ban\"></i> N&atilde;o foi poss&iacute;vel carregar o registro.");
		echo "<script>console.log('Erro: ".addslashes($e->getMessage())."')</script>";
	}
} else {
	$object['id_cargo'] = '';
	$object['cargo'] = '';
	$object['nome'] = '';
	$object['telefone'] = '';
	$object['ramal'] = '';
	$object['email'] = '';
	$object['foto'] = '';
}

include "includes/01-form.php";
