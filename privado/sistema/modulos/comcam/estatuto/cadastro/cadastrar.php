<?php
$id = filter_input(INPUT_GET, 'id');
$tabela = 'estatuto';

if($_POST) {
	include_once "includes/02-sqlCadastrar.php";
}

if($servico == 'alterar') {
	try {
		$stObject = Conexao::chamar()->prepare("SELECT $tabela.*
												  FROM $tabela
												 WHERE $tabela.id = :id
												   AND $tabela.status_registro = :status_registro
												   AND $tabela.id_cliente = :id_cliente");
		$stObject->bindValue("id", $id, PDO::PARAM_INT);
		$stObject->bindValue("status_registro", 'A', PDO::PARAM_STR);
		$stObject->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
		$stObject->execute();
		$object = $stObject->fetch(PDO::FETCH_ASSOC);

		if(filter_input(INPUT_GET, 'id_excluir')) {
			include_once "$root/privado/sistema/classes/includes/excluir.php";
			excluir($_REQUEST['id_excluir'], "estatuto");
		}

	} catch (PDOException $e) {
		echo alerta("danger", "<i class=\"fa fa-ban\"></i> N&atilde;o foi poss&iacute;vel carregar o registro.");
		echo "<script>console.log('Erro: ".addslashes($e->getMessage())."')</script>";
	}
} else {
	$object['descricao'] = '';
}

$tabelaAnexo = "estatuto_anexo";
$relacionamentoTabelaAnexo = "estatuto";
include "includes/01-form.php";
?>
