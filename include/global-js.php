<?php
if (!defined('WEB_ROOT')) {
	header('Location: ../index.php');
	exit;
}
?>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="<?php echo WEB_ROOT; ?>assets/libs/sweetalert2/sweetalert2.all.min.js"></script>

<!-- Sweet alert init js-->
<script src="<?php echo WEB_ROOT; ?>assets/js/pages/sweet-alerts.init.js"></script>

<script>
	if ('serviceWorker' in navigator) {
		window.addEventListener('load', () => {
			navigator.serviceWorker.register('service-worker.js')
				.then(reg => console.log('SW registered:', reg))
				.catch(err => console.error('SW registration failed:', err));
		});
	}
</script>