<!-- ORDER CONFIRMATION PAGE -->
<div class="container section text-center">
  <div class="confirmation-wrap">
    <div class="confirmation-icon">✓</div>
    <h1>Commande Confirmée !</h1>
    <p class="confirmation-order-num">Commande N° <strong><?= htmlspecialchars($order['order_number']) ?></strong></p>
    <p class="confirmation-message">
      Merci <?= htmlspecialchars($order['shipping_first_name']) ?> ! Votre commande a été reçue.<br>
      Vous recevrez une confirmation par email à <strong><?= htmlspecialchars($order['shipping_email']) ?></strong>.
    </p>

    <div class="confirmation-details">
      <div class="confirmation-detail-card">
        <h3>Livraison à</h3>
        <p><?= htmlspecialchars($order['shipping_first_name'] . ' ' . $order['shipping_last_name']) ?></p>
        <p><?= htmlspecialchars($order['shipping_address']) ?></p>
        <p><?= htmlspecialchars($order['shipping_city']) ?></p>
        <p><?= htmlspecialchars($order['shipping_phone']) ?></p>
      </div>
      <div class="confirmation-detail-card">
        <h3>Récapitulatif</h3>
        <?php foreach ($orderItems as $item): ?>
        <p><?= htmlspecialchars($item['name']) ?> × <?= $item['quantity'] ?> — <?= number_format($item['total'],0,',',' ') ?> MAD</p>
        <?php endforeach; ?>
        <hr style="margin:var(--space-3) 0; border-color:var(--color-border);">
        <p><strong>Sous-total: <?= number_format($order['subtotal'],0,',',' ') ?> MAD</strong></p>
        <p>Livraison: <?= $order['shipping_cost'] == 0 ? 'Gratuite' : number_format($order['shipping_cost'],0,',',' ') . ' MAD' ?></p>
        <p><strong>Total: <?= number_format($order['total'],0,',',' ') ?> MAD</strong></p>
      </div>
    </div>

    <?php if ($order['payment_method'] === 'bank_transfer'): ?>
    <div class="bank-transfer-info">
      <h3>💳 Informations de virement bancaire</h3>
      <p>Veuillez effectuer votre virement avec la référence : <strong><?= htmlspecialchars($order['order_number']) ?></strong></p>
      <p>Nous vous communiquerons les coordonnées bancaires par WhatsApp sous 1h.</p>
    </div>
    <?php endif; ?>

    <div class="confirmation-actions">
      <a href="/" class="btn btn-primary btn-lg">Retour à l'accueil</a>
      <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $_ENV['WHATSAPP_NUMBER'] ?? '212XXXXXXXXX') ?>?text=<?= urlencode('Bonjour ITRAN WALLS, commande #' . $order['order_number']) ?>"
         class="btn btn-whatsapp btn-lg" target="_blank">Contacter via WhatsApp</a>
    </div>

    <div class="confirmation-social">
      <p>Partagez votre expérience avec nous !</p>
      <div class="social-links">
        <a href="https://instagram.com/itrandecor" target="_blank" class="social-link">Instagram</a>
        <a href="https://www.facebook.com/itrandecor" target="_blank" class="social-link">Facebook</a>
      </div>
    </div>
  </div>
</div>
