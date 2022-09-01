<?php 


$qryVideo = Conexao::chamar()->prepare("SELECT * FROM video
                                        WHERE id_cliente = :id_cliente
                                        AND status_registro = :status_registro
                                        ORDER BY id DESC
                                        LIMIT 6");
$qryVideo->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
$qryVideo->bindValue("status_registro", 'A', PDO::PARAM_STR);
$qryVideo->execute();
$BuscaVideos = $qryVideo->fetchAll(PDO::FETCH_ASSOC);

$contador = 5;


if (count($BuscaVideos) > 0) {
?>


<section class="galeria-videos-geral">
    <div class="container">
        <div class="titulo-galeria-videos" uk-scrollspy="cls: uk-animation-slide-top; delay: 600; repeat: false">
            <h1>Galeria de&nbsp;</h1>
            <h2>Videos</h2>
        </div>
        <div class="galeria-desc-video col-lg-2 hidden-md hidden-xs hidden-sm" uk-scrollspy="cls: uk-animation-slide-left; delay: 600; repeat: false">
            <div class="titulo-desc">
                <span>Galeria de Videos</span>
            </div>
            <div class="descricao-galeria">
                <p>Cras malesuada, felis placerat convallis suscipit, quam sapien molestie ligula, vel pulvinar eros diam quis massa. Morbi velit ante, sodales</p>
            </div>
        </div>
        <div class="block col-lg-10">
            <div class="block_content" id="game_highlights">
                <div class="leftcol">
                    <div class="highlight_ctn">
                        <div class="highlight_overflow">

                            <div id="highlight_player_area">

                                <div class="highlight_player_item highlight_movie"> <iframe src="https://www.youtube.com/embed/<?= parse_yturl($BuscaVideos[0]['link']); ?>" frameborder="0" allowfullscreen></iframe> </div>

                            </div>

                            <div id="highlight_strip">


                            <?php foreach ($BuscaVideos as $value ) {  ?>

                                <div class="highlight_strip_item" uk-scrollspy="cls: uk-animation-fade; delay: <?= $contador++ ?>00; repeat: false">

                                    <a href="https://img.youtube.com/vi/<?= parse_yturl($value['link']) ?>/default.jpg" class="movie"><img src="https://img.youtube.com/vi/<?= parse_yturl($value['link']) ?>/default.jpg" class="teste"></a>
                                    <p><?= $value['titulo'] ?></p>

                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div style="clear: both;"></div>

        </div>

    </div>
    <div class="botao-ver-todos-videos">
        <a href="<?= $CAMINHO ?>galeria-videos/">
            <div class="ver-todo-videos botao-videos col-xs-3 col-lg-3 alinha-center acessibilidade">
                VISITAR GALERIAS
        </a>
    </div>
</section>

<?php } ?>






<script>
    (function() {

        // $('#highlight_player_area').html('<div class="highlight_player_item highlight_movie"> <iframe width="620" height="349" src="https://www.youtube.com/embed/EBprFFRUuqU" frameborder="0" allowfullscreen></iframe> </div>');

        $('.highlight_strip_item a:first').addClass("focus");


        // O FDP TA AQUI, AGENTA ELE
        $('.movie').click(fncClick);

        function fncClick(e) {

            var hrefVar = $(this).attr("href");
            var movieCheck = $(this).hasClass('movie');

            $('.highlight_strip_item a').removeClass('focus');
            $(this).addClass('focus');

            if (movieCheck == true) {

                hrefVar = $(this).attr("href");

                var movieIndex = hrefVar.split('/');

                var movieID = movieIndex[4]; // _7ssn3bUxHE

                var movieVar = 'https://www.youtube.com/embed/' + movieID;

                var movieWidth = 630;

                var movieHeight = 481;

                var movieFrame = 0;

                $('#highlight_player_area').fadeIn("slow", function() {
                    $(this).html("<iframe width='" + movieWidth + "' height='" + movieHeight + "' src='" + movieVar + "' frameborder='" + movieFrame + "' allowfullscreen></iframe>");
                });

            } else {

                // $('#highlight_player_area').fadeIn("slow", function() {
                //     $(this).html("<img src='" + hrefVar + "'/>");
                // });

            }

            e.preventDefault();

        }

    })(jQuery);
</script>