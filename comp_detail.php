<?php
// Set default session if not set
if(!isset($_SESSION['off_code_abhilekh'])){
    $sql = "SELECT OFFCODE FROM defoffice ORDER BY RAND() LIMIT 1";
    $result = mysqli_query($conn, $sql);
    if($row = mysqli_fetch_assoc($result)){
        $_SESSION['off_code_abhilekh'] = $row['OFFCODE'];
    } else {
        $_SESSION['off_code_abhilekh'] = 1; // fallback
    }
}

if(isset($_SESSION['off_code_abhilekh'])):
   
  if(isset($_POST['submit']))
  {
      $unitcode=trim($_POST['unitcode']); 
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
      $internet_browser=implode(", ", $_POST['internet_browser']); 
      $other_software=trim($_POST['other_software']); 
      $remarks=trim($_POST['remarks']);
      
      //Check if other selected in list
      $chkdept=mysqli_query($conn,"SELECT deptname FROM defdepartment WHERE deptname='$department'");
      if(mysqli_num_rows($chkdept)<1 && $department!=''){
        mysqli_query($conn, "INSERT INTO defdepartment (deptname) VALUES('$department')");
      }
      $chkos=mysqli_query($conn,"SELECT osedition FROM defosedition WHERE osedition='$os_edition'");
      if(mysqli_num_rows($chkos)<1 && $os_edition!=''){
        mysqli_query($conn, "INSERT INTO defosedition (osedition) VALUES('$os_edition')");
      }
      $chkcontype=mysqli_query($conn,"SELECT conntypename FROM defconntype WHERE conntypename='$connection_type'");
      if(mysqli_num_rows($chkcontype)<1 && $connection_type!=''){
        mysqli_query($conn, "INSERT INTO defconntype (conntypename) VALUES('$connection_type')");
      }
      $chksercices=mysqli_query($conn,"SELECT servicesname FROM defservices WHERE servicesname='$services'");
      if(mysqli_num_rows($chksercices)<1 && $services!=''){
        mysqli_query($conn, "INSERT INTO defservices (servicesname) VALUES('$services')");
      }
      $chkantivirus=mysqli_query($conn,"SELECT avname FROM defantivirus WHERE avname='$antivirus'");
      if(mysqli_num_rows($chkantivirus)<1 && $antivirus!=''){
        mysqli_query($conn, "INSERT INTO defantivirus (avname) VALUES('$antivirus')");
      }
      $chkoffice=mysqli_query($conn,"SELECT offpkgname FROM defofficepkg WHERE offpkgname='$office_package'");
      if(mysqli_num_rows($chkoffice)<1 && $office_package!=''){
        mysqli_query($conn, "INSERT INTO defofficepkg (offpkgname) VALUES('$office_package')");
      }
      
      $ins="INSERT INTO tblcomputer
    (unitcode,computer_type, department, device_owner, os_edition, processor, device_memory, systemtype, computername, domain_workgroup, activation_status, mac, ipv4, connection_type, services, antivirus, office_package, internet_browser, other_software, remarks)
    VALUES ($unitcode, '$computer_type', '$department', '$device_owner', '$os_edition', '$processor', $device_memory, $systemtype, '$computername', '$domain_workgroup', '$activation_status', '$mac', '$ipv4', '$connection_type', '$services', '$antivirus', '$office_package','$internet_browser', '$other_software', '$remarks')";
      
      $qins=mysqli_query($conn, $ins) or die(mysqli_error($conn));
      if($qins)
      {?>
          <script type="text/javascript">
                 alert("Computer/Device detail added successfully.");
                 self.location='index.php?page=comp_detail';
                 </script>
      <?php }  
  }

$unitcode=$_SESSION['off_code_abhilekh'];
?>

