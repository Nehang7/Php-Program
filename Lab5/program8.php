<!DOCTYPE html>
<html>
<head>
    <title>Array Operations in PHP</title>
</head>
<body>
    <h2>Array Operations</h2>

    <!-- Form to enter array values -->
    <form method="post">
        Enter first array values (comma separated): <br>
        <input type="text" name="array1" required> <br><br>

        Enter second array values (comma separated): <br>
        <input type="text" name="array2" required> <br><br>

        <input type="submit" name="submit" value="Perform Operations">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        // Get user input and convert to arrays
        $arr1 = explode(",", $_POST['array1']);
        $arr2 = explode(",", $_POST['array2']);

        // Convert string values to integers
        $arr1 = array_map('intval', $arr1);
        $arr2 = array_map('intval', $arr2);

        echo "<h3>Results:</h3>";

        // (a) Print values of array
        echo "<b>Array 1:</b> ";
        print_r($arr1);
        echo "<br><b>Array 2:</b> ";
        print_r($arr2);

        // (b) Reverse an array
        echo "<br><br><b>Reversed Array 1:</b> ";
        print_r(array_reverse($arr1));

        // (c) Merge two arrays in sorted manner
        $merged = array_merge($arr1, $arr2);
        sort($merged);
        echo "<br><br><b>Merged & Sorted Array:</b> ";
        print_r($merged);

        // (d) Add values of all elements of an array
        $sum1 = array_sum($arr1);
        $sum2 = array_sum($arr2);
        echo "<br><br><b>Sum of Array 1 Elements:</b> $sum1";
        echo "<br><b>Sum of Array 2 Elements:</b> $sum2";
        echo "<br><b>Sum of Merged Array Elements:</b> " . array_sum($merged);
    }
    ?>
</body>
</html>
