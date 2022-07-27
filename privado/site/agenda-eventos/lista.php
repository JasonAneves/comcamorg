<div class="row" style="margin:0;">
    <div class="container" style="min-height: 500px;">

        <?php
            try {
                $tabela = "evento";
                $titulo = "Agenda de Eventos";

                if ($_POST['busca'] == 'true') {

                    $termoBusca = stripslashes(trim(strip_tags($_POST['campo_busca'])));
                    $titulo = "Busca / " . $termoBusca;
                   
                }

                if (isset($url[$ii]) && strlen($url[$ii]) > 0 && $url[$ii] !== "pagina" && ($url[$ii] !== "busca") ) {

                        $id = verificaNum($url[$ii]);
                        include "visualiza.php";

                } else {

                    if ($url[$ii] == "busca") $and = "AND (titulo LIKE '%{$termoBusca}%' OR artigo LIKE '%{$termoBusca}%')";

                    $total = Conexao::chamar()->query("SELECT count(*) FROM {$tabela}   WHERE DATA > NOW() AND status_registro = 'A' AND id_cliente = '$cliente' $and")->fetchColumn();

                    if ($total == 1) {

                        $idRegistro = Conexao::chamar()->query("SELECT id FROM {$tabela}  WHERE DATA > NOW() AND status_registro = 'A' AND id_cliente = '$cliente' $and ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
                        $id = $idRegistro['id'];
                        include "visualiza.php";

                    } else {

                      echo "<div style='display: block;width: 100%;margin-bottom: 20px;'><h1 class='acessibilidade' style=\" color: #000000;font-size: 35px;font-weight: bold;font-family: 'Muli', sans-serif;\">{$titulo}</h1></div>";

                        $max = 12;
                        $at = $url[$ii] == "pagina" && !empty($url[$ii + 1]) ? verificaNum($url[$ii + 1]) : 1;
                        $totalPag = $total / $max > intval($total / $max) ? intval($total / $max) + 1 : intval($total / $max);
                        $limit = $max * ($at - 1);

                        try {
                            $qx = Conexao::chamar()->prepare("SELECT * FROM {$tabela}   WHERE DATA > NOW() AND status_registro = :status_registro AND id_cliente = :id_cliente $and ORDER BY id DESC LIMIT $limit,$max");
                            $qx->bindValue(":status_registro", "A", PDO::PARAM_STR);
                            $qx->bindValue(":id_cliente", $cliente, PDO::PARAM_STR);
                            $qx->execute();

                            $ajustaClearBoth = 0;

                            foreach ($qx->fetchAll(PDO::FETCH_ASSOC) as $servicos) {

                                $ft = Conexao::chamar()->query("SELECT foto FROM {$tabela}_foto WHERE id_evento = {$servicos['id']} ORDER BY RAND() LIMIT 1")->fetch();
                                if (!empty($ft['foto'])){

                                    $foto = $CAMINHOIMG . "/" .  "/gd_" . $ft['foto'];
                                } else {

                                    $foto = $CAMINHO . "assets/images/"  . "sem-foto.png";
                                }
                                ?>
                                <div class="col-md-4">
                                    <a href="<?= $CAMINHO ?>eventos/<?= $servicos['id'] ?>">
                                        <div class="thumbnail" style="height: 450px">
                                            <img src="<?= $foto ?>" class="foto-servico-lista img-responsive" style="margin-top: 20px;max-height: 180px"/>
                                            <div class="caption">
                                                <h3 class="acessibilidade" style="font-size: 16px; text-align: center; color: black;"><?= mb_strimwidth($servicos['titulo'], 0, 150) ?></h3>
                                                <h3 class="acessibilidade" style="font-size: 16px; text-align: center; color: black;"><strong>Local: </strong> <?= $servicos['local'] ?></h3>
                                                <h3 class="acessibilidade" style="font-size: 16px; text-align: center; color: black;"><strong>Data: </strong> <?= formata_data($servicos['data']) ?></h3>
            
                                                <p class="acessibilidade text-center">
                                                    <a href="<?= $CAMINHO ?>eventos/<?= $servicos['id'] ?>" class="acessibilidade btn btn-default btn-padrao-verde"  style=" border:none;margin-top: 20px"  role="button">
                                                        <i class="fa fa-question" aria-hidden="true" style="color: #000; margin-right: 5px;"></i>Saiba mais
                                                    </a>
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <?php
                            }
                        } catch (PDOException $e) {

                            echo $e->getMessage();
                        }

                        if ($total > $max) {
                            ?>
                            <ul class="pagination pagination-lg">
                                <?php if ($at > 1) { ?>
                                    <li>
                                        <a href="<?= $CAMINHO ?>eventos/pagina/1">
                                            <i class="fa fa-angle-double-left"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= $CAMINHO ?>eventos/pagina/<?= $at - 1 ?>">
                                            <i class="fa fa-angle-left"></i>
                                        </a>
                                    </li>
                                <?php } ?>
                                <?php
                                $x = $at <= 3 ? 1 : $at - 2;
                                $y = $at >= $totalPag - 2 ? $totalPag : $at + 2;

                                for ($x; $x <= $y; $x++) {
                                    ?>
                                    <li <?php if ($x == $at) echo "class='active'" ?>><a href="<?= $CAMINHO ?>eventos/pagina/<?= $x ?>"><?= $x ?></a></li>
                                <?php } ?>	
                                <?php if ($at < $totalPag) { ?>		  
                                    <li>
                                        <a href="<?= $CAMINHO ?>eventos/pagina/<?= $at + 1 ?>">
                                            <i class="fa fa-angle-right"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= $CAMINHO ?>eventos/pagina/<?= $totalPag ?>">
                                            <i class="fa fa-angle-double-right"></i>
                                        </a>
                                    </li>
                                <?php } ?>
                            </ul>
                            <?php
                        }
                    }
                }
            } catch (PDOException $e) {

                //print_r($e);
            }
            ?>
    </div>
</div>