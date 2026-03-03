var txtJson = document.querySelector("#txtJson")
var btnInclude = document.querySelector("#btnIncluir")
var txtParent = document.querySelector("#txtPai")
var bodyTable = document.querySelector("#tabelaCorpo")
var btnRecord = document.querySelector("#btnGravar")
var btnRead = document.querySelector("#btnLer")

var json = {
    "pessoas": []
}

txtJson.textContent = JSON.stringify(json, null, 10)

btnInclude.addEventListener('click', function () {
    if (txtParent.value == -"") return

    let newData = {
        "nome": `${txtParent.value}`,
        "filhos": []
    }

    json.pessoas.push(newData)
    txtJson.textContent = JSON.stringify(json, null, 10)
    txtParent.value = ""

    renderTable()
})

btnRecord.addEventListener('click', function () {
    fetch('/gravar', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(json)
    })
        .then(response => response.json())
        .then(data => console.log(data))
        .catch(error => console.error('Error:', error))
})

btnRead.addEventListener('click', function () {
    fetch('/ler', {
        method: 'GET'
    })
    .then(response => response.json())
    .then(data => {
        const group = {};

        data.pessoas.forEach(item => {
            if (!group[item.nome]) {
                group[item.nome] = {
                    nome: item.nome,
                    filhos: []
                };
            }
            if (item.filho) {
                group[item.nome].filhos.push(item.filho);
            }
        });

        json.pessoas = Object.values(group);

        txtJson.textContent = JSON.stringify(json, null, 10);
        renderTable();

        console.log("Dados processados para a tabela:", json);
    })
    .catch(error => console.error('Erro ao ler dados:', error));
});

function renderTable() {
    let finalHtml = ""

    json.pessoas.forEach((pessoa, index) => {
        let childHtml = ""

        if (pessoa.filhos && pessoa.filhos.length > 0) {
            pessoa.filhos.forEach((filho, childIndex) => {
                childHtml += `
                <tr>
                    <td class="pl-4">
                        ${filho}
                    </td>
                    <td class="has-text-centered">
                       <button class="button is-danger is-small" onclick="removeChildList(${index},${childIndex})">
                            <span class="icon is-small"><i class="fi-xnsuxl-trash-bin"></i></span>
                        </button>
                    </td>
                </tr>`
            })
        } else {
            childHtml = `<tr><td colspan="2" class="pl-5 is-size-7 has-text-grey">Nenhum filho cadastrado</td></tr>`
        }

        finalHtml += `
        <tr class="has-background-white-bis">
            <td><strong>${pessoa.nome}</strong></td>
            <td class="has-text-centered">
                <button class="button is-danger is-small" onclick="removeItem(${index})">
                    <span class="icon is-small"><i class="fi-xnsuxm-trash-bin"></i></span>
                    <span>Remover</span>
                </button>
            </td>
        </tr>
        <tr>
            <td colspan="2" class="p-0">
                <table class="table is-fullwidth is-narrow">
                    <tbody>
                        ${childHtml}
                    </tbody>
                </table>
            </td>
        </tr>
        <div class="is-flex p-2 is-justify-content-center">
            <button class="button is-info is-small" onclick="addChildList(${index})">
                    <span class="icon is-small"><i class="fi-xwsuxm-plus-solid"></i></span>
                    <span>Adicionar filho</span>
            </button>
        </div>`
    })

    bodyTable.innerHTML = finalHtml


    window.friconix_update()

    txtJson.style.height = 'auto'
    txtJson.style.height = txtJson.scrollHeight + 'px'

}

function removeItem(index) {
    json.pessoas.splice(index, 1)
    txtJson.textContent = JSON.stringify(json, null, 4)
    renderTable()
}

function addChildList(index) {
    const nomeFilho = prompt("Digite o nome do filho para " + json.pessoas[index].nome)

    if (nomeFilho && nomeFilho.trim() !== "") {
        json.pessoas[index].filhos.push(nomeFilho.trim())

        txtJson.textContent = JSON.stringify(json, null, 10)

        renderTable()

        txtJson.style.height = 'auto'
        txtJson.style.height = txtJson.scrollHeight + 'px'
    }
}

function removeChildList(parentIndex, childIndex) {
    json.pessoas[parentIndex].filhos.splice(childIndex, 1)

    txtJson.textContent = JSON.stringify(json, null, 10)

    renderTable()

}