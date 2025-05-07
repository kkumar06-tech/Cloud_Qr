<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB config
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

// Check if the form was submitted
$formSubmitted = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $answer = $_POST['answer'];

    $stmt = $conn->prepare("INSERT INTO responses (survey_id, result) VALUES (?, ?)");
    $stmt->bind_param("is", $survey_id, $answer);
    $stmt->execute();
    $stmt->close();

    // After submission, set the formSubmitted flag to true
    $formSubmitted = true;
}

// Get the survey question
$stmt = $conn->prepare("SELECT question FROM surveys WHERE id = ?");
$stmt->bind_param("i", $survey_id);
$stmt->execute();
$stmt->bind_result($question);
$stmt->fetch();
$stmt->close();
$conn->close();

if (!$question) {
    echo "Survey not found.";
    exit;
}
?>

<!-- HTML Part -->
<!DOCTYPE html>
<html>
<head>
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
        <h3>Thank you for voting!</h3>
    <?php endif; ?>
</div>
</body>
</html>
