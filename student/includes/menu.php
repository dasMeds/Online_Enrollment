<?php
$appCurrentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$appIsFooterNav = ($appNavContext ?? 'header') === 'footer';
$appUnread = isset($portalUnread) ? $portalUnread : app_unread_notifications($conn, (int)$_SESSION['userID']);
$appStudentLinks = array(
	array('studentindex.php', 'Dashboard', 'icon-grid'), array('studentprofile.php', 'Profile', 'icon-user'),
	array('enroll.php', 'Enroll', 'icon-book'), array('enrollmenthistory.php', 'History', 'icon-clock'),
	array('assessment.php', 'Assessment & payments', 'icon-credit-card'), array('documents.php', 'Documents', 'icon-file'),
	array('notifications.php', 'Notifications', 'icon-bell')
);
?>
<?php if ($appIsFooterNav) { ?>
<ul class="site-nav-links footer-quick-links">
	<?php foreach ($appStudentLinks as $appLink) { ?><li><a class="nav-link" href="<?php echo app_h($appLink[0]); ?>"><?php echo app_h($appLink[1]); ?></a></li><?php } ?>
</ul>
<?php } else { ?>
<div class="site-nav-bar">
	<a class="sidebar-brand" href="studentindex.php"><span class="logo-chip"><img class="img-logo-nav" src="../assets/logo.jpg" alt="PLV seal" width="46" height="46"></span><span class="brand-text"><strong>PLV</strong><small>Student portal</small></span></a>
	<button type="button" class="nav-toggle" aria-expanded="false" aria-controls="site-nav-links" aria-label="Open navigation"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="../assets/icons.svg#icon-menu"></use></svg></button>
	<div class="site-nav-links" id="site-nav-links">
		<div class="sidebar-group" aria-label="Student menu"><p class="sidebar-group-title">Your portal</p>
		<?php foreach ($appStudentLinks as $appLink) { $appActive = $appCurrentPage === $appLink[0]; ?>
		<a class="nav-link<?php echo $appActive ? ' active' : ''; ?>" href="<?php echo app_h($appLink[0]); ?>"<?php echo $appActive ? ' aria-current="page"' : ''; ?>><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="../assets/icons.svg#<?php echo app_h($appLink[2]); ?>"></use></svg><span><?php echo app_h($appLink[1]); ?></span><?php if ($appLink[0] === 'notifications.php' && $appUnread > 0) { ?><span class="badge badge-blue" aria-label="<?php echo (int)$appUnread; ?> unread"><?php echo (int)$appUnread; ?></span><?php } ?></a>
		<?php } ?>
		</div>
	</div>
</div>
<script>
(function () {
	var nav = document.querySelector('nav.container');
	if (!nav) { return; }
	var trigger = document.querySelector('.topbar-menu-toggle');
	var panel = nav.querySelector('.site-nav-links');
	var more = document.querySelector('.student-more-button');
	if (!trigger || !panel) { return; }
	function setOpen(open) {
		nav.classList.toggle('nav-open', open);
		trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
		if (window.matchMedia('(max-width: 1023px)').matches) { panel.inert = !open; }
		if (open) { var firstLink = nav.querySelector('.sidebar-brand'); if (firstLink) { firstLink.focus(); } }
	}
	trigger.addEventListener('click', function () { setOpen(!nav.classList.contains('nav-open')); });
	if (more) { more.addEventListener('click', function () { setOpen(!nav.classList.contains('nav-open')); }); }
	setOpen(false);
	panel.addEventListener('click', function (event) {
		if (event.target.closest('a') && window.matchMedia('(max-width: 1023px)').matches) { setOpen(false); }
	});
	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && nav.classList.contains('nav-open')) { setOpen(false); trigger.focus(); return; }
		if (event.key === 'Tab' && nav.classList.contains('nav-open')) {
			var focusable = Array.prototype.filter.call(nav.querySelectorAll('a[href], button:not([disabled])'), function (item) { return item.getClientRects().length > 0; });
			var first = focusable[0]; var last = focusable[focusable.length - 1];
			if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
			else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
		}
	});
	document.addEventListener('click', function (event) {
		if (!nav.contains(event.target) && !trigger.contains(event.target) && !(more && more.contains(event.target)) && nav.classList.contains('nav-open')) { setOpen(false); }
	});
})();
</script>
<noscript><style>.topbar-menu-toggle{display:none!important}nav.container{position:static!important;transform:none!important;height:auto!important;min-height:0!important;width:auto!important}nav.container .nav-toggle{display:none!important}nav.container .site-nav-links{display:block!important;position:static!important;transform:none!important;opacity:1!important;visibility:visible!important}</style></noscript>
<?php } ?>
