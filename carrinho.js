// ========== GERENCIAMENTO DO CARRINHO ==========

// Carregar carrinho do localStorage
function getCart() {
  const cart = localStorage.getItem('carrinho');
  return cart ? JSON.parse(cart) : [];
}

// Salvar carrinho no localStorage
function saveCart(cart) {
  localStorage.setItem('carrinho', JSON.stringify(cart));
  updateCartCount();
}

// Atualizar contador do carrinho
function updateCartCount() {
  const cart = getCart();
  const count = cart.reduce((total, item) => total + item.quantidade, 0);
  const cartCountElements = document.querySelectorAll('#cart-count');
  cartCountElements.forEach(el => el.textContent = count);
}

// Adicionar produto ao carrinho
function adicionarAoCarrinho(produtoId, quantidade = 1) {
  const produtos = JSON.parse(localStorage.getItem('produtos'));
  const produto = produtos[produtoId];
  
  if (!produto) {
    alert('Produto não encontrado!');
    return;
  }

  const cart = getCart();
  const itemExistente = cart.find(item => item.id === produtoId);

  if (itemExistente) {
    itemExistente.quantidade += quantidade;
  } else {
    cart.push({
      id: produtoId,
      nome: produto.nome,
      preco: produto.preco,
      freteGratis: produto.freteGratis,
      valorFrete: produto.valorFrete,
      imagem: produto.imagens[0],
      quantidade: quantidade
    });
  }

  saveCart(cart);
  alert('✅ Produto adicionado ao carrinho!');
}

// Remover produto do carrinho
function removerDoCarrinho(produtoId) {
  let cart = getCart();
  cart = cart.filter(item => item.id !== produtoId);
  saveCart(cart);
  renderizarCarrinho();
}

// Atualizar quantidade
function atualizarQuantidade(produtoId, novaQuantidade) {
  if (novaQuantidade < 1) {
    removerDoCarrinho(produtoId);
    return;
  }

  const cart = getCart();
  const item = cart.find(item => item.id === produtoId);
  if (item) {
    item.quantidade = novaQuantidade;
    saveCart(cart);
    renderizarCarrinho();
  }
}

// Calcular totais
function calcularTotais() {
  const cart = getCart();
  let subtotal = 0;
  let freteTotal = 0;

  cart.forEach(item => {
    subtotal += item.preco * item.quantidade;
    if (!item.freteGratis) {
      freteTotal += item.valorFrete;
    }
  });

  const total = subtotal + freteTotal;

  return { subtotal, freteTotal, total };
}

// Renderizar carrinho
function renderizarCarrinho() {
  const cart = getCart();
  const carrinhoVazio = document.getElementById('carrinho-vazio');
  const carrinhoConteudo = document.getElementById('carrinho-conteudo');
  const cartItems = document.getElementById('cart-items');

  if (cart.length === 0) {
    carrinhoVazio.style.display = 'block';
    carrinhoConteudo.style.display = 'none';
    return;
  }

  carrinhoVazio.style.display = 'none';
  carrinhoConteudo.style.display = 'block';

  // Renderizar itens
  cartItems.innerHTML = cart.map(item => `
    <div class="card mb-3">
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col-md-2">
            <img src="${item.imagem}" class="img-fluid rounded" alt="${item.nome}">
          </div>
          <div class="col-md-4">
            <h5>${item.nome}</h5>
            <p class="text-muted mb-0">R$ ${item.preco.toFixed(2).replace('.', ',')}</p>
            ${item.freteGratis ? '<span class="badge bg-success">Frete Grátis</span>' : `<span class="badge bg-warning text-dark">Frete: R$ ${item.valorFrete.toFixed(2).replace('.', ',')}</span>`}
          </div>
          <div class="col-md-3">
            <div class="input-group">
              <button class="btn btn-outline-secondary" onclick="atualizarQuantidade('${item.id}', ${item.quantidade - 1})">-</button>
              <input type="number" class="form-control text-center" value="${item.quantidade}" onchange="atualizarQuantidade('${item.id}', parseInt(this.value))" min="1" style="max-width: 60px;">
              <button class="btn btn-outline-secondary" onclick="atualizarQuantidade('${item.id}', ${item.quantidade + 1})">+</button>
            </div>
          </div>
          <div class="col-md-2 text-end">
            <strong>R$ ${(item.preco * item.quantidade).toFixed(2).replace('.', ',')}</strong>
          </div>
          <div class="col-md-1 text-end">
            <button class="btn btn-danger btn-sm" onclick="removerDoCarrinho('${item.id}')">🗑️</button>
          </div>
        </div>
      </div>
    </div>
  `).join('');

  // Atualizar resumo
  const { subtotal, freteTotal, total } = calcularTotais();
  document.getElementById('subtotal').textContent = `R$ ${subtotal.toFixed(2).replace('.', ',')}`;
  
  if (freteTotal === 0) {
    document.getElementById('frete-total').innerHTML = '<span class="text-success">GRÁTIS</span>';
  } else {
    document.getElementById('frete-total').textContent = `R$ ${freteTotal.toFixed(2).replace('.', ',')}`;
  }
  
  document.getElementById('total').textContent = `R$ ${total.toFixed(2).replace('.', ',')}`;
}

