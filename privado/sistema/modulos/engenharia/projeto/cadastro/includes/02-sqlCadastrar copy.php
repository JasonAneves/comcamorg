<?php
try {
	$tela = secure($tela);
	$id_cliente =  $idCliente;

	if(empty($id)) {
		$stCadastro = Conexao::chamar()->prepare("INSERT INTO engenharia_projeto 
		                                                  SET id_cliente = :id_cliente,
		                                                      titulo = :titulo,
															  parecer = :parecer,
		                                                      artigo = :artigo,
															  descricao = :descricao,
															  id_usuario = :id_usuario");
		$stCadastro->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
		$stCadastro->bindValue("titulo", $titulo, PDO::PARAM_STR);
		$stCadastro->bindValue("artigo", $artigo, PDO::PARAM_STR);
		$stCadastro->bindValue("descricao", $descricao, PDO::PARAM_STR);
		$stCadastro->bindValue("id_usuario", $buscaAdministrador['id'], PDO::PARAM_INT);
		$cadastro = $stCadastro->execute();

		if($cadastro) {
			$id = Conexao::chamar()->lastInsertId();
			$upFoto = true;
			$upAnexo = true;
			$upVideo = false;
			$upLink = false;
			$upTabela = "engenharia_projeto";
			$upRel = "id_engenharia_projeto";
			include_once "$root/privado/sistema/classes/includes/upload.php";

			logAcesso("I", $tela, $id);
			echo "<script>alerta('$caminhoTela', 'Registro cadastrado com sucesso', 'success');</script>";
		} else {
			echo alerta("danger", "<i class=\"fa fa-ban\"></i> Não foi possível cadastrar o registro.");
		}
	} else {
		$stCadastro = Conexao::chamar()->prepare("UPDATE engenharia_projeto 
		                                             SET titulo = :titulo,
													  	 artigo = :artigo,
														 parecer = :parecer,
														 descricao = :descricao,
														 id_usuario = :id_usuario
												   WHERE id = :id
												     AND id_cliente = :id_cliente ");
		$stCadastro->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
		$stCadastro->bindValue("titulo", $titulo, PDO::PARAM_STR);
		$stCadastro->bindValue("artigo", $artigo, PDO::PARAM_STR);
		$stCadastro->bindValue("parecer", isset($parecer) ? 'S' : 'N', PDO::PARAM_STR);
		$stCadastro->bindValue("descricao", $descricao, PDO::PARAM_STR);
		$stCadastro->bindValue("id_usuario", $buscaAdministrador['id'], PDO::PARAM_INT);
		$stCadastro->bindValue("id", $id, PDO::PARAM_INT);
		$cadastro = $stCadastro->execute();
		var_dump($cadastro);

		if($cadastro) {
			$upFoto = true;
			$upAnexo = true;
			$upVideo = false;
			$upLink = false;
			$upTabela = "engenharia_projeto";
			$upRel = "id_engenharia_projeto";
			include_once "$root/privado/sistema/classes/includes/upload.php";

			logAcesso("A", $tela, $id);
			echo "<script>alerta('$caminhoTela', 'Registro alterado com sucesso', 'success');</script>";
		} else {
			echo alerta("danger", "<i class=\"fa fa-ban\"></i> Não foi possível alterar o registro.");
		}
	}
} catch (PDOException $e) {
	echo "<script>console.log('Erro: ".addslashes($e->getMessage())."')</script>";
}