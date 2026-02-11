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
    <?php
        if (isset($_SESSION['user']) && $_SESSION['user'] != '') {
    ?>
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
                    $tabela = filter_input(INPUT_POST, 'tabela');
                    $edita_user = filter_input(INPUT_POST, 'edita_user', FILTER_SANITIZE_STRING);
                    if($tabela != ''){
                        sql_colunas_type_array('colunas', $tabela, $db_I);
                        $valores = array();
                        foreach($colunas as $k=>$v){
                            if($k%2 == 0){
                                if($v != 'id'){
                                    if($tabela == 'cancer'){
                                        if($v == 'death_date'){
                                            $data = array();
                                            $data = explode('-', filter_input(INPUT_POST, $v, FILTER_SANITIZE_STRING));
                                            if(isset($data[2])){
                                                $valores[$v] = mktime(0, 0, 0, $data[1], $data[2], $data[0]);
                                            }else{
                                                $valores[$v] = mktime(0, 0, 0, 1, 1, 1979);
                                            }
                                        }else if($v == 'date'){
                                            $valores[$v] = time();
                                        }else if($v == 'weight'){
                                            $weight = filter_input(INPUT_POST, $v, FILTER_SANITIZE_STRING);
                                            $valores[$v] = $weight;
                                        }else if($v == 'height'){
                                            $height = filter_input(INPUT_POST, $v, FILTER_SANITIZE_STRING);
                                            $valores[$v] = $height;
                                        }else if($v == 'bmi'){
                                            $bmi = 0;
                                            if (floatval($height) != 0) {
                                                $bmi = floatval($weight)/(floatval($height) * floatval($height));
                                            }
                                            $valores[$v] = $bmi;
                                        }else if($v == 't_as'){
                                            if ($bmi < 18.5) {
                                                $valores[$v] = 'underweight';
                                            }else if ($bmi >= 18.5 && $bmi < 25) {
                                                $valores[$v] = 'eutrophic';
                                            }else if ($bmi >= 25 && $bmi < 30) {
                                                $valores[$v] = 'overweight';
                                            }else if ($bmi >= 30) {
                                                $valores[$v] = 'obese';
                                            }else{
                                                $valores[$v] = 'na';
                                            }
                                        }else {
                                            $valores[$v] = filter_input(INPUT_POST, $v, FILTER_SANITIZE_STRING);
                                            if($valores[$v] == ''){
                                                if(preg_match('/int/', $colunas[$k +1])){
                                                    $valores[$v] = 0;
                                                }else{
                                                    $valores[$v] = '-';
                                                }
                                            }
                                        }
                                    }elseif ($tabela == 'login') {
                                        if($v == 'pass'){
                                            $$v = filter_input(INPUT_POST, $v, FILTER_SANITIZE_STRING);
                                            if ($tabela == 'login' && $edita_user == "") {
                                                $valores[$v] = md5(filter_input(INPUT_POST, $v, FILTER_SANITIZE_STRING));
                                            }
                                        }else if($v == 'date'){
                                            $valores[$v] = time();
                                        }else{
                                            $$v = filter_input(INPUT_POST, $v, FILTER_SANITIZE_STRING);
                                            $valores[$v] = filter_input(INPUT_POST, $v, FILTER_SANITIZE_STRING);
                                        }
                                    }
                                }
                            }
                        }
        // Verifica se deve ser feito um INSERT ou um UPDATE no db
                        $id_edita = 0;
                        $conta = 0;
                        foreach($db_I->query("SELECT `id`, `user` FROM `".$tabela."`") as $row){
                        	$conta++;
                        	if($row['user'] == '-'){
                        		$id_edita = $row['id'];
                        	}
                        }
                        $tipo_mov = 'update';
                        if($id_edita == 0){
                            $id_edita = $conta + 1;
                            $tipo_mov = 'insert';
                        }
                        $edit_id = filter_input(INPUT_POST, 'id');
                        if ($edit_id != '') {
                            $tipo_mov = 'update';
                            $id_edita = $edit_id;
                        }
        // Organiza os valores para INSERT ou UPDATE
                        $entra_dado = '';
                        $entra_dado_campo = '';
                        $entra_dado_valor = '';
                        foreach($valores as $k=>$v){
                            // if($tipo_mov == 'update'){
                                $entra_dado .= "`".$k."` = '".$v."', ";
                            // }else{
                                $entra_dado_campo .= "`".$k."`, ";
                                $entra_dado_valor .= "'".$v."', ";
                            // }
                        }
                        $sql_log = "INSERT INTO `log_".$tabela."` (`log_user`, `log_date`, `log_mov`, `id`, ".substr($entra_dado_campo, 0, -2).") VALUES ('".$_SESSION['nome']."', '".time()."', 'insere', '".$id_edita."', ".substr($entra_dado_valor, 0, -2).")";
                        if($tipo_mov == 'update'){
                            $sql = "UPDATE `".$tabela."` SET ".substr($entra_dado, 0, -2)." WHERE `id` LIKE ".$id_edita."";
                        }else if($tipo_mov == 'insert'){
                            $sql = "INSERT INTO `".$tabela."` (".substr($entra_dado_campo, 0, -2).") VALUES (".substr($entra_dado_valor, 0, -2).")";
                        }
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
                                if ($tabela == 'login' && $edita_user == "") {
                                    include "w_email.php";
                                }else{
                                    $db_I->query($sql_log);
                                }
                            }else if($imprime == 's'){
                                if ($tabela == 'login' && $edita_user == "") {
                                    echo "1 - ".$sql."<br><br><br>";
                                }else{
                                    echo "1 - ".$sql."<br><br><br>";
                                    echo "2 - ".$sql_log."<br><br><br>";
                                }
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
        }else{
            header('Location: index.php');
        }
    ?>
</body>
</html>
