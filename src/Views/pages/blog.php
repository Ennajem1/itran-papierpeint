<!-- BLOG LISTING PAGE -->
<div class="page-hero" style="background:var(--color-bg-dark);padding:var(--space-16) 0;">
  <div class="container">
    <nav class="breadcrumb" style="color:rgba(255,255,255,0.6);margin-bottom:var(--space-4);">
      <a href="/" style="color:rgba(255,255,255,0.6);">Accueil</a> <span>›</span> <span>Blog</span>
    </nav>
    <h1 style="color:#fff;">Blog Décoration & Inspiration</h1>
    <p style="color:rgba(255,255,255,0.75);margin-top:var(--space-3);">Conseils, tendances et idées pour sublimer votre intérieur</p>
  </div>
</div>
<div class="container section">
  <?php if (empty($posts)): ?>
  <div class="empty-state">
    <div class="empty-state-icon">📝</div>
    <h3>Aucun article pour le moment</h3>
    <p>Revenez bientôt pour découvrir nos conseils déco.</p>
    <a href="/" class="btn btn-primary">Retour à l'accueil</a>
  </div>
  <?php else: ?>
  <div class="blog-grid">
    <?php foreach ($posts as $i => $post):
      $slug  = $post['slug'] ?? $post['slug_fr'];
      $title = $post['title'] ?? $post['title_fr'];
      $excerpt = $post['excerpt'] ?? $post['excerpt_fr'];
    ?>
    <article class="blog-card <?= $i === 0 ? 'blog-card-featured' : '' ?>">
      <?php if ($post['featured_image']): ?>
      <a href="/blog/<?= htmlspecialchars($slug) ?>" class="blog-card-image-wrap">
        <img src="/assets/img/blog/<?= htmlspecialchars($post['featured_image']) ?>" 
             alt="<?= htmlspecialchars($title) ?>" loading="lazy" class="blog-card-img">
      </a>
      <?php endif; ?>
      <div class="blog-card-body">
        <?php if ($post['category']): ?><span class="blog-card-category"><?= htmlspecialchars($post['category']) ?></span><?php endif; ?>
        <h2 class="blog-card-title">
          <a href="/blog/<?= htmlspecialchars($slug) ?>"><?= htmlspecialchars($title) ?></a>
        </h2>
        <?php if ($excerpt): ?><p class="blog-card-excerpt"><?= htmlspecialchars($excerpt) ?></p><?php endif; ?>
        <div class="blog-card-meta">
          <span>✍ <?= htmlspecialchars($post['author']) ?></span>
          <span>🕒 <?= $post['reading_time'] ?> min de lecture</span>
          <span><?= date('d/m/Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
        </div>
        <a href="/blog/<?= htmlspecialchars($slug) ?>" class="btn btn-secondary btn-sm">Lire l'article →</a>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
  <?php if (($pages ?? 1) > 1): ?>
  <div class="pagination">
    <?php if (($page??1) > 1): ?><a href="?page=<?= $page-1 ?>" class="btn btn-secondary">← Précédent</a><?php endif; ?>
    <span>Page <?= $page ?? 1 ?> / <?= $pages ?></span>
    <?php if (($page??1) < $pages): ?><a href="?page=<?= ($page??1)+1 ?>" class="btn btn-secondary">Suivant →</a><?php endif; ?>
  </div>
  <?php endif; ?>
  <?php endif; ?>
</div>
