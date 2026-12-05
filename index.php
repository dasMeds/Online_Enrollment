<?php
/* Public landing page (v2.1-plv-v8): the front door for visitors without
   an account. Logged-in users are sent straight to their dashboard; the
   login form lives at login.php now.
   The page works with NO database present (fresh XAMPP before import):
   the connection is attempted here in a try/catch and every live read
   falls back to static content, so a missing database never produces a
   PHP error. */
if (!defined('APP_NO_DB')) {
	define('APP_NO_DB', true);
}
require_once __DIR__ . '/conn.php';

/* Logged-in users go straight to their dashboard. */
if (!empty($_SESSION['logcheck']) && !empty($_SESSION['type'])) {
	header('Location: ' . ($_SESSION['type'] === 'admin' ? 'Admin/adminindex.php' : 'student/studentindex.php'));
	exit;
}

/* Try a live database connection for the live sections (enrollment
   status, programs, announcements). $dbHost/$dbName/etc. come from
   conn.php; the database was renamed to plv_venezuela_enroll in v8.
   If a connection is already open (an embedding page set one up), it
   is reused instead of opening a second one. */
$landingConn = null;
if (!empty($GLOBALS['app_conn']) && $GLOBALS['app_conn'] instanceof mysqli) {
	$landingConn = $GLOBALS['app_conn'];
} else {
	try {
		$live = new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
		$live->set_charset('utf8mb4');
		$landingConn = $live;
		$GLOBALS['app_conn'] = $live;
	} catch (Throwable $exception) {
		$landingConn = null;
	}
}

/* Enrollment status + current term (live only). */
$term = null;
$enrollState = null;
try {
	if ($landingConn) {
		$term = app_current_term($landingConn);
		$enrollState = app_enrollment_open($landingConn);
	}
} catch (Throwable $exception) {
	$term = null;
	$enrollState = null;
}

/* Programs: live from courses_tbl when the DB is reachable, otherwise the
   same 10 seeded programs app_course_options() falls back to. */
$programs = app_course_options();

/* Announcements: latest 3 published; the section is hidden when there
   are none (fresh install, or nothing published). */
$announcements = array();
try {
	if ($landingConn) {
		$announcements = array_slice(app_published_announcements($landingConn), 0, 3);
	}
} catch (Throwable $exception) {
	$announcements = array();
}

$termLabel = '';
if ($term && !empty($term['semester']) && !empty($term['school_year'])) {
	$termLabel = $term['semester'] . ' ' . $term['school_year'];
}
?>
<!doctype html>
<html lang="en" class="landing-html">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>PLV &mdash; Online Enrollment | Pamantasan ng Lungsod ng Venezuela</title>
<meta name="description" content="Online Enrollment portal of the Pamantasan ng Lungsod ng Venezuela — view programs, admission requirements, and announcements, and sign in to enroll.">
<link rel="icon" type="image/png" href="assets/favicon.png">
<link href="assets/css/design.css" rel="stylesheet" type="text/css">
</head>
<body class="landing-page">
<script>document.documentElement.classList.add('js');</script>
<header class="landing-nav">
	<div class="landing-nav-inner">
		<a class="landing-nav-brand" href="#home"><span class="logo-chip"><img class="img-logo-nav" src="assets/logo.jpg" alt="PLV logo" width="46" height="46"></span><span class="brand-text"><strong>PLV</strong><small>Online Enrollment</small></span></a>
		<nav class="landing-nav-links" aria-label="Landing page navigation">
			<a href="#home">Home</a>
			<a href="#how-it-works">How it works</a>
			<a href="#programs">Programs</a>
			<a href="#admissions">Admissions</a>
			<?php if ($announcements) { ?><a href="#announcements">Announcements</a><?php } ?>
			<a href="#contact">Contact</a>
		</nav>
		<a class="landing-login" href="login.php">Log In</a>
	</div>
