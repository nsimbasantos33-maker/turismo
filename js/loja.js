let carrinho = [];
let total = 0;

function atualizarCarrinho() {
    const lista = document.getElementById("lista");
    const totalSpan = document.getElementById("total");
    const contador = document.getElementById("contador");

    lista.innerHTML = "";

    carrinho.forEach(item => {
        const li = document.createElement("li");
        li.textContent = `${item.nome} - ${item.preco} AO`;
        lista.appendChild(li);
    });

    totalSpan.textContent = total + " AO";
    contador.textContent = carrinho.length;
}

function adicionarCarrinho(nome, preco) {
    carrinho.push({ nome, preco });
    total += preco;
    atualizarCarrinho();
}

function removerCarrinho(nome) {
    const index = carrinho.findIndex(item => item.nome === nome);
    if (index !== -1) {
        total -= carrinho[index].preco;
        carrinho.splice(index, 1);
        atualizarCarrinho();
    }
}

function abrirCarrinho() {
    document.getElementById("modal").style.display = "flex";
}

function cancelar() {
    document.getElementById("modal").style.display = "none";
}

function comprar() {
    if (carrinho.length === 0) {
        alert("O carrinho está vazio!");
        return;
    }

    alert("Compra realizada com sucesso!");
    carrinho = [];
    total = 0;
    atualizarCarrinho();
    cancelar();
}
