<?php
// When form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database connection
    $host = 'localhost';
    $db = 'survey_app';
    $user = 'kkumar';
    $pass = '@surveyapp4me';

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
    $survey_link = "http://54.165.85.168/survey_app/cloud-qr/voting_page.php?id=$survey_id";
$result_link="http://54.165.85.168/survey_app/cloud-qr/result_page.php?id=$survey_id";
    require_once 'qr_code/phpqrcode/qrlib.php'; // Make sure this path is correct
    $qr_dir = 'gen_qrcodes/';
    if (!file_exists($qr_dir)) {
        mkdir($qr_dir, 0777, true);
    }

    $qr_file = $qr_dir . 'survey_' . $survey_id . '.png';
    QRcode::png($survey_link, $qr_file);
    // Show success and links
    echo "<h2>Survey Created!</h2>";
    echo "<p>Question: <strong>$question</strong></p>";
    echo "<p>Voting Link: <a href='$survey_link'>$survey_link</a></p>";
    echo "<p>Scan this QR code to vote:</p>";
      echo "<p><strong>Scan QR Code:</strong><br><img src='$qr_file' width='200'></p>";
    echo "<p>Results Link: <a href='$result_link'>$result_link</a></p>";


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

