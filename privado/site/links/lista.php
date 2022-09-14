<style>

</style>

<?php


$qryLinksGeral = Conexao::chamar()->prepare("SELECT * FROM link_categoria
                                                WHERE id_cliente = :id_cliente
                                                AND status_registro = :status_registro
                                                ORDER BY  id DESC");
$qryLinksGeral->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
$qryLinksGeral->bindValue("status_registro", 'A', PDO::PARAM_STR);
$qryLinksGeral->execute();
$buscaLinks = $qryLinksGeral->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="container container-link">
	<div class="titulo-links">
		LINKS
	</div>
	<div class="panel-group">
		<div class="panel panel-default">
			<?php foreach ($buscaLinks as $indexLinks => $links) { ?>

				<div class="panel-heading">
					<h4 class="panel-title">
						<a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" aria-expanded="false" href="#collapse_<?= $indexLinks ?>">
							<i class="fa fa-folder-open" aria-hidden="true"></i>
							<?= $links['descricao'] ?>
						</a>
					</h4>
				</div>
				<?php

				$qryLinks = Conexao::chamar()->prepare("SELECT * FROM link
                                                            WHERE id_cliente = :id_cliente
                                                            AND status_registro = :status_registro
                                                            AND id_categoria = :id_categoria
                                                            ORDER BY  id DESC");
				$qryLinks->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
				$qryLinks->bindValue("status_registro", 'A', PDO::PARAM_STR);
				$qryLinks->bindValue("id_categoria", $links['id'], PDO::PARAM_STR);
				$qryLinks->execute();
				$buscaLinks = $qryLinks->fetchAll(PDO::FETCH_ASSOC);

				?>
				<div id="collapse_<?= $indexLinks ?>" class="panel-collapse collapse" aria-expanded="false">
					<?php foreach ($buscaLinks as $index => $link) { ?>
						<div class="panel-body">
							<a href="<?= $link['link'] ?>" target="_blank">
								<p><i class="fa fa-link" aria-hidden="true"></i>
									<?= $link['titulo'] ?></p>
							</a>
						</div>
					<?php } ?>
				</div>
			<?php } ?>
		</div>
		<div style="margin: 20px 0;">
			<?php
			$qryLinks = Conexao::chamar()->prepare("SELECT * FROM link
                                                            WHERE id_cliente = :id_cliente
                                                            AND status_registro = :status_registro
                  											AND id_categoria IS NULL
                                                            ORDER BY  id DESC");
			$qryLinks->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
			$qryLinks->bindValue("status_registro", 'A', PDO::PARAM_STR);
			$qryLinks->execute();
			$buscaLinks = $qryLinks->fetchAll(PDO::FETCH_ASSOC);
			foreach ($buscaLinks as $inks) { ?>
				<a  class="fa fa-link" target="_blank" href="<?= $link['link'] ?>"><?= $inks['titulo'] ?></a><br><br>
			<?php } ?>
		</div>
	</div>
</div>
</div>