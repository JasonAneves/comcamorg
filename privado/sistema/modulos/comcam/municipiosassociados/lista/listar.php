<?php
$idExcluir = isset($_REQUEST['id_excluir']);
$tabela = "municipio_associado";

if ($idExcluir) {
	include_once "$root/privado/sistema/classes/includes/excluir.php";
	excluir($_REQUEST['id_excluir'], $tabela);
}
?>

<div class="conteudo">

	<?php include "includes/01-search.php" ?>

	<form id="form_lista" name="form_lista" action="<?= $caminhoTela ?>" method="POST" onsubmit="return excluirVarios();">
		<div class="card-list">
			<?php
			$page = isset($p) ? $p : 1;
			$max = 15;
			$firstPage = $max * ($page - 1);
			$link = $caminhoTela;

			try {
				$sql = "SELECT *
						  FROM $tabela
						 WHERE status_registro = :status_registro
						   AND id_cliente = :id_cliente ";

				$vetor['id_cliente'] = $idCliente;

				if ($idUsuarioMaster && $statusRegistro == "I") {
					$vetor["status_registro"] = "I";
					$link .= "&status_registro=I";
				} else $vetor["status_registro"] = "A";

				if ($titulo != "") {
					$sql .= "AND titulo LIKE :titulo ";
					$vetor['titulo'] = "%$titulo%";
					$link .= "&titulo=" . urlencode($titulo);
				}

				if ($endereco != "") {
					$sql .= "AND endereco LIKE :endereco ";
					$vetor['endereco'] = "%$endereco%";
					$link .= "&endereco=" . urlencode($endereco);
				}

				if ($cep != "") {
					$sql .= "AND cep LIKE :cep ";
					$vetor['cep'] = "%$cep%";
					$link .= "&cep=" . urlencode($cep);
				}

				if ($telefone != "") {
					$sql .= "AND telefone LIKE :telefone ";
					$vetor['telefone'] = "%$telefone%";
					$link .= "&telefone=" . urlencode($telefone);
				}

				if ($email != "") {
					$sql .= "AND email LIKE :email ";
					$vetor['email'] = "%$email%";
					$link .= "&email=" . urlencode($email);
				}

				if ($prefeito != "") {
					$sql .= "AND prefeito LIKE :prefeito ";
					$vetor['prefeito'] = "%$prefeito%";
					$link .= "&prefeito=" . urlencode($prefeito);
				}

				if ($vice != "") {
					$sql .= "AND vice LIKE :vice ";
					$vetor['vice'] = "%$vice%";
					$link .= "&vice=" . urlencode($vice);
				}

				$stRow = Conexao::chamar()->prepare($sql);
				$stRow->execute($vetor);
				$qryRow = $stRow->fetchAll(PDO::FETCH_ASSOC);
				$row = count($qryRow);

				if (empty($sort)) $sort = "titulo";
				if (empty($direction)) $direction = "ASC";

				$sql .= " ORDER BY $sort $direction LIMIT $firstPage, $max";
				$stObject = Conexao::chamar()->prepare($sql);
				$stObject->execute($vetor);
				$qryObject = $stObject->fetchAll(PDO::FETCH_ASSOC);

				include "includes/02-grid.php";
				if (count($qryObject) < 1) {
					echo alerta("warning", "<i class=\"fa fa-warning\"></i> Nenhum registro localizado.");
				}

				$link = $link . "&sort=$sort&direction=$direction";
				include_once "../../../privado/sistema/classes/includes/paginacao.php";
				paginacao($page, $row, $max, $link);
			} catch (PDOException $e) {
				echo alerta("danger", "<i class=\"fa fa-ban\"></i> Não foi possível carregar os registros.");
				echo "<script>console.log('Erro: " . addslashes($e->getMessage()) . "')</script>";
			}
			?>
		</div>
		<?php
		include "includes/03-button.php";
		include "includes/04-javaScript.php";
		?>
	</form>
</div>