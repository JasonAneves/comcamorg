<?php
try {
	$tela = secure($tela);
	$id_cliente =  $idCliente;

	$stArquivo = Conexao::chamar()->prepare("SELECT prefeito_foto, 
													vice_foto,
													brasao,
													mapa
											   FROM municipio_associado
											  WHERE id = :id
												AND status_registro = :status_registro");
	$stArquivo->bindValue("id", $id, PDO::PARAM_INT);
	$stArquivo->bindValue("status_registro", 'A', PDO::PARAM_STR);
	$stArquivo->execute();
	$buscaArquivo = $stArquivo->fetch(PDO::FETCH_ASSOC);

	$up = new Uploader('prefeito_foto');
	$up->setDirectory("$caminhoUploadImagem/$idCliente/");
	$prefeito_foto = $up->uploadFile();
	if ($prefeito_foto == '') {
		$prefeito_foto = $buscaArquivo['prefeito_foto'];
	}

	$up = new Uploader('vice_foto');
	$up->setDirectory("$caminhoUploadImagem/$idCliente/");
	$vice_foto = $up->uploadFile();
	if ($vice_foto == '') {
		$vice_foto = $buscaArquivo['vice_foto'];
	}

	$up = new Uploader('brasao');
	$up->setDirectory("$caminhoUploadImagem/$idCliente/");
	$brasao = $up->uploadFile();
	if ($brasao == '') {
		$brasao = $buscaArquivo['brasao'];
	}

	$up = new Uploader('mapa');
	$up->setDirectory("$caminhoUploadImagem/$idCliente/");
	$mapa = $up->uploadFile();
	if ($mapa == '') {
		$mapa = $buscaArquivo['mapa'];
	}

	if(empty($id)) {
		$stCadastro = Conexao::chamar()->prepare("INSERT INTO municipio_associado 
		                                                  SET id_cliente = :id_cliente,
															  titulo = :titulo,
															  endereco = :endereco,
															  cep = :cep,
															  telefone = :telefone,
															  email = :email,
															  site = :site,
															  mapa = :mapa,
															  brasao = :brasao,
															  prefeito = :prefeito,
															  prefeito_sexo = :prefeito_sexo,
															  prefeito_foto = :prefeito_foto,
															  vice = :vice,
															  vice_sexo = :vice_sexo,
															  vice_foto = :vice_foto,
															  localizacao = :localizacao,
															  artigo = :artigo
															  ");
		$stCadastro->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
		$stCadastro->bindValue("titulo", $titulo, PDO::PARAM_STR);
		$stCadastro->bindValue("endereco", $endereco, PDO::PARAM_STR);
		$stCadastro->bindValue("cep", $cep, PDO::PARAM_STR);
		$stCadastro->bindValue("telefone", $telefone, PDO::PARAM_STR);
		$stCadastro->bindValue("email", $email, PDO::PARAM_STR);
		$stCadastro->bindValue("site", $site, PDO::PARAM_STR);
		$stCadastro->bindValue("mapa", $mapa, PDO::PARAM_STR);
		$stCadastro->bindValue("brasao", $brasao, PDO::PARAM_STR);
		$stCadastro->bindValue("prefeito", $prefeito, PDO::PARAM_STR);
		$stCadastro->bindValue("prefeito_sexo", $prefeito_sexo, PDO::PARAM_STR);
		$stCadastro->bindValue("prefeito_foto", $prefeito_foto, PDO::PARAM_STR);
		$stCadastro->bindValue("vice", $vice, PDO::PARAM_STR);
		$stCadastro->bindValue("vice_sexo", $vice_sexo, PDO::PARAM_STR);
		$stCadastro->bindValue("vice_foto", $vice_foto, PDO::PARAM_STR);
		$stCadastro->bindValue("localizacao", $localizacao, PDO::PARAM_STR);
		$stCadastro->bindValue("artigo", $artigo, PDO::PARAM_STR);
		$cadastro = $stCadastro->execute();

		if($cadastro) {
			$id = Conexao::chamar()->lastInsertId();
			logAcesso("I", $tela, $id);
			echo "<script>alerta('$caminhoTela', 'Registro cadastrado com sucesso', 'success');</script>";
		} else {
			echo alerta("danger", "<i class=\"fa fa-ban\"></i> Não foi possível cadastrar o registro.");
		}
	} else {
		$stCadastro = Conexao::chamar()->prepare("UPDATE municipio_associado
		                                             SET titulo = :titulo,
													 endereco = :endereco,
													 cep = :cep,
													 telefone = :telefone,
													 email = :email,
													 site = :site,
													 mapa = :mapa,
													 brasao = :brasao,
													 prefeito = :prefeito,
													 prefeito_sexo = :prefeito_sexo,
													 prefeito_foto = :prefeito_foto,
													 vice = :vice,
													 vice_sexo = :vice_sexo,
													 vice_foto = :vice_foto,
													 localizacao = :localizacao,
													 artigo = :artigo
												   WHERE id = :id
												     AND id_cliente = :id_cliente ");
		$stCadastro->bindValue("id", $id, PDO::PARAM_INT);
		$stCadastro->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
		$stCadastro->bindValue("titulo", $titulo, PDO::PARAM_STR);
		$stCadastro->bindValue("endereco", $endereco, PDO::PARAM_STR);
		$stCadastro->bindValue("cep", $cep, PDO::PARAM_STR);
		$stCadastro->bindValue("telefone", $telefone, PDO::PARAM_STR);
		$stCadastro->bindValue("email", $email, PDO::PARAM_STR);
		$stCadastro->bindValue("site", $site, PDO::PARAM_STR);
		$stCadastro->bindValue("mapa", $mapa, PDO::PARAM_STR);
		$stCadastro->bindValue("brasao", $brasao, PDO::PARAM_STR);
		$stCadastro->bindValue("prefeito", $prefeito, PDO::PARAM_STR);
		$stCadastro->bindValue("prefeito_sexo", $prefeito_sexo, PDO::PARAM_STR);
		$stCadastro->bindValue("prefeito_foto", $prefeito_foto, PDO::PARAM_STR);
		$stCadastro->bindValue("vice", $vice, PDO::PARAM_STR);
		$stCadastro->bindValue("vice_sexo", $vice_sexo, PDO::PARAM_STR);
		$stCadastro->bindValue("vice_foto", $vice_foto, PDO::PARAM_STR);
		$stCadastro->bindValue("localizacao", $localizacao, PDO::PARAM_STR);
		$stCadastro->bindValue("artigo", $artigo, PDO::PARAM_STR);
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
