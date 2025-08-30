<?php
$names = array('Rock', 'Paper', 'Scissors');

// Check if name parameter is missing
if (!isset($_GET['name']) || strlen($_GET['name']) < 1) {
    die("Name parameter missing");
}

$human = isset($_POST["human"]) ? $_POST["human"] + 0 : -1;
$computer = rand(0, 2);

function check($computer, $human) {
    if ($human == $computer) return "Tie";
    if (($human == 0 && $computer == 2) ||
        ($human == 1 && $computer == 0) ||
        ($human == 2 && $computer == 1)) {
        return "You Win";
    } else {
        return "You Lose";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>5f702c06 - Game</title>
</head>
<body>
<h1>Rock Paper Scissors</h1>
<?php
echo "<p>Welcome: " . htmlentities($_GET['name']) . "</p>";
?>

<form method="post">
    <select name="human">
        <option value="-1">--Select--</option>
        <option value="0">Rock</option>
        <option value="1">Paper</option>
        <option value="2">Scissors</option>
        <option value="3">Test</option>
    </select>
    <input type="submit" value="Play">
    <a href="logout.php">Logout</a>
</form>

<pre>
<?php
if ($human == -1) {
    echo "Please select a strategy and press Play.";
} else if ($human == 3) {
    // Test all combinations
    for ($c = 0; $c < 3; $c++) {
        for ($h = 0; $h < 3; $h++) {
            $r = check($c, $h);
            echo "Human={$names[$h]} Computer={$names[$c]} Result=$r\n";
        }
    }
} else {
    $result = check($computer, $human);
    echo "Your Play={$names[$human]} Computer Play={$names[$computer]} Result=$result";
}
?>
</pre>

</body>
</html>
