<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Kalkulator If-Else — Elegan Hitam & Ungu</title>

  <!-- Font (fallback ke sistem jika offline) -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --bg: #060606;
      --card: #0d0d0f;
      --muted: #bdbdbd;
      --accent: #8a2be2; /* ungu menyala */
      --accent-2: #b58cff;
      --glass: rgba(255,255,255,0.04);
      --glass-2: rgba(255,255,255,0.02);
      --radius: 14px;
      --shadow: 0 8px 30px rgba(0,0,0,0.6);
    }

    *{box-sizing:border-box}
    html,body{
      height:100%;
      margin:0;
      background: radial-gradient(1200px 600px at 10% 10%, rgba(138,43,226,0.06), transparent 8%),
                  radial-gradient(900px 500px at 90% 90%, rgba(181,140,255,0.05), transparent 6%),
                  var(--bg);
      color:#eee;
      font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      display:flex;
      align-items:center;
      justify-content:center;
      padding:32px;
    }

    .kalk-container{
      width:100%;
      max-width:520px;
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding:28px;
      border: 1px solid rgba(140,75,200,0.12);
      position:relative;
      overflow:hidden;
    }

    /* purple glow accent */
    .kalk-container::after{
      content:"";
      position:absolute;
      width:260px;
      height:260px;
      right:-80px;
      top:-80px;
      background: radial-gradient(circle at 30% 30%, rgba(138,43,226,0.18), rgba(181,140,255,0.06) 40%, transparent 60%);
      filter: blur(28px);
      pointer-events:none;
    }

    header{
      display:flex;
      align-items:center;
      gap:14px;
      margin-bottom:18px;
    }

    .logo{
      height:52px;
      width:52px;
      border-radius:12px;
      background:linear-gradient(135deg,var(--accent),var(--accent-2));
      box-shadow: 0 6px 26px rgba(138,43,226,0.18), inset 0 -6px 14px rgba(0,0,0,0.25);
      display:flex;
      align-items:center;
      justify-content:center;
      font-weight:700;
      font-size:18px;
      color:white;
      border:1px solid rgba(255,255,255,0.06);
    }

    h1{
      margin:0;
      font-size:18px;
      letter-spacing:0.2px;
      font-weight:600;
    }
    p.lead{
      margin:0;
      color:var(--muted);
      font-size:13px;
    }

    .screen{
      margin-top:12px;
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border-radius:12px;
      padding:14px;
      display:flex;
      gap:12px;
      align-items:center;
      justify-content:space-between;
      border: 1px solid rgba(255,255,255,0.03);
    }

    .inputs{
      display:flex;
      gap:10px;
      width:100%;
      align-items:center;
    }

    input[type="number"], select{
      -moz-appearance: textfield;
      -webkit-appearance: none;
      background: linear-gradient(180deg, var(--glass), var(--glass-2));
      border: 1px solid rgba(255,255,255,0.04);
      padding:10px 12px;
      border-radius:10px;
      color: #fff;
      font-size:15px;
      outline:none;
      width:100%;
      transition: box-shadow .18s, transform .12s;
    }
    input[type="number"]:focus, select:focus{
      box-shadow: 0 6px 30px rgba(138,43,226,0.12);
      transform: translateY(-2px);
      border-color: var(--accent);
    }

    .result{
      min-width:140px;
      text-align:right;
    }
    .result .label{ color:var(--muted); font-size:12px; }
    .result .value{
      font-weight:700;
      font-size:20px;
      margin-top:6px;
      letter-spacing:0.6px;
      color: #fff;
      text-shadow: 0 6px 20px rgba(138,43,226,0.08);
    }

    .actions{
      display:flex;
      gap:12px;
      margin-top:16px;
      align-items:center;
      justify-content:flex-end;
      flex-wrap:wrap;
    }

    button{
      cursor:pointer;
      border:0;
      padding:10px 14px;
      border-radius:10px;
      font-weight:600;
      font-size:14px;
      letter-spacing:0.2px;
      transition: transform .12s, box-shadow .12s;
    }

    .btn-calc{
      background: linear-gradient(90deg, var(--accent), var(--accent-2));
      color:white;
      box-shadow: 0 8px 28px rgba(138,43,226,0.22);
      border:1px solid rgba(255,255,255,0.06);
    }
    .btn-calc:hover{ transform: translateY(-4px); box-shadow: 0 16px 42px rgba(138,43,226,0.28); }

    .btn-clear{
      background: transparent;
      color: var(--muted);
      border: 1px solid rgba(255,255,255,0.03);
      backdrop-filter: blur(4px);
    }
    .hint{
      color:var(--muted);
      font-size:13px;
      margin-top:12px;
      display:flex;
      justify-content:flex-start;
      gap:12px;
      align-items:center;
    }

    .small-chip{
      background: rgba(138,43,226,0.12);
      color: var(--accent-2);
      padding:6px 8px;
      border-radius:8px;
      font-size:12px;
      border:1px solid rgba(138,43,226,0.08);
      box-shadow: 0 6px 20px rgba(138,43,226,0.06);
    }

    /* responsive */
    @media (max-width:520px){
      .kalk-container{ padding:18px; border-radius:12px;}
      .logo{height:46px;width:46px}
      .result .value{ font-size:18px }
    }
  </style>
