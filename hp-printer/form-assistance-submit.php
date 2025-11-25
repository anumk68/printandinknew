<?php


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require './PHPMailer/src/Exception.php';
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';

$fullName = $_POST['fullName']; 
$phoneNumber = $_POST['phoneNumber'];
$model_num = '';
$model_type = '';

if (isset($_POST['model_num']) && !empty($_POST['model_num'])) {
    $model_num = $_POST['model_num']; 
}
if (isset($_POST['model_type']) && !empty($_POST['model_type'])) {
    $model_type = $_POST['model_type']; 
}

$subject = 'New Inquiry';
$ticketNumber = rand(10000,100000);

// Prepare the HTML message
$message = "
    <html>
    <head>
        <title>New Inquiry Details</title>
        <style>
            body {
                font-family: Arial, sans-serif;
            }
            ul {
                list-style-type: none;
                padding: 0;
            }
            li {
                margin: 5px 0;
                padding: 5px;
                background-color: #f9f9f9;
            }
        </style>
    </head>
    <body>
        <h2>New Inquiry Details</h2>
        <ul>
            <li><strong>Name:</strong> " . htmlspecialchars($fullName) . "</li>
            <li><strong>Phone:</strong> " . htmlspecialchars($phoneNumber) . "</li>
            <li><strong>Model Number:</strong> " . htmlspecialchars($model_num) . "</li>
            <li><strong>Model Type:</strong> " . htmlspecialchars($model_type) . "</li>
        </ul>
    </body>
    </html>
";

$mail = new PHPMailer(true); 

try {
    //Server settings
    $mail->SMTPDebug = 0;                                     
    $mail->isSMTP();                                            
    $mail->Host       = 'smtp.gmail.com';                      
    $mail->SMTPAuth   = true;   
    $mail->Username   = 'Kaurjasvir610@gmail.com'; 
    //$mail->Username   = 'chaddasingh29@gmail.com'; 
    // $mail->Username   = 'contact@checkmyprinter.info';
    $mail->Password   = 'xxxnlpypsgddmfxl';
    //$mail->Password   = 'aeuqnazdujxvomvv';
    // $mail->Password   = 'sjmslkuutnhftsma';                 
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;        
    $mail->Port       = 465;                                    

    //Recipients
    $mail->setFrom('Kaurjasvir610@gmail.com');
    $mail->addAddress('Kaurjasvir610@gmail.com');
    //$mail->addCC('chaddasingh29@gmail.com');
    //$mail->addBCC('Kaurjasvir610@gmail.com');
    
    // Content
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $message;
    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    if ($mail->send()) {
        header('Content-Type: application/json');
        echo json_encode(array('status' => 'success', 'ticketNumber' => $ticketNumber));
    }
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(array('status' => 'error', 'message' => 'Email sending failed.'));
}



?>
