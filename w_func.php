<?php
	function print_array($a){
		/*
			Function to print arrays in a table format, the first cell being the key and the second being the value.
			
			========== Parameters ==========
			$a => array to be printed.
		*/
		echo "<table border='1' >";
		foreach($a as $k=>$v){
			echo "
					<tr>
						<td>
							".$k."
						</td>
						<td>
							".$v."
						</td>
					</tr>
				";
		}
		echo "</table>";
	}
	function sql_tabelas_array($name_tabel, $db){
		/*
			Checks which tables are in a database. Return a array with the name of tables with random keys.
			
			========== Parameters ==========
			$name_tabel => Table name to return
			$db => Connection parameters using PDO.
		*/
		$n_t = array();
		foreach($db->query("SHOW TABLES") as $row){
			$n_t[] = $row[0];
		}
		global $$name_tabel;
		$$name_tabel = array();
		foreach($n_t as $k=>$v){
			$$name_tabel[] = $v;
		}
		return $$name_tabel;
    }
	function sql_colunas_type_array($name_colunas, $v, $db){
		/*
			Checks which columns are in a database. Return a array with the columns names and types of columns.
			
			========== Parameters ==========
			$name_colunas => Array to return with the columns names.
			$v => Table name to be checked
			$db => Connection parameters using PDO.
		*/
		global $$name_colunas;
		foreach($db->query("SHOW COLUMNS FROM `$v`") as $row){
			foreach($row as $kk=>$vv){
				if($kk == 'Type'){
					$$name_colunas[] = $vv;
				}
			}
		}
		return $$name_colunas;
	}
	function sql_colunas_array($name_colunas, $v, $db){
		/*
			Checks which columns are in a database. Return a array with the columns names with random keys.
			
			========== Parameters ==========
			$name_colunas => Array to return with the columns names.
			$v => Table name to be checked
			$db => Connection parameters using PDO.
		*/
		$n_c = array();
		foreach($db->query("SHOW COLUMNS FROM `$v`") as $row){
			foreach($row as $kk=>$vv){
				if($kk == 'Field'){
					$n_c[] = $vv;
				}
			}
		}
		$n_c = array_unique($n_c);
		global $$name_colunas;
		$$name_colunas = array();
		foreach($n_c as $k=>$v){
			$$name_colunas[] = $v;
		}
		return $$name_colunas;
	}
	function sql_colunas_print($tab, $db){
		/*
			Checks which columns are in a database. The return is a print of all columns of the table. Return keys are random.
			
			========== Parameters ==========
			$tab => Table name to be checked
			$db => Connection parameters using PDO.
		*/
		$v = $tab;
		echo 'Tabela - '.$v.'<br>';
		$colunas = array();
		foreach($db->query("SHOW COLUMNS FROM `$v`") as $row){
			foreach($row as $kk=>$vv){
				if($kk == 'Field'){
					$colunas[] = $vv;
				}
			}
		}
		$colunas = array_unique($colunas);
		foreach($colunas as $k=>$v){
			$colunas_p[] = $v;
		}
		print_array($colunas_p);
	}
	function sql_tabelas_print($db){
		/*
			Checks which tables are in a database. The return is a print of all columns of each of the tables. Return keys are random.
			
			========== Parameters ==========
			$db => Connection parameters using PDO.
		*/
		$tabelas = array();
		foreach($db->query("SHOW TABLES") as $row){
			$tabelas[] = $row[0];
		}
		foreach($tabelas as $k=>$v){
			echo 'Tabela - '.$v.'<br>';
			$colunas = array();
			foreach($db->query("SHOW COLUMNS FROM `$v`") as $row){
				foreach($row as $kk=>$vv){
					if($kk == 'Field'){
						$colunas[] = $vv;
					}
				}
			}
			$colunas = array_unique($colunas);
			$colunas_p = array();
			foreach($colunas as $k=>$v){
				$colunas_p[] = $v;
			}
			print_array($colunas_p);
		}
	}
	function column_values($a_cat, $table, $i, $db){
		/*
			Checks values in a columns from database. Return a array with the unique values.
			
			========== Parameters ==========
			$a_cat => Array to return with the columns values.
			$table => Table to by analysed.
			$i => Colunm name.
			$db => Connection parameters using PDO.
		*/
		$n_c = array();
		foreach($db->query("SHOW COLUMNS FROM `$table`") as $row){
			foreach($row as $kk=>$vv){
				if($kk == 'Field'){
					$n_c[] = $vv;
				}
			}
		}
		$n_c = array_unique($n_c);
		$conta = 0;
		foreach ($n_c as $key => $value) {
			if ($value == $i) {
				$i_colunm = $conta;
			}
			$conta++;
		}
		global $$a_cat;
		$$a_cat = array();
        $stmt = $db->prepare("SELECT * FROM `".$table."` WHERE `user` NOT LIKE '-' ORDER BY `".$table."`.`$i` ASC");
        $stmt->execute();
        $array_mst = $stmt->fetchAll(PDO::FETCH_COLUMN, $i_colunm);
        $array_mst = array_unique($array_mst);

        $conta = 0;
        foreach ($array_mst as $key => $value) {
            $$a_cat[$conta] = $value;
            $conta++;
		}
		return $$a_cat;
		
	}
	function server(){
		/*
			Function to print all Server characteristics.
		*/
		$indicesServer = array(
						'PHP_SELF',
						'argv',
						'argc',
						'GATEWAY_INTERFACE',
						'SERVER_ADDR',
						'SERVER_NAME',
						'SERVER_SOFTWARE',
						'SERVER_PROTOCOL',
						'REQUEST_METHOD',
						'REQUEST_TIME',
						'REQUEST_TIME_FLOAT',
						'QUERY_STRING',
						'DOCUMENT_ROOT',
						'HTTP_ACCEPT',
						'HTTP_ACCEPT_CHARSET',
						'HTTP_ACCEPT_ENCODING',
						'HTTP_ACCEPT_LANGUAGE',
						'HTTP_CONNECTION',
						'HTTP_HOST',
						'HTTP_REFERER',
						'HTTP_USER_AGENT',
						'HTTPS',
						'REMOTE_ADDR',
						'REMOTE_HOST',
						'REMOTE_PORT',
						'REMOTE_USER',
						'REDIRECT_REMOTE_USER',
						'SCRIPT_FILENAME',
						'SERVER_ADMIN',
						'SERVER_PORT',
						'SERVER_SIGNATURE',
						'PATH_TRANSLATED',
						'SCRIPT_NAME',
						'REQUEST_URI',
						'PHP_AUTH_DIGEST',
						'PHP_AUTH_USER',
						'PHP_AUTH_PW',
						'AUTH_TYPE',
						'PATH_INFO',
						'ORIG_PATH_INFO'
				) ;
		echo '<table border="1" cellpadding="2" >' ;
		foreach ($indicesServer as $arg) {
			if (isset($_SERVER[$arg])) {
				echo '<tr><td>'.$arg.'</td><td>' . $_SERVER[$arg] . '</td></tr>' ;
			}
			else {
				echo '<tr><td>'.$arg.'</td><td>-</td></tr>' ;
			}
		}
		echo '</table>' ;
	}
?>