<?php
 
$token = 'YOUR_BOT_TOKEN';  
$chat_id = 'YOUR_CHAT_ID'; 

 
$email = trim($_POST['email']);
$text = trim($_POST['text']);

 
$message = "📩 New message from the website:\n\n";
$message .= "✉️ Email: $email\n";
$message .= "📝 Message: $text";

 
$sendToTelegram = fopen("https://api.telegram.org/bot$token/sendMessage?chat_id=$chat_id&text=" . urlencode($message),"r");

 
if ($sendToTelegram) {
  header("Location: /success/");  
} else {
  echo "Error sending the message";
}
?>
