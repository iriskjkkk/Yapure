@extends('layouts.app')

@section('title', 'Editar Endereço')

@section('content')

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" href="{{ asset('IMAGE/sereia.ico') }}">
    <title>Editar endereço</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>


 
<div class="page-container">
    <div class="endereco-card">
        <div class="titulo">
            <h2>Editar Endereço</h2>
            <p>Atualize suas informações de entrega</p>
        </div>

        
        @if ($errors->any())
            <div class="erro-msg">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('endereco.update', $endereco->id_endereco) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <input type="text" name="nm_logradouro" placeholder="Logradouro"
                    value="{{ old('nm_logradouro', $endereco->nm_logradouro) }}" required>

                <input type="text" name="id_numero" placeholder="Número"
                    value="{{ old('id_numero', $endereco->id_numero) }}" required>

                <input type="text" name="ds_complemento" placeholder="Complemento"
                    value="{{ old('ds_complemento', $endereco->ds_complemento) }}">

                <input type="text" name="nm_bairro" placeholder="Bairro"
                    value="{{ old('nm_bairro', $endereco->nm_bairro) }}" required>

                <input type="text" name="nm_cidade" placeholder="Cidade"
                    value="{{ old('nm_cidade', $endereco->nm_cidade) }}" required>

                <input type="text" name="nm_estado" placeholder="Estado (UF)" maxlength="2"
                    value="{{ old('nm_estado', $endereco->nm_estado) }}" required>

                <input type="text" name="nmr_cep" placeholder="CEP" maxlength="8"
                    value="{{ old('nmr_cep', $endereco->nmr_cep) }}" required>
            </div>

            <div class="button-area">
                <button type="submit" class="btn-salvar">Salvar Alterações</button>
                <a href="{{ route('endereco.show') }}" class="btn-cancelar">Cancelar</a>
            </div>
        </form>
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
  font-family: 'Poppins', sans-serif;
  background-color: #7ee2e2;
  min-height: 100vh;
  color: #333;
}



.page-container {
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100%;
  padding:5vw;
}


.endereco-card {
  background: #fff;
  border-radius: 25px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
  width: 90%;
  max-width: 720px;
  text-align: center;
  overflow: hidden;
  position: relative;
}


.titulo {
  background: linear-gradient(145deg, #5ad4d4, #7ee2e2);
  padding: 60px 20px 80px;
  color: #fff;
  border-radius: 25px 25px 0 0;
}


.icon-wrapper {
  position: absolute;
  top: 95px;
  left: 50%;
  transform: translateX(-50%);
  background-color: #fff;
  width: 100px;
  height: 100px;
  border-radius: 50%;
  display: flex;
  justify-content: center;
  align-items: center;
  box-shadow: 0 5px 12px rgba(0, 0, 0, 0.15);
}

.icon-wrapper i {
  font-size: 45px;
  color: #4dc7c7;
}

/* ======= FORM ======= */
form {
  padding: 100px 50px 40px;
}

.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 15px;
}

input[type="text"] {
  width: 100%;
  padding: 12px 14px;
  border: 1.5px solid #ccc;
  border-radius: 12px;
  font-size: 15px;
  transition: all 0.3s ease;
}

input:focus {
  border-color: #4dc7c7;
  box-shadow: 0 0 6px rgba(77,199,199,0.3);
  outline: none;
}

/* ======= BOTÕES ======= */
.button-area {
  margin-top: 25px;
  display: flex;
  flex-direction: column;
  gap: 10px;
  align-items: center;
}

.btn-salvar {
  background: linear-gradient(135deg, #4dc7c7, #2ebebd);
  color: #fff;
  border: none;
  padding: 13px 25px;
  border-radius: 12px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  width: 60%;
}

.btn-salvar:hover {
  background: linear-gradient(135deg, #34b3b3, #259b9a);
  transform: scale(1.03);
}

.btn-cancelar {
  color: #2ebebd;
  text-decoration: none;
  font-weight: 500;
  font-size: 15px;
  transition: 0.3s ease;
}

.btn-cancelar:hover {
  text-decoration: underline;
}

/* ======= MENSAGEM DE ERRO ======= */
.erro-msg {
  color: #d33;
  background: #ffe5e5;
  border-radius: 10px;
  padding: 10px;
  margin: 20px auto;
  width: 80%;
  font-size: 14px;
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
/* ======= RESPONSIVO ======= */
@media (max-width: 700px) {
  .form-grid {
    grid-template-columns: 1fr;
  }

  .btn-salvar {
    width: 100%;
  }

  form {
    padding: 100px 25px 40px;
  }
}
</style>
@endsection
