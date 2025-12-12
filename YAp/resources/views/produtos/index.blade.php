@extends('layouts.app')

@section('title', 'Yapure')

@section('content')

<header class="header-fixed">

    <!-- ESQUERDA: LOGO -->
    <div class="header-left">
        <a href="{{ route('produtos.index') }}">
            <img src="{{ asset('IMAGE/sereia.png') }}" class="header-logo" alt="Yapure">
        </a>
    </div>

    <!-- CENTRO: BARRA DE PESQUISA -->
    <div class="header-center">
        <form action="{{ route('produtos.index') }}" method="GET" class="search-bar">
            <div class="search-wrapper">
                <i class="fas fa-search search-icon"></i>

                <input type="search" 
                    name="search"
                    class="search-input"
                    placeholder="Buscar produtos, categorias..."
                    value="{{ request('search') }}"
                >

                <button type="button" class="filter-btn" onclick="toggleFilter()">
                    <i class="fas fa-sliders-h"></i>
                </button>
            </div>
        </form>

        <!-- CARD DE FILTRO -->
        <div id="filtroCard" class="filtro-card" style="display: none;">
            <h3>Filtros</h3>

            <select name="id_categoria">
                <option value="">Categorias</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id_categoria }}"
                        {{ request('id_categoria') == $categoria->id_categoria ? 'selected' : '' }}>
                        {{ $categoria->nm_categoria }}
                    </option>
                @endforeach
            </select>

            <select name="id_marca">
                <option value="">Marcas</option>
                @foreach($marcas as $marca)
                    <option value="{{ $marca->id_marca }}"
                        {{ request('id_marca') == $marca->id_marca ? 'selected' : '' }}>
                        {{ $marca->nm_marca }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="filtro-btn">Aplicar Filtros</button>

            <a href="{{ route('produtos.index') }}">
                <button type="button" class="filtro-limpar">Limpar filtros</button>
            </a>
        </div>
    </div>

    <!-- DIREITA: PERFIL + SACOLA -->
    <div class="header-right">

        @if(session()->has('usuario_id'))
            <a href="{{ route('conta.show') }}">
                <img src="{{ asset('IMAGE/guest.ico') }}" class="header-icon" alt="Perfil">
            </a>
        @else
            <a href="{{ route('login') }}">
                <img src="{{ asset('IMAGE/guest.ico') }}" class="header-icon" alt="Login">
            </a>
        @endif

        <a href="{{ route('carrinho') }}">
            <img src="{{ asset('IMAGE/sacola.ico') }}" class="header-icon" alt="Carrinho">
        </a>

    </div>
<script>
function toggleFilter() {
    const card = document.getElementById("filtroCard");
    card.style.display = card.style.display === "none" ? "block" : "none";
}

document.addEventListener("click", function(e) {
    const card = document.getElementById("filtroCard");
    const btn = document.querySelector(".filter-btn");

    if (!card.contains(e.target) && !btn.contains(e.target)) {
        card.style.display = "none";
    }
});
</script>

</header>



<img src="/IMAGE/www.reallygreatsite.com.png" style="width:100%;">

<h2 class="titulo-novidades">Novidades</h2>


<div class="container">
    <div class="product-grid">
        @foreach ($produtos as $produto)
            <div class="product-card">
                <a href="{{ route('produto.show', $produto->id_produto) }}">
                    <img class="product-image" src="{{ asset($produto->imagem_url) }}" alt="{{ $produto->nm_nome }}">
                    <h3 class="product-name">{{ $produto->nm_nome }}</h3>
                    <p class="product-description">{{ $produto->ds_descricao_produto }}</p>
                    <div class="product-price">R$ {{ number_format($produto->vl_preco, 2, ',', '.') }}</div>
                    <div class="product-promo">3x R$ {{ number_format($produto->vl_preco / 3, 2, ',', '.') }} sem juros</div>
                </a>
            </div>
        @endforeach
    </div>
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
                <a href="{{ route('produtos.create') }}">Administrador</a>
              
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


<style>

  /* HEADER ORGANIZADA */
    .header-fixed {
        background-color: #006d77;
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 3px solid #00b4a2;
    }

    .header-logo {
        height: 50px;
        width: auto;
    }

    .header-left {
        display: flex;
        align-items: center;
    }

    .header-center {
        flex: 1;
        display: flex;
        justify-content: center;
    }

    .header-right {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-left: auto;
    }

    .header-icon {
        width: 34px;
        height: 34px;
    }

    /* PESQUISA */
    .search-bar {
        width: 100%;
        max-width: 500px;
    }

    .search-wrapper {
        display: flex;
        align-items: center;
        background: #fff;
        border-radius: 50px;
        padding: 8px 14px;
        width: 100%;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .search-input {
        flex: 1;
        border: none;
        outline: none;
        background: transparent;
        font-size: 16px;
    }

    .search-icon {
        color: #037c7c;
        margin-right: 10px;
    }
/* RESPONSIVO */
    @media (max-width: 768px) {
        .product-grid { grid-template-columns: repeat(2, 1fr); }
        .header-fixed { flex-wrap: wrap; }
        .header-center { order: 3; width: 100%; margin-top: 10px; }
    }

    @media (max-width: 480px) {
        .product-grid { grid-template-columns: 1fr; }
    }

.price-filter {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.slider-container {
    width: 250px;
}

.price-values {
    font-size: 14px;
    margin-bottom: 5px;
}

.range-slider {
    position: relative;
    height: 40px;
}

.range-slider input[type="range"] {
    position: absolute;
    left: 0;
    bottom: 0;
    width: 100%;
    pointer-events: none;
    -webkit-appearance: none;
    background: none;
}

.range-slider input[type="range"]::-webkit-slider-thumb {
    pointer-events: all;
    width: 18px;
    height: 18px;
    background: #111;
    border-radius: 50%;
    cursor: pointer;
    -webkit-appearance: none;
}

.range-slider input[type="range"]::-webkit-slider-runnable-track {
    height: 5px;
    background: #ddd;
    border-radius: 5px;
}

/* TÍTULO NOVIDADES */
    .titulo-novidades {
        font-family: 'Poppins', sans-serif;
        font-size: 2rem;
        font-weight: 600;
        margin: 40px 0 20px;
        color: #026868;
        text-align: center;
    }


/* CONTAINER DO CARD */
.filtro-card {
    background: #fff;
    padding: 20px;
    width: 320px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    position: absolute;
    top: 7.5vw; /* ajusta para ficar abaixo da navbar */
    left: 69.3vw;
    z-index: 999;
    animation: fadeIn 0.25s ease;
}

/* Texto */
.filtro-card h3 {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 15px;
}

/* Inputs e selects */
.filtro-card input,
.filtro-card select {
    width: 100%;
    padding: 10px;
    margin-bottom: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
    transition: 0.2s;
}

.filtro-card input:focus,
.filtro-card select:focus {
    border-color: #3483FA;
    box-shadow: 0 0 5px rgba(52,131,250,0.4);
}

/* Botões */
.filtro-card button {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: none;
    font-weight: bold;
}

.filtro-btn {
    background: #006d77;
    color: white;
}

.filtro-limpar {
    background: transparent;
    color: #006d77;
    margin-top: 10px;
}

/* Animação */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-6px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}


.product-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(260px, 1fr));
    gap: 20px;
    padding: 10px;
    max-width: 1000px;
    margin: 0 auto;
}

