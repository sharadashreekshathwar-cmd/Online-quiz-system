<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$xml = simplexml_load_file("questions.xml") or die("Error loading XML");

$score = 0;
$i = 1;

foreach ($xml->question as $q) {
    $correct = (string)$q->answer;
    $user = $_POST["q$i"] ?? '';

    if ($user == $correct) {
        $score++;
    }
    $i++;
}

$total = $i - 1;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Quiz Result</h2>
    <p class="result">Your Score: <?php echo "$score / $total"; ?></p>

    <a href="index.php">
        <button>Try Again</button>
    </a>
</div>

</body>
</html>