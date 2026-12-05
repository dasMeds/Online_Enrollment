<?php
/* Shared site footer (clean v2.1-plv-v5): brand + contact + quick links.
   Student copy — asset prefix "../assets/", quick links are the student
   menu (via menu2.php, footer context: plain link list, no hamburger/
   script). The contact info below is invented placeholder data for the
   fictional school — to change it, edit this file and the matching
   root/admin copies. */
?>
<footer class="site-footer">
	<div class="site-footer-inner">
		<div class="site-footer-col site-footer-brand">
			<p class="site-footer-logo"><span class="logo-chip"><img class="img-logo-footer" src="../assets/logo.jpg" alt="PLV logo" width="56" height="56"></span><span class="brand-text"><strong>Pamantasan ng Lungsod ng Venezuela</strong><small>Online Enrollment</small></span></p>
			<p class="site-footer-tagline">A center of learning where every learner grows into a competent, confident, and compassionate citizen of Venezuela.</p>
		</div>
		<div class="site-footer-col">
			<h3>Contact</h3>
			<address>
				Registrar&rsquo;s Office<br>
				143 JAK Street, Okay, Calamba, Laguna, Philippines<br>
				Tel (02) 8143-0000<br>
				Mobile +63 917 143 0000<br>
				Email registrar@plv-venezuela.edu.ph<br>
				Office hours: Monday&ndash;Friday, 8:00 AM&ndash;4:00 PM
			</address>
		</div>
		<div class="site-footer-col">
			<h3>Quick Links</h3>
			<?php include __DIR__ . '/menu2.php'; ?>
		</div>
	</div>
	<div class="site-footer-bottom">
		<p>Copyright 2026 | Pamantasan ng Lungsod ng Venezuela &mdash; Online Enrollment | 143 JAK Street, Okay, Calamba, Laguna, Philippines</p>
	</div>
</footer>
<script>
(function () {
	document.querySelectorAll('.table-wrap table').forEach(function (table) {
		var headings = table.querySelectorAll('thead th');
		if (!headings.length) { return; }
		table.classList.add('responsive-table');
		table.querySelectorAll('tbody tr').forEach(function (row) {
			Array.prototype.forEach.call(row.cells, function (cell, index) {
				if (cell.colSpan === 1 && headings[index]) { cell.setAttribute('data-label', headings[index].textContent.trim()); }
			});
		});
	});
})();
</script>
