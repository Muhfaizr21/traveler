<?php include "header.php"; ?>


	<?php include "navbar.php"; ?>
	<?php
	if (isset($_GET['p'])) {
		$p = $_GET['p'];
		if (isset($_GET['detail'])){
			// if(isset($_GET['detail']) && $_GET['p'] = "mobil"){

			if($p == "destination"){
				include "halaman/destination/" . $_GET['detail'] . ".php";
			}elseif($p == "kuliner"){
				include "halaman/kuliner/" . $_GET['detail'] . ".php";
			}elseif($p == "hotel"){
				include "halaman/hotel/" . $_GET['detail'] . ".php";
			}elseif($p == "hospital"){
				include "halaman/hospital/" . $_GET['detail'] . ".php";
			}
		} else {
			include "halaman/" . $_GET['p'] . ".php";
		}
	} else {
		include 'halaman/home.php';
	}
	?>

	<?php include "footer.php"; ?>