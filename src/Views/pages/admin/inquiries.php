<!-- src/Views/pages/admin/inquiries.php -->
<div class="admin-card-header mb-4" style="background:var(--white);border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,.06);padding:16px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
  <div class="flex gap-2 flex-wrap">
    <?php
    $statuses = ['' => 'Tous', 'new' => 'Nouveaux', 'read' => 'Lus', 'replied' => 'Répondus', 'closed' => 'Fermés'];
    $currentStatus = $_GET['status'] ?? '';
    foreach ($statuses as $s => $label):
      $active = $currentStatus === $s;
    ?>
    <a href="/admin/messages<?= $s ? '?status=' . $s : '' ?>"
       class="btn btn-sm <?= $active ? 'btn-gold' : 'btn-outline' ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </div>
  <?php if (isset($_GET['replied'])): ?>
    <span style="color:var(--success);font-size:.85rem;">✅ Réponse envoyée.</span>
  <?php endif; ?>
</div>

<div class="admin-card">
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Type</th>
          <th>Nom</th>
          <th>Contact</th>
          <th>Sujet</th>
          <th>Message</th>
          <th>Date</th>
          <th>Statut</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($inquiries as $inq): ?>
        <tr>
          <td><span class="badge badge-pending"><?= htmlspecialchars($inq['type']) ?></span></td>
          <td>
            <strong><?= htmlspecialchars($inq['name']) ?></strong>
            <?php if ($inq['company']): ?>
              <span style="display:block;font-size:.75rem;color:var(--muted);"><?= htmlspecialchars($inq['company']) ?></span>
            <?php endif; ?>
          </td>
          <td style="font-size:.8rem;">
            <a href="mailto:<?= htmlspecialchars($inq['email']) ?>" class="text-gold"><?= htmlspecialchars($inq['email']) ?></a>
            <?php if ($inq['phone']): ?>
              <br><a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $inq['phone']) ?>" target="_blank" class="text-muted"><?= htmlspecialchars($inq['phone']) ?></a>
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars(mb_substr($inq['subject'] ?? '—', 0, 40)) ?></td>
          <td style="max-width:200px;">
            <span title="<?= htmlspecialchars($inq['message']) ?>">
              <?= htmlspecialchars(mb_substr($inq['message'], 0, 60)) ?>…
            </span>
          </td>
          <td style="font-size:.8rem;white-space:nowrap;"><?= date('d/m/Y H:i', strtotime($inq['created_at'])) ?></td>
          <td><span class="badge badge-<?= $inq['status'] ?>"><?= ucfirst($inq['status']) ?></span></td>
          <td>
            <div class="flex gap-1">
              <?php if ($inq['status'] === 'new'): ?>
              <form method="POST" action="/admin/messages/lire">
                <input type="hidden" name="id" value="<?= $inq['id'] ?>">
                <button type="submit" class="btn btn-outline btn-xs">Marquer lu</button>
              </form>
              <?php endif; ?>
              <button class="btn btn-gold btn-xs"
                      onclick="showReplyForm(<?= $inq['id'] ?>, '<?= htmlspecialchars($inq['name']) ?>')">
                Répondre
              </button>
            </div>
          </td>
        </tr>
        <!-- Reply row (hidden by default) -->
        <tr id="reply-<?= $inq['id'] ?>" style="display:none;background:#fdf8f0;">
          <td colspan="8" style="padding:16px 20px;">
            <?php if ($inq['admin_reply']): ?>
              <p style="color:var(--success);font-size:.85rem;margin-bottom:8px;">✅ Déjà répondu: <?= htmlspecialchars($inq['admin_reply']) ?></p>
            <?php endif; ?>
            <form method="POST" action="/admin/messages/repondre" class="flex gap-3 items-center">
              <input type="hidden" name="id" value="<?= $inq['id'] ?>">
              <input type="text" name="reply" class="form-input" placeholder="Votre réponse à <?= htmlspecialchars($inq['name']) ?>…" required style="flex:1;">
              <button type="submit" class="btn btn-gold btn-sm">Envoyer</button>
              <button type="button" class="btn btn-outline btn-sm" onclick="hideReplyForm(<?= $inq['id'] ?>)">Annuler</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($inquiries)): ?>
          <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--muted);">Aucun message.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
function showReplyForm(id) { document.getElementById('reply-' + id).style.display = 'table-row'; }
function hideReplyForm(id) { document.getElementById('reply-' + id).style.display = 'none'; }
</script>
