<?php
try {
	$tela = secure($tela);
	$id_cliente =  $idCliente;

	if(empty($id)) {
		$stCadastro = Conexao::chamar()->prepare("INSERT INTO engenharia_projeto 
		                                                  SET id_cliente = :id_cliente,
		                                                      titulo = :titulo,
		                                                      artigo = :artigo,
															  data_criacao = :data_criacao,
															  id_usuario = :id_usuario");
		$stCadastro->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
		$stCadastro->bindValue("titulo", $titulo, PDO::PARAM_STR);
		$stCadastro->bindValue("artigo", $artigo, PDO::PARAM_STR);
		$stCadastro->bindValue("data_criacao", date('Y/m/d H:i'), PDO::PARAM_STR);
		$stCadastro->bindValue("id_usuario", $buscaAdministrador['id'], PDO::PARAM_STR);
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

		$buscaParecer = Conexao::chamar()->prepare("SELECT * FROM engenharia_projeto_parecer 
		                                                  	WHERE id_projeto = :id_projeto");

		$buscaParecer->bindValue("id_projeto", $id, PDO::PARAM_STR);
		$buscaParecer->execute();
		$busca = $buscaParecer->fetch(PDO::FETCH_ASSOC);

		if ($busca == false) {
			$stParecer = Conexao::chamar()->prepare("INSERT INTO engenharia_projeto_parecer 
		                                                  SET id_projeto = :id_projeto,
														  	  parecer = :parecer,
															  descricao = :descricao");
			$stParecer->bindValue("id_projeto", $id, PDO::PARAM_STR);
			$stParecer->bindValue("parecer", $parecer, PDO::PARAM_STR);
			$stParecer->bindValue("descricao", $descricao, PDO::PARAM_STR);
			$objParecer = $stParecer->execute();

			$stDataParecer = Conexao::chamar()->prepare("UPDATE engenharia_projeto
															SET data_parecer = :data_parecer
															WHERE id = :id");
			$stDataParecer->bindValue("data_parecer", date('Y/m/d H:i'), PDO::PARAM_STR);	
			$stDataParecer->bindValue("id", $id, PDO::PARAM_INT);										  
			$stDataParecer->execute();
		} else {
			$stCadastro = Conexao::chamar()->prepare("UPDATE engenharia_projeto_parecer 
																SET parecer = :parecer,
																	descricao = :descricao
																WHERE id_projeto = :id_projeto ");
			$stCadastro->bindValue("parecer", $parecer, PDO::PARAM_STR);
			$stCadastro->bindValue("descricao", $descricao, PDO::PARAM_STR);
			$stCadastro->bindValue("id_projeto", $id, PDO::PARAM_INT);
			$cadastro = $stCadastro->execute();

			$stDataParecer = Conexao::chamar()->prepare("UPDATE engenharia_projeto
															SET data_parecer = :data_parecer
															WHERE id = :id");
			$stDataParecer->bindValue("data_parecer", date('Y/m/d H:i'), PDO::PARAM_STR);	
			$stDataParecer->bindValue("id", $id, PDO::PARAM_INT);										  
			$stDataParecer->execute();
		}

		$stCadastro = Conexao::chamar()->prepare("UPDATE engenharia_projeto 
		                                             SET titulo = :titulo,
													  	 artigo = :artigo
												   WHERE id = :id
												     AND id_cliente = :id_cliente ");
		$stCadastro->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
		$stCadastro->bindValue("titulo", $titulo, PDO::PARAM_STR);
		$stCadastro->bindValue("artigo", $artigo, PDO::PARAM_STR);
		$stCadastro->bindValue("id", $id, PDO::PARAM_INT);
		$cadastro = $stCadastro->execute();


		if ($cadastro || $objParecer) {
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
	echo "<script>console.log('Erro: " . addslashes($e->getMessage()) . "')</script>";
}
