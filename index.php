<?php
// index.php
require __DIR__ . '/config.php';

// slug for profile
$slug = 'youthranger';

// load user
$stmt = $conn->prepare("SELECT * FROM users WHERE slug = ? LIMIT 1");
$stmt->execute([$slug]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$user){
    http_response_code(404);
    echo "Profile not found.";
    exit;
}

// load links (visible only)
$links = $conn->prepare("SELECT * FROM links WHERE user_id = ? AND visible = 1 ORDER BY display_order ASC, id ASC");
$links->execute([$user['id']]);
$links = $links->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= htmlspecialchars($user['display_name']) ?> — youthranger.id</title>
  <link rel="stylesheet" href="style.css">
  <link rel="shortcut icon" href="images\20250915_212119.png" type="image/x-icon">
</head>
<style>
    /* style.css - YouthRanger Linktree Premium Look */

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

:root {
  --purple: #7C5DAA;
  --pink: #FF647C;
  --gold: #F6B13C;
  --bg: #0b0913;
  --text: #f9f9fb;
  --muted: #c3c3c9;
}

* { box-sizing: border-box; margin: 0; padding: 0; }
body {
  font-family: 'Poppins', sans-serif;
  background: radial-gradient(circle at top, var(--purple) 0%, var(--bg) 70%);
  color: var(--text);
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: flex-start;
  padding: 2rem;
}

/* profile card glassmorphism */
.profile-card {
  width: 100%;
  max-width: 420px;
  background: rgba(255,255,255,0.06);
  backdrop-filter: blur(12px);
  border-radius: 24px;
  padding: 2.5rem 2rem;
  box-shadow: 0 12px 40px rgba(0,0,0,0.6);
  text-align: center;
  animation: fadeIn 0.8s ease;
}
@keyframes fadeIn {
  from {opacity: 0; transform: translateY(20px);}
  to {opacity: 1; transform: translateY(0);}
}

/* avatar */
.avatar {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  border: 4px solid var(--gold);
  object-fit: cover;
  margin: 0 auto 1rem;
  transition: transform .35s;
}
.avatar:hover { transform: scale(1.07) rotate(3deg); }

/* name + bio */
.name {
  font-size: 1.8rem;
  font-weight: 700;
  margin-bottom: .4rem;
  background: linear-gradient(90deg,var(--pink),var(--gold));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}
.bio {
  font-size: .95rem;
  color: var(--muted);
  margin-bottom: 1.8rem;
}

/* links */
.links-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}
.btn-link {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: .6rem;
  padding: 1rem 1.2rem;
  border-radius: 14px;
  font-weight: 500;
  text-decoration: none;
  color: var(--text);
  background: rgba(255,255,255,0.07);
  border: 1.5px solid rgba(255,255,255,0.15);
  transition: all .3s ease;
  box-shadow: 0 4px 16px rgba(0,0,0,0.4);
}
.btn-link i {
  font-size: 1.2rem;
}
.btn-link:hover {
  transform: translateY(-4px) scale(1.03);
  box-shadow: 0 0 18px currentColor;
}

/* platform-specific glow */
.btn-instagram { color: #E4405F; }
.btn-instagram:hover { border-color: #E4405F; }

.btn-tiktok { color: #69C9D0; }
.btn-tiktok:hover { border-color: #69C9D0; }

.btn-youtube { color: #FF0000; }
.btn-youtube:hover { border-color: #FF0000; }

.btn-whatsapp { color: #25D366; }
.btn-whatsapp:hover { border-color: #25D366; }

.btn-website { color: var(--gold); }
.btn-website:hover { border-color: var(--gold); }

/* footer */
.small.muted {
  font-size: .85rem;
  margin-top: 1.8rem;
  color: var(--muted);
}
.small.muted a {
  color: var(--gold);
  text-decoration: none;
}
.small.muted a:hover {
  text-decoration: underline;
}

@media (max-width: 480px) {
  body { padding: 1rem; }
  .profile-card { padding: 1.5rem; }
}

</style>
<body class="public-profile">
  <main class="profile-card glass-card">
<img class="avatar" 
     src="<?= htmlspecialchars($user['avatar'] ?: 'images\20250915_212119.png') ?>" 
     alt="avatar" 
     style="width:100px; height:100px; object-fit:cover; border-radius:50%; border:2px solid #7C5DAA; margin-bottom:15px;">

    <h1 class="name"><?= htmlspecialchars($user['display_name']) ?></h1>
    <p class="bio"><?= nl2br(htmlspecialchars($user['bio'])) ?></p>

    <div class="links-list">
      <?php foreach ($links as $l): 
        $target = $l['open_new_window'] ? '_blank' : '_self';
      ?>
        <a class="btn-link" 
           href="<?= htmlspecialchars($l['url']) ?>" 
           target="<?= $target ?>" 
           rel="noopener noreferrer" 
           style="border-color:<?= htmlspecialchars($l['color']) ?>; color:<?= htmlspecialchars($l['color']) ?>">

          <?php if (!empty($l['logo'])): ?>
            <img src="<?= htmlspecialchars($l['logo']) ?>" 
                 alt="<?= htmlspecialchars($l['title']) ?> logo" 
                 class="link-logo me-2" 
                 style="height:20px; width:auto;">
          <?php elseif (!empty($l['icon'])): ?>
            <i class="<?= htmlspecialchars($l['icon']) ?> me-2"></i>
          <?php else: ?>
            <i class="fas fa-link me-2"></i> <!-- default icon jika tidak ada -->
          <?php endif; ?>

          <?= htmlspecialchars($l['title']) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <footer class="small muted">© <?= date('Y') ?> YouthRanger Indonesia</footer>
  </main>

  <!-- Include Font Awesome CDN -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</body>


</html>
