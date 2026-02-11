<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="pt-br">
<head>
    <?php
        include "w_tag.php";
        include "w_func.php";

        $del_tabela = filter_input(INPUT_POST, 'tabela');
        $del_id = filter_input(INPUT_POST, 'id');
        if ($del_id != '') {
            $db_I->query("UPDATE `$del_tabela` SET `user` = '-' WHERE `id` LIKE $del_id");
        }

                
        $test_busca_value = '';
        $echo_busca_value = '';
        $array_campos_test = array('coluna_test','switch1','pest','mst','t_as','meta_s','death','chemor','r_estr','recurr','bmi');
        foreach ($array_campos_test as $key => $value) {
            $test = filter_input(INPUT_POST, $value);
            if ($value == 'switch1') {
                if ($test == 'on') {
                    $echo_busca_value .= 'Breast Cancer patients';
                }else{
                    $echo_busca_value .= 'Total patients';
                }
            }
            if ($value != 'coluna_test' && $value != 'switch1') {
                if ($test != '') {
                    $echo_busca_value .= ' '. $nomes[$value].": ".$test;
                }
                column_values($value, 'cancer', $value, $db_I);
                if ($test == '') {
                    $test_busca_value .= '';
                }else{
                    $test_busca_value .= " AND `". $value ."` LIKE '". $test ."'";
                }
            }else{
                $$value = filter_input(INPUT_POST, $value);
            }
        }
        if ($switch1 == 'on') {
            $hist_search = "AND `hist` LIKE 'Breast Cancer' ";
            $switch_botton = "<input type='checkbox' class='custom-control-input' id='defaultUnchecked' name='switch1' checked>";
        }else{
            $hist_search = "";
            $switch_botton = "<input type='checkbox' class='custom-control-input' id='defaultUnchecked' name='switch1' >";
        }
        
        // if ($coluna_test == '') {
            // $coluna_test = 'pest';
        // }
// 
        // column_values('array_category', 'cancer', $coluna_test, $db_I);
        // 
        // $array_data_campos = array('array_data_t', 'array_data_e', 'array_data_u', 'array_data_low', 'array_data_medium', 'array_data_high');
        // foreach ($array_data_campos as $key => $value) {
            // $$value = array();
        // }
        // $conta_data_entra = 0;
        $user_out = "`user` NOT LIKE '-'";
        // $busca_sql_search = '';
        // foreach ($array_category as $key => $value) {
            // $test_coluna = "`$coluna_test` LIKE '$value'";
            // $conta_t = 0;
            // $sql_search = "SELECT * FROM `cancer` WHERE $test_coluna $hist_search $test_busca_value $user_out";
            // $busca_sql_search = $sql_search;
        // }
        $busca_sql_search = "SELECT * FROM `cancer` WHERE $user_out $hist_search $test_busca_value";
    ?>
    <script type="text/javascript">
        function verificarCheckBox() {
            var mensagem = "Tem certeza que deseja deletar a entrada?";
                if(confirm(mensagem) == false){
                return false;
            }
        }
    </script>
