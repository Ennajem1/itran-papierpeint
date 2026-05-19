<?php
// src/Core/Mailer.php — Email via SMTP (no external dependency needed)

class Mailer {

    private string $smtpHost;
    private int    $smtpPort;
    private string $smtpUser;
    private string $smtpPass;
    private string $fromEmail;
    private string $fromName;

    public function __construct() {
        $this->smtpHost  = $_ENV['SMTP_HOST']  ?? 'smtp.mailtrap.io';
        $this->smtpPort  = (int)($_ENV['SMTP_PORT']  ?? 2525);
        $this->smtpUser  = $_ENV['SMTP_USER']  ?? '';
        $this->smtpPass  = $_ENV['SMTP_PASS']  ?? '';
        $this->fromEmail = $_ENV['MAIL_FROM']   ?? 'noreply@itranpapierpeint.com';
        $this->fromName  = $_ENV['MAIL_FROM_NAME'] ?? 'Itran Papier Peint';
    }

    /**
     * Send an email using PHP's mail() with optional SMTP via ini settings,
     * OR just log to file in development mode.
     */
    public function send(string $to, string $subject, string $htmlBody, string $textBody = ''): bool {
        // In development without SMTP credentials, log to file
        if (empty($this->smtpUser) && ($_ENV['APP_ENV'] ?? 'production') === 'development') {
            return $this->logEmail($to, $subject, $htmlBody);
        }

        $headers  = "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "From: {$this->fromName} <{$this->fromEmail}>\r\n";
        $headers .= "Reply-To: {$this->fromEmail}\r\n";
        $headers .= "X-Mailer: ItranPP/1.0\r\n";

        return mail($to, $subject, $htmlBody, $headers);
    }

