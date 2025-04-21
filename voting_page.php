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

// If form submitted, insert the vote
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $answer = $_POST['answer'];

    $stmt = $conn->prepare("INSERT INTO responses (survey_id, result) VALUES (?, ?)");
    $stmt->bind_param("is", $survey_id, $answer);
    $stmt->execute();
    $stmt->close();

    echo "<h3>Thank you for voting!</h3>";
    exit;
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
</head>
<body>
    <h2><?php echo htmlspecialchars($question); ?></h2>
    <form method="POST" action="">
        <input type="radio" name="answer" value="yes" required> Yes<br>
        <input type="radio" name="answer" value="no"> No<br><br>
        <input type="submit" value="Submit Vote">
    </form>
</body>
</html>
