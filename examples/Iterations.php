<?php
$result = 0;
for ($i = 1; $i <= 100; $i++) {
	$result += $i;
}
echo "El resultado es {$result}\n";
$i = 1;
$result = 0;
while ($i <= 100)
{
	$result += $i++;
}
echo "El resultado es {$result}\n";
$i = 0;
$result = 0;
do {
	$result +=  ++$i;
} while ($i < 100);
echo "El resultado es {$result}\n";

?>