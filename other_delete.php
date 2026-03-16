
 <?php
 if(isset($_GET['deleteid']) && isset($_SESSION['off_code_abhilekh'])){
 $id=base64_decode($_GET['deleteid']);				 
		$ins="DELETE FROM tblotherdevices where devid=$id and unitcode=".$_SESSION['off_code_abhilekh'];
		$qins=mysqli_query($conn,$ins) or die(mysqli_error($conn));
		if($qins)
		{?>
				<script type="text/javascript">
               alert("IT Equipment deleted successfully.");
               self.location='index.php?page=other_devices';
               </script>
		<?php }
		
	}
	?>