.product-card {
    background: #ffffff;
    border-radius: 10px;
    padding-bottom: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.12);
    transition: transform .3s ease, box-shadow .3s ease;
}

.product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.18);
}

.product-image {
    width: 100%;
    height: 250px;
    object-fit: contain;
    display: block;
    padding-top: 10px;
}

.product-name {
    font-size: 1.1em;
    font-weight: 600;
    text-align: center;
    margin: 10px 0 4px;
}

.product-price {
    text-align: center;
    font-size: 1.1em;
    font-weight: bold;
    color: #0a534a;
}

.product-promo {
    text-align: center;
    font-size: 0.9em;
    color: #555;
}


.product-description {
    font-size: 0.9em;
    color: #666;
    text-align: center;
    margin-bottom: 10px;
}




.search-bar {
    display: flex;
    justify-content: center;
    width: 100%;
    max-width: 700px;
    margin: 20px auto;
}

.search-wrapper {
    display: flex;
    align-items: center;
    background: #fff;
    border-radius: 50px;
    padding: 10px 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    width: 100%;
    transition: box-shadow 0.3s ease, transform 0.2s ease;
}

.search-wrapper:hover {
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    transform: translateY(-2px);
}

.search-icon {
    color: #037c7c;
    font-size: 18px;
    margin-right: 10px;
}

.search-input {
    flex: 1;
    border: none;
    outline: none;
    font-size: 16px;
    color: #333;
    background: transparent;
}

.search-input::placeholder {
    color: #aaa;
}

.filter-btn {
    border: none;
    background: #037c7c;
    color: #fff;
    border-radius: 50%;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
}

.filter-btn:hover {
    background: #026868;
    transform: scale(1.1);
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

.social-icons {
    margin-top: 15px;
}

.social-icons a {
    display: inline-block;
    margin-right: 12px;
    font-size: 1.3em;
    color: #bbb;
    transition: color 0.3s, transform 0.3s;
}

.social-icons a:hover {
    color: #e91e63;
    transform: scale(1.2);
}

.footer-bottom {
    text-align: center;
    margin-top: 50px;
    padding-top: 20px;
    border-top: 1px solid #222;
    color: #777;
    font-size: 0.9em;
}

/* ====== RESPONSIVIDADE ====== */
@media (max-width: 768px) {
    .product-grid { grid-template-columns: repeat(2, minmax(200px, 1fr)); }
}

@media (max-width: 480px) {
    .product-grid { grid-template-columns: 1fr; }
    .newsletter-form { flex-direction: column; }
    .newsletter-form button { width: 100%; }
}
</style>

<!-- ====== ÍCONES ====== -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endsection
