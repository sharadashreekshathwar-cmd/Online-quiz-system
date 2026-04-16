<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$xml = simplexml_load_file("questions.xml") or die("Error loading XML");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Online Quiz</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Online Quiz System</h2>

    <form id="quizForm" action="result.php" method="post">

    <?php
    $i = 1;
    foreach ($xml->question as $q) {
        echo "<div class='question-box'>";
        echo "<p><b>Q$i: {$q->text}</b></p>";

        echo "<input type='radio' name='q$i' value='1' required> {$q->option1}<br>";
        echo "<input type='radio' name='q$i' value='2'> {$q->option2}<br>";
        echo "<input type='radio' name='q$i' value='3'> {$q->option3}<br>";

        echo "</div>";
        $i++;
    }
    ?>

    <button type="submit">Submit Quiz</button>

    </form>
</div>

<script src="script.js"></script>

</body>
</html>