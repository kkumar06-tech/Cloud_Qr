<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

$redis = new Redis();
$redis->connect('db', 6379); // Connect to the Redis server
   $redis->auth(['keshav', 'cloud4me']);

// Get survey ID from URL
$survey_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get the question from Redis
$question = $redis->hGet("survey:$survey_id", "question");

if (!$question) {
    echo "Survey not found.";
    exit;
}

// Get the counts for "yes" and "no" responses from Redis
$yes_count = (int) $redis->hGet("votes:$survey_id", "yes");
$no_count = (int) $redis->hGet("votes:$survey_id", "no");

// Calculate the total responses and percentages
$total = $yes_count + $no_count;
$yes_percent = $total > 0 ? number_format(($yes_count / $total) * 100) : 0;
$no_percent = $total > 0 ? number_format(($no_count / $total) * 100) : 0;
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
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
