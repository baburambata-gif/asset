<?php
if(isset($_POST['submit']) && $_POST['submit']=='Save')
 	{
    $unitcode=trim($_POST['unitcode']); 
    $devtype=trim($_POST['devtype']);
    $devcompname=trim($_POST['devcompname']); 
    $devsim1=trim($_POST['devsim1']);
    $devmodelno=trim($_POST['devmodelno']); 
    $devmobno1=trim($_POST['devmobno1']);
	$devimei1=trim($_POST['devimei1']); 
	$devmac=trim($_POST['devmac']); 
    $devremarks=trim($_POST['devremarks']);
    
$ins="INSERT INTO tblotherdevices (unitcode, devtype,  devcompname,devsim1, devmodelno, devmobno1,  devimei1,  devmac, devremarks)
  VALUES ($unitcode,'$devtype', '$devcompname',  '$devsim1',  '$devmodelno', '$devmobno1','$devimei1',  '$devmac', '$devremarks')";
$qins=mysqli_query($conn, $ins) or die(mysqli_error($conn));
if($qins)
 {?>
        <script type="text/javascript">
        alert("Other device added successfully.");
        self.location='index.php?page=other_devices';
        </script>
 <?php }
 }elseif(isset($_POST['submit']) && $_POST['submit']=='addanotherdevice')
 	{
    $unitcode=trim($_POST['unitcode']); 
    $devtype=trim($_POST['devtype']);
    $devcompname=trim($_POST['devcompname']); 
    $devsim1=trim($_POST['devsim1']);
    $devmodelno=trim($_POST['devmodelno']); 
    $devmobno1=trim($_POST['devmobno1']);
		$devimei1=trim($_POST['devimei1']); 
		$devmac=trim($_POST['devmac']); 
		$devremarks=trim($_POST['devremarks']);
		 
$ins="INSERT INTO tblotherdevices (unitcode, devtype,  devcompname, devsim1,  devmodelno, devmobno1,  devimei1,  devmac, devremarks)
  VALUES ($unitcode,'$devtype', '$devcompname', '$devsim1',  '$devmodelno', '$devmobno1', '$devimei1',  '$devmac', '$devremarks')";
$qins=mysqli_query($conn, $ins) or die(mysqli_error($conn));
if($qins)
 {?>
        <script type="text/javascript">
        alert("Other device added successfully.");
        self.location='index.php?page=other_devices';
        </script>
 <?php }
 }
