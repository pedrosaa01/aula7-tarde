<?php
include "includes/util.php";
$nome = htmlspecialchars (trim($_POST['nome']));

if (!$nome){
    echo "nome inválido";
    exit;
}

echo "Nome processado com sucesso: ". $nome;
echo "nome tratado: ". $name;