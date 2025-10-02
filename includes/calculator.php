<?php
$result = "";
$expression = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['clear'])) {
        $expression = "";
    } elseif (isset($_POST['equals'])) {
        $expression = $_POST['expression'];
        try {
            // Convert symbols to PHP operators
            $exp = str_replace(["×", "÷"], ["*", "/"], $expression);
            @eval('$result = '.$exp.';');
        } catch (Throwable $e) {
            $result = "Error";
        }
    } else {
        $expression = $_POST['expression'] . $_POST['button'];
    }
}
