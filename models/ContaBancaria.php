<?php

class contaBancaria {
    private $saldo = 0;

    public function __construct() {
        $this->saldo = 0;
    }

    public function depositar($valor) {
        $this->saldo = $this->saldo + $valor;
        return "Deposito realizado com sucesso!";
    
    }

    public function sacar($valor) {
        $this->saldo = $this->saldo - $valor;
        return "Saque realizado com sucesso!";
    }

    public function getSaldo() {
        return $this->saldo;
    }
}

?>