<?php
declare(strict_types=1);
header('Content-Type: text/html; charset=UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sample App</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f5f7fa;color:#182230;font:16px/1.6 system-ui,sans-serif;min-height:100vh;display:grid;place-items:center;padding:24px}main{width:100%;max-width:540px;background:white;border:1px solid #dce2ea;border-radius:16px;padding:32px}h1{margin:8px 0;font-size:32px}p{color:#526174}small{color:#167044;font-weight:600}dl{margin:24px 0 0}dt{font-weight:600}dd{margin:0 0 12px;color:#526174}
</style>
</head>
<body>
<main>
<small>● Application running</small>
<h1>Sample App</h1>
<p>A simple PHP web application powered by Docker.</p>
<dl>
<dt>Runtime</dt><dd>PHP <?= htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8') ?></dd>
<dt>Server</dt><dd>Apache</dd>
<dt>Server time (UTC)</dt><dd><?= gmdate('Y-m-d H:i:s') ?></dd>
</dl>
</main>
</body>
</html>
