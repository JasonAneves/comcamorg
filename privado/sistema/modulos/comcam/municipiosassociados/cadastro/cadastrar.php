<?php
$id = filter_input(INPUT_GET, 'id');

if($_POST) {
	include_once "includes/02-sqlCadastrar.php";
}

if($servico == 'alterar') {
	try {
		$stObject = Conexao::chamar()->prepare("SELECT *
												  FROM municipio_associado
												 WHERE id = :id
												   AND status_registro = :status_registro
												   AND id_cliente = :id_cliente");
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
	$object['titulo'] = '';
	$object['endereco'] = '';
	$object['cep'] = '';
	$object['telefone'] = '';
	$object['email'] = '';
	$object['site'] = '';
	$object['mapa'] = '';
	$object['brasao'] = '';
	$object['prefeito'] = '';
	$object['prefeito_sexo'] = '';
	$object['prefeito_foto'] = '';
	$object['vice'] = '';
	$object['vice_sexo'] = '';
	$object['vice_foto'] = '';
	$object['localizacao'] = '';
	$object['artigo'] = '';
}

include "includes/01-form.php";