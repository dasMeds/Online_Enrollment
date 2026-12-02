<?php
require_once __DIR__ . '/includes/conn.php';
require_once __DIR__ . '/logcheck.php';
require __DIR__ . '/../includes/notifications_actions.php';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Notifications | PLV</title>
<link href="style.css" rel="stylesheet" type="text/css">
<link rel="icon" type="image/png" href="../assets/favicon.png">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<nav class="container" aria-label="Administrator navigation"><?php include __DIR__ . '/includes/menu1.php'; ?></nav>
<main id="main">
	<div class="shell">
		<?php require __DIR__ . '/../includes/notifications_page.php'; ?>
	</div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
