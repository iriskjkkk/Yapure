<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" href="{{ asset('IMAGE/sereia.ico') }}">
    <title>Minha conta</title>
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

body {
    font-family: 'Poppins', sans-serif;
    background-color: #7ee2e2;
    color: #333;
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
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    padding: 60px 15px;
}


.profile-card {
    background-color: white;
    border-radius: 25px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    max-width: 800px;
    width: 100%;
    padding: 40px;
    text-align: center;
}


.profile-header {
    background: linear-gradient(to bottom, #48c6c6, #7ee2e2);
    border-radius: 25px 25px 0 0;
    padding: 60px 20px 80px;
    color: white;
    position: relative;
}

.profile-header h1 {
    font-size: 28px;
    margin-bottom: 8px;
    font-weight: 600;
}

.profile-header p {
    font-size: 14px;
    opacity: 0.9;
}


.profile-avatar {
    position: absolute;
    bottom: -50px;
    left: 50%;
    transform: translateX(-50%);
    background-color: white;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.profile-avatar i {
    font-size: 45px;
    color: #333;
}


.profile-name {
    margin-top: 70px;
    font-size: 20px;
    font-weight: 600;
}


.menu-box {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 25px;
    margin-top: 40px;
}

.menu-item {
    background-color: #f8f9fa;
    border-radius: 12px;
    padding: 20px 10px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}

.menu-item:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.menu-item i {
    font-size: 36px;
    color: #48c6c6;
}

.menu-item span {
    display: block;
    margin-top: 8px;
    font-weight: 500;
    color: #333;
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

@media (max-width: 600px) {
    .menu-box {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>

<div class="container">
    <div class="profile-card">
        <div class="profile-header">
            <h1>Meu Perfil</h1>
            <p>Gerencie suas informações pessoais</p>
            <div class="profile-avatar">
                <i class="fa fa-user"></i>
            </div>
        </div>

        <div class="profile-name">
            {{ Auth::user()->name ?? session('usuario_nome') }}
        </div>

        <div class="menu-box">
            <div class="menu-item" onclick="window.location.href='/dados'">
                <i class="fa fa-info-circle"></i>
                <span>Dados</span>
            </div>
            <div class="menu-item" onclick="window.location.href='/carrinho'">
                <i class="fa fa-shopping-cart"></i>
                <span>Carrinho</span>
            </div>
            <div class="menu-item" onclick="window.location.href='/favoritos'">
                <i class="fa fa-heart"></i>
                <span>Favoritos</span>
            </div>

            <div class="menu-item" onclick="window.location.href='/historico'">
                 <i class="fa fa-shopping-bag"></i>
                 <span>Compras</span>
            </div>
           

 
            <div class="menu-item" onclick="window.location.href='/reclame'">
                <i class="fa fa-phone"></i>
                <span>SAC</span>
            </div>
            <div class="menu-item" onclick="if(confirm('Deseja realmente sair?')) { document.getElementById('logout-form').submit(); }">
                <i class="fa fa-sign-out-alt"></i>
                <span>Sair</span>
            </div>
        </div>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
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
