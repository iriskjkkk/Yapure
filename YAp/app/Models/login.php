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
$redirect = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $stmt = $conn->prepare("SELECT id_senha, nm_cliente, id_cliente FROM tb_cliente WHERE ds_email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($hash_senha, $nome, $id_cliente);
        $stmt->fetch();

        if (password_verify($senha, $hash_senha)) {
            $_SESSION['usuario_id'] = $id_cliente;
            $_SESSION['usuario_nome'] = $nome;
            $redirect = "/YAPURE/HOME/index.html"; // página inicial
        } else {
            $mensagem = "<p style='color:red;'>Senha incorreta!</p>";
        }
    } else {
        $mensagem = "<p style='color:red;'>Usuário não cadastrado!</p>";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8"/>
<title>Login</title>
<link rel="stylesheet" href="login.css"/>
<?php if($redirect): ?>
<meta http-equiv="refresh" content="1;url=<?php echo $redirect; ?>">
<?php endif; ?>
</head>
<body>
<div class="container">
    <div class="login-container">
        <?php if(!empty($mensagem)) echo $mensagem; ?>
        <?php if(!$redirect): ?>
        <form method="post" action="">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="senha" placeholder="Senha" required>
            <button type="submit">Entrar</button>
        </form>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
