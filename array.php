<?php
$result = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST["num1"];
    $num2 = $_POST["num2"];
    $operator = $_POST["operator"];

    // Gunakan array_map untuk memastikan input adalah angka
    $numbers = array_map('floatval', [$num1, $num2]);

    switch ($operator) {
        case '+':
            $result = $numbers[0] + $numbers[1];
            break;
        case '-':
            $result = $numbers[0] - $numbers[1];
            break;
        case '*':
            $result = $numbers[0] * $numbers[1];
            break;
        case '/':
            $result = ($numbers[1] != 0) ? $numbers[0] / $numbers[1] : "Error (bagi 0)";
            break;
        default:
            $result = "Operator tidak valid!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Array Map</title>
    <style>
        body {
            background-color: #0a0a0a;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #dfffd6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .calculator {
            background: linear-gradient(145deg, #003300, #006600);
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 0 25px #00ff88, inset 0 0 15px #00994d;
            width: 320px;
            text-align: center;
        }
        h2 {
            color: #00ff88;
            text-shadow: 0 0 10px #00ff88;
            margin-bottom: 20px;
        }
        input, select, button {
            width: 85%;
            padding: 12px;
            margin: 8px 0;
            border: none;
            border-radius: 12px;
            outline: none;
            font-size: 16px;
        }
        input, select {
            background: #001a00;
            color: #b3ffcc;
            box-shadow: inset 0 0 8px #00cc66;
        }
        button {
            background: #00cc66;
            color: black;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 0 10px #00ff88;
            transition: 0.3s;
        }
        button:hover {
            background: #00ff88;
            box-shadow: 0 0 20px #00ff88, 0 0 40px #00ff88;
        }
        .result {
            margin-top: 20px;
            font-size: 20px;
            font-weight: bold;
            color: #00ff88;
            text-shadow: 0 0 10px #00ff88;
        }
    </style>
</head>
<body>
    <div class="calculator">
        <h2>Kalkulator Array Map</h2>
        <form method="post">
            <input type="text" name="num1" placeholder="Angka pertama" required>
            <input type="text" name="num2" placeholder="Angka kedua" required>
            <select name="operator" required>
                <option value="+">Tambah (+)</option>
                <option value="-">Kurang (-)</option>
                <option value="*">Kali (×)</option>
                <option value="/">Bagi (÷)</option>
            </select>
            <button type="submit">Hitung</button>
        </form>

        <?php if ($result !== null): ?>
            <div class="result">Hasil: <?= $result ?></div>
        <?php endif; ?>
    </div>
</body>
</html>