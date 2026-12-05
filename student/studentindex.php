<?php
include('logcheck.php');
$flash = isset($_SESSION['flash_success']) ? $_SESSION['flash_success'] : '';
unset($_SESSION['flash_success']);

$latestEnrollment = null;
$latestBalance = 0.0;
$latestPaid = 0.0;
try {
	$statement = $conn->prepare('SELECT ID, status, total_amount, semester, school_year, review_note FROM student_subject s JOIN studenttbl t ON t.studnum = s.studentID WHERE t.accountID = ? ORDER BY s.created_at DESC, s.ID DESC LIMIT 1');
	$accountId = (int)$_SESSION['userID'];
	$statement->bind_param('i', $accountId);
	$statement->execute();
	$latestEnrollment = $statement->get_result()->fetch_assoc();
} catch (mysqli_sql_exception $exception) {
	try {
		$statement = $conn->prepare('SELECT ID, approved, total_amount, semester, school_year FROM student_subject s JOIN studenttbl t ON t.studnum = s.studentID WHERE t.accountID = ? ORDER BY s.created_at DESC, s.ID DESC LIMIT 1');
		$accountId = (int)$_SESSION['userID'];
		$statement->bind_param('i', $accountId);
		$statement->execute();
		$row = $statement->get_result()->fetch_assoc();
		if ($row) {
			$row['status'] = (int)$row['approved'] === 1 ? 'approved' : 'pending';
			$row['review_note'] = '';
			$latestEnrollment = $row;
		}
	} catch (mysqli_sql_exception $inner) {
		$latestEnrollment = null;
	}
}
if ($latestEnrollment) {
	$latestEnrollment['total_amount'] = isset($latestEnrollment['total_amount']) ? (float)$latestEnrollment['total_amount'] : 0.0;
	$latestPaid = app_verified_paid($conn, (int)$latestEnrollment['ID']);
	$latestBalance = max(0.0, $latestEnrollment['total_amount'] - $latestPaid);
}
$enrollmentState = app_enrollment_open($conn);
$announcements = app_published_announcements($conn);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Dashboard | PLV</title>
<link href="style.css" rel="stylesheet" type="text/css">
</head>

<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<nav class='container' aria-label="Student navigation">
<?php
include('includes/menu.php');
?>
</nav>

