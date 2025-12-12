<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// IMPORTAÇÕES CORRETAS
use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Payment\PaymentClient;

class PixController extends Controller
{
    public function pagarPix(Request $request)
    {
        $total = $request->input('valor');

        if (!$total) {
            return "Erro: valor não informado.";
        }

        // Inicializar Mercado Pago
       MercadoPagoConfig::setAccessToken(env('MERCADO_PAGO_ACCESS_TOKEN'));


        $payment = new PaymentClient();

        $body = [
            "transaction_amount" => (float)$total,
            "description"        => "Pagamento do pedido",
            "payment_method_id"  => "pix",
            "payer" => [
                "email" => "cliente@example.com",
            ]
        ];

        $response = $payment->create($body);

        return view('pix', [
            "valor"        => $total,
            "qr_code"      => $response->point_of_interaction->transaction_data->qr_code,
            "qr_base64"    => $response->point_of_interaction->transaction_data->qr_code_base64,
            "id_pagamento" => $response->id
        ]);
    }
}