// ========== CHECKOUT ==========

function irParaCheckout() {
  document.getElementById('checkout-area').style.display = 'block';
  document.getElementById('checkout-area').scrollIntoView({ behavior: 'smooth' });
  
  // Gerar opções de parcelamento
  const { total } = calcularTotais();
  gerarOpcoesParcelas(total);
  
  // Atualizar total PIX
  const totalPix = total * 0.95; // 5% desconto
  document.getElementById('total-pix').textContent = `R$ ${totalPix.toFixed(2).replace('.', ',')}`;
  
  // Gerar QR Code e código PIX
  gerarQRCode();
  gerarCodigoPix();
  
  // Iniciar timer PIX
  iniciarTimerPix();
}

function gerarOpcoesParcelas(total) {
  const selectParcelas = document.getElementById('parcelas');
  selectParcelas.innerHTML = '';
  
  for (let i = 1; i <= 12; i++) {
    const valorParcela = total / i;
    const option = document.createElement('option');
    option.value = i;
    option.textContent = `${i}x de R$ ${valorParcela.toFixed(2).replace('.', ',')} ${i === 1 ? 'à vista' : 'sem juros'}`;
    selectParcelas.appendChild(option);
  }
  
  selectParcelas.addEventListener('change', function() {
    const parcelas = parseInt(this.value);
    const valorParcela = total / parcelas;
    document.getElementById('valor-parcela').textContent = `${parcelas}x de R$ ${valorParcela.toFixed(2).replace('.', ',')} sem juros`;
  });
  
  // Trigger inicial
  selectParcelas.dispatchEvent(new Event('change'));
}

// ========== MÉTODOS DE PAGAMENTO ==========

// Alternar entre métodos
document.addEventListener('DOMContentLoaded', function() {
  const metodosPagamento = document.querySelectorAll('input[name="metodo-pagamento"]');
  metodosPagamento.forEach(metodo => {
    metodo.addEventListener('change', function() {
      document.querySelectorAll('.payment-area').forEach(area => area.style.display = 'none');
      document.getElementById(`area-${this.value}`).style.display = 'block';
    });
  });

  // Alternar entre tipos de PIX
  const tiposPix = document.querySelectorAll('input[name="tipo-pix"]');
  tiposPix.forEach(tipo => {
    tipo.addEventListener('change', function() {
      document.querySelectorAll('.pix-option').forEach(option => option.style.display = 'none');
      document.getElementById(`pix-${this.value}`).style.display = 'block';
    });
  });

  // Formatação de cartão
  document.getElementById('numero-cartao')?.addEventListener('input', function(e) {
    let value = e.target.value.replace(/\s/g, '');
    let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
    e.target.value = formattedValue;
  });

  document.getElementById('validade')?.addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 2) {
      value = value.slice(0, 2) + '/' + value.slice(2, 4);
    }
    e.target.value = value;
  });

  // Renderizar carrinho ao carregar
  renderizarCarrinho();
  updateCartCount();
});

// ========== PIX ==========

function gerarQRCode() {
  const { total } = calcularTotais();
  const totalPix = total * 0.95;
  
  // Limpar QR code anterior
  const container = document.getElementById('qrcode-container');
  container.innerHTML = '';
  
  // Gerar QR code com dados simulados
  const pixData = `00020126580014BR.GOV.BCB.PIX0136${gerarChavePix()}520400005303986540${totalPix.toFixed(2)}5802BR5925LOJA DO LELECO LTDA6009SAO PAULO62070503***6304${gerarCRC()}`;
  
  new QRCode(container, {
    text: pixData,
    width: 200,
    height: 200,
    colorDark: "#000000",
    colorLight: "#ffffff",
  });
}

function gerarCodigoPix() {
  const { total } = calcularTotais();
  const totalPix = total * 0.95;
  const codigoPix = `00020126580014BR.GOV.BCB.PIX0136${gerarChavePix()}520400005303986540${totalPix.toFixed(2)}5802BR5925LOJA DO LELECO LTDA6009SAO PAULO62070503***6304${gerarCRC()}`;
  document.getElementById('codigo-pix').value = codigoPix;
}

