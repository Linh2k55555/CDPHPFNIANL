<?php
function sendEmail($to, $subject, $body)
{
    // Replace with PHPMailer in production. Stub logs for now.
    error_log("Sending email to $to: $subject - $body");
    return true;
}
?>
