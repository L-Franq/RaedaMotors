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
      <form
        id="cadastro"
        class="animate__animated animate__bounceInLeft"
        action="../src/cadastro_script.php"
        method="POST"
      >
        <h1>Cadastro</h1>

        <input id="nome" name="nome" placeholder="Nome" type="text" />
        <p
          style="font-size: 12px; color: #5a6d85; font-weight: 800"
          id="greet"
        ></p>
        <input name="email" placeholder="exemplo@gmail.com" type="email" />
        <input name="senha" placeholder="Senha" type="password" />
        <p
          id="ja"
          style="
            font-size: 12px;
            color: #031c3a;
            font-weight: 800;
            cursor: pointer;
          "
        >
          Já tem conta? Entrar
        </p>
        <p class="hidden" id="erro" style="font-size: 15px; color: tomato; text-align: center;"></p>
        <button type="submit">Cadastrar</button>
      </form>
    </main>

    <script src="../public/cadastro.js"></script>
    <script src="../public/vendor/sweet.js"></script>
  </body>
</html>
