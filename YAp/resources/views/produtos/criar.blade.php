@extends('layouts.app')

@section('title', isset($produtoEdicao) ? 'Editar Produto' : 'Criar Produto')

@section('content')
<header>
<div class="logo">
</div>
<div class="logo">
      <img src="{{ asset('IMAGE/sereia.ico') }}" alt="Yapure">
      <h1>Yapure</h1>
    </div>
<div class="logo">
</div>
</header>
<nav>
    <a href="{{ route('produtos.index') }}" class="back-btn">
        <i class="fas fa-arrow-left"></i>
        Voltar
    </a>
</nav>


<div class="page-wrapper">
    
    <div class="card-form">

        <h1 class="title">
            <i class="fas fa-box"></i>
            {{ isset($produtoEdicao) ? 'Editar Produto' : 'Criar Produto' }}
        </h1>

     
        <form 
            action="{{ isset($produtoEdicao) ? route('produtos.update', $produtoEdicao->id_produto) : route('produtos.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            @if(isset($produtoEdicao))
                @method('PUT')
            @endif

            <div class="form-group">
                <label>Nome:</label>
                <input type="text" name="nm_nome"
                    value="{{ old('nm_nome', $produtoEdicao->nm_nome ?? '') }}" required>
            </div>

            <div class="form-group">
                <label>Descrição:</label>
                <textarea name="ds_descricao_produto">{{ old('ds_descricao_produto', $produtoEdicao->ds_descricao_produto ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label>Preço:</label>
                <input type="number" step="0.01" name="vl_preco"
                    value="{{ old('vl_preco', $produtoEdicao->vl_preco ?? '') }}" required>
            </div>

            <div class="form-group">
                <label>Peso (kg):</label>
                <input type="number" step="0.01" name="vl_peso_kg"
                    value="{{ old('vl_peso_kg', $produtoEdicao->vl_peso_kg ?? '') }}" required>
            </div>

            <div class="form-group">
                <label>Categoria:</label>
                <select name="id_categoria" required>
                    <option value="">-- Selecione --</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id_categoria }}"
                            {{ (old('id_categoria', $produtoEdicao->id_categoria ?? '') == $categoria->id_categoria) ? 'selected' : '' }}>
                            {{ $categoria->nm_categoria }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Marca:</label>
                <select name="id_marca">
                    <option value="">-- Selecione --</option>
                    @foreach($marcas as $marca)
                        <option value="{{ $marca->id_marca }}"
                            {{ (old('id_marca', $produtoEdicao->id_marca ?? '') == $marca->id_marca) ? 'selected' : '' }}>
                            {{ $marca->nm_marca }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Imagem:</label>

                
                @if(isset($produtoEdicao) && $produtoEdicao->imagem_url)
                    <div style="margin-bottom:10px;">
                        <img src="/{{ $produtoEdicao->imagem_url }}" width="90" style="border-radius:10px;">
                    </div>
                @endif

                <input type="file" name="imagem" {{ isset($produtoEdicao) ? '' : 'required' }}>
                @if(isset($produtoEdicao))
                    <small style="color:#555;">Deixe vazio para manter a imagem atual</small>
                @endif
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">
                    {{ isset($produtoEdicao) ? 'Salvar Alterações' : 'Criar Produto' }}
                </button>

                @if(isset($produtoEdicao))
                    <a href="{{ route('produtos.create') }}" class="btn btn-cancel">Cancelar Edição</a>
                @else
                    <a href="{{ route('produtos.index') }}" class="btn btn-cancel">Cancelar</a>
                @endif
            </div>
        </form>

        <hr style="margin: 40px 0;">

        
        <h2 style="text-align:center; color:#046d70; margin-bottom:20px;">
            Produtos Cadastrados
        </h2>

        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#00a6a6; color:white;">
                    <th style="padding:10px;">ID</th>
                    <th>Nome</th>
                    <th>Preço</th>
                    <th>Imagem</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                @foreach($produtos as $produto)
                <tr style="background:#f8f8f8; border-bottom:1px solid #ccc;">
                    <td style="padding:10px;">{{ $produto->id_produto }}</td>
                    <td>{{ $produto->nm_nome }}</td>
                    <td>R$ {{ number_format($produto->vl_preco, 2, ',', '.') }}</td>

                    <td>
                        @if($produto->imagem_url)
                            <img src="/{{ $produto->imagem_url }}" width="50" style="border-radius:8px;">
                        @endif
                    </td>

                    <td style="padding:10px; display:flex; gap:10px;">

                        {{-- EDITAR --}}
                        <a href="{{ route('produtos.create', ['id_edit' => $produto->id_produto]) }}"
                           style="background:#009c9c; color:white; padding:8px 12px; border-radius:8px; text-decoration:none;">
                            Editar
                        </a>

                        {{-- DELETAR --}}
                        <form action="{{ route('produtos.destroy', $produto->id_produto) }}" method="POST"
                            onsubmit="return confirm('Tem certeza que deseja excluir?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                style="background:#e74c3c; color:white; padding:8px 12px; border:none; border-radius:8px; cursor:pointer;">
                                Excluir
                            </button>
                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>

        <h1 class="title">
         <i class="fas fa-tachometer-alt"></i>
              Painel Administrativo
         </h1>

          <p style="margin-top:10px;">Bem-vindo ao painel administrativo. Aqui você pode gerenciar os pedidos.</p>
<button type="button" 
        onclick="window.location='{{ route('adm.pedidos') }}'" 
        class="btn btn-primary painel-btn">
    Ver Pedidos
</button>


    </div>
</div>



</div> {{-- fecha page-wrapper --}}


<style>


 header {
     background-color: #006d77; 
     color: #fff; text-align: center; 
     padding: 25px 10px; 
     border-bottom: 3px solid #00b4a2; 
} 

 header .logo { 
    display: flex; 
    justify-content: center; 
    align-items: center; 
    gap: 12px; } 

header img { 
        width: 40px; 
        height: 40px; 
        border-radius: 50%; } 



.page-wrapper { 
    min-height: 100vh; 
    display: flex; 
    justify-content: center; 
    align-items: center; 
    padding: 40px 10px; 
    background-color: #7fe4e4; } 

.card-form { 
    background: #fff; 
    border-radius: 20px; 
    box-shadow: 0 8px 20px rgba(0,0,0,0.15); 
    max-width: 400px; width: 100%; 
    padding: 40px; } 
    
.title { 
    font-size: 1.8rem; 
    font-weight: 700; 
    color: #046d70; 
    margin-bottom: 30px;
    display: flex; 
    justify-content: center; 
    align-items: center; 
    gap: 10px;
    margin-top:20px;
} 

    
.back-btn { 
    display: inline-flex; 
    align-items: center; 
    gap: 8px; color: white; 
    text-decoration: none; 
    margin-bottom: 20px; 
    padding: 10px 20px; 
    background: rgba(255, 255, 255, 0.2); 
    border-radius: 8px; 
    transition: all 0.3s; } 
    
.back-btn:hover { 
    background: rgba(255, 255, 255, 0.3); 
    transform: translateX(-5px); } 
    
.btn-primary {
    background-color: #009c9c;
     color: #fff; 
     border-radius: 10px; 
     text-decoration: none; } 
     
.btn-primary:hover { 
    background-color: #037c7c; } 
</style>


{{-- TODO SEU CSS ORIGINAL ABAIXO --}}
<style>

body {
    margin: 0;
    padding:  0;
    background-color: #7fe4e4;
    font-family: 'Poppins', sans-serif;
}
.page-wrapper {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 10px;
}
.card-form {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    max-width: 550px;
    width: 100%;
    padding: 40px;
    text-align: center;
}
.title {
    font-size: 1.9rem;
    font-weight: 700;
    color: #046d70;
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}
.form-group {
    text-align: left;
    margin-bottom: 18px;
}
label {
    display: block;
    font-weight: 600;
    color: #333;
    margin-bottom: 6px;
}
input[type="text"],
input[type="number"],
input[type="file"],
textarea,
select {
    width: 100%;
    padding: 10px 12px;
    border: 1.5px solid #ccc;
    border-radius: 10px;
    font-size: 1rem;
    transition: 0.3s ease;
}
input:focus,
textarea:focus,
select:focus {
    border-color: #00a6a6;
    outline: none;
    box-shadow: 0 0 6px rgba(0,166,166,0.5);
}
textarea {
    resize: vertical;
}
.btn-group {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 25px;
}
.btn {
    padding: 10px 18px;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s ease;
    font-size: 0.95rem;
}
.btn-primary {
    background-color: #009c9c;
    color: #fff;
}
.btn-primary:hover {
    background-color: #037c7c;
}
.btn-cancel {
    background-color: #e74c3c;
    color: #fff;
    text-decoration: none;
}
.btn-cancel:hover {
    background-color: #c0392b;
}
</style>


<script src="https://kit.fontawesome.com/a2e0b5a91b.js" crossorigin="anonymous"></script>
@endsection