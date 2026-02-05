<?php
	$code = "co-ordinator";
?>

<!DOCTYPE html>
<html>
<html lang="en-US">
<head>
	<script>
    function DeleteDatabase() {
    	var msg = "Are you Sure? This will delete the entire datbase!";
    	var ok = confirm(msg);
    	if (ok) {
    		msg = "Confirm again to clean database!";
    		ok = confirm(msg);
    		if (ok) {
	    		var new_location = "clean_database.php?code=Sure";
	    		document.location = new_location;
    		}
    	}
    }
	</script>
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<link href="css/header.css" type="text/css" rel="stylesheet">
	<link href="css/material.css" type="text/css" rel="stylesheet">
</head>
<body class="body" style="background-image: url('images/wp2561082.jpg'); background-repeat: no-repeat; background-size: cover;">
	<div class="row">
		<div class="col-1 laptop medium1">&nbsp</div>
		<div class="col-10 icon laptop medium1" style="border: 1px solid darkslategray; border-style: outset;">
			<div style="margin: 10px;margin: 0px; border-bottom: 3px outset gray; padding-bottom: 5px;">
				<center><h1 style="margin: 10px 0px 5px 0px; font-family: 'Georgia'; color: #f5e6ff; text-shadow: 2px 2px 8px #0d001a;">Supervisor Selector</h1>
				<span style="color: darkgray;">*Contact: mhbillal@cuet.ac.bd</span></center>
			</div>
			<div class="header-option" style="margin-left: 25px"><a href="supervisor_info.php" class="option-link"><i class="fa fa-user" aria-hidden="true"> Supervisor's Info</i></a></div>
			<div class="header-option"><a href="select.php" class="option-link"><i class="fa fa-plus-circle" aria-hidden="true"> Select</i></a></div>
			<div class="header-option"><a href="lottery.php" class="option-link"><i class="fa fa-question-circle" aria-hidden="true"> Lottery</i></a></div>
			<div class="header-option"><a href="selected_list.php" class="option-link"><i class="fa fa-check-square-o" aria-hidden="true"> Selected List</i></a></div>

			<div class="header-option" style="float: right; margin-right: 25px;" onclick="DeleteDatabase()"><a href="#" class="option-link"><i class="fa fa-exclamation-triangle" aria-hidden="true"> Clean Database</i></a></div>
		</div>
		<div class="col-1 laptop medium1">&nbsp</div>
	</div>
</body>