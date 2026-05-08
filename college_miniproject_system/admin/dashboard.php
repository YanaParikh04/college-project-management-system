<?php
session_start();
if(!isset($_SESSION['admin'])) header('location:login.php');
include '../config/db.php';
$teams=mysqli_query($conn,"SELECT * FROM teams ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="navbar"><h2>Faculty Dashboard</h2><div><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div></div>
<div class="container wide"><div class="page-header"><h2>Submitted Mini Project Teams</h2><a class="btn export-btn" href="export_project_teams.php">Export to Excel</a></div><br>
<table>
<tr><th>ID</th><th>Department</th><th>Subject</th><th>Project Title</th><th>Team Leader</th><th>Members</th><th>Files</th><th>Status</th><th>Action</th></tr>
<?php while($row=mysqli_fetch_assoc($teams)){
  $teamId = $row['id'];
  $cls=str_replace(' ','',$row['status']);
  $members=mysqli_query($conn,"SELECT * FROM team_members WHERE team_id='$teamId' ORDER BY id ASC");
  $files=mysqli_query($conn,"SELECT COUNT(*) AS total_files FROM project_files WHERE team_id='$teamId'");
  $fileCount=mysqli_fetch_assoc($files)['total_files'];
?>
<tr>
  <td><?php echo $row['id']; ?></td>
  <td><?php echo htmlspecialchars($row['department']); ?></td>
  <td><?php echo htmlspecialchars($row['subject_name']); ?></td>
  <td><?php echo htmlspecialchars($row['project_title']); ?></td>
  <td><?php echo htmlspecialchars($row['leader_name']); ?><br><small><?php echo htmlspecialchars($row['enrollment_no']); ?></small></td>
  <td>
    <?php $count=1; while($m=mysqli_fetch_assoc($members)){ ?>
      <b>Member <?php echo $count; ?>:</b> <?php echo htmlspecialchars($m['member_name']); ?> <small>(<?php echo htmlspecialchars($m['member_enrollment']); ?>, <?php echo htmlspecialchars($m['member_department']); ?>)</small><br>
    <?php $count++; } ?>
  </td>
  <td><?php echo $fileCount; ?> file(s)</td>
  <td><span class="badge <?php echo $cls; ?>"><?php echo $row['status']; ?></span></td>
  <td><a class="btn" href="view_team.php?id=<?php echo $row['id']; ?>">View</a></td>
</tr>
<?php } ?>
</table></div></body></html>