</header>
<main id="home">
	<section class="landing-hero">
		<div class="landing-hero-inner">
			<div class="landing-hero-copy">
				<p class="landing-hero-eyebrow">Official Online Enrollment Portal</p>
				<h1>Pamantasan ng Lungsod ng Venezuela</h1>
				<p class="landing-hero-tagline">A center of learning where every learner grows into a competent, confident, and compassionate citizen of Venezuela.</p>
				<?php if ($enrollState !== null && $termLabel !== '') { ?>
					<p class="landing-status <?php echo $enrollState['open'] ? 'landing-status-open' : 'landing-status-closed'; ?>"><span class="landing-status-dot" aria-hidden="true"></span><?php echo $enrollState['open'] ? 'Enrollment is open &mdash; ' . app_h($termLabel) : app_h($enrollState['reason'] !== '' ? $enrollState['reason'] : 'Enrollment is currently closed.'); ?></p>
				<?php } elseif ($enrollState !== null) { ?>
					<p class="landing-status <?php echo $enrollState['open'] ? 'landing-status-open' : 'landing-status-closed'; ?>"><span class="landing-status-dot" aria-hidden="true"></span><?php echo $enrollState['open'] ? 'Enrollment is open' : app_h($enrollState['reason'] !== '' ? $enrollState['reason'] : 'Enrollment is currently closed.'); ?></p>
				<?php } else { ?>
					<p class="landing-status landing-status-neutral"><span class="landing-status-dot" aria-hidden="true"></span>Enrollment information is available after sign-in &mdash; or contact the Registrar&rsquo;s Office.</p>
				<?php } ?>
				<div class="landing-hero-actions"><!-- TODO(ui): login.php is referenced by the portal but is absent from this workspace; preserve the intended authentication route. --><a class="button landing-hero-btn" href="login.php">Log in</a></div>
			</div>
			<div class="landing-seal-card"><img class="landing-hero-logo img-logo-login" src="assets/logo.jpg" alt="Pamantasan ng Lungsod ng Venezuela seal" width="132" height="132"><span>PLV</span><strong>Learning close to home</strong><small>Venezuela City University</small></div>
		</div>
	</section>

	<section class="landing-section reveal" id="how-it-works">
		<div class="landing-inner">
			<h2>How enrollment works</h2>
			<p class="landing-lead">Five clear steps from your student account to your certificate of registration.</p>
			<ol class="landing-timeline">
				<li><span class="timeline-step">01</span><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="assets/icons.svg#icon-user"></use></svg><h3>Get your account</h3><p>Visit the Registrar to receive your student sign-in.</p></li>
				<li><span class="timeline-step">02</span><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="assets/icons.svg#icon-file"></use></svg><h3>Complete your profile</h3><p>Review your details and submit required documents.</p></li>
				<li><span class="timeline-step">03</span><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="assets/icons.svg#icon-book"></use></svg><h3>Choose subjects</h3><p>Select available classes and review your schedule.</p></li>
				<li><span class="timeline-step">04</span><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="assets/icons.svg#icon-credit-card"></use></svg><h3>Submit payment</h3><p>Pay your assessment and upload the receipt.</p></li>
				<li><span class="timeline-step">05</span><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="assets/icons.svg#icon-check"></use></svg><h3>Print your COR</h3><p>Once approved, download your Certificate of Registration.</p></li>
			</ol>
		</div>
	</section>

	<section class="landing-section landing-programs reveal" id="programs">
		<div class="landing-inner">
			<h2>Programs Offered</h2>
			<p class="landing-lead">Ten undergraduate programs &mdash; pick yours, then sign in to enroll.</p>
			<div class="program-grid">
				<?php $programIndex = 0; foreach ($programs as $code => $title) { $programIndex++; ?>
				<article class="program-card reveal" style="--reveal-delay: <?php echo (($programIndex - 1) % 4) * 70; ?>ms">
					<span class="program-code"><?php echo app_h(strtoupper((string)$code)); ?></span>
					<h3><?php echo app_h($title); ?></h3>
				</article>
				<?php } ?>
			</div>
		</div>
	</section>

	<section class="landing-section reveal" id="admissions">
		<div class="landing-inner">
			<h2>Admission &amp; Enrollment</h2>
			<p class="landing-lead">What you need, and how enrollment works.</p>
			<div class="landing-cards">
				<article class="landing-card">
					<h3>Requirements</h3>
					<ul class="landing-list">
						<li>Original Form 137 (for new students)</li>
						<li>PSA birth certificate</li>
						<li>2&times;2 photo</li>
						<li>A valid email address</li>
					</ul>
				</article>
			</div>
			<p class="landing-note"><strong>Please note:</strong> student accounts are issued by the Registrar&rsquo;s Office &mdash; there is no online application form. Visit the Registrar&rsquo;s Office at 143 JAK Street, Okay, Calamba, Laguna, Philippines, or call (02) 8143-0000, Monday&ndash;Friday, 8:00 AM&ndash;4:00 PM.</p>
		</div>
	</section>

	<?php if ($announcements) { ?>
	<section class="landing-section reveal" id="announcements">
		<div class="landing-inner">
			<h2>Announcements</h2>
			<ul class="announcement-list">
				<?php foreach ($announcements as $row) { ?>
				<li><strong><?php echo app_h($row['title']); ?></strong><small><?php echo app_h(!empty($row['created_at']) ? date('M j, Y', strtotime($row['created_at'])) : ''); ?></small><p><?php echo app_h($row['body']); ?></p></li>
				<?php } ?>
			</ul>
		</div>
	</section>
	<?php } ?>

	<section class="landing-section landing-contact reveal" id="contact">
		<div class="landing-inner">
			<h2>Contact the Registrar&rsquo;s Office</h2>
			<div class="landing-contact-grid">
				<div><h3>Visit</h3><p>143 JAK Street, Okay, Calamba, Laguna, Philippines</p></div>
				<div><h3>Call</h3><p>Tel (02) 8143-0000<br>Mobile +63 917 143 0000</p></div>
				<div><h3>Email</h3><p>registrar@plv-venezuela.edu.ph</p></div>
				<div><h3>Office Hours</h3><p>Monday&ndash;Friday<br>8:00 AM&ndash;4:00 PM</p></div>
			</div>
		</div>
	</section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script>
/* Landing reveal-on-scroll (v8): sections fade and rise as they enter the
   viewport. No-JS fallback: without the .js class on <html> the sections
   are fully visible, so content is never hidden. */
(function () {
	var els = document.querySelectorAll('.landing-page .reveal');
	if (!els.length) { return; }
	if (!('IntersectionObserver' in window)) { els.forEach(function (el) { el.classList.add('in-view'); }); return; }
	var io = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			if (entry.isIntersecting) { entry.target.classList.add('in-view'); io.unobserve(entry.target); }
		});
	}, { threshold: 0.1 });
	els.forEach(function (el) { io.observe(el); });
})();
</script>
</body>
</html>
