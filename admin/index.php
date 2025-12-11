<?php
session_start();
if (isset($_SESSION['admin'])) {
	header('location: home.php');
}
?>
<?php include 'includes/header.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Voting System - Admin Login</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap.min.css" />
	<style>
		body {
			margin: 0;
			height: 100vh;
			width: 100vw;
			background-image: url('images/th.jpg');
			background-size: cover;
			background-position: center;
			background-repeat: no-repeat;
			background-attachment: fixed;
			font-family: Arial, sans-serif;
			font-size: 15px;

			/* Center login box */
			display: flex;
			justify-content: center;
			align-items: center;
		}

		.login-box {
    background:transparent; /* solid background for entire box */
    border-radius: 10px;
    box-shadow: transparent;
    max-width: 400px;
    width: 500px;
    padding: 0;
}

.login-logo {
    font-size: 28px;
    font-weight: bold;
    text-align: center;
    padding: 20px 0;
    border-bottom: 1px solid #eee;
    background: transparent; /* solid background for header */
    border-radius: 10px 10px 0 0;
}

/* Make the form section fully transparent */
.login-box-body {
    padding: 30px;
    background: transparent;  /* no background color at all */
    border-radius: 0 0 10px 10px;
}



		.form-control {
			border-radius: 4px;
		}

		.btn-admin {
			position: fixed;
			bottom: 20px;
			right: 20px;
			background-color: #8c0a0a;
			color: #fff;
			border: none;
			border-radius: 30px;
			padding: 10px 20px;
			font-size: 16px;
			cursor: pointer;
			box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
			transition: all 0.3s ease;
		}
		.login-box-body p.login-box-msg {
    color: #ffffff; /* white font color */
}
.login-logo {
    color: white;
}

	</style>
</head>

<body>
	<div class="login-box">
		<div class="login-logo">
			<b>Admin Login 🔐</b>
		</div>

		<div class="login-box-body">
			<p class="login-box-msg" font color="black" >Sign-in with your username.</p>

			<form action="login.php" method="POST">
				<div class="form-group">
					<input type="text" class="form-control" name="username" placeholder="Username" required />
				</div>
				<div class="form-group">
					<input type="password" class="form-control" name="password" placeholder="Password" required />
				</div>
				<div class="row">
					<div class="col-xs-12">
						<button
							type="submit"
							class="btn btn-primary btn-block"
							style="background-color: #8c0a0a"
							name="login"
						>
							<i class="fa fa-sign-in"></i> Sign In
						</button>
					</div>
				</div>
			</form>
		</div>

		<?php
		if (isset($_SESSION['error'])) {
			echo "
        <div class='callout callout-danger text-center mt-3'>
          <p>" . htmlspecialchars($_SESSION['error']) . "</p>
        </div>";
			unset($_SESSION['error']);
		}
		?>
	</div>

	<a href="../index.php" class="btn btn-success btn-admin"
		><i class="fa fa-vote-yea"></i> Voter?</a
	>

	<?php include 'includes/scripts.php'; ?>
</body>

</html>
