<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Meus Favoritos</title>
  <link rel="icon" href="{{ asset('IMAGE/sereia.ico') }}">
</head>

<body>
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
<main>

<div class="container">
    <h1><i class="fa fa-shopping-cart"></i>Produtos Favoritados</h1>

    {{-- Mensagens --}}
    @if (session('mensagem'))
        <div class="alert success">{{ session('mensagem') }}</div>
    @endif

  

    <div class="favoritos-container">

        @forelse ($favoritos as $fav)
            <div class="card">


              <img src="{{ $fav->produto->imagem_url ?? asset('IMAGE/produto_padrao.png') }}"
     alt="{{ $fav->produto->nm_nome ?? 'Produto' }}">




                <h3>{{ $fav->produto->nm_nome }}</h3>

                <p class="desc">{{ $fav->produto->ds_descricao_produto }}</p>

                <p class="price">R$ {{ number_format($fav->produto->vl_preco, 2, ',', '.') }}</p>

                
        <form action="{{ route('favoritos.destroy', $fav->id_produto) }}" method="POST">
          @csrf
          @method('DELETE')

          <button type="submit" class="btn-remove">Remover</button>
        </form>

    </div>
        @empty
            <p class="no-fav">Você ainda não possui produtos favoritos.</p>
        @endforelse

    </div>
</div>

</main>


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
</html>

<style>

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: "Poppins", sans-serif;
  background: linear-gradient(135deg, #8ee3e2, #d8f7f4);
  min-height: 100vh;
  display: flex;
  flex-direction: column;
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


.title {
  text-align: center;
  color: #006d77;
  margin: 30px 0 10px;
  font-size: 1.8rem;
  font-weight: 700;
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


.favoritos-container {
  width: 100%;
  max-width: 1100px;
  margin: 0 auto;
  padding: 10px 20px;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 25px;
}


.card {
  background: #fff;
  border-radius: 18px;
  padding: 20px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
  text-align: center;
  transition: 0.3s;
}

.card:hover {
  transform: translateY(-5px);
}

.card img {
  width: 100%;
  height: 180px;
  object-fit: cover;
  border-radius: 12px;
  margin-bottom: 10px;
}

.card h3 {
  margin: 10px 0 5px;
  font-size: 1.2rem;
  color: #006d77;
}

.desc {
  font-size: 0.9rem;
  color: #555;
  min-height: 50px;
}

.price {
  margin-top: 12px;
  font-weight: bold;
  font-size: 1.1rem;
  color: #009688;
}

/* === BOTÃO REMOVER === */
.btn-remove {
  margin-top: 15px;
  background-color: #ff4d4d;
  color: white;
  padding: 10px 18px;
  border: none;
  border-radius: 12px;
  cursor: pointer;
  font-weight: 600;
  transition: 0.2s ease-in-out;
}

.btn-remove:hover {
  background-color: #cc0000;
}

/* === SEM FAVORITOS === */
.no-fav {
  text-align: center;
  width: 100%;
  font-size: 1.1rem;
  color: #444;
  margin: 40px 0;
}

/* === ALERTA === */
.alert {
  padding: 15px;
  margin: 20px auto;
  max-width: 600px;
  background-color: #d1fae5;
  color: #065f46;
  border: 1px solid #10b981;
  border-radius: 12px;
  text-align: center;
  font-size: 1rem;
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
</style>