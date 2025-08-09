<?php
    include("../app/conexao.php");

    if (isset($_POST["email"]) || isset($_POST["senha"])) {
        $email = $conexao->real_escape_string($_POST["email"]);
        $senha = $conexao->real_escape_string($_POST["senha"]);

        $source = "SELECT * FROM usuario WHERE email = '$email' AND senha = '$senha'";
        $line = $conexao->query($source) or die("Desculpe, houve um erro no sistema!".$conexao->error);
    
        $cmd = $line->num_rows;
        if ($cmd == 1) {
            $user = $line->fetch_assoc();

            if (!isset($_SESSION)) {
                session_start();
            }

            $_SESSION['idu'] = $user['idu'];
            $_SESSION['nome'] = $user['nome'];

            header("Location: ../painel.php");
        }else {
            header("Location: err_login.php");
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
    <link rel="stylesheet" href="../CSS/sessao.css">
    <link rel="stylesheet" href="../CSS/resetConta.css">
    <title>Iniciar Sessão</title>
</head>
<body>

    <main>
        <article>
              <section>
                       <div class="container-central">

                           <div class="estilo">
                                <div class="circulo-g"></div>
                                <div class="circulo-p"></div>
                                <span class="img-sessao">
                                    <figure><img src="../fundo-painel.png" alt="">
                                    </figure>
                                </span>
                           </div>

                           <div class="conteiner-formulario">
                                 <h1>DHHAM</h1>

                                 <div class="formulario">
                                    <form method="POST">
                                        <h2>Iniciar sessão</h2>

                                        <div>
                                             <img src="../icons/usuario.png" alt="" class="min">
                                             <input type="text" placeholder="Email do usuário" name="email">
                                        </div>

                                        <div>
                                            <img src="../icons/password.png" alt="" class="min">
                                            <input type="password" placeholder="Senha" name="senha">
                                       </div>

                                       <span class="entrar">
                                            <input type="submit" value="Iniciar sessão">
                                            <a href="criar-conta.php">Criar conta</a>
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