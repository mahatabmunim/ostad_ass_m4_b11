<?php
// 1. Create an array with categories and expenses
    echo"<pre>";
    $expenses = [
        "Food" => 450,
        "Transport" => 300,
        "Other" => 250
    ];


// 2. Use array functions
    array_push($expenses, 100); // Adds a new expense without a key
    $lastExpense = array_pop($expenses); // Removes last item
    $extraExpenses = ["Entertainment" => 200, "Medical" => 150];
    $mergedExpenses = array_merge($expenses, $extraExpenses);
    $totalExpense = array_sum($mergedExpenses);

    echo "Merged Expenses:<br>";
    print_r($mergedExpenses);
    echo "<br>Total Expense: $totalExpense<br><br>";

// 3. Convert string of expenses to array and back
    $expenseString = "45650,30464560,25456340,2464300,16786550";
    $expenseArray = explode(",", $expenseString);
    $rejoinedString = implode("-", $expenseArray);

    echo "Exploded Array: ";
    print_r($expenseArray);
    echo "<br>Imploded String: $rejoinedString<br><br>";

// 4. Use string functions
    $category = "transport";
    echo "Uppercase: " . strtoupper($category) . "<br>";
    echo "Length: " . strlen($category) . "<br>";
    echo "Substring (first 4 chars): " . substr($category, 0, 4) . "<br>";
    echo "Replace 'port' with 'ride': " . str_replace("port", "ride", $category) . "<br><br>";

// 5. Create a file and write expense data
    $file = "expenses.txt";
    $data = "Food: 450\nTransport: 300\nOther: 250\nEntertainment: 200\nMedical: 150\n";
    file_put_contents($file, $data);

// 6. Append a new expense and read the file
    $newExpense = "Internet: 100\n";
    file_put_contents($file, $newExpense, FILE_APPEND);

    echo "File Contents:<br>";
    echo nl2br(file_get_contents($file));
?>