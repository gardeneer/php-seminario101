<?php
$example = [1, 2, 3, 17];
$result = 0;
foreach ($example as $key => $value) {
	$result += $value;
}
echo $result;
