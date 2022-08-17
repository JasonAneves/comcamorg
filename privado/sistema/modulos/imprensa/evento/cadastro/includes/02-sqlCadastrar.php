<?php
try {
	$tela = secure($tela);
	$id_cliente =  $idCliente;

	$stArquivo = Conexao::chamar()->prepare("SELECT foto
											   FROM evento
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
		$stCadastro = Conexao::chamar()->prepare("INSERT INTO evento 
		                                                  SET id_cliente = :id_cliente,
		                                                      data = :data,
															  local = :local,
															  valor = :valor_evento,
		                                                      titulo = :titulo,
		                                                      artigo = :artigo,
															  observacao = :observacao,
															  foto = :foto,
															  destaque = :destaque");
		$stCadastro->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
		$stCadastro->bindValue("data", formata_data_banco($data), PDO::PARAM_STR);
		$stCadastro->bindValue("local", $local, PDO::PARAM_STR);
		$stCadastro->bindValue("valor_evento", $valor_evento, PDO::PARAM_STR);
		$stCadastro->bindValue("titulo", $titulo, PDO::PARAM_STR);
		$stCadastro->bindValue("artigo", $artigo, PDO::PARAM_STR);
		$stCadastro->bindValue("observacao", $observacao, PDO::PARAM_STR);
		$stCadastro->bindValue("foto", $foto, PDO::PARAM_STR);
		$stCadastro->bindValue("destaque", isset($destaque) ? 'S' : 'N', PDO::PARAM_STR);
        $cadastro = $stCadastro->execute();

		if($cadastro) {
			$id = Conexao::chamar()->lastInsertId();
			$upFoto = true;
			$upVideo = true;
			$upAnexo = false;
			$upLink = false;
			$upTabela = "evento";
			$upRel = "id_evento";
			include_once "$root/privado/sistema/classes/includes/upload.php";

			logAcesso("I", $tela, $id);
			echo "<script>alerta('$caminhoTela', 'Registro cadastrado com sucesso', 'success');</script>";
		} else {
			echo alerta("danger", "<i class=\"fa fa-ban\"></i> Não foi possível cadastrar o registro.");
		}
	} else {
		$stCadastro = Conexao::chamar()->prepare("UPDATE evento 
		                                             SET data = :data,
														 local = :local,
														 valor = :valor_evento,
		                                                 titulo = :titulo,
		                                                 artigo = :artigo,
														 observacao = :observacao,
														 foto = :foto,
														 destaque = :destaque
												   WHERE id = :id
												     AND id_cliente = :id_cliente ");
		$stCadastro->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
		$stCadastro->bindValue("data", formata_data_banco($data), PDO::PARAM_STR);
		$stCadastro->bindValue("local", $local, PDO::PARAM_STR);
		$stCadastro->bindValue("valor_evento", $valor_evento, PDO::PARAM_STR);
		$stCadastro->bindValue("titulo", $titulo, PDO::PARAM_STR);
		$stCadastro->bindValue("artigo", $artigo, PDO::PARAM_STR);
		$stCadastro->bindValue("observacao", $observacao, PDO::PARAM_STR);
		$stCadastro->bindValue("foto", $foto, PDO::PARAM_STR);
		$stCadastro->bindValue("destaque", isset($destaque) ? 'S' : 'N', PDO::PARAM_STR);
		$stCadastro->bindValue("id", $id, PDO::PARAM_INT);
		$cadastro = $stCadastro->execute();


		if(isset($_POST['destaque'])){
			$listaCheckbox = $_POST['destaque'];
		
			foreach ($listaCheckbox as $destaque) {
				echo $destaque;
				//aqui você salva no seu banco
			}
		}
		
	
		
		if($cadastro) {
			$upFoto = true;
			$upVideo = true;
			$upAnexo = false;
			$upLink = false;
			$upTabela = "evento";
			$upRel = "id_evento";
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
