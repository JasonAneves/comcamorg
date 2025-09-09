<section class="localizacao-geral">
    <div class="container">
        <div class="titulo-localizacao" id="localizacao">
            <h1>Locali</h1>
            <h2>zação</h2>
        </div>
        <div class="localizcao-info">
            <img src="<?= $CAMINHO ?>/assets/images/logo-comcam.svg" alt="">
            <div class="infos">
                <li><i class="fa fa-map-marker" aria-hidden="true"></i>
                    <?= $configuracao['endereco'] ?> - <?= $configuracao['bairro'] ?> - Campo Mourão -<?= $configuracao['cep'] ?>
                </li>
                <li>
                    <i class="fa fa-phone" aria-hidden="true"></i>
                    <?= $configuracao['telefone'] ?> <?= $configuracao['telefone2'] ?>
                </li>
                <li>
                    <i class="fa fa-envelope" aria-hidden="true"></i>
                    <?= $configuracao['email'] ?>
                </li>
            </div>
        </div>
    </div>
    <div class="localizacao">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7287.1580208917585!2d-52.37680738166202!3d-24.045906491671552!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94ed753c2a3594a5%3A0x65f2cf7945947b6b!2sComcam!5e0!3m2!1spt-BR!2sbr!4v1659645103559!5m2!1spt-BR!2sbr" width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</section>