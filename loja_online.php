<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Palanca Negra 360° | Loja</title>

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:Arial,sans-serif;
}
body{background:#f4f4f4}

/* HEADER */
header{
  background:#111;
  color:#fff;
  padding:15px 20px;
  display:flex;
  justify-content:space-between;
  align-items:center;
}
.carrinho{cursor:pointer;font-size:18px}

/* PRODUTOS */
.produtos{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:20px;
  padding:20px;
}
.card{
  background:#fff;
  border-radius:8px;
  box-shadow:0 4px 8px rgba(0,0,0,.1);
}
.card img{
  width:100%;
  height:180px;
  object-fit:cover;
}
.card-content{padding:15px}

/* BOTÕES */
button{
  padding:8px;
  border:none;
  border-radius:5px;
  cursor:pointer;
}
.comprar{background:#0a7d3b;color:#fff;width:40%;margin-top:10px}
.remover{background:#b30000;color:#fff;width:50%;margin-top:10px}
.cancelar{background:#f00f0f;color:#fff;width:40%;margin-top:10px}

/* MODAL */
.modal{
  display:none;
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.6);
  justify-content:center;
  align-items:center;
}
.modal-conteudo{
  background:#fff;
  width:360px;
  padding:15px;
  border-radius:8px;
  font-size:13px;
}

/* FATURA */
table{width:100%;border-collapse:collapse;margin-top:6px}
th,td{padding:3px 0}
hr{margin:8px 0}
</style>
</head>

<body>

<header>
  <strong>Palanca Negra 360° | Loja</strong>
  <div class="carrinho" onclick="abrirCarrinho()">🛒 <span id="contador">0</span></div>
</header>

<main>
<div class="produtos">

  <div class="card">
    <img src="imagens/mascaramwanapwo.jpeg">
    <div class="card-content">
      <h3>Máscara Mwana Pwo</h3>
      <p>10.000 AO</p>
      <button class="comprar" onclick="adicionar('Máscara Mwana Pwo',10000)">Comprar</button>
      <button class="remover" onclick="remover('Máscara Mwana Pwo')">Remover</button>
    </div>
  </div>

  <div class="card">
    <img src="imagens/Tambor.jpg">
    <div class="card-content">
      <h3>Tambor</h3>
      <p>30.000 AO</p>
      <button class="comprar" onclick="adicionar('Tambor',30000)">Comprar</button>
      <button class="remover" onclick="remover('Tambor')">Remover</button>
    </div>
  </div>
  <div class="card">
    <img src="imagens/m5.jpg">
    <div class="card-content">
      <h3>Máscara Pwo</h3>
      <p>30.000 AO</p>
      <button class="comprar" onclick="adicionar('Máscara Pwo',30000)">Comprar</button>
      <button class="remover" onclick="remover('Máscara Pwo')">Remover</button>
    </div>
  </div>
  <div class="card">
    <img src="imagens/bonecasartesanais.jpg">
    <div class="card-content">
      <h3>Bonecas Artezanais</h3>
      <p>30.000 AO</p>
      <button class="comprar" onclick="adicionar('Bonecas Artezanais',30000)">Comprar</button>
      <button class="remover" onclick="remover('Bonecas Artezanais')">Remover</button>
    </div>
  </div>
  <div class="card">
    <img src="imagens/estatadopensador.jpg">
    <div class="card-content">
      <h3>Estatua do Pensador</h3>
      <p>30.000 AO</p>
      <button class="comprar" onclick="adicionar('Estatua do Pensador',30000)">Comprar</button>
      <button class="remover" onclick="remover('Estatua do Pensador')">Remover</button>
    </div>
  </div>
  <div class="card">
    <img src="imagens/m7.jpg">
    <div class="card-content">
      <h3>Máscara Chokwe Chikunga</h3>
      <p>30.000 AO</p>
      <button class="comprar" onclick="adicionar('Máscara Chokwe Chikunga',30000)">Comprar</button>
      <button class="remover" onclick="remover('Máscara Chokwe Chikunga')">Remover</button>
    </div>
  </div>
  <div class="card">
    <img src="imagens/longuesso.jpeg">
    <div class="card-content">
      <h3>Longuesso</h3>
      <p>3000 AO</p>
      <button class="comprar" onclick="adicionar('Longuesso',3000)">Comprar</button>
      <button class="remover" onclick="remover('Longuesso')">Remover</button>
    </div>
  </div>
   <div class="card">
    <img src="imagens/paudecabinda.jpeg">
    <div class="card-content">
      <h3>Pau de Cabinda</h3>
      <p>2500 AO</p>
      <button class="comprar" onclick="adicionar('Pau de Cabinda',2500)">Comprar</button>
      <button class="remover" onclick="remover('Pau de Cabinda')">Remover</button>
    </div>
  </div>
   <div class="card">
    <img src="imagens/samacaca.jpeg">
    <div class="card-content">
      <h3>samacaca</h3>
      <p>50.000 AO</p>
      <button class="comprar" onclick="adicionar('samacaca',5000)">Comprar</button>
      <button class="remover" onclick="remover('samacaca')">Remover</button>
    </div>
  </div>
   <div class="card">
    <img src="imagens/ngadiadia.jpeg">
    <div class="card-content">
      <h3>Ngadiadia</h3>
      <p>1000 AO</p>
      <button class="comprar" onclick="adicionar('Ngadiadia',1000)">Comprar</button>
      <button class="remover" onclick="remover('Ngadiadia')">Remover</button>
    </div>
  </div>
   <div class="card">
    <img src="imagens/Hungo.jpg">
    <div class="card-content">
      <h3>Hungo</h3>
      <p>7.000 AO</p>
      <button class="comprar" onclick="adicionar('Hungo',7000)">Comprar</button>
      <button class="remover" onclick="remover('Hungo')">Remover</button>
    </div>
  </div>
   <div class="card">
    <img src="imagens/agogo-de-sapucaiaes.jpg">
    <div class="card-content">
      <h3>Agogo de Sapucaiaes</h3>
      <p>50.000 AO</p>
      <button class="comprar" onclick="adicionar('Agogo de Sapucaiaes',5000)">Comprar</button>
      <button class="remover" onclick="remover('Agogo de Sapucaiaes')">Remover</button>
    </div>
  </div>
   <div class="card">
    <img src="imagens/Reco Reco.jpg">
    <div class="card-content">
      <h3>Reco Reco</h3>
      <p>50.000 AO</p>
      <button class="comprar" onclick="adicionar('Reco Reco',5000)">Comprar</button>
      <button class="remover" onclick="remover('Reco Reco')">Remover</button>
    </div>
  </div>
   <div class="card">
    <img src="imagens/Atabaque.jpg">
    <div class="card-content">
      <h3>Atabaque</h3>
      <p>50.000 AO</p>
      <button class="comprar" onclick="adicionar('Atabaque',5000)">Comprar</button>
      <button class="remover" onclick="remover('Atabaque')">Remover</button>
    </div>
  </div>
   <div class="card">
    <img src="imagens/Pandeiro.jpg">
    <div class="card-content">
      <h3>Pandeiro</h3>
      <p>50.000 AO</p>
      <button class="comprar" onclick="adicionar('Pandeiro',5000)">Comprar</button>
      <button class="remover" onclick="remover('Pandeiro')">Remover</button>
    </div>
  </div>
  <div class="card">
    <img src="imagens/MascaradeTeatro.jpg">
    <div class="card-content">
      <h3>Mascara de Teatro</h3>
      <p>50.000 AO</p>
      <button class="comprar" onclick="adicionar('Mascara de Teatro',5000)">Comprar</button>
      <button class="remover" onclick="remover('Mascara de Teatro')">Remover</button>
    </div>
  </div>
   <div class="card">
    <img src="imagens/Berimbau.jpg">
    <div class="card-content">
      <h3>Berimbau</h3>
      <p>50.000 AO</p>
      <button class="comprar" onclick="adicionar('Berimbau',5000)">Comprar</button>
      <button class="remover" onclick="remover('Berimbau')">Remover</button>
    </div>
  </div>
   <div class="card">
    <img src="imagens/Agogô.jpg">
    <div class="card-content">
      <h3>Agogô</h3>
      <p>50.000 AO</p>
      <button class="comprar" onclick="adicionar('Agogô',5000)">Comprar</button>
      <button class="remover" onclick="remover('Agogô')">Remover</button>
    </div>
  </div>
   <div class="card">
    <img src="imagens/Caxixi.jpg">
    <div class="card-content">
      <h3>Caxixi</h3>
      <p>50.000 AO</p>
      <button class="comprar" onclick="adicionar('Caxixi',5000)">Comprar</button>
      <button class="remover" onclick="remover('Caxixi')">Remover</button>
    </div>
  </div>
   <div class="card">
    <img src="imagens/Endongo.jpg">
    <div class="card-content">
      <h3>Endongo</h3>
      <p>50.000 AO</p>
      <button class="comprar" onclick="adicionar('Endongo',5000)">Comprar</button>
      <button class="remover" onclick="remover('Endongo')">Remover</button>
    </div>
  </div>
   <div class="card">
    <img src="imagens/Mpungi.jpg">
    <div class="card-content">
      <h3>Mpungi</h3>
      <p>50.000 AO</p>
      <button class="comprar" onclick="adicionar('Mpungi',5000)">Comprar</button>
      <button class="remover" onclick="remover('Mpungi')">Remover</button>
    </div>
  </div>
   <div class="card">
    <img src="imagens/Maracas.jpg">
    <div class="card-content">
      <h3>Maracas</h3>
      <p>50.000 AO</p>
      <button class="comprar" onclick="adicionar('Maracas',5000)">Comprar</button>
      <button class="remover" onclick="remover('Maracas')">Remover</button>
    </div>
  </div>
   <div class="card">
    <img src="imagens/Guiro.jpg">
    <div class="card-content">
      <h3>Guiro</h3>
      <p>50.000 AO</p>
      <button class="comprar" onclick="adicionar('Guiro',5000)">Comprar</button>
      <button class="remover" onclick="remover('Guiro')">Remover</button>
    </div>
  </div>
   <div class="card">
    <img src="imagens/Kora.jpg">
    <div class="card-content">
      <h3>Kora</h3>
      <p>50.000 AO</p>
      <button class="comprar" onclick="adicionar('Kora',5000)">Comprar</button>
      <button class="remover" onclick="remover('Kora')">Remover</button>
    </div>
  </div>
   <div class="card">
    <img src="imagens/Campana.jpg">
    <div class="card-content">
      <h3>Campana</h3>
      <p>50.000 AO</p>
      <button class="comprar" onclick="adicionar('Campana',5000)">Comprar</button>
      <button class="remover" onclick="remover('Campana')">Remover</button>
    </div>
  </div>
   <div class="card">
    <img src="imagens/claves.jpg">
    <div class="card-content">
      <h3>Claves</h3>
      <p>50.000 AO</p>
      <button class="comprar" onclick="adicionar('Claves',5000)">Comprar</button>
      <button class="remover" onclick="remover('Claves')">Remover</button>
    </div>
  </div>

</div>
</main>

<!-- CARRINHO / FATURA -->
<div class="modal" id="modal">
  <div class="modal-conteudo">

    <center>
      <strong>COMÉRCIO GERAL (LD)</strong><br>
      Venda Palanca Negra 360°
    </center>

    <p>
      Fatura Nº: <span id="fatNumero"></span><br>
      Nome: Cleite<br>
      Data: <span id="fatData"></span><br>
      Hora: <span id="fatHora"></span>
    </p>

    <table>
      <thead>
        <tr>
          <th align="left">Qnt</th>
          <th align="left">Produto</th>
          <th align="right">Preço</th>
          <th align="right">Tp</th>
        </tr>
      </thead>
      <tbody id="lista"></tbody>
    </table>

    <hr>

    <p><strong>TOTAL:</strong> <span id="total">0</span> AO</p>

    <button class="comprar" onclick="window.print()">IMPRIMIR</button>
    <button class="cancelar" onclick="fechar()">FECHAR</button>

  </div>
</div>

<script>
let carrinho=[];

function atualizar(){
  const lista=document.getElementById("lista");
  const totalSpan=document.getElementById("total");
  const contador=document.getElementById("contador");

  lista.innerHTML="";
  let total=0,agr={};

  carrinho.forEach(p=>{
    if(!agr[p.nome]) agr[p.nome]={preco:p.preco,qtd:1};
    else agr[p.nome].qtd++;
  });

  for(let n in agr){
    let i=agr[n];
    let tp=i.preco*i.qtd;
    total+=tp;

    let tr=document.createElement("tr");
    tr.innerHTML=`
      <td>${i.qtd}</td>
      <td>${n}</td>
      <td align="right">${i.preco.toLocaleString("pt-PT")}</td>
      <td align="right">${tp.toLocaleString("pt-PT")}</td>
    `;
    lista.appendChild(tr);
  }

  totalSpan.textContent=total.toLocaleString("pt-PT");
  contador.textContent=carrinho.length;

  const agora=new Date();
  document.getElementById("fatData").textContent=agora.toLocaleDateString("pt-PT");
  document.getElementById("fatHora").textContent=agora.toLocaleTimeString("pt-PT");
  document.getElementById("fatNumero").textContent="PN-"+Math.floor(Math.random()*90000+10000);
}

function adicionar(nome,preco){
  carrinho.push({nome,preco});
  atualizar();
}
function remover(nome){
  const i=carrinho.findIndex(p=>p.nome===nome);
  if(i>-1){carrinho.splice(i,1);atualizar();}
}
function abrirCarrinho(){
  atualizar();
  document.getElementById("modal").style.display="flex";
}
function fechar(){
  document.getElementById("modal").style.display="none";
}
</script>

</body>
</html>