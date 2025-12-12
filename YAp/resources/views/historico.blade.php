@extends('layouts.app')

@section('title', 'Histórico de Compras')

@section('content')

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
    body {
        background: #7ee2e2;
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

    .historico-container {
        max-width: 800px;
        margin: 40px auto;
        padding: 20px;
    }

    .historico-title {
        text-align: center;
        font-weight: 700;
        font-size: 28px;
        color: #006d77;
        margin-bottom: 25px;
    }

    .historico-vazio {
        text-align: center;
        font-size: 18px;
        color: #444;
        margin-top: 20px;
    }

    .item-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        border-left: 6px solid #0096a5;
        transition: transform .15s ease, box-shadow .15s ease;
    }

    .item-card:hover {
        transform: scale(1.02);
        box-shadow: 0 6px 16px rgba(0,0,0,0.20);
    }

    .item-card strong {
        font-size: 20px;
        color: #006d77;
    }

    .item-info {
        margin-top: 10px;
        color: #333;
        font-size: 15px;
        line-height: 1.6;
    }

    .item-info span {
        font-weight: 600;
        color: #005f63;
    }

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
</style>

<div class="historico-container">

    <h1 class="historico-title">Histórico de Compras</h1>

    @if (empty($historico))
        <p class="historico-vazio">Você ainda não fez nenhuma compra.</p>
    @else

        @foreach ($historico as $item)

            @php
                $nome   = $item['nome'] ?? 'Produto';
                $quant  = $item['quantidade'] ?? 1;
                $preco  = $item['preco'] ?? 0;
                $data   = $item['data'] ?? 'Sem data';
            @endphp

            <div class="item-card">
                <strong>{{ $nome }}</strong>

                <div class="item-info">
                    Quantidade: <span>{{ $quant }}</span><br>
                    Preço: <span>R$ {{ number_format($preco, 2, ',', '.') }}</span><br>
                    Data: <span>{{ $data }}</span>
                </div>
            </div>

        @endforeach

    @endif

</div>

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
                <a href="https://www.instagram.com/yalitsaudeebeleza?igsh=MWJuM3l4dzRxeWk1ag=='"><i class="fab fa-instagram"></i></a>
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

@endsection
