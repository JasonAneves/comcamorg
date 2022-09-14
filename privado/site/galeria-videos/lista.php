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

    .video-galeria iframe {
        width: 770px;
        height: 530px;
    }

    .modal-content {
        width: 794px !important;
        background: transparent !important;
        right: 50px; 
        top: 20vh;
    }

    .modal.show .modal-dialog {
        display: flex;
        justify-content: center;
    }

    .painel-tv p {
        font-size: 14px;
        text-align: center;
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
                foreach ($videos->fetchAll(PDO::FETCH_ASSOC) as $indexVideo => $video) {
                    $link = video($video['link']);
                ?>

                    <a href="<?= $link['embed'] ?>" class="col-lg-3" data-target="#basicModal_<?= $indexVideo ?>" data-toggle="modal" data-gallery="quem_somos_videos" data-title="<?= $link['title'] ?>">
                        <img src="<?= $link['img'] ?>" class="img-thumbnail foto-galeria" />
                        <p><?= $video['titulo'] ?></p>
                    </a>
                    <div class="modal fade testemodal" id="basicModal_<?= $indexVideo ?>" tabindex="-1" role="dialog" aria-labelledby="basicModal_<?= $indexVideo ?>" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-body video-galeria">
                                    <iframe id="youriframeid" src="<?= $link['embed'] ?>" frameborder="0" allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </div>



<?php
} ?>