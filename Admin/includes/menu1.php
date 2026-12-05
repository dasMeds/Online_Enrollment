<?php
$appCurrentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$appIsFooterNav = ($appNavContext ?? 'header') === 'footer';
$appUnread = isset($portalUnread) ? $portalUnread : app_unread_notifications($conn, (int)$_SESSION['userID']);
$appAdminGroups = array(
	'Overview' => array(array('adminindex.php', 'Overview', 'icon-grid')),
	'Enrollment' => array(
		array('userreg.php', 'Students', 'icon-users'), array('subjectreg.php', 'Subjects', 'icon-book'),
		array('sectionreg.php', 'Sections', 'icon-layers'), array('schedreg.php', 'Schedules', 'icon-calendar'),
		array('enrollment_settings.php', 'Enrollment settings', 'icon-sliders')
	),
	'Finance' => array(array('payments.php', 'Payments', 'icon-credit-card')),
	'Records' => array(
		array('documents.php', 'Documents', 'icon-file'), array('report.php', 'Enrollment report', 'icon-chart'),
		array('audit.php', 'Audit log', 'icon-activity')
	),
	'Account' => array(array('notifications.php', 'Notifications', 'icon-bell'))
);
?>
<?php if ($appIsFooterNav) { ?>
<ul class="site-nav-links footer-quick-links">
	<?php foreach ($appAdminGroups as $appGroupLinks) { foreach ($appGroupLinks as $appLink) { ?>
	<li><a class="nav-link" href="<?php echo app_h($appLink[0]); ?>"><?php echo app_h($appLink[1]); ?></a></li>
	<?php } } ?>
</ul>
<?php } else { ?>
<div class="site-nav-bar">
	<a class="sidebar-brand" href="adminindex.php"><span class="logo-chip"><img class="img-logo-nav" src="../assets/logo.jpg" alt="PLV seal" width="46" height="46"></span><span class="brand-text"><strong>PLV</strong><small>Administrator</small></span></a>
	<button type="button" class="nav-toggle" aria-expanded="false" aria-controls="site-nav-links" aria-label="Open navigation"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="../assets/icons.svg#icon-menu"></use></svg></button>
	<div class="site-nav-links" id="site-nav-links">
		<?php foreach ($appAdminGroups as $appGroup => $appGroupLinks) { ?>
		<div class="sidebar-group" aria-label="<?php echo app_h($appGroup); ?>">
			<p class="sidebar-group-title"><?php echo app_h($appGroup); ?></p>
			<?php foreach ($appGroupLinks as $appLink) { $appActive = $appCurrentPage === $appLink[0]; ?>
			<a class="nav-link<?php echo $appActive ? ' active' : ''; ?>" href="<?php echo app_h($appLink[0]); ?>"<?php echo $appActive ? ' aria-current="page"' : ''; ?>><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="../assets/icons.svg#<?php echo app_h($appLink[2]); ?>"></use></svg><span><?php echo app_h($appLink[1]); ?></span><?php if ($appLink[0] === 'notifications.php' && $appUnread > 0) { ?><span class="badge badge-blue" aria-label="<?php echo (int)$appUnread; ?> unread"><?php echo (int)$appUnread; ?></span><?php } ?></a>
			<?php } ?>
		</div>
		<?php } ?>
	</div>
</div>
<?php } ?>
<?php if (!$appIsFooterNav) { ?>
<script>
(function () {
	var nav = document.querySelector('nav.container');
	if (!nav) { return; }
	var btn = document.querySelector('.topbar-menu-toggle') || nav.querySelector('.nav-toggle');
	var panel = nav.querySelector('.site-nav-links');
	if (!btn || !panel) { return; }
	function setOpen(open) {
		nav.classList.toggle('nav-open', open);
		btn.setAttribute('aria-expanded', open ? 'true' : 'false');
		if (window.matchMedia('(max-width: 1023px)').matches) { panel.inert = !open; }
		if (open) { var firstLink = nav.querySelector('.sidebar-brand'); if (firstLink) { firstLink.focus(); } }
	}
	btn.addEventListener('click', function () {
		setOpen(!nav.classList.contains('nav-open'));
	});
	setOpen(false);
	var more = document.querySelector('.student-more-button');
	if (more) { more.addEventListener('click', function () { setOpen(!nav.classList.contains('nav-open')); }); }
	panel.addEventListener('click', function (e) {
		if (e.target.closest('a') && window.matchMedia('(max-width: 1023px)').matches) { setOpen(false); }
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && nav.classList.contains('nav-open')) {
			setOpen(false);
			btn.focus();
		} else if (e.key === 'Tab' && nav.classList.contains('nav-open')) {
			var focusable = Array.prototype.filter.call(nav.querySelectorAll('a[href], button:not([disabled])'), function (item) { return item.getClientRects().length > 0; });
			var first = focusable[0]; var last = focusable[focusable.length - 1];
			if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
			else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
		}
	});
	document.addEventListener('click', function (e) {
		if (!nav.contains(e.target) && !(btn && btn.contains(e.target)) && !(more && more.contains(e.target)) && nav.classList.contains('nav-open')) { setOpen(false); }
	});
})();
</script>
<noscript><style>.topbar-menu-toggle{display:none!important}nav.container{position:static!important;transform:none!important;height:auto!important;min-height:0!important;width:auto!important}nav.container .nav-toggle{display:none!important}nav.container .site-nav-links{display:block!important;position:static!important;transform:none!important;opacity:1!important;visibility:visible!important}</style></noscript>
<?php } ?>
