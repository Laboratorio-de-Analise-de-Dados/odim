<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="pt-br">
<head>
    <?php
        include "w_tag.php";
        include "w_func.php";
        include "w_graph.php";

        $test_busca_value = '';
        $echo_busca_value = '';
        $array_campos_test = array('coluna_test','switch1','pest','mst','t_as','meta_s','death','chemor','r_estr','recurr');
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
        
        if ($coluna_test == '') {
            $coluna_test = 'pest';
        }

        column_values('array_category', 'cancer', $coluna_test, $db_I);
        
        $array_data_campos = array('array_data_t', 'array_data_e', 'array_data_u', 'array_data_low', 'array_data_medium', 'array_data_high');
        foreach ($array_data_campos as $key => $value) {
            $$value = array();
        }
        $conta_data_entra = 0;
        $user_out = "AND `user` NOT LIKE '-'";
        foreach ($array_category as $key => $value) {
            $test_coluna = "`$coluna_test` LIKE '$value'";
            $conta_t = 0;
            $sql_search = "SELECT * FROM `cancer` WHERE $test_coluna $hist_search $test_busca_value $user_out";
            $busca_sql_search = $sql_search;
            foreach ($db_I->query($sql_search) as $row) {
                $conta_t++;
            }
            $array_data_t[$conta_data_entra] = $conta_t;
            $conta_e = 0;
            $sql_search = "SELECT * FROM `cancer` WHERE $test_coluna $hist_search $test_busca_value AND `pest` LIKE 'Yes' $user_out";
            foreach ($db_I->query($sql_search) as $row) {
                $conta_e++;
            }
            $array_data_e[$conta_data_entra] = $conta_e;
            $conta_u = 0;
            $sql_search = "SELECT * FROM `cancer` WHERE $test_coluna $hist_search $test_busca_value AND `pest` LIKE 'No' $user_out";
            foreach ($db_I->query($sql_search) as $row) {
                $conta_u++;
            }
            $array_data_u[$conta_data_entra] = $conta_u;
            $conta_low = 0;
            $sql_search = "SELECT * FROM `cancer` WHERE $test_coluna $hist_search $test_busca_value AND `r_estr` LIKE 'Low' $user_out";
            foreach ($db_I->query($sql_search) as $row) {
                $conta_low++;
            }
            $array_data_low[$conta_data_entra] = $conta_low;
            $conta_medium = 0;
            $sql_search = "SELECT * FROM `cancer` WHERE $test_coluna $hist_search $test_busca_value AND `r_estr` LIKE 'Intermediate' $user_out";
            foreach ($db_I->query($sql_search) as $row) {
                $conta_medium++;
            }
            $array_data_medium[$conta_data_entra] = $conta_medium;
            $conta_high = 0;
            $sql_search = "SELECT * FROM `cancer` WHERE $test_coluna $hist_search $test_busca_value AND `r_estr` LIKE 'High' $user_out";
            foreach ($db_I->query($sql_search) as $row) {
                $conta_high++;
            }
            $array_data_high[$conta_data_entra] = $conta_high;
            $conta_data_entra++;
        }
        $y_max = max($array_data_t);
        if ($coluna_test == 'death_date') {
            foreach ($array_category as $key => $value) {
                if ($value != 'na') {
                    $array_category[$key] = date('d/m/Y', intval($value));
                }
            }
        }
        $echo_sankey = array();
        foreach ($array_category as $key => $value) {
            $test_coluna = "`$coluna_test` LIKE '$value'";

            $soma_r_l = 0;
            $sql_search = "SELECT * FROM `cancer` WHERE $test_coluna $hist_search $test_busca_value AND `r_estr` LIKE 'Low' $user_out";
            foreach ($db_I->query($sql_search) as $row) {
                $soma_r_l++;
            }
            $echo_sankey[] = array($value, 'Low', $soma_r_l);

            
            $soma_r_m = 0;
            $sql_search = "SELECT * FROM `cancer` WHERE $test_coluna $hist_search $test_busca_value AND `r_estr` LIKE 'Intermediate' $user_out";
            foreach ($db_I->query($sql_search) as $row) {
                $soma_r_m++;
            }
            $echo_sankey[] = array($value, 'Intermediate', $soma_r_m);


            $soma_r_h = 0;
            $sql_search = "SELECT * FROM `cancer` WHERE $test_coluna $hist_search $test_busca_value AND `r_estr` LIKE 'High' $user_out";
            foreach ($db_I->query($sql_search) as $row) {
                $soma_r_h++;
            }
            $echo_sankey[] = array($value, 'High', $soma_r_h);
        }
        // echo $sql_search;
