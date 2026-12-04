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

<nav class='container'>
<?php
include('includes/menu.php');
?>
</nav>

<div id="main">
	<div class="shell">
		<?php if ($flash !== '') { ?><p class="form-success" role="status"><?php echo app_h($flash); ?></p><?php } ?>
		<h1>Student Dashboard</h1>
		<section class="welcome-banner" aria-label="Welcome">
			<img class="img-banner" src="../assets/photos/classroom.jpg" alt="A teacher addressing students in a PLV classroom">
			<div class="welcome-banner-text">
				<p class="welcome-eyebrow">Pamantasan ng Lungsod ng Venezuela</p>
				<h2>Welcome, Student</h2>
				<p>143 JAK Street, Okay, Calamba, Laguna, Philippines</p>
			</div>
		</section>
		<?php if ($enrollmentState['open']) { ?><p class="enrollment-open" role="status">Enrollment is open. <a href="enroll.php">Enroll now</a>.</p><?php } else { ?><p class="enrollment-closed" role="alert"><?php echo app_h($enrollmentState['reason']); ?></p><?php } ?>
		<?php if ($latestEnrollment) { ?>
		<section class="enrollment-stats" aria-label="My latest enrollment">
			<div class="stat-card"><span>Latest enrollment</span><strong><?php echo app_h(app_status_label($latestEnrollment['status'])); ?></strong><svg class="stat-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-history"/></svg></div>
			<div class="stat-card"><span>Term</span><strong><?php echo app_h($latestEnrollment['semester'] . ' ' . $latestEnrollment['school_year']); ?></strong><svg class="stat-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-calendar"/></svg></div>
			<div class="stat-card"><span>Total amount</span><strong class="money-value">&#8369;<?php echo number_format($latestEnrollment['total_amount'], 2); ?></strong><svg class="stat-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-money"/></svg></div>
			<div class="stat-card"><span>Balance</span><strong class="money-value">&#8369;<?php echo number_format($latestBalance, 2); ?></strong><svg class="stat-icon" aria-hidden="true"><use href="../assets/icons.svg#nav-money"/></svg></div>
		</section>
		<?php if (!empty($latestEnrollment['review_note'])) { ?><p class="form-error" role="alert"><strong>Registrar note:</strong> <?php echo app_h($latestEnrollment['review_note']); ?></p><?php } ?>
		<p><a class="button" href="enrollmenthistory.php">View enrollment history</a> <a class="button" href="assessment.php?id=<?php echo (int)$latestEnrollment['ID']; ?>">View assessment</a>
		<?php if ($latestEnrollment['status'] === 'approved') { ?><a class="button" href="cor.php?id=<?php echo (int)$latestEnrollment['ID']; ?>">Print Certificate of Registration</a><?php } ?>
		<?php if ($latestEnrollment['status'] === 'rejected') { ?><a class="button" href="enroll.php?semester=<?php echo app_h(urlencode($latestEnrollment['semester'])); ?>">Submit a corrected form</a><?php } ?></p>
		<?php } else { ?>
		<p>You have not submitted an enrollment form yet.</p>
		<p><a class="button" href="enroll.php">Start enrollment</a></p>
		<?php } ?>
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
  <div><br></div>
</div>
<!-- /Main -->

<?php include __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
