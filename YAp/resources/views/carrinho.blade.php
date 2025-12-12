@extends('layouts.app')

@section('title', 'Meu Carrinho')

@section('content')
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="icon" href="{{ asset('IMAGE/sereia.ico') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<header>
           <div class="icon-left"> 
    @if(session()->has('usuario_id'))
        <a href="{{ route('conta.show') }}">
            <img src="{{ asset('IMAGE/guest.ico') }}" alt="Perfil">
        </a>
    @else
        <a href="{{ route('login') }}">
            <img src="{{ asset('IMAGE/guest.ico') }}" alt="Login">
        </a>
    @endif
</div>
    <div class="icon-right">
        <a href="{{ route('produtos.index') }}">
            <img src="{{ asset('IMAGE/sereia.ico') }}" alt="Página Inicial">
        </a>
    </div>
    <a href="{{ route('carrinho') }}">
        <div class="logotipo">
            <img src="{{ asset('IMAGE/sacola.ico') }}" alt="Carrinho">
        </div>
    </a>
</header>



<style>

html, body {
    height: 100%;
    margin: 0;
    background-color: #7ee2e2;
    font-family: 'Poppins', sans-serif;
}


header {
    display: flex;
    justify-content: space-between; 
    align-items: center;
    padding: 8px 20px;
    background-color: #006d77;
}

.icon-left, .icon-right {
    display: flex;
    align-items: center;
    gap: 15px;
}

.icon-left img, .icon-right img, .logotipo img {
    width: 30px;
    height: auto;
    cursor: pointer;
    transition: transform 0.2s ease;
}

.icon-left img:hover, .icon-right img:hover, .logotipo img:hover {
    transform: scale(1.1);
}


.container {
    max-width: 900px;
    margin: 60px auto;
    background-color: white;
    border-radius: 25px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    padding: 40px 30px 60px;
    min-height: 60vh;
}


h1 {
    text-align: center;
    color: #006d77;
    font-size: 28px;
    margin-bottom: 20px;
    font-weight: 700;
}


.alert-success {
    background: #d4edda;
    color: #155724;
    padding: 10px;
    border-radius: 8px;
    text-align: center;
    margin-bottom: 20px;
}


.cart-item {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px;
    border-radius: 15px;
    background-color: #f8f9fa;
    margin-bottom: 20px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    position: relative;
}

