<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" href="../public/img/RaedaLogo (2).png" type="image" />
  <link rel="stylesheet" href="../public/cadastro.css" />
  <link rel="stylesheet" href="../public/vendor/animate.css" />
  <link rel="stylesheet" href="../public/vendor/sweet.css">
  <title>cadastro</title>
</head>

<body id="corpo">
  <main>
    <?php
    include "../config/conexao.php";

    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $senha = $_POST["senha"];

    $senhaHashed = password_hash($senha, PASSWORD_BCRYPT);

    $sql = "INSERT INTO `clientes` (`nome`, `email`, `senha`) 
      VALUES ('$nome', '$email', '$senhaHashed')";

    $resul = mysqli_query($conexao, $sql);

    ?>

      <script src="../public/vendor/sweet.js"></script>
      <script src="../public/cadastro.js"></script>

    <?php
    if ($resul) {
      echo "
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'Bem-Vindo!',
                text: '$nome, seu cadastro foi realizado com sucesso!',
                icon: 'success',
                confirmButtonColor: '#28a745',
                width: '450px',               
                background: '#ffffff',         
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '../views/login.html'; // Redireciona após o OK
                }
            });
        });
    </script>";
    } else {
      echo "
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'Erro!',
                text: 'Não foi possível completar o cadastro.',
                icon: 'error',
                confirmButtonColor: '#d33'
            });
        });
    </script>";
    }
    ?>

  </main>
</body>
</html>