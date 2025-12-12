@extends('layouts.app')

@section('title', 'Meus Endereços')

@section('content')
<div class="page-wrapper">
    <div class="content-container">
        <h1 class="title"><i class="fas fa-map-marker-alt"></i> Meus Endereços</h1>

        
        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

       
        <div class="enderecos-lista">
            @forelse($enderecos as $endereco)
            <div class="endereco-card">
                <p><strong>{{ $endereco->nm_logradouro }}, Nº {{ $endereco->id_numero }}</strong></p>
                <p>{{ $endereco->nm_bairro }} - {{ $endereco->nm_cidade }}/{{ $endereco->nm_estado }}</p>
                <p>CEP: {{ $endereco->nmr_cep }}</p>

                <div class="acoes-endereco">
                    <a href="{{ route('endereco.edit', $endereco->id_endereco) }}" class="btn btn-editar">Editar</a>
                    <form action="{{ route('endereco.destroy', $endereco->id_endereco) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este endereço?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-excluir">Excluir</button>
                    </form>
                  
                    <a href="{{ route('caixa.index') }}" class="btn btn-editar">Confirmar</a>
                </div>
            </div>
            @empty
                <p class="sem-endereco">Nenhum endereço cadastrado.</p>
            @endforelse
        </div>

        
        @if($enderecos->count() < 3)
            <div class="form-wrapper">
                <h3 class="subtitle"><i class="fas fa-plus-circle"></i> Adicionar Novo Endereço</h3>
                <form action="{{ route('endereco.store') }}" method="POST">
                    @csrf
                    <input type="text" name="nmr_cep" placeholder="CEP" maxlength="8" value="{{ old('nmr_cep') }}" required>
                    <input type="text" name="nm_logradouro" placeholder="Logradouro" value="{{ old('nm_logradouro') }}" required>
                    <input type="text" name="id_numero" placeholder="Número" value="{{ old('id_numero') }}" required>
                    <input type="text" name="ds_complemento" placeholder="Complemento" value="{{ old('ds_complemento') }}">
                    <input type="text" name="nm_bairro" placeholder="Bairro" value="{{ old('nm_bairro') }}" required>
                    <input type="text" name="nm_cidade" placeholder="Cidade" value="{{ old('nm_cidade') }}" required>
                    <input type="text" name="nm_estado" placeholder="Estado (UF)" maxlength="2" value="{{ old('nm_estado') }}" required>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </form>
            </div>
        @else
            <div class="limite-msg">
                <p>Limite de 3 endereços atingido.</p>
            </div>
        @endif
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

<!-- Font Awesome -->
<script src="https://kit.fontawesome.com/a2e0b5a91b.js" crossorigin="anonymous"></script>

<style>

body {
    margin: 0;
    padding: 0;
    background-color: #7fe4e4; /* azul-claro */
    font-family: 'Poppins', sans-serif;
    color: #0f1720;
}

.page-wrapper {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 60px 15px 100px;
}

.content-container {
    max-width: 700px;
    width: 100%;
    text-align: center;
}


.title {
    font-size: 2rem;
    font-weight: 700;
    color: #046d70;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-bottom: 30px;
}

.subtitle {
    font-size: 1.4rem;
    color: #046d70;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}


.endereco-card {
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    padding: 20px;
    margin-bottom: 20px;
    text-align: left;
    transition: 0.3s ease;
}

.endereco-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.endereco-card strong {
    color: #046d70;
    font-size: 1.1rem;
}


.acoes-endereco {
    display: flex;
    gap: 10px;
    margin-top: 12px;
}

.acoes-endereco form {
    margin: 0;
}

.btn {
    font-weight: 600;
    border: none;
    border-radius: 8px;
    padding: 8px 14px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-editar {
    background-color: #00b3a4;
    color: #fff;
}

.btn-editar:hover {
    background-color: #009687;
    transform: scale(1.03);
}

.btn-excluir {
    background-color: #e74c3c;
    color: #fff;
}

.btn-excluir:hover {
    background-color: #c0392b;
    transform: scale(1.03);
}

/* ======== Formulário ======== */
.form-wrapper {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    padding: 30px;
    margin-top: 40px;
}

form input {
    width: 100%;
    padding: 12px;
    margin-bottom: 14px;
    border-radius: 10px;
    border: 1px solid #ccc;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}

form input:focus {
    border-color: #00a6a6;
    box-shadow: 0 0 6px rgba(0,166,166,0.4);
    outline: none;
}

.btn-primary {
    background-color: #00a6a6;
    color: #fff;
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    font-size: 1rem;
    transition: 0.3s;
}

.btn-primary:hover {
    background-color: #008b8b;
}

/* ======== Mensagem de limite ======== */
.limite-msg {
    background: #fff;
    border-radius: 16px;
    padding: 20px;
    text-align: center;
    color: #666;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
}

/* ======== Alertas ======== */
.alert-error {
    color: #e63946;
    background: #ffe6e6;
    border-radius: 8px;
    padding: 10px 15px;
    margin-bottom: 20px;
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
@endsection
<script>
document.addEventListener("DOMContentLoaded", function () {
    const cepInput = document.querySelector('input[name="nmr_cep"]');

    cepInput.addEventListener("blur", function () {
        let cep = this.value.replace(/\D/g, '');

        if (cep.length === 8) {
            fetch(`https://viacep.com.br/ws/${cep}/json/`)
                .then(response => response.json())
                .then(data => {
                    if (!data.erro) {
                        document.querySelector('input[name="nm_logradouro"]').value = data.logradouro;
                        document.querySelector('input[name="nm_bairro"]').value = data.bairro;
                        document.querySelector('input[name="nm_cidade"]').value = data.localidade;
                        document.querySelector('input[name="nm_estado"]').value = data.uf;
                        document.querySelector('input[name="ds_complemento"]').value = data.complemento;
                    } else {
                        alert("CEP não encontrado.");
                    }
                })
                .catch(() => alert("Erro ao buscar o CEP."));
        }
    });
});
</script>