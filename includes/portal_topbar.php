<?php
$portalRole = isset($_SESSION['type']) && $_SESSION['type'] === 'admin' ? 'Administrator' : 'Student';
$portalProfileHref = $portalRole === 'Administrator' ? 'adminedit.php' : 'studentprofile.php';
$portalPasswordHref = $portalRole === 'Administrator' ? 'adminedit.php' : 'changepass.php';
$portalUsername = isset($_SESSION['username']) && is_string($_SESSION['username']) ? $_SESSION['username'] : 'Account';
$portalInitial = strtoupper(substr($portalUsername, 0, 1));
$portalPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$portalTitles = array(
	'adminindex.php' => 'Overview', 'studentindex.php' => 'Dashboard',
	'userreg.php' => 'Students', 'subjectreg.php' => 'Subjects', 'sectionreg.php' => 'Sections',
	'schedreg.php' => 'Schedules', 'enrollment_settings.php' => 'Enrollment settings',
	'payments.php' => 'Payments', 'documents.php' => 'Documents', 'report.php' => 'Enrollment report',
	'audit.php' => 'Audit log', 'studentprofile.php' => 'Profile', 'enroll.php' => 'Enroll',
	'enrollmenthistory.php' => 'Enrollment history', 'assessment.php' => 'Assessment & payments',
	'notifications.php' => 'Notifications', 'changepass.php' => 'Change password', 'adminedit.php' => 'Account settings'
);
$portalPageTitle = isset($portalTitles[$portalPage]) ? $portalTitles[$portalPage] : 'Online Enrollment';
$portalUnread = function_exists('app_unread_notifications') && isset($conn) ? app_unread_notifications($conn, (int)$_SESSION['userID']) : 0;
?>
<header class="portal-topbar">
	<button type="button" class="topbar-menu-toggle" title="Open navigation" aria-expanded="false" aria-controls="site-nav-links" aria-label="Open navigation"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="../assets/icons.svg#icon-menu"></use></svg></button>
	<div class="portal-topbar-title">
		<span>PLV PORTAL / <?php echo app_h($portalRole); ?></span>
		<strong><?php echo app_h($portalPageTitle); ?></strong>
	</div>
	<div class="portal-topbar-actions">
		<a class="topbar-notifications" href="notifications.php" aria-label="Notifications<?php echo $portalUnread > 0 ? ', ' . $portalUnread . ' unread' : ''; ?>">
			<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="../assets/icons.svg#icon-bell"></use></svg>
			<span class="topbar-notification-label">Notifications</span>
			<?php if ($portalUnread > 0) { ?><span class="topbar-count" aria-live="polite"><?php echo (int)$portalUnread; ?></span><?php } ?>
		</a>
		<details class="topbar-account">
			<summary class="topbar-profile">
				<span class="topbar-avatar" aria-hidden="true"><?php echo app_h($portalInitial); ?></span>
				<span class="topbar-user-copy"><strong><?php echo app_h($portalUsername); ?></strong><small><?php echo app_h($portalRole); ?></small></span>
			</summary>
			<div class="topbar-account-menu">
				<a href="<?php echo app_h($portalProfileHref); ?>">Profile</a>
				<a href="<?php echo app_h($portalPasswordHref); ?>"><?php echo $portalRole === 'Student' ? 'Change password' : 'Account settings'; ?></a>
				<form method="post" action="../logout.php" class="logout-form"><input type="hidden" name="csrf_token" value="<?php echo app_h(app_csrf_token()); ?>"><button type="submit" class="button-ghost">Log out</button></form>
			</div>
		</details>
	</div>
</header>
<?php if ($portalRole === 'Student') { ?>
<div class="student-bottom-nav" role="navigation" aria-label="Student shortcuts">
	<a href="studentindex.php"<?php echo $portalPage === 'studentindex.php' ? ' aria-current="page"' : ''; ?>><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="../assets/icons.svg#icon-grid"></use></svg><span>Home</span></a>
	<a href="enroll.php"<?php echo $portalPage === 'enroll.php' ? ' aria-current="page"' : ''; ?>><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="../assets/icons.svg#icon-book"></use></svg><span>Enroll</span></a>
	<a href="assessment.php"<?php echo $portalPage === 'assessment.php' ? ' aria-current="page"' : ''; ?>><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="../assets/icons.svg#icon-credit-card"></use></svg><span>Payments</span></a>
	<a href="documents.php"<?php echo $portalPage === 'documents.php' ? ' aria-current="page"' : ''; ?>><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="../assets/icons.svg#icon-file"></use></svg><span>Docs</span></a>
	<button type="button" class="student-more-button" title="More navigation" aria-label="More navigation"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="../assets/icons.svg#icon-more"></use></svg><span>More</span></button>
</div>
<?php } ?>
