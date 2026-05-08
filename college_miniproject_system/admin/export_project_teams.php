<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}
include '../config/db.php';

$filename = "submitted_project_teams_" . date('Y-m-d') . ".xls";
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

function safe($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Excel-friendly HTML table format.
// Every team is exported in one row with multiline member, enrollment, department and file details.
echo "<html>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<style>
    table { border-collapse: collapse; font-family: Arial, sans-serif; font-size: 11pt; }
    th { background: #24408f; color: #ffffff; font-weight: bold; text-align: center; border: 1px solid #999999; padding: 8px; }
    td { border: 1px solid #cfcfcf; padding: 8px; vertical-align: middle; mso-number-format:'\@'; }
    .center { text-align: center; }
    .wrap { white-space: pre-line; mso-data-placement:same-cell; }
</style>";
echo "</head>";
echo "<body>";
echo "<table>";

echo "<tr>";
echo "<th style='width:60px;'>ID</th>";
echo "<th style='width:130px;'>Subject</th>";
echo "<th style='width:160px;'>Project Title</th>";
echo "<th style='width:150px;'>Team Leader</th>";
echo "<th style='width:180px;'>Team Members</th>";
echo "<th style='width:160px;'>Enrollment No</th>";
echo "<th style='width:160px;'>Department</th>";
echo "<th style='width:220px;'>Uploaded Files</th>";
echo "<th style='width:110px;'>Status</th>";
echo "<th style='width:180px;'>Faculty Remarks</th>";
echo "<th style='width:160px;'>Submitted At</th>";
echo "</tr>";

$teams = mysqli_query($conn, "SELECT * FROM teams ORDER BY created_at DESC");

while ($team = mysqli_fetch_assoc($teams)) {
    $teamId = (int)$team['id'];

    $memberLines = [];
    $enrollmentLines = [];
    $departmentLines = [];

    // Add team leader enrollment and department first, then team members.
    $enrollmentLines[] = $team['enrollment_no'];
    $departmentLines[] = $team['department'];

    $memberQuery = mysqli_query($conn, "SELECT * FROM team_members WHERE team_id='$teamId' ORDER BY id ASC");
    $memberNo = 1;
    while ($member = mysqli_fetch_assoc($memberQuery)) {
        $memberLines[] = "Member " . $memberNo . ": " . $member['member_name'];
        $enrollmentLines[] = $member['member_enrollment'];
        $departmentLines[] = $member['member_department'];
        $memberNo++;
    }

    $fileLines = [];
    $fileQuery = mysqli_query($conn, "SELECT original_name FROM project_files WHERE team_id='$teamId' ORDER BY id ASC");
    while ($file = mysqli_fetch_assoc($fileQuery)) {
        $fileLines[] = $file['original_name'];
    }

    echo "<tr>";
    echo "<td class='center'>" . safe($team['id']) . "</td>";
    echo "<td>" . safe($team['subject_name']) . "</td>";
    echo "<td>" . safe($team['project_title']) . "</td>";
    echo "<td>" . safe($team['leader_name']) . "</td>";
    echo "<td class='wrap'>" . safe(implode("\n", $memberLines)) . "</td>";
    echo "<td class='wrap'>" . safe(implode("\n", $enrollmentLines)) . "</td>";
    echo "<td class='wrap'>" . safe(implode("\n", $departmentLines)) . "</td>";
    echo "<td class='wrap'>" . safe(implode("\n", $fileLines)) . "</td>";
    echo "<td class='center'>" . safe($team['status']) . "</td>";
    echo "<td class='wrap'>" . safe($team['remarks'] ?? '') . "</td>";
    echo "<td class='center'>" . safe($team['created_at']) . "</td>";
    echo "</tr>";
}

echo "</table>";
echo "</body>";
echo "</html>";
exit();
?>
