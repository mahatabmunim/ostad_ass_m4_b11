<?php
session_start();

// 1. Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION["name"] = $_POST["name"];
    $_SESSION["budget"] = $_POST["budget"];
}

// 2. Show session data
if (isset($_SESSION["name"]) && isset($_SESSION["budget"])) {
    echo "Welcome, " . htmlspecialchars($_SESSION["name"]) . "! Your budget is " . htmlspecialchars($_SESSION["budget"]) . ".<br><br>";
}

// 3. Delete session
if (isset($_POST["delete"])) {
    session_unset();
    session_destroy();
    echo "Session deleted.<br><br>";
}
?>

<!-- Simple Form -->
<form method="post">
    Name: <input type="text" name="name" required><br>
    Budget: <input type="number" name="budget" required><br>
    <input type="submit" value="Submit">
</form>

<form method="post">
    <input type="hidden" name="delete" value="1">
    <input type="submit" value="Delete Session">
</form>

<?php
// 4. Recursive function to calculate sum from an array
function recursiveSum($arr, $index = 0) {
    if ($index >= count($arr)) return 0;
    return $arr[$index] + recursiveSum($arr, $index + 1);
}

$expenses = [100, 200, 300, 400];
echo "<br>Recursive Sum: " . recursiveSum($expenses) . "<br>";

// 5. Function that applies a discount using a callback
function applyDiscount($amount, $callback) {
    return $callback($amount);
}

$discounted = applyDiscount(1000, function($amt) {
    return $amt * 0.9; // 10% discount
});
echo "Discounted Amount: $discounted<br>";
echo " <br> <br><br><br><br>";
// 6. Function with try-catch-finally
function divide($a, $b) {
    try {
        if ($b == 0) {
            throw new Exception("Division by zero.");
        }
        echo "Result: " . ($a / $b) . "<br>";
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "<br>";
    } finally {
        echo "Division attempt completed.<br>";
    }
}

divide(10, 2);
divide(10, 0);
?>