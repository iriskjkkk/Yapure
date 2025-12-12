@extends('layouts.app')

@section('title', 'Minha Conta')

@section('content')


<div class="container">
    <h1>Minha Conta</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <p><strong>Nome:</strong> {{ $cliente->nm_cliente }}</p>
            <p><strong>E-mail:</strong> {{ $cliente->ds_email }}</p>
            <p><strong>CPF:</strong> {{ $cliente->nmr_cpf }}</p>
            <p><strong>Bairro:</strong> {{ $cliente->nm_bairro }}</p>
            <p><strong>Data de cadastro:</strong> {{ date('d/m/Y', strtotime($cliente->dt_cadastro)) }}</p>
        </div>
    </div>

    <a href="{{ route('endereco.show') }}" class="btn btn-primary mt-3">Meus Endereços</a>
    <form action="{{ route('logout') }}" method="POST" class="mt-3">
        @csrf
        <button type="submit" class="btn btn-danger">Sair</button>
    </form>
</div>
@endsection