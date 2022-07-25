<style>

	.teste2 {
		position: relative;
	}

	#interno {
		background-attachment: fixed;
	}

	#interno {
		width: 100%;
		background: #000;
		background-size: cover;
		position: relative;
	}
</style>
<section id="interno" class="d-flex flex-column justify-content-center">
	<div class="container">
		<div class="row justify-content-center">
		</div>
	</div>
</section>

<?php $verificaVideos = Conexao::chamar()->query("SELECT count(*) FROM video WHERE status_registro = 'A'")->fetchColumn();
            if ($verificaVideos > 0) {
                ?>
                <div class="container-fluid tv-turismo-ge">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="acessibilidade panel-title titulo-tv">Galeria de Videos</div>
                    </div>
                    <div class="panel-body painel-tv">
                        <?php
                        $videos = Conexao::chamar()->query("SELECT * FROM video WHERE status_registro = 'A' ORDER BY id DESC");
                        foreach ($videos->fetchAll(PDO::FETCH_ASSOC) as $video) {
                            $link = video($video['link']);
                            ?>

                            <a href="<?=$link['embed']?>" class="col-lg-4" data-toggle="lightbox" data-gallery="quem_somos_videos" data-title="<?=$link['title']?>">
                                <img src="<?=$link['img']?>" class="img-thumbnail foto-galeria" />
                                <p><?= $video['titulo'] ?></p>
                            </a>
                            <?php
                          }
                        ?>
                    </div>
                </div>
                </div>
                <?php
            }