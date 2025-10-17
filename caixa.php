<?php

class Contabb
{

    //ATRIBUTOS
public $titular;
public $saldo;

public function __construct($titular, $saldodaconta)
{
    $this->titular = $titular;
    $this->saldo = $saldodaconta;
}

public function sacar($valor)
{
    if ($valor <= 0){
        echo "Valor de saque inválido!<br>";
    } elseif ($valor > $this->saldo) {
        echo "Saque não permitido. Saldo insuficiente!<br>";
    } else {
        $this->saldo -= $valor;
        echo "Saque de R$ " , number_format($valor, 2, ',','.') . " realizado com sucesso.<br>";
    }
}

public function extrato()
{
    echo "Titular: " . $this->titular . "<br>";
    echo "Saldo atual: R$ " . number_format($this->saldo, 2, ',','.') . "<br>";
}

public function Depositar($valor) {
    $this->saldodaconta += $valor;
    echo "Titular: " . $this->titular . "<br> Saldo atual R$" . $this->saldo;
    echo"<br>";
}
}

$conta = new Contabb ("Jonh", 1800.00);

$conta->extrato();
$conta->sacar(800);
$conta->extrato();

?>