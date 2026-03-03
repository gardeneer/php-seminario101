<?php
if ($argc <= 1)
{
	exit("Parameter missing");
}
$value = (is_numeric($argv[1])) ? (int)$argv[1] : -1;
$result = "";
switch ($value)
{
	case 0:
	case 1:
	case 2:
	case 3:
	case 4:
		$result = "Suspenso";
		break;
	case 5:
	case 6:
		$result = "Bien";
		break;
	case 7:
	case 8:
		$result = "Notable";
		break;
	case 9:
		$result = "Sobresaliente";
		break;
	case 10:
		$result = "Matrícula de Honor";
		break;
	default:
		$result = "Nota fuera de rango";
		break;
}
printf("Un %d es %s", $value, $result);
?>