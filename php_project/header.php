<?php require_once __DIR__ . '/init.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo htmlspecialchars($APP_NAME); ?></title>
	<link rel="stylesheet" href="assets/styles.css">
</head>
<body>
	<header class="site-header">
		<div class="container">
			<h1><a href="index.php"><?php echo htmlspecialchars($APP_NAME); ?></a></h1>
			<nav>
				<ul>
					<li><a href="index.php">Home</a></li>
					<?php if (is_logged_in()): ?>
						<li><a href="dashboard.php">Dashboard</a></li>
						<li><a href="jobs.php">Jobs</a></li>
						<li><a href="applications.php">Applications</a></li>
						<li><a href="logout.php">Logout</a></li>
					<?php else: ?>
						<li><a href="login.php">Login</a></li>
						<li><a href="register.php">Register</a></li>
					<?php endif; ?>
				</ul>
			</nav>
		</div>
	</header>
	<main class="container">
