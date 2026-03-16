<?php
if(isset($_POST['submit']))
 	{
 		$computer_type=trim($_POST['computer_type']); 
 		$department=trim($_POST['department']); 
 		$device_owner=trim($_POST['device_owner']); 
 		$os_edition=trim($_POST['os_edition']); 
 		$processor=trim($_POST['processor']); 
 		$device_memory=trim($_POST['device_memory']); 
 		$systemtype=trim($_POST['systemtype']); 
 		$computername=trim($_POST['computername']); 
 		$domain_workgroup=trim($_POST['domain_workgroup']); 
 		$activation_status=trim($_POST['activation_status']); 
 		$mac=trim($_POST['mac']); 
 		$ipv4=trim($_POST['ipv4']); 
 		$connection_type=trim($_POST['connection_type']); 
 		$services=trim($_POST['services']); 
 		$antivirus=trim($_POST['antivirus']); 
 		$office_package=trim($_POST['office_package']); 
 		$internet_browser=implode(", ",$_POST['internet_browser']); 
 		$other_software=trim($_POST['other_software']); 
 		$remarks=trim($_POST['remarks']);
 		$id=trim($_POST['id']);
 		 
 		$ins="UPDATE tblcomputer
     	SET
      	computer_type='$computer_type',
      	department='$department',
      	device_owner='$device_owner',
      	os_edition='$os_edition',
      	processor='$processor',
      	device_memory=$device_memory,
      	systemtype=$systemtype,
      	computername='$computername',
      	domain_workgroup='$domain_workgroup',    
      	activation_status='$activation_status',
      	mac='$mac',
      	ipv4='$ipv4',
      	connection_type='$connection_type',
      	services='$services',
      	antivirus='$antivirus',
      	office_package='$office_package',
      	internet_browser='$internet_browser',
      	other_software='$other_software',
      	remarks='$remarks'
     	WHERE id=$id";
      	
 		$qins=mysqli_query($conn, $ins) or die(mysqli_error($conn));
 		if($qins)
 		{?>
 				<script type="text/javascript">
                alert("Computer/Device detail updated successfully.");
                self.location='index.php?page=comp_detail';
                </script>
 		<?php }
 	}