<div class="container-fluid py-4">
<!-- Computer Entry Form -->
<div class="table-card mb-4">
    <div class="card-header">
        <h4><i class="fas fa-laptop me-2"></i>कम्युटरहरुको विवरण दाखिला गर्नुहोस्</h4>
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
            <input type="hidden" name="unitcode" value="<?php echo $_SESSION['off_code_abhilekh'];?>">
            
            <h6 class="text-muted border-bottom pb-1 mb-2"><i class="fas fa-info-circle me-1"></i>Basic Information</h6>
            <div class="row mb-2">
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">कम्प्युटरको प्रकार <span class="text-danger">*</span></label>
                    <select name="computer_type" id="computer_type" class="form-select" required>
                        <option value="">--छान्नुहोस्--</option>
                        <option value="Desktop">Desktop</option>
                        <option value="Laptop">Laptop</option>
                    </select>
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">प्रयोग भैरहेको शाखा <span class="text-danger">*</span></label>
                    <select name="department" class="form-select" required onchange="enableother(this);">
                        <option value="">--छान्नुहोस्--</option>
                        <?php
                        $sql= "SELECT deptname FROM defdepartment ORDER BY deptid";
                        $res= mysqli_query($conn, $sql);
                        while($data= mysqli_fetch_array($res)):
                            ?>
                            <option value="<?php echo $data['deptname'];?>"><?php echo $data['deptname'];?></option>
                        <?php endwhile; ?>
                        <option value="Other">Other</option>
                    </select>
                    <input type="text" name="department" id="department" class="form-control mt-1" placeholder="Other Department" style='display:none;'/>
                </div>
            </div>
            
            <div class="row mb-2">
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">निकासाको प्रकार <span class="text-danger">*</span></label>
                    <select name="device_owner" id="device_owner" class="form-select" required>
                        <option value="">--छान्नुहोस्--</option>
                        <option value="Nepali Army Issued">Nepali Army Issued</option>
                        <option value="Private Fund">Private Fund</option>
                    </select>
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">अप्रेटिङ्ग सिस्टम <span class="text-danger">*</span></label>
                    <select name="os_edition" class="form-select" required onchange="enableother(this);">
                        <option value="">--छान्नुहोस्--</option>
                        <?php
                        $sql= "SELECT osedition FROM defosedition ORDER BY osid";
                        $res= mysqli_query($conn, $sql);
                        while($data= mysqli_fetch_array($res)):
                            ?>
                            <option value="<?php echo $data['osedition'];?>"><?php echo $data['osedition'];?></option>
                        <?php endwhile; ?>
                        <option value="Other">Other</option>
                    </select>
                    <input type="text" name="os_edition" id="os_edition" class="form-control mt-1" placeholder="Other OS Edition" style='display:none;'/>
                </div>
            </div>
            
            <h6 class="text-muted border-bottom pb-1 mb-2 mt-2"><i class="fas fa-microchip me-1"></i>Hardware Details</h6>
            <div class="row mb-2">
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">प्रोसेसर <span class="text-danger">*</span></label>
                    <input type="text" name="processor" id="processor" value="" class="form-control" required placeholder="eg: Intel Core i7-9700">
                </div>
                <div class="col-md-3 mb-2">
                    <label class="form-label fw-bold">RAM <span class="text-danger">*</span></label>
                    <select name="device_memory" id="device_memory" class="form-select" required>
                        <option value="">--छान्नुहोस्--</option>
                        <option value="<1"><1</option>
                        <?php for ($i=1;$i<=16;$i++){?>
                        <option value="<?php echo $i;?>"><?php echo $i;?> GB</option>
                        <?php } ?>
                        <option value=">16">>16 GB</option>
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="form-label fw-bold">सिस्टम विट <span class="text-danger">*</span></label>
                    <select name="systemtype" id="systemtype" class="form-select" required>
                        <option value="">--छान्नुहोस्--</option>
                        <option value="32">32 Bit</option>
                        <option value="64">64 Bit</option>
                    </select>
                </div>
            </div>
            
            <div class="row mb-2">
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">कम्प्युटरको नाम <span class="text-danger">*</span></label>
                    <input type="text" name="computername" id="computername" value="" class="form-control" required>
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">डोमेन/वर्कग्रुप <span class="text-danger">*</span></label>
                    <select name="domain_workgroup" id="domain_workgroup" class="form-select" required>
                        <option value="">--छान्नुहोस्--</option>
                        <option value="Domain">Domain</option>
                        <option value="Work Group">Work Group</option>
                    </select>
                </div>
            </div>
            
            <h6 class="text-muted border-bottom pb-1 mb-2 mt-2"><i class="fas fa-network-wired me-1"></i>Network Information</h6>
            <div class="row mb-2">
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">MAC ADDRESS <span class="text-danger">*</span></label>
                    <input type="text" name="mac" id="mac" value="" class="form-control" required maxlength="17" onkeydown="doInsert(this);" onblur="validateMac(this);" placeholder="AA:BB:CC:DD:EE:FF">
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">IP ADDRESS <span class="text-danger">*</span></label>
                    <input type="text" name="ipv4" id="ipv4" value="" class="form-control" required>
                </div>
            </div>
            
            <div class="row mb-2">
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">नेटको प्रकार <span class="text-danger">*</span></label>
                    <select name="connection_type" class="form-select" required onchange="enableother(this);">
                        <option value="">--छान्नुहोस्--</option>
                        <?php
                        $sql= "SELECT conntypename FROM defconntype ORDER BY conntypeid";
                        $res= mysqli_query($conn, $sql);
                        while($data= mysqli_fetch_array($res)):
                            ?>
                            <option value="<?php echo $data['conntypename'];?>"><?php echo $data['conntypename'];?></option>
                        <?php endwhile; ?>
                        <option value="Other">Other</option>
                    </select>
                    <input type="text" name="connection_type" id="connection_type" class="form-control mt-1" placeholder="Other" style='display:none;'/>
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">एक्टिभ भए/नभएको <span class="text-danger">*</span></label>
                    <select name="activation_status" id="activation_status" class="form-select" required>
                        <option value="">--छान्नुहोस्--</option>
                        <option value="activated">Activated</option>
                        <option value="not activated">Not Activated</option>
                    </select>
                </div>
            </div>
            
            <h6 class="text-muted border-bottom pb-1 mb-2 mt-2"><i class="fas fa-cogs me-1"></i>Software</h6>
            <div class="row mb-2">
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">प्रयोग गर्ने सेवा <span class="text-danger">*</span></label>
                    <select name="services" class="form-select" required onchange="enableother(this);">
                        <option value="">--छान्नुहोस्--</option>
                        <?php
                        $sql= "SELECT servicesname FROM defservices ORDER BY servicesid";
                        $res= mysqli_query($conn, $sql);
                        while($data= mysqli_fetch_array($res)):
                            ?>
                            <option value="<?php echo $data['servicesname'];?>"><?php echo $data['servicesname'];?></option>
                        <?php endwhile; ?>
                        <option value="Other">Other</option>
                    </select>
                    <input type="text" name="services" id="services" class="form-control mt-1" placeholder="Other" style='display:none;'/>
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">एन्टिभाईरस <span class="text-danger">*</span></label>
                    <select name="antivirus" class="form-select" required onchange="enableother(this);">
                        <option value="">--छान्नुहोस्--</option>
                        <?php
                        $sql= "SELECT avname FROM defantivirus ORDER BY avid";
                        $res= mysqli_query($conn, $sql);
                        while($data= mysqli_fetch_array($res)):
                            ?>
                            <option value="<?php echo $data['avname'];?>"><?php echo $data['avname'];?></option>
                        <?php endwhile; ?>
                        <option value="Other">Other</option>
                    </select>
                    <input type="text" name="antivirus" id="antivirus" class="form-control mt-1" placeholder="Other" style='display:none;'/>
                </div>
            </div>
            
            <div class="row mb-2">
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">अफिस प्याकेज <span class="text-danger">*</span></label>
                    <select name="office_package" class="form-select" required onchange="enableother(this);">
                        <option value="">--छान्नुहोस्--</option>
                        <?php
                        $sql= "SELECT offpkgname FROM defofficepkg ORDER BY offpkgid";
                        $res= mysqli_query($conn, $sql);
                        while($data= mysqli_fetch_array($res)):
                            ?>
                            <option value="<?php echo $data['offpkgname'];?>"><?php echo $data['offpkgname'];?></option>
                        <?php endwhile; ?>
                        <option value="Other">Other</option>
                    </select>
                    <input type="text" name="office_package" id="office_package" class="form-control mt-1" placeholder="Other" style='display:none;'/>
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">ब्राउजरहरु</label>
                    <select id="second" data-placeholder="ब्राउजर छान्नुहोस् ..." name="internet_browser[]" class="form-select" multiple>
                        <?php
                        $sql= "SELECT browsername FROM defbrowser ORDER BY browserid";
                        $res= mysqli_query($conn, $sql);
                        while($data= mysqli_fetch_array($res)):
                            ?>
                            <option value="<?php echo $data['browsername'];?>"><?php echo $data['browsername'];?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            
            <div class="row mb-2">
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">अन्य सफ्टवेयरहरु</label>
                    <input type="text" name="other_software" id="other_software" value="" class="form-control" placeholder="Eg:Adobe Photoshop">
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label fw-bold">अन्य नोट</label>
                    <textarea name="remarks" id="remarks" class="form-control" rows="2"></textarea>
                </div>
            </div>
            
            <div class="row mt-2">
                <div class="col-12">
                    <button type="submit" id="btnsave" class="btn btn-primary" name="submit">
                        <i class="fas fa-save me-1"></i>Save
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Computer List -->
<div class="table-card">
    <div class="card-header">
        <h4><i class="fas fa-list me-2"></i>कम्प्यूटर विवरण सूची</h4>
        <div class="header-right">
            <div class="window-dots">
                <span class="window-dot dot-red"></span>
                <span class="window-dot dot-yellow"></span>
                <span class="window-dot dot-green"></span>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <button type="button" onclick="exportToExcel('compTable')" class="btn btn-success btn-sm">
                <i class="fas fa-file-excel me-1"></i> Export
            </button>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable mb-0" id="compTable">
                <thead class="table-dark">
                    <tr>
                        <th><i class="fas fa-hashtag me-1"></i>सि.नं.</th>
                        <th><i class="fas fa-desktop me-1"></i>कम्युटरको प्रकार</th>
                        <th><i class="fas fa-building me-1"></i>शाखा</th>
                        <th><i class="fas fa-hand-holding me-1"></i>निकासा</th>
                        <th><i class="fas fa-desktop me-1"></i>कम्प्युटरको नाम</th>
                        <th><i class="fas fa-windows me-1"></i>OS</th>
                        <th><i class="fas fa-microchip me-1"></i>प्रोसेसर</th>
                        <th><i class="fas fa-memory me-1"></i>RAM</th>
                        <th><i class="fas fa-ethernet me-1"></i>MAC</th>
                        <th><i class="fas fa-network-wired me-1"></i>IP</th>
                        <th><i class="fas fa-server me-1"></i>Service</th>
                        <th><i class="fas fa-shield-alt me-1"></i>Antivirus</th>
                        <th><i class="fas fa-cogs me-1"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sn=0;
                    $sql="SELECT * FROM tblcomputer where unitcode='{$_SESSION['off_code_abhilekh']}'";
                    $qry=mysqli_query($conn,$sql) or die(mysqli_error($conn));
                    while($r=mysqli_fetch_array($qry)):
                        $sn++;
                    ?>
                    <tr>
                        <td><?php echo $sn; ?></td>
                        <td><?php echo $r['computer_type'];?></td>
                        <td><?php echo $r['department'];?></td>
                        <td><?php echo $r['device_owner'];?></td>
                        <td><?php echo $r['computername'];?></td>
                        <td><?php echo $r['os_edition'];?></td>
                        <td><?php echo $r['processor'];?></td>
                        <td><?php echo $r['device_memory'];?></td>
                        <td><?php echo $r['mac'];?></td>
                        <td><?php echo $r['ipv4'];?></td>
                        <td><?php echo $r['services'];?></td>
                        <td><?php echo $r['antivirus'];?></td>
                        <td>
                            <a href="index.php?page=detail_edit&editid=<?php echo base64_encode($r['id']); ?>" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="index.php?page=detail_delete&deleteid=<?php echo base64_encode($r['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')" title="Delete">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php 
endif;
?>
