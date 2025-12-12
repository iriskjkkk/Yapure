<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" href="{{ asset('IMAGE/sereia.ico') }}">
    <title>Confirmar Compra</title>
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

<div class="card-body">

    @if($carrinho->isNotEmpty())

        <table class="table table-hover table-striped align-middle shadow-sm">
            <thead class="table-primary text-center">
                <tr>
                    <th>Produto</th>
                    <th>Quantidade</th>
                    <th>Preço</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($carrinho as $item)
                    @php
                        $quant = $item->vl_quantidade;
                        $preco = $item->produto->vl_preco;
                        $subtotal = $quant * $preco;
                        $total += $subtotal;
                    @endphp
                    <tr class="text-center">
                        <td class="text-start">
                            <div class="d-flex align-items-center gap-3">
                                @if($item->produto->imagem_url ?? false)
                                    <img src="{{ $item->produto->imagem_url }}" class="rounded shadow-sm" width="60" height="60" style="object-fit: cover;">
                                @else
                                    <img src="https://via.placeholder.com/60" class="rounded shadow-sm" width="60">
                                @endif
                                <div>
                                    <strong class="d-block">{{ $item->produto->nm_nome }}</strong>
                                   
                                </div>
                            </div>
                        </td>
                        <td>{{ $quant }}</td>
                        <td>R$ {{ number_format($preco, 2, ',', '.') }}</td>
                        <td class="fw-bold text-success">R$ {{ number_format($subtotal, 2, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        

{{-- SELECIONAR FRETE --}}
<form action="{{ route('caixa.frete') }}" method="POST" class="mt-4">
    @csrf

    <h4 class="mb-3">Escolha o Frete:</h4>

    <div class="fretes-opcoes">

        @foreach($fretes as $tipo => $dados)
            <label class="frete-item">
                <input type="radio" name="frete_tipo" value="{{ $tipo }}" 
                    @if(isset($freteEscolhido) && $freteEscolhido == $tipo) checked @endif>

                <div class="frete-box">
                    <strong>{{ $tipo }}</strong><br>
                    Valor: R$ {{ number_format($dados['valor'], 2, ',', '.') }}<br>
                    Prazo: {{ $dados['prazo'] }} dias úteis
                </div>
            </label>
        @endforeach

    </div>

    <button type="submit" class="btn btn-primary mt-3"
        style="background:#037c7c;color:white;padding:10px 20px;border:none;border-radius:8px;">
        Calcular Frete
    </button>
</form>

<div class="text-end mt-3">

@if(isset($freteValor))
    <h3 class="mb-1">
        Total dos Produtos:
        <span class="fw-bold">R$ {{ number_format($totalProdutos, 2, ',', '.') }}</span>
    </h3>

    <h3 class="mt-2">
        Total Final:
        <span class="text-success fw-bold">
            R$ {{ number_format($totalFinal, 2, ',', '.') }}
        </span>
    </h3>

    {{-- FORM PIX (AGORA FORA DO OUTRO FORM) --}}
   <form action="{{ route('pix.pagar') }}" method="POST">
    @csrf
    <input type="hidden" name="valor" value="{{ $totalFinal }}">
    <button type="submit" style="background:#037c7c;color:white;padding:10px 20px;border:none;border-radius:8px;" >Pagar com PIX</button>
</form>

@else
    <h3>
        Total:
        <span class="text-success fw-bold">
            R$ {{ number_format($total, 2, ',', '.') }}
        </span>
    </h3>
@endif

</div>



   

</div>
</form>



    @else
        <div class="text-center py-5">
            <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" width="120" class="opacity-75 mb-3">
            <p class="text-muted fs-5">Seu carrinho está vazio.</p>
        </div>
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
                <a href="https://www.instagram.com/yalitsaudeebeleza?igsh=MWJuM3l4dzRxeWk1ag=="><i class="fab fa-instagram"></i></a>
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


<style>

body {
    background: #8ee7e6; /* azul claro igual ao da imagem */
    font-family: "Poppins", Arial, sans-serif;
    margin: 0;
    padding: 0;
}

/* Container principal */
.card-body {
    background: #ffffff;
    max-width: 1000px;
    margin: 60px auto;
    padding: 40px;
    border-radius: 18px;
    box-shadow: 0 8px 22px rgba(0,0,0,0.1);
    animation: fadeIn 0.3s ease;
}


@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}


.table {
    width: 100%;
    border-collapse: separate !important;
    border-spacing: 0 12px !important; /* espaço entre as linhas */
    font-family: 'Poppins', sans-serif;
}


.table thead th {
    background: #cfeff1;
    color: #006d77;
    font-size: 1.05rem;
    padding: 18px 25px;
    font-weight: 600;
    border: none;
    text-align: center;
}


.table tbody tr {
    background: #ffffff;
    border-radius: 15px;
    transition: .25s ease;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
}

/* Hover suave */
.table-hover tbody tr:hover {
    transform: scale(1.007);
    background: #f7ffff !important;
}


.table td {
    padding: 22px 28px;
    font-size: 1rem;
    border: none !important;
    color: #333;
    vertical-align: middle;
}


.table td:not(:first-child),
.table th:not(:first-child) {
    padding-left: 35px;
}


.table img {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}

.fretes-opcoes {
    display: flex;
    gap: 20px;
    margin-top: 10px;
}

.frete-item {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    padding: 10px;
}

.frete-box {
    background: #e6fbfc;
    padding: 15px;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.12);
    transition: .25s ease;
    
}

.frete-item:hover .frete-box {
    transform: scale(1.05);
    background: #d8f7f8;
}



.text-success {
    color: #2ab673 !important;
    font-weight: 700;
}


.btn-danger {
    background: #ff5b5b;
    border: none;
    border-radius: 10px;
    padding: 8px 16px;
    transition: .2s;
}

.btn-danger:hover {
    background: #e13d3d;
}


.table strong {
    font-size: 1.05rem;
}

/* Responsivo */
@media (max-width: 768px) {
    .table td {
        padding: 14px;
    }
    .table img {
        width: 55px;
        height: 55px;
    }
}


/* Botão danger */
.btn-danger {
    background: #ff5b5b;
    border-radius: 10px;
    padding: 6px 14px;
    font-size: 0.9rem;
    transition: .25s;
    border: none;
}

.btn-danger:hover {
    background: #e13d3d;
    transform: scale(1.05);
}

/* Ajuste do container */
.shadow-sm {
    box-shadow: 0 6px 18px rgba(0,0,0,0.12) !important;
    border-radius: 18px;
    padding: 10px 5px;
}

/* Responsivo */
@media (max-width: 768px) {
    .table td {
        padding: 12px;
    }

    .table img {
        width: 50px;
        height: 50px;
    }
}


.btn-danger {
    background: #ff5b5b;
    border: none;
    border-radius: 8px;
    transition: .2s;
}

.btn-danger:hover {
    background: #e04141;
}

/* Botão genérico */
button {
    cursor: pointer;
}


.text-end h4 {
    margin-top: 30px;
    font-size: 1.6rem;
    color: #333;
}

.text-end span {
    font-size: 1.8rem;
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




.text-center img {
    opacity: 0.8;
}

.text-muted {
    color: #777 !important;
}


@media (max-width: 768px) {
    .card-body {
        padding: 20px;
        margin: 20px;
    }

    .table img {
        width: 45px;
        height: 45px;
    }

    .table td, .table th {
        padding: 10px;
    }

    .text-end h4 {
        font-size: 1.3rem;
    }
}

</style>



