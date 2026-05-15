<?php
require "controllers/ContaController.php";

$controller = new ContaController ();

if (isset ($_POST["acao"])){
    $data =$controller->processar ();
    require "views/resultado.php";

}else {
    require "views/form.php";

}

?>