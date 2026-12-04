<?php $appCurrentPage = basename($_SERVER['SCRIPT_NAME'] ?? ''); ?>
<div class="site-nav-bar">
	<div class="nav-brand">
		<span class="logo-chip"><img class="img-logo-nav" src="../assets/logo.jpg" alt="PLV logo" width="46" height="46"></span>
		<span class="brand-text"><strong>PLV</strong><small>ONLINE ENROLLMENT</small></span>
	</div>
	<p class="sidebar-role">Student workspace</p>
	<button type="button" class="nav-toggle" aria-expanded="false" aria-controls="site-nav-links"><span class="nav-toggle-icon" aria-hidden="true">&#9776;</span><span class="nav-toggle-text">Menu</span></button>
	<ul class="site-nav-links" id="site-nav-links">
		<li class="nav-section">Overview</li>
		<li class="nav-item"><a class="nav-link<?php echo $appCurrentPage === 'studentindex.php' ? ' active' : ''; ?>" href="studentindex.php"><svg class="nav-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-dashboard"/></svg>Dashboard</a></li>
		<li class="nav-section">Enrollment</li>
		<li class="nav-item"><a class="nav-link<?php echo $appCurrentPage === 'enroll.php' ? ' active' : ''; ?>" href="enroll.php"><svg class="nav-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-enroll"/></svg>Enroll Now</a></li>
		<li class="nav-item"><a class="nav-link<?php echo $appCurrentPage === 'enrollmenthistory.php' ? ' active' : ''; ?>" href="enrollmenthistory.php"><svg class="nav-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-history"/></svg>Enrollment History</a></li>
		<li class="nav-item"><a class="nav-link<?php echo $appCurrentPage === 'assessment.php' ? ' active' : ''; ?>" href="assessment.php"><svg class="nav-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-money"/></svg>Assessment &amp; Payments</a></li>
		<li class="nav-section">My Account</li>
		<li class="nav-item"><a class="nav-link<?php echo $appCurrentPage === 'studentprofile.php' ? ' active' : ''; ?>" href="studentprofile.php"><svg class="nav-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-profile"/></svg>Profile</a></li>
		<li class="nav-item"><a class="nav-link<?php echo $appCurrentPage === 'documents.php' ? ' active' : ''; ?>" href="documents.php"><svg class="nav-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-document"/></svg>My Documents</a></li>
		<li class="nav-item"><a class="nav-link<?php echo $appCurrentPage === 'notifications.php' ? ' active' : ''; ?>" href="notifications.php"><svg class="nav-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-bell"/></svg>Notifications<?php $appUnread = app_unread_notifications($conn, (int)$_SESSION['userID']); if ($appUnread > 0) { echo ' <span class="badge badge-blue">' . $appUnread . '</span>'; } ?></a></li>
		<li class="nav-item"><a class="nav-link<?php echo $appCurrentPage === 'changepass.php' ? ' active' : ''; ?>" href="changepass.php"><svg class="nav-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-settings"/></svg>Change Password</a></li>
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
