<?php
    include "w_tag.php";
    include "w_func.php";
    sql_colunas_array('login', 'login', $db_I);
    $sql_test = "SELECT * FROM `login` WHERE `id` LIKE 5";
    foreach ($db_I->query($sql_test) as $row) {
        foreach ($login as $key => $value) {
            if ($value == 'pass') {
                $_SESSION[$value] = 'sim';
            }else{
                $_SESSION[$value] = $row[$value];
            }
        }
    }
    foreach ($login as $key => $value) {
        echo $_SESSION[$value]."<br>";
    }
    header('Location: dashboard.php');
?>