<main id="main">
	<div class="shell">
		<?php if ($flash !== '') { ?><p class="form-success" role="status"><?php echo app_h($flash); ?></p><?php } ?>
		<h1>Student Dashboard</h1>
		<?php if ($enrollmentState['open']) { ?><p class="enrollment-open" role="status">Enrollment is open. <a href="enroll.php">Enroll now</a>.</p><?php } else { ?><p class="enrollment-closed" role="alert"><?php echo app_h($enrollmentState['reason']); ?></p><?php } ?>
		<section class="student-progress" aria-labelledby="student-progress-heading">
			<div class="progress-heading"><div><p class="summary-eyebrow">Your enrollment</p><h2 id="student-progress-heading">Progress tracker</h2></div><?php if ($latestEnrollment) { ?><span class="status-badge <?php echo app_h(app_status_class($latestEnrollment['status'])); ?>"><?php echo app_h(app_status_label($latestEnrollment['status'])); ?></span><?php } ?></div>
			<ol class="progress-steps">
				<li class="<?php echo $latestEnrollment ? 'is-complete' : 'is-current'; ?>"><a href="studentprofile.php"><span class="progress-node">1</span><strong>Profile</strong><small><?php echo $latestEnrollment ? 'Submitted' : 'Review details'; ?></small></a></li>
				<li><a href="documents.php"><span class="progress-node">2</span><strong>Documents</strong><small>Check status</small></a></li>
				<li class="<?php echo $latestEnrollment ? 'is-complete' : 'is-current'; ?>"><a href="enroll.php"><span class="progress-node">3</span><strong>Subjects</strong><small><?php echo $latestEnrollment ? 'Submitted' : 'Choose classes'; ?></small></a></li>
				<li class="<?php echo $latestEnrollment && $latestEnrollment['status'] === 'approved' ? 'is-complete' : ($latestEnrollment && $latestEnrollment['status'] === 'pending' ? 'is-current' : ''); ?>"><a href="enrollmenthistory.php"><span class="progress-node">4</span><strong>Approval</strong><small><?php echo $latestEnrollment ? app_h(app_status_label($latestEnrollment['status'])) : 'After review'; ?></small></a></li>
				<li class="<?php echo $latestEnrollment && $latestBalance <= 0 ? 'is-complete' : ''; ?>"><a href="assessment.php<?php echo $latestEnrollment ? '?id=' . (int)$latestEnrollment['ID'] : ''; ?>"><span class="progress-node">5</span><strong>Payment</strong><small><?php echo $latestEnrollment && $latestBalance <= 0 ? 'Balance clear' : ($latestEnrollment ? 'Balance due' : 'After approval'); ?></small></a></li>
				<li class="<?php echo $latestEnrollment && $latestEnrollment['status'] === 'approved' ? 'is-complete' : ''; ?>"><?php if ($latestEnrollment && $latestEnrollment['status'] === 'approved') { ?><a href="cor.php?id=<?php echo (int)$latestEnrollment['ID']; ?>"><?php } ?><span class="progress-node">6</span><strong>Print COR</strong><small><?php echo $latestEnrollment && $latestEnrollment['status'] === 'approved' ? 'Ready' : 'After approval'; ?></small><?php if ($latestEnrollment && $latestEnrollment['status'] === 'approved') { ?></a><?php } ?></li>
			</ol>
		</section>
		<?php if ($latestEnrollment) { ?>
		<section class="enrollment-stats" aria-label="My latest enrollment">
			<div class="stat-card"><span>Latest enrollment</span><strong><?php echo app_h(app_status_label($latestEnrollment['status'])); ?></strong></div>
			<div class="stat-card"><span>Term</span><strong><?php echo app_h($latestEnrollment['semester'] . ' ' . $latestEnrollment['school_year']); ?></strong></div>
			<div class="stat-card"><span>Total amount</span><strong>&#8369;<?php echo number_format($latestEnrollment['total_amount'], 2); ?></strong></div>
			<div class="stat-card"><span>Balance</span><strong>&#8369;<?php echo number_format($latestBalance, 2); ?></strong></div>
		</section>
		<?php if (!empty($latestEnrollment['review_note'])) { ?><p class="form-error" role="alert"><strong>Registrar note:</strong> <?php echo app_h($latestEnrollment['review_note']); ?></p><?php } ?>
		<p><a class="button" href="enrollmenthistory.php">View enrollment history</a> <a class="button" href="assessment.php?id=<?php echo (int)$latestEnrollment['ID']; ?>">View assessment</a>
		<?php if ($latestEnrollment['status'] === 'approved') { ?><a class="button" href="cor.php?id=<?php echo (int)$latestEnrollment['ID']; ?>">Print Certificate of Registration</a><?php } ?>
		<?php if ($latestEnrollment['status'] === 'rejected') { ?><a class="button" href="enroll.php?semester=<?php echo app_h(urlencode($latestEnrollment['semester'])); ?>">Submit a corrected form</a><?php } ?></p>
		<?php } else { ?>
		<section class="enrollment-stats" aria-label="My latest enrollment">
			<div class="stat-card"><span>Latest enrollment</span><strong>Not started</strong></div>
			<div class="stat-card"><span>Term</span><strong><?php echo app_h($enrollmentState['term_label'] ?? 'Current term'); ?></strong></div>
			<div class="stat-card"><span>Total amount</span><strong>&mdash;</strong></div>
			<div class="stat-card"><span>Balance</span><strong>&mdash;</strong></div>
		</section>
		<p>You have not submitted an enrollment form yet.</p>
		<p><a class="button" href="enroll.php">Start enrollment</a></p>
		<?php } ?>
		<section class="next-step-card" aria-labelledby="next-step-heading">
			<div><p class="summary-eyebrow">Next step</p><h2 id="next-step-heading"><?php if (!$latestEnrollment) { ?>Choose your subjects<?php } elseif ($latestEnrollment['status'] === 'rejected') { ?>Update your enrollment form<?php } elseif ($latestEnrollment['status'] === 'approved' && $latestBalance > 0) { ?>Complete your payment<?php } elseif ($latestEnrollment['status'] === 'approved') { ?>Your registration is ready<?php } else { ?>Check your enrollment status<?php } ?></h2>
			<p><?php if (!$latestEnrollment) { ?>Start by choosing the subjects available for your course.<?php } elseif ($latestEnrollment['status'] === 'rejected') { ?>Review the registrar note, then submit a corrected form.<?php } elseif ($latestEnrollment['status'] === 'approved' && $latestBalance > 0) { ?>Your balance is &#8369;<?php echo number_format($latestBalance, 2); ?>.<?php } elseif ($latestEnrollment['status'] === 'approved') { ?>Your Certificate of Registration is ready to print.<?php } else { ?>Your form is with the registrar for review.<?php } ?></p></div>
			<?php if (!$latestEnrollment) { ?><a class="button" href="enroll.php">Choose subjects</a><?php } elseif ($latestEnrollment['status'] === 'rejected') { ?><a class="button" href="enroll.php">Correct enrollment</a><?php } elseif ($latestEnrollment['status'] === 'approved' && $latestBalance > 0) { ?><a class="button" href="assessment.php?id=<?php echo (int)$latestEnrollment['ID']; ?>">Review assessment</a><?php } elseif ($latestEnrollment['status'] === 'approved') { ?><a class="button" href="cor.php?id=<?php echo (int)$latestEnrollment['ID']; ?>">Print COR</a><?php } else { ?><a class="button" href="enrollmenthistory.php">View status</a><?php } ?>
		</section>
		<section class="welcome-banner" aria-label="Welcome">
			<img class="img-banner" src="../assets/photos/classroom.jpg" alt="A teacher addressing students in a PLV classroom">
			<div class="welcome-banner-text"><p class="welcome-eyebrow">Pamantasan ng Lungsod ng Venezuela</p><h2>Welcome, Student</h2><p>143 JAK Street, Okay, Calamba, Laguna, Philippines</p></div>
		</section>
		<?php if ($announcements) { ?>
		<h2>Announcements</h2>
		<ul class="announcement-list">
			<?php foreach ($announcements as $row) { ?>
			<li><strong><?php echo app_h($row['title']); ?></strong><small><?php echo app_h($row['created_at'] ? date('M j, Y', strtotime($row['created_at'])) : ''); ?></small><p><?php echo app_h($row['body']); ?></p></li>
			<?php } ?>
		</ul>
		<?php } ?>
		<div class="dashboard-boxes">
		<!-- Box -->
		<div class="box">
			<h2>Welcome Student</h2>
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
								<img src="../assets/photos/study-notes.jpg" class="img-thumb" width="144" height="96" alt="A PLV student writing notes beside an open textbook">
							</div>
							<div class="post-data">
								<h5>Enrollment Updates | 2026</h5>
								<p>Review your profile, choose available subjects, and check the status of your enrollment forms.</p>
							</div>
							<div class="cl">&nbsp;</div>
						</li>
					</ul>
				</div>
				<!-- /News -->
			</div>
			<div class="buttons">
				<a href="enroll.php" class="button"><span>View enrollment options</span></a>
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
								<img src="../assets/photos/lecture.jpg" class="img-thumb" width="144" height="96" alt="A lecture at PLV">
								<img src="../assets/photos/campus-hall.jpg" class="img-thumb" width="144" height="96" alt="Students in the PLV campus hall">
							</div>
			</div>
		</div>
		<!-- /Box -->
		</div><!-- /dashboard-boxes -->
		<figure class="campus-life">
			<img class="img-campus" src="../assets/photos/computer-lab.jpg" alt="Students working at computers in a PLV computer laboratory">
			<figcaption>Campus life — students at work in a computer laboratory.</figcaption>
		</figure>
		<div class="cl">&nbsp;</div>
	</div>
</main>
<!-- /Main -->

<?php include __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
