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
    $id=trim($_POST['id']);
    $ins="UPDATE tblrouter set  device_location='$device_location', device_owner='$device_owner', device_type='$device_type', media_type='$media_type', isp='$isp', router_mac='$router_mac', router_ipv4='$router_ipv4', remarks='$remarks' where id=$id";
    $qins=mysqli_query($conn, $ins) or die(mysqli_error($conn));
    if($qins)
    {?>
        <script type="text/javascript">
               alert("Device detail updated successfully.");
               self.location='index.php?page=device_detail';
               </script>
    <?php }
  }
if(isset($_GET['editid']) && isset($_SESSION['off_code_abhilekh'])){
$unitcode=$_SESSION['off_code_abhilekh'];
$id=base64_decode($_GET['editid']);
$sql="SELECT * from tblrouter where id=$id";
$qry=mysqli_query($conn, $sql) or die(mysqli_error($conn));
$arr=mysqli_fetch_array($qry);
?>

<!-- Router Edit Form -->
<div class="table-card">
    <div class="card-header">
        <h4><i class="fas fa-edit me-2"></i>Router Detail Edit</h4>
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
          			<label class="form-label fw-bold">प्रयोग भैरहेको स्थान <span class="text-danger">*</span></label>
          			<select name="device_location" id="device_location" class="form-select" required>
            			<?php
          			$sql= "SELECT locname FROM deflocations ORDER BY locid";
                  	$res= mysqli_query($conn, $sql);
                  	while($data= mysqli_fetch_array($res)):
                      	?>       
                  		<option value="<?php echo $data['locname'];?>" <?php if($arr['device_location']==$data['locname']){ echo 'selected';}?>><?php echo $data['locname'];?></option>
                  	<?php
  					endwhile;
  					?>                 
          		</select>
          		</div>
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">निकासा किसिम <span class="text-danger">*</span></label>
          			<select name="device_owner" id="device_owner" class="form-select" required>           
            			<option value="Nepali Army Issued" <?php if($arr['device_owner']=='Nepali Army Issued'){echo 'selected';} ?>>Nepali Army Issued</option>
              			<option value="Private Fund" <?php if($arr['device_owner']=='Private Fund'){echo 'selected';} ?>>Private Fund</option>
          		</select>
          		</div>
      		</div>
      		
      		<div class="row mb-2">
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">डिभाईसको प्रकार <span class="text-danger">*</span></label>
            		<select name="device_type" id="device_type" class="form-select">           
          			<option value="Normal Router (Without Wifi)" <?php if($arr['device_type']=='Normal Router (Without Wifi)'){ echo 'selected';}?>>Normal Router (Without Wifi)</option>
          			<option value="Wifi Router" <?php if($arr['device_type']=='Wifi Router'){ echo 'selected';}?>>Wifi Router</option>
          		</select>
          		</div>
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">नेटको प्रकार <span class="text-danger">*</span></label>
            		<select name="media_type" class="form-select" required>  
          			<option value="">--छान्नुहोस्--</option>         
            			<?php
          			$sql= "SELECT conntypename FROM defconntype ORDER BY conntypeid";
                  	$res= mysqli_query($conn, $sql);
                  	while($data= mysqli_fetch_array($res)):
                      	?>       
                  		<option value="<?php echo $data['conntypename'];?>" <?php if($arr['media_type']==$data['conntypename']){ echo 'selected';}?>><?php echo $data['conntypename'];?></option>
                  	<?php
  					endwhile;
  					?>
          		</select>
          		</div>
      		</div>
      		
      		<div class="row mb-2">
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">इन्टरनेट सेवा प्रदायक <span class="text-danger">*</span></label>
            		<select name="isp" class="form-select" required>  
          			<option value="">--छान्नुहोस्--</option>         
            			<?php
          			$sql= "SELECT ispname FROM defisp ORDER BY ispid";
                  	$res= mysqli_query($conn, $sql);
                  	while($data= mysqli_fetch_array($res)):
                      	?>       
                  		<option value="<?php echo $data['ispname'];?>" <?php if($arr['isp']==$data['ispname']){echo 'selected';}?>><?php echo $data['ispname'];?></option>
                  	<?php
  					endwhile;
  					?>
          		</select>
          		</div>
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">अन्य नोट</label>
          			<input type="text" name="remarks" id="remarks" value="<?php echo $arr['remarks']; ?>" class="form-control">
          		</div>
      		</div>
      		
      		<h6 class="text-muted border-bottom pb-1 mb-2 mt-2">Network Information</h6>
      		<div class="row mb-2">
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">MAC ADDRESS <span class="text-danger">*</span></label>
          			<input type="text" name="router_mac" id="router_mac" value="<?php echo $arr['router_mac']; ?>" placeholder="AA:BB:CC:DD:EE:FF" class="form-control" required maxlength="17" onkeydown="doInsert(this);" onblur="validateMac(this);">
          		</div>
          		<div class="col-md-6 mb-2">
          			<label class="form-label fw-bold">IP ADDRESS <span class="text-danger">*</span></label>
          			<input type="text" name="router_ipv4" id="router_ipv4" value="<?php echo $arr['router_ipv4']; ?>" class="form-control" required>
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
<?php } ?>
