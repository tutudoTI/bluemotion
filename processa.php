<?php

$cliente = $_POST['cliente'];
$qtd = $_POST['quantidade'];
$total = $_POST['total'];

echo "<h1>BlueMotion Sports</h1>";
echo "<h2>Pedido realizado com sucesso!</h2>";
echo "Cliente: $cliente <br>";
echo "Quantidade: $qtd <br>";
echo "Total: R$ $total";

?>