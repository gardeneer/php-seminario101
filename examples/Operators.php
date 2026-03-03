<?php
$a = $b = $c = $d = 3;
$r = --$a * $b-- * ++$c * $d++;
printf("r = %d\n", $r);
?>