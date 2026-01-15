<?php
// Malonzo , Paulo T.
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Built-in Functions</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #1a1a1a;
            color: #e0e0e0;
            padding: 20px;
        }
        h1, h2 {
            text-align: center;
            color: #f0f0f0;
        }
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: #2a2a2a;
            box-shadow: 0 2px 10px rgba(0,0,0,0.5);
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #444;
            text-align: left;
        }
        th {
            background-color: #000;
        }
        tr:nth-child(even) {
            background-color: #333;
        }
        tr:hover {
            background-color: #555;
        }
    </style>
</head>
<body>

<h1>PHP Built-in Functions Demo</h1>

<h2>Changing the Case of Characters</h2>
<?php $text1 = "HOLY ANGEL UNIVERSITY"; ?>
<table>
    <tr>
        <th>Function</th>
        <th>Initial Value</th>
        <th>Result</th>
    </tr>
    <tr>
        <td>Lowercase</td>
        <td><?php echo $text1; ?></td>
        <td><?php echo strtolower($text1); ?></td>
    </tr>
    <tr>
        <td>Uppercase</td>
        <td><?php echo $text1; ?></td>
        <td><?php echo strtoupper($text1); ?></td>
    </tr>
    <tr>
        <td>Capitalize</td>
        <td><?php echo $text1; ?></td>
        <td><?php echo ucwords(strtolower($text1)); ?></td>
    </tr>
</table>

<h2>Counting Characters and Words</h2>
<?php $text2 = "PAULO MALONZO"; ?>
<table>
    <tr>
        <th>Function</th>
        <th>Initial Value</th>
        <th>Result</th>
    </tr>
    <tr>
        <td>Number of Characters</td>
        <td><?php echo $text2; ?></td>
        <td><?php echo strlen($text2); ?></td>
    </tr>
    <tr>
        <td>Number of Words</td>
        <td><?php echo $text2; ?></td>
        <td><?php echo str_word_count($text2); ?></td>
    </tr>
</table>

<h2>Removing and Replacing Characters</h2>
<?php $text3 = "   Hello World   "; ?>
<table>
    <tr>
        <th>Function</th>
        <th>Initial Value</th>
        <th>Result</th>
    </tr>
    <tr>
        <td>Original String</td>
        <td>"<?php echo $text3; ?>"</td>
        <td>"<?php echo $text3; ?>"</td>
    </tr>
    <tr>
        <td>Remove whitespaces from left (ltrim)</td>
        <td>"<?php echo $text3; ?>"</td>
        <td>"<?php echo ltrim($text3); ?>"</td>
    </tr>
    <tr>
        <td>Remove whitespaces from right (rtrim)</td>
        <td>"<?php echo $text3; ?>"</td>
        <td>"<?php echo rtrim($text3); ?>"</td>
    </tr>
    <tr>
        <td>Remove whitespaces from left and right (trim)</td>
        <td>"<?php echo $text3; ?>"</td>
        <td>"<?php echo trim($text3); ?>"</td>
    </tr>
    <tr>
        <td>String replace (World → PHP)</td>
        <td>"<?php echo trim($text3); ?>"</td>
        <td>"<?php echo str_replace("World", "PHP", trim($text3)); ?>"</td>
    </tr>
    <tr>
        <td>Case-insensitive replace (hello → Hi)</td>
        <td>"<?php echo trim($text3); ?>"</td>
        <td>"<?php echo str_ireplace("hello", "Hi", trim($text3)); ?>"</td>
    </tr>
    <tr>
        <td>Repeat string</td>
        <td>"Hello "</td>
        <td>"<?php echo str_repeat("Hello ", 3); ?>"</td>
    </tr>
</table>

<h2>Other Useful Built-in Functions</h2>
<?php
$text4 = "PHP is fun!";
$number = 15.7;
$array = ["apple", "banana", "cherry"];
?>
<table>
    <tr>
        <th>Function</th>
        <th>Initial Value</th>
        <th>Result</th>
    </tr>
    <tr>
        <td>Round number</td>
        <td><?php echo $number; ?></td>
        <td><?php echo round($number); ?></td>
    </tr>
    <tr>
        <td>Ceil number</td>
        <td><?php echo $number; ?></td>
        <td><?php echo ceil($number); ?></td>
    </tr>
    <tr>
        <td>Floor number</td>
        <td><?php echo $number; ?></td>
        <td><?php echo floor($number); ?></td>
    </tr>
    <tr>
        <td>Random number (1-100)</td>
        <td>n/a</td>
        <td><?php echo mt_rand(1, 100); ?></td>
    </tr>
    <tr>
        <td>Square root of 16</td>
        <td>16</td>
        <td><?php echo sqrt(16); ?></td>
    </tr>
    <tr>
        <td>Check if numeric</td>
        <td><?php echo $number; ?></td>
        <td><?php echo is_numeric($number) ? "Yes" : "No"; ?></td>
    </tr>
    <tr>
        <td>Search in array (banana)</td>
        <td><?php echo "[".implode(", ", $array)."]"; ?></td>
        <td><?php echo array_search("banana", $array); ?></td>
    </tr>
    <tr>
        <td>Count elements in array</td>
        <td><?php echo "[".implode(", ", $array)."]"; ?></td>
        <td><?php echo count($array); ?></td>
    </tr>
    <tr>
        <td>Convert array to string</td>
        <td><?php echo "[".implode(", ", $array)."]"; ?></td>
        <td><?php echo implode(", ", $array); ?></td>
    </tr>
</table>

</body>
</html>
