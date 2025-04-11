<?php
// When form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database connection
    $host = 'localhost';
    $db = 'survey_app';
    $user = 'kkumar';
    $pass = '@database4me';

    $conn = new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    // Get the question from form
    $question = $_POST['question'];

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO surveys (question) VALUES (?)");
    $stmt->bind_param("s", $question);
    $stmt->execute();

    $survey_id = $conn->insert_id;
    $survey_link = "http://54.165.85.168/vote.php?id=$survey_id";

    // Generate QR code
    include "phpqrcode/qrlib.php";
    $qr_file = "qr_codes/survey_" . $survey_id . ".png";
    QRcode::png($survey_link, $qr_file);

    // Show success and links
    echo "<h2>Survey Created!</h2>";
    echo "<p>Question: <strong>$question</strong></p>";
    echo "<p>Scan this QR code to vote:</p>";
    echo "<img src='$qr_file'><br><br>";
    echo "<p>Voting Link: <a href='$survey_link'>$survey_link</a></p>";
    echo "<p>Results Link: <a href='result.php?id=$survey_id'>View Results</a></p>";

    $stmt->close();
    $conn->close();
    exit;
}
?>

<!-- HTML Form -->
<!DOCTYPE html>
<html>
<head>
    <title>Create Survey</title>
</head>
<body>
    <h1>Create a Yes/No Survey</h1>
    <form method="POST" action="">
        <label>Enter your question:</label><br>
        <input type="text" name="question" required style="width: 300px;"><br><br>
        <input type="submit" value="Create Survey">
    </form>
</body>
</html>

