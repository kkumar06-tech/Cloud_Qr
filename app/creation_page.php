<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);


  
require_once 'qr_code/phpqrcode/qrlib.php';

$success = false;
$question = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $question = trim($_POST['question']);

    // Connect to Redis
    $redis = new Redis();
    
    try {
        $redis->connect('db', 6379); // Connecting to Redis server
       $redis->auth(['keshav', 'cloud4me']);
    } catch (Exception $e) {
        die("Could not connect to Redis: " . $e->getMessage());
    }

    // Generate a new survey ID (auto-increment)
    $survey_id = $redis->incr("next_survey_id"); // Increments the counter for survey IDs

    // Store the question and initialize vote counts
    $redis->hSet("survey:$survey_id", "question", $question);
    $redis->hSet("votes:$survey_id", "yes", 0);
    $redis->hSet("votes:$survey_id", "no", 0);

    // Prepare URLs for the survey
   $host = $_SERVER['HTTP_HOST']; // Automatically includes port like "localhost:8080"
  $survey_link = "http://$host/cloud-qr/app/voting_page.php?id=$survey_id";
  $result_link = "http://$host/cloud-qr/app/result_page.php?id=$survey_id";

    // Generate QR Code for the survey voting link
    $qr_dir = 'gen_qrcodes/';
    if (!file_exists($qr_dir)) {
        mkdir($qr_dir, 0777, true); // Create directory if it doesn't exist
    }

    $qr_file = $qr_dir . 'survey_' . $survey_id . '.png';
    QRcode::png($survey_link, $qr_file);

    // Set success flag to true after storing the survey and generating the QR code
    $success = true;
}
?>

<!-- HTML Form -->
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Survey</title>
<link rel="stylesheet" href="creation_page.css">
</head>
<body>
<?php if(!$success):?>
   <div id="main"> <h1>Create a Yes/No Survey</h1>
     <form method="POST" action="" class="submittion">
        <label>Enter your question:</label><br>
        <input type="text" name="question" required style="width: 300px;"><br><br>
        <input type="submit" value="Create Survey">
    </form>

</div>
<?php endif; ?>

<?php if ($success): ?>
    <h2><strong>Question:</strong> <?= htmlspecialchars($question) ?>
</div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="qr-section">
            <h3>Let's Start The Survey</h3>
            <p id="vote"><strong>Voting Link:</strong> <a href="<?= $survey_link ?>"><?= $survey_link ?></a></p>
            <h3>Scan QR Code to Vote:</h3>
        <p><img src="<?= $qr_file ?>" class="qr"></p>
	</div>

<a href="<?= $result_link ?>" class="result-button">Show Result</a>
<?php endif; ?>
</body>
</html>

