<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="pt-br">
<head>
  <?php
    include "w_tag.php";
    include "w_func.php";
  ?>
</head>
<body>
    <?php
        if (isset($_SESSION['user']) && $_SESSION['user'] != '') {
    ?>
  <div class="card border">
      <div class="card-body">
        <?php
          $pag = 'user_novo';
          include "w_links.php";
        ?>
        <div class="row">
          <div class="col-sm-12">
            <div class="container col-sm-10" >
            <h5 class="card-title" align='center' >Editar Credenciais</h5>
              <table class="table table-bordered" id="dataTable" cellspacing="0">
                <thead>
                    <tr>
                        <?php
                            sql_colunas_array('test', 'login', $db_I);
                            foreach ($user_nomes as $key => $value) {
                              if ($key == 'date' || $key == 'user' || $key == 'pass' || $key == 'email') {
                                echo "<th> $value </th>";
                              }
                            }
                            echo "<th>Editar</th>";
                        ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                      $sql_test = "SELECT * FROM `login` WHERE `id` LIKE ".$_SESSION['id']."";
                      foreach ($db_I->query($sql_test) as $row) {
                        echo "
                                <form role='form' method='post' action='insere.php' >
                                <tr>
                              ";
                        foreach ($user_nomes as $key => $value) {
                          if ($key == 'date') {
                            ?>
                              <td>
                                  <div class="form-group row">
                                    <div class="col-sm-12">
                                    <h7 class="card-title" >
                                      <?php
                                        echo date('d', $row[$key]).'/'.date('m', $row[$key]).'/'.date('Y', $row[$key]);
                                      ?>
                                      </h7>
                                    </div>
                                  </div>
                              </td>
                            <?php
                          }elseif ($key == 'user') {
                            ?>
                              <td>
                                  <div class="form-group row">
                                    <div class="col-sm-12">
                                      <input type="text" name="<?php echo $key; ?>" id="<?php echo $key; ?>" class='form-control' value="<?php echo $row[$key]; ?>" required>
                                    </div>
                                  </div>
                              </td>
                            <?php
                          }elseif ($key == 'pass') {
                            ?>
                              <td>
                                  <div class="form-group row">
                                    <div class="col-sm-12">
                                      <input type="password" name="<?php echo $key; ?>" id="<?php echo $key; ?>" class='form-control' value="<?php echo $row[$key]; ?>" required>
                                    </div>
                                  </div>
                              </td>
                            <?php
                          }elseif ($key == 'email') {
                            ?>
                              <td>
                                  <div class="form-group row">
                                    <div class="col-sm-12">
                                      <h7 class="card-title" ><?php echo $row[$key]; ?></h7>
                                      <input type="hidden" name="<?php echo $key; ?>" value="<?php echo $row[$key]; ?>"/>
                                    </div>
                                  </div>
                              </td>
                            <?php
                          }else{
                            ?>
                              <input type="hidden" name="<?php echo $key; ?>" value="<?php echo $row[$key]; ?>"/>
                            <?php
                          }
                        }
                        ?>
                            <td>
                                <div class="form-group row">
                                  <div class="offset-sm-2 col-sm-8">
                                    <input type="hidden" name="tabela" value="login"/>
                                    <input type="hidden" name="site" value="cancer"/>
                                    <?php if ($_SESSION['id'] != 5) { ?>
                                      <input type="submit" value="Editar" name="submit" class="btn btn-primary"/>
                                    <?php } ?>
                                  </div>
                                </div>
                              </form>
                            </td>
                          </tr>
                      </tbody>
                      </table>
                        <?php
                      }
                      if ($_SESSION['perfil'] == 'admin'){
                      ?>
                    <h5 class="card-title" align='center' >Usuários Cadastrados</h5>
                    <table class="table table-bordered" id="dataTable" cellspacing="0">
                      <thead>
                          <tr>
                              <?php
                                  sql_colunas_array('test', 'login', $db_I);
                                  foreach ($user_nomes as $key => $value) {
                                    if ($key == 'date' || $key == 'nome' || $key == 'perfil' || $key == 'ativo') {
                                      echo "<th> $value </th>";
                                    }
                                  }
                                  echo "<th>Editar</th>";
                              ?>
                          </tr>
                      </thead>
                      <tbody>
                      <?php
                        $sql_test = "SELECT * FROM `login` WHERE `user` NOT LIKE '-'";
                        foreach ($db_I->query($sql_test) as $row) {
                          $perfil_bg_color = '#ffffff';
                          if ($row['ativo'] == 's') {
                            $perfil_bg_color = '#e6fff2';
                          }else{
                            $perfil_bg_color = '#fff2e6';
                          }
                          echo "
                                  <form role='form' method='post' action='insere.php' >
                                  <tr bgcolor='$perfil_bg_color' >
                                ";
                          foreach ($user_nomes as $key => $value) {
                            if ($key == 'date') {
                              ?>
                                <td>
                                    <div class="col-sm-12">
                                      <h7 class="card-title" >
                                        <?php
                                          echo date('d', $row[$key]).'/'.date('m', $row[$key]).'/'.date('Y', $row[$key]);
                                        ?>
                                       </h7>
                                    </div>
                                </td>
                              <?php
                            }elseif ($key == 'nome') {
                              ?>
                                <td>
                                    <div class="col-sm-12">
                                      <h7 class="card-title" ><?php echo $row[$key]; ?></h7>
                                      <input type="hidden" name="<?php echo $key; ?>" value="<?php echo $row[$key]; ?>"/>
                                    </div>
                                </td>
                              <?php
                            }elseif ($key == 'perfil') {
                              ?>
                                <td>
                                    <div class="form-group row">
                                      <div class="col-sm-12">
                                        <select class="form-control" name="<?php echo $key; ?>" required>
                                          <?php
                                            if ($row[$key] == 'admin') {
                                              ?>
                                                <option value="admin">Administrador</option>
                                                <option value="user">Usuário</option>
                                              <?php
                                            }else{
                                              ?>
                                                <option value="user">Usuário</option>
                                                <option value="admin">Administrador</option>
                                              <?php
                                            }
                                          ?>
                                        </select>
                                      </div>
                                    </div>
                                </td>
                              <?php
                            }elseif ($key == 'ativo') {
                              ?>
                                <td>
                                    <div class="form-group row">
                                      <div class="col-sm-12">
                                        <select class="form-control" name="<?php echo $key; ?>" required>
                                          <?php
                                            if ($row[$key] == 's') {
                                              ?>
                                                <option value="s">Ativo</option>
                                                <option value="n">Inativo</option>
                                              <?php
                                            }else{
                                              ?>
                                                <option value="n">Inativo</option>
                                                <option value="s">Ativo</option>
                                              <?php
                                            }
                                          ?>
                                        </select>
                                      </div>
                                    </div>
                                </td>
                              <?php
                            }else{
                              ?>
                                <input type="hidden" name="<?php echo $key; ?>" value="<?php echo $row[$key]; ?>"/>
                              <?php
                            }
                          }
                          ?>
                              <td>
                                  <div class="form-group row">
                                    <div class="offset-sm-2 col-sm-2">
                                      <input type="hidden" name="tabela" value="login"/>
                                      <input type="hidden" name="edita_user" value="edita_user"/>
                                      <input type="hidden" name="site" value="cancer"/>
                                      <input type="submit" value="Editar" name="submit" class="btn btn-primary"/>
                                    </div>
                                  </div>
                                </form>
                              </td>
                            </tr>
                          <?php
                        }
                        ?>
                        
                      </tbody>
                      </table>
                        <?php
                      }
                    ?>
            </div>
          </div>
        </div><br><br>
        <?php
          if ($_SESSION['perfil'] == 'admin') {
        ?>
          <script>
              // $(document).ready(function () {
              //     $('#dataTable').DataTable();
              // });
          </script>
          <div class="row">
            <div class="col-sm-12">
              <h5 class="card-title" align='center' >Cadastro de Novo Usuário</h5>
              <div class="container">
                <form role="form" method="post" action="insere.php">
                  <?php
                    $str = chr(rand(97,122));
                    $str .= rand(1,9);
                    $str .= chr(rand(35,38));
                    $str .= rand(11,99);
                    sql_colunas_array('test', 'login', $db_I);
                    foreach ($test as $key => $value) {
                      $required = 'required';
                      if ($value != 'id' && $value != 'date' && $value != 'pass' && $value != 'site' && $value != 'ativo' && $value != 'perfil' && $value != 'email') {
                        ?>
                          <div class="form-group row">
                            <label for="inputEmail" class="col-sm-2 col-form-label"><?php echo $user_nomes[$value]; ?></label>
                            <div class="col-sm-8">
                              <input type="text" name="<?php echo $value; ?>" id="<?php echo $value; ?>" class='form-control' <?php echo $required; ?>>
                            </div>
                          </div>
                        <?php
                      }elseif ($value == 'email') {
                        ?>
                          <div class="form-group row">
                            <label for="inputEmail" class="col-sm-2 col-form-label"><?php echo $user_nomes[$value]; ?></label>
                            <div class="col-sm-8">
                              <input type="email" name="<?php echo $value; ?>" id="<?php echo $value; ?>" class='form-control' <?php echo $required; ?>>
                            </div>
                          </div>
                        <?php
                      }elseif ($value == 'perfil') {
                        ?>
                          <div class="form-group row">
                            <label for="inputEmail" class="col-sm-2 col-form-label"><?php echo $user_nomes[$value]; ?></label>
                            <div class="col-sm-8">
                              <select class="form-control" name="<?php echo $value; ?>" <?php echo $required; ?>>
                                <option value="">Selecione</option>
                                <option value="admin">Administrador</option>
                                <option value="user">Usuário</option>
                                </select>
                            </div>
                          </div>
                        <?php
                      }
                    }
                  ?>
                  <div class="form-group row">
                    <div class="offset-sm-2 col-sm-8">
                      <input type="hidden" name="tabela" value="login"/>
                      <input type="hidden" name="pass" value="<?php echo $str; ?>"/>
                      <input type="hidden" name="site" value="cancer"/>
                      <input type="hidden" name="ativo" value="s"/>
                      <input type="submit" value="Cadastrar" name="submit" class="btn btn-primary"/>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
      <?php
          }
      ?>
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
