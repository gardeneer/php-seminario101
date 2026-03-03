<?php
define("AUTHOR", "John Doe");
const AUTHOR2 = "Jane Doe";
class TestClass
{
	const TESTCONS = "Test";
}
printf("%s - %s - %s - %s\n", PHP_VERSION, AUTHOR, AUTHOR2, TestClass::TESTCONS);
?>