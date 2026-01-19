<?php
   include ('include/config.php');
		if( (isset($_GET['city']) && !empty($_GET['city']))  &&  (isset($_GET['blood_group']) && !empty($_GET['blood_group']) )){

		$blood_group = $_GET['blood_group'];
		$city = $_GET['city'];
		 $sql = "select * from donor WHERE city = '$city' or blood_group = '$blood_group'";

		$res = mysqli_query($connection,$sql);

		if(mysqli_num_rows($res)>0){
				while($row = mysqli_fetch_assoc($res)){
					if($row['safe_life_date']=='0'){

							echo '<div class="col-md-3 col-sm-12 col-lg-3 donors_data">
						<span class="name">'.$row['name'].'</span>
						<span>'.$row['city'].'</span>
						<span>'.$row['blood_group'].'</span>
						<span>'.$row['gender'].'</span>
						<span>'.$row['email'].'</span>
						<span>'.$row['contact_no'].'</span>
						
						</div>';


					}else{
						echo '<div class="col-md-3 col-sm-12 col-lg-3 donors_data">
						<span class="name">'.$row['name'].'</span>
						<span>'.$row['city'].'</span>
						<span>'.$row['blood_group'].'</span>
						<span>'.$row['gender'].'</span>
						<h4 class= "name text-center"> Donated </h4>
						</div>';
					}
				}
		}else{
			echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
  <strong>Data not found!</strong>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>';
		}
		}
			?>