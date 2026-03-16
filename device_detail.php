<?php
if(isset($_POST['submit']))
 	{
 		$unitcode=trim($_POST['unitcode']); 
 		$device_location=trim($_POST['device_location']); 
 		$device_type=trim($_POST['device_type']); 
 		$device_owner=trim($_POST['device_owner']); 
 		$media_type=trim($_POST['media_type']); 
 		$isp=trim($_POST['isp']); 
 		$router_mac=trim($_POST['router_mac']); 
 		$router_ipv4=trim($_POST['router_ipv4']);		
 		$remarks=trim($_POST['remarks']);
 		
 		$chklocation=mysqli_query($conn,"SELECT locname FROM deflocations WHERE locname='$device_location'");
     	if(mysqli_num_rows($chklocation)<1 && $device_location!=''){
       		mysqli_query($conn, "INSERT INTO deflocations (locname) VALUES('$device_location')");
     	}
     	$chkmediatype=mysqli_query($conn,"SELECT conntypename FROM defconntype WHERE conntypename='$media_type'");
     	if(mysqli_num_rows($chkmediatype)<1 && $media_type!=''){
       		mysqli_query($conn, "INSERT INTO defconntype (conntypename) VALUES('$media_type')");
     	}
 		 
 		$ins="INSERT INTO tblrouter
     	(unitcode, device_location, device_owner, device_type, media_type, isp, router_mac, router_ipv4, remarks)
     	VALUES ($unitcode,'$device_location', '$device_owner', '$device_type', '$media_type', '$isp', '$router_mac', '$router_ipv4', '$remarks')";
      
 		$qins=mysqli_query($conn, $ins) or die(mysqli_error($conn));
 		if($qins)
 		{?>
 				<script type="text/javascript">
                alert("Device detail added successfully.");
                self.location='index.php?page=device_detail';
                </script>
 		<?php }
 	}

