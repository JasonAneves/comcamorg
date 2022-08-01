<?php
try {
	$tela = secure($tela);
	$id_cliente =  $idCliente;

	if(empty($id)) {
		$stCadastro = Conexao::chamar()->prepare("INSERT INTO $tabela 
		                                                  SET id_cliente = :id_cliente,
														  	  id_categoria = :id_categoria,
														  	  id_subcategoria = :id_subcategoria,
															  descricao = :descricao");
		$stCadastro->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
		$stCadastro->bindValue("id_categoria", $id_categoria, PDO::PARAM_INT);
		$stCadastro->bindValue("id_subcategoria", empty($id_subcategoria) ? NULL : $id_subcategoria, PDO::PARAM_INT);
		$stCadastro->bindValue("descricao", $descricao, PDO::PARAM_STR);
		$cadastro = $stCadastro->execute();

		if($cadastro) {
			$id = Conexao::chamar()->lastInsertId();
			$upAnexo = true;
			$upTabela = "transparencia";
			$upRel = "id_transparencia";
			include_once "$root/privado/sistema/classes/includes/upload.php";

			logAcesso("I", $tela, $id);
			echo "<script>alerta('$caminhoTela', 'Registro cadastrado com sucesso', 'success');</script>";
		} else {
			echo alerta("danger", "<i class=\"fa fa-ban\"></i> Não foi possível cadastrar o registro.");
		}
	} else {
		$stCadastro = Conexao::chamar()->prepare("UPDATE $tabela 
		                                             SET id_categoria = :id_categoria,
													 	 id_subcategoria = :id_subcategoria,
													 	 descricao = :descricao
												   WHERE id = :id
												     AND id_cliente = :id_cliente ");
		$stCadastro->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
		$stCadastro->bindValue("id_categoria", $id_categoria, PDO::PARAM_INT);
		$stCadastro->bindValue("id_subcategoria", empty($id_subcategoria) ? NULL : $id_subcategoria, PDO::PARAM_INT);
		$stCadastro->bindValue("descricao", $descricao, PDO::PARAM_STR);
		$stCadastro->bindValue("id", $id, PDO::PARAM_INT);
		$cadastro = $stCadastro->execute();

		if($cadastro) {
			$upAnexo = true;
			$upTabela = "transparencia";
			$upRel = "id_transparencia";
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
