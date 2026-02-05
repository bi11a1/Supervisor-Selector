<?php
	include 'header.php';
	include 'db/db_connect.php';
	
	$supervisor_name = "";
	$total_slot = 0;
	$max_choice = 0;
	$error = "";	

	if ($_SERVER["REQUEST_METHOD"] == "POST") {
		if(isset($_POST['total_slot'])){
			$total_slot = $_POST['total_slot'];
		}
		if(isset($_POST['max_choice'])){
			$max_choice = $_POST['max_choice'];
		}
		if(isset($_POST['supervisor_name'])){
			$supervisor_name = $_POST['supervisor_name'];
		}

		if ($supervisor_name != "" && $total_slot >= 0 && $max_choice >= 0 && $max_choice <= $total_slot && $total_slot <= 100) {
			$query = "INSERT INTO supervisor (supervisor_name, total_slot, max_choice) 
						VALUES(?, ?, ?)";
			if ($stmt = $con->prepare($query)) {
				$stmt->bind_param("sii", $supervisor_name, $total_slot, $max_choice);
				$stmt->execute();
				$stmt->close();
				header("Location: supervisor_info.php");
			}
		} else if ($supervisor_name != "") {
			$error = "Invalid Input";
		}
  	}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Supervisor Selector</title>
	<link href="css/home.css" type="text/css" rel="stylesheet">
	<link rel="stylesheet" href="css/search.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
	<div class="col-1">&nbsp</div>
	<div class="col-10 home-div" style="background-image: linear-gradient(to bottom right, #eafaff, #ffffff);">
		<div class="audio-div" style="min-height: 500px">
			<h1 class="welcome-header">Enter Supervisor's Info</h1>
			<center><h2 style="color: red"><?php echo $error; ?></h2></center>
			
			<form action="add_supervisor.php" method="post">
	        	<div class="category"><i class="fa fa-user"></i> &nbspSupervisor's Name:</div>
				<input type="text" class="text" placeholder="" required name="supervisor_name">

	        	<div class="category"><i class="fa fa-plus-circle"></i> &nbspTotal Slot:</div>
				<input type="number" class="text" placeholder="" required name="total_slot">

	        	<div class="category"><i class="fa fa-lock"></i> &nbspStudent Choice Limit:</div>
				<input type="number" class="text" placeholder="" required name="max_choice">
				
				<center>
				<input type="submit" class="button" id="reg_btn" value="Add" name="submit">
				</center>
			</form>
		</div>
	</div>

</body>
</html>