<?php
$xml = simplexml_load_file("questions.xml");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quiz</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Answer All Questions</h2>

<form action="result.php" method="post">

<?php
$i = 1;
foreach ($xml->question as $q) {
    echo "<div class='question-box'>";
    echo "<p><b>Q$i: {$q->text}</b></p>";

    echo "<input type='radio' name='q$i' value='1'> {$q->option1}<br>";
    echo "<input type='radio' name='q$i' value='2'> {$q->option2}<br>";
    echo "<input type='radio' name='q$i' value='3'> {$q->option3}<br>";

    echo "</div>";
    $i++;
}
?>

<button type="submit">Submit</button>

</form>

</body>
</html>