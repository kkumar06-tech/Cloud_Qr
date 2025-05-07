<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$success=false;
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
    $survey_link = "http://localhost/cloud-qr/voting_page.php?id=$survey_id";
$result_link="http://localhost/cloud-qr/result_page.php?id=$survey_id";
    require_once 'qr_code/phpqrcode/qrlib.php'; 
    $qr_dir = 'gen_qrcodes/';
    if (!file_exists($qr_dir)) {
        mkdir($qr_dir, 0777, true);
    }

    $qr_file = $qr_dir . 'survey_' . $survey_id . '.png';
    QRcode::png($survey_link, $qr_file);
   
 $success=true;

    $stmt->close();
    $conn->close();
   
}
?>

<!-- HTML Form -->
<!DOCTYPE html>
<html>
<head>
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

