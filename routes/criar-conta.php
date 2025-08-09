<?php

include("../app/conexao.php");

if (isset($_POST["nome"]) && isset($_POST["email"]) && isset($_POST["senha"])) {
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $senha = $_POST["senha"];

    $source = $conexao->prepare("INSERT INTO usuario (nome, email, senha) VALUES(?,?,?)");
    $source->bind_param("sss", $nome, $email, $senha);
    $source->execute();

    if ($source->affected_rows > 0) {
        echo "<scrip>alert('Conta criada com sucesso!')</script>";
        header("Location: iniciar-sessao.php");
    }else {
        header("Location: error-create-count.php");
    }
}

?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CSS/reset.css">
    <link rel="stylesheet" href="../CSS/conta.css">
    <link rel="stylesheet" href="../CSS/resetConta.css">
    <title>Criar conta</title>
</head>
<body>

    <main>
        <article>
              <section>
                       <div class="container-central">

                           <div class="estilo">
                                <div class="circulo-esquerdo"></div>
                                <div class="circulo-p"></div>
                                <span class="img-conta">
                                    <figure><img src="../fundo-sessao.png" alt="">
                                    </figure>
                                </span>
                           </div>

                           <div class="conteiner-formulario">
                                 <h1>DHHAM</h1>

                                 <div class="formulario">
                                    <form method="POST">
                                        <h2>Criar uma conta</h2>

                                        <span id="cont">

                                            <div>
                                                <img src="../icons/usuario.png" alt="" class="min">
                                                <input type="text" important placeholder="Nome de usuário" name="nome">
                                           </div>
   
                                           <div>
                                               <img src="../icons/usuario.png" alt="" class="min">
                                               <input type="text" important placeholder="Email"  name="email">
                                          </div>
   
                                        </span>
                                       
                                        <div>
                                            <img src="../icons/password.png" alt="" class="min">
                                            <input type="password" important placeholder="Senha" name="senha">
                                       </div>

                                       <span class="entrar">
                                            <input type="submit" value="Criar conta">
                                            <a href="iniciar-sessao.php">Iniciar sessão</a>
                                       </span>

                                    </form>
                                 </div>

                           </div>

                       </div>
              </section>
        </article>
   </main>
    
</body>
</html>