<?php
if ($argc <= 1)
{
	exit("Parameter missing");
}
$value = (is_numeric($argv[1])) ? (int)$argv[1] : -1;
if (($value <= 0) || ($value > 10))
{
	exit("Number not between 1 and 10\n");
}
for ($i = 1; $i <= $value; $i++)
{
	for ($j = 1; $j <= $value; $j++)
	{
		echo "*";
	}
	echo "\n";
}