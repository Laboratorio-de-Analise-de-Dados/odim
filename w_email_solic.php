<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="pt-br">
<head>
  <?php
    include "w_tag.php";
    include "w_func.php";
    $imprime = 'n';
  ?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
  <title>Formulário de Cadastro de Amostras</title>
</head>
<body>
    <div class="card border">
        <div class="card-body">
            <?php
                $pag = '';
                include "w_links.php";
            ?>
            <h5 class="card-title" align='center' >Cadastro de Amostras</h5>
            <div class="container">
                <?php
// Insere a tabela a ser modificada na variável $tabela. Caso haja valores à inserir, estes serão organizados no array $valores, com chave = campos e valores = valores. --------------------------------------------------
                    $tabela = filter_input(INPUT_POST, 'tabela', FILTER_SANITIZE_STRING);
                    $array_varia = array('user', 'perfil');
                    foreach ($array_varia as $key => $value) {
                        $$value = '';
                    }
                    if($tabela != ''){
                        $pass = chr(rand(97,122));
                        $pass .= rand(1,9);
                        $pass .= chr(rand(35,38));
                        $pass .= rand(11,99);
                        $pass_md = md5($pass);
                        $email = filter_input(INPUT_POST, 'email_solic', FILTER_SANITIZE_STRING);
                        $sql = "UPDATE `".$tabela."` SET `pass` = '$pass_md' WHERE `email` LIKE '$email'";
        // Entra valores no db
                        $db_I->setAttribute(PDO::ATTR_EMULATE_PREPARES,false);
                        if(!$db_I->prepare($sql)){
                            echo "
                                    <h5 class='card-title' align='center' >Valor não inserido </h5><br><br>
                                    <h5 class='card-title' align='center' >Favor enviar o erro abaixo para gfsilveira@gmail.com </h5>
                                ";
                            print_r($db_I->errorInfo());
                            echo "<br><br>1 - ".$sql;
                        }else{
                            echo "<br><h5 class='card-title' align='center' >Cadastro realizado com sucesso </h5><br>";
                            if($imprime == 'n'){
                                $db_I->query($sql);
                                foreach ($db_I->query("SELECT * FROM `login` WHERE `email` LIKE '$email'") as $row) {
                                    foreach ($array_varia as $key => $value) {
                                        $$value = $row[$value];
                                    }
                                }
                                if ($tabela == 'login' && $user != "") {
                                    include "w_email.php";
                                }
                                header('Location: index.php');
                            }else if($imprime == 's'){
                                $array_varia = array('user', 'email', 'perfil');
                                foreach ($db_I->query("SELECT * FROM `login` WHERE `email` LIKE '$email'") as $row) {
                                    foreach ($array_varia as $key => $value) {
                                        $$value = $row[$value];
                                    }
                                }
                                echo "user - ".$user."<br><br><br>";
                                echo "email - ".$email."<br><br><br>";
                                echo "perfil - ".$perfil."<br><br><br>";
                                echo "pass - ".$pass."<br><br><br>";
                                echo "pass_md - ".$pass_md."<br><br><br>";
                                echo "1 - ".$sql."<br><br><br>";
                            }
                        }
                    }
                ?>
            </div>
        </div>
        <div class="card-footer">
        </div>
    </div>
    <?php
        include "w_rodape.php";
    ?>
</body>
</html>
