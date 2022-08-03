<div class="conteudo">
    <form id="form-cadastro" action="" enctype="multipart/form-data" method="post">
        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Informações Gerais</span></div>
            <div class="card-form-body">
                <div class="col-sm-12 form-group">                    
                    <label for="descricao" class="control-label">Descrição</label>
                    <input 
                        type="text" 
                        name="descricao" 
                        id="descricao" 
                        value="<?= $object['descricao'] ?>" 
                        class="form-control input required" 
                        placeholder="Informe a descrição..."
                        required />
                </div>
                <div class="col-sm-12 form-group">
                    <div class="row" style="display:flex; align-items:end;">
                        
                    </div>
                </div>
            </div>
        </div>
        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Anexos Relacionados</span></div>
            <div class="card-form-body">
                <?php include "$root/privado/sistema/classes/galerias/anexo.php"; ?>
            </div>
        </div>
        <?php include "03-button.php"; ?>
        <?php include "04-javaScript.php"; ?>
    </form>
</div>
