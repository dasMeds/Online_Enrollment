<?php
$appCurrentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
/* menu2.php sets $appNavContext = 'footer' before including this file for
   the footer mini-nav. The header nav (the default) gets the hamburger
   button, the slide-down panel and the toggle script; the footer gets the
   plain link list only, so the button and script never render twice. */
$appIsFooterNav = ($appNavContext ?? 'header') === 'footer';
?>
<div class="site-nav-bar">
	<div class="nav-brand"><span class="logo-chip"><img class="img-logo-nav" src="../assets/logo.jpg" alt="PLV logo" width="46" height="46"></span><span class="brand-text"><strong>PLV</strong><small>Online Enrollment</small></span></div>
	<?php if (!$appIsFooterNav) { ?>
	<button type="button" class="nav-toggle" aria-expanded="false" aria-controls="site-nav-links"><span class="nav-toggle-icon" aria-hidden="true">&#9776;</span><span class="nav-toggle-text">Menu</span></button>
	<?php } ?>
	<ul class="site-nav-links"<?php echo $appIsFooterNav ? '' : ' id="site-nav-links"'; ?>>
		<li class="nav-item"><a class="nav-link<?php echo $appCurrentPage === 'studentindex.php' ? ' active' : ''; ?>" href="studentindex.php">Home</a></li>
		<li class="nav-item"><a class="nav-link<?php echo $appCurrentPage === 'studentprofile.php' ? ' active' : ''; ?>" href="studentprofile.php">Profile</a></li>
		<li class="nav-item"><a class="nav-link<?php echo $appCurrentPage === 'enroll.php' ? ' active' : ''; ?>" href="enroll.php">Enroll Now</a></li>
		<li class="nav-item"><a class="nav-link<?php echo $appCurrentPage === 'enrollmenthistory.php' ? ' active' : ''; ?>" href="enrollmenthistory.php">Enrollment History</a></li>
		<li class="nav-item"><a class="nav-link<?php echo $appCurrentPage === 'assessment.php' ? ' active' : ''; ?>" href="assessment.php">Assessment &amp; Payments</a></li>
		<li class="nav-item"><a class="nav-link<?php echo $appCurrentPage === 'documents.php' ? ' active' : ''; ?>" href="documents.php">My Documents</a></li>
		<li class="nav-item"><a class="nav-link<?php echo $appCurrentPage === 'notifications.php' ? ' active' : ''; ?>" href="notifications.php">Notifications<?php $appUnread = app_unread_notifications($conn, (int)$_SESSION['userID']); if ($appUnread > 0) { echo ' <span class="badge badge-blue">' . $appUnread . '</span>'; } ?></a></li>
		<li class="nav-item"><form method="post" action="../logout.php" class="logout-form"><input type="hidden" name="csrf_token" value="<?php echo app_h(app_csrf_token()); ?>"><button type="submit" class="nav-link">Log Out</button></form></li>
	</ul>
</div>
<?php if (!$appIsFooterNav) { ?>
<script>
/* Mobile menu toggle (header nav only). Dependency-free; CSP allows
   'unsafe-inline' for scripts. With JavaScript disabled the <noscript>
   style below shows the stacked links instead, so the menu stays usable. */
(function () {
	var nav = document.querySelector('nav.container');
	if (!nav) { return; }
	var btn = nav.querySelector('.nav-toggle');
	var panel = nav.querySelector('.site-nav-links');
	if (!btn || !panel) { return; }
	function setOpen(open) {
		nav.classList.toggle('nav-open', open);
		btn.setAttribute('aria-expanded', open ? 'true' : 'false');
	}
	btn.addEventListener('click', function () {
		setOpen(!nav.classList.contains('nav-open'));
	});
	panel.addEventListener('click', function (e) {
		if (e.target.closest('a')) { setOpen(false); }
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && nav.classList.contains('nav-open')) {
			setOpen(false);
			btn.focus();
		}
	});
})();
</script>
<noscript><style>nav.container .nav-toggle{display:none !important;}nav.container ul.site-nav-links{display:flex !important;}</style></noscript>
<?php } ?>
