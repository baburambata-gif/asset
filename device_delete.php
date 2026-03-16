
 <?php
 if(isset($_GET['deleteid']) && isset($_SESSION['off_code_abhilekh'])){
 $id=base64_decode($_GET['deleteid']);				 
		$ins="delete from tblrouter where id=$id and unitcode=".$_SESSION['off_code_abhilekh'];
		$qins=mysqli_query($conn,$ins) or die(mysqli_error($conn));
		if($qins)
		{?>
				<script type="text/javascript">
               alert("Device detail deleted successfully.");
               self.location='index.php?page=device_detail';
               </script>
		<?php }
		
	}
	?>

