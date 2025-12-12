@extends('layouts.app')

@section('title', 'Pagamento via PIX')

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

    .pix-container {
        max-width: 600px;
        margin: 60px auto;
        background: #ffffff;
        padding: 40px 30px;
        border-radius: 25px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        text-align: center;
    }

    .pix-container h2 {
        color: #006d77;
        font-size: 28px;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .pix-value {
        font-size: 22px;
        font-weight: 600;
        color: #333;
        margin-bottom: 20px;
    }

    .pix-img {
        width: 260px;
        border-radius: 12px;
        margin: 20px 0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        padding: 10px;
        background: #f9f9f9;
    }

    .pix-copy-title {
        font-size: 18px;
        font-weight: 600;
        color: #006d77;
        margin-top: 25px;
    }

    textarea {
        width: 100%;
        height: 120px;
        margin-top: 15px;
        padding: 12px;
        font-size: 14px;
        border-radius: 12px;
        border: 1px solid #ccc;
        resize: none;
    }

    .copy-btn {
        margin-top: 20px;
        background: #48c6c6;
        border: none;
        color: white;
        padding: 12px 25px;
        font-size: 1rem;
        border-radius: 12px;
        cursor: pointer;
        transition: background 0.3s ease, transform 0.2s ease;
    }

    .copy-btn:hover {
        background: #3aa3a3;
        transform: scale(1.05);
    }

    .success-msg {
        margin-top: 15px;
        color: #006d77;
        font-weight: 600;
        display: none;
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

<div class="pix-container">

    <h2>Pagamento via PIX</h2>

    <p class="pix-value">
        Valor: <strong>R$ {{ number_format($valor, 2, ',', '.') }}</strong>
    </p>

    {{-- QR CODE --}}
    <img class="pix-img" src="data:image/png;base64,{{ $qr_base64 }}" alt="QR Code PIX">

    <p class="pix-copy-title">Ou copie o código abaixo:</p>

    <textarea id="pixCode" readonly>{{ $qr_code }}</textarea>

    <button class="copy-btn" onclick="copyPixAndSave()">Copiar Código PIX</button>


    <p class="success-msg" id="copySuccess">Código copiado! ✔</p>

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

<script>
function copyPixAndSave() {
    let copyText = document.getElementById("pixCode");
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    document.execCommand("copy");

    document.getElementById("copySuccess").style.display = "block";

    // SALVAR HISTÓRICO VIA AJAX
    fetch("{{ route('pix.salvarHistorico') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({})
    })
    .then(res => res.json())
    .then(() => {
        // REDIRECIONA PARA O HISTÓRICO!
        window.location.href = "{{ route('historico') }}";
    });

    setTimeout(() => {
        document.getElementById("copySuccess").style.display = "none";
    }, 2500);
}
</script>


@endsection
