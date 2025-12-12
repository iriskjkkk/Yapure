<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"/>
    <title>Login</title>
    <link rel="icon" href="IMAGE/sereia.ico">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color:  #dcfffb; /* cor aqua clara */
        }

      
        header {
            display: flex;
            justify-content: space-between; 
            align-items: center;
            padding: 10px 20px;
            background-color: #006d77;
        }

        .icon-right,
        .icon-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }    

        header img {
            width: 30px;
            height: auto;
            display: inline-block;
            transition: transform 300ms cubic-bezier(.2,.9,.2,1), filter 300ms ease;
        }

        header img:hover {
            transform: scale(1.1) rotate(-4deg);
            filter: saturate(1.2);
            cursor: pointer;
        }

        
        .navbar {
            background-color: #00baba;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 40px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.2);
            width: 100%;
            position: relative;
            z-index: 500;
        }

        .navbar .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-img {
            width: 35px;
            height: 35px;
            border-radius: 50%;
        }

        .navbar .logo span {
            font-weight: 600;
            font-size: 1.2rem;
        }

        /* ===== LOGIN CONTAINER ===== */
        .container {
            margin-top: 60px; /* espaçamento após header + navbar */
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            min-height: 80vh;
        }

        .mermaid-logo {
            width: 70px;
            height: auto;
            margin-bottom: 20px;
        }

        .login-container {
            background: white;
            padding: 50px 40px ;
            border-radius: 40px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 420px;
            text-align: center;
        }

        .login-container h1 {
            color: #000;
            margin-bottom: 25px;
            font-weight: 700;
        }

        label {
            display: block;
            text-align: left;
            margin-bottom: 5px;
            font-weight: 500;
            color: #000;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px 15px;
            margin-bottom: 20px;
            border: none;
            border-radius: 20px;
            background-color: #a6f0f0;
            outline: none;
            transition: background 0.3s ease;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            background-color: #8be8e8;
        }

        button {
            width: 50%;
            padding: 10px;
            background-color: #006d77;
            color: #ededed;
            border: none;
            border-radius: 20px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background-color: #7de0e0;
        }

        .links {
            margin-top: 20px;
        }

        .links a {
            color: #004466;
            text-decoration: none;
            font-weight: 500;
        }

        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

   
    <header>
        

        <div class="icon-right">
            <a href="{{ route('produtos.index') }}">
                <img src="{{ asset('IMAGE/sereia.ico') }}" alt="Página Inicial">
            </a>
        </div>

       
    </header>

   
    

    
    <div class="container">
        <img src="IMAGE/sereia.ico" alt="Sereia" class="mermaid-logo">

        <div class="login-container">
            <h1>Login</h1>

            {{-- Bloco para exibir erros de validação --}}
            @if ($errors->any())
                <div class="alert alert-danger" style="color:red; text-align:center; margin-bottom:15px;">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Formulário que aponta para a rota de autenticação --}}
            <form method="POST" action="{{ route('login.auth') }}">
                @csrf  {{-- Diretiva de segurança OBRIGATÓRIA do Laravel --}}
                
                <label for="email">E-mail</label>
                <input type="email" name="email" id="email" placeholder="Digite seu e-mail" value="{{ old('email') }}" required>

                <label for="senha">Senha</label>
                <input type="password" name="senha" id="senha" placeholder="Digite sua senha" required>

                <button type="submit">Login</button>
            </form>

            <div class="links">
                <a href="{{ route('cadastro') }}">Cadastre-se</a>
            </div>
        </div>
    </div>

</body>
</html>
