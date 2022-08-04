<?php
function setDateTime($date, $time) {
    if (empty($date) || ($date === "00/00/0000")) {
        return NULL;
    }
    return formata_data_banco($date).' '.$time;
}

try {
	$tela = secure($tela);
	$id_cliente =  $idCliente;

	if(empty($id)) {
		$stCadastro = Conexao::chamar()->prepare("INSERT INTO copa_comcam 
		                                                  SET id_cliente = :id_cliente,
		                                                      descricao = :descricao,
															  link_aplicativo = :link_aplicativo,
		                                                      artigo = :artigo");
		$stCadastro->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
		$stCadastro->bindValue("descricao", $descricao, PDO::PARAM_STR);
		$stCadastro->bindValue("link_aplicativo", $link_aplicativo, PDO::PARAM_STR);
		$stCadastro->bindValue("artigo", $artigo, PDO::PARAM_STR);
        $cadastro = $stCadastro->execute();

		if($cadastro) {
			$id = Conexao::chamar()->lastInsertId();
			$upFoto = true;
			$upAnexo = false;
			$upVideo = false;
			$upLink = false;
      $upTabela = "copa_comcam";
      $upRel = "id_artigo";
			include_once "$root/privado/sistema/classes/includes/upload.php";

			logAcesso("I", $tela, $id);
			echo "<script>alerta('$caminhoTela', 'Registro cadastrado com sucesso', 'success');</script>";
		} else {
			echo alerta("danger", "<i class=\"fa fa-ban\"></i> Não foi possível cadastrar o registro.");
		}
	} else {
		$stCadastro = Conexao::chamar()->prepare("UPDATE copa_comcam 
		                                             SET descricao = :descricao,
													 	 link_aplicativo = :link_aplicativo,
		                                                 artigo = :artigo
												   WHERE id = :id
												     AND id_cliente = :id_cliente ");
		$stCadastro->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
        $stCadastro->bindValue("descricao", $descricao, PDO::PARAM_STR);
		$stCadastro->bindValue("link_aplicativo", $link_aplicativo, PDO::PARAM_STR);
        $stCadastro->bindValue("artigo", $artigo, PDO::PARAM_STR);
		$stCadastro->bindValue("id", $id, PDO::PARAM_INT);
		$cadastro = $stCadastro->execute();

		if($cadastro) {
			$upFoto = true;
			$upAnexo = false;
			$upVideo = false;
			$upLink = false;
			$upTabela = "copa_comcam";
			$upRel = "id_artigo";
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