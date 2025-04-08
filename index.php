<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Gegevens ophalen uit het formulier
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // E-mail instellen
    $to = "aslansemih005@gmail.com";  // Het e-mailadres waar je de berichten wilt ontvangen
    $headers = "From: " . $email . "\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // De inhoud van de e-mail
    $email_content = "Naam: " . $full_name . "\n";
    $email_content .= "E-mail: " . $email . "\n";
    $email_content .= "Telefoonnummer: " . $phone . "\n";
    $email_content .= "Onderwerp: " . $subject . "\n\n";
    $email_content .= "Bericht:\n" . $message;

    // E-mail versturen
    if (mail($to, $subject, $email_content, $headers)) {
        echo "Het bericht is succesvol verstuurd!";
    } else {
        echo "Er is een fout opgetreden bij het versturen van het bericht.";
    }
}
?>
