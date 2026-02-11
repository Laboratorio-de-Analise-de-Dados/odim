<?php
    $pag_test = array('dashboard','user','index','novo','lista');
    foreach ($pag_test as $key => $value) {
        if ($pag == $value) {
            $$value = 'active';
        }else{
            $$value = '';
        }
    }
?>
<div class="row">
    <div class="col-sm-1 bg-light">
        <div align='center' >
            <img src="imagens/Logo/odim Quadrado.png" width="50px">
        </div>
    </div>
    <div class="col-sm-9">
        <nav class="navbar navbar-expand-lg navbar-light bg-light rounded">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar" aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbar">
                <ul class="navbar-nav mr-auto" >
                    <li class="nav-item <?php echo $index; ?>" >
                        <a href="index.php" class="nav-link">Logout</a>
                    </li>
                    <li class="nav-item  <?php echo $dashboard; ?>" >
                        <a href="dashboard.php" class="nav-link" >Dashboard</a>
                    </li>
                    <li class="nav-item <?php echo $lista; ?>" >
                        <a href="lista.php" class="nav-link">Cadastrados</a>
                    </li>
                    <li class="nav-item <?php echo $novo; ?>" >
                        <a href="novo.php" class="nav-link">Novo Cadastro</a>
                    </li>
                    <li class="nav-item <?php echo $user; ?>" >
                        <a href="user.php" class="nav-link">Usuários</a>
                    </li>
                    <li class="nav-item active" >
                        <a href='https://forms.gle/npQFrRGrirnfW1xo6' class="nav-link" target='_blank' ><b><i>Avalie o ODIM</i></b></a>
                    </li>
                    <!-- <li class="nav-item" > -->
                        <!-- <a href='https://datalab.in.net/cancer/w_test.php' class="nav-link" ><b><i>Teste</i></b></a> -->
                    <!-- </li> -->
                </ul>
            </div>
        </nav>
    </div>
    <div class="col-sm-2 bg-light">
        <?php
            echo date('d', time()).'/'.date('m', time()).'/'.date('Y', time()).'<br>';
            echo 'User: '.$_SESSION['nome'];
        ?>
    </div>
</div><br>