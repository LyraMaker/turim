<?php
require __DIR__ . "/header.php"; ?>

<div class="is-flex has-background-info p-4 is-align-items-center is-justify-content-space-between">
    <div>
        <div class="buttons">
            <a class="button is-warning">
                <span class="icon">
                    <i class="fi-xnsuxm-hard-floppy"></i>
                </span>
                <span>Gravar</span>
            </a>
            <a class="button is-success">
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
                    <tbody>
                        <tr>
                            <td><strong>Categoria Pai</strong></td>
                            <td class="has-text-centered">
                                <button class="button is-danger is-small is-outlined">
                                    <span class="icon is-small"><i class="fi-xnsuxm-trash-bin"></i></span>
                                    <span>Remover</span>
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="2" style="padding: 0; border-top: none;">
                                <table class="table is-fullwidth is-narrow" style="margin-bottom: 0; background-color: #fafafa;">
                                    <tbody>
                                        <tr>
                                            <td class="pl-4">
                                               Nome do filho 01
                                            </td>
                                            <td class="has-text-centered" style="width: 120px; border-left: 1px solid #dbdbdb;">
                                                <button class="button is-danger is-small is-inverted">
                                                    <span class="icon is-small"><i class="fi-xnsuxm-trash-bin"></i></span>
                                                </button>
                                            </td>
                                        </tr>
                                    
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="has-text-centered">
                    <a class="button is-primary">
                        <span class="icon">
                            <i class="fi-xwsuxm-plus-solid"></i>
                        </span>
                        <span>Adicionar filho</span>
                    </a>
                </div>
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