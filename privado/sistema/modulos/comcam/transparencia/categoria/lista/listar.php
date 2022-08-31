<?php
$idExcluir = isset($_REQUEST['id_excluir']);
if($idExcluir) {
	include_once "$root/privado/sistema/classes/includes/excluir.php";
	excluir($_REQUEST['id_excluir'], "transparencia_categoria", ["transparencia", "transparencia_subcategoria"], ["id_categoria", "id_categoria"]);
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
			$permiteSelecionarTodos = true;

			try {
				$sql = "SELECT *
						  FROM transparencia_categoria
						 WHERE status_registro = :status_registro
						   AND id_cliente = :id_cliente ";
				
				$vetor['id_cliente'] = $idCliente;
				
				if($idUsuarioMaster && $statusRegistro == "I") {
					$vetor["status_registro"] = "I";
					$link .= "&status_registro=I";
				} else $vetor["status_registro"] = "A";
				
				if($descricao != "") {
					$sql .= "AND descricao LIKE :descricao ";
					$vetor['descricao'] = "%$descricao%";
					$link .= "&descricao=" . urlencode($descricao);
				}
				
				$stRow = Conexao::chamar()->prepare($sql);
				$stRow->execute($vetor);
				$qryRow = $stRow->fetchAll(PDO::FETCH_ASSOC);
				$row = count($qryRow);
				
				if(empty($sort)) $sort = "descricao";
				if(empty($direction)) $direction = "ASC";
				
				function buscaDependenciatransparencia() {
					$sql = "SELECT * FROM transparencia
							WHERE status_registro = 'A'";
					$stCadastroFilho = Conexao::chamar()->prepare($sql);
					$stCadastroFilho->execute();
					return $stCadastroFilho->fetchAll(PDO::FETCH_ASSOC);
				}

				function buscaDependenciatransparenciaSubcategoria($idCliente) {
					$sql = "SELECT * FROM transparencia_subcategoria
					        WHERE id_categoria IN(
								SELECT id 
								FROM transparencia_categoria
								WHERE id_cliente = $idCliente
								AND status_registro = 'A')
								AND status_registro = 'A'";
								
					$stSubcategoriaFilhos = Conexao::chamar()->prepare($sql);
					$stSubcategoriaFilhos->execute();
					return $stSubcategoriaFilhos->fetchAll(PDO::FETCH_ASSOC);
				}

				function verificaDependentes($obj, $idCliente, &$permiteSelecionarTodos) {
					$resultDependenciatransparencia = buscaDependenciatransparencia();
					$resultDependenciatransparenciaSubcategoria = buscaDependenciatransparenciaSubcategoria($idCliente);
					for($i = 0; $i < sizeof($obj); $i++) {
						$obj[$i]['permite_excluir'] = true;
						foreach($resultDependenciatransparencia as $transparencia) {
							if($obj[$i]['id'] ==  $transparencia['id_categoria']) {
								$obj[$i]['permite_excluir'] = false;
								$permiteSelecionarTodos = false;
							}
						}
						foreach($resultDependenciatransparenciaSubcategoria as $transparenciaSubcategoria) {
							if($obj[$i]['id'] == $transparenciaSubcategoria['id_categoria']) {
								$obj[$i]['permite_excluir'] = false;
								$permiteSelecionarTodos = false;
							}
						}
					}
					return $obj;
				}

				$sql .= " ORDER BY $sort $direction LIMIT $firstPage, $max";
				$stObject = Conexao::chamar()->prepare($sql);
				$stObject->execute($vetor);
				$objetos = $stObject->fetchAll(PDO::FETCH_ASSOC);
				$qryObject = verificaDependentes($objetos, $idCliente, $permiteSelecionarTodos);
			
				include "includes/02-grid.php";
				if(count($qryObject) < 1) {
					echo alerta("warning", "<i class=\"fa fa-warning\"></i> Nenhum registro localizado.");
				}
				
				$link = $link . "&sort=$sort&direction=$direction";
				include_once "../../../privado/sistema/classes/includes/paginacao.php";
				paginacao($page, $row, $max, $link);

			} catch (PDOException $e) {
				echo alerta("danger", "<i class=\"fa fa-ban\"></i> Não foi possível carregar os registros.");
				echo "<script>console.log('Erro: ".addslashes($e->getMessage())."')</script>";
			}
			?>
		</div>
	<?php
	include "includes/03-button.php";
	include "includes/04-javaScript.php";
	?>
	</form>
</div>
