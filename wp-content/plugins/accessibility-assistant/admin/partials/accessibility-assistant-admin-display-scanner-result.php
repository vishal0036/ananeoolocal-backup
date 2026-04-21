<?php
if (!defined('ABSPATH')) {
	exit;
}

?>

<div class="cc-aa-user-admin">
	<div class="cc-aa-user-admin-header d-flex flex-wrap flex-content-space-between ">
		<div class="cc-aa-user-admin-header-left d-flex flex-column flex-content-end">
			<h2 class="cc-aa-user-admin-page-title"><?php esc_html_e('Accessibility Scanner Result', 'accessibility-assistant'); ?></h2>
		</div>

		<div class="cc-aa-user-admin-header-right">
			<a href="https://accessibilityassistant.com/wordpress-usage-guide/" class="cc-aa-user-admin-squer-button" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e('Usage Guide', 'accessibility-assistant'); ?>
			</a>
		</div>
	</div>

	<div class="cc-aa-user-admin-content">
		<div class="cc-aa-user-admin-card-background cc-aa-user-admin-scanner-result-page">
			<div class="cc-aa-user-admin-status-banner cc-aa-user-admin-status-pending">
				<div class="h5">
					<?php esc_html_e('Scan Queued — Waiting To Start…', 'accessibility-assistant'); ?>
				</div>
				<button class="cc-aa-user-admin-button" type="button" onclick="location.reload()">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
						<path d="M23 4v6h-6"></path>
						<path d="M1 20v-6h6"></path>
						<path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
					</svg>
					<?php esc_html_e('Refresh', 'accessibility-assistant'); ?>
				</button>
			</div>

			<div id="aa-scan-result-inner" style="display:none;"></div>
			<div id="aa-scan-result-loader" style="min-height: 220px;"></div>
		</div>
	</div>

	<div class="cc-aa-user-admin-footer font-medium large-text">
		<?php
		printf(
			esc_html__('Have Questions Or Need Assistance? %s', 'accessibility-assistant'),
			'<a href="https://accessibilityassistant.com/report-a-problem/" target="_blank" rel="noopener noreferrer" class="font-bold">' . esc_html__('Contact us', 'accessibility-assistant') . '</a>'
		);
		?>
	</div>
</div>

<script>
	document.addEventListener('DOMContentLoaded', function () {
		try {
			const inner = document.getElementById('aa-scan-result-inner');
			const loader = document.getElementById('aa-scan-result-loader');
			const html = sessionStorage.getItem('aa_scan_result_html');

			if (html && inner) {
				// Show a loader/pending state briefly, then inject result markup.
				if (loader) loader.style.display = 'block';
				setTimeout(function () {
					inner.innerHTML = html;
					inner.style.display = 'block';
					if (loader) loader.style.display = 'none';
					sessionStorage.removeItem('aa_scan_result_html');
				}, 600);
			}
		} catch (e) {
			// Non-fatal.
		}
	});
</script>

