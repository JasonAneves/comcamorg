<style>
  .artigo-completo {
    margin: auto;
    text-align: justify;
  }

  @media (min-width: 768px) {
    .artigo-completo {
      width: 70%;
      text-align: justify;
    }
  }

  @media (max-width: 767px) {
    p {
      font-size: 0.9em;
    }
  }
</style>

<?php
if ($id) {
  $registro = Conexao::chamar()->prepare("SELECT * FROM {$tabela} WHERE id = :id AND status_registro = :status_registro LIMIT 1");
  $registro->bindValue(":id", $id, PDO::PARAM_INT);
  $registro->bindValue(":status_registro", "A", PDO::PARAM_STR);
  $registro->execute();
  $registro = $registro->fetch(PDO::FETCH_ASSOC);

  if (count($registro) > 0 && isset($registro['id'])) {
    
    // FOTO PRINCIPAL DO ARTIGO (não da galeria)
    $img_principal = !empty($registro['foto']) ? $CAMINHOIMG . "/" . $registro['foto'] : $CAMINHOIMG . "/sem_foto.jpg";
    
    // GALERIA DE FOTOS (tabela separada)
    $fotosGaleria = Conexao::chamar()->prepare("SELECT * FROM {$tabela}_foto WHERE id_evento = :id_evento ORDER BY id DESC");
    $fotosGaleria->bindValue(":id_evento", $registro['id'], PDO::PARAM_INT);
    $fotosGaleria->execute();
    $totalFotosGaleria = $fotosGaleria->rowCount();
    
    // Primeira foto da galeria (se existir)
    $primeiraFotoGaleria = $fotosGaleria->fetch(PDO::FETCH_ASSOC);
    $fotosGaleria->execute(); // Reinicia o cursor para usar fetchAll depois
    
?>
    <div class="box-visualizacao container" style="margin-top: 20px; min-height: 80vh">
      <a href="<?= $CAMINHO ?>eventos" class="acessibilidade btn btn-success pull-right hidden-xs btn-padrao-verde">Ver Todas</a>
      <div class="acessibilidade artigo-completo">
        <div class="acessibilidade chapeu" style="padding: 5px; font-weight: 600;">
          <small><?= $registro['chapeu'] ?></small>
        </div>
        
        <!-- FOTO PRINCIPAL DO ARTIGO -->
        <?php if (!empty($registro['foto'])) { ?>
          <a href="<?= $img_principal ?>" data-lightbox="example-set" data-title="<?= $registro['titulo'] ?>">
            <img style="width: 100%; height: 360px; object-fit: contain; margin: 15px auto; display: block; padding: 4px; background-color: #fff; border: 1px solid #ddd; border-radius: 4px;" src="<?= $img_principal ?>" />
          </a>
        <?php } ?>
        
        <h1 style="font-size: 1.5em; font-weight: 600;" class="acessibilidade text-left"><?= $registro['titulo'] ?></h1>
        <h1 style="font-size: 1.5em;" class="acessibilidade text-left"><strong>Data do Evento:</strong><?= formata_data($registro['data']) ?></h1>
        <h1 style="font-size: 1.5em;" class="acessibilidade text-left"><strong>Local:</strong><?= $registro['local'] ?></h1>
        <h1 style="font-size: 1.5em;" class="acessibilidade text-left"><strong>Valor:</strong>R$<?= $registro['valor'] ?></h1>
        <h1 style="font-size: 1.5em;" class="acessibilidade text-left"><strong>Observação:</strong><?= $registro['observacao'] ?></h1>
        <?= formataArtigo($registro['artigo']) ?>
        <?php echo ($registro['fonte']) ? ("Fonte: " . '<i><b>' . $registro['fonte']) . '</b></i>' : ''; ?>
      </div>
      <hr>
      
      <!-- GALERIA DE FOTOS (apenas se houver fotos) -->
      <?php if ($totalFotosGaleria > 0) { ?>
        <div class="panel panel-default">
          <div class="panel-heading">
            <div class="acessibilidade panel-title">Galeria de Fotos:</div>
          </div>
          <div class="panel-body">
            <?php
            foreach ($fotosGaleria->fetchAll(PDO::FETCH_ASSOC) as $foto) {
              $img_galeria = !empty($foto['foto']) ? $CAMINHOIMG . "/" . $foto['foto'] : $CAMINHOIMGCSS . "/sem_foto.jpg";
            ?>
              <div class="col-lg-2 col-md-3 col-sm-3 col-xs-12">
                <a href="<?= $img_galeria ?>" data-lightbox="example-set" data-gallery="galeria_fotos" data-title="<?= $foto['legenda'] ?>">
                  <img src="<?= $img_galeria ?>" class="img-thumbnail foto-galeria" alt="<?= $foto['legenda'] ?>" />
                </a>
              </div>
            <?php } ?>
          </div>
        </div>
      <?php } ?>
      
      <!-- Restante do código para vídeos, anexos e links -->
      <?php
      $verificaVideos = Conexao::chamar()->query("SELECT count(*) FROM {$tabela}_video WHERE id_evento = $registro[id]")->fetchColumn();
      if ($verificaVideos > 0) {
      ?>
        <div class="panel panel-default">
          <div class="panel-heading">
            <div class="acessibilidade panel-title">Galeria de V&iacute;deos</div>
          </div>
          <div class="panel-body">
            <?php
            $videos = Conexao::chamar()->query("SELECT * FROM {$tabela}_video WHERE id_evento = $registro[id] ORDER BY id DESC");
            foreach ($videos->fetchAll(PDO::FETCH_ASSOC) as $indexVideo => $video) {
              $link = video($video['link']);
            ?>

              <a href="<?= $link['embed'] ?>" class="col-lg-4" data-target="#basicModal_<?= $indexVideo ?>" data-toggle="modal" data-gallery="quem_somos_videos" data-title="<?= $link['title'] ?>">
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
      <?php
      }
      ?>
      <?php
      $verificaAnexos = Conexao::chamar()->query("SELECT count(*) FROM {$tabela}_anexo WHERE id_evento = $registro[id]")->fetchColumn();
      if ($verificaAnexos > 0) {
      ?>
        <div class="panel panel-default">
          <div class="panel-heading">
            <div class="acessibilidade panel-title">Galeria de Anexos</div>
          </div>
          <div class="panel-body">
            <ul class="list-group">
              <?php
              $anexos = Conexao::chamar()->query("SELECT * FROM {$tabela}_anexo WHERE id_evento = $registro[id] ORDER BY id DESC");
              foreach ($anexos->fetchAll(PDO::FETCH_ASSOC) as $anexo) {
              ?>
                <li class="list-group-item">
                  <a class="item-anexo" href="<?= $CAMINHOANEXO ?>/<?= $anexo['arquivo'] ?>" target="_blank">
                    <i class="fa fa-download"></i>
                    <span class="acessibilidade"><?= $anexo['descricao'] ?></span>
                  </a>
                </li>
              <?php } ?>
            </ul>
          </div>
        </div>
      <?php } ?>
      <?php
      $verificaAnexos = Conexao::chamar()->query("SELECT count(*) FROM {$tabela}_link WHERE id_evento = $registro[id]")->fetchColumn();
      if ($verificaAnexos > 0) {
      ?>
        <div class="panel panel-default">
          <div class="panel-heading">
            <div class="acessibilidade panel-title">Galeria de Links</div>
          </div>
          <div class="panel-body">
            <ul class="list-group">
              <?php
              $anexos = Conexao::chamar()->query("SELECT * FROM {$tabela}_link WHERE id_evento = $registro[id] ORDER BY ordem DESC");
              foreach ($anexos->fetchAll(PDO::FETCH_ASSOC) as $anexo) {
              ?>
                <li class="list-group-item">
                  <a class="item-anexo" href="<?= $anexo['link'] ?>" target="_blank">
                    <i class="fa fa-download"></i>
                    <span class="acessibilidade"><?= $anexo['titulo'] ?></span>
                  </a>
                </li>
              <?php } ?>
            </ul>
          </div>
        </div>
      <?php } ?>
    </div>

<?php
  } else {
    //echo "<script>location.href='" . $CAMINHO . "/publicacoes'</script>";
  }
} else {
  //echo "<script>location.href='" . $CAMINHO . "/publicacoes'</script>";
}