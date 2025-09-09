<?php
try {
	$tela = secure($tela);
	$id_cliente =  $idCliente;

	$stArquivo = Conexao::chamar()->prepare("SELECT logo
											   FROM cliente
											  WHERE id = :id
												AND status_registro = :status_registro
												AND id = :id");
	$stArquivo->bindValue("id", $idCliente, PDO::PARAM_INT);
	$stArquivo->bindValue("status_registro", 'A', PDO::PARAM_STR);
	$stArquivo->bindValue("id", $idCliente, PDO::PARAM_INT);
	$stArquivo->execute();
	$buscaArquivo = $stArquivo->fetch(PDO::FETCH_ASSOC);

	$up = new Uploader('logo');
	$up->setDirectory("$caminhoUploadImagem/$idCliente/");
	$logo = $up->uploadFile();
	if($logo == ''){
		$logo = $buscaArquivo['logo'];
	}


		$stCadastro = Conexao::chamar()->prepare("UPDATE cliente 
													 SET id_municipio = :id_municipio,
														 razao_social = :razao_social,
														 nome_fantasia = :nome_fantasia,
														 cnpj = :cnpj,
														 logo = :logo
												   WHERE id = :id");
		$stCadastro->bindValue("id_municipio", $id_municipio, PDO::PARAM_STR);
		$stCadastro->bindValue("razao_social", $razao_social, PDO::PARAM_STR);
		$stCadastro->bindValue("nome_fantasia", $nome_fantasia, PDO::PARAM_STR);
		$stCadastro->bindValue("cnpj", $cnpj, PDO::PARAM_STR);
		$stCadastro->bindValue("logo", $logo, PDO::PARAM_STR);
		$stCadastro->bindValue("id", $idCliente, PDO::PARAM_INT);
		$cadastro = $stCadastro->execute();

		$stCadastroConfiguracao = Conexao::chamar()->prepare("UPDATE cliente_configuracao 
																 SET endereco = :endereco,
																	 complemento = :complemento,
																	 bairro = :bairro,
																	 cep = :cep,
																	 email = :email,
																	 telefone = :telefone,
																	 telefone2 = :telefone2,
																	 facebook = :facebook,
																	 instagram = :instagram
															   WHERE id = :id");
		$stCadastroConfiguracao->bindValue("endereco", $endereco, PDO::PARAM_STR);
		$stCadastroConfiguracao->bindValue("complemento", $complemento, PDO::PARAM_STR);
		$stCadastroConfiguracao->bindValue("bairro", $bairro, PDO::PARAM_STR);
		$stCadastroConfiguracao->bindValue("cep", $cep, PDO::PARAM_STR);
		$stCadastroConfiguracao->bindValue("email", $email, PDO::PARAM_STR);
		$stCadastroConfiguracao->bindValue("telefone", $telefone, PDO::PARAM_STR);
		$stCadastroConfiguracao->bindValue("telefone2", $telefone2, PDO::PARAM_STR);
		$stCadastroConfiguracao->bindValue("facebook", $facebook, PDO::PARAM_STR);
		$stCadastroConfiguracao->bindValue("instagram", $instagram, PDO::PARAM_STR);
		$stCadastroConfiguracao->bindValue("id", $idCliente, PDO::PARAM_INT);
		$cadastro = $stCadastroConfiguracao->execute();

		if($cadastro) {
			logAcesso("A", $tela, $idCliente);
			echo "<script>alerta('$caminhoTela', 'Registro alterado com sucesso', 'success');</script>";
		} else {
			echo alerta("danger", "<i class=\"fa fa-ban\"></i> Não foi possível alterar o registro.");
		}


	
} catch (PDOException $e) {
	echo "<script>console.log('Erro: ".addslashes($e->getMessage())."')</script>";
}