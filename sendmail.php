<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = "your-email@example.com"; // <-- change this to YOUR email
    $subject = $_POST["subject"];
    $from = $_POST["email"];
    $name = $_POST["name"];
    $message = "Name: $name\nEmail: $from\n\nMessage:\n" . $_POST["message"];

    $headers = "From: $from";

    if (mail($to, $subject, $message, $headers)) {
        echo "Message sent successfully!";
    } else {
        echo "Message failed to send.";
    }
}
?>
