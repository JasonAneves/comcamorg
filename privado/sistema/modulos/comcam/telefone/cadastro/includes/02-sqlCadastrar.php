<?php
try {
	$tela = secure($tela);
	$id_cliente =  $idCliente;


	if(empty($id)) {
		$stCadastro = Conexao::chamar()->prepare("INSERT INTO telefone 
		                                                  SET id_cliente = :id_cliente,
		                                                      descricao = :descricao,
															  telefone = :telefone");
		$stCadastro->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
		$stCadastro->bindValue("descricao", $descricao, PDO::PARAM_STR);
		$stCadastro->bindValue("telefone", $telefone, PDO::PARAM_STR);
        $cadastro = $stCadastro->execute();

		if($cadastro) {
			$id = Conexao::chamar()->lastInsertId();
			$upTabela = "telefone";
			$upRel = "id_telefone";

			logAcesso("I", $tela, $id);
			echo "<script>alerta('$caminhoTela', 'Registro cadastrado com sucesso', 'success');</script>";
		} else {
			echo alerta("danger", "<i class=\"fa fa-ban\"></i> Não foi possível cadastrar o registro.");
		}
	} else {
		$stCadastro = Conexao::chamar()->prepare("UPDATE telefone 
		                                             SET descricao = :descricao,
														 telefone = :telefone
												   WHERE id = :id
												     AND id_cliente = :id_cliente ");
		$stCadastro->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
		$stCadastro->bindValue("descricao", $descricao, PDO::PARAM_STR);
		$stCadastro->bindValue("telefone", $telefone, PDO::PARAM_STR);
		$cadastro = $stCadastro->execute();

		if($cadastro) {
			$upTabela = "telefone";
			$upRel = "id_telefone";

			logAcesso("A", $tela, $id);
			echo "<script>alerta('$caminhoTela', 'Registro alterado com sucesso', 'success');</script>";
		} else {
			echo alerta("danger", "<i class=\"fa fa-ban\"></i> Não foi possível alterar o registro.");
		}
	}
} catch (PDOException $e) {
	echo "<script>console.log('Erro: ".addslashes($e->getMessage())."')</script>";
}