.cart-item:hover {
    transform: scale(1.02);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.cart-item img {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 12px;
}

.cart-item h3 {
    color: #333;
    margin-bottom: 8px;
}

.cart-item p {
    color: #555;
        padding: 10px;
    margin-bottom: 4px;
}

.cart-item strong {
    color: #000;
    font-size: 1rem;
}

/* ---------- BOTÃO REMOVER ---------- */
.remove-btn {
    position: absolute;
    top: 10px;
    right: 15px;
    background: none;
    border: none;
    color: #e63946;
    font-size: 20px;
    cursor: pointer;
    transition: transform 0.2s ease, color 0.2s ease;
}

.remove-btn:hover {
    transform: scale(1.2);
    color: #b71c1c;
}

/* ---------- CONTROLES DE QUANTIDADE ---------- */
.qty-form {
    margin-top: 8px;
}

.qty-controls {
    display: flex;
    align-items: center;
    gap: 10px;
}

.qty-controls button {
    background-color: #48c6c6;
    color: white;
    border: none;
    font-size: 1.2rem;
    width: 36px;
    height: 36px;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.qty-controls button:hover {
    background-color: #3aa3a3;
}

.qty-controls input {
    width: 60px;
    height: 36px;
    text-align: center;
    font-size: 1rem;
    border: 1px solid #ccc;
    border-radius: 6px;
}

/* ---------- TOTAL ---------- */
.cart-total {
    text-align: center;
    margin-top: 40px;
}

.cart-total h2 {
    font-size: 1.8rem;
    color: #006d77;
    margin-bottom: 20px;
}

/* ---------- BOTÕES ---------- */
.btn, .btn-danger {
    display: inline-block;
    border: none;
    padding: 12px 25px;
    font-size: 1rem;
    border-radius: 12px;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
  
}

.btn {
    background: #48c6c6;
    color: white;
    margin-right: -30vw;
}

.btn:hover {
    background: #3aa3a3;
    transform: scale(1.05);
}

.btn-danger {
    background: #e63946;
    color: white;
    position: relative;
    top: 42px;
    margin-left: 10vw;
}

.btn-danger:hover {
    background: #b71c1c;
    transform: scale(1.05);
}

/* ====== FOOTER ====== */
.footer {
    background: #037c7c;
    color: #ccc;
    padding: 60px 20px 30px;
    font-family: 'Poppins', sans-serif;
    position: relative;
}

.footer-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 40px;
    max-width: 1200px;
    margin: 0 auto;
}

.footer-col h3 {
    color: #fff;
    margin-bottom: 15px;
    font-weight: 600;
    font-size: 1.1em;
}

.footer-icon {
    display: flex;
    justify-content: center;
    align-items: center;
    width: auto;
    height: auto;
}

.footer-icon img {
    width: 40px;
    height: 32px;
    object-fit: contain;
    transition: transform 0.3s ease, opacity 0.3s ease;
}

.footer-icon img:hover {
    transform: scale(1.1);
    opacity: 0.85;
}

.footer p {
    line-height: 1.6;
    color: #aaa;
    font-size: 0.95em;
}

.footer-col ul {
    list-style: none;
    padding: 0;
}

.footer-col ul li {
    margin: 8px 0;
}

.footer-col ul li a {
    color: #bbb;
    text-decoration: none;
    transition: color 0.3s;
}

.footer-col ul li a:hover {
    color: #e91e63;
}

/* ---------- RESPONSIVIDADE ---------- */
@media (max-width: 768px) {
    .cart-item {
        flex-direction: column;
        text-align: center;
    }

    .cart-item img {
        width: 80%;
    }
}
</style>

<div class="container">
    <h1><i class="fa fa-shopping-cart"></i> Meu Carrinho</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @forelse ($itens as $id => $item)
        <div class="cart-item">
            <form action="{{ route('carrinho.remove', $item['id_produto'] ?? $id) }}" method="POST" class="remove-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="remove-btn" title="Remover item">
                    <i class="fa fa-times"></i>
                </button>
            </form>

            <img src="{{ asset($item['imagem_url']) }}" alt="{{ $item['nome'] }}">
           
            <div>
                <h3>{{ $item['nome'] }}</h3>
                <form action="{{ route('carrinho.update') }}" method="POST" class="qty-form">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="produto_id" value="{{ $item['id_produto'] ?? $id }}">
                    <div class="qty-controls">
                        <button type="button" class="dec">−</button>
                        <input class="qty" name="quantidade" type="number" value="{{ $item['quantidade'] }}" min="1">
                        <button type="button" class="inc">+</button>
                    </div>
                </form>
                <p>Preço Unitário: <strong>R$ {{ number_format($item['preco'], 2, ',', '.') }}</strong></p>
                <p>Subtotal: <strong>R$ {{ number_format($item['preco'] * $item['quantidade'], 2, ',', '.') }}</strong></p>
            </div>
        </div>
    @empty
        <p style="text-align:center; color:#555;">Seu carrinho está vazio.</p>
    @endforelse

    @if (count($itens) > 0)
        <div class="cart-total">
            @php
                $total = 0;
                foreach ($itens as $item) {
                    $total += $item['preco'] * $item['quantidade'];
                }
            @endphp
            <h2>Total: R$ {{ number_format($total, 2, ',', '.') }}</h2>

            <form action="{{ route('carrinho.clear') }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger">Limpar Carrinho</button>
            </form>

           <form action="{{ route('endereco.show') }}" method="GET">
    <button type="submit" class="btn btn-success">Comprar</button>
</form>

        </div>
    @endif
</div>

<!-- ====== FOOTER MODERNO YAPURE ====== -->
<footer class="footer">
    <div class="footer-container">

        <div class="footer-col brand">
            <div class="footer-icon">
                <a href="{{ route('produtos.index') }}">
                    <img src="{{ asset('IMAGE/sereia.ico') }}" alt="Página Inicial">
                </a>
            </div>
            <p>Sua loja de suplementos premium. Qualidade, confiança e performance em cada produto.</p>
            <div class="social-icons">
                <a href='https://www.instagram.com/yalitsaudeebeleza?igsh=MWJuM3l4dzRxeWk1ag=='><i class="fab fa-instagram"></i></a>
               <!-- <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-tiktok"></i></a> -->
                <a href="https://wa.me/5513991025834?text=Olá!."><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>

        <div class="footer-col">
            <h3>Institucional</h3>
            <ul>

                <li><a href="#">Nossos Produtos</a></li>
              
            </ul>
        </div>

        <div class="footer-col">
            <h3>Atendimento</h3>
            <ul>
                <li><a href="{{ route('perfil') }}">Central de Ajuda</a></li>
                <li><a href="{{ route('reclame') }}">Fale Conosco</a></li>
            </ul>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; 2025 Yapure. Todos os direitos reservados.</p>
    </div>
</footer>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const incButtons = document.querySelectorAll('.inc');
    const decButtons = document.querySelectorAll('.dec');
    const qtyInputs = document.querySelectorAll('.qty');

    function sendUpdate(form) {
        const formData = new FormData(form);
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(() => location.reload()) // refresh automático
        .catch(error => console.error('Erro ao atualizar quantidade:', error));
    }

    incButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const form = btn.closest('.qty-form');
            const input = form.querySelector('.qty');
            input.value = parseInt(input.value) + 1;
            sendUpdate(form);
        });
    });

    decButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const form = btn.closest('.qty-form');
            const input = form.querySelector('.qty');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
                sendUpdate(form);
            }
        });
    });

    qtyInputs.forEach(input => {
        input.addEventListener('change', function () {
            const form = input.closest('.qty-form');
            if (parseInt(input.value) < 1) input.value = 1;
            sendUpdate(form);
        });
    });
});
</script>
@endsection
