<?php
/* Shared site footer (clean v2.1-plv-v5): brand + contact + quick links.
   Admin copy — asset prefix "../assets/", quick links are the admin menu
   (via menu2.php, footer context: plain link list, no hamburger/script).
   The contact info below is invented placeholder data for the fictional
   school — to change it, edit this file and the matching root/student
   copies. */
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
		var wrap = table.closest('.table-wrap');
		if (wrap) {
			var label = document.createElement('label'); label.className = 'table-local-search';
			var input = document.createElement('input'); input.type = 'search'; input.setAttribute('aria-label', 'Search ' + headings[0].textContent.trim() + ' table'); input.placeholder = 'Search visible records';
			var count = document.createElement('span'); count.setAttribute('aria-live', 'polite');
			label.appendChild(input); label.appendChild(count); wrap.parentNode.insertBefore(label, wrap);
			var rows = Array.prototype.slice.call(table.querySelectorAll('tbody tr'));
			function updateTableSearch() {
				var query = input.value.trim().toLowerCase(); var visible = 0;
				rows.forEach(function (row) { var match = row.textContent.toLowerCase().indexOf(query) !== -1; row.hidden = !match; visible += match ? 1 : 0; });
				count.textContent = query ? visible + ' matching records' : rows.length + ' records';
			}
			input.addEventListener('input', updateTableSearch); updateTableSearch();
		}
	});
})();
</script>
