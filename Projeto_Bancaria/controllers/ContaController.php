<?php

require "models/ContaBAncaria.php";

class ContaController {

    public function processar (){
        $conta = new ContaBancaria ();

        $valor =$_POST["valor"];
        $acao = $_POST["acao"];

        if ($acao == "depositar"){
            $mensagem = $conta->depositar($valor);
        }

        if ($acao == "sacar"){
            $mensagem = $conta->sacar($valor);

        }
        return [
            "saldo"=>$conta->getSaldo(),
            "mensagem" =>$mensagem
        ];
    }
}
?>