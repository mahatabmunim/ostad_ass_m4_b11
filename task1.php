<?php 
// 1. Create constants for app name and author
    define("APP_NAME", "Expense Calculator");
    define("AUTHOR", "Mahatab");

    // 2. Print them using echo, print, and printf
    echo "App Name: " . APP_NAME . "<br>";
    print "Author: " . AUTHOR . "<br>";
    printf("Welcome to %s by %s <br><br>", APP_NAME, AUTHOR);

    // 3. Create variables for food, transport, and other expenses
    $food = 450;
    $transport = 300;
    $other = 350;

    // 4. Calculate total and average expense
    $total = $food + $transport + $other;
    $average = $total / 3;

    echo "Total Expense: $total<br>";
    echo "Average Expense: $average<br>";

    
    // 5. If total > 1000, show “Budget Exceeded”, else “Within Budget”
    if ($total > 1000) {
        echo "Budget Exceeded<br>";
    } else {
        echo "Within Budget<br>";
    }


    
    // 6. Use ternary and switch case for expense range message
    $message = ($total > 1000) ? "High Expense" : (($total > 500) ? "Moderate Expense" : "Low Expense");
    echo "Ternary Message: $message<br>";

    switch (true) {
        case ($total > 1000):
            echo "Switch Message: High Expense<br>";
            break;
        case ($total > 500):
            echo "Switch Message: Moderate Expense<br>";
            break;
        default:
            echo "Switch Message: Low Expense<br>";
            break;
    }

    // 7. Function to calculate total expense
    function calculateTotal($food, $transport, $other) {
        return $food + $transport + $other;
    }

    // 8. Function to check budget and show result
    function checkBudget($total) {
        return ($total > 1000) ? "Budget Exceeded" : "Within Budget";
    }

    // Using functions
    $totalFromFunction = calculateTotal($food, $transport, $other);
    echo "<br>Function Total: $totalFromFunction<br>";
    echo "Function Budget Check: " . checkBudget($totalFromFunction) . "<br>";




?>

