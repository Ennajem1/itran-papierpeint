<?php
// src/Controllers/InquiryController.php

class InquiryController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function contact() {
        $title            = 'Contactez-nous | Itran Papier Peint';
        $meta_description = 'Contactez l\'équipe Itran Papier Peint. Disponibles via WhatsApp, email ou formulaire.';
        $success          = $_GET['sent'] ?? false;
        $error            = $_GET['error'] ?? false;

        ob_start();
        require BASE_PATH . '/src/Views/pages/contact.php';
        $content = ob_get_clean();
        require BASE_PATH . '/src/Views/layouts/main.php';
    }

    public function send() {
        $name    = strip_tags(trim($_POST['name'] ?? ''));
        $email   = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $phone   = strip_tags(trim($_POST['phone'] ?? ''));
        $subject = strip_tags(trim($_POST['subject'] ?? ''));
        $message = strip_tags(trim($_POST['message'] ?? ''));
        $type    = in_array($_POST['type'] ?? '', ['contact','b2b','pro','sample_request']) ? $_POST['type'] : 'contact';

        if (!$name || !$email || !$message) {
            header('Location: /contact?error=missing');
            exit;
        }

        $this->db->query(
            "INSERT INTO inquiries (type, name, email, phone, subject, message, lang, ip_address)
             VALUES (?,?,?,?,?,?,?,?)",
            [$type, $name, $email, $phone, $subject, $message, Lang::current(), $_SERVER['REMOTE_ADDR'] ?? '']
        );

        // Send notification email to admin
        try {
            $mailer = new Mailer();
            $mailer->sendInquiryNotification([
                'name'    => $name,
                'email'   => $email,
                'phone'   => $phone,
                'subject' => $subject,
                'message' => $message,
                'type'    => $type,
            ]);
        } catch (\Throwable $e) { /* non-blocking */ }

        header('Location: /contact?sent=1');
        exit;
    }
}
