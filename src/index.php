<?php
declare(strict_types=1);
session_start(['use_strict_mode'=>1,'cookie_httponly'=>true,'cookie_samesite'=>'Lax','cookie_secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
header('Cache-Control: no-store');
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function go(): never { header('Location: /', true, 303); exit; }
function field(string $key): string { return is_string($_POST[$key] ?? null) ? $_POST[$key] : ''; }
try {
    $db = new PDO('mysql:host='.getenv('DB_HOST').';dbname='.getenv('DB_NAME').';charset=utf8mb4', getenv('DB_USER'), getenv('DB_PASSWORD'), [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);
    $db->exec("CREATE TABLE IF NOT EXISTS users (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(254) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, role ENUM('admin','user') NOT NULL DEFAULT 'user', active BOOLEAN NOT NULL DEFAULT TRUE, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    http_response_code(503); exit('Database unavailable.');
}
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
function csrf(): string { return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">'; }
$user = null;
if (isset($_SESSION['uid'])) {
    $q=$db->prepare('SELECT id,name,email,role,active FROM users WHERE id=? AND active=1');
    $q->execute([$_SESSION['uid']]); $user=$q->fetch(PDO::FETCH_ASSOC) ?: null;
    if (!$user) unset($_SESSION['uid']);
}
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!hash_equals($_SESSION['csrf'], field('csrf'))) { http_response_code(403); exit('Invalid request token.'); }
    $action=field('action');
    if ($action==='logout') { $_SESSION=[]; session_destroy(); go(); }
    if (!$user && $action==='register') {
        $name=trim(field('name')); $email=strtolower(trim(field('email'))); $password=field('password');
        if ($name==='' || strlen($name)>100 || strlen($email)>254 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<8 || strlen($password)>72 || str_contains($password, chr(0))) {
            $error='Enter a valid name, email and password of 8–72 bytes.';
        } else {
            $locked=false;
            try {
                $locked=(int)$db->query("SELECT GET_LOCK('sample_app_registration',10)")->fetchColumn()===1;
                if (!$locked) throw new RuntimeException('Registration busy.');
                $role=(int)$db->query('SELECT COUNT(*) FROM users')->fetchColumn()===0 ? 'admin' : 'user';
                $q=$db->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,?)');
                $q->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role]);
                session_regenerate_id(true); $_SESSION['uid']=$db->lastInsertId(); $_SESSION['csrf']=bin2hex(random_bytes(32));
            } catch (PDOException $ex) { $error=$ex->getCode()==='23000' ? 'Email already registered.' : 'Registration failed.'; }
            catch (RuntimeException $ex) { $error='Registration busy. Try again.'; }
            finally { if ($locked) $db->query("SELECT RELEASE_LOCK('sample_app_registration')"); }
            if (!$error) go();
        }
    } elseif (!$user && $action==='login') {
        $q=$db->prepare('SELECT * FROM users WHERE email=? AND active=1'); $q->execute([strtolower(trim(field('email')))]);
        $account=$q->fetch(PDO::FETCH_ASSOC);
        if ($account && password_verify(field('password'),$account['password_hash'])) {
            session_regenerate_id(true); $_SESSION['uid']=$account['id']; $_SESSION['csrf']=bin2hex(random_bytes(32)); go();
        }
        $error='Invalid email or password.';
    } elseif ($user && $user['role']==='admin' && $action==='update') {
        $id=filter_var(field('id'),FILTER_VALIDATE_INT); $role=field('role'); $active=field('active');
        if (!$id || $id===$user['id'] || (int)$id===(int)$user['id'] || !in_array($role,['admin','user'],true) || !in_array($active,['0','1'],true)) {
            $error='Invalid update. You cannot change your own role or status.';
        } else {
            // Serialize admin changes and recheck current privileges to prevent stale sessions changing users.
            $locked=false;
            try {
                $locked=(int)$db->query("SELECT GET_LOCK('sample_app_admin',10)")->fetchColumn()===1;
                if (!$locked) throw new RuntimeException('Busy');
                $q=$db->prepare("SELECT COUNT(*) FROM users WHERE id=? AND role='admin' AND active=1"); $q->execute([$user['id']]);
                if (!(int)$q->fetchColumn()) throw new RuntimeException('Forbidden');
                $q=$db->prepare('UPDATE users SET role=?,active=? WHERE id=?'); $q->execute([$role,$active,$id]);
                $_SESSION['notice']='User updated.';
            } catch (Throwable $ex) { $error='Update failed or no longer authorized.'; }
            finally { if ($locked) $db->query("SELECT RELEASE_LOCK('sample_app_admin')"); }
            if (!$error) go();
        }
    } else { http_response_code(403); exit('Not authorized.'); }
}
$register=($_GET['view'] ?? '')==='register' || field('action')==='register';
$notice=$_SESSION['notice'] ?? ''; unset($_SESSION['notice']);
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Sample App Title</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f5f7fa;color:#182230;font:15px/1.5 system-ui,sans-serif}main{max-width:900px;margin:40px auto;padding:20px}section{background:white;border:1px solid #dce2ea;border-radius:12px;padding:24px;margin-bottom:16px}.auth{max-width:420px;margin:auto}h1,h2{margin-top:0}label{display:block;margin:12px 0 4px}input,select,button{font:inherit;padding:8px;border:1px solid #cbd5e1;border-radius:6px}input:not([type=hidden]){width:100%}button{background:#2454a5;color:white;cursor:pointer}a{color:#2454a5}.error{color:#a21d26}.notice{color:#167044}table{width:100%;border-collapse:collapse}td,th{text-align:left;padding:10px;border-bottom:1px solid #e5e7eb} .scroll{overflow-x:auto}.inline{display:flex;gap:6px;align-items:center;flex-wrap:wrap}.muted{color:#526174}
</style></head><body><main>
<?php if ($error): ?><p class="error" role="alert"><?=e($error)?></p><?php endif; ?>
<?php if ($notice): ?><p class="notice"><?=e($notice)?></p><?php endif; ?>
<?php if (!$user): ?>
<section class="auth"><h1><?= $register?'Register':'Sign in' ?></h1>
<form method="post"><?=csrf()?><input type="hidden" name="action" value="<?= $register?'register':'login' ?>">
<?php if ($register): ?><label for="name">Name</label><input id="name" name="name" maxlength="100" required autocomplete="name"><?php endif; ?>
<label for="email">Email</label><input id="email" type="email" name="email" maxlength="254" required autocomplete="email">
<label for="password">Password</label><input id="password" type="password" name="password" required <?= $register?'minlength="8" maxlength="72" autocomplete="new-password"':'autocomplete="current-password"' ?>>
<p><button><?= $register?'Create account':'Sign in' ?></button></p></form>
<a href="<?= $register?'/':'/?view=register' ?>"><?= $register?'Already registered? Sign in':'Create an account' ?></a></section>
<?php else: ?>
<section><h1>Sample App</h1><p>Welcome, <?=e($user['name'])?>.</p><p class="muted"><?=e($user['email'])?> · <?=e($user['role'])?> · PHP <?=e(PHP_VERSION)?> · Apache</p>
<form method="post"><?=csrf()?><button name="action" value="logout">Sign out</button></form></section>
<?php if ($user['role']==='admin'): ?>
<section><h2>User management</h2><div class="scroll"><table><thead><tr><th>Name</th><th>Email</th><th>Role / status</th></tr></thead><tbody>
<?php foreach ($db->query('SELECT id,name,email,role,active FROM users ORDER BY id') as $row): ?>
<tr><td><?=e($row['name'])?></td><td><?=e($row['email'])?></td><td>
<?php if ((int)$row['id']===(int)$user['id']): ?><?=e($row['role'])?> · Active (you)
<?php else: ?><form class="inline" method="post"><?=csrf()?><input type="hidden" name="id" value="<?=e($row['id'])?>">
<select name="role" aria-label="Role"><option value="user" <?=$row['role']==='user'?'selected':''?>>User</option><option value="admin" <?=$row['role']==='admin'?'selected':''?>>Admin</option></select>
<select name="active" aria-label="Status"><option value="1" <?=$row['active']?'selected':''?>>Active</option><option value="0" <?=!$row['active']?'selected':''?>>Disabled</option></select><button name="action" value="update">Save</button></form><?php endif; ?>
</td></tr><?php endforeach; ?></tbody></table></div></section>
<?php endif; endif; ?>
</main></body></html>