</head>
<body>
  <div class="kalk-container" role="application" aria-label="Kalkulator If Else">
    <header>
      <div class="logo">IF</div>
      <div>
        <h1>Kalkulator If — Else</h1>
        <p class="lead">Contoh penggunaan percabangan if / else untuk memilih operasi</p>
      </div>
    </header>

    <div class="screen" aria-hidden="false">
      <div class="inputs" style="flex:1;">
        <input id="a" type="number" placeholder="Angka pertama (a)" aria-label="angka pertama">
        <select id="op" aria-label="operator">
          <option value="add"> + Tambah</option>
          <option value="sub"> - Kurangi</option>
          <option value="mul"> × Kali</option>
          <option value="div"> ÷ Bagi</option>
          <option value="pow"> ^ Pangkat</option>
          <option value="mod"> % Modulo</option>
        </select>
        <input id="b" type="number" placeholder="Angka kedua (b)" aria-label="angka kedua">
      </div>

      <div class="result" aria-live="polite">
        <div class="label">Hasil</div>
        <div class="value" id="hasil">—</div>
      </div>
    </div>

    <div class="actions">
      <button class="btn-clear" id="resetBtn" title="Bersihkan">Bersihkan</button>
      <button class="btn-calc" id="calcBtn" title="Hitung">Hitung</button>
    </div>

    <div class="hint">
      <div class="small-chip">If / Else</div>
      <div>Gunakan tombol <strong>Hitung</strong> untuk mengeksekusi percabangan <em>if / else</em>.</div>
    </div>
  </div>

  <script>
    // Elemen
    const aInput = document.getElementById('a');
    const bInput = document.getElementById('b');
    const opSelect = document.getElementById('op');
    const hasilEl = document.getElementById('hasil');
    const calcBtn = document.getElementById('calcBtn');
    const resetBtn = document.getElementById('resetBtn');

    // Fungsi util
    function formatNumber(num){
      if (typeof num !== 'number' || !isFinite(num)) return 'Error';
      // Hapus trailing .0 jika integer
      return Number.isInteger(num) ? num.toString() : num.toFixed(6).replace(/\.?0+$/,'');
    }

    // Logika: PAKAI if / else (bukan switch)
    function kalkulasiIfElse(){
      const rawA = aInput.value.trim();
      const rawB = bInput.value.trim();

      // validasi input
      if(rawA === '' || rawB === ''){
        hasilEl.textContent = 'Masukkan kedua angka';
        return;
      }

      const a = Number(rawA);
      const b = Number(rawB);

      if (!isFinite(a) || !isFinite(b)) {
        hasilEl.textContent = 'Nilai tidak valid';
        return;
      }

      const op = opSelect.value;
      let res;

      // === contoh percabangan IF / ELSE ===
      if(op === 'add'){
        // penjumlahan
        res = a + b;
      } else if(op === 'sub'){
        // pengurangan
        res = a - b;
      } else if(op === 'mul'){
        // perkalian
        res = a * b;
      } else if(op === 'div'){
        // pembagian (cek pembagi 0)
        if(b === 0){
          hasilEl.textContent = 'Error: pembagi 0';
          return;
        } else {
          res = a / b;
        }
      } else if(op === 'pow'){
        // pangkat
        // batasi exponent terlalu besar
        if(Math.abs(b) > 1000){
          hasilEl.textContent = 'Exponent terlalu besar';
          return;
        }
        res = Math.pow(a, b);
      } else if(op === 'mod'){
        // modulo (cek)
        if(b === 0){
          hasilEl.textContent = 'Error: modulo 0';
          return;
        } else {
          res = a % b;
        }
      } else {
        // jika ada nilai operator lain yang tak terduga
        hasilEl.textContent = 'Operator tidak dikenal';
        return;
      }

      // tampilkan hasil (format)
      hasilEl.textContent = formatNumber(res);
    }

    // Event
    calcBtn.addEventListener('click', kalkulasiIfElse);

    // Enter untuk memicu hitung
    [aInput,bInput].forEach(inp => {
      inp.addEventListener('keydown', (e) => {
        if(e.key === 'Enter') kalkulasiIfElse();
      });
    });

    resetBtn.addEventListener('click', () => {
      aInput.value = '';
      bInput.value = '';
      opSelect.value = 'add';
      hasilEl.textContent = '—';
      aInput.focus();
    });

    // Inisialisasi fokus
    aInput.focus();
  </script>
</body>
</html>