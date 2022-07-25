<?php
    $NomedaPagina = "Acesso Rápido";
    $sqlAcesso = Conexao::chamar()->prepare("SELECT l.*, lc.descricao
                                                       FROM link l
                                                  LEFT JOIN link_categoria lc
                                                         ON lc.id = l.id_categoria
                                                      WHERE l.status_registro = :status_registro
                                                        AND l.id_cliente = :id_cliente
                                                        AND l.id_categoria = :id_categoria
                                                   ORDER BY id");
    $sqlAcesso->bindValue( ":status_registro", "A", PDO::PARAM_STR);
    $sqlAcesso->bindValue( ":id_cliente", $cliente, PDO::PARAM_STR);
    $sqlAcesso->bindValue( ":id_categoria", "2", PDO::PARAM_STR);
    $sqlAcesso->execute();
    $sqlAcesso = $sqlAcesso->fetchAll(PDO::FETCH_ASSOC);
?>
<style>
    h2{
        text-align: center;
        text-transform: uppercase;
    }
    .pagina_interna ul li{
        text-align: left;
        font-weight: 600;
        font-size: 125%;
    }
    .pagina_interna ul li ul li{
        text-align: left;
        list-style: none;
        padding-left: 0;
        font-weight: 300;
        font-size: 90%;
    }
    .pagina_interna .item{
        color: #00008C;
        font-weight: 500;
    }
    .card {
        font-size: 1em;
        overflow: hidden;
        padding: 0;
        margin: 1em 1.5em;
        border: none;
        border-radius: .28571429rem;
        box-shadow: 0 1px 3px 0 #d4d4d5, 0 0 0 1px #d4d4d5;
    }

    .card-block {
        font-size: 1em;
        position: relative;
        margin: 1em;
        padding: 1em;
        border: none;
        border-top: 1px solid rgba(34, 36, 38, .1);
        box-shadow: none;
    }

    .card-img-top {
        display: block;
        width: 100%;
        height: 150px;
    }

    .card-title {
        font-size: 1em;
        font-weight: 700;
        text-align: center;
        line-height: 1.2857em;
    }

    .card-text {
        clear: both;
        margin-top: .5em;
        color: rgba(0, 0, 0, .68);
    }

    .card-footer {
        font-size: 1em;
        position: static;
        top: 0;
        left: 0;
        max-width: 100%;
        padding: .75em 1em;
        color: rgba(0, 0, 0, .4);
        border-top: 1px solid rgba(0, 0, 0, .05) !important;
        background: #fff;
    }

    .card-inverse .btn {
        border: 1px solid rgba(0, 0, 0, .05);
    }
</style>

<div class="row pagina_interna">

    <div class="container" style="background: #EEEEEE; min-height: 500px;">
        
        <h2><?=$NomedaPagina?></h2>

            <?php foreach ($sqlAcesso as $key => $acesso) { ?> 
                
            <a href="<?= $CAMINHO?>/acesso/<?= $acesso['id']?>">
                <div class="list-group">
                    <a href="<?= $acesso['url_link']?>" target="_blank" class="list-group-item">
                        <h3 class="list-group-item-heading"><i class="fa fa-globe" aria-hidden="true"></i>&nbsp;<?= $acesso['titulo']?></h3>
                    </a>
                </div>
            </a>
            <?php }?>
            
    </div>

</div>