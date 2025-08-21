<!DOCTYPE html>
<html>
<head>
    <title>PHP CALCULATOR</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #006400;
            font-family: Arial, sans-serif;
        }

        form {
            padding: 20px;
            background-color: #006400;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        input[type="text"], select {
            padding: 10px;
            font-size: 18px;
            margin: 5px;
        }

        input[type="submit"] {
            padding: 10px 20px;
            font-size: 18px;
            margin-top: 10px;
            cursor: pointer;
        }

        .result {
            color: white;
            font-size: 20px;
            margin-top: 15px;
        }
    </style>
</head>
<body>

    <form method="POST">
        <input type="text" name="num1" placeholder="Enter first number" required>
        <select name="operator">
            <option value="+">+</option>
            <option value="-">−</option>
            <option value="*">×</option>
            <option value="/">÷</option>
            <option value="^">^</option>
        </select>
        <input type="text" name="num2" placeholder="Enter second number" required><br>
        <input type="submit" name="calculate" value="Calculate">
    </form>

    <?php
    if (isset($_POST['calculate'])) {
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        $operator = $_POST['operator'];

        if (!is_numeric($num1) || !is_numeric($num2)) {
            echo "<div class='result'>Please enter valid numbers.</div>";
        } else {
            switch ($operator) {
                case '+':
                    $result = $num1 + $num2;
                    break;
                case '-':
                    $result = $num1 - $num2;
                    break;
                case '*':
                    $result = $num1 * $num2;
                    break;
                case '/':
                    $result = $num2 != 0 ? $num1 / $num2 : 'Cannot divide by zero';
                    break;
                case '^':
                    $result = pow($num1, $num2);
                    break;
                default:
                    $result = "Invalid operator";
            }

            echo "<div class='result'>Result: $result</div>";
        }
    }
    ?>

</body>
</html>
