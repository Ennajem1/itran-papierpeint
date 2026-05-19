<!-- BLOG POST PAGE -->
<article class="blog-post-wrap">
  <div class="blog-post-hero" style="position:relative;overflow:hidden;max-height:480px;">
    <?php if ($post['featured_image']): ?>
    <img src="/assets/img/blog/<?= htmlspecialchars($post['featured_image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>" style="width:100%;height:480px;object-fit:cover;">
    <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(26,26,46,0.6),transparent);"></div>
    <?php endif; ?>
  </div>

  <div class="container">
    <nav class="breadcrumb" style="margin:var(--space-6) 0;">
      <a href="/">Accueil</a> <span>›</span>
      <a href="/blog">Blog</a> <span>›</span>
      <span><?= htmlspecialchars($post['title']) ?></span>
    </nav>

    <div class="blog-post-layout">
      <div class="blog-post-content">
        <?php if ($post['category']): ?><span class="blog-card-category"><?= htmlspecialchars($post['category']) ?></span><?php endif; ?>
        <h1 class="blog-post-title"><?= htmlspecialchars($post['title']) ?></h1>
        <div class="blog-post-meta">
          <span>✍ <?= htmlspecialchars($post['author']) ?></span>
          <span>🕒 <?= $post['reading_time'] ?> min de lecture</span>
          <span>📅 <?= date('d M Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
          <span>👁 <?= number_format($post['views']) ?> vues</span>
        </div>
        <hr class="gold-divider" style="margin:var(--space-6) 0;">
        <div class="blog-post-body">
          <?= nl2br(htmlspecialchars($post['body'] ?? '')) ?>
        </div>

        <div class="blog-post-share">
          <p>Partagez cet article :</p>
          <div class="share-buttons">
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($_SERVER['REQUEST_URI'] ?? '') ?>" target="_blank" class="btn btn-secondary btn-sm">Facebook</a>
            <a href="https://wa.me/?text=<?= urlencode($post['title'] . ' - ' . ($_ENV['APP_URL'] ?? '') . '/blog/' . $post['slug']) ?>" target="_blank" class="btn btn-whatsapp btn-sm">WhatsApp</a>
          </div>
        </div>
      </div>

      <aside class="blog-post-sidebar">
        <div class="sidebar-widget">
          <h3>Articles similaires</h3>
          <?php foreach ($related as $rel):
            $relSlug  = $rel['slug'] ?? $rel['slug_fr'];
            $relTitle = $rel['title'] ?? $rel['title_fr'];
          ?>
          <a href="/blog/<?= htmlspecialchars($relSlug) ?>" class="related-post-link">
            <?php if ($rel['featured_image']): ?>
            <img src="/assets/img/blog/<?= htmlspecialchars($rel['featured_image']) ?>" alt="<?= htmlspecialchars($relTitle) ?>" class="related-post-img">
            <?php endif; ?>
            <span><?= htmlspecialchars($relTitle) ?></span>
          </a>
          <?php endforeach; ?>
        </div>
        <div class="sidebar-widget">
          <h3>Nos Collections</h3>
          <a href="/categorie/salon" class="btn btn-secondary w-full" style="margin-bottom:var(--space-2);">Papier Peint Salon</a>
          <a href="/categorie/chambre" class="btn btn-secondary w-full" style="margin-bottom:var(--space-2);">Papier Peint Chambre</a>
          <a href="/categorie/enfants" class="btn btn-secondary w-full">Papier Peint Enfants</a>
        </div>
        <div class="sidebar-widget">
          <h3>Besoin d'aide ?</h3>
          <p style="font-size:var(--text-sm);color:var(--color-text-muted);margin-bottom:var(--space-3);">Notre équipe est disponible pour vous conseiller.</p>
          <a href="https://wa.me/212XXXXXXXXX" class="btn btn-whatsapp w-full" target="_blank">Contacter sur WhatsApp</a>
        </div>
      </aside>
    </div>
  </div>
</article>
