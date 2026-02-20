<!DOCTYPE html>
<html>
<head>
    <title>Add Days</title>
</head>
<body>

<form method="POST">
    Enter Date:
    <input type="date" name="date" required>
    <br><br>

    Enter Days:
    <input type="number" name="days" required>
    <br><br>

    <button type="submit">Submit</button>
</form>

<?php

function addDaysToDate($date, $days) {
    $newDate = date("Y-m-d", strtotime($date . " +$days days"));
    return $newDate;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $userDate = $_POST['date'];
    $userDays = $_POST['days'];

    $result = addDaysToDate($userDate, $userDays);

    echo "<h3>New Date: " . $result . "</h3>";
}

?>

</body>
</html>
