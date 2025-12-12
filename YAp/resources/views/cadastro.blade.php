
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Cadastro</title>
  <link rel="stylesheet" href="cadastro.css"/>
   <link rel="icon" href="IMAGE/sereia.ico">
</head>



<body>
 
    <div class="login-container">
      <h1>Cadastro de Usuário</h1>
      {{-- Bloco para exibir os erros de validação --}}
@if ($errors->any())
    <div class="alert alert-danger" style="color:red; background-color:#ffdddd; border:1px solid #f44336; padding:15px; margin-bottom:20px; border-radius:5px;">
        <strong>Opa!</strong> Encontramos alguns problemas.<br><br>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
   
@endif
      <form action="{{ route('cadastro.store') }}" method="POST">
      @csrf
      <label for="nome">Nome</label>
      <input id="nome" name="nome" type="text" placeholder="Nome completo" required />

      <label for="cpf">CPF</label>
      <input id="cpf" name="cpf" type="text" placeholder="Digite seu CPF" maxlength="11" required />
      <small id="cpf-erro" style="color:red; display:none;"></small>


      <label for="email">Email</label>
      <input id="email" name="email" type="email" placeholder="Digite seu email" required />
      <small id="email-erro" style="color:red; display:none; font-size:13px;"></small>

      <label for="contato">Contato</label>
      <input id="contato" name="contato" type="text" placeholder="Digite seu número de telefone"  maxlength="11" required />

      <label for="senha">Senha</label>
      <input id="senha" name="senha" type="password" placeholder="Digite sua senha" required />

      <label for="senha_confirmation">Confirmar senha</label>
      <input id="senha_confirmation" name="senha_confirmation" type="password" placeholder="Confirme sua senha" required />

      <button type="submit">Cadastrar</button>
    </form>

</div>

<script>
let emailValido = false;
let cpfValido   = false;

/* ==========================
   VALIDAÇÃO DE E-MAIL EXISTENTE
========================== */
document.getElementById('email').addEventListener('blur', function() {

    let email = this.value.trim();
    let label = document.getElementById("label-email");
    let msgErro = document.getElementById("email-erro");
    let botao = document.getElementById("btn-cadastrar");

    if (email === "") return;

    fetch('{{ route("verificar.email.real") }}', {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-Token": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ email })
    })
    .then(response => response.json())
    .then(data => {

        if (data.result === "undeliverable") {
            emailValido = false;
            label.style.color = "red";
            msgErro.style.display = "block";
            msgErro.innerText = "Este e-mail não existe ou não pode receber mensagens.";
            botao.disabled = true;

        } else if (data.result === "deliverable") {
            emailValido = true;
            label.style.color = "black";
            msgErro.style.display = "none";
            botao.disabled = !cpfValido;

        } else {
            emailValido = false;
            label.style.color = "red";
            msgErro.style.display = "block";
            msgErro.innerText = "Não foi possível validar este e-mail.";
            botao.disabled = true;
        }
    });
});

/* ==========================
   FUNÇÃO PARA VALIDAR CPF
========================== */
function validarCPF(cpf) {
    cpf = cpf.replace(/\D/g, "");

    if (cpf.length !== 11) return false;
    if (/^(\d)\1{10}$/.test(cpf)) return false;

    let soma = 0;
    for (let i = 0; i < 9; i++) soma += parseInt(cpf[i]) * (10 - i);
    let resto = (soma * 10) % 11;
    if (resto === 10 || resto === 11) resto = 0;
    if (resto !== parseInt(cpf[9])) return false;

    soma = 0;
    for (let i = 0; i < 10; i++) soma += parseInt(cpf[i]) * (11 - i);
    resto = (soma * 10) % 11;
    if (resto === 10 || resto === 11) resto = 0;

    return resto === parseInt(cpf[10]);
}

/* ==========================
   VALIDAÇÃO DO CPF EM TEMPO REAL
========================== */
document.getElementById('cpf').addEventListener('blur', function () {
    let cpf = this.value.trim();
    let label = document.getElementById("label-cpf");
    let msgErro = document.getElementById("cpf-erro");
    let botao = document.getElementById("btn-cadastrar");

    if (cpf === "") return;

    if (!validarCPF(cpf)) {
        cpfValido = false;
        label.style.color = "red";
        msgErro.style.display = "block";
        msgErro.innerText = "CPF inválido. Verifique e tente novamente.";
        botao.disabled = true;
    } else {
        cpfValido = true;
        label.style.color = "black";
        msgErro.style.display = "none";
        botao.disabled = !emailValido;
    }
});

/* ==========================
   IMPEDIR ENVIO SE EMAIL OU CPF ESTÃO INVÁLIDOS
========================== */
document.querySelector("form").addEventListener("submit", function(e) {
    if (!emailValido) {
        e.preventDefault();
        alert("Você não pode se cadastrar com um e-mail inválido.");
    }

    if (!cpfValido) {
        e.preventDefault();
        alert("CPF inválido. Corrija antes de enviar.");
    }
});
</script>




<footer>
    <p>&copy; 2025 Yapure. Todos os direitos reservados.</p>
</footer>


