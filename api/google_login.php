<?php
require_once __DIR__ . '/../includes/functions.php';

// === Google OAuth 2.0 Login ===
// To enable real Google sign-in, set your credentials below.
// Otherwise a demo Google account login is used (works out of the box).
$GOOGLE_CLIENT_ID     = 'YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com';
$GOOGLE_CLIENT_SECRET = 'YOUR_GOOGLE_CLIENT_SECRET';
$REDIRECT_URI         = (isset($_SERVER['HTTPS'])?'https':'http').'://'.$_SERVER['HTTP_HOST']
                        . dirname($_SERVER['SCRIPT_NAME']) . '/google_login.php';

$DEMO_MODE = (strpos($GOOGLE_CLIENT_ID, 'YOUR_GOOGLE_CLIENT_ID') === 0);

if ($DEMO_MODE) {
    // ---- Demo Google login (no setup required) ----
    $email = 'google@freshcart.local';
    $name  = 'Google User';
    $st = $pdo->prepare('SELECT * FROM users WHERE email=?');
    $st->execute([$email]);
    $u = $st->fetch();
    if (!$u) {
        $hash = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
        $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,"user")')
            ->execute([$name, $email, $hash]);
        $uid = $pdo->lastInsertId();
        $_SESSION['user_id']   = $uid;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_role'] = 'user';
    } else {
        $_SESSION['user_id']   = $u['id'];
        $_SESSION['user_name'] = $u['name'];
        $_SESSION['user_role'] = $u['role'];
    }
    header('Location: ' . baseUrl('profile.php'));
    exit;
}

if (!isset($_GET['code'])) {
    $params = http_build_query([
        'client_id'     => $GOOGLE_CLIENT_ID,
        'redirect_uri'  => $REDIRECT_URI,
        'response_type' => 'code',
        'scope'         => 'openid email profile',
        'access_type'   => 'online',
        'prompt'        => 'select_account',
    ]);
    header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . $params);
    exit;
}

$ch = curl_init('https://oauth2.googleapis.com/token');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => http_build_query([
        'code'          => $_GET['code'],
        'client_id'     => $GOOGLE_CLIENT_ID,
        'client_secret' => $GOOGLE_CLIENT_SECRET,
        'redirect_uri'  => $REDIRECT_URI,
        'grant_type'    => 'authorization_code',
    ]),
]);
$tok = json_decode(curl_exec($ch), true); curl_close($ch);
if (empty($tok['access_token'])) { die('Google login failed.'); }

$ch = curl_init('https://www.googleapis.com/oauth2/v2/userinfo');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $tok['access_token']],
]);
$user = json_decode(curl_exec($ch), true); curl_close($ch);

if (empty($user['email'])) die('Could not fetch Google profile.');

$st = $pdo->prepare('SELECT * FROM users WHERE email=?'); $st->execute([$user['email']]);
$u = $st->fetch();
if (!$u) {
    $name = substr($user['name'] ?? 'User', 0, 20);
    $hash = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
    $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,"user")')
        ->execute([$name, $user['email'], $hash]);
    $uid = $pdo->lastInsertId();
    $_SESSION['user_id']   = $uid;
    $_SESSION['user_name'] = $name;
    $_SESSION['user_role'] = 'user';
} else {
    $_SESSION['user_id']   = $u['id'];
    $_SESSION['user_name'] = $u['name'];
    $_SESSION['user_role'] = $u['role'];
}
header('Location: ' . baseUrl('profile.php'));
exit;
