<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$redis = new Redis();
$redis->connect('db', 6379); // Connecting to Redis server
$redis->auth(['keshav', 'cloud4me']);

// Get survey ID from URL
$survey_id = isset($_GET['id']) ? intval($_GET['id']) : 0;


// Get the survey question from Redis

$question = $redis->hGet("survey:$survey_id", "question");

if (!$question) {
    echo "Survey not found.";
    exit;
}


// Check if the form was submitted
$formSubmitted = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $answer = $_POST['answer'];
    $redis->hIncrBy("votes:$survey_id", $answer, 1);
    $formSubmitted = true;
}

// Get the survey question from Redis

?>

<!-- HTML Part -->
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vote</title>
    <link rel="stylesheet" href="voting_page.css">
</head>
<body>
 <div class="container <?php echo $formSubmitted ? 'submitted' : ''; ?>">

    <?php if (!$formSubmitted): ?>
        <!-- Display the form if the user hasn't submitted their vote -->
    <h2 class="question"><?php echo htmlspecialchars($question); ?></h2>	
<form method="POST" action="">
            <div class="options">
                <label>
                    <input type="radio" name="answer" value="yes" required>
                   <span>Yes</span>
                </label>
                <label>
                    <input type="radio" name="answer" value="no">
                    <span>No</span>
                </label>
            </div>
            <button type="submit">Submit Vote</button>
        </form>
    <?php else: ?>
        <!-- Display a thank you message and the image after the vote is submitted -->
        <h3>!!!Thank you!!!</h3>
    <?php endif; ?>
</div>
</body>
</html>
