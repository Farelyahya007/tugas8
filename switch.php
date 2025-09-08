<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Kalkulator Switch — Hitam & Kuning</title>
  <style>
    :root{
      --bg: #0b0b0d;
      --panel: #0f1113;
      --text: #ffffff;
      --muted: #bfc5c9;
      --accent: #ffde2f;
      --accent-strong: #ffd300;
      --glass: rgba(255,255,255,0.03);
      --radius: 14px;
      --shadow: 0 10px 30px rgba(2,2,2,0.6);
    }
    *{box-sizing:border-box;font-family:Inter,Arial,sans-serif;}
    html,body{height:100%;margin:0;background:linear-gradient(180deg,var(--bg),#0c0c0e);color:var(--text);}
    .wrap{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:28px;}
    .calc{width:360px;max-width:92vw;background:var(--panel);border-radius:var(--radius);padding:20px;box-shadow:var(--shadow);position:relative;}
    .calc::before{content:"";position:absolute;left:0;top:0;height:6px;width:100%;background:linear-gradient(90deg,var(--accent),var(--accent-strong));box-shadow:0 0 14px rgba(255,222,47,0.6);}
    .display{background:var(--glass);border-radius:12px;padding:16px;margin-bottom:16px;}
    .expr{font-size:0.9rem;color:var(--muted);min-height:18px;word-break:break-all;}
    .result{font-size:1.9rem;font-weight:600;text-align:right;}
    .keys{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;}
    button.key{background:rgba(255,255,255,0.05);border:none;padding:16px;border-radius:10px;font-size:1.05rem;cursor:pointer;color:var(--text);transition:.2s;}
    button.key:active{transform:scale(0.95);}
    .key.op{background:rgba(255,222,47,0.15);color:#111;font-weight:700;}
    .key.eval{background:linear-gradient(180deg,var(--accent),var(--accent-strong));color:#111;font-weight:800;}
    .key.wide{grid-column:span 2;}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="calc">
      <div class="display">
        <div id="expr" class="expr">&nbsp;</div>
        <div id="result" class="result">0</div>
      </div>
      <div class="keys">
        <button class="key" data-action="clear">C</button>
        <button class="key" data-action="posneg">±</button>
        <button class="key" data-action="percent">%</button>
        <button class="key op" data-op="/">÷</button>

        <button class="key" data-num="7">7</button>
        <button class="key" data-num="8">8</button>
        <button class="key" data-num="9">9</button>
        <button class="key op" data-op="*">×</button>

        <button class="key" data-num="4">4</button>
        <button class="key" data-num="5">5</button>
        <button class="key" data-num="6">6</button>
        <button class="key op" data-op="-">−</button>

        <button class="key" data-num="1">1</button>
        <button class="key" data-num="2">2</button>
        <button class="key" data-num="3">3</button>
        <button class="key op" data-op="+">+</button>

        <button class="key wide" data-num="0">0</button>
        <button class="key" data-num=".">.</button>
        <button class="key eval" data-action="equals">=</button>
      </div>
    </div>
  </div>

  <script>
    const exprEl = document.getElementById("expr");
    const resultEl = document.getElementById("result");
    const keys = document.querySelectorAll(".key");

    let current = "";
    let prev = null;
    let op = null;
    let lastPressed = null;

    function updateDisplay(){
      exprEl.textContent = (prev !== null && op) ? ${prev} ${op} ${current} : (current || " ");
      resultEl.textContent = current !== "" ? current : (prev !== null ? prev : "0");
    }

    function clearAll(){
      current = "";
      prev = null;
      op = null;
      lastPressed = null;
      updateDisplay();
    }

    function applyOperator(){
      const a = prev;
      const b = parseFloat(current || "0");
      let res = 0;
      switch(op){
        case "+": res = a + b; break;
        case "-": res = a - b; break;
        case "*": res = a * b; break;
        case "/": res = (b === 0 ? "∞" : a / b); break;
        default: res = b;
      }
      prev = res;
    }

    keys.forEach(btn => {
      btn.addEventListener("click", () => {
        const num = btn.dataset.num || null;
        const oper = btn.dataset.op || null;
        const action = btn.dataset.action || null;

        if(num){
          if(lastPressed === "eval"){ clearAll(); }
          if(num === "." && current.includes(".")) return;
          current = current + num;
          lastPressed = "num";
          updateDisplay();
          return;
        }

        if(oper){
          if(prev === null){
            prev = parseFloat(current || "0");
          } else if(current !== ""){
            applyOperator();
          }
          op = oper;
          current = "";
          lastPressed = "op";
          updateDisplay();
          return;
        }

        if(action){
          switch(action){
            case "clear": clearAll(); break;
            case "equals":
              if(op !== null && current !== ""){
                applyOperator();
              }
              current = "";
              op = null;
              lastPressed = "eval";
              updateDisplay();
              break;
            case "percent":
              if(current !== ""){
                current = String(parseFloat(current)/100);
              } else if(prev !== null){
                prev = prev/100;
              }
              updateDisplay();
              break;
            case "posneg":
              if(current !== ""){
                current = String(parseFloat(current)*-1);
              } else if(prev !== null){
                prev = prev * -1;
              }
              updateDisplay();
              break;
          }
        }
      });
    });

    clearAll();
  </script>
</body>
</html>