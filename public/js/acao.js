var txtJson = document.querySelector("#txtJson")
var btnInclude = document.querySelector("#btnIncluir")
var txtFather = document.querySelector("#txtPai")

var json = {
    "pessoas": []
}

txtJson.textContent = JSON.stringify(json,null,10)

btnInclude.addEventListener('click',function(){

    let newData = {
        "nome": `${txtFather.value}`,
        "filhos": [] 
    }

    json.pessoas.push(newData)
    txtJson.textContent = JSON.stringify(json,null,10)
})