</head>
<body>
    <?php
        if (isset($_SESSION['user']) && $_SESSION['user'] != '') {
    ?>
    <div class="card border">
        <div class="card-body">
            <?php
                $pag = 'cadas';
                include "w_links.php";
            ?>
            <div class="col-sm-12"><br>
                <form role="form" method="post" action="lista.php">
                    <div class="form-group row">
                        <?php
                            foreach ($array_campos_test as $key => $value) {
                                if ($value != 'coluna_test' && $value != 'switch1') {
                                    ?>
                                        <div class="col-sm-4">
                                            <label class="col-sm-8 col-form-label"><?php echo $nomes[$value]; ?></label>
                                            <select class="form-control" name='<?php echo $value; ?>' >
                                                <option value="">Select</option>
                                                <?php
                                                    foreach ($$value as $key => $val) {
                                                        if ($val != $nomes[$value] && $val != 'na') {
                                                            echo "<option value='".$val."'>".$val."</option>";
                                                        }
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    <?php
                                }
                            }
                        ?>
                        <div class="col-sm-4">
                        </div>
                        <div class="col-sm-4">
                        </div>
                        <div class="col-sm-2"><br>
                            <div class="custom-control custom-checkbox">
                                <?php echo $switch_botton; ?>
                                <label class="custom-control-label" for="defaultUnchecked" >Breast Cancer</label>
                            </div>
                        </div>
                        <div class="col-sm-2"><br>
                            <input type="submit" value="Enviar" name="submit" class="btn btn-primary"/>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-sm-12">
                <hr>
                <h5 class="card-title" align='center' ><?php echo $echo_busca_value; ?></h5>
            </div>
            <h5 class="card-title" align='center' >Amostras Cadastradas</h5>
            <div class="container col-sm-12">
                <table class="table table-bordered" id="dataTable" cellspacing="0">
                        <thead>
                            <tr>
                                <?php
                                    sql_colunas_array('test', 'cancer', $db_I);
                                    $conta = 0;
                                    foreach ($test as $key => $value) {
                                        if ($value != 'id' && $value != 'date' && $value != 'user') {
                                            $names[$conta] = $value;
                                            $conta++;
                                        }
                                    }
                                    foreach ($nomes as $key => $value) {
                                        echo "<th> $value </th>";
                                    }
                                    echo "<th>Ações</th>";
                                ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $sql_search = "SELECT * FROM `cancer` WHERE `user` NOT LIKE '-'";
                                if($busca_sql_search != ''){
                                    $sql_search = $busca_sql_search;
                                    // echo $busca_sql_search.'<br>';
                                }
                                $count_patients = 0;
                                foreach ($db_I->query($sql_search) as $row) {
                                    $count_patients++;
                                    echo "<tr>";
                                    foreach ($names as $key => $value) {
                                        $print_value = $row[$value];
                                        if ($value == 'death') {
                                            $val_death_date = 0;
                                            if ($row[$value] == 'Yes') {
                                                $val_death_date = 1;
                                            }
                                        }
                                        if ($value == 'death_date') {
                                            if ($val_death_date == 1) {
                                                $print_value = date('d', intval($row[$value])) ."/". date('m', intval($row[$value])) ."/". date('Y', intval($row[$value]));
                                            }else{
                                                $print_value = '';
                                            }
                                        }
                                        echo "<td> $print_value </td>";
                                    }
                                    
                                    echo "
                                            <td>
                                        ";
                                    echo "
                                                <form role='form' method='post' action='editar.php'>
                                                    <div class='form-group row'>
                                                      <div class='offset-sm-2 col-sm-8'>
                                                        <input type='hidden' name='tabela' value='cancer'/>
                                                        <input type='hidden' name='id' value='". $row['id'] ."'/>
                                                        <input type='submit' value='Editar' name='submit' class='btn btn-primary'/>
                                                      </div>
                                                    </div>
                                                  </form>
                                        ";
                                    if ($_SESSION['id'] != 5) {
                                        echo "
                                                <form role='form' method='post' action='lista.php' onsubmit='return verificarCheckBox()' >
                                                    <div class='form-group row'>
                                                      <div class='offset-sm-2 col-sm-8'>
                                                        <input type='hidden' name='tabela' value='cancer'/>
                                                        <input type='hidden' name='id' value='". $row['id'] ."'/>
                                                        <input type='hidden' name='user' value='-'/>
                                                        <input type='submit' value='Apagar' name='submit' class='btn btn-danger'/>
                                                      </div>
                                                    </div>
                                                  </form>
                                            ";
                                    }
                                    echo "
                                            </td>
                                        ";
                                    echo "</tr>";
                                }
                                echo $count_patients.' pacientes selecionadas.';
                            ?>
                        </tbody>
                    </table>
                </table>
                <script>
                    $(document).ready(function () {
                        $('#dataTable').DataTable();
                    });
                </script>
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