<?php
$id = filter_input(INPUT_GET, 'id');

if($_POST) {
	include_once "includes/02-sqlCadastrar.php";
}

if($servico == 'alterar') {
	$disabled = true ;
	try {
		$stObject = Conexao::chamar()->prepare("SELECT ep.*, epp.*
												  FROM engenharia_projeto ep
												  LEFT JOIN engenharia_projeto_parecer epp
												  ON epp.id_projeto = ep.id
												 WHERE ep.id = :id
												   AND ep.status_registro = :status_registro
												   AND ep.id_cliente = :id_cliente");
		$stObject->bindValue("id", $id, PDO::PARAM_INT);
		$stObject->bindValue("status_registro", 'A', PDO::PARAM_STR);
		$stObject->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
		$stObject->execute();
		$object = $stObject->fetch(PDO::FETCH_ASSOC);

		if(filter_input(INPUT_GET, 'id_excluir')) {
			include_once "$root/privado/sistema/classes/includes/excluir.php";
			excluir($_REQUEST['id_excluir'], "engenharia_projeto");
		}

	} catch (PDOException $e) {
		echo alerta("danger", "<i class=\"fa fa-ban\"></i> N&atilde;o foi poss&iacute;vel carregar o registro.");
		echo "<script>console.log('Erro: ".addslashes($e->getMessage())."')</script>";
	}

	
} else {
	$object['titulo'] = '';
	$object['artigo'] = '';
	$object['descricao'] = '';
	$object['parecer'] = '';
	
}

$tabelaAnexo = "engenharia_projeto_anexo";
$relacionamentoTabelaAnexo = "engenharia_projeto";
$tabelaFoto = "engenharia_projeto_foto";
$relacionamentoTabelaFoto = "engenharia_projeto";
include "includes/01-form.php";
?>
