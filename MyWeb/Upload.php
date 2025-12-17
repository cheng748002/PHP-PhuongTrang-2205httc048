<?php
	//Upload.php
	$target_dir = "Upload/"; //đường dẫn đến thư mục Upload
	$target_file = basename($_FILES["fileUpload"]["name"]);
	//$checkUploadFile = 0;
	$file_ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
	$allow_file_type = ["jpg","pdf","doc","txt","xlsx"];
	$file_name = $target_dir.$target_file;
	if (in_array($file_ext,$allow_file_type))
	{
		if (file_exists($file_name))
		{
			echo "File đã tồn tại. <br>";
		}
		else
		{
		move_uploaded_file($_FILES["fileUpload"]["tmp_name"],$file_name);
		echo "Upload file thành công.<br>";
		}
		//echo "Chỉ các loại tập tin jpg, pdf, doc, txt được phép.";
		//exit;
	}
	else
	{
		echo "Upload file không thành công do không được phép.<br>";
	}
	echo "<a href = 'indexUpload.php'>Back</a>";


	/*$full_name = $filename.$file_ext;
	$target_file = $target_dir.
	if()
		echo "Upload file thành công.";
	else
		echo "Upload file không thành công.";
	}
	echo "<br><a href='/MyWeb/index.php'>Back</a>";
	*/

?>