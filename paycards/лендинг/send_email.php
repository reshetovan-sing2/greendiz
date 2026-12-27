<?php
    $email_to =   'reshetovan@gmail.com';  
    $email    =   $_POST['email'];
    $subject  =   'Pay.cards, форма "For acquirers"';
    $name     =   $_POST['comp_name'];  
    $cont_pers    =   $_POST['cont_pers'];
	$url    =   $_POST['url'];
    $cont_mobile    =   $_POST['cont_mobile'];
    $msg      =   $_POST['comment'];
	$message  =  'Сообщение с pay.cards, форма "For acquirers"';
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