<!-- COST ESTIMATOR PAGE -->
<div class="page-hero" style="background:linear-gradient(135deg,var(--color-primary) 0%,#2a2a4a 100%);padding:var(--space-16) 0;text-align:center;">
  <div class="container">
    <div class="estimator-icon" style="font-size:3rem;margin-bottom:var(--space-4);">📐</div>
    <h1 style="color:#fff;">Estimateur de Projet</h1>
    <hr class="gold-divider gold-divider-center">
    <p style="color:rgba(255,255,255,0.75);max-width:600px;margin:0 auto;">
      Calculez le nombre exact de rouleaux nécessaires pour votre pièce. Gratuit, instantané et précis.
    </p>
  </div>
</div>

<div class="container section">
  <div class="estimator-layout">
    <div class="estimator-form-card">
      <h2>Dimensions de votre pièce</h2>
      <form id="estimator-form" class="estimator-form">
        <div class="form-row-2">
          <div class="form-group">
            <label class="form-label" for="room_width">Largeur de la pièce (m) *</label>
            <input type="number" id="room_width" name="room_width" class="form-input" step="0.1" min="1" max="30" placeholder="ex: 4.5" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="room_depth">Profondeur de la pièce (m) *</label>
            <input type="number" id="room_depth" name="room_depth" class="form-input" step="0.1" min="1" max="30" placeholder="ex: 5.0" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label" for="room_height">Hauteur sous plafond (m) *</label>
          <input type="number" id="room_height" name="room_height" class="form-input" step="0.01" min="1.8" max="6" placeholder="ex: 2.6" required>
        </div>
        <div class="form-row-2">
          <div class="form-group">
            <label class="form-label" for="doors">Nombre de portes</label>
            <input type="number" id="doors" name="doors" class="form-input" min="0" max="10" value="1">
          </div>
          <div class="form-group">
            <label class="form-label" for="windows">Nombre de fenêtres</label>
            <input type="number" id="windows" name="windows" class="form-input" min="0" max="10" value="1">
          </div>
        </div>
        <h3 style="margin-top:var(--space-6);">Caractéristiques du rouleau</h3>
        <div class="form-row-2">
          <div class="form-group">
            <label class="form-label" for="roll_width">Largeur rouleau (cm)</label>
            <input type="number" id="roll_width" name="roll_width" class="form-input" step="0.1" value="53" placeholder="53">
          </div>
          <div class="form-group">
            <label class="form-label" for="roll_length">Longueur rouleau (m)</label>
            <input type="number" id="roll_length" name="roll_length" class="form-input" step="0.1" value="10" placeholder="10">
          </div>
        </div>
        <div class="form-row-2">
          <div class="form-group">
            <label class="form-label" for="pattern_repeat">Raccord motif (cm)</label>
            <input type="number" id="pattern_repeat" name="pattern_repeat" class="form-input" min="0" value="0" placeholder="0 = sans raccord">
          </div>
          <div class="form-group">
            <label class="form-label" for="price_per_roll">Prix par rouleau (MAD)</label>
            <input type="number" id="price_per_roll" name="price_per_roll" class="form-input" min="0" placeholder="ex: 299">
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-lg w-full" id="calc-btn">
          📐 Calculer mes besoins
        </button>
      </form>
    </div>

    <div class="estimator-results" id="estimator-results" style="display:none;">
      <div class="result-card">
        <h2>Résultat de votre estimation</h2>
        <hr class="gold-divider">
        <div class="result-stats">
          <div class="result-stat">
            <span class="result-stat-value" id="result-wall-area">—</span>
            <span class="result-stat-label">m² de murs à couvrir</span>
          </div>
          <div class="result-stat result-stat-main">
            <span class="result-stat-value" id="result-rolls-rec">—</span>
            <span class="result-stat-label">Rouleaux recommandés (avec marge)</span>
          </div>
          <div class="result-stat">
            <span class="result-stat-value" id="result-rolls-min">—</span>
            <span class="result-stat-label">Rouleaux minimum</span>
          </div>
        </div>
        <div class="result-cost" id="result-cost-wrap" style="display:none;">
          <p>Budget estimé : <strong id="result-total-cost">—</strong> MAD</p>
        </div>
        <div class="result-tips">
          <h3>💡 Conseils d'expert</h3>
          <ul>
            <li>Commandez toujours <strong>1-2 rouleaux supplémentaires</strong> pour les coupes et imprévus.</li>
            <li>Vérifiez le <strong>numéro de lot (batch)</strong> sur chaque rouleau — même couleur, même teinte.</li>
            <li>Notre équipe peut affiner ce calcul gratuitement via WhatsApp.</li>
          </ul>
        </div>
        <div class="result-actions">
          <a href="/categorie/tous" class="btn btn-primary btn-lg">Explorer les Collections</a>
          <a href="https://wa.me/212XXXXXXXXX?text=Bonjour, j'ai utilisé l'estimateur et j'ai besoin d'aide pour mon projet" class="btn btn-whatsapp btn-lg" target="_blank">Parler à un expert</a>
        </div>
      </div>
    </div>

    <div class="estimator-explainer">
      <h3>Comment ça marche ?</h3>
      <div class="steps">
        <div class="step"><span class="step-num">1</span><p>Entrez les dimensions de votre pièce</p></div>
        <div class="step"><span class="step-num">2</span><p>Indiquez portes et fenêtres à déduire</p></div>
        <div class="step"><span class="step-num">3</span><p>Obtenez le nombre exact de rouleaux</p></div>
        <div class="step"><span class="step-num">4</span><p>Commandez ou contactez-nous sur WhatsApp</p></div>
      </div>
    </div>
  </div>
</div>

<script>
document.getElementById('estimator-form').addEventListener('submit', async (e) => {
  e.preventDefault();
  const btn = document.getElementById('calc-btn');
  btn.textContent = 'Calcul en cours...';
  btn.disabled = true;

  const fd = new FormData(e.target);
  const res = await fetch('/api/estimator/calculate', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: new URLSearchParams(fd).toString()
  });
  const d = await res.json();

  if (d.error) {
    alert('Erreur: ' + d.error);
  } else {
    document.getElementById('result-wall-area').textContent = d.wall_area;
    document.getElementById('result-rolls-min').textContent = d.rolls_min;
    document.getElementById('result-rolls-rec').textContent = d.rolls_recommended;

    const costWrap = document.getElementById('result-cost-wrap');
    if (d.total_cost) {
      document.getElementById('result-total-cost').textContent = Math.round(d.total_cost).toLocaleString('fr-MA');
      costWrap.style.display = 'block';
    } else {
      costWrap.style.display = 'none';
    }

    const results = document.getElementById('estimator-results');
    results.style.display = 'block';
    results.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  btn.textContent = '📐 Calculer mes besoins';
  btn.disabled = false;
});
</script>
