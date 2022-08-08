<?php

$stEvento = Conexao::chamar()->prepare("SELECT * FROM evento
                                        WHERE id_cliente = :id_cliente
                                        AND status_registro = :status_registro
                                        ORDER BY id ASC
                                        LIMIT 1");
$stEvento->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
$stEvento->bindValue("status_registro", 'A', PDO::PARAM_STR);
$stEvento->execute();
$objEvento = $stEvento->fetchAll(PDO::FETCH_ASSOC);


$vetor_galeria = array();
$indice = 0;

while ($indice < count($objEvento)) {

  // $vetor_galeria[$indices]['link'] = $CAMINHO . "/evento?id=" . $objEvento[$indices]['id'];
  // $vetor_galeria[$indices]['id'] = $objEvento[$indices]['id'];
  // $vetor_galeria[$indices]['titulo'] = $objEvento[$indices]['titulo'];

  $fotoGaleria = Conexao::chamar()->prepare("SELECT foto, 
                                            legenda
                                        FROM evento_foto
                                        WHERE id_evento = :id_evento 
                                        ORDER BY id ASC
                                        LIMIT 9");
  $fotoGaleria->bindValue("id_evento", $objEvento[$indice]['id'], PDO::PARAM_STR);
  $fotoGaleria->execute();

  $galeria = $fotoGaleria->fetchAll(PDO::FETCH_ASSOC);

  $indice++;
}



?>


<section>
  <div class="container">
    <div class="titulo-galeria">
      <h1>Galeria de&nbsp;</h1>
      <h2>Fotos</h2>
    </div>
    <div class="galeria-geral d-flex ">
      <div class="galeria-desc col-lg-2 hidden-xs hidden-sm">
        <div class="titulo-desc">
          <span>Galeria de Fotos</span>
        </div>
        <div class="descricao-galeria">
          <p>Cras malesuada, felis placerat convallis suscipit, quam sapien molestie ligula, vel pulvinar eros diam quis massa. Morbi velit ante, sodales</p>
        </div>
      </div>
      <div class="galeria col-lg-10 no-padding">
        <div class="container-foto col-lg-12">
          <?php

          foreach ($galeria as $indexGaleria => $fotos) {

          ?>
            <a class="foto_<?= $indexGaleria ?>" href="<?= $CAMINHOIMG ?>/<?= $fotos['foto'] ?>" data-lightbox="example-set" data-title="<?= $fotos['legenda'] ?>"><img src="<?= $CAMINHOIMG ?>/<?= $fotos['foto'] ?>" alt="<?= $fotos['legenda'] ?>" /></a>
          <?php } ?>
        </div>
      </div>
    </div>
    <div class="botao-ver-todos-eventos">
      <a href="<?= $CAMINHO ?>agenda-eventos/">
        <div class="ver-todo botao col-xs-3 col-lg-5 alinha-center acessibilidade">
          VISITAR GALERIAS
      </a>
    </div>
  </div>
  </div>

</section>

<script>

</script>