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
              $pag = 'n_cadas';
              include "w_links.php";
          ?>
          <h5 class="card-title" align='center' >Cadastro de Amostras</h5>
          <div class="container">
            <form role="form" method="post" action="insere.php">
              <?php
                sql_colunas_array('test', 'cancer', $db_I);
                $conta = 0;
                foreach ($test as $key => $value) {
                  if ($value != 'id' && $value != 'date' && $value != 'user') {
                    $names[$conta] = $value;
                    $conta++;
                  }
                }
                foreach ($names as $key => $value) {
                  if ($value != 'bmi' && $value != 't_as') {
                    if ($value == 'reg' || $value == 'es_r' || $value == 'pr_r' || $value == 'ki' || $value == 'size' || $value == 'limph' || $value == 'age' || $value == 'weight' || $value == 'height' || $value == 'bmi' || $value == 'd_fs') {
                      if ($value == 'reg') {
                        $last_reg = array();
                        foreach ($db_I->query("SELECT `". $value ."` FROM `cancer`") as $row) {
                          $last_reg[$row[$value]] = $row[$value];
                        }
                        $value_reg = 'Last: '. max($last_reg);
                        $required = 'required';
                      }else{
                        $value_reg = '';
                        $required = '';
                      }
                    ?>
                      <div class="form-group row">
                        <label for="inputEmail" class="col-sm-2 col-form-label"><?php echo $nomes[$value]; ?><br><?php echo $value_reg; ?></label>
                        <div class="col-sm-8">
                          <input type="float" name="<?php echo $value; ?>" id="<?php echo $value; ?>" min=0 class='form-control' <?php echo $required; ?>>
                        </div>
                      </div>
                    <?php
                    }else if ($value == 'death_date'){
                      ?>
                        <div class="form-group row">
                          <label for="inputEmail" class="col-sm-2 col-form-label"><?php echo $nomes[$value]; ?></label>
                          <div class="col-sm-8">
                            <input type="date" name="<?php echo $value; ?>" id="<?php echo $value; ?>" min=0 class='form-control' >
                          </div>
                        </div>
                      <?php
                    }else if ($value == 'city'){
                      ?>
                        <div class="form-group row">
                          <label for="inputEmail" class="col-sm-2 col-form-label"><?php echo $nomes[$value]; ?></label>
                          <div class="col-sm-8">
                            <select class="form-control" name="<?php echo $value; ?>" >
                              <?php
                                foreach ($cidades as $key => $value) {
                                  if ($value != 'na') {
                                    echo "<option value='".$value."'>".$value."</option>";
                                  }
                                }
                              ?>
                            </select>
                          </div>
                        </div>
                      <?php
                    }else{
                      $options_table = array();
                      foreach ($db_I->query("SELECT `". $value ."` FROM `cancer`") as $row) {
                        $options_table[$row[$value]] = $row[$value];
                      }
                ?>
                      <div class="form-group row">
                        <label for="inputEmail" class="col-sm-2 col-form-label"><?php echo $nomes[$value]; ?></label>
                        <div class="col-sm-8">
                          <select class="form-control" name="<?php echo $value; ?>" >
                            <option value="na">Selecione</option>
                            <?php
                              foreach ($options_table as $key => $value) {
                                if ($value != 'na') {
                                  echo "<option value='".$value."'>".$value."</option>";
                                }
                              }
                            ?>
                          </select>
                        </div>
                      </div>
                <?php 
                    }
                  }
                }
              ?>
              <div class="form-group row">
                <div class="offset-sm-2 col-sm-8">
                  <input type="hidden" name="tabela" value="cancer"/>
                  <input type="hidden" name="user" value="<?php echo $_SESSION['nome']; ?>"/>
                  <?php if ($_SESSION['id'] != 5) { ?>
                    <input type="submit" value="Cadastrar" name="submit" class="btn btn-primary"/>
                  <?php } ?>
                </div>
              </div>
            </form>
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
