<?php
try {
	$tela = secure($tela);
	$id_cliente =  $idCliente;

	$stArquivo = Conexao::chamar()->prepare("SELECT foto
											   FROM presidente
											  WHERE id = :id
												AND status_registro = :status_registro");
	$stArquivo->bindValue("id", $id, PDO::PARAM_INT);
	$stArquivo->bindValue("status_registro", 'A', PDO::PARAM_STR);
	$stArquivo->execute();
	$buscaArquivo = $stArquivo->fetch(PDO::FETCH_ASSOC);

	$up = new Uploader('foto');
	$up->setDirectory("$caminhoUploadImagem/$idCliente/");
	$foto = $up->uploadFile();
	if ($foto == '') {
		$foto = $buscaArquivo['foto'];
	}

	if(empty($id)) {
		$stCadastro = Conexao::chamar()->prepare("INSERT INTO presidente 
		                                                  SET id_cliente = :id_cliente,
															  nome = :nome,
															  cidade = :cidade,
															  mandato = :mandato,
															  email = :email,
															  foto = :foto");
		$stCadastro->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
		$stCadastro->bindValue("nome", $nome, PDO::PARAM_STR);
		$stCadastro->bindValue("cidade", $cidade, PDO::PARAM_STR);
		$stCadastro->bindValue("mandato", $mandato, PDO::PARAM_STR);
		$stCadastro->bindValue("email", $email, PDO::PARAM_STR);
		$stCadastro->bindValue("foto", $foto, PDO::PARAM_STR);
		$cadastro = $stCadastro->execute();

		if($cadastro) {
			$id = Conexao::chamar()->lastInsertId();
			logAcesso("I", $tela, $id);
			echo "<script>alerta('$caminhoTela', 'Registro cadastrado com sucesso', 'success');</script>";
		} else {
			echo alerta("danger", "<i class=\"fa fa-ban\"></i> Não foi possível cadastrar o registro.");
		}
	} else {
		$stCadastro = Conexao::chamar()->prepare("UPDATE presidente 
		                                             SET nome = :nome,
													 	 cidade = :cidade,
														 mandato = :mandato,
														 email = :email,
														 foto = :foto
												   WHERE id = :id
												     AND id_cliente = :id_cliente ");
		$stCadastro->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
		$stCadastro->bindValue("nome", $nome, PDO::PARAM_STR);
		$stCadastro->bindValue("cidade", $cidade, PDO::PARAM_STR);
		$stCadastro->bindValue("mandato", $mandato, PDO::PARAM_STR);
		$stCadastro->bindValue("email", $email, PDO::PARAM_STR);
		$stCadastro->bindValue("foto", $foto, PDO::PARAM_STR);
		$stCadastro->bindValue("id", $id, PDO::PARAM_INT);
		$cadastro = $stCadastro->execute();

		if($cadastro) {
			logAcesso("A", $tela, $id);
			echo "<script>alerta('$caminhoTela', 'Registro alterado com sucesso', 'success');</script>";
		} else {
			echo alerta("danger", "<i class=\"fa fa-ban\"></i> Não foi possível alterar o registro.");
		}
	}
} catch (PDOException $e) {
	echo "<script>console.log('Erro: ".addslashes($e->getMessage())."')</script>";
}
