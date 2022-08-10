<style>
    
    .artigo-completo{
        margin: auto;
        text-align: justify;
    }

    @media (min-width: 768px){
        .artigo-completo{
            width: 70%;
            text-align: justify;
        }
    }

    @media (max-width: 767px){
        p{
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

    if (count($registro['id']) > 0) {
        // $fotoArtigo = Conexao::chamar()->query("SELECT * FROM {$tabela}_foto WHERE id_artigo = '$registro[id]'");
        
    ?>
        <div class="box-visualizacao container" style="margin-top: 20px; min-height: 80vh">
            <a href="<?= $CAMINHO ?>estatuto" class="acessibilidade btn btn-success pull-right hidden-xs btn-padrao-verde">Ver Todas</a>
            <div class="acessibilidade artigo-completo" style="width: 100%;">
                <div class="acessibilidade chapeu" style="padding: 5px; font-weight: 600;">
                    
                </div>

                <h1 style="font-size: 1.5em; font-weight: 600;" class="acessibilidade text-left"><?= $registro['descricao'] ?></h1>
                
                
            </div>
            <hr>

            <?php
            $verificaAnexos = Conexao::chamar()->query("SELECT count(*) FROM {$tabela}_anexo WHERE id_estatuto = $registro[id]")->fetchColumn();
            if ($verificaAnexos > 0) {
                ?>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="acessibilidade panel-title">Galeria de Anexos</div>
                    </div>
                    <div class="panel-body">
                        <ul class="list-group">
                        <?php
                        $anexos = Conexao::chamar()->query("SELECT * FROM {$tabela}_anexo WHERE id_estatuto = $registro[id] ORDER BY id DESC");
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
        </div>

        <?php
    } else {

        //echo "<script>location.href='" . $CAMINHO . "/publicacoes'</script>";
    }
} else {

    //echo "<script>location.href='" . $CAMINHO . "/publicacoes'</script>";
}
				 