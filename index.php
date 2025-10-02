<?php
include "includes/calculator.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>iPhone Style Calculator</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="calculator">
        <form method="post">
            <div class="screen">
                <?php echo $result !== "" ? $result : ($expression !== "" ? $expression : "0"); ?>
            </div>
            <input type="hidden" name="expression" value="<?php echo htmlspecialchars($expression); ?>">
            <div class="buttons">
                <button class="btn-gray" name="clear">AC</button>
                <button class="btn-gray" name="button" value="+/-">±</button>
                <button class="btn-gray" name="button" value="%">%</button>
                <button class="btn-orange" name="button" value="÷">÷</button>

                <button class="btn-dark" name="button" value="7">7</button>
                <button class="btn-dark" name="button" value="8">8</button>
                <button class="btn-dark" name="button" value="9">9</button>
                <button class="btn-orange" name="button" value="×">×</button>

                <button class="btn-dark" name="button" value="4">4</button>
                <button class="btn-dark" name="button" value="5">5</button>
                <button class="btn-dark" name="button" value="6">6</button>
                <button class="btn-orange" name="button" value="-">−</button>

                <button class="btn-dark" name="button" value="1">1</button>
                <button class="btn-dark" name="button" value="2">2</button>
                <button class="btn-dark" name="button" value="3">3</button>
                <button class="btn-orange" name="button" value="+">+</button>

                <button class="btn-dark zero" name="button" value="0">0</button>
                <button class="btn-dark" name="button" value=".">.</button>
                <button class="btn-orange" name="equals">=</button>
            </div>
        </form>
    </div>
</body>
</html>
