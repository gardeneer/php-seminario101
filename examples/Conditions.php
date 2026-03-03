<?php
$a = 1;
if ($a > 2) {
echo "Mayor que 2\n";
}
else
{
echo "Menor o igual a 2\n";
}
echo ($a > 2) ? "Mayor que 2\n" : "Menor que 2\n";
$b = "Resultado: ";
switch($a)
{
case 2:
	$b .= "Es 2";
	break;
case 3:
	$b .= "Es 3";
	break;
default:
	$b .= "Valor no reconocido";
	break;
}
echo "{$b}";
?>