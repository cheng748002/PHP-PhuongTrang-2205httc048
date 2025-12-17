<?php
	$file = fopen('data.txt','rw');
	$txt = "This is the forth line\n";
	fwrite ($file, $txt);
	
	while (!feof($file)){
	echo fgets($file);
	echo '<br>';

	}

	fclose($file);


?>