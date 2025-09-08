<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kalkulator Eval</title>
  <style>
    body {
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background: #0b0b0b;
      font-family: Arial, sans-serif;
    }

    .calculator {
      background: #111;
      padding: 20px;
      border-radius: 16px;
      box-shadow: 0 0 20px rgba(255, 100, 0, 0.5);
      width: 320px;
    }

    .display {
      background: #000;
      color: #ff9a4d;
      font-size: 28px;
      padding: 15px;
      border-radius: 10px;
      text-align: right;
      margin-bottom: 20px;
      overflow-x: auto;
    }

    .buttons {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px;
    }

    button {
      padding: 18px;
      font-size: 18px;
      font-weight: bold;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: 0.2s;
      background: #222;
      color: #fff;
    }

    button:active {
      transform: scale(0.95);
    }

    .operator {
      background: linear-gradient(180deg, #ff6000, #ff9a4d);
      color: #000;
      box-shadow: 0 0 10px rgba(255, 120, 0, 0.6);
    }

    .equal {
      grid-column: span 2;
      background: linear-gradient(90deg, #ff9a4d, #ff6000);
      color: #000;
      font-size: 20px;
    }

    .zero {
      grid-column: span 2;
    }
  </style>
</head>
<body>
  <div class="calculator">
    <div class="display" id="display">0</div>
    <div class="buttons">
      <button onclick="clearDisplay()">C</button>
      <button onclick="appendValue('(')">(</button>
      <button onclick="appendValue(')')">)</button>
      <button class="operator" onclick="appendValue('/')">÷</button>

      <button onclick="appendValue('7')">7</button>
      <button onclick="appendValue('8')">8</button>
      <button onclick="appendValue('9')">9</button>
      <button class="operator" onclick="appendValue('*')">×</button>

      <button onclick="appendValue('4')">4</button>
      <button onclick="appendValue('5')">5</button>
      <button onclick="appendValue('6')">6</button>
      <button class="operator" onclick="appendValue('-')">−</button>

      <button onclick="appendValue('1')">1</button>
      <button onclick="appendValue('2')">2</button>
      <button onclick="appendValue('3')">3</button>
      <button class="operator" onclick="appendValue('+')">+</button>

      <button class="zero" onclick="appendValue('0')">0</button>
      <button onclick="appendValue('.')">.</button>
      <button class="equal" onclick="calculate()">=</button>
    </div>
  </div>

  <script>
    let display = document.getElementById('display');
    let currentInput = '';

    function appendValue(val) {
      currentInput += val;
      display.innerText = currentInput;
    }

    function clearDisplay() {
      currentInput = '';
      display.innerText = '0';
    }

    function calculate() {
      try {
        // Gunakan eval tapi hanya untuk kalkulasi string matematika
        let result = eval(currentInput);
        display.innerText = result;
        currentInput = result.toString();
      } catch (e) {
        display.innerText = 'Error';
        currentInput = '';
      }
    }
  </script>
</body>
</html>