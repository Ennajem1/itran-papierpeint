<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title ?? 'Admin Connexion | Itran Papier Peint') ?></title>
  <link rel="icon" type="image/png" href="/assets/img/brand/logo.png">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600&display=swap">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: Inter, sans-serif; background: #0f0a04; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
    .login-card { background: #1a1209; border: 1px solid rgba(201,169,110,.2); border-radius: 16px; padding: 48px 40px; width: 100%; max-width: 400px; }
    .login-logo { text-align: center; margin-bottom: 32px; }
    .login-logo img { height: 48px; filter: brightness(0) invert(1); opacity: .9; }
    .login-logo h1 { color: #c9a96e; font-family: 'Playfair Display', serif; font-size: 1rem; margin-top: 8px; letter-spacing: 2px; text-transform: uppercase; }
    .login-logo p { color: rgba(201,169,110,.5); font-size: .75rem; letter-spacing: 1px; }
    .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: .875rem; background: rgba(220,38,38,.15); color: #fca5a5; border: 1px solid rgba(220,38,38,.3); }
    .form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
    .form-label { font-size: .8rem; font-weight: 600; color: rgba(201,169,110,.7); text-transform: uppercase; letter-spacing: .5px; }
    .form-input { padding: 12px 16px; border: 1.5px solid rgba(201,169,110,.25); border-radius: 8px; font-size: .95rem; font-family: Inter, sans-serif; background: rgba(255,255,255,.05); color: #fff; transition: border-color .2s; }
    .form-input:focus { outline: none; border-color: #c9a96e; box-shadow: 0 0 0 3px rgba(201,169,110,.15); }
    .form-input::placeholder { color: rgba(255,255,255,.2); }
    .btn-submit { width: 100%; padding: 13px; background: #c9a96e; color: #1a1209; border: none; border-radius: 8px; font-size: 1rem; font-weight: 700; cursor: pointer; font-family: Inter, sans-serif; margin-top: 8px; transition: background .2s, transform .15s; }
    .btn-submit:hover { background: #b8934a; transform: translateY(-1px); }
    .back-link { display: block; text-align: center; margin-top: 20px; color: rgba(255,255,255,.3); font-size: .8rem; text-decoration: none; }
    .back-link:hover { color: #c9a96e; }
  </style>
</head>
<body>
  <?= $content ?? '' ?>
</body>
</html>