// print_array($array_category);
// $data_arrays = array(
//     '2017-03-30 00:00:00' => 1662519600,
//     '2017-11-13 00:00:00' => 1683687600,
//     '2017-12-22 00:00:00' => 1686279600,
//     '2017-02-21 00:00:00' => 1660100400,
//     '2018-08-12 00:00:00' => 1707361200,
//     '2019-01-18 00:00:00' => 1720666800,
//     '2016-04-15 00:00:00' => 1633575600,
//     '2016-06-20 00:00:00' => 1638846000,
//     '2018-05-27 00:00:00' => 1699412400,
//     '2017-02-09 00:00:00' => 1660100400,
//     '2019-10-18 00:00:00' => 1744254000,
//     '2018-04-20 00:00:00' => 1696820400
// );
// foreach ($data_arrays as $key => $value) {
//     $db_I->query("UPDATE `cancer` SET `death_date` = $value WHERE `death_date` LIKE '$key'");
// }
    ?>
</head>
<body>
    <?php
        if (isset($_SESSION['user']) && $_SESSION['user'] != '') {
    ?>
    <div class="card border">
        <div class="card-body">
            <?php
                $pag = 'home';
                include "w_links.php";
            ?>
            <h5 class="card-title" align='center' >Search</h5>
            <div class="row">
                <div class="col-sm-12"><br>
                    <form role="form" method="post" action="dashboard.php">
                        <div class="form-group row">
                            <div class="col-sm-4">
                                <label class="col-sm-8 col-form-label">Display data for:</label>
                                <select class="form-control" name="coluna_test" >
                                    <option value="<?php echo $coluna_test; ?>" ><?php echo $nomes[$coluna_test]; ?></option>
                                    <?php
                                        sql_colunas_array('nome_colunas', 'cancer', $db_I);
                                        foreach ($nome_colunas as $key => $value) {
                                            if ($value != 'id' && $value != 'user' && $value != 'date' && $value != 'reg' && $value != $coluna_test) {
                                                echo "<option value='".$value."'>".$nomes[$value]."</option>";
                                            }
                                        }
                                    ?>
                                </select>
                            </div>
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
                    <!-- <form role="form" method="post" action="lista.php"> -->
                        <!-- <div class="form-group row"> -->
                            <!-- <div class="col-sm-4"><br> -->
                                <!-- <input type="hidden" value="<?php echo $busca_sql_search; ?>" name="filters" > -->
                                <!-- <input type="submit" value="Filtrar" name="submit" class="btn btn-primary"/> -->
                            <!-- </div> -->
                        <!-- </div> -->
                    <!-- </form> -->
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <hr>
                    <h5 class="card-title" align='center' ><?php echo $echo_busca_value; ?></h5>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-4">
                    <div id="total" align='center' ></div>
                </div>
                <div class="col-sm-4">
                    <div id="exposed" align='center' ></div>
                </div>
                <div class="col-sm-4">
                    <div id="unexposed" align='center' ></div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-4">
                    <div id="low" align='center' ></div>
                </div>
                <div class="col-sm-4">
                    <div id="medium" align='center' ></div>
                </div>
                <div class="col-sm-4">
                    <div id="high" align='center' ></div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <div id="container_freq" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
                </div>
                <div class="col-sm-1">
                </div>
                <div class="col-sm-4">
                    <br><br>
                    <h5 class="card-title" align='center' >Number of select patients</h5>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th scope="col">Condiction</th>
                                <th scope="col">#</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">Total</th>
                                <td><?php echo array_sum($array_data_t); ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Pesticid exposed</th>
                                <td><?php echo array_sum($array_data_e); ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Pesticid unexposed</th>
                                <td><?php echo array_sum($array_data_u); ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Low risk</th>
                                <td><?php echo array_sum($array_data_low); ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Intermediate risk</th>
                                <td><?php echo array_sum($array_data_medium); ?></td>
                            </tr>
                            <tr>
                                <th scope="row">High risk</th>
                                <td><?php echo array_sum($array_data_high); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-sm-1">
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div id="container_sankey" ></div>
                    <script src="../framework/Highcharts/code/modules/sankey.js"></script>
                </div>
            </div>
            <?php
                // print_array($array_category);
            ?>
            <script type="text/javascript" >
                var coluna_test = "<?php echo $nomes[$coluna_test]; ?>"; //texto
                var y_max = "<?php echo $y_max; ?>"; //number
                var array_category = new Array();
                var array_data_t = new Array();
                var array_data_e = new Array();
                var array_data_u = new Array();
                var array_data_low = new Array();
                var array_data_medium = new Array();
                var array_data_high = new Array();
                var echo_sankey = new Array();
                var echo_sankey1 = new Array();
                var coluna_test_sankey = "<?php echo $echo_busca_value ."<br>". $nomes[$coluna_test]; ?>"; //texto
                <?php
                    foreach ($array_category as $key=>$value){
                        if($value != 'na'){
                            print "array_category.push(\"$value\");";
                            print "array_data_t.push($array_data_t[$key]);";
                            print "array_data_e.push($array_data_e[$key]);";
                            print "array_data_u.push($array_data_u[$key]);";
                            print "array_data_low.push($array_data_low[$key]);";
                            print "array_data_medium.push($array_data_medium[$key]);";
                            print "array_data_high.push($array_data_high[$key]);";
                        }
                    }
                    foreach ($echo_sankey as $key=>$value){
                        print "echo_sankey1 = [];";
                        print "echo_sankey1.push(\"$value[0]\");";
                        print "echo_sankey1.push(\"$value[1]\");";
                        print "echo_sankey1.push($value[2]);";
                        print "echo_sankey.push(echo_sankey1);";
                    }
                ?>
// -+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+
                var chart_t = Highcharts.chart('total', {

                    title: {
                        text: coluna_test
                    },

                    subtitle: {
                        text: 'Total data'
                    },

                    xAxis: {
                        categories: array_category
                    },

                    yAxis: {
                        max: y_max
                    },

                    series: [{
                        type: 'column',
                        colorByPoint: true,
                        data: array_data_t,
                        showInLegend: false
                    }]

                });
// -+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+
                var chart_e = Highcharts.chart('exposed', {

                    title: {
                        text: coluna_test
                    },

                    subtitle: {
                        text: 'Pesticide Exposed'
                    },
                    
                    xAxis: {
                        categories: array_category
                    },

                    yAxis: {
                        max: y_max
                    },

                    series: [{
                        type: 'column',
                        colorByPoint: true,
                        data: array_data_e,
                        showInLegend: false
                    }]

                });
// -+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+
                var chart_u = Highcharts.chart('unexposed', {

                    title: {
                        text: coluna_test
                    },

                    subtitle: {
                        text: 'Pesticide Unexposed'
                    },

                    xAxis: {
                        categories: array_category
                    },

                    yAxis: {
                        max: y_max
                    },

                    series: [{
                        type: 'column',
                        colorByPoint: true,
                        data: array_data_u,
                        showInLegend: false
                    }]

                });

// -+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+
                var chart_u = Highcharts.chart('low', {

                    title: {
                        text: coluna_test
                    },

                    subtitle: {
                        text: 'Risk Stratification - Low'
                    },

                    xAxis: {
                        categories: array_category
                    },

                    yAxis: {
                        max: y_max
                    },

                    series: [{
                        type: 'column',
                        colorByPoint: true,
                        data: array_data_low,
                        showInLegend: false
                    }]

                });

// -+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+
                var chart_u = Highcharts.chart('medium', {

                    title: {
                        text: coluna_test
                    },

                    subtitle: {
                        text: 'Risk Stratification - Intermediate'
                    },

                    xAxis: {
                        categories: array_category
                    },

                    yAxis: {
                        max: y_max
                    },

                    series: [{
                        type: 'column',
                        colorByPoint: true,
                        data: array_data_medium,
                        showInLegend: false
                    }]

                });

// -+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+
                var chart_u = Highcharts.chart('high', {

                    title: {
                        text: coluna_test
                    },

                    subtitle: {
                        text: 'Risk Stratification - High'
                    },

                    xAxis: {
                        categories: array_category
                    },

                    yAxis: {
                        max: y_max
                    },

                    series: [{
                        type: 'column',
                        colorByPoint: true,
                        data: array_data_high,
                        showInLegend: false
                    }]

                });

// -+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+
                Highcharts.chart('container_freq', {

                    chart: {
                        type: 'column'
                    },

                    title: {
                        text: coluna_test
                    },

                    xAxis: {
                        categories: array_category
                    },

                    yAxis: {
                        allowDecimals: false,
                        min: 0,
                        max: y_max,
                        title: {
                            text: 'Value'
                        }
                    },

                    tooltip: {
                        formatter: function () {
                            return '<b>' + this.x + '</b><br/>' +
                                this.series.name + ': ' + this.y + '<br/>' +
                                'Total: ' + this.point.stackTotal;
                        }
                    },

                    plotOptions: {
                        column: {
                            stacking: 'normal'
                        }
                    },

                    series: [{
                        name: 'Total',
                        data: array_data_t,
                        stack: 'total'
                    }, {
                        name: 'Exposed',
                        data: array_data_e,
                        stack: 'exp'
                    }, {
                        name: 'Unexposed',
                        data: array_data_u,
                        stack: 'exp'
                    }, {
                        name: 'Low risk',
                        data: array_data_low,
                        stack: 'risk'
                    }, {
                        name: 'Intermediate risk',
                        data: array_data_medium,
                        stack: 'risk'
                    }, {
                        name: 'High risk',
                        data: array_data_high,
                        stack: 'risk'
                    }]
                });

// -+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+
                Highcharts.chart('container_sankey', {

                    title: {
                        text: coluna_test_sankey
                    },

                    series: [{
                        keys: ['from', 'to', 'weight'],
                        data: echo_sankey,
                        type: 'sankey',
                        name: 'Sankey demo series'
                    }]

                });
            </script>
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

<!-- SELECT * FROM `cancer` WHERE `user` NOT LIKE '-' AND 'pest' LIKE 'Yes' AND 'r_estr' LIKE '' -->