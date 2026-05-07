<?php
session_start();
if(!isset($_SESSION['admin'])) header('location:login.php');
include '../config/db.php';
$id=(int)$_GET['id'];

if(isset($_POST['update'])){
  $status=mysqli_real_escape_string($conn,$_POST['status']);
  $remarks=mysqli_real_escape_string($conn,$_POST['remarks']);
  mysqli_query($conn,"UPDATE teams SET status='$status', remarks='$remarks' WHERE id='$id'");
}

$team=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM teams WHERE id='$id'"));
$members=mysqli_query($conn,"SELECT * FROM team_members WHERE team_id='$id' ORDER BY id ASC");
$files=mysqli_query($conn,"SELECT * FROM project_files WHERE team_id='$id' ORDER BY uploaded_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>View Team</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="navbar"><h2>Team Details</h2><a href="dashboard.php">Back</a></div>
<div class="container"><div class="card">
<h2><?php echo htmlspecialchars($team['project_title']); ?></h2><br>
<div class="details-grid">
  <p><b>Team Leader:</b> <?php echo htmlspecialchars($team['leader_name']); ?></p>
  <p><b>Leader Enrollment No:</b> <?php echo htmlspecialchars($team['enrollment_no']); ?></p>
  <p><b>Email:</b> <?php echo htmlspecialchars($team['email']); ?></p>
  <p><b>Department:</b> <?php echo htmlspecialchars($team['department']); ?></p>
  <p><b>Subject:</b> <?php echo htmlspecialchars($team['subject_name']); ?></p>
  <p><b>Submitted On:</b> <?php echo htmlspecialchars($team['created_at']); ?></p>
</div>
<p><b>Description:</b> <?php echo nl2br(htmlspecialchars($team['description'])); ?></p>
<br>
<h3>All Team Members</h3><br>
<table><tr><th>Role</th><th>Name</th><th>Enrollment No</th><th>Department</th></tr>
<tr><td><b>Team Leader</b></td><td><?php echo htmlspecialchars($team['leader_name']); ?></td><td><?php echo htmlspecialchars($team['enrollment_no']); ?></td><td><?php echo htmlspecialchars($team['department']); ?></td></tr>
<?php $count=1; while($m=mysqli_fetch_assoc($members)){ ?>
<tr><td><b>Team Member <?php echo $count; ?></b></td><td><?php echo htmlspecialchars($m['member_name']); ?></td><td><?php echo htmlspecialchars($m['member_enrollment']); ?></td><td><?php echo htmlspecialchars($m['member_department']); ?></td></tr>
<?php $count++; } ?>
</table>
<br>
<h3>Uploaded Files</h3><br>
<table><tr><th>File Name</th><th>Type</th><th>Size</th><th>Open</th></tr>
<?php if(mysqli_num_rows($files)==0){ ?>
<tr><td colspan="4">No files uploaded.</td></tr>
<?php } else { while($f=mysqli_fetch_assoc($files)){ ?>
<tr>
  <td><?php echo htmlspecialchars($f['original_name']); ?></td>
  <td><?php echo htmlspecialchars($f['file_type']); ?></td>
  <td><?php echo round($f['file_size']/1024,2); ?> KB</td>
  <td>
    <a class="btn" target="_blank" href="../<?php echo htmlspecialchars($f['file_path']); ?>">View</a>
    <a class="btn btn-dark" href="download_file.php?id=<?php echo (int)$f['id']; ?>">Download</a>
  </td>
</tr>
<?php }} ?>
</table>
<br>
<h3>Faculty Review</h3><br>
<form method="POST">
  <div class="form-group"><label>Status</label><select name="status"><option <?php if($team['status']=='Pending') echo 'selected'; ?>>Pending</option><option <?php if($team['status']=='Approved') echo 'selected'; ?>>Approved</option><option <?php if($team['status']=='Needs Changes') echo 'selected'; ?>>Needs Changes</option></select></div>
  <div class="form-group"><label>Remarks</label><textarea name="remarks"><?php echo htmlspecialchars($team['remarks']); ?></textarea></div>
  <button class="btn" name="update">Update Review</button>
</form>
</div></div></body></html>
