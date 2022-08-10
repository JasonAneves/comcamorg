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

    ?>
        <div class="box-visualizacao container" style="margin-top: 20px; min-height: 80vh; overflow-wrap: break-word;">
            <a href="<?= $CAMINHO ?>procuradoriajuridica" class="acessibilidade btn btn-success pull-right hidden-xs btn-padrao-verde">Ver Todas</a>
            <div class="acessibilidade artigo-completo">
                <h1 style="font-size: 1.5em; font-weight: 600;" class="acessibilidade text-left"><?= $registro['titulo'] ?></h1>
                <?= formataArtigo($registro['artigo']) ?>
                <?php echo ($registro['fonte']) ? ("Fonte: ".'<i><b>'.$registro['fonte']).'</b></i>' : ''; ?>
            </div>
            <hr>
            
            
        </div>

        <?php
    // } else {

    //     //echo "<script>location.href='" . $CAMINHO . "/publicacoes'</script>";
    // }
} else {

    //echo "<script>location.href='" . $CAMINHO . "/publicacoes'</script>";
}
				 