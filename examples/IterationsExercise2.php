<?php
if ($argc <= 1)
{
	exit("Parameter missing");
}
$value = (is_numeric($argv[1])) ? (int)$argv[1] : -1;
if (($value < 0) || ($value > 50))
{
	exit("Number not between 0 and 50\n");
}
$n2 = 0;
$n1 = 1;
$n = $n2;
for ($i = 2; $i <= $value; $i++)
{
	$n = $n1 + $n2;
	$n2 = $n1;
	$n1 = $n;
}
printf("Fibonacci(%d) = %d\n", $value, $n);
?>