if(isset($_SESSION['off_code_abhilekh'])){
$unitcode=$_SESSION['off_code_abhilekh'];
?>

<div class="container-fluid py-4">
<!-- Router Entry Form -->
<div class="table-card mb-4">
    <div class="card-header">
        <h4><i class="fas fa-wifi me-2"></i>नेटवर्किङ्ग डिभाइस/ राउटरहरुको विवरण दाखिला फाराम</h4>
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
        	
        	<h6 class="text-muted border-bottom pb-1 mb-2"><i class="fas fa-info-circle me-1"></i>Basic Information</h6>
        	<div class="row mb-2">
            	<div class="col-md-6 mb-2">
            		<label class="form-label fw-bold">प्रयोग भैरहेको स्थान <span class="text-danger">*</span></label>
            		<select name="device_location" class="form-select" required onchange="enableother(this);">
            		<option value="">--छान्नुहोस्--</option>  
                	<?php
            			$sql= "SELECT locname FROM deflocations ORDER BY locid";
                    	$res= mysqli_query($conn, $sql);
                    	while($data= mysqli_fetch_array($res)):
                        	?>       
                		<option value="<?php echo $data['locname'];?>"><?php echo $data['locname'];?></option>
                		<?php
  					endwhile;
  					?>
                	<option value="Other">Other</option>
            		</select>
            		<input type="text" name="device_location" id="device_location" class="form-control mt-1" placeholder="Other Location" style='display:none;'/>
            	</div>
            	<div class="col-md-6 mb-2">
            		<label class="form-label fw-bold">निकासा किसिम <span class="text-danger">*</span></label>
            		<select name="device_owner" id="device_owner" class="form-select" required>           
            			<option value="Nepali Army Issued">Nepali Army Issued</option>
                		<option value="Private Fund">Private Fund</option>
        			</select>
            	</div>
        	</div>
        	
        	<div class="row mb-2">
            	<div class="col-md-6 mb-2">
            		<label class="form-label fw-bold">डिभाईसको प्रकार <span class="text-danger">*</span></label>
            		<select name="device_type" id="device_type" class="form-select">           
            			<option value="Normal Router">Normal Router (Without Wifi)</option>
            			<option value="Wifi Router">Wifi Router</option>
           		</select>
            	</div>
            	<div class="col-md-6 mb-2">
            		<label class="form-label fw-bold">नेटको प्रकार <span class="text-danger">*</span></label>
            		<select name="media_type" class="form-select" required onchange="enableother(this);">  
            		<option value="">--छान्नुहोस्--</option>         
            			<?php
            			$sql= "SELECT conntypename FROM defconntype ORDER BY conntypeid";
                    	$res= mysqli_query($conn, $sql);
                    	while($data= mysqli_fetch_array($res)):
                        	?>       
                		<option value="<?php echo $data['conntypename'];?>"><?php echo $data['conntypename'];?></option>
                		<?php
  					endwhile;
  					?>
  					<option value="Other">Other</option>
        			</select>
       			<input type="text" name="media_type" id="media_type" class="form-control mt-1" placeholder="Other" style='display:none;'/>
            	</div>
        	</div>
        	
        	<div class="row mb-2">
            	<div class="col-md-6 mb-2">
            		<label class="form-label fw-bold">इन्टरनेट सेवा प्रदायक <span class="text-danger">*</span></label>
        			<select name="isp" class="form-select" required onchange="enableother(this);">  
            		<option value="">--छान्नुहोस्--</option>         
            			<?php
            			$sql= "SELECT ispname FROM defisp ORDER BY ispid";
                    	$res= mysqli_query($conn, $sql);
                    	while($data= mysqli_fetch_array($res)):
                        	?>       
                		<option value="<?php echo $data['ispname'];?>"><?php echo $data['ispname'];?></option>
                		<?php
  					endwhile;
  					?>
  					<option value="Other">Other</option>
        			</select>
       			<input type="text" name="isp" id="isp" class="form-control mt-1" placeholder="Other" style='display:none;'/>
            	</div>
            	<div class="col-md-6 mb-2">
            		<label class="form-label fw-bold">अन्य नोट</label>
            		<input type="text" name="remarks" id="remarks" value="" class="form-control">
            	</div>
        	</div>
        	
        	<h6 class="text-muted border-bottom pb-1 mb-2 mt-2"><i class="fas fa-network-wired me-1"></i>Network Information</h6>
        	<div class="row mb-2">
            	<div class="col-md-6 mb-2">
            		<label class="form-label fw-bold">MAC ADDRESS <span class="text-danger">*</span></label>
            		<input type="text" name="router_mac" id="router_mac" value="" placeholder="AA:BB:CC:DD:EE:FF" class="form-control" required maxlength="17" onkeydown="doInsert(this);" onblur="validateMac(this);">
            	</div>
            	<div class="col-md-6 mb-2">
            		<label class="form-label fw-bold">IP ADDRESS <span class="text-danger">*</span></label>
            		<input type="text" name="router_ipv4" id="router_ipv4" value="" class="form-control" required>
            	</div>
        	</div>
        	
        	<div class="row mt-2">
            	<div class="col-12">
            		<button type="submit" id="btnsave" class="btn btn-primary" name="submit">
                		<i class="bi bi-save me-1"></i>Save
            		</button>
            	</div>
        	</div>
 		</form>
    </div>
</div>

<!-- Router List -->
<div class="table-card">
    <div class="card-header">
        <h4><i class="fas fa-list me-2"></i>डिभाइस विवरण सूची</h4>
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
            <button type="button" onclick="exportToExcel('deviceTable')" class="btn btn-success btn-sm">
                <i class="fas fa-file-excel me-1"></i> Export
            </button>
        </div>
        <div class="table-responsive">
        	<table class="table table-striped table-hover datatable mb-0" id="deviceTable">
          	<thead class="table-dark">
            	<tr>
              		<th>सि.नं.</th>
              		<th>स्थान</th>
              		<th>निकासा</th>
              		<th>डिभाईस</th>
              		<th>नेट</th>
              		<th>ISP</th>
              		<th>MAC</th>
              		<th>IP</th>
              		<th>Actions</th>
            	</tr>
          	</thead>
          	<tbody>
  			<?php
  			$sn=0;
  			$sql="SELECT id, unitcode, device_location, device_owner, device_type, media_type, isp, router_mac, router_ipv4, remarks
  			FROM tblrouter WHERE unitcode='{$_SESSION['off_code_abhilekh']}'";
  			$qry=mysqli_query($conn,$sql) or die(mysqli_error($conn));
  			while($r=mysqli_fetch_array($qry))
  			{
  				$sn++;
  				?>
     				<tr>
       				<td><?php echo $sn; ?></td>
       				<td><?php echo $r['device_location'];  ?></td>
       				<td><?php echo $r['device_owner'];  ?></td>
      				<td><?php echo $r['device_type'];  ?></td>
       				<td><?php echo $r['media_type'];  ?></td>
       				<td><?php echo $r['isp'];  ?></td>
       				<td><?php echo $r['router_mac'];  ?></td>
       				<td><?php echo $r['router_ipv4'];  ?></td>
      				<td>
      					<a href="index.php?page=device_edit&editid=<?php echo base64_encode($r['id']); ?>" class="btn btn-sm btn-warning">
      						<i class="fas fa-edit"></i>
      					</a>
      					<a href="index.php?page=device_delete&deleteid=<?php echo base64_encode($r['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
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
