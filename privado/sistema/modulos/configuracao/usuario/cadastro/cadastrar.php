<?php
$id = filter_input(INPUT_GET, 'id');

if($servico == 'alterar') {
	try {
		$stObject = Conexao::chamar()->prepare("SELECT usuario.*, municipio.nome
												FROM usuario usuario
												LEFT JOIN municipio municipio 
												ON usuario.id_municipio = municipio.id
												WHERE usuario.id = :id
												AND usuario.status_registro = :status_registro
												AND usuario.id_cliente = :id_cliente");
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
	$verifica_email = filter_input(INPUT_POST, 'verifica_email');
	$usuario_encontrado = filter_input(INPUT_POST, 'usuario_encontrado');
	$confirma_senha = filter_input(INPUT_POST, 'confirma_senha');
	$object['id_cliente'] = '';
	$object['usuario'] = '';
	$object['senha'] = '';
	$object['email'] = '';
	$object['telefone'] = '';
	$object['master'] = '';
	$object['permissao_log'] = '';
	$object['foto'] = '';
	$object['data_validade'] = '';
	$object['recupera_senha'] = '';
	$object['alterar_senha'] = '';
	$object['nome'] = '';
	$object['id_municipio'] = '';
	
}

if($_POST) {
	include_once "includes/02-sqlCadastrar.php";
}

include "includes/01-form.php";
?>
