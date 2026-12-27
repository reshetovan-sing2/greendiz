<?php
    $email_to =   'reshetovan@gmail.com';  
    $email    =   $_POST['email2'];
    $subject  =   'Pay.cards, форма "Get SDK"';
    $name     =   $_POST['comp_name2'];  
    $cont_pers    =   $_POST['cont_pers2'];
	$url    =   $_POST['url2'];
    $cont_mobile    =   $_POST['cont_mobile2'];
    $msg      =   $_POST['comment2'];
	$message  =  'Сообщение с pay.cards, форма "Get SDK"';
	$message  .=  "\nНазвание компании: $name";
	$message  .=  "\nСайт компании: $url";
	$message  .=  "\nКонтактное лицо: $cont_pers";	
	$message  .=  "\nEmail: $email";
	$message  .=  "\nКонтактный телефон: $cont_mobile";
	$message  .=  "\nСообщение: $msg";
 
    $headers  = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
 
    if(mail($email_to, $subject, $message, $headers)){
        echo 'sent';
    }else{
        echo 'failed';
    }
?>