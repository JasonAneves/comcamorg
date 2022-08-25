<?php

$qryNoticia = Conexao::chamar()->prepare("SELECT id, titulo, artigo
                                         FROM noticia
                                        WHERE tipo = :tipo
                                          AND status_registro = :status_registro 
                                          AND id_cliente = :id_cliente 
                                     ORDER BY id DESC 
                                        LIMIT 4");

$qryNoticia->bindValue("status_registro", 'A', PDO::PARAM_STR);
$qryNoticia->bindValue("tipo", 'F', PDO::PARAM_STR);
$qryNoticia->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
$qryNoticia->execute();

$noticia = $qryNoticia->fetchAll(PDO::FETCH_ASSOC);




if (count($noticia) > 0) {
    $vetor_destaque = array();
    $indice = 0;
    while ($indice < count($noticia)) {

        $vetor_destaque[$indice]['link'] = $CAMINHO . "/noticia?id=" . $noticia[$indice]['id'];
        $vetor_destaque[$indice]['id'] = $noticia[$indice]['id'];
        $vetor_destaque[$indice]['titulo'] = $noticia[$indice]['titulo'];
        $foto = Conexao::chamar()->prepare("SELECT foto, 
                                               legenda
                                          FROM noticia_foto
                                         WHERE id_noticia = :id_noticia 
                                      ORDER BY ordem  
                                        LIMIT 2");
        $foto->bindValue("id_noticia", $noticia[$indice]['id'], PDO::PARAM_STR);
        $foto->execute();

        $noticiaFoto = $foto->fetch(PDO::FETCH_ASSOC);
        $vetor_destaque[$indice]['foto'] = $noticiaFoto['foto'];
        $vetor_destaque[$indice]['legenda'] = $noticiaFoto['legenda'];
        $indice++;
    }
}

$qryNoticiaUltimas = Conexao::chamar()->prepare("SELECT id, titulo
                                         FROM noticia
                                        WHERE tipo = :tipo
                                          AND status_registro = :status_registro 
                                          AND id_cliente = :id_cliente 
                                     ORDER BY id DESC 
                                        LIMIT 4");

$qryNoticiaUltimas->bindValue("status_registro", 'A', PDO::PARAM_STR);
$qryNoticiaUltimas->bindValue("tipo", 'U', PDO::PARAM_STR);
$qryNoticiaUltimas->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
$qryNoticiaUltimas->execute();

$noticiaUltimas = $qryNoticiaUltimas->fetchAll(PDO::FETCH_ASSOC);


if (count($noticiaUltimas) > 0) {
    $vetor_ultimas = array();
    $indices = 0;
    while ($indices < count($noticiaUltimas)) {

        $vetor_ultimas[$indices]['link'] = $CAMINHO . "/noticia?id=" . $noticiaUltimas[$indices]['id'];
        $vetor_ultimas[$indices]['id'] = $noticiaUltimas[$indices]['id'];
        $vetor_ultimas[$indices]['titulo'] = $noticiaUltimas[$indices]['titulo'];
        $foto = Conexao::chamar()->prepare("SELECT foto, 
                                               legenda
                                            FROM noticia_foto
                                            WHERE id_noticia = :id_noticia 
                                            ORDER BY ordem  
                                            LIMIT 4");
        $foto->bindValue("id_noticia", $noticiaUltimas[$indices]['id'], PDO::PARAM_STR);
        $foto->execute();

        $noticiaFotosUltimas = $foto->fetch(PDO::FETCH_ASSOC);
        $vetor_ultimas[$indices]['foto'] = $noticiaFotosUltimas['foto'];
        $vetor_ultimas[$indices]['legenda'] = $noticiaFotosUltimas['legenda'];
        $indices++;
    }
}

?>


<section class="noticia-geral">
    <div class="container">
        <div class="titulo-noticia-destaque" uk-scrollspy="cls: uk-animation-slide-top; delay: 600; repeat: false">
            <h1>Em&nbsp;</h1>
            <h2>Destaque</h2>
        </div>
        <div class="titulo-noticia" uk-scrollspy="cls: uk-animation-slide-top; delay: 600; repeat: false">
            <h1><?= $noticia[0]['titulo']  ?></h1>
        </div>
        <div class="noticia d-flex">
            <div class="noticia-foto" uk-scrollspy="cls: uk-animation-slide-left; delay: 600; repeat: false">
                <a href="<?= $CAMINHO ?>noticias/<?= $noticia[0]['id'] ?>">
                    <img src="<?= $CAMINHOIMG ?>/<?= $vetor_destaque[0]['foto'] ?>" alt="">
                </a>
            </div>
            <div class="noticia-artigo" uk-scrollspy="cls: uk-animation-slide-right; delay: 600; repeat: false">
                <span><?= mb_strimwidth($noticia[0]['artigo'], 0, 600, "...")  ?></span>
            </div>
        </div>
    </div>
</section>


<section class="copa-engenharia">
    <div class="container">
        <div class="imagem-geral d-flex">
            <div class="imagem-copa" uk-scrollspy="cls: uk-animation-slide-bottom; delay: 600; repeat: false">
                <a href="<?= $CAMINHO ?>copa-comcam/">
                    <img class="copa-cocam" src="<?= $CAMINHO ?>assets/images/copa-cocam.png" alt="Copa Comcam">
                    <img class="seta-copa" src="<?= $CAMINHO ?>assets/images/seta-copa.svg" alt="">
                </a>
            </div>
            <div class="imagem-engenharia" uk-scrollspy="cls: uk-animation-slide-bottom; delay: 500; repeat: false">
                <a href="<?= $CAMINHO ?>engenharia/">
                    <img class="engenharia-foto" src="<?= $CAMINHO ?>assets/images/foto-engenharia.png" alt="Engenharia">
                    <img class="seta-engenharia" src="<?= $CAMINHO ?>assets/images/seta-engenharia.svg" alt="">
                </a>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="ultimas-noticias">
            <div class="ultimas-titulo" uk-scrollspy="cls: uk-animation-slide-top; delay: 500; repeat: false">
                <h1>Útimas&nbsp;</h1>
                <h2>Nóticias</h2>
            </div>
            <div class="ultimas-geral" uk-scrollspy="cls: uk-animation-slide-top; delay: 500; repeat: false">
                <?php foreach ($vetor_ultimas as $ultimas) {  ?>
                    <a href="<?= $CAMINHO ?>noticias/<?= $ultimas['id'] ?>">
                        <div class="ultimas-cards col-lg-3 col-md-4 col-sm-4 col-xs-12">
                            <div class="ultimas-titulo  d-flex flex-column ">
                                <img class="img-responsive" src="<?= $CAMINHOIMG ?>/<?= $ultimas['foto'] ?>" alt="">
                                <span><?= $ultimas['titulo'] ?></span>
                            </div>
                        </div>
                    </a>
                <?php } ?>
            </div>
        </div>
    </div>
    <?php if (count($vetor_ultimas) > 3) { ?>
        <div class="botao-ver-todos-eventos">
            <a href="<?= $CAMINHO ?>noticias/">
                <div class="ver-todo botao col-xs-3 col-lg-3 alinha-center acessibilidade">
                    ACESSAR TODAS AS NOTÍCIAS
            </a>
        </div>
        </div>
    <?php } ?>
</section>