<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" href="{{ asset('IMAGE/sereia.ico') }}">

   
    <title>Yapure - {{ $produto->nm_nome }}</title>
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
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: "Poppins", sans-serif;
  background: linear-gradient(135deg, #7ee2e2, #b4f1ec);
  color: #333;
  flex-direction: column;
  min-height: 100vh;
}


header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background-color: #006d77;
  padding: 10px 25px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
}

header img {
  width: 34px;
  height: 34px;
  transition: transform 0.3s ease, filter 0.3s ease;
}

header img:hover {
  transform: scale(1.12) rotate(-4deg);
  filter: brightness(1.15);
  cursor: pointer;
}


.container {
  flex: 1;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 50px 20px;
}

.product {
  display: flex;
  flex-wrap: wrap;
  gap: 40px;
  background: #ffffff;
  border-radius: 20px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
  padding: 40px;
  max-width: 1100px;
  transition: transform 0.3s ease;
}

.product:hover {
  transform: translateY(-5px);
}


.product .thumb {
  flex: 1 1 400px;
  text-align: center;
}

.product .thumb img {
  max-width: 100%;
  border-radius: 20px;
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}


.product .info {
  flex: 1 1 400px;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.product .info h2 {
  font-size: 2.2rem;
  color: #006d77;
  margin-bottom: 15px;
  font-weight: 700;
}

.product .info p {
  color: #444;
  font-size: 1rem;
  line-height: 1.6;
  margin-bottom: 20px;
}

.product .info .price {
  font-size: 1.8rem;
  font-weight: 600;
  color: #00b4a2;
  margin-bottom: 20px;
}


.qty-controls {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 25px;
}

.qty-controls button {
  background: #00b4a2;
  color: #fff;
  font-size: 1.2rem;
  width: 40px;
  height: 40px;
  border: none;
  border-radius: 10px;
  cursor: pointer;
  transition: 0.3s ease;
}

.qty-controls button:hover {
  background: #008f87;
}

.qty-controls input[type="number"] {
  width: 70px;
  height: 40px;
  text-align: center;
  font-size: 1rem;
  border: 2px solid #00b4a2;
  border-radius: 10px;
  outline: none;
}

.action-buttons {
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 12px; /* espaço entre os botões */
    margin-top: 15px;
}




button.btn {
  background: #006d77;
  color: white;
  border: none;
  padding: 14px 25px;
  border-radius: 14px;
  font-size: 1.05rem;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s ease;
  width: fit-content;
}

button.btn:hover {
  background: #004e54;
  transform: scale(1.05);
}


button.fav {
    background: #fff;
    border: 2px solid #006d77;
    border-radius: 14px;
    width: 55px;
    height: 55px;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    transition: 0.3s ease;
    padding: 0;
    margin-bottom:-50vw;
}

button.fav img {
    width: 28px;
    height: 28px;
}

button.fav:hover {
    background: #e6f7f7;
    transform: scale(1.05);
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


@media (max-width: 900px) {
  .product {
    flex-direction: column;
    padding: 30px 20px;
  }

  .product .info h2 {
    font-size: 1.7rem;
  }

  .product .info .price {
    font-size: 1.4rem;
  }
}

</style>
<body>
  
    
    <div class="container">
        {{-- Usamos a mesma classe 'product' que você já estilizou para a página de detalhes --}}
        <main class="product">
            <div class="thumb">
     {{-- <img src="{{ asset('storage/' . $produto->imagem_url) }}" alt="{{ $produto->nm_nome }}">--}}
              <img class="product-image" src="{{ asset($produto->imagem_url) }}" alt="{{ $produto->nm_nome }}">
</div>


            <div class="info">
                <h2>{{ $produto->nm_nome }}</h2>
                <p>{{ $produto->ds_descricao_produto }}</p>
                <div class="price">R$ {{ number_format($produto->vl_preco, 2, ',', '.') }}</div>


<div class="action-buttons">

<form action="{{ route('carrinho.add') }}" method="POST">
    @csrf
    
    <input type="hidden" name="produto_id" value="{{ $produto->id_produto }}">

    <div class="qty-controls">
    <button type="button" class="dec">-</button>
    <input class="qty" name="quantidade" type="number" value="1" min="1">
    <button type="button" class="inc">+</button>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        
        const incButtons = document.querySelectorAll('.inc');
        const decButtons = document.querySelectorAll('.dec');

        incButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const container = btn.closest('.qty-controls');
                const input = container.querySelector('.qty');
                let value = parseInt(input.value) || 1;
                input.value = value + 1;
            });
        });

        decButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const container = btn.closest('.qty-controls');
                const input = container.querySelector('.qty');
                let value = parseInt(input.value) || 1;
                if (value > 1) {
                    input.value = value - 1;
                }
            });
        });
    });

    return redirect()->back()->with('success', 'Produto adicionado ao carrinho!');

</script>
    
    <button type="submit" class="btn">Adicionar ao carrinho</button>
   
</form>

<form action="{{ route('favoritos.store', $produto->id_produto) }}" method="POST" style="display:inline;">
    @csrf
    <button type="submit" class="fav">
        <img src="{{ asset('IMAGE/favorito.ico') }}" alt="Favorito">
    </button>
</form>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const incButtons = document.querySelectorAll('.inc');
        const decButtons = document.querySelectorAll('.dec');
    });

    return back()->with('success', 'Produto adicionado aos Favoritos!');

</script>
</form>
</div>


        
            </div>
        </main>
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
</body>
@if(session('success'))
    <div id="alert-sucesso" style="
        position: fixed;
        top: 5vw;
        right: 20px;
        background: #00b894;
        color: #fff;
        padding: 15px 25px;
        border-radius: 10px;
        font-weight: 600;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        z-index: 9999;
        animation: fadeIn 0.3s ease-out;
    ">
        {{ session('success') }}
    </div>

    <script>
        setTimeout(() => {
            const alert = document.getElementById('alert-sucesso');
            if(alert){
                alert.style.transition = "opacity 0.5s";
                alert.style.opacity = "0";
                setTimeout(() => alert.remove(), 500);
            }
        }, 2500);
    </script>
@endif
