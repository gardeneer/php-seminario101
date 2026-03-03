<?php
$example = array();
var_dump($example);
$example[] = "doe";
$example["john"] = 1;
$example[] = "Jane";
var_dump($example);
$example["0"] = "Text";
var_dump($example);
echo count($example) . "\n";
unset($example["john"]);
var_dump($example);
