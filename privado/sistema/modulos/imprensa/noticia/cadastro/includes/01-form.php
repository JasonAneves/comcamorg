<div class="conteudo">
    <form id="form-cadastro" action="" enctype="multipart/form-data" method="post">
        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Resumo Geral</span></div>
            <div class="card-form-body">
                <div class="row">
                    <div class="col-sm-12 col-lg-4 form-group">
                        <label for="data_noticia" class="control-label">Data de Publicação</label>
                        <div class="input-group date">
                            <input 
                                type="text" 
                                name="data_noticia" 
                                id="data_noticia" 
                                value="<?= empty($id) ? date('d/m/Y') : formata_data($object['data_noticia']) ?>" 
                                class="form-control data input required" 
                                required />
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                    </div>
                    <div class="col-sm-12 col-lg-4 form-group">
                        <label for="hora_noticia" class="control-label">Hora de Publicação</label>
                        <input 
                            type="text" 
                            name="hora_noticia" 
                            id="hora_noticia" 
                            value="<?= empty($id) ? date('h:i') : $object["hora_noticia"] ?>"
                            class="form-control input hora required" 
                            required />
                    </div>
                    <div class="col-sm-12 col-lg-4 form-group">
                        <label for="tipo" class="control-label">Tipo</label>
                        <select name="tipo" id="tipo" class="form-control input required" required>
                            <option value="">&raquo;&nbsp;Selecione</option>
                            <option value="U" <?= ($object["tipo"] == "U" ? "selected" : "") ?>>&Uacute;ltimas Not&iacute;cias</option>
                            <option value="F" <?= ($object["tipo"] == "F" ? "selected" : "") ?>>Foto Destaque</option>
                            <option value="E" <?= ($object["tipo"] == "E" ? "selected" : "") ?>>Especiais</option>
                        </select>
                    </div>
                    <div class="col-sm-12 form-group">
                        <label for="titulo" class="control-label">Título</label>
                            <input 
                                type="text" 
                                name="titulo" 
                                id="titulo" 
                                value="<?= $object['titulo'] ?>" 
                                class="form-control input required" 
                                required 
                                placeholder="Informe a descrição..." />
                    </div>
                    <div class="col-sm-6 form-group">
                        <label for="chapeu" class="control-label">Chapéu</label>
                        <input 
                            type="text" 
                            name="chapeu" 
                            id="chapeu" 
                            value="<?= $object['chapeu'] ?>" 
                            class="form-control input required" 
                            required 
                            placeholder="Informe a descrição..." />
                    </div>
                    <div class="col-sm-6 form-group">
                        <label for="fonte" class="control-label">Fonte</label>
                        <input 
                            type="text" 
                            name="fonte" 
                            id="fonte" 
                            value="<?= $object['fonte'] ?>" 
                            class="form-control input required" 
                            required 
                            placeholder="Informe a descrição..." />
                    </div>
                </div>
            </div>
        </div>

        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Artigo</span></div>
            <div class="card-form-body">
                <div class="row">
                    <div class="col-sm-12 form-group">
                        <textarea 
                            name="artigo" 
                            id="artigo" 
                            class="form-control editor"
                            required><?= $object['artigo'] ?>
                        </textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Galeria de Fotos</span></div>
            <div class="card-form-body">
                <?php require "$root/privado/sistema/classes/galerias/foto.php"; ?>
            </div>
        </div>

        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Anexos Relacionados</span></div>
            <div class="card-form-body">
                <?php include "$root/privado/sistema/classes/galerias/anexo.php"; ?>
            </div>
        </div>

        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Galeria de Vídeos</span></div>
            <div class="card-form-body">
                <?php include "$root/privado/sistema/classes/galerias/video.php"; ?>
            </div>
        </div>

        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Links Relacionados</span></div>
            <div class="card-form-body">
                <?php include "$root/privado/sistema/classes/galerias/link.php"; ?>
            </div>
        </div>
        <?php include "03-button.php"; ?>
        <?php include "04-javaScript.php"; ?>
    </form>
</div>