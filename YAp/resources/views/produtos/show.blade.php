@extends('layouts.app')

@section('title', 'Minha Conta')

@section('content')
<div class="container">
    <h1>Minha Conta</h1>

    <p><strong>Nome:</strong> {{ $cliente->nm_cliente }}</p>
    <p><strong>Email:</strong> {{ $cliente->ds_email }}</p>
    <p><strong>CPF:</strong> {{ $cliente->nmr_cpf }}</p>
    <p><strong>Data de Cadastro:</strong> {{ $cliente->dt_cadastro }}</p>

    <a href="{{ route('endereco.show') }}" class="btn">Meus Endereços</a>
</div>
@endsection