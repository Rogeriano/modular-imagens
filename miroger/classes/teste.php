<?php

require 'produto.class.php';

    $p = new Produto();

    $con = $p->conecta();
    if ($con ){
        echo "<h1> conectado </h1>";
    }else{
        echo "<h1> Erro ao Conectar</h1>";
    }

?>