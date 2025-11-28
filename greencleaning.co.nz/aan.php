<?php

$botToken = "YOUR_BOT_TOKEN";
$chatId   = "YOUR_CHAT_ID";



function safe($x){
    return htmlspecialchars(trim($x));
}

$name        = safe($_POST['name'] ?? '');
$email       = safe($_POST['email'] ?? '');
$phone       = safe($_POST['phone'] ?? '');
$address     = safe($_POST['address'] ?? '');
$commercial  = safe($_POST['commercial'] ?? '');
$typeservice = safe($_POST['typeservice'] ?? '');
$text        = safe($_POST['text'] ?? '');
$duedate     = safe($_POST['duedate'] ?? '');

$services = "";
if(!empty($_POST['whatservices'])){
    $services = implode(", ", $_POST['whatservices']);
}



$message = "
🧹 *New Form Submission*  
━━━━━━━━━━━━━━
👤 *Name:* $name
📧 *Email:* $email
📞 *Phone:* $phone
🏠 *Address:* $address

🏢 *Commercial / Domestic:* $commercial
🔄 *One-off or Regular:* $typeservice
🧰 *Services Needed:* $services

📝 *Details:* $text
📅 *Due Date:* $duedate
━━━━━━━━━━━━━━
";

$send = "https://api.telegram.org/bot$botToken/sendMessage";

$response = file_get_contents($send . "?chat_id=" . $chatId . "&parse_mode=Markdown&text=" . urlencode($message));


header("Location: index.html");
exit;
?>
