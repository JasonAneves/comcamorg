<?php

$qryClienteEmail = Conexao::chamar()->prepare("SELECT * FROM cliente_configuracao
                                                    WHERE id_cliente = :id_cliente
                                                    AND status_registro = 'A'");
$qryClienteEmail->bindValue("id_cliente", $idCliente, PDO::PARAM_INT);
$qryClienteEmail->execute();
$clienteEmail = $qryClienteEmail->fetchAll(PDO::FETCH_ASSOC);

// require __DIR__ . '/envia_email.php';
if (!empty($_POST)) {


    if ($_SESSION['validacao']) {
        // if(!$verified) {

        $mens = "Selecione a imagem correta...";
    } else if (empty($_POST['nome'])) {

        $mens = "Informe seu nome!";
    } else if (empty($_POST['email']) || filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) === false) {

        $mens = "Forne&ccedil;a um e-mail v&aacute;lido!";
    } else if (empty($_POST['telefone'])) {

        $mens = "Preencha o campo Mensagem!";
    } else {

        $to = $conteudo['email'];
        $subject = "COMCAM - Contato enviado pelo site";

        $html  = "<html><body>";
        $html .= "<p>" . date("d/m/Y H:i") . "</p>";
        $html .= "<p><strong>Nome: </strong>";
        $html .= "$_POST[nome]</p>";
        $html .= "<p><strong>Email: </strong>";
        $html .= nl2br($_POST['email']) . "</p>";
        $html .= "<p><strong>Telefone: </strong>";
        $html .= nl2br($_POST['telefone']) . "</p>";
        $html .= "<p><strong>Mensagem: </strong>";
        $html .= nl2br($_POST['mensagem']) . "</p>";
        $html .= "<p><strong>IP do remetente: </strong>";
        $html .= $_SERVER['REMOTE_ADDR'] . "</p>";
        $html .= "</body></html>";


        $headers = "COMCAM - Email enviado do formulário Fale Conosco";

        $mensagem = $html;
        $destino[0]['email'] = $clienteEmail[0]['email'];
        $destino[0]['nome'] = "nome";
        $destino[0]['telefone'] = "telefone";
        $destino[0]['mensagem'] = "mensagem";
        $vai = envia_email_aws($destino, $subject, $mensagem, $headers, []);

        $destino2[0]['email'] = $_POST['email'];
        $destino2[0]['nome'] = "nome";
        $vai2 = envia_email($destino2, $subject, "Obrigado, recebemos sua mensagem em breve entraremos em contato", $headers, []);

        if ($vai) {

            $mens = "Sua mensagem foi enviada com sucesso. Em breve entraremos em contato.";
            $_POST['nome'] = "";
            $_POST['email'] = "";
            $_POST['telefone'] = "";
            $_POST['mensagem'] = "";
        } else {

            $mens = "Erro ao enviar a mensagem! Tente novamente mais tarde!";
        }
    }
}

?>
<section>
    <div class="fale-conosco-geral" id="fale-conosco-ancora">
        <div class="container">
            <?php
            if (!empty($_POST) && $mens != "") {

                if (isset($vai) && $vai)
                    echo "<div class='alert alert-success' onclick='$(this).hide();'>{$mens}</div>";
                else
                    echo "<div class='alert alert-danger' onclick='$(this).hide();'>{$mens}</div>";
            }
            ?>
            <div class="titulo-fale-conosco">
                <h1>Fale&nbsp;</h1>
                <h2>Conosco</h2>
            </div>
            <div class="form-fale-conosco" name="fale-conosco" id="fale-conosco-ancora">
                <div id="form-main">
                    <div id="form-div">
                        <form class="form" action="" id="form1" method="POST">
                            <p class="nome-contato ">
                                <input class="form-control" name="nome" type="text" class="" value="<?= isset($_POST['nome']) ? $_POST['nome'] : '' ?>" placeholder="    Nome" id="nome" />
                            </p><br>

                            <p class="email-contato">
                                <input class="form-control" name="email" type="text" class="" value="<?= isset($_POST['email']) ? $_POST['email'] : '' ?>" id="email" placeholder="    Email" />
                            </p><br>

                            <p class="telefone-contato">
                                <input class="form-control" type="tel" name="telefone" class="" value="<?= isset($_POST['telefone']) ? $_POST['telefone'] : '' ?>" id="telefone" placeholder="    Telefone"></input>
                            </p><br>
                            <p class="mensagem-contato">
                                <textarea rows="5" class="form-control" type="text" name="mensagem" class="" value="<?= isset($_POST['mensagem']) ? $_POST['mensagem'] : '' ?>" id="mensagem" placeholder="    Mensagem"></textarea>
                            </p><br>
                            <div class="submit botao-enviar-contato">
                                <button type="submit"> Enviar </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>