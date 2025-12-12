<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #7ee2e2 0%, #7ee2e2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            color: white;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .profile-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .profile-header {
            background: #4bc9c9;
            padding: 40px;
            text-align: center;
            color: white;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 3em;
            color: #000000;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .profile-name {
            font-size: 1.8em;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .profile-email {
            opacity: 0.9;
            font-size: 1em;
        }

        .profile-content {
            padding: 40px;
        }

        .info-section {
            margin-bottom: 30px;
        }

        .section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }

        .section-title h2 {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #333;
            font-size: 1.3em;
        }

        .section-title i {
            color: #667eea;
        }

        .edit-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9em;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .edit-btn:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .info-item {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            transition: all 0.3s;
        }

        .info-item:hover {
            background: #e9ecef;
            transform: translateY(-2px);
        }

        .info-label {
            color: #666;
            font-size: 0.85em;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .info-value {
            color: #333;
            font-size: 1.1em;
            font-weight: 500;
        }

        .card-number {
            font-family: 'Courier New', monospace;
            letter-spacing: 2px;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            animation: slideIn 0.3s;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .modal-header h2 {
            color: #333;
            font-size: 1.5em;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 1.5em;
            cursor: pointer;
            color: #666;
            transition: color 0.3s;
        }

        .close-btn:hover {
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #7ee2e2;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #7ee2e2;
            color: white;
        }

        .btn-primary:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #e0e0e0;
            color: #333;
        }

        .btn-secondary:hover {
            background: #d0d0d0;
        }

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
        @media (max-width: 768px) {
            .profile-content {
                padding: 20px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 1.8em;
            }
            
        }
    </style>
    
</head>
<body>
    
<div class="container">

    <a href="#" onclick="history.back(); return false;" class="back-btn">
        <i class="fas fa-arrow-left"></i>
        Voltar
    </a>

        <div class="header">
            <h1>Meu Perfil</h1>
            <p>Gerencie suas informações pessoais</p>
        </div>

        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="fas fa-user"></i>
                </div>
                {{ Auth::user()->name ?? session('usuario_nome') }}  
            <br>
                 {{ Auth::user()->email ?? session('email') }}
            </div>

            <div class="profile-content">
                <!-- Informações Pessoais -->
                <div class="info-section">
                    <div class="section-title">
                        <h2><i class="fas fa-user-circle"></i> Informações Pessoais</h2>
                    </div>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Nome Completo</div>
                            {{ Auth::user()->name ?? session('usuario_nome') }}                           
                        </div>
                        <div class="info-item">
                            <div class="info-label">E-mail</div>
                            {{ Auth::user()->email ?? session('email') }}
                        </div>
                       <div class="info-item">
                           <div class="info-label">Telefone</div>
                            {{ Auth::user()->contato ?? session('contato') }}
                        </div>
                        <div class="info-item">
                            <div class="info-label">CPF</div>
                                 {{ session('cpf') }}
                        </div>
                    </div>
                </div>
                <div class="info-item">


                <!-- Endereço -->
                <div class="info-section">
                    <div class="section-title">
                        <h2><i class="fas fa-map-marker-alt"></i> Endereço</h2>
                    </div>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">CEP</div>
                            {{ session('cep') }}
                        </div>
                        <div class="info-item">
                            <div class="info-label">Endereço</div>
                            {{ session('logradouro') }}
                        </div>
                        <div class="info-item">
                            <div class="info-label">Bairro</div>
                            {{ session('bairro') }}
                        </div>
                        <div class="info-item">
                            <div class="info-label">Cidade</div>
                             {{ session('cidade') }}
                        </div>
                    </div>
                </div>

                <!-- Cartão -->
                <div class="info-section">
                    <div class="section-title">
                        <h2><i class="fas fa-credit-card"></i> Cartão de Crédito</h2>
                        <!--<button class="edit-btn" onclick="openModal('cartao')">
                            <i class="fas fa-edit"></i> Editar
                        </button> --> 
                    </div>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Número do Cartão</div>
                            <div class="info-value card-number" id="displayCard">**** **** **** 1234</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Nome no Cartão</div>
                              {{ Auth::user()->name ?? session('usuario_nome') }} 
                        </div>
                        <div class="info-item">
                            <div class="info-label">Validade</div>
                            <div class="info-value" id="displayValidade">12/2028</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Bandeira</div>
                            <div class="info-value" id="displayBandeira">Visa</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>

 