<?php
if(isset($_POST['submit']))
  {
    //require_once('include/config.php');
   
    $unitcode=trim($_POST['unitcode']); 
    $unitdistrict=trim($_POST['unitdistrict']);
    $unit_address=trim($_POST['unit_address']); 
    $emailid=trim($_POST['emailid']); 
    $phoneno=trim($_POST['phoneno']); 
    $focalofficer=trim($_POST['focalofficer']); 
    $mobileno=trim($_POST['mobileno']); 
    $computerip=$_SERVER['REMOTE_ADDR']; 
    $id=trim($_POST['id']);

    if($id==''){
       $ins="INSERT INTO tblunitdetail
   (unitcode, unitdistrict, unit_address, emailid, phoneno, focalofficer, mobileno, computerip)
   VALUES ($unitcode, '$unitdistrict','$unit_address', '$emailid', '$phoneno', '$focalofficer', '$mobileno','$computerip')";
    }else{
       $ins="UPDATE tblunitdetail set unitdistrict='$unitdistrict', unit_address='$unit_address', emailid='$emailid', phoneno='$phoneno', focalofficer='$focalofficer', mobileno='$mobileno', computerip='$computerip' where id=$id";
    }
      
      $qins=mysqli_query($conn, $ins) or die(mysqli_error($conn));
      if($qins)
      {?>
          <script type="text/javascript">
                 alert("Unit detail added successfully.");
                 self.location='index.php?page=home';
                 </script>
      <?php }
    }

if(isset($_SESSION['off_code_abhilekh'])){
$unitcode=$_SESSION['off_code_abhilekh'];
$sql="SELECT * from tblunitdetail where unitcode=$unitcode";
$qry=mysqli_query($conn, $sql) or die(mysqli_error($conn));
$total_records = mysqli_num_rows($qry);
$arr = $total_records > 0 ? mysqli_fetch_array($qry) : null;
if($arr && isset($arr['unit_address'])){
    $unitdistrict=$arr['unitdistrict'];
    $unit_address=$arr['unit_address'];
    $emailid=$arr['emailid'];
    $phoneno=$arr['phoneno'];
    $focalofficer=$arr['focalofficer'];
    $mobileno=$arr['mobileno'];
    $id=$arr['id'];
} else {
    $unitdistrict = '';
    $unit_address = '';
    $emailid = '';
    $phoneno = '';
    $focalofficer = '';
    $mobileno = '';
    $id = '';
}
?>
<div class="container-fluid py-4">
<div class="table-card">
    <div class="card-header">
        <h4><i class="fas fa-building me-2"></i>युनिटको विवरण प्रविष्ट गर्नुहोस्</h4>
        <div class="header-right">
            <div class="window-dots">
                <span class="window-dot dot-red"></span>
                <span class="window-dot dot-yellow"></span>
                <span class="window-dot dot-green"></span>
            </div>
        </div>
    </div>
    <div class="card-body pt-3">
        <form name="unitinfo" id="unitinfo" method="post" action="">
            <input type="hidden" name="id" value="<?php echo $id;?>">
            <input type="hidden" name="unitcode" value="<?php echo $_SESSION['off_code_abhilekh'];?>">
            
            <!-- Basic Information -->
            <h6 class="text-muted border-bottom pb-1 mb-2"><i class="fas fa-info-circle me-1"></i>Basic Information</h6>
            <div class="row mb-2">
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">युनिटको नाम <span class="text-danger">*</span></label>
                    <input type="text" name="unit_name" id="unit_name" value="<?php echo getOfficeUnicode($unitcode); ?>" class="form-control" readonly>
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">युनिट रहेको जिल्ला <span class="text-danger">*</span></label>
                    <select name="unitdistrict" id="unitdistrict" class="form-select" required>
                        <option value="0">Select District</option>
                        <?php
                        $sql= "SELECT districtid, distname FROM defdistrict ORDER BY distname";
                        $res= mysqli_query($conn, $sql);
                        while($data= mysqli_fetch_array($res)):
                            ?>
                            <option value="<?php echo $data['districtid']; ?>" <?php echo (isset($arr['unitdistrict']) && $arr['unitdistrict']==$data['districtid'])?'selected':'';?>><?php echo $data['distname']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            
            <!-- Address & Contact -->
            <h6 class="text-muted border-bottom pb-1 mb-2 mt-2"><i class="fas fa-map-marker-alt me-1"></i>Address & Contact</h6>
            <div class="row mb-2">
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">युनिटको ठेगाना <span class="text-danger">*</span></label>
                    <input type="text" name="unit_address" id="unit_address" value="<?php echo $arr['unit_address'] ?? ''; ?>" class="form-control" required>
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">युनिटको ईमेल <span class="text-danger">*</span></label>
                    <input type="email" name="emailid" id="emailid" value="<?php echo $arr['emailid'] ?? ''; ?>" class="form-control" onblur="checkEmail(this.value)" required>
                </div>
            </div>
            
            <!-- Phone Numbers -->
            <h6 class="text-muted border-bottom pb-1 mb-2 mt-2"><i class="fas fa-phone me-1"></i>Phone Numbers</h6>
            <div class="row mb-2">
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">युनिटको फोन नं <span class="text-danger">*</span></label>
                    <input type="text" name="phoneno" id="phoneno" value="<?php echo $arr['phoneno'] ?? ''; ?>" class="form-control" onkeypress="return isNumber(event)" onblur="validatePhoneNo(this);" maxlength="10" required>
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">मोबाइल नं <span class="text-danger">*</span></label>
                    <input type="text" name="mobileno" id="mobileno" value="<?php echo $arr['mobileno'] ?? ''; ?>" class="form-control" onkeypress="return isNumber(event)" onblur="validateMobileNo(this);" maxlength="10" required>
                </div>
            </div>
            
            <!-- Focal Officer -->
            <h6 class="text-muted border-bottom pb-1 mb-2 mt-2"><i class="fas fa-user-tie me-1"></i>Focal Officer</h6>
            <div class="row mb-3">
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">सम्पर्क अधिकृत <span class="text-danger">*</span></label>
                    <input type="text" name="focalofficer" id="focalofficer" value="<?php echo $arr['focalofficer'] ?? ''; ?>" class="form-control" required>
                </div>
            </div>
            
            <!-- Submit Button -->
            <div class="row">
                <div class="col-12">
                    <button type="submit" id="btnsave" class="btn btn-primary" name="submit">
                        <i class="fas fa-save me-1"></i><?php if($total_records<1){ echo 'Save';}else{ echo 'Update';}?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php  } ?>
