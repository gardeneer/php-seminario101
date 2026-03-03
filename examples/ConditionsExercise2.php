<?php
if ($argc <= 1)
{
	exit("Parameter missing");
}
$value = (is_numeric($argv[1])) ? (int)$argv[1] : -1;
$result = FALSE;
if (($value % 4) == 0)
{
	if (($value % 100) == 0)
	{
		if (($value % 400) == 0)
		{
			$result = TRUE;
		}
	}
	else
	{
		$result = TRUE;
	}
}		
printf("%d %ses bisiesto", $value, $result ? "" : "no ");
?>