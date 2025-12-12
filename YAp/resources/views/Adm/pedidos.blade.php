@extends('layouts.app')

@section('title', 'Pedidos')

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
        <h1 class="title"><i class="fas fa-shopping-cart"></i> Lista de Pedidos</h1>

        @if(session('success'))
            <p style="color:green;">{{ session('success') }}</p>
        @endif

        <table style="width:100%; border-collapse:collapse; margin-top:20px;">
            <thead>
                <tr style="background:#00a6a6; color:white;">
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Email</th>
                    <th>Status Pedido</th>
                    <th>Status Pagamento</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pedidos as $pedido)
                <tr style="background:#f8f8f8; border-bottom:1px solid #ccc;">
                    <td>{{ $pedido->id_pedido }}</td>
                    <td>{{ $pedido->nm_cliente }}</td>
                    <td>{{ $pedido->ds_email }}</td>
                    <td>{{ $pedido->status_pedido }}</td>
                    <td>{{ $pedido->status_pagamento ?? 'P' }}</td>
                    <td>
                        @if($pedido->status_pagamento !== 'Q')
                            <a href="{{ route('adm.pedidos.confirmar', $pedido->id_pedido) }}" 
                               style="background:#009c9c; color:white; padding:5px 10px; border-radius:5px; text-decoration:none;">
                               Confirmar Pagamento
                            </a>
                        @else
                            Pago
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        
    </div>
</div>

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


    .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: white;
            text-decoration: none;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            transition: all 0.3s;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateX(-5px);
        }
.page-wrapper 
{ min-height:100vh;
     display:flex; 
     justify-content:center; 
     align-items:center; 
     padding:40px 10px; 
     background:#7fe4e4; }



.card-form { background:#fff; border-radius:20px; box-shadow:0 8px 20px rgba(0,0,0,0.15); max-width:900px; width:100%; padding:40px; }
.title { font-size:1.8rem; font-weight:700; color:#046d70; display:flex; align-items:center; justify-content:center; gap:10px; }
.btn-cancel { background:#e74c3c; color:white; padding:10px 15px; border-radius:10px; text-decoration:none; display:inline-block; }
</style>
<script src="https://kit.fontawesome.com/a2e0b5a91b.js" crossorigin="anonymous"></script>
@endsection
