<?php
require "controllers/contaController.php";

$controller = new ContaController();

//isset verifica se $_POST ["ação"] esta definida
//pois quando acessamos o projeto, ele indica indefinido
if (isset($_POST["acao"])) {
    $data = $controller->processar();
    require "views/resultado.php";
} else {
    require "views/form.php";
}

?>