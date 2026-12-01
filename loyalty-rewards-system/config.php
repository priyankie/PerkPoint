<?php
// Update these settings to match your local XAMPP MySQL configuration.
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'loyalty_rewards');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SITE_NAME', 'PerkPoint');
define('POINTS_PER_100', 10); // Earn 10 points for every completed Rs. 100.

if (session_status() === PHP_SESSION_NONE) { session_start(); }
function db(): PDO {
    static $pdo = null;
    if (!$pdo) {
        $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect(string $path): never { header('Location: '.$path); exit; }
function flash(string $message, string $type='success'): void { $_SESSION['flash']=['message'=>$message,'type'=>$type]; }
function show_flash(): void { if (!empty($_SESSION['flash'])) { $f=$_SESSION['flash']; echo '<div class="alert '.e($f['type']).'">'.e($f['message']).'</div>'; unset($_SESSION['flash']); } }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void { if ($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('Invalid request token. Please go back and retry.'); } }
function current_user(): ?array {
    if (empty($_SESSION['user_id'])) return null;
    $s=db()->prepare('SELECT id,name,email,role,points_balance FROM users WHERE id=?'); $s->execute([$_SESSION['user_id']]);
    $u=$s->fetch(); if (!$u) { unset($_SESSION['user_id']); return null; } return $u;
}
function require_login(): array { $u=current_user(); if (!$u) { flash('Please log in to continue.','error'); redirect('login.php'); } return $u; }
function require_admin(): array { $u=require_login(); if ($u['role']!=='admin') { http_response_code(403); exit('Access denied.'); } return $u; }
function money($n): string { return '₹'.number_format((float)$n,2); }
