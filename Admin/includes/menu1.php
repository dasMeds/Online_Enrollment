<?php $appCurrentPage = basename($_SERVER['SCRIPT_NAME'] ?? ''); ?>
<div class="site-nav-bar">
	<div class="nav-brand">
		<span class="logo-chip"><img class="img-logo-nav" src="../assets/logo.jpg" alt="PLV logo" width="46" height="46"></span>
		<span class="brand-text"><strong>PLV</strong><small>ONLINE ENROLLMENT</small></span>
	</div>
	<p class="sidebar-role">Administrator workspace</p>
	<button type="button" class="nav-toggle" aria-expanded="false" aria-controls="site-nav-links"><span class="nav-toggle-icon" aria-hidden="true">&#9776;</span><span class="nav-toggle-text">Menu</span></button>
	<ul class="site-nav-links" id="site-nav-links">
		<li class="nav-section">Overview</li>
		<li class="nav-item"><a href="adminindex.php" class="nav-link<?php echo $appCurrentPage === 'adminindex.php' ? ' active' : ''; ?>"><svg class="nav-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-dashboard"/></svg>Dashboard</a></li>
		<li class="nav-item"><a href="report.php" class="nav-link<?php echo $appCurrentPage === 'report.php' ? ' active' : ''; ?>"><svg class="nav-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-report"/></svg>Enrollment Report</a></li>
		<li class="nav-section">Student Services</li>
		<li class="nav-item"><a href="userreg.php" class="nav-link<?php echo $appCurrentPage === 'userreg.php' ? ' active' : ''; ?>"><svg class="nav-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-users"/></svg>Manage Students</a></li>
		<li class="nav-item"><a href="payments.php" class="nav-link<?php echo $appCurrentPage === 'payments.php' ? ' active' : ''; ?>"><svg class="nav-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-money"/></svg>Payments</a></li>
		<li class="nav-item"><a href="documents.php" class="nav-link<?php echo $appCurrentPage === 'documents.php' ? ' active' : ''; ?>"><svg class="nav-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-document"/></svg>Documents</a></li>
		<li class="nav-section">Academic Setup</li>
		<li class="nav-item"><a href="subjectreg.php" class="nav-link<?php echo $appCurrentPage === 'subjectreg.php' ? ' active' : ''; ?>"><svg class="nav-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-subject"/></svg>Subjects</a></li>
		<li class="nav-item"><a href="sectionreg.php" class="nav-link<?php echo $appCurrentPage === 'sectionreg.php' ? ' active' : ''; ?>"><svg class="nav-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-sections"/></svg>Sections</a></li>
		<li class="nav-item"><a href="schedreg.php" class="nav-link<?php echo $appCurrentPage === 'schedreg.php' ? ' active' : ''; ?>"><svg class="nav-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-calendar"/></svg>Schedules</a></li>
		<li class="nav-section">Administration</li>
		<li class="nav-item"><a href="enrollment_settings.php" class="nav-link<?php echo $appCurrentPage === 'enrollment_settings.php' ? ' active' : ''; ?>"><svg class="nav-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-settings"/></svg>Enrollment Settings</a></li>
		<li class="nav-item"><a href="notifications.php" class="nav-link<?php echo $appCurrentPage === 'notifications.php' ? ' active' : ''; ?>"><svg class="nav-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-bell"/></svg>Notifications<?php $appUnread = app_unread_notifications($conn, (int)$_SESSION['userID']); if ($appUnread > 0) { echo ' <span class="badge badge-blue">' . $appUnread . '</span>'; } ?></a></li>
		<li class="nav-item"><a href="audit.php" class="nav-link<?php echo $appCurrentPage === 'audit.php' ? ' active' : ''; ?>"><svg class="nav-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-audit"/></svg>Audit Log</a></li>
		<li class="nav-item nav-logout"><form method="post" action="../logout.php" class="logout-form"><input type="hidden" name="csrf_token" value="<?php echo app_h(app_csrf_token()); ?>"><button type="submit" class="nav-link"><svg class="nav-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-logout"/></svg>Log Out</button></form></li>
	</ul>
</div>
<script>
(function () {
	var nav = document.querySelector('nav.container');
	var button = nav && nav.querySelector('.nav-toggle');
	if (!nav || !button) { return; }
	button.addEventListener('click', function () {
		var isOpen = nav.classList.toggle('nav-open');
		button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
	});
	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && nav.classList.contains('nav-open')) {
			nav.classList.remove('nav-open');
			button.setAttribute('aria-expanded', 'false');
			button.focus();
		}
	});
})();
</script>
<noscript><style>nav.container .nav-toggle{display:none !important;}nav.container ul.site-nav-links{display:flex !important;}</style></noscript>
