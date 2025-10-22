<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Calculators - Modern Design</title>
    <style>
        body {
            background-color: #121212;
            color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            line-height: 1.6;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        header {
            text-align: center;
            margin-bottom: 30px;
        }
        header h1 {
            color: #ffffff;
            font-size: 2.5em;
            margin: 0;
        }
        .section {
            background-color: #1e1e1e;
            border: 1px solid #333;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }
        .section h2 {
            color: #ffffff;
            border-bottom: 2px solid #555;
            padding-bottom: 10px;
            margin-top: 0;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        label {
            font-weight: bold;
        }
        input[type="text"], input[type="number"] {
            background-color: #2a2a2a;
            color: #ffffff;
            border: 1px solid #555;
            padding: 10px;
            border-radius: 4px;
            font-size: 1em;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: #ffffff;
            border: none;
            padding: 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1em;
            transition: background-color 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .result {
            background-color: #2a2a2a;
            border: 1px solid #555;
            border-radius: 4px;
            padding: 15px;
            margin-top: 15px;
            white-space: pre-line;
            font-family: monospace;
        }
        footer {
            text-align: center;
            margin-top: 40px;
            color: #888;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>PHP Calculators</h1>
        </header>

        <div class="section">
            <h2>1. Introduce Yourself</h2>
            <form method="post">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>
                <label for="age">Age:</label>
                <input type="number" id="age" name="age" required>
                <label for="color">Favorite Color:</label>
                <input type="text" id="color" name="color" required>
                <input type="submit" name="submit1" value="Submit">
            </form>
            <?php
            if (isset($_POST['submit1'])) {
                $name = $_POST['name'];
                $age = $_POST['age'];
                $color = $_POST['color'];
                $output1 = "Hi, I'm $name, I am $age years old, and my favorite color is $color.";
                display_result("Result", $output1);
            }
            ?>
        </div>

        <div class="section">
            <h2>2. Simple Math</h2>
            <form method="post">
                <label for="a">Number A:</label>
                <input type="number" id="a" name="a" required>
                <label for="b">Number B:</label>
                <input type="number" id="b" name="b" required>
                <input type="submit" name="submit2" value="Calculate">
            </form>
            <?php
            if (isset($_POST['submit2'])) {
                $a = $_POST['a'];
                $b = $_POST['b'];
                $sum = $a + $b;
                $diff = $a - $b;
                $prod = $a * $b;
                $quot = $b != 0 ? $a / $b : " (divide by zero)";
                $output2 = "Given numbers $a and $b:\nSum: $sum\nDifference: $diff\nProduct: $prod\nQuotient: $quot";
                display_result("Result", $output2);
            }
            ?>
        </div>

        <div class="section">
            <h2>3. Area and Perimeter of a Rectangle</h2>
            <form method="post">
                <label for="length">Length:</label>
                <input type="number" id="length" name="length" required>
                <label for="width">Width:</label>
                <input type="number" id="width" name="width" required>
                <input type="submit" name="submit3" value="Calculate">
            </form>
            <?php
            if (isset($_POST['submit3'])) {
                $length = $_POST['length'];
                $width = $_POST['width'];
                $area = $length * $width;
                $perimeter = 2 * ($length + $width);
                $output3 = "Rectangle (Length: $length, Width: $width):\nArea: $area square units\nPerimeter: $perimeter units";
                display_result("Result", $output3);
            }
            ?>
        </div>

        <div class="section">
            <h2>4. Temperature Converter</h2>
            <form method="post">
                <label for="celsius">Celsius:</label>
                <input type="number" id="celsius" name="celsius" required>
                <input type="submit" name="submit4" value="Convert">
            </form>
            <?php
            if (isset($_POST['submit4'])) {
                $c = $_POST['celsius'];
                $f = ($c * 9/5) + 32;
                $output4 = "$c°C is equal to " . number_format($f, 2) . "°F.";
                display_result("Result", $output4);
            }
            ?>
        </div>

        <div class="section">
            <h2>5. Swapping Variables</h2>
            <form method="post">
                <label for="x">X:</label>
                <input type="text" id="x" name="x" required>
                <label for="y">Y:</label>
                <input type="text" id="y" name="y" required>
                <input type="submit" name="submit5" value="Swap">
            </form>
            <?php
            if (isset($_POST['submit5'])) {
                $x = $_POST['x'];
                $y = $_POST['y'];
                $before = "Before Swap: x = $x, y = $y";
                $temp = $x;
                $x = $y;
                $y = $temp;
                $after = "After Swap: x = $x, y = $y";
                display_result("Result", "$before\n$after");
            }
            ?>
        </div>

        <div class="section">
            <h2>6. Salary Calculator</h2>
            <form method="post">
                <label for="basic">Basic Salary:</label>
                <input type="number" id="basic" name="basic" step="0.01" required>
                <label for="allowance">Allowance:</label>
                <input type="number" id="allowance" name="allowance" step="0.01" required>
                <label for="deduction">Deduction:</label>
                <input type="number" id="deduction" name="deduction" step="0.01" required>
                <input type="submit" name="submit6" value="Compute">
            </form>
            <?php
            if (isset($_POST['submit6'])) {
                $basic = $_POST['basic'];
                $allowance = $_POST['allowance'];
                $deduction = $_POST['deduction'];
                $net = ($basic + $allowance) - $deduction;
                $output6 = "Basic Salary: $" . number_format($basic, 2) . "\nAllowance: $" . number_format($allowance, 2) . "\nDeduction: $" . number_format($deduction, 2) . "\n----------------------\nNet Salary: $" . number_format($net, 2);
                display_result("Result", $output6);
            }
            ?>
        </div>

        <div class="section">
            <h2>7. BMI Calculator</h2>
            <form method="post">
                <label for="weight">Weight (kg):</label>
                <input type="number" id="weight" name="weight" step="0.1" required>
                <label for="height">Height (cm):</label>
                <input type="number" id="height" name="height" step="0.1" required>
                <input type="submit" name="submit7" value="Compute BMI">
            </form>
            <?php
            if (isset($_POST['submit7'])) {
                $w = floatval($_POST['weight']);
                $h_cm = floatval($_POST['height']);
                if ($w > 0 && $h_cm > 0) {
                    $h_m = $h_cm / 100;
                    $bmi = $w / ($h_m * $h_m);
                    if ($bmi < 18.5) {
                        $status = "Underweight";
                    } elseif ($bmi < 25) {
                        $status = "Normal weight";
                    } elseif ($bmi < 30) {
                        $status = "Overweight";
                    } else {
                        $status = "Obese";
                    }
                    $output7 = "Weight: $w kg\nHeight: $h_cm cm\nBMI: " . number_format($bmi, 2) . "\nStatus: $status";
                } else {
                    $output7 = "⚠️ Please enter valid numbers greater than zero for both weight and height.";
                }
                display_result("Result", $output7);
            }
            ?>
        </div>

        <div class="section">
            <h2>8. String Manipulation</h2>
            <form method="post">
                <label for="sentence">Enter Sentence:</label>
                <input type="text" id="sentence" name="sentence" required>
                <input type="submit" name="submit8" value="Process">
            </form>
            <?php
            if (isset($_POST['submit8'])) {
                $sentence = $_POST['sentence'];
                $output8 = "Original: \"$sentence\"\nCharacter Count: " . strlen($sentence) . "\nWord Count: " . str_word_count($sentence) . "\nUppercase: " . strtoupper($sentence) . "\nLowercase: " . strtolower($sentence);
                display_result("Result", $output8);
            }
            ?>
        </div>

        <div class="section">
            <h2>9. Bank Account Simulation</h2>
            <form method="post">
                <label for="balance">Initial Balance:</label>
                <input type="number" id="balance" name="balance" step="0.01" required>
                <label for="deposit">Deposit:</label>
                <input type="number" id="deposit" name="deposit" step="0.01" required>
                <label for="withdraw">Withdraw:</label>
                <input type="number" id="withdraw" name="withdraw" step="0.01" required>
                <input type="submit" name="submit9" value="Simulate">
            </form>
            <?php
            if (isset($_POST['submit9'])) {
                $balance = $_POST['balance'];
                $deposit = $_POST['deposit'];
                $withdraw = $_POST['withdraw'];
                $balance += $deposit;
                $balance -= $withdraw;
                $output9 = "After Deposit and Withdrawal:\nFinal Balance: ₱" . number_format($balance, 2);
                display_result("Result", $output9);
            }
            ?>
        </div>

        <div class="section">
            <h2>10. Simple Grading System</h2>
            <form method="post">
                <label for="math">Math:</label>
                <input type="number" id="math" name="math" required>
                <label for="english">English:</label>
                <input type="number" id="english" name="english" required>
                <label for="science">Science:</label>
                <input type="number" id="science" name="science" required>
                <input type="submit" name="submit10" value="Compute Grade">
            </form>
            <?php
            if (isset($_POST['submit10'])) {
                $m = $_POST['math'];
                $e = $_POST['english'];
                $s = $_POST['science'];
                $avg = ($m + $e + $s) / 3;
                if ($avg >= 90) $grade = "A";
                elseif ($avg >= 80) $grade = "B";
                elseif ($avg >= 70) $grade = "C";
                elseif ($avg >= 60) $grade = "D";
                else $grade = "F";
                $output10 = "Average: " . number_format($avg, 2) . "\nGrade: $grade";
                display_result("Result", $output10);
            }
            ?>
        </div>

        <div class="section">
            <h2>11. Currency Converter</h2>
            <form method="post">
                <label for="php">PHP Amount:</label>
                <input type="number" id="php" name="php" step="0.01" required>
                <input type="submit" name="submit11" value="Convert">
            </form>
            <?php
            if (isset($_POST['submit11'])) {
                $php = $_POST['php'];
                $usd = $php * 0.017;
                $eur = $php * 0.014;
                $jpy = $php * 2.56;
                $output11 = "₱" . number_format($php, 2) . " PHP = $" . number_format($usd, 2) . " USD\n€" . number_format($eur, 2) . " EUR\n¥" . number_format($jpy, 2) . " JPY";
                display_result("Result", $output11);
            }
            ?>
        </div>

        <div class="section">
            <h2>12. Travel Cost Estimator</h2>
            <form method="post">
                <label for="distance">Distance (km):</label>
                <input type="number" id="distance" name="distance" required>
                <label for="consumption">Consumption (km/L):</label>
                <input type="number" id="consumption" name="consumption" step="0.1" required>
                <label for="price">Fuel Price (₱/L):</label>
                <input type="number" id="price" name="price" step="0.01" required>
                <input type="submit" name="submit12" value="Estimate">
            </form>
            <?php
            if (isset($_POST['submit12'])) {
                $distance = $_POST['distance'];
                $cons = $_POST['consumption'];
                $price = $_POST['price'];
                $fuel_needed = $distance / $cons;
                $cost = $fuel_needed * $price;
                $output12 = "Distance: $distance km\nFuel Needed: " . number_format($fuel_needed, 2) . " L\nEstimated Cost: ₱" . number_format($cost, 2);
                display_result("Result", $output12);
            }
            ?>
        </div>

        <footer>
            <p>&copy; 2023 PHP Calculators. All rights reserved.</p>
        </footer>
    </div>

    <?php
    function display_result($title, $content) {
        echo "<div class='result'><strong>$title:</strong><br>$content</div>";
    }
    ?>
</body>
</html>
