<?php
if (!isset($_POST['val1'])) {
    //include your form template here
} else {
    $val1 = $_POST['val1'];
    $val2 = $_POST['val2'];
    $calc = $_POST['calc'];

    if (is_numeric($val1)&&is_numeric($val2)) {
        switch ($calc) {
            case "add": $result = $val1 + $val2;
                break;
            case "sub": $result = $val1 - $val2;
                break;
            case "mul": $result = $val1 * $val2;
                break;
            case "div": $result = $val1 / $val2;
        }
    }
    else {
        $error = "Invalid entry - please try again";
    }

    $output = "Calculation result: " . $result;
    //include your result template here
}
include 'templates/result.html.php';
include 'templates/form.html.php';
include 'templates/error.html.php';
?>
