<?php
	include 'db/db_connect.php';
	if (isset($_GET['code']) && $_GET['code'] == "Sure") {
		$query = "TRUNCATE supervisor";
		if($stmt = $con->prepare($query)){
			$stmt->execute();
			$stmt->close();
		}

		$query = "TRUNCATE student";
		if($stmt = $con->prepare($query)){
			$stmt->execute();
			$stmt->close();
		}
	}

	header("Location: supervisor_info.php");
?>