<?php

require_once("modelo/Ingresso.php");
require_once("modelo/IngressoVip.php");

$ingresso1 = new Ingresso();
$ingresso1->setValor(200.00);

$ingresso2 = new IngressoVip();
$ingresso2->setValor(200.00);
$ingresso2->setValoradd(75.00);

echo "O valor total é " . $ingresso1->getValorTotal() . ".\n";
echo "O valor total do Vip é " . $ingresso2->getValorTotal() . ".\n";