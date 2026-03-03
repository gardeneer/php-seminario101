<?php
class BaseClass {
	const MY_CONSTANT = 1;
	function __construct() {
		print "Base Constructor\n";
	}
}
class SubClass extends BaseClass {
	function __construct() {
		parent::__construct();
		print "In SubClass Construct\n";
	}
	function subMethod() {
		print "In SubClass Method\n";
	}
	
}
class OtherSubClass extends BaseClass {}

$obj = new baseClass();
$obj = new SubClass();
$obj->subMethod();
$obj = new OtherSubClass();