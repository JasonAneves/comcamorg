<style>
    .titulo-tv{
        text-align: center;
        font-size: 40px;

}

.panel-body:before{
    display: none !important;
}

.painel-tv{
    display: grid;
    grid-template-columns: 1fr 1fr 1fr 1fr 1fr;
}

.painel-tv p {
    text-align: center;
    font-size: 20px;
    padding: 10px;
    color: #000;
}

.tv-turismo-ge{
    height: 100vh;
}
    
</style>

<?php $verificaVideos = Conexao::chamar()->query("SELECT count(*) FROM video WHERE status_registro = 'A'")->fetchColumn();
            if ($verificaVideos > 0) {
                ?>
                <div class="container-fluid tv-turismo-ge">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="acessibilidade panel-title titulo-tv">TV-TURISMO</div>
                    </div>
                    <div class="panel-body painel-tv">
                        <?php
                        $videos = Conexao::chamar()->query("SELECT * FROM video WHERE status_registro = 'A' ORDER BY id DESC");
                        foreach ($videos->fetchAll(PDO::FETCH_ASSOC) as $video) {
                            $link = video($video['link']);
                            ?>

                            <a href="<?=$link['embed']?>" data-toggle="lightbox" data-gallery="quem_somos_videos" data-title="<?=$link['title']?>">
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