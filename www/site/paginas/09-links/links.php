<?php
$qryLinks = Conexao::chamar()->prepare("SELECT * FROM link
                                                    WHERE id_cliente = :id_cliente
                                                    AND status_registro = :status_registro
                                                    ORDER BY id DESC
                                                    LIMIT 6");
$qryLinks->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
$qryLinks->bindValue("status_registro", 'A', PDO::PARAM_STR);
$qryLinks->execute();
$buscaLinks = $qryLinks->fetchAll(PDO::FETCH_ASSOC);

if (count($buscaLinks) > 0) {
?>

    <div class="links-geral">
        <div class="container">
            <div class="titulo-links" uk-scrollspy="cls: uk-animation-slide-top; delay: 600; repeat: false">
                <h1>Lin</h1>
                <h2>ks</h2>
            </div>
            <div class="links-acesso">
                <?php foreach ($buscaLinks as $indexLinks => $links) { ?>
                    <a href="<?= $links['link'] ?>" target="_blank" uk-scrollspy="cls: uk-animation-slide-bottom; delay: 600; repeat: false"> > <?= $links['titulo'] ?></a><br><br>
                <?php } ?>
            </div>
            <div class="botao-ver-todos-eventos">
                <a href="<?= $CAMINHO ?>agenda-eventos/">
                    <div class="ver-todo botao col-xs-3 col-lg-5 alinha-center acessibilidade">
                    ACESSAR OUTROS LINKS
                </a>
            </div>
        </div>
    </div>
<?php } ?>