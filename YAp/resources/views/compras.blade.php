@extends('layouts.app')

@section('title', 'Minhas Compras')

@section('content')
<div class="container">
    <h1 class="page-title">Minhas Compras</h1>

    @if($pedidos->isEmpty())
        <p>Você ainda não realizou nenhuma compra.</p>
    @else
        <table style="width:100%; border-collapse: collapse;">
            <thead>
                <tr style="background:#009c9c; color:white;">
                    <th style="padding:10px;">Pedido</th>
                    <th>Data</th>
                    <th>Total</th>
                    <th>Status Pagamento</th>
                    <th>Rastreio</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pedidos as $pedido)
                <tr style="border-bottom:1px solid #ccc;">
                    <td style="padding:10px;">#{{ $pedido->id_pedido }}</td>
                    <td>{{ date('d/m/Y', strtotime($pedido->dt_pedido)) }}</td>
                    <td>R$ {{ number_format($pedido->vl_total, 2, ',', '.') }}</td>
                    <td>
                        @if($pedido->status_pagamento == 'P') Pendente
                        @elseif($pedido->status_pagamento == 'Q') Quitado
                        @endif
                    </td>
                    <td>
                        {{ $pedido->cd_rastreamento ?? '-' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<style>
.page-title {
    color: #046d70;
    margin-bottom: 20px;
}
table th, table td {
    text-align: center;
    padding: 8px;
}
</style>
@endsection
