<?php
require __DIR__ . "/header.php"; ?>

<div class="is-flex has-background-info p-4 is-align-items-center is-justify-content-space-between">
    <div>
        <div class="buttons">
            <a class="button is-warning" id="btnGravar">
                <span class="icon">
                    <i class="fi-xnsuxm-hard-floppy"></i>
                </span>
                <span>Gravar</span>
            </a>
            <a class="button is-success" id="btnLer">
                <span class="icon">
                    <i class="fi-xwluxm-eye-wide"></i>
                </span>
                <span>Ler</span>
            </a>
        </div>
    </div>
    <div>
        <h1 class="title is-6 is-uppercase">Teste Técnico | Turim</h1>
    </div>
</div>

<div class="p-6">
    <div class="columns">

        <div class="column is-7">
            <div class="field">
                <label class="label">Nome</label>
                <div class="control">
                    <input class="input" type="text" placeholder="Digite o nome do pai" id="txtPai">
                </div>
            </div>

            <div class="field">
                <button class="button is-warning" id="btnIncluir">
                    <span class="icon">
                        <i class="fi-xnluxm-square-checkbox-checked"></i>
                    </span>
                    <span>Incluir</span>
                </button>
            </div>


            <div class="mt-5">
                <h3 class="title is-narrow is-5 has-text-centered">Tabela de pessoas</h3>
                <table class="table is-bordered is-striped is-hoverable is-fullwidth is-narrow">
                    <thead>
                        <tr class="has-background-light">
                            <th>Listagem de pais e filhos</th>
                            <th class="has-text-centered" style="width: 120px;">Ações</th>
                        </tr>
                    </thead>
                    <tbody id="tabelaCorpo">
                    </tbody>
                </table>
            </div>
        </div>



        <div class="column">
            <div class="field">
                <label class="label">Observações</label>
                <div class="control">
                    <textarea
                        class="textarea"
                        rows="10" id="txtJson"></textarea>
                </div>
            </div>
        </div>

    </div>
    
</div>
<?php
require __DIR__ . "/footer.php"; ?>