<?php 
	
	include('../include/config.php');

	include 'include/header.php'; 
	if(isset($_SESSION['userid']) && !empty($_SESSION['userid'])){

	if(isset($_POST['date'])){
		$showForm = '
		<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Are you delete this record?</strong>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <form target="" method="post">
                <br>
                <input type="hidden" name="userid" value="'.$_SESSION['userid'].'">
                <button type="submit" name="delete" class="btn btn-danger">Yes</button>

                <button type="button" class="btn btn-info" data-dismiss="alert">
                <span aria-hidden="true">Oops! No </span>
                </button>      
            </form>
     </div>
		';
	}	

	if (isset($_POST['userid'])){
		$userid = $_POST['userid'];
		 $today = new DateTime();
       $formattedDate = $today->format("Y-m-d");  // convert to string
		$sql = "UPDATE donor set safe_life_date = '$formattedDate' WHERE id = '$userid'";

		if(mysqli_query($connection,$sql)){
			 $_SESSION['safe_life_date'] = $formattedDate;
			header("Location: index.php");
		}else{
			 $submitError = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>OOPS! There is some issue. Try again</strong><br>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button></div>';
		}
	}

	
?>


<style>
	h1,h3{
		display: inline-block;
		padding: 10px;
	}
	.name{
		color: #e74c3c;
		font-size: 22px;
		font-weight: 700;
	}
	.donors_data{
		background-color: white;
		border-radius: 5px;
		margin:20px 5px 0px 5px;
		-webkit-box-shadow: 0px 2px 5px -2px rgba(89,89,89,0.95);
		-moz-box-shadow: 0px 2px 5px -2px rgba(89,89,89,0.95);
		box-shadow: 0px 2px 5px -2px rgba(89,89,89,0.95);
		padding: 20px;
	}
</style>

			<div class="container" style="padding: 60px 0;">
			<div class="row">
				<div class="col-md-12 col-md-push-1">
					<div class="panel panel-default" style="padding: 20px;">
						<div class="panel-body">
							<?php if(isset($submitError)) echo $submitError; ?>
								<div class="alert alert-danger alert-dismissable" style="font-size: 18px; display: none;">
    						
    								<strong>Warning!</strong> Are you sure you want a save the life if you press yes, then you will not be able to show before 3 months.
    							
    							<div class="buttons" style="padding: 20px 10px;">
    								<input type="text" value="" hidden="true" name="today">
    								<button class="btn btn-primary" id="yes" name="yes" type="submit">Yes</button>
    								<button class="btn btn-info" id="no" name="no">No</button>
    							</div>
  							</div>
							<div class="heading text-center">
								<h3>Welcome </h3> <h1><?php if(isset($_SESSION['name'])) echo $_SESSION['name'];?></h1>
							</div>
							<p class="text-center">Here you can mennage your account update your profile</p>

							<div class="test-success text-center" id="data" style="margin-top: 20px;"><?php if(isset($showForm)) echo $showForm; ?><!-- Display Message here--></div>
							
							
							
							<?php
$safedate = $_SESSION['safe_life_date']; // Example: "2024-01-10"

// CASE 1: If no donation date saved OR value = 0 → allow donation
if ($safedate == "0" || empty($safedate)) {

    echo '<form action="" method="POST">
            <button style="margin-top: 20px;" type="submit" name="date" id="save_the_life" class="btn btn-lg btn-danger center-aligned">Save The Life</button>
          </form>';

} else {

    // Try creating a DateTime object safely
    $lastDonation = date_create($safedate);

    // If date_create() fails → allow donation to avoid error
    if (!$lastDonation) {

        echo '<form action="" method="POST">
                <button style="margin-top: 20px;" type="submit" name="date" id="save_the_life" class="btn btn-lg btn-danger center-aligned">Save The Life</button>
              </form>';

    } else {

        $today = new DateTime();
        $diff = date_diff($lastDonation, $today);

        // Check if 3 months have passed
        if ($diff->m >= 3 || $diff->y > 0) {

            echo '<form action="" method="POST">
                    <button style="margin-top: 20px;" type="submit" name="date" id="save_the_life" class="btn btn-lg btn-danger center-aligned">Save The Life</button>
                  </form>';

        } else {

            echo '<div class="donors_data">
                    <span class="name">Congratulation!</span>
                    <span>You already saved a life. You will be able to donate again after 3 months.</span>
                  </div>';
        }
    }
}
?>

</div>
					</div>
				</div>
			</div>
		</div>
		
		
<?php
}else{
		header("Location: ../index.php");
	}

include 'include/footer.php'; 
?>