<style>
	:root {
		--white: #fff;
		--smoke-white: #f1f3f5;
		--blue: #337ab7;
	}

	.container {
		position: relative;
		width: 100%;
		height: 100%;
		display: flex;
		justify-content: flex-start;
		align-items: center;
	}

	.selector {
		position: relative;
		width: 60%;
		height: 80px;
		display: flex;
		justify-content: start;
		align-items: center;
		grid-gap: 2rem;
	}

	.selecotr-item {
		position: relative;
		flex-basis: calc(70% / 3);
		height: 100%;
		display: flex;
		justify-content: center;
		align-items: center;
	}

	.selector-item_radio {
		appearance: none;
		display: none;
	}

	.selector-item_label {
		position: relative;
		height: 61%;
		width: 100%;
		text-align: center;
		line-height: 343%;
		font-weight: 900;
		transition-duration: .5s;
		transition-property: transform, color, box-shadow;
		transform: none;
		border: solid 1px #666;
		border-radius: 4px;
	}

	.selector-item_radio:checked+.selector-item_label {
		background-color: var(--blue);
		color: var(--white);
		box-shadow: 0 0 4px rgba(0, 0, 0, .5), 0 2px 4px rgba(0, 0, 0, .5);
		transform: translateY(-2px);
	}

	@media (max-width:480px) {
		.selector {
			width: 90%;
		}
	}
</style>

<?php
include "../../../../privado/config_cliente.php";
include "../../../../privado/sistema/conexao.php";
include "../../../../privado/sistema/modulos/engenharia/projeto/cadastro/includes/02-sqlCadastrar.php";

$pagina = isset($pagina) ? $pagina : 1;
$max = 10;
$inicio = $max * ($pagina - 1);
$busca = filter_input(INPUT_GET, 'busca');

$link = "popup/legislacao_tipo.php?tela=$tela";

if (empty($sort)) $sort = "descricao";
if (empty($direction)) $direction = "ASC";

?>

<script>
	function retorna(id, descricao) {
		$('#id_tipo').val(id);
		$('#tipo').val(descricao);
		$('#modal').modal('hide');
	}
</script>

<div class="table-responsive">
	<form id="form-cadastro" action="" enctype="multipart/form-data" method="post">
		<table class="table table-striped table-hover table-bordered table-condensed">
			<div class="container" style="padding: 0;">
				<div class="selector">
				<select name="parecer" id="tipo" class="form-control input-sm">
						<option selected disabled value="">Parecer</option>
						<option value="S" <? if ($parecer == "S") echo "selected"; ?>>Deferir</option>
						<option value="N" <? if ($parecer == "N") echo "selected"; ?>>Indefirir</option>
				</select>
				</div>

			</div>
			<div>
				<textarea name="descricao" id="descricao" cols="100" rows="5"></textarea>
			</div>

			<?php
			try {
				$sql = "SELECT *
                  FROM legislacao_tipo 
                 WHERE status_registro = :status_registro ";

				$vetor["status_registro"] = "A";

				if (isset($busca)) {
					$sql .= "AND descricao LIKE :descricao ";
					$vetor['descricao'] = "%$busca%";
					$link .= "&busca=" . urlencode($busca);
				}

				$stRow = Conexao::chamar()->prepare($sql);
				$stRow->execute($vetor);
				$qryRow = $stRow->fetchAll(PDO::FETCH_ASSOC);
				$row = count($qryRow);

				$sql .= "ORDER BY $sort $direction LIMIT $inicio, $max";

				$stObject = Conexao::chamar()->prepare($sql);
				$stObject->execute($vetor);
				$qryObject = $stObject->fetchAll(PDO::FETCH_ASSOC);

				if (count($qryObject)) {
					foreach ($qryObject as $object) {
						$retornoId = $object["id"];
						$retornoDescricao = $object["descricao"];
			?>
						<tr>
							<td class="text-right"><a href="#" class="text-muted" onclick="retorna('<?= $retornoId ?>', '<?= $retornoDescricao ?>'); return false;"><?= $object["id"] ?></a></td>
							<td><a href="#" class="text-muted" onclick="retorna('<?= $retornoId ?>', '<?= $retornoDescricao ?>'); return false;"><?= $object["descricao"] ?></a></td>
						</tr>
			<?php

					}
				}
			} catch (PDOException $e) {
			}
			?>
		</table>
		<button type="submit" class="btn btn-success">Enviar</button>
	</form>
</div>

<?php
$link = $link . "&sort=$sort&direction=$direction";

include_once "$root/privado/sistema/classes/includes/paginacao.php";
paginacao_popup($pagina, $row, $max, $link);
?>
<p class="clearfix"></p>