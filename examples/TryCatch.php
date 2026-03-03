<?php
try {
throw new Exception("Hello");
}
catch (Exception $e)
{
	printf("Exception received: %s\n", $e->getMessage());
}
finally
{
	echo "This block is always executed\n";
}
