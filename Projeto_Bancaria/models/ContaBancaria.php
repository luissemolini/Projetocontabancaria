<?php
class ContaBancaria {
    private $saldo;

    public function __construct () {
        $this->saldo= 0;
    }

    public function depositar ($valor) {
        $this-> saldo = $this->saldo+$valor;
        return "Depositou";
    }

    public function sacar ($valor){
        $this-> saldo = $this->saldo-$valor;
        return "Sacou!";
    }

    public function getSaldo (){
        return $this->saldo;
    }
}

?>