
 <?php
	if(isset($_POST['submit']))
	{
		//require_once('include/config.php');
        $id=$_POST['id'];
    $unitcode=trim($_POST['unitcode']); 
    $devtype=trim($_POST['devtype']);
    $devcompname=trim($_POST['devcompname']); 
    $devsim1=trim($_POST['devsim1']);
    // $devsim2=trim($_POST['devsim2']);
    $devmodelno=trim($_POST['devmodelno']);
    $devmobno1=trim($_POST['devmobno1']) ;
    // $devmobno2=trim($_POST['devmobno2']);
    $devimei1=trim($_POST['devimei1']); 
    // $devimei2=trim($_POST['devimei2']); 
    $devmac=trim($_POST['devmac']); 
    $devremarks=trim($_POST['devremarks']);
		
		 
$ins="UPDATE tblotherdevices SET devtype='$devtype', devcompname='$devcompname', devsim1='$devsim1',  devmodelno='$devmodelno', devmobno1='$devmobno1',  devimei1='$devimei1',  devmac='$devmac', devremarks='$devremarks' WHERE unitcode='$unitcode' and devid='$id' ";
$qins=mysqli_query($conn, $ins) or die(mysqli_error($conn));
if($qins)
{?>
        <script type="text/javascript">
        alert("Other device updated successfully.");
        self.location='index.php?page=other_devices';
        </script>
<?php }
}
if(isset($_SESSION['off_code_abhilekh'])){
$unitcode=$_SESSION['off_code_abhilekh'];
?>
<?php
if(isset($_GET['editid']) && isset($_SESSION['off_code_abhilekh'])){
$unitcode=$_SESSION['off_code_abhilekh'];
$id=base64_decode($_GET['editid']);
$sql="SELECT * from tblotherdevices where devid=$id";
$qry=mysqli_query($conn, $sql) or die(mysqli_error($conn));
$arr=mysqli_fetch_array($qry);
?>
<div id="wrapper">  
 <div id="pagewrapper-cover">
      <div class="pageheader"><span>मोबाइल तथा अन्य उपकरणहरुको विवरण दाखिला फाराम</span></div>
      <div class="page">
		<form id="send" method="post" action="">
     	 <table width="100%">
        <tr>
          <td width="194" ><div align="right" class="label" >उपकरण :</div></td>
          <td width="819">
          <select style="width:350px;" name="devtype" class="big" required>  
         <option value="">--छान्नुहोस्--</option>  
         <option value="Mobile" <?php if($arr['devtype']=="Mobile"){ echo 'selected';}?>>Mobile</option> 
         <option value="Tablet" <?php if($arr['devtype']=="Tablet"){ echo 'selected';}?>>Tablet</option> 
         <option value="iPad" <?php if($arr['devtype']=="iPad"){ echo 'selected';}?>>iPad</option> 
         <option value="VoIP" <?php if($arr['devtype']=="VoIP"){ echo 'selected';}?>>VoIP</option>  
         <option value="Other" <?php if($arr['devtype']=="Other"){ echo 'selected';}?>>Other</option>      
          </select>
         </td>
     </tr>

        <tr>
          <td width="194" ><div align="right" class="label" >निर्माता कम्पनी :</div></td>
          <td width="819">
          <select style="width:350px;" name="devcompname" class="big" required>  
         <option value="">--छान्नुहोस्--</option>         
            <?php
         $sql= "SELECT mcompname FROM defmobilecompany ORDER BY mcompid";
                $res= mysqli_query($conn, $sql);
                while($data= mysqli_fetch_array($res)):
                    ?>       
             <option value="<?php echo $data['mcompname'];?>" <?php if($arr['devcompname']==$data['mcompname']){ echo 'selected';}?>><?php echo $data['mcompname'];?></option>
              <?php
endwhile;
?>
         </td>
     </tr>
      <tr>
          <td width="194" ><div align="right" class="label" >मोडेल :</div></td>
          <td width="819">
          <input type="text" value="<?php echo $arr['devmodelno'];?>" style="width:350px; margin-top:10px" name="devmodelno" id="devmodelno" required >           
         </td>
     </tr>
    

     <tr>
          <td width="194" ><div align="right" class="label" >IMEI नम्वर :</div></td>
          <td>
           <input type="text"  name="devimei1" value="<?php echo $arr['devimei1'];?>" maxlength="15" onkeypress="return isNumber(event)" onblur="validateIMEI(this);" required>               
          <span class="label" >सिमकार्ड :</span>
         
          <select style="width:160px;"  name="devsim1" required>  
         <option value="">--छान्नुहोस्--</option>         
            <?php
         $sql= "SELECT msimprovider FROM defsiminfo ORDER BY msimid";
                $res= mysqli_query($conn, $sql);
                while($data= mysqli_fetch_array($res)):
                    ?>       
             <option value="<?php echo $data['msimprovider'];?>" <?php if($arr['devsim1']==$data['msimprovider']){echo 'selected';}?>><?php echo $data['msimprovider'];?></option>
              <?php
endwhile;
?>
<option value="Other">Other</option>
</select>
        <span class="label" >मोबाईल नं. :</span>
          <input type="text" style="width:160px;margin-top:10px" name="devmobno1" value="<?php echo $arr['devmobno1'];?>" required maxlength="10" onkeypress="return isNumber(event)"  onblur="validateMobileNo(this);">           
         </td>
     </tr>
     
      
      <tr>
          <td width="194" ><div align="right" class="label" >MAC ADDRESS :</div></td>
          <td width="819">
          <input type="text" name="devmac" id="devmac" value="<?php echo $arr['devmac'];?>" placeholder="AE:BC:7F:29:33" class="big" required  maxlength="17" onkeydown="doInsert(this);" onblur="validateMac(this);">
         </td>
     </tr>
     
   
      <tr>
          <td width="194" ><div align="right" class="label" >अन्य नोट :</div></td>
          <td width="819">
          <input type="text" name="devremarks" id="devremarks" value="<?php echo $arr['devremarks'];?>" class="big" >
         </td>
     </tr>
       
         
       
     	 <tr>
      		<td><div align="right" class="label"></div></td>
      		<td>
            <input type="hidden" name="id" value="<?php echo $id;?>">
            <input type="hidden" name="unitcode" value="<?php echo $_SESSION['off_code_abhilekh'];?>">
            <input type="submit" id="btnsave"  class="submit" name="submit" value="Update" >
     	 </tr>
    	</table>
		</form>
        
 <div class="reportview">       
<table class="tablesorter" cellspacing="1" >
         
<thead> 
  <tr>
        <th>सि.नं.</th>
        <th>उपकरण</th>
        <th>निमार्ता कंपनी</th>
        <th>मोडेल</th>
        <th>IMEI नम्बर</th>
        <th>सिमकार्ड</th>
         <th>मोबाईल नं.</th>
        <th>MAC ADDRESS</th>
        <th>कैफियत</th>
        <th>संशोधन/हटाउनु</th>    
  </tr>
</thead> 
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
    <td><?php echo $r['devimei1'];  ?><?php if($r['devimei2']!=''){echo ', '. $r['devimei2'];}?></td>
   <td><?php echo $r['devsim1'];  ?><?php if($r['devsim2']!=''){echo ', '. $r['devsim2'];}?></td>
   <td><?php echo $r['devmobno1'];?><?php if($r['devmobno1']!=''){echo ', '. $r['devmobno2'];}?></td>
    <td><?php echo $r['devmac'];  ?></td>
    <td><?php echo $r['devremarks'];  ?></td>
  
  
    <td><a href="index.php?page=other_edit&editid=<?php echo base64_encode($r['devid']); ?>">Edit</a>/
    <a href="index.php?page=other_delete&deleteid=<?php echo base64_encode($r['devid']); ?>" onclick="return confirm('Are you sure you want to delete?')">Delete</a>
    </td>
  </tr>
  <?php
  
  }
  ?>
 
</table>
</div>

      
   </div>
 </div>
 <?php } ?>
<?php } ?>