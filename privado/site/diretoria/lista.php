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

    .titulo-nome {
        font-family: 'Roboto';
        font-size: 40px;
        text-align: left;
        letter-spacing: -0.35px;
        color: #00508A;
        font-weight: 700;
    }

    .nome {
        font-family: 'Roboto';
        font-size: 25px;
        text-align: left;
        letter-spacing: -0.35px;
        color: #3f4e55;
        font-weight: 500;
    }

    .email {
        font-family: 'Roboto';
        font-size: 25px;
        text-align: left;
        letter-spacing: -0.35px;
        color: #3f4e55;
    }

    .geral {
        display: flex;
        grid-gap: 11rem;
        align-items: center;
        padding: 21px 0;
    }

    .titulo-nome::after {
        content: "";
        position: relative;
        display: block;
        width: 631px;
        height: 3px;
        background: #3C61A7;
        bottom: 86px;
        left: -283px;
    }

    .nome::after {
        content: "";
        position: relative;
        display: block;
        width: 631px;
        height: 3px;
        background: #3C61A7;
        bottom: -90px;
        left: -283px;
    }

    .artigo {
        padding: 86px 0;
    }

    .localizacao h1 {
        padding: 14px 0;
    }

    .iframe {
        padding: 30px 0;
    }

    p {
        font-family: "Roboto";
    }

    h1 {
        font-family: "Montserrat";
    }

    @media(max-width: 600px) {
        .geral img {
            width: 154px !important;
            height: 152px !important;
        }

        .geral {
            grid-gap: 2rem;
        }

        .titulo-nome::after {
            display: none;
        }

        .nome::after {
            display: none;
        }
    }
</style>

<?php
// $html = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d34781.46704001798!2d-52.86717773853264!3d-23.60607697946848!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9492967c3c084e15%3A0x687880f51dc0f0e!2zUGFyYW5hdmHDrSwgUFI!5e0!3m2!1spt-BR!2sbr!4v1660330315593!5m2!1spt-BR!2sbr';
// preg_match('/pb=!([A-Za-z0-9-!-.-]+)/', $html, $matches);
// echo $matches[1];

$registroObj = Conexao::chamar()->prepare("SELECT * FROM diretoria WHERE status_registro = :status_registro");
$registroObj->bindValue(":status_registro", "A", PDO::PARAM_STR);
$registroObj->execute();
$registros = $registroObj->fetchAll(PDO::FETCH_ASSOC);

?>
<div class="container">
    <section>
        <div class="titulo-assosiacao d-flex justify-content-between align-items-center">
            <h1> Diretoria </h1>
        </div>
        <?php foreach ($registros as $registro) { ?>
            <div class="pref-info">
                <!-- <div class="titulo-pref" style="padding: 60px 0;">
                <h2>Prefeito</h2>
            </div> -->
                <div class="geral">
                    <img src="<?= $CAMINHOIMG ?>/<?= $registro['foto'] ?>" style="width: 300px;border-radius: 50%;height: 260px;border: solid 11px #c9c9c9;object-fit: cover;z-index: 99999;">
                    <div class="titulo ">
                        <p class="titulo-nome ">
                            <?= $registro['nome'] ?><br>
                        </p>
                        <p class="nome">
                            <?= $registro['cargo'] ?>
                        </p>
                        <p class="email">
                            <?= $registro['email'] ?>
                        </p>
                    </div>
                </div>
                <div class="artigo">
                    <p>
                        <?= formataArtigo($registro['artigo']) ?>
                        <?php echo ($registro['fonte']) ? ("Fonte: " . '<i><b>' . $registro['fonte']) . '</b></i>' : ''; ?>
                    </p>
                </div>
            </div>
        <?php } ?>


    </section>

</div>