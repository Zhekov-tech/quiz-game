<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $message) {
        $to = "info@jouwwebsite.nl";
        $subject = "Nieuw bericht van $name";
        $headers = "From: $email\r\nReply-To: $email";
        mail($to, $subject, $message, $headers);

        header("Location: blog.php?contact_success=1");
        exit;
    } else {
        header("Location: blog.php?contact_error=1");
        exit;
    }
} else {
    header("Location: blog.php");
    exit;
}
?>
