<?php 
	include ('include/config.php');
	//include header file
	include ('include/header.php');

	if(isset($_POST['SignIn'])){   // FIXED

    // email validation
    if(!empty($_POST['email'])){
        $email = $_POST['email'];
    } else {
        $emailError = "<div class='alert alert-danger'>Please fill your email field.</div>";
    }

    // password validation
    if(!empty($_POST['password'])){
        $password = md5($_POST['password']);
    } else {
        $passwordError = "<div class='alert alert-danger'>Please fill your password field.</div>";
    }

    // run login only if both exist
    if(isset($email) && isset($password)){
        
        $sql = "SELECT * FROM donor WHERE email='$email' AND password='$password'";
        $res = mysqli_query($connection, $sql);

        if(mysqli_num_rows($res) > 0){
            $row = mysqli_fetch_assoc($res);

            $_SESSION['userid'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['safe_life_date'] = $row['safe_life_date'];

            header("Location: user/index.php");  // FIXED
            exit;

        } else {
            $submitError = "<div class='alert alert-danger'>Incorrect email or password.</div>";
        }
    }
}


?>

<style>
	.size{
		min-height: 0px;
		padding: 60px 0 60px 0;

	}
	h1{
		color: white;
	}
	.form-group{
		text-align: left;
	}
	h3{
		color: #e74c3c;
		text-align: center;
	}
	.red-bar{
		width: 25%;
	}
	.form-container{
		background-color: white;
		border: .5px solid #eee;
		border-radius: 5px;
		padding: 20px 10px 20px 30px;
		-webkit-box-shadow: 0px 2px 5px -2px rgba(89,89,89,0.95);
-moz-box-shadow: 0px 2px 5px -2px rgba(89,89,89,0.95);
box-shadow: 0px 2px 5px -2px rgba(89,89,89,0.95);
	}
</style>
 <div class="container-fluid red-background size">
	<div class="row">
		<div class="col-md-6 offset-md-3">
			<h1 class="text-center">SignIn</h1>
			<hr class="white-bar">
		</div>
	</div>
</div>
<div class="conatiner size ">
	<div class="row">
		<div class="col-md-6 offset-md-3 form-container">
		<h3>SignIn</h3>
		<hr class="red-bar">
		
		<!-- Erorr Messages -->

		<?php

		if(isset($submitError)) echo $submitError;

		?>
			<form action="" method="post" >
				<div class="form-group">
					<label for="email">Email</label>
					<input type="text" name="email" class="form-control" placeholder="Email" required>
				<?php	if(isset($emailError)) echo $emailError; ?>
				</div>
				<div class="form-group">
					<label for="password">Password</label>
					<input type="password" name="password" placeholder="Password" required class="form-control">
				 <?php	if(isset($passwordError)) echo $passwordError; ?>
				</div>
				<div class="form-group">
					<button class="btn btn-danger btn-lg center-aligned" type="submit" name="SignIn">SignIn</button>
				</div>
			</form>
		</div>
	</div>
</div>
<?php include 'include/footer.php' ?>
