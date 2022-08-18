<?php

$stEvento = Conexao::chamar()->prepare("SELECT * FROM evento
                                        WHERE id_cliente = :id_cliente
                                        AND status_registro = :status_registro
                                        AND destaque = :destaque
                                        ORDER BY id DESC
                                        LIMIT 10");
$stEvento->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
$stEvento->bindValue("status_registro", 'A', PDO::PARAM_STR);
$stEvento->bindValue("destaque", 'S', PDO::PARAM_STR);
$stEvento->execute();
$objEvento = $stEvento->fetchAll(PDO::FETCH_ASSOC);

$indice = 0;

$contador = 5;


if (count($objEvento) > 0) {
?>


  <section>
    <div class="container">
      <div class="galeria-geral">
        <div class="titulo-galeria" uk-scrollspy="cls: uk-animation-slide-top; delay: 700; repeat: false">
          <h1>Galeria de&nbsp;</h1>
          <h2>Fotos</h2>
        </div>
        <div id="owl-eventos" class="owl-carousel owl-theme">
          <?php foreach ($objEvento as $indexEvento => $evento) {
            $fotoGaleria = Conexao::chamar()->prepare("SELECT *
            FROM evento_foto
            WHERE id_evento = :id_evento 
            ORDER BY id ASC
            LIMIT 9");
            $fotoGaleria->bindValue("id_evento", $evento['id'], PDO::PARAM_STR);
            $fotoGaleria->execute();
            $galeria = $fotoGaleria->fetchAll(PDO::FETCH_ASSOC); ?>
            <div class="galeria-geral d-flex ">
              <div class="galeria-desc_<?= $indexEvento ?> col-lg-2 hidden-xs hidden-sm">
                <div class="titulo-desc">
                  <span>Galeria de Fotos</span>
                </div>
                <div class="descricao-galeria">
                  <p><?= $evento['titulo'] ?></p>
                </div>
              </div>
              <div class="galeria col-lg-10 no-padding">
                <div class="container-foto col-lg-12">
                  <?php
                  foreach ($galeria as $indexGaleria => $fotos) {
                  ?>
                    <a class="foto_<?= $indexGaleria ?>" href="<?= $CAMINHOIMG ?>/<?= $fotos['foto'] ?>" data-lightbox="galeria_<?= $indexEvento ?>" data-title="<?= $fotos['legenda'] ?>"><img src="<?= $CAMINHOIMG ?>/<?= $fotos['foto'] ?>" alt="<?= $fotos['legenda'] ?>" /></a>
                  <?php } ?>
                </div>
              </div>
            </div>
          <?php } ?>
        </div>
        <div class="botao-ver-todos-eventos">
          <a href="<?= $CAMINHO ?>eventos/">
            <div class="ver-todo botao col-xs-3 col-lg-5 alinha-center acessibilidade">
              VISITAR GALERIAS
          </a>
        </div>
      </div>
    </div>
  </section>

<?php } ?>