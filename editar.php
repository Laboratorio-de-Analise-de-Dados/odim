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
                $pag = '';
                include "w_links.php";
            ?>
          <h5 class="card-title" align='center' >Editar Amostra</h5>
          <div class="container">
              <?php
                $edit_id = filter_input(INPUT_POST, 'id');
                $edit_tabela = filter_input(INPUT_POST, 'tabela');
                foreach ($db_II->query("SELECT * FROM `$edit_tabela` WHERE `id` LIKE $edit_id") as $row_edit) {
              ?>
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
                    if ($value == 'reg' || $value == 'es_r' || $value == 'pr_r' || $value == 'ki' || $value == 'size' || $value == 'limph' || $value == 'age' || $value == 'weight' || $value == 'height' || $value == 'bmi' || $value == 'd_fs') {
                        if ($value == 'reg') {
                            $last_reg = array();
                        foreach ($db_I->query("SELECT `". $value ."` FROM `cancer`") as $row) {
                            $last_reg[$row[$value]] = $row[$value];
                        }
                            $value_reg = 'Last: '. max($last_reg);
                        }else{
                            $value_reg = '';
                        }
                    ?>
                        <div class="form-group row">
                            <label for="inputEmail" class="col-sm-2 col-form-label"><?php echo $nomes[$value]; ?><br><?php echo $value_reg; ?></label>
                            <div class="col-sm-8">
                                <input type="float" name="<?php echo $value; ?>" id="<?php echo $value; ?>" min=0 class='form-control' value='<?php echo $row_edit[$value]; ?>' >
                            </div>
                        </div>
                    <?php
                    }elseif ($value == 'death_date'){
                        $date_value = date('Y', intval($row_edit[$value]))."-".date('m', intval($row_edit[$value]))."-".date('d', intval($row_edit[$value]));
                        ?>
                        <div class="form-group row">
                            <label for="inputEmail" class="col-sm-2 col-form-label"><?php echo $nomes[$value]; ?></label>
                            <div class="col-sm-8">
                            <input type="date" name="<?php echo $value; ?>" id="<?php echo $value; ?>" min=0 class='form-control' value='<?php echo $date_value; ?>' >
                            </div>
                        </div>
                        <?php
                    }elseif ($value == 'city'){
                        ?>
                        <div class="form-group row">
                            <label for="inputEmail" class="col-sm-2 col-form-label"><?php echo $nomes[$value]; ?></label>
                            <div class="col-sm-8">
                            <select class="form-control" name="<?php echo $value; ?>" >
                              <?php
                                echo "<option value='".$row_edit[$value]."'>".$row_edit[$value]."</option>";
                                foreach ($cidades as $key => $val) {
                                  if ($val != $row_edit[$value]) {
                                    echo "<option value='".$val."'>".$val."</option>";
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
                            <option value="<?php echo $row_edit[$value]; ?>"> <?php echo $row_edit[$value]; ?> </option>
                            <?php
                                foreach ($options_table as $key => $val) {
                                    if ($value != 'na' && $val != $row_edit[$value]) {
                                        echo "<option value='".$val."'>".$val."</option>";
                                    }
                                }
                            ?>
                            </select>
                        </div>
                        </div>
                <?php
                        }
                    }
                ?>
                <div class="form-group row">
                    <div class="offset-sm-2 col-sm-8">
                    <input type="hidden" name="tabela" value="cancer"/>
                    <input type="hidden" name="id" value="<?php echo $edit_id; ?>" />
                    <input type="hidden" name="user" value="<?php echo $_SESSION['nome']; ?>"/>
                    <?php if ($_SESSION['id'] != 5) { ?>
                        <input type="submit" value="Cadastrar" name="submit" class="btn btn-primary"/>
                    <?php } ?>
                    </div>
                </div>
                </form>
            <?php 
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
