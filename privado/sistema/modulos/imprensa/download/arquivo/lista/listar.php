<?php
$idExcluir = isset($_REQUEST['id_excluir']);
if($idExcluir) {
	include_once "$root/privado/sistema/classes/includes/excluir.php";
	excluir($_REQUEST['id_excluir'], "download");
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
				$sql = "SELECT download.*,
							   download_subcategoria.descricao AS subcategoria,
							   download_categoria.descricao AS categoria
						  FROM download
				     LEFT JOIN download_subcategoria ON download.id_subcategoria = download_subcategoria.id
				     LEFT JOIN download_categoria ON download.id_categoria = download_categoria.id
						 WHERE download.status_registro = :status_registro
						   AND download.id_cliente = :id_cliente ";
				
				$vetor['id_cliente'] = $idCliente;
				
				if($idUsuarioMaster && $statusRegistro == "I") {
					$vetor["status_registro"] = "I";
					$link .= "&status_registro=I";
				} else $vetor["status_registro"] = "A";
				
				if($id_categoria != "") {
					$sql .= "AND download.id_categoria = :id_categoria ";
					$vetor['id_categoria'] = $id_categoria;
					$link .= "&id_categoria=" . $id_categoria;
				}
				
				if($id_subcategoria != "") {
					$sql .= "AND download.id_subcategoria = :id_subcategoria ";
					$vetor['id_subcategoria'] = $id_subcategoria;
					$link .= "&id_subcategoria=" . $id_subcategoria;
				}
				
				if($descricao != "") {
					$sql .= "AND download.descricao LIKE :descricao ";
					$vetor['descricao'] = "%$descricao%";
					$link .= "&descricao=" . urlencode($descricao);
				}
				
				$stRow = Conexao::chamar()->prepare($sql);
				$stRow->execute($vetor);
				$qryRow = $stRow->fetchAll(PDO::FETCH_ASSOC);
				$row = count($qryRow);
				
				if(empty($sort)) $sort = "descricao";
				if(empty($direction)) $direction = "ASC";

				$sql .= " ORDER BY $sort $direction LIMIT $firstPage, $max";
				$stObject = Conexao::chamar()->prepare($sql);
				$stObject->execute($vetor);
				$qryObject = $stObject->fetchAll(PDO::FETCH_ASSOC);
			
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