if(isset($_GET['editid']) && isset($_SESSION['off_code_abhilekh'])){
$unitcode=$_SESSION['off_code_abhilekh'];
$id=base64_decode($_GET['editid']);
    
$sql="SELECT * from tblcomputer where id=$id";
  $qry=mysqli_query($conn, $sql) or die(mysqli_error($conn));
$arr=mysqli_fetch_array($qry);
$browser=explode(',',$arr['internet_browser']);
?>

<!-- Computer Edit Form -->
<div class="table-card">
    <div class="card-header">
        <h4><i class="fas fa-edit me-2"></i>Computer Detail Edit</h4>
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
      		<input type="hidden" name="id" value="<?php echo $id;?>">
      		<input type="hidden" name="unitcode" value="<?php echo $_SESSION['off_code_abhilekh'];?>">
      		
      		<h6 class="text-muted border-bottom pb-1 mb-2">Basic Information</h6>
      		<div class="row mb-2">
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">कम्प्युटरको प्रकार <span class="text-danger">*</span></label>
          			<select name="computer_type" id="computer_type" class="form-select" required>
            			<option value="Desktop" <?php if($arr['computer_type']=='Desktop'){echo 'selected';} ?>>Desktop</option>
              			<option value="Laptop" <?php if($arr['computer_type']=='Laptop'){echo 'selected';} ?>>Laptop</option>
          			</select>
          		</div>
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">प्रयोग भैरहेको शाखा <span class="text-danger">*</span></label>
          			<select name="department" class="form-select" required onchange="enableother(this);">
          			<?php
          			$sql= "SELECT deptname FROM defdepartment ORDER BY deptid";
                  	$res= mysqli_query($conn, $sql);
                  	while($data= mysqli_fetch_array($res)):
                      	?>       
              		<option value="<?php echo $data['deptname'];?>" <?php if($arr['department']==$data['deptname']){ echo 'selected';}?>><?php echo $data['deptname'];?></option>
                  	<?php
  					endwhile;
  					?>
          		</select>
          		</div>
      		</div>
      		
      		<div class="row mb-2">
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">निकासाको प्रकार <span class="text-danger">*</span></label>
          			<select name="device_owner" id="device_owner" class="form-select" required>
            			<option value="Nepali Army Issued" <?php if($arr['device_owner']=='Nepali Army Issued'){echo 'selected';} ?>>Nepali Army Issued</option>
              			<option value="Private Fund" <?php if($arr['device_owner']=='Private Fund'){echo 'selected';} ?>>Private Fund</option>
          		</select>
          		</div>
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">अप्रेटिङ्ग सिस्टम <span class="text-danger">*</span></label>
          			<select name="os_edition" class="form-select" required onchange="enableother(this);">
          			<?php
          			$sql= "SELECT osedition FROM defosedition ORDER BY osid";
                  	$res= mysqli_query($conn, $sql);
                  	while($data= mysqli_fetch_array($res)):
                      	?>       
              		<option value="<?php echo $data['osedition'];?>" <?php if($arr['os_edition']==$data['osedition']){echo 'selected';}?>><?php echo $data['osedition'];?></option>
                  	<?php
  					endwhile;
  					?>
          		</select>
          		</div>
      		</div>
      		
      		<h6 class="text-muted border-bottom pb-1 mb-2 mt-2">Hardware Details</h6>
      		<div class="row mb-2">
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">प्रोसेसर <span class="text-danger">*</span></label>
          			<input type="text" name="processor" id="processor" value="<?php echo $arr['processor']; ?>" class="form-control" required placeholder="eg: Intel Core i7">
          		</div>
          		<div class="col-md-3 mb-2">
          			<label class="form-label fw-bold">RAM (GB) <span class="text-danger">*</span></label>
          			<input type="number" name="device_memory" id="device_memory" value="<?php echo $arr['device_memory']; ?>" class="form-control" required>
          		</div>
          		<div class="col-md-3 mb-2">
          			<label class="form-label fw-bold">सिस्टम विट <span class="text-danger">*</span></label>
          			<select name="systemtype" id="systemtype" class="form-select" required>
            			<option value="32" <?php if($arr['systemtype']=='32'){echo 'selected';} ?>>32 Bit</option>
              			<option value="64" <?php if($arr['systemtype']=='64'){echo 'selected';} ?>>64 Bit</option>
          		</select>
          		</div>
      		</div>
      		
      		<div class="row mb-2">
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">कम्प्युटरको नाम <span class="text-danger">*</span></label>
          			<input type="text" name="computername" id="computername" value="<?php echo $arr['computername']; ?>" class="form-control" required>
          		</div>
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">डोमेन/वर्कग्रुप <span class="text-danger">*</span></label>
          			<select name="domain_workgroup" id="domain_workgroup" class="form-select" required>
            			<option value="Domain" <?php if($arr['domain_workgroup']=='Domain'){ echo 'selected';}?>>Domain</option>
              			<option value="Work Group" <?php if($arr['domain_workgroup']=='Work Group'){ echo 'selected';}?>>Work Group</option>
          		</select>
          		</div>
      		</div>
      		
      		<h6 class="text-muted border-bottom pb-1 mb-2 mt-2">Network Information</h6>
      		<div class="row mb-2">
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">एक्टिभ भए/नभएको <span class="text-danger">*</span></label>
          			<select name="activation_status" id="activation_status" class="form-select" required>
            			<option value="activated" <?php if($arr['activation_status']=='activated'){echo 'selected';} ?>>Activated</option>
              			<option value="not activated" <?php if($arr['activation_status']=='not activated'){echo 'selected';} ?>>Not Activated</option>
          		</select>
          		</div>
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">नेटको प्रकार <span class="text-danger">*</span></label>
          			<select name="connection_type" class="form-select" required onchange="enableother(this);">
          			<?php
          			$sql= "SELECT conntypename FROM defconntype ORDER BY conntypeid";
                  	$res= mysqli_query($conn, $sql);
                  	while($data= mysqli_fetch_array($res)):
                      	?>       
              		<option value="<?php echo $data['conntypename'];?>" <?php if($arr['connection_type']==$data['conntypename']){ echo 'selected';}?>><?php echo $data['conntypename'];?></option>
                  	<?php
  					endwhile;
  					?>
          		</select>
          		</div>
      		</div>
      		
      		<div class="row mb-2">
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">MAC ADDRESS <span class="text-danger">*</span></label>
          			<input type="text" name="mac" id="mac" value="<?php echo $arr['mac']; ?>" class="form-control" required maxlength="17" onkeydown="doInsert(this);" onblur="validateMac(this);">
          		</div>
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">IP ADDRESS <span class="text-danger">*</span></label>
          			<input type="text" name="ipv4" id="ipv4" value="<?php echo $arr['ipv4']; ?>" class="form-control" required>
          		</div>
      		</div>
      		
      		<h6 class="text-muted border-bottom pb-1 mb-2 mt-2">Software</h6>
      		<div class="row mb-2">
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">प्रयोग गर्ने सेवा <span class="text-danger">*</span></label>
          			<select name="services" id="services" class="form-select" required>
          			<?php
          			$sql= "SELECT servicesname FROM defservices ORDER BY servicesid";
                  	$res= mysqli_query($conn, $sql);
                  	while($data= mysqli_fetch_array($res)):
                      	?>       
              		<option value="<?php echo $data['servicesname'];?>" <?php if($arr['services']==$data['servicesname']){ echo 'selected';}?>><?php echo $data['servicesname'];?></option>
                  	<?php
  					endwhile;
  					?>
          		</select>
          		</div>
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">एन्टिभाईरस <span class="text-danger">*</span></label>
          			<select name="antivirus" class="form-select" required onchange="enableother(this);">
          			<?php
          			$sql= "SELECT avname FROM defantivirus ORDER BY avid";
                  	$res= mysqli_query($conn, $sql);
                  	while($data= mysqli_fetch_array($res)):
                      	?>       
              		<option value="<?php echo $data['avname'];?>" <?php if($arr['antivirus']==$data['avname']){echo 'selected';}?>><?php echo $data['avname'];?></option>
                  	<?php
  					endwhile;
  					?>
          		</select>
          		</div>
      		</div>
      		
      		<div class="row mb-2">
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">अफिस प्याकेज <span class="text-danger">*</span></label>
          			<select name="office_package" id="office_package" class="form-select" required>
          			<?php
          			$sql= "SELECT offpkgname FROM defofficepkg ORDER BY offpkgid";
                  	$res= mysqli_query($conn, $sql);
                  	while($data= mysqli_fetch_array($res)):
                      	?>       
              		<option value="<?php echo $data['offpkgname'];?>" <?php if($arr['office_package']==$data['offpkgname']){echo 'selected';}?>><?php echo $data['offpkgname'];?></option>
                  	<?php
  					endwhile;
  					?>
          		</select>
          		</div>
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">ब्राउजरहरु</label>
          			<select id="second" data-placeholder="ब्राउजर छान्नुहोस् ..." name="internet_browser[]" class="form-select" multiple>
                  	<?php 
                  	foreach($browser as $val):
                    	?>
                      <option value="<?php echo $val; ?>" selected="selected"><?php echo $val;?></option>
                  	<?php
                  	$result = "'". implode("', '", $browser ) ."'";
                  	$result=str_replace("' ", "'", $result);
                  	endforeach;
              		echo $sql= "SELECT browsername FROM defbrowser WHERE browsername NOT IN ($result) ORDER BY browserid";
                  	$res= mysqli_query($conn, $sql);
                  	while($data= mysqli_fetch_array($res)):
                      	?>       
                  	<option value="<?php echo $data['browsername'];?>"><?php echo $data['browsername'];?></option>
                  	<?php
                  	endwhile;
          		?>
          	</select>
          		</div>
      		</div>
      		
      		<div class="row mb-2">
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">अन्य सफ्टवेयरहरु</label>
          			<input type="text" name="other_software" id="other_software" value="<?php echo $arr['other_software']; ?>" class="form-control">
          		</div>
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">अन्य नोट</label>
          			<input type="text" name="remarks" id="remarks" value="<?php echo $arr['remarks']; ?>" class="form-control">
          		</div>
      		</div>
      		
      		<div class="row mt-2">
          		<div class="col-12">
            		<button type="submit" id="btnsave" class="btn btn-warning" name="submit">
                		<i class="bi bi-save me-1"></i>Update
            	</button>
          		</div>
      		</div>
 		</form>
    </div>
</div>

<?php }?>
