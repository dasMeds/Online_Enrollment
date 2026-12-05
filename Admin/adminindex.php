<?php
include('logcheck.php');
$flash = isset($_SESSION['flash_success']) ? $_SESSION['flash_success'] : '';
unset($_SESSION['flash_success']);

function admin_stat($conn, $query, $fallbackQuery = '')
{
	try {
		$result = $conn->query($query);
		$row = $result->fetch_assoc();
		return $row ? (float)array_values($row)[0] : 0;
	} catch (mysqli_sql_exception $exception) {
		if ($fallbackQuery !== '') {
			try {
				$result = $conn->query($fallbackQuery);
				$row = $result->fetch_assoc();
				return $row ? (float)array_values($row)[0] : 0;
			} catch (mysqli_sql_exception $inner) {
				return 0;
			}
		}
		return 0;
	}
}

$studentCount = (int)admin_stat($conn, 'SELECT COUNT(*) FROM studenttbl');
$pendingCount = (int)admin_stat($conn, "SELECT COUNT(*) FROM student_subject WHERE status = 'pending'", 'SELECT COUNT(*) FROM student_subject WHERE approved = 0');
$approvedCount = (int)admin_stat($conn, "SELECT COUNT(*) FROM student_subject WHERE status = 'approved'", 'SELECT COUNT(*) FROM student_subject WHERE approved = 1');
$rejectedCount = (int)admin_stat($conn, "SELECT COUNT(*) FROM student_subject WHERE status = 'rejected'");
$paymentsPending = (int)admin_stat($conn, "SELECT COUNT(*) FROM enrollment_payments WHERE status = 'pending'");
$documentsPending = (int)admin_stat($conn, "SELECT COUNT(*) FROM student_documents WHERE status = 'pending'");
$verifiedTotal = admin_stat($conn, "SELECT COALESCE(SUM(amount), 0) FROM enrollment_payments WHERE status = 'verified'");
$decisionTotal = max(1, $pendingCount + $approvedCount + $rejectedCount);
$enrollmentState = app_enrollment_open($conn);
$announcements = app_published_announcements($conn);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Administrator Dashboard | PLV</title>
<link href="style.css" rel="stylesheet" type="text/css">
</head>

<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<nav class='container' aria-label="Administrator navigation">
<?php
include('includes/menu1.php');
?>
</nav>

