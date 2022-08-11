<section class="geral-topo">
    <div class="container topo-logo">
        <div class="topo-logo-busca">
            <div class="logo-carlopolis col-lg- col-md-4"  uk-scrollspy="cls: uk-animation-slide-left; delay: 500; repeat: false">
>
                <a href="<?= $CAMINHO ?>">
                    <img src="<?= $CAMINHO ?>/assets/images/logo-comcam.svg" alt="COMCAM">
                </a>
            </div>
            <div class="busca-topo col-lg-5 col-md-6">
                <div class="busca-redes">

                    <div id="conteudo-pesquisa" class="col-lg-12 col-md-12" uk-scrollspy="cls: uk-animation-slide-right; delay: 500; repeat: false">

                        <form name="buscanews" method="POST" action="<?= $CAMINHO ?>pesquisa/">
                            <div class="input-group">
                                <input name="busca" type="text" class="form-control placeholder1" id="ipt-pesquisa" placeholder="O que você procura?">
                                <i class="fa fa-search" aria-hidden="true"></i>
                            </div>
                        </form>
                    </div>
                    <!-- <div class="pesquisa hidden-lg hidden-md hidden-xs">
                    <a href="#openModal">
                        <img src="<?= $CAMINHO ?>/assets/images/procurar.svg">
                    </a>
                </div> -->
                </div>
            </div>
        </div>

    </div>
    <div class="barra-progresso">
        <svg class="progress-circle svg-content"  width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>

    
</section>

