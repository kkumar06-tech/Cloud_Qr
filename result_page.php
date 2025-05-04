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
?>

<!DOCTYPE html>
<html>
<head>
    <title>Survey Results</title>
    <style>
        .bar {
            height: 30px;
            color: white;
            padding-left: 10px;
        }
        .yes { background: green; width: <?= $yes_count * 20 ?>px; }
        .no { background: red; width: <?= $no_count * 20 ?>px; }
    </style>
</head>
<body>
    <h2>Survey Results</h2>
    <p><strong>Question:</strong> <?= htmlspecialchars($question) ?></p>

    <p>Yes: <?= $yes_count ?></p>
    <div class="bar yes"><?= $yes_count ?></div>

    <p>No: <?= $no_count ?></p>
    <div class="bar no"><?= $no_count ?></div>
</body>
</html>

