<?php
	require_once __DIR__ . '/init.php';

	$error = '';
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$email = trim($_POST['email'] ?? '');
		$password = $_POST['password'] ?? '';
		if (login_user($email, $password)) {
			header('Location: dashboard.php');
			exit;
		} else {
			$error = 'Invalid credentials';
		}
	}
?>
<?php require_once __DIR__ . '/header.php'; ?>
	<div class="card">
		<h2>Login</h2>
		<?php if ($error): ?><div class="alert error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
		<form method="post">
			<div class="field">
				<label>Email</label>
				<input type="email" name="email" required>
			</div>
			<div class="field">
				<label>Password</label>
				<input type="password" name="password" required>
			</div>
			<button type="submit">Login</button>
		</form>
	</div>
<?php require_once __DIR__ . '/footer.php'; ?>
