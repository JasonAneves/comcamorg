<?php
$idExcluir          = isset($_REQUEST['id_excluir']);
$tabela             = 'equipe';
$tabelaCategoria    = 'equipe_cargo';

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
			$page                   = isset($p) ? $p : 1;
			$max                    = 15;
			$firstPage              = $max * ($page - 1);
			$equipe                   = $caminhoTela;

			try {
				$sql = "SELECT $tabela.*,
							   $tabelaCategoria.descricao AS cargo
						  FROM $tabela
					 LEFT JOIN $tabelaCategoria ON $tabela.id_cargo = $tabelaCategoria.id
						 WHERE $tabela.status_registro = :status_registro 
						   AND $tabela.id_cliente = :id_cliente ";

                $vetor['id_cliente'] = $idCliente;

				if ($idUsuarioMaster && $statusRegistro == "I") {
					$vetor["status_registro"] = "I";
					$equipe .= "&status_registro=I";
				} else $vetor["status_registro"] = "A";

				if ($id_cargo != "") {
					$sql .= "AND " . $tabela . ".id_cargo = :id_cargo ";
					$vetor['id_cargo'] = $id_cargo;
					$equipe .= "&id_cargo=" . urlencode($id_cargo);
				}

				if ($nome != "") {
					$sql .= "AND " . $tabela . ".nome LIKE :nome ";
					$vetor['nome'] = "%$nome%";
					$equipe .= "&nome=" . urlencode($nome);
				}

				if ($telefone != "") {
					$sql .= "AND " . $tabela . ".telefone LIKE :telefone ";
					$vetor['telefone'] = "%$telefone%";
					$equipe .= "&telefone=" . urlencode($telefone);
				}

				if ($ramal != "") {
					$sql .= "AND " . $tabela . ".ramal LIKE :ramal ";
					$vetor['ramal'] = "%$ramal%";
					$equipe .= "&ramal=" . urlencode($ramal);
				}

				if ($email != "") {
					$sql .= "AND " . $tabela . ".email LIKE :email ";
					$vetor['email'] = "%$email%";
					$equipe .= "&email=" . urlencode($email);
				}

				$stRow = Conexao::chamar()->prepare($sql);
				$stRow->execute($vetor);
				$qryRow = $stRow->fetchAll(PDO::FETCH_ASSOC);
				$row = count($qryRow);

				if (empty($sort)) $sort = "id";
				if (empty($direction)) $direction = "DESC";

				$sql .= " ORDER BY $sort $direction LIMIT $firstPage, $max";
				$stObject = Conexao::chamar()->prepare($sql);
				$stObject->execute($vetor);
				$qryObject = $stObject->fetchAll(PDO::FETCH_ASSOC);

				include "includes/02-grid.php";
				if (count($qryObject) < 1) {
					echo alerta("warning", "<i class=\"fa fa-warning\"></i> Nenhum registro localizado.");
				}

				$equipe = $equipe . "&sort=$sort&direction=$direction";
				include_once "../../../privado/sistema/classes/includes/paginacao.php";
				paginacao($page, $row, $max, $equipe);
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

<script>
	var checks = document.querySelectorAll(".check");
	var max = 2;
	for (var i = 0; i < checks.length; i++)
		checks[i].onclick = selectiveCheck;

	function selectiveCheck(event) {
		var checkedChecks = document.querySelectorAll(".check:checked");
		if (checkedChecks.length >= max + 1)
		return false;}
</script>
