<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

// Conexão com o banco
$host = "localhost";
$user = "root";
$pass = "root";
$db   = "db_tcc";

$conn = new mysqli($host, $user, $pass, $db, 3307);
$conn->set_charset("utf8mb4");
if ($conn->connect_error) die("Conexão falhou: " . $conn->connect_error);

$mensagem = "";
$redirect = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome    = $_POST['nome'] ?? '';
    $cpf     = $_POST['cpf'] ?? '';
    $email   = $_POST['email'] ?? '';
    $contato   = $_POST['contato'] ?? '';
    $senha   = $_POST['senha'] ?? '';
    $resenha = $_POST['resenha'] ?? '';
    $data    = date("Y-m-d");

    if ($senha !== $resenha) {
        $mensagem = "<p style='color:red;'>As senhas não coincidem!</p>";
        $redirect = "cadastro.html"; // volta para cadastro
    } else {
        // Verifica se email já existe
        $stmt_check = $conn->prepare("SELECT id_cliente FROM tb_cliente WHERE ds_email = ?");
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        $stmt_check->store_result();

        if ($stmt_check->num_rows > 0) {
            $mensagem = "<p style='color:red;'>Email já cadastrado!</p>";
            $redirect = "cadastro.html";
        } else {
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO tb_cliente (nm_cliente, ds_email, nmr_cel, id_senha, nmr_cpf, dt_cadastro) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $nome, $email, $contato, $senha_hash, $cpf, $data);

            if ($stmt->execute()) {
                $mensagem = "<p style='color:green;'>Cadastro realizado com sucesso!</p>";
                $redirect = "/YAPURE/LOGIN/login.html";
            } else {
                $mensagem = "<p style='color:red;'>Erro: " . $stmt->error . "</p>";
                $redirect = "cadastro.html";
            }
            $stmt->close();
        }

        $stmt_check->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8"/>
<title>Cadastro</title>
<link rel="stylesheet" href="cadastro.css"/>
<?php if($redirect): ?>
<meta http-equiv="refresh" content="2;url=<?php echo $redirect; ?>">
<?php endif; ?>
</head>
<body>
<div class="container">
    <div class="login-container">
        <?php if(!empty($mensagem)) echo $mensagem; ?>
    </div>
</div>
</body>
</html>
