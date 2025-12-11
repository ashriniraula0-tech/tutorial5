<?php
// =======================
// PART 1: FUNCTIONS
// =======================

// Exercise 1.1
function greetUser($name) {
    return "Hello, $name! Welcome to PHP.";
}
echo "<h3>Exercise 1.1</h3>";
echo greetUser("Ashri") . "<br><br>";

// Exercise 1.2
function calculateArea($length, $width) {
    return $length * $width;
}
echo "<h3>Exercise 1.2</h3>";
echo "Area: " . calculateArea(5, 10) . "<br><br>";

// Exercise 1.3
$globalVar = "I am global";
function testScope1() {
    // Will not work
    echo "Inside testScope1: ";
    echo $globalVar ?? "Undefined variable";
}
function testScope2() {
    global $globalVar;
    echo "Inside testScope2: $globalVar";
}
echo "<h3>Exercise 1.3</h3>";
testScope1();
echo "<br>";
testScope2();
echo "<br><br>";


// =======================
// PART 2: STRING HANDLING
// =======================

// Exercise 2.1
echo "<h3>Exercise 2.1</h3>";
$str = "Full Stack Development with PHP";
echo "Length: " . strlen($str) . "<br>";
echo "Word Count: " . str_word_count($str) . "<br>";
echo "Reversed: " . strrev($str) . "<br>";
echo "Position of 'PHP': " . strpos($str, "PHP") . "<br>";
echo "Replace PHP: " . str_replace("PHP", "JavaScript", $str) . "<br><br>";

// Exercise 2.2
echo "<h3>Exercise 2.2</h3>";
$fruits = "apple,banana,grape,orange";
$array = explode(",", $fruits);
foreach ($array as $fruit) {
    echo $fruit . "<br>";
}
echo implode(" | ", $array) . "<br><br>";

// Exercise 2.3
echo "<h3>Exercise 2.3</h3>";
$input = "<script>alert('hack');</script> Welcome";
$safe = htmlspecialchars($input);
echo "Safe Output: $safe<br>";
$trimBefore = " Hello World ";
$trimAfter = trim($trimBefore);
echo "Before Trim: '$trimBefore'<br>";
echo "After Trim: '$trimAfter'<br><br>";


// =======================
// PART 3: FILE HANDLING
// =======================

// Exercise 3.1
echo "<h3>Exercise 3.1</h3>";
$file = fopen("note.txt", "w");
fwrite($file, "This is line one.\n");
fwrite($file, "This is line two.\n");
fclose($file);
echo "File created and written.<br><br>";

// Exercise 3.2
echo "<h3>Exercise 3.2</h3>";
$file = fopen("note.txt", "r");
$content = fread($file, filesize("note.txt"));
echo nl2br($content);
fclose($file);
echo "<br><br>";

// Exercise 3.3
echo "<h3>Exercise 3.3</h3>";
$file = fopen("note.txt", "r");
while (!feof($file)) {
    echo fgets($file) . "<br>";
}
fclose($file);
echo "<br>";

// Exercise 3.4
echo "<h3>Exercise 3.4</h3>";
$file = fopen("note.txt", "a");
fwrite($file, "Appended via PHP tutorial.\n");
fclose($file);
$file = fopen("note.txt", "r");
echo nl2br(fread($file, filesize("note.txt")));
fclose($file);
echo "<br><br>";


// =======================
// PART 4: INCLUDES & ERROR HANDLING
// =======================

// Exercise 4.1
echo "<h3>Exercise 4.1</h3>";
echo "<h1>Welcome to PHP Tutorial</h1>";
echo "<p>This is the main content of the tutorial page.</p>";
echo "<p>© 2025 Tutorial Session</p><br><br>";

// Exercise 4.2
echo "<h3>Exercise 4.2</h3>";
// Simulate missing file
if (!file_exists("config.php")) {
    die("Required file not found. Contact admin.<br>");
}

// Exercise 4.3
echo "<h3>Exercise 4.3</h3>";
try {
    $num = 10;
    $den = 0;
    if ($den == 0) {
        throw new Exception("Cannot divide by zero.");
    }
    echo $num / $den;
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
echo "<br><br>";


// =======================
// BONUS CHALLENGE
// =======================
echo "<h3>Bonus Challenge</h3>";
$name = "John Doe";
$email = "john@example.com";
$message = "Hello there!";
$name = trim(htmlspecialchars($name));
$email = trim(htmlspecialchars($email));
$message = trim(htmlspecialchars($message));
$timestamp = date("Y-m-d H:i:s");
$line = "$timestamp,$name,$email,$message\n";
file_put_contents("contacts.csv", $line, FILE_APPEND);
$rows = file("contacts.csv");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Timestamp</th><th>Name</th><th>Email</th><th>Message</th></tr>";
foreach ($rows as $row) {
    $cols = explode(",", $row);
    echo "<tr>";
    foreach ($cols as $col) {
        echo "<td>$col</td>";
    }
    echo "</tr>";
}
echo "</table>";
?>
