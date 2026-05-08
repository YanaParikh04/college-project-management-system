<?php
include '../config/db.php';
$msg='';

function safe($conn, $value){
  return mysqli_real_escape_string($conn, trim($value));
}

if(isset($_POST['submit'])){
  $memberCount = 0;
  if(isset($_POST['member_name'])){
    foreach($_POST['member_name'] as $i=>$name){
      $memberName = trim($name);
      $memberEnrollment = isset($_POST['member_enrollment'][$i]) ? trim($_POST['member_enrollment'][$i]) : '';
      $memberDepartment = isset($_POST['member_department'][$i]) ? trim($_POST['member_department'][$i]) : '';
      if($memberName != '' && $memberEnrollment != '' && $memberDepartment != ''){
        $memberCount++;
      }
    }
  }

  if($memberCount < 3){
    $msg='<div class="alert error">Please add at least 3 team members.</div>';
  } else {
    $leader=safe($conn,$_POST['leader_name']);
    $enroll=safe($conn,$_POST['enrollment_no']);
    $email=safe($conn,$_POST['email']);
    $department=safe($conn,$_POST['department']);
    $subject=safe($conn,$_POST['subject_name']);
    $title=safe($conn,$_POST['project_title']);
    $desc=safe($conn,$_POST['description']);

    $q="INSERT INTO teams(leader_name,enrollment_no,email,department,subject_name,project_title,description) VALUES('$leader','$enroll','$email','$department','$subject','$title','$desc')";

    if(mysqli_query($conn,$q)){
      $team_id=mysqli_insert_id($conn);

      foreach($_POST['member_name'] as $i=>$name){
        $mname=safe($conn,$name);
        $menroll=safe($conn,$_POST['member_enrollment'][$i]);
        $mdept=safe($conn,$_POST['member_department'][$i]);
        if($mname!='' && $menroll!='' && $mdept!=''){
          mysqli_query($conn,"INSERT INTO team_members(team_id,member_name,member_enrollment,member_department) VALUES('$team_id','$mname','$menroll','$mdept')");
        }
      }

      if(!empty($_FILES['project_files']['name'][0])){
        $uploadDir = '../uploads/';
        if(!is_dir($uploadDir)){
          mkdir($uploadDir, 0777, true);
        }

        $blockedExtensions = ['php','php3','php4','php5','phtml','exe','bat','cmd','sh','js'];

        foreach($_FILES['project_files']['name'] as $key=>$originalName){
          if($_FILES['project_files']['error'][$key] === UPLOAD_ERR_OK){
            $tmpName = $_FILES['project_files']['tmp_name'][$key];
            $fileSize = (int)$_FILES['project_files']['size'][$key];
            $fileType = mysqli_real_escape_string($conn, $_FILES['project_files']['type'][$key]);
            $cleanOriginalName = basename($originalName);
            $extension = strtolower(pathinfo($cleanOriginalName, PATHINFO_EXTENSION));

            if(in_array($extension, $blockedExtensions)){
              continue;
            }

            if($fileSize <= 10 * 1024 * 1024){
              $storedName = 'team_'.$team_id.'_'.time().'_'.$key.'.'.$extension;
              $targetPath = $uploadDir.$storedName;

              if(move_uploaded_file($tmpName, $targetPath)){
                $dbPath = 'uploads/'.$storedName;
                $safeOriginalName = mysqli_real_escape_string($conn, $cleanOriginalName);
                mysqli_query($conn,"INSERT INTO project_files(team_id,original_name,stored_name,file_path,file_type,file_size) VALUES('$team_id','$safeOriginalName','$storedName','$dbPath','$fileType','$fileSize')");
              }
            }
          }
        }
      }

      $msg='<div class="alert success">Team data submitted successfully.</div>';
    } else {
      $msg='<div class="alert error">Something went wrong. Please check database import/update.</div>';
    }
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register Team</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="navbar"><h2>Team Registration</h2><div><a href="../index.php">Home</a><a href="../admin/login.php">Faculty Login</a></div></div>
<div class="container"><div class="card"><h2>Submit Mini Project Details</h2><br><?php echo $msg; ?>
<form method="POST" enctype="multipart/form-data" onsubmit="return validateTeamForm();">
  <div class="form-grid">
    <div class="form-group"><label>Team Leader Name</label><input name="leader_name" required></div>
    <div class="form-group"><label>Leader Enrollment No</label><input name="enrollment_no" required></div>
    <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
    <div class="form-group"><label>Department</label><input name="department" placeholder="Example: Information Technology" required></div>
    <div class="form-group"><label>Subject Name</label><input name="subject_name" required></div>
    <div class="form-group"><label>Project Title</label><input name="project_title" required></div>
  </div>

  <div class="form-group"><label>Project Description</label><textarea name="description"></textarea></div>

  <div class="form-group">
    <label>Upload Project Files</label>
    <input type="file" name="project_files[]" multiple>
    <p class="small-note">You can upload multiple files like PDF, DOCX, PPT, ZIP, images, Excel, etc. Maximum file size: 10 MB each.</p>
  </div>

  <h3>Team Members</h3>
  <p class="note">Minimum 3 team members are required.</p><br>
  <div id="members">
    <div class="member-box"><div class="form-grid three-col"><div class="form-group"><label>Member 1 Name</label><input name="member_name[]" class="member-name" required></div><div class="form-group"><label>Member 1 Enrollment No</label><input name="member_enrollment[]" class="member-enrollment" required></div><div class="form-group"><label>Member 1 Department</label><input name="member_department[]" class="member-department" placeholder="Example: IT" required></div></div></div>
    <div class="member-box"><div class="form-grid three-col"><div class="form-group"><label>Member 2 Name</label><input name="member_name[]" class="member-name" required></div><div class="form-group"><label>Member 2 Enrollment No</label><input name="member_enrollment[]" class="member-enrollment" required></div><div class="form-group"><label>Member 2 Department</label><input name="member_department[]" class="member-department" placeholder="Example: IT" required></div></div></div>
    <div class="member-box"><div class="form-grid three-col"><div class="form-group"><label>Member 3 Name</label><input name="member_name[]" class="member-name" required></div><div class="form-group"><label>Member 3 Enrollment No</label><input name="member_enrollment[]" class="member-enrollment" required></div><div class="form-group"><label>Member 3 Department</label><input name="member_department[]" class="member-department" placeholder="Example: IT" required></div></div></div>
  </div>
  <br>
  <button class="btn" name="submit">Submit Team Data</button>
</form></div></div>
<script src="../assets/js/script.js"></script>
</body>
</html>
