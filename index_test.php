<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="pt-br">
<head>
  <?php
    include "w_tag.php";
    include "w_func.php";
  ?>
</head>
<body>
  <div class="card border">
      <div class="card-body">
        <?php
            sql_colunas_array('login', 'login', $db_I);
            foreach ($login as $key => $value) {
              if ($value == 'pass') {
                $$value = md5(filter_input(INPUT_POST, $value, FILTER_SANITIZE_STRING));
              }else{
                $$value = filter_input(INPUT_POST, $value, FILTER_SANITIZE_STRING);
              }
            }
            $sql_test = "SELECT * FROM `login` WHERE `user` LIKE '$user' AND `pass` LIKE '$pass' AND `ativo` LIKE 's'";
            foreach ($db_I->query($sql_test) as $row) {
                foreach ($login as $key => $value) {
                  if ($value == 'pass') {
                    $_SESSION[$value] = 'sim';
                  }else{
                    $_SESSION[$value] = $row[$value];
                  }
                }
            }
            $mensagem = '';
            if ($_SESSION['user'] == '') {
                $mensagem = "<h5 class='card-title' align='center' >Senha ou usuário não encontrados</h5>";
            }else{
              if ($_SESSION['site'] == 'cancer') {
                  header('Location: dashboard.php');
              }else{
                  $mensagem = "<h5 class='card-title' align='center' >Acesso não autorizado</h5>";
              }
            }
            echo $mensagem;
        ?>
      </div>
      <div class="card-footer">
        <a href="index.php" class="nav-link">Retorna</a>
      </div>
  </div>
</body>
</html>
