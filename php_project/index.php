<?php require_once __DIR__ . '/header.php'; ?>
	<div class="card">
		<h2>Welcome</h2>
		<p>This is a simple Placement Management system built with PHP.</p>
		<?php if (!is_logged_in()): ?>
			<p>
				<a href="register.php"><button>Register</button></a>
				<a href="login.php"><button class="secondary">Login</button></a>
			</p>
		<?php else: ?>
			<p><a href="dashboard.php"><button>Go to Dashboard</button></a></p>
		<?php endif; ?>
	</div>
<?php require_once __DIR__ . '/footer.php'; ?>
