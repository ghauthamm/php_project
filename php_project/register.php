<?php
	require_once __DIR__ . '/init.php';

	$error = '';
	$success = '';
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$name = trim($_POST['name'] ?? '');
		$email = trim($_POST['email'] ?? '');
		$password = $_POST['password'] ?? '';
		$role = $_POST['role'] ?? 'student';

		if (strlen($name) < 2) {
			$error = 'Name is too short';
		} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$error = 'Invalid email';
		} elseif (strlen($password) < 6) {
			$error = 'Password must be at least 6 characters';
		} else {
			$result = register_user($name, $email, $password, $role);
			if ($result['ok']) {
				$success = 'Registration successful. You can now login.';
			} else {
				$error = $result['error'] ?? 'Registration failed';
			}
		}
	}
?>
<?php require_once __DIR__ . '/header.php'; ?>
	<div class="card">
		<h2>Register</h2>
		<?php if ($error): ?><div class="alert error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
		<?php if ($success): ?><div class="alert success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
		<form method="post">
			<div class="field">
				<label>Name</label>
				<input type="text" name="name" required>
			</div>
			<div class="field">
				<label>Email</label>
				<input type="email" name="email" required>
			</div>
			<div class="field">
				<label>Password</label>
				<input type="password" name="password" required>
			</div>
			<div class="field">
				<label>Role</label>
				<select name="role">
					<option value="student">Student</option>
					<option value="company">Company</option>
				</select>
			</div>
			<button type="submit">Register</button>
		</form>
	</div>
<?php require_once __DIR__ . '/footer.php'; ?>