function gerarChavePix() {
  return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
    const r = Math.random() * 16 | 0;
    const v = c === 'x' ? r : (r & 0x3 | 0x8);
    return v.toString(16);
  });
}

function gerarCRC() {
  return Math.random().toString(36).substring(2, 6).toUpperCase();
}

function copiarCodigoPix() {
  const codigoPix = document.getElementById('codigo-pix');
  codigoPix.select();
  document.execCommand('copy');
  alert('✅ Código PIX copiado! Cole no app do seu banco.');
}

let timerPix;
function iniciarTimerPix() {
  let tempoRestante = 600; // 10 minutos
  
  clearInterval(timerPix);
  
  timerPix = setInterval(() => {
    tempoRestante--;
    
    const minutos = Math.floor(tempoRestante / 60);
    const segundos = tempoRestante % 60;
    const display = `${minutos}:${segundos.toString().padStart(2, '0')}`;
    
    document.querySelectorAll('[id^="timer-pix"]').forEach(el => el.textContent = display);
    
    if (tempoRestante <= 0) {
      clearInterval(timerPix);
      alert('⏰ Tempo expirado! Gere um novo código PIX.');
    }
  }, 1000);
}

// ========== BOLETO ==========

function gerarBoleto() {
  const { total } = calcularTotais();
  
  // Gerar dados do boleto
  const dataVencimento = new Date();
  dataVencimento.setDate(dataVencimento.getDate() + 3);
  
  const linhaDigitavel = gerarLinhaDigitavel();
  const codigoBarras = gerarCodigoBarras();
  
  document.getElementById('valor-boleto').textContent = total.toFixed(2).replace('.', ',');
  document.getElementById('vencimento-boleto').textContent = dataVencimento.toLocaleDateString('pt-BR');
  document.getElementById('linha-digitavel').textContent = linhaDigitavel;
  document.getElementById('codigo-barras').textContent = codigoBarras;
  
  document.getElementById('btn-gerar-boleto').style.display = 'none';
  document.getElementById('boleto-gerado').style.display = 'block';
}

function gerarLinhaDigitavel() {
  // Simula linha digitável do boleto
  let linha = '';
  for (let i = 0; i < 47; i++) {
    linha += Math.floor(Math.random() * 10);
    if ([4, 9, 14, 19, 24, 29, 34, 39, 44].includes(i)) {
      linha += ' ';
    } else if ([10, 21, 32].includes(i)) {
      linha += '.';
    }
  }
  return linha;
}

function gerarCodigoBarras() {
  // Simula código de barras visual
  let codigo = '';
  for (let i = 0; i < 44; i++) {
    codigo += Math.random() > 0.5 ? '█' : '▌';
  }
  return codigo;
}

function imprimirBoleto() {
  window.print();
}

function copiarLinhaDigitavel() {
  const linha = document.getElementById('linha-digitavel').textContent;
  navigator.clipboard.writeText(linha).then(() => {
    alert('✅ Linha digitável copiada!');
  });
}

// ========== CONFIRMAR PAGAMENTO ==========

function confirmarPagamento(metodo) {
  let mensagem = '';
  
  if (metodo === 'pix') {
    mensagem = '✅ Pagamento via PIX confirmado!\n\nPedido #' + gerarNumeroPedido() + '\nStatus: Processando\n\nVocê receberá um e-mail com os detalhes.';
  } else if (metodo === 'cartao') {
    // Validar formulário
    const form = document.getElementById('form-cartao');
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }
    
    const parcelas = document.getElementById('parcelas').value;
    mensagem = `✅ Pagamento aprovado!\n\nPedido #${gerarNumeroPedido()}\nPagamento: ${parcelas}x no cartão\nStatus: Confirmado\n\nVocê receberá um e-mail com os detalhes.`;
  } else if (metodo === 'boleto') {
    mensagem = '✅ Boleto gerado com sucesso!\n\nPedido #' + gerarNumeroPedido() + '\nStatus: Aguardando pagamento\n\nO boleto foi enviado para seu e-mail.';
  }
  
  alert(mensagem);
  
  // Limpar carrinho
  localStorage.removeItem('carrinho');
  
  // Redirecionar para home
  setTimeout(() => {
    window.location.href = '../Leleco/index.html';
  }, 2000);
}

function gerarNumeroPedido() {
  return Math.floor(100000 + Math.random() * 900000);
}