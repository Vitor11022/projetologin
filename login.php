<?php
session_start();

$mensagem = "";

// PROCESSAR LOGIN
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $servername = "localhost";
  $username = "root";
  $password = "";
  $dbname = "etec";

  // Conexão
  $conn = new mysqli($servername, $username, $password, $dbname);

  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  $user = $_POST['username'];
  $pass = $_POST['password'];

  $sql = "SELECT * FROM usuarios WHERE username = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $user);
  $stmt->execute();

  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    if ($pass == $row['password']) {
      $_SESSION['user'] = $row['username'];
      $mensagem = "Login realizado com sucesso!";
    } else {
      $mensagem = "Senha incorreta!";
    }

  } else {
    $mensagem = "Usuário não encontrado!";
  }

  $stmt->close();
  $conn->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login Moderno</title>

<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
  }

  body {
    height: 100vh;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .container {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    border-radius: 20px;
    padding: 40px;
    width: 350px;
    color: #fff;
    box-shadow: 0 15px 35px rgba(0,0,0,0.3);
    animation: fadeIn 1s ease;
  }

  @keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
  }

  .container h2 {
    text-align: center;
    margin-bottom: 30px;
  }

  .input-group {
    margin-bottom: 20px;
  }

  .input-group label {
    font-size: 14px;
  }

  .input-group input {
    width: 100%;
    padding: 10px;
    border: none;
    outline: none;
    border-radius: 10px;
    margin-top: 5px;
    background: rgba(255,255,255,0.2);
    color: #fff;
  }

  .input-group input::placeholder {
    color: #ddd;
  }

  .btn {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 10px;
    background: #00c6ff;
    background: linear-gradient(45deg, #00c6ff, #0072ff);
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
  }

  .btn:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
  }

  .mensagem {
    text-align: center;
    margin-top: 15px;
    font-size: 14px;
    color: #ffd;
  }

  .user-logado {
    text-align: center;
    font-size: 18px;
  }

</style>
</head>

<body>

<div class="container">

<?php if(isset($_SESSION['user'])): ?>

  <div class="user-logado">
    <h2>Bem-vindo</h2>
    <p><?php echo $_SESSION['user']; ?></p>
    <br>
    <form method="post">
      <button class="btn" name="logout">Sair</button>
    </form>
  </div>

<?php else: ?>

  <h2>Login</h2>

  <form method="POST">
    <div class="input-group">
      <label>Usuário</label>
      <input type="text" name="username" placeholder="Digite seu usuário" required>
    </div>

    <div class="input-group">
      <label>Senha</label>
      <input type="password" name="password" placeholder="Digite sua senha" required>
    </div>

    <button class="btn" type="submit">Entrar</button>
  </form>

  <?php if($mensagem != ""): ?>
    <div class="mensagem"><?php echo $mensagem; ?></div>
  <?php endif; ?>

<?php endif; ?>

<?php
// LOGOUT
if(isset($_POST['logout'])){
  session_destroy();
  header("Location: ".$_SERVER['PHP_SELF']);
}
?>

</div>

</body>
</html>