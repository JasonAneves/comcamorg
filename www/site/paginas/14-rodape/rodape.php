<?php

$qryClienteLog = Conexao::chamar()->prepare("SELECT data_acesso

                                            FROM controle_log_acesso 

                                            WHERE id_cliente = :id_cliente

                                            ORDER BY id DESC

                                            LIMIT 1");
$qryClienteLog->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
$qryClienteLog->execute();
$clienteLog = $qryClienteLog->fetch(PDO::FETCH_ASSOC);

?>


<section class="rodape-geral">
    <div class="container">
        <div class="rodape">
            <div class="rodape-atualizacao">
                Última atualização do site: <?= formata_data_hora($clienteLog['data_acesso']) ?>
            </div>
            <div class="rodape-logo">
                <a href="http://ingadigital.com.br/" target="_blank">
                <img src="<?= $CAMINHO ?>/assets/images/inga.svg" alt="Inga Digital">
                </a>
            </div>
        </div>
    </div>
</section>