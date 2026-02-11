<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="pt-br">
<head>
  <?php
    include "w_tag.php";
    include "w_func.php";
    $test_1 = rand(1, 9);
    $test_2 = rand(1, 20);
    $test_3 = $test_1 + $test_2;
    // $site_key = '6LeXwN0UAAAAAOS-TNdp7qvrzLf_sEnTouxbVol0';
    // $sicret_key = '6LeXwN0UAAAAAGcIBVTywqMpu9OkyB-Wn9e1QY04';
    ?>
    <script type="text/javascript">
        var test_3 = "<?php echo $test_3; ?>"; //number
        function test_num() {
            var num = document.getElementById('num').value;
            if(num != test_3){
                alert("Valor da soma incorreto");
                return false;
            }
        }
        function men_email_solic() {
            alert("Caso o e-amil informado esteja cadastrado\nserá enviado uma mensagem com as credênciais!");
        }
    </script>
</head>
<body>
  <div class="card border">
      <div class="card-body">
      <div align='center' >
        <img src="imagens/Logo/Odim Horizontal.png" width="500px"><br><br><br>
      </div>
          <?php
              $pag = 'logout';
              sql_colunas_array('login', 'login', $db_I);
              foreach ($login as $key => $value) {
                  $_SESSION[$value] = '';
              }
            //   echo md5('hGa8yG7Q');
          ?>
            <!-- <h2 class="card-title" align='center' >ODIM - Oncology Data Integration and Management</h2> -->
          <div class="container">
            <h5 class="card-title" align='center' >Login - Cadastro de Amostras</h5>
            <form role="form" method="post" action="index_test.php">
                <div class="form-group row">
                    <label for="inputEmail" class="col-sm-2 col-form-label">User:</label>
                    <div class="col-sm-8">
                        <input type="user" name="user" id="user" class='form-control' required/>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="inputEmail" class="col-sm-2 col-form-label">Passord:</label>
                    <div class="col-sm-8">
                        <input type="password" name="pass" id="pass" min=0 class='form-control' required/>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="inputEmail" class="col-sm-2 col-form-label"><?php echo $test_1; ?> + <?php echo $test_2; ?> = </label>
                    <div class="col-sm-1">
                        <input type="number" name="num" id="num" min=0 class='form-control' required/>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="offset-sm-2 col-sm-6">
                        <input type="submit" value="Entrar" name="submit" class="btn btn-primary" onclick="return test_num();" />
                    </div>
                </div>
            </form>
            
            
            
            <h5 class="card-title" align='center' >Recuperar senha.</h5>
            <div class="container">
                <form role="form" method="post" action="w_email_solic.php">
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <table>
                                <tr>
                                    <td>
                                        <input type="email" name="email_solic" id="email_solic" min=0 class='form-control col-sm-12' placeholder='E-mail' required/>
                                        <input type="hidden" name="tabela" value="login"/>
                                    </td>
                                    <td>
                                        <input type="submit" value="Enviar" name="submit" class="btn btn-primary" onclick="return men_email_solic();" />
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </form>
              </div>
          </div>
      </div>
      <div class="card-footer">
        <style>
            .formato{
            	font-size: 20px;
            	font-family: "Lucida Grande", "Lucida Sans Unicode", "Lucida Sans", "DejaVu Sans", Verdana, "sans-serif";
            	font-weight: 200;
                text-align: justify;
            }
        </style>
        <?php
            $legenda = array(
                1 => "A ferramenta ODIM foi desenvolvida com o intuito de facilitar a sistematização e organização de dados clinicopatológicos de pacientes com câncer de mama. A ferramenta possibilita uma visualização global das variáveis, agrupadas ou não, segundo parâmetros de interesse, através de um layout composto por gráficos e tabelas. Desta forma, é possível obter-se o perfil clinicopatológico global da população estudada, bem como identificar fatores específicos de interesse que possam estar associados a desfechos clínicos de melhor ou pior prognóstico. <br><br> Ao final da navegação, você pode avaliar a ferramenta clicando aqui: <a href='https://forms.gle/npQFrRGrirnfW1xo6' target='_blank'>Avalie o ODIM</a>",
            );
        ?>
        <span class="formato" >
            <?php
                echo $legenda[1];
            ?>
        </span>
      </div>
  </div>
  <?php
      include "w_rodape.php";
  ?>
</body>
</html>