    /**
     * Send order confirmation to customer
     */
    public function sendOrderConfirmation(array $order, array $items): bool {
        $to      = $order['shipping_email'];
        $name    = $order['shipping_first_name'];
        $subject = "✅ Commande #{$order['order_number']} confirmée — Itran Papier Peint";

        $itemsHtml = '';
        foreach ($items as $item) {
            $itemsHtml .= "
            <tr>
                <td style='padding:10px;border-bottom:1px solid #f0e6d0;'>{$item['name']}</td>
                <td style='padding:10px;border-bottom:1px solid #f0e6d0;text-align:center;'>{$item['quantity']}</td>
                <td style='padding:10px;border-bottom:1px solid #f0e6d0;text-align:right;'>" . number_format($item['total'], 2) . " MAD</td>
            </tr>";
        }

        $paymentLabel = match($order['payment_method'] ?? 'cod') {
            'bank_transfer' => 'Virement bancaire',
            'whatsapp'      => 'Commande WhatsApp',
            default         => 'Paiement à la livraison (COD)',
        };

        $html = $this->wrapHtml("
            <h2 style='color:#1a1209;margin-bottom:8px;'>Merci pour votre commande, {$name} !</h2>
            <p style='color:#6b5a3a;margin-bottom:24px;'>Votre commande a bien été reçue et est en cours de traitement.</p>

            <div style='background:#fdf8f0;border:1px solid #e8d5b0;border-radius:8px;padding:20px;margin-bottom:24px;'>
                <p style='margin:0;'><strong>Numéro de commande :</strong> #{$order['order_number']}</p>
                <p style='margin:8px 0 0;'><strong>Mode de paiement :</strong> {$paymentLabel}</p>
                <p style='margin:8px 0 0;'><strong>Adresse de livraison :</strong> {$order['shipping_address']}, {$order['shipping_city']}</p>
            </div>

            <table width='100%' cellpadding='0' cellspacing='0' style='border-collapse:collapse;margin-bottom:24px;'>
                <thead>
                    <tr style='background:#c9a96e;color:#fff;'>
                        <th style='padding:10px;text-align:left;'>Produit</th>
                        <th style='padding:10px;text-align:center;'>Qté</th>
                        <th style='padding:10px;text-align:right;'>Total</th>
                    </tr>
                </thead>
                <tbody>{$itemsHtml}</tbody>
            </table>

            <div style='text-align:right;background:#fdf8f0;padding:16px;border-radius:8px;'>
                <p style='margin:0;'><strong>Sous-total :</strong> " . number_format($order['subtotal'], 2) . " MAD</p>
                <p style='margin:4px 0;'><strong>Livraison :</strong> " . ($order['shipping_cost'] > 0 ? number_format($order['shipping_cost'], 2) . ' MAD' : 'Gratuite') . "</p>
                <p style='margin:0;font-size:18px;color:#c9a96e;'><strong>Total : " . number_format($order['total'], 2) . " MAD</strong></p>
            </div>

            <p style='margin-top:24px;color:#6b5a3a;'>Nous vous contacterons par téléphone pour confirmer la livraison. 
            Pour toute question, contactez-nous sur <a href='https://wa.me/212' style='color:#c9a96e;'>WhatsApp</a>.</p>
        ", $subject);

        return $this->send($to, $subject, $html);
    }

    /**
     * Send inquiry notification to admin
     */
    public function sendInquiryNotification(array $inquiry): bool {
        $adminEmail = $_ENV['ADMIN_EMAIL'] ?? $_ENV['SMTP_USER'] ?? 'admin@itranpapierpeint.com';
        $subject    = "📩 Nouveau message — {$inquiry['subject']} ({$inquiry['type']})";

        $html = $this->wrapHtml("
            <h2 style='color:#1a1209;'>Nouveau message de contact</h2>
            <table style='width:100%;border-collapse:collapse;'>
                <tr><td style='padding:8px;background:#fdf8f0;width:140px;'><strong>Nom</strong></td><td style='padding:8px;'>{$inquiry['name']}</td></tr>
                <tr><td style='padding:8px;background:#fdf8f0;'><strong>Email</strong></td><td style='padding:8px;'>{$inquiry['email']}</td></tr>
                <tr><td style='padding:8px;background:#fdf8f0;'><strong>Téléphone</strong></td><td style='padding:8px;'>" . ($inquiry['phone'] ?? '—') . "</td></tr>
                <tr><td style='padding:8px;background:#fdf8f0;'><strong>Type</strong></td><td style='padding:8px;'>{$inquiry['type']}</td></tr>
                <tr><td style='padding:8px;background:#fdf8f0;'><strong>Sujet</strong></td><td style='padding:8px;'>" . ($inquiry['subject'] ?? '—') . "</td></tr>
                <tr><td style='padding:8px;background:#fdf8f0;'><strong>Message</strong></td><td style='padding:8px;'>" . nl2br(htmlspecialchars($inquiry['message'])) . "</td></tr>
            </table>
        ", $subject);

        return $this->send($adminEmail, $subject, $html);
    }

    /**
     * Send welcome email on registration
     */
    public function sendWelcome(string $email, string $firstName): bool {
        $subject = "Bienvenue chez Itran Papier Peint, {$firstName} !";
        $html = $this->wrapHtml("
            <h2 style='color:#1a1209;'>Bienvenue, {$firstName} !</h2>
            <p style='color:#6b5a3a;'>Votre compte Itran Papier Peint a été créé avec succès.</p>
            <p>Vous pouvez dès maintenant :</p>
            <ul style='color:#6b5a3a;'>
                <li>Suivre vos commandes en temps réel</li>
                <li>Sauvegarder vos articles favoris</li>
                <li>Bénéficier d'offres exclusives</li>
            </ul>
            <a href='" . ($_ENV['APP_URL'] ?? 'https://itranpapierpeint.com') . "/mon-compte'
               style='display:inline-block;background:#c9a96e;color:#fff;padding:12px 28px;border-radius:6px;text-decoration:none;margin-top:16px;font-weight:600;'>
                Accéder à mon compte
            </a>
        ", $subject);

        return $this->send($email, $subject, $html);
    }

    // ─── Private Helpers ──────────────────────────────────────────────────────

    private function wrapHtml(string $body, string $title): string {
        return "<!DOCTYPE html><html lang='fr'><head><meta charset='UTF-8'>
        <title>{$title}</title></head>
        <body style='font-family:Inter,Arial,sans-serif;background:#f5f5f5;margin:0;padding:0;'>
            <table width='100%' cellpadding='0' cellspacing='0'>
                <tr><td align='center' style='padding:40px 20px;'>
                    <table width='600' cellpadding='0' cellspacing='0' style='background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.08);max-width:600px;'>
                        <!-- Header -->
                        <tr><td style='background:#1a1209;padding:28px 32px;text-align:center;'>
                            <h1 style='color:#c9a96e;margin:0;font-size:22px;letter-spacing:2px;'>ITRAN PAPIER PEINT</h1>
                            <p style='color:#8a7a5a;margin:4px 0 0;font-size:13px;'>Votre mur, votre histoire.</p>
                        </td></tr>
                        <!-- Body -->
                        <tr><td style='padding:32px;'>
                            {$body}
                        </td></tr>
                        <!-- Footer -->
                        <tr><td style='background:#fdf8f0;padding:20px 32px;text-align:center;border-top:1px solid #e8d5b0;'>
                            <p style='margin:0;color:#8a7a5a;font-size:12px;'>
                                Itran Papier Peint — Casablanca, Maroc<br>
                                <a href='mailto:contact@itranpapierpeint.com' style='color:#c9a96e;'>contact@itranpapierpeint.com</a>
                            </p>
                        </td></tr>
                    </table>
                </td></tr>
            </table>
        </body></html>";
    }

    private function logEmail(string $to, string $subject, string $body): bool {
        $logDir  = BASE_PATH . '/storage/emails';
        if (!is_dir($logDir)) mkdir($logDir, 0755, true);
        $logFile = $logDir . '/' . date('Y-m-d') . '.log';
        $entry   = "[" . date('H:i:s') . "] TO: {$to} | SUBJECT: {$subject}\n" . strip_tags($body) . "\n" . str_repeat('-', 80) . "\n";
        file_put_contents($logFile, $entry, FILE_APPEND);
        return true;
    }
}