if(isset($_SESSION['off_code_abhilekh'])){
$unitcode=$_SESSION['off_code_abhilekh'];
?>

<div class="container-fluid py-4">
<!-- Other Devices Entry Form -->
<div class="table-card mb-4">
    <div class="card-header">
        <h4><i class="fas fa-mobile-alt me-2"></i>मोबाइल तथा अन्य उपकरणहरुको विवरण दाखिला फाराम</h4>
        <div class="header-right">
            <div class="window-dots">
                <span class="window-dot dot-red"></span>
                <span class="window-dot dot-yellow"></span>
                <span class="window-dot dot-green"></span>
            </div>
        </div>
    </div>
    <div class="card-body pt-3">
 		<form id="send" method="post" action="">
      		<input type="hidden" name="unitcode" value="<?php echo $_SESSION['off_code_abhilekh']; ?>">
      		
      		<h6 class="text-muted border-bottom pb-1 mb-2">Device Information</h6>
      		<div class="row mb-2">
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">उपकरण <span class="text-danger">*</span></label>
          			<select name="devtype" class="form-select" required>
          			<option value="">--छान्नुहोस्--</option>
            			<option value="Mobile">Mobile</option>
            			<option value="Tablet">Tablet</option>
            			<option value="iPad">iPad</option>
            			<option value="VoIP">VoIP</option>
            			<option value="Other">Other</option>
          			</select>
          		</div>
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">निर्माता कम्पनी <span class="text-danger">*</span></label>
          			<select name="devcompname" class="form-select" required>
          			<option value="">--छान्नुहोस्--</option>
            			<?php
          			$sql= "SELECT mcompname FROM defmobilecompany ORDER BY mcompid";
                  	$res= mysqli_query($conn, $sql);
                  	while($data= mysqli_fetch_array($res)):
                      	?>       
                		<option value="<?php echo $data['mcompname'];?>"><?php echo $data['mcompname'];?></option>
                  	<?php
  					endwhile;
  					?>
  					<option value="Other">Other</option>
  				</select>
          		</div>
      		</div>
      		
      		<div class="row mb-2">
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">मोडेल <span class="text-danger">*</span></label>
          			<input type="text" name="devmodelno" id="devmodelno" class="form-control" required>
          		</div>
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">IMEI नम्वर <span class="text-danger">*</span></label>
          			<input type="text" name="devimei1" id="devimei1" class="form-control" maxlength="15" onkeypress="return isNumber(event)" onblur="validateIMEI(this);" required>
          		</div>
      		</div>
      		
      		<div class="row mb-2">
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">सिमकार्ड <span class="text-danger">*</span></label>
          			<select name="devsim1" class="form-select" required>
          			<option value="">--छान्नुहोस्--</option>
            			<?php
          			$sql= "SELECT msimprovider FROM defsiminfo ORDER BY msimid";
                  	$res= mysqli_query($conn, $sql);
                  	while($data= mysqli_fetch_array($res)):
                      	?>       
                		<option value="<?php echo $data['msimprovider'];?>"><?php echo $data['msimprovider'];?></option>
                  	<?php
  					endwhile;
  					?>
  					<option value="Other">Other</option>
  				</select>
          		</div>
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">मोबाईल नं. <span class="text-danger">*</span></label>
          			<input type="text" name="devmobno1" id="devmobno1" class="form-control" maxlength="10" onkeypress="return isNumber(event)" onblur="validateMobileNo(this);" required>
          		</div>
      		</div>
      		
      		<h6 class="text-muted border-bottom pb-1 mb-2 mt-2">Network Information</h6>
      		<div class="row mb-2">
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">MAC ADDRESS <span class="text-danger">*</span></label>
          			<input type="text" name="devmac" id="devmac" value="" placeholder="AA:BB:CC:DD:EE:FF" class="form-control" required maxlength="17" onkeydown="doInsert(this);" onblur="validateMac(this);">
          		</div>
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">अन्य नोट</label>
          			<input type="text" name="devremarks" id="devremarks" value="" class="form-control">
          		</div>
      		</div>
      		
      		<div class="row mt-2">
          		<div class="col-12">
            		<button type="submit" id="btnsave" class="btn btn-primary" name="submit" value="Save">
                	<i class="bi bi-save me-1"></i>Save
            	</button>
            	<span class="text-muted ms-2">Dual Sim भएमा पुन: Entry गर्नुहोस्।</span>
          		</div>
      		</div>
 		</form>
    </div>
</div>

<!-- Other Devices List -->
<div class="table-card">
    <div class="card-header">
        <h4><i class="fas fa-list me-2"></i>अन्य उपकरण विवरण सूची</h4>
        <div class="header-right">
            <div class="window-dots">
                <span class="window-dot dot-red"></span>
                <span class="window-dot dot-yellow"></span>
                <span class="window-dot dot-green"></span>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="p-3">
            <button type="button" onclick="exportToExcel('otherDeviceTable')" class="btn btn-success btn-sm">
                <i class="fas fa-file-excel me-1"></i> Export
            </button>
        </div>
        <div class="table-responsive">
        	<table class="table table-striped table-hover datatable mb-0" id="otherDeviceTable">
          	<thead class="table-dark">
            	<tr>
              		<th>सि.नं.</th>
              		<th>उपकरण</th>
              		<th>कंपनी</th>
              		<th>मोडेल</th>
              		<th>IMEI</th>
              		<th>सिम</th>
              		<th>मोबाईल</th>
              		<th>MAC</th>
              		<th>Actions</th>
            	</tr>
          	</thead>
          	<tbody>
  			<?php
  			$sn=0;
  			$sql="SELECT * FROM tblotherdevices where unitcode='{$_SESSION['off_code_abhilekh']}'";
  			$qry=mysqli_query($conn,$sql) or die(mysqli_error($conn));
  			while($r=mysqli_fetch_array($qry))
  			{
  				$sn++;
  				?>
     				<tr>
       				<td><?php echo $sn; ?></td>
       				<td><?php echo $r['devtype'];  ?></td>
       				<td><?php echo $r['devcompname'];  ?></td>
      				<td><?php echo $r['devmodelno'];?></td>
       				<td><?php echo $r['devimei1'];  ?></td>
      				<td><?php echo $r['devsim1'];  ?></td>
      				<td><?php echo $r['devmobno1'];?></td>
       				<td><?php echo $r['devmac'];  ?></td>
      				<td>
      					<a href="index.php?page=other_edit&editid=<?php echo base64_encode($r['devid']); ?>" class="btn btn-sm btn-warning">
      						<i class="fas fa-edit"></i>
      					</a>
      					<a href="index.php?page=other_delete&deleteid=<?php echo base64_encode($r['devid']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
      						<i class="fas fa-trash"></i>
      					</a>
      				</td>
     				</tr>
  				<?php
  			}
  			?>
  			</tbody>
        	</table>
        </div>
    </div>
</div>
<?php } ?>
