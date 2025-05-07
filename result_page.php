<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB setup
$host = 'localhost';
$db = 'survey_app';
$user = 'kkumar';
$pass = '@surveyapp4me';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get survey ID from URL
$survey_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get the question
$q_result = $conn->query("SELECT question FROM surveys WHERE id = $survey_id");
$question = "";
if ($q_result && $q_result->num_rows > 0) {
    $row = $q_result->fetch_assoc();
    $question = $row['question'];
}

// Count answers
$yes_count = 0;
$no_count = 0;

$count_result = $conn->query("SELECT result, COUNT(*) as total FROM responses WHERE survey_id = $survey_id GROUP BY result");
while ($row = $count_result->fetch_assoc()) {
    if ($row['result'] === 'yes') {
        $yes_count = $row['total'];
    } elseif ($row['result'] === 'no') {
        $no_count = $row['total'];
    }
}
$total = $yes_count + $no_count;
$yes_percent = $total > 0 ? round(($yes_count / $total) * 100) : 0;
$no_percent = $total > 0 ? round(($no_count / $total) * 100) : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Survey Results</title>
<link rel="stylesheet" href="result_page.css">

</head>
<body>
<h2>Survey Results</h2>
 <div class="container"> 
      <p class="question"><strong>Question:</strong> <?= htmlspecialchars($question) ?></p>
      <?php if ($total > 0): ?>
             <?php if ($yes_count > 0): ?>
        <div class="result-label">Yes: <?= $yes_count ?> (<?= $yes_percent ?>%)</div>
        <div class="bar yes" style="width: <?= $yes_percent ?>%;"> <?= $yes_count ?> (<?= $yes_percent ?>%)</div>
    <?php endif; ?>

    <?php if ($no_count > 0): ?>
        <div class="result-label">No: <?= $no_count ?> (<?= $no_percent ?>%)</div>
        <div class="bar no" style="width: <?= $no_percent ?>%;"> <?= $no_count ?> (<?= $no_percent ?>%)</div>
    <?php endif; ?>
        <?php else: ?>
            <p style="text-align:center;color:#333;  ">No responses submitted yet.</p>
        <?php endif; ?>
  </div>
</body>
</html>
