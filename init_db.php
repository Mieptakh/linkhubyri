<?php
// init_db.php
$dbfile = __DIR__ . '/db/yriid.db';

try {
    $conn = new PDO('sqlite:' . $dbfile);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // users table
    $conn->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        display_name TEXT,
        bio TEXT,
        avatar TEXT,
        slug TEXT UNIQUE,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // links table
    $conn->exec("CREATE TABLE IF NOT EXISTS links (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        title TEXT NOT NULL,
        url TEXT NOT NULL,
        icon TEXT DEFAULT '',              -- Font Awesome class
        logo TEXT DEFAULT '',              -- logo from URL
        color TEXT DEFAULT '#d4af37',
        open_new_window INTEGER DEFAULT 1,
        visible INTEGER DEFAULT 1,
        display_order INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
    )");

    // logo table
    $conn->exec("CREATE TABLE IF NOT EXISTS link_logos (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT UNIQUE NOT NULL,
        logo_url TEXT NOT NULL
    )");

    // populate logo table
    $logos = [
        ['Discord','https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/discord.svg'],
        ['YouTube','https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/youtube.svg'],
        ['Instagram','https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/instagram.svg'],
        ['Facebook','https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/facebook.svg'],
        ['Twitter','https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/twitter.svg'],
        ['Saweria','https://saweria.co/images/logo.png'],
        ['Website','https://cdn-icons-png.flaticon.com/512/25/25694.png'],
        ['Volunteer','https://cdn-icons-png.flaticon.com/512/2331/2331942.png'],
    ];

    $stmtLogo = $conn->prepare("INSERT OR IGNORE INTO link_logos (name, logo_url) VALUES (?,?)");
    foreach($logos as $l){
        $stmtLogo->execute([$l[0], $l[1]]);
    }

    // sample user (youthranger)
    $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
    $stmt->execute(['youthranger']);
    if ($stmt->fetchColumn() == 0) {
        $password_hash = password_hash('changeme123', PASSWORD_DEFAULT);
        $ins = $conn->prepare("INSERT INTO users (username,password,display_name,bio,avatar,slug) VALUES (?,?,?,?,?,?)");
        $ins->execute([
            'youthranger',
            $password_hash,
            'Youth Ranger',
            'Empowering youngsters to protect nature. Follow our resources below.',
            'images\c1c26880c219b687a41b4935fd1e7b22.jpg',
            'youthranger'
        ]);
        $userId = $conn->lastInsertId();

        // sample links with FA/fab icons or logo
        $links = [
            ['Shopee', 'https://id.shp.ee/z6YqwUY', 'fab fa-shopify', '', '#FF6F61', 1, 1, 1],
            ['Lynk.id', 'https://lynk.id/youthranger.id', 'fas fa-link', '', '#7C5DAA', 1, 1, 2],
            ['Email', 'mailto:hello.youthranger@gmail.com', 'fas fa-envelope', '', '#FFB13C', 1, 1, 3],
            ['WhatsApp', 'http://wa.me/+6285183006308', 'fab fa-whatsapp', '', '#25D366', 1, 1, 4],
            ['Form Pendaftaran', 'https://bit.ly/FormPendaftaranRangers2025', 'fas fa-clipboard-list', '', '#FF647C', 1, 1, 5],
            ['Website', 'http://youthrangerindonesia.com/', 'fas fa-globe', '', '#7C5DAA', 1, 1, 6],
        ];

        $insLink = $conn->prepare("
            INSERT INTO links (user_id,title,url,icon,logo,color,open_new_window,visible,display_order) 
            VALUES (?,?,?,?,?,?,?,?,?)
        ");
        foreach ($links as $l) {
            $insLink->execute([$userId, $l[0], $l[1], $l[2], $l[3], $l[4], $l[5], $l[6], $l[7]]);
        }
    }

    echo "✅ Database initialized at: " . realpath($dbfile) . "\n";
    echo "👉 Default admin: <strong>youthranger</strong> | password: <strong>changeme123</strong>\n";
    echo "⚠️ Please change password after login.\n";

} catch (PDOException $e) {
    echo "❌ Error: ".$e->getMessage();
}