<main id="main">
	<div class="shell">
		<?php if ($flash !== '') { ?><p class="form-success" role="status"><?php echo app_h($flash); ?></p><?php } ?>
		<h1>Administrator Dashboard</h1>
		<section class="welcome-banner" aria-label="Welcome">
			<img class="img-banner" src="../assets/photos/lecture.jpg" alt="Students attending a lecture at PLV">
			<div class="welcome-banner-text">
				<p class="welcome-eyebrow">Pamantasan ng Lungsod ng Venezuela</p>
				<h2>Welcome, Administrator</h2>
				<p>143 JAK Street, Okay, Calamba, Laguna, Philippines</p>
			</div>
		</section>
		<?php if ($enrollmentState['open']) { ?><p class="enrollment-open" role="status">Enrollment is open.</p><?php } else { ?><p class="enrollment-closed" role="alert"><?php echo app_h($enrollmentState['reason']); ?> Change this in <a href="enrollment_settings.php">Enrollment Settings</a>.</p><?php } ?>
		<section class="enrollment-stats" aria-label="Enrollment summary">
			<a class="stat-card stat-card-link" href="userreg.php" aria-label="Manage <?php echo (int)$studentCount; ?> students"><span>Students</span><strong><?php echo (int)$studentCount; ?></strong></a>
			<a class="stat-card stat-card-link" href="report.php" aria-label="Review <?php echo (int)$pendingCount; ?> pending enrollments"><span>Pending enrollments</span><strong><?php echo (int)$pendingCount; ?></strong></a>
			<a class="stat-card stat-card-link" href="report.php" aria-label="View <?php echo (int)$approvedCount; ?> approved enrollments"><span>Approved enrollments</span><strong><?php echo (int)$approvedCount; ?></strong></a>
			<a class="stat-card stat-card-link" href="report.php" aria-label="View <?php echo (int)$rejectedCount; ?> rejected enrollments"><span>Rejected enrollments</span><strong><?php echo (int)$rejectedCount; ?></strong></a>
			<a class="stat-card stat-card-link" href="payments.php" aria-label="Verify <?php echo (int)$paymentsPending; ?> payments"><span>Payments awaiting verification</span><strong><?php echo (int)$paymentsPending; ?></strong></a>
			<a class="stat-card stat-card-link" href="documents.php" aria-label="Verify <?php echo (int)$documentsPending; ?> documents"><span>Documents awaiting verification</span><strong><?php echo (int)$documentsPending; ?></strong></a>
			<a class="stat-card stat-card-link" href="payments.php" aria-label="Review verified collections of <?php echo app_h(number_format($verifiedTotal, 2)); ?> pesos"><span>Verified collections</span><strong>&#8369;<?php echo number_format($verifiedTotal, 2); ?></strong></a>
		</section>
		<section class="attention-queue" aria-labelledby="attention-heading">
			<div><p class="summary-eyebrow">Priority queue</p><h2 id="attention-heading">Needs attention</h2></div>
			<ul>
				<li><a href="report.php"><span class="attention-indicator"></span><strong>Enrollment reviews</strong><span><?php echo (int)$pendingCount; ?> pending</span><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></a></li>
				<li><a href="payments.php"><span class="attention-indicator attention-warning"></span><strong>Payment verification</strong><span><?php echo (int)$paymentsPending; ?> pending</span><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></a></li>
				<li><a href="documents.php"><span class="attention-indicator attention-info"></span><strong>Document review</strong><span><?php echo (int)$documentsPending; ?> pending</span><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></a></li>
			</ul>
		</section>
		<section class="admin-chart-grid" aria-label="Enrollment and verification overview">
			<article class="chart-panel">
				<h2>Enrollment decisions</h2>
				<div class="decision-donut" aria-hidden="true" style="--pending-share: <?php echo round($pendingCount / $decisionTotal * 100, 1); ?>%; --approved-share: <?php echo round($approvedCount / $decisionTotal * 100, 1); ?>%;"><span><?php echo $pendingCount + $approvedCount + $rejectedCount; ?><small>records</small></span></div>
				<ul class="chart-legend"><li><span class="legend-pending"></span>Pending <strong><?php echo (int)$pendingCount; ?></strong></li><li><span class="legend-approved"></span>Approved <strong><?php echo (int)$approvedCount; ?></strong></li><li><span class="legend-rejected"></span>Rejected <strong><?php echo (int)$rejectedCount; ?></strong></li></ul>
			</article>
			<article class="chart-panel"><h2>Verification queue</h2><ul class="queue-bars" aria-label="Pending items: <?php echo (int)$paymentsPending; ?> payments and <?php echo (int)$documentsPending; ?> documents">
				<li><span>Payments</span><span class="bar-track" aria-hidden="true"><span style="--bar-value: <?php echo round($paymentsPending / max(1, max($paymentsPending, $documentsPending)) * 100, 1); ?>%"></span></span><strong><?php echo (int)$paymentsPending; ?></strong></li>
				<li><span>Documents</span><span class="bar-track" aria-hidden="true"><span style="--bar-value: <?php echo round($documentsPending / max(1, max($paymentsPending, $documentsPending)) * 100, 1); ?>%"></span></span><strong><?php echo (int)$documentsPending; ?></strong></li>
			</ul></article>
		</section>
		<?php if ($announcements) { ?>
		<h2>Published announcements</h2>
		<ul class="announcement-list">
			<?php foreach ($announcements as $row) { ?>
			<li><strong><?php echo app_h($row['title']); ?></strong><small><?php echo app_h($row['created_at'] ? date('M j, Y', strtotime($row['created_at'])) : ''); ?></small><p><?php echo app_h($row['body']); ?></p></li>
			<?php } ?>
		</ul>
		<?php } ?>
		<div class="dashboard-boxes">
		<!-- Box -->
		<div class="box">
			<h2>Welcome to Admin</h2>
			<div class="entry">
				<p><strong>Pamantasan ng Lungsod ng Venezuela</strong></p>
				<p><strong>Vision:</strong> A center of learning where every learner grows into a competent, confident, and compassionate citizen of Venezuela.</p>
				<p><strong>Mission:</strong> To provide accessible, quality education that builds skill, character, and a love of learning in every student.</p>
			</div>
		</div>
		<!-- /Box -->
		<!-- Box -->
		<div class="box">
			<h2>Latest Events</h2>
			<div class="entry">
				<!-- News -->
				<div class="news">
					<ul>
						<li>
							<div class="post-image">
								<img src="../assets/photos/students.jpg" class="img-thumb" width="144" height="96" alt="Students in class at PLV">
							</div>
							<div class="post-data">
								<h5>Academic Year 2026-2027</h5>
								<p>Check with the registrar for current academic announcements and enrollment dates.</p>
							</div>
							<div class="cl">&nbsp;</div>
						</li>
						<li class="last">
							<div class="post-image">
								<img src="../assets/photos/campus-hall.jpg" class="img-thumb" width="144" height="96" alt="Students in the PLV campus hall">
							</div>
							<div class="post-data">
								<h5>Enrollment Updates | 2026</h5>
								<p>Use the administrator tools to review student accounts, schedules, and submitted enrollment forms.</p>
							</div>
							<div class="cl">&nbsp;</div>
						</li>
					</ul>
				</div>
				<!-- /News -->
			</div>
			<div class="buttons">
				<a href="report.php" class="button"><span>View enrollment report</span></a>
			</div>
		</div>
		<!-- /Box -->
		<!-- Box -->
		<div class="box last-box">
			<h2>Programs</h2>
			<div class="entry bullet-list">
				<ul>
<?php foreach (app_course_options() as $appCourseCode => $appCourseTitle): ?>
					<li><?php echo app_h(strtoupper($appCourseCode)); ?> &mdash; <?php echo app_h($appCourseTitle); ?></li>
<?php endforeach; ?>
				</ul>
				<div class="post-image">
								<img src="../assets/photos/study-notes.jpg" class="img-thumb" width="144" height="96" alt="A PLV student writing notes beside an open textbook">
								<img src="../assets/photos/computer-lab.jpg" class="img-thumb" width="144" height="96" alt="Students in the PLV computer laboratory">
							</div>
			</div>
		</div>
		<!-- /Box -->
		</div><!-- /dashboard-boxes -->
		<div class="cl">&nbsp;</div>
	</div>
</main>
<!-- /Main -->

<?php include __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
