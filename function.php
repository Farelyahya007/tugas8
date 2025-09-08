<?php
function hitung($a, $b, $op) {
    switch($op){
        case '+': return $a + $b;
        case '-': return $a - $b;
        case '*': return $a * $b;
        case '/': return ($b != 0) ? $a / $b : "∞";
        default: return 0;
    }
}

$hasil = "";
if(isset($_POST['hitung'])){
    $angka1 = (float)$_POST['angka1'];
    $angka2 = (float)$_POST['angka2'];
    $op = $_POST['op'];
    $hasil = hitung($angka1, $angka2, $op);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kalkulator Function</title>
<style>
:root{
  --bg:#0b0b0d;
  --panel:#121214;
  --pink:#ff2fa1;
  --pink-strong:#ff1493;
  --purple:#9b5de5;
  --text:#fff;
  --muted:#bbb;
}
*{box-sizing:border-box;font-family:'Segoe UI',Arial,sans-serif;}
body{
  margin:0;
  height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  background:linear-gradient(160deg,var(--bg),#1a1a1d);
  color:var(--text);
}
.calc{
  background:var(--panel);
  padding:25px;
  border-radius:18px;
  box-shadow:0 0 20px rgba(255,20,147,0.5),0 0 40px rgba(155,93,229,0.3);
  width:340px;
}
h2{
  text-align:center;
  color:var(--pink);
  text-shadow:0 0 8px var(--pink-strong);
}
form{
  display:flex;
  flex-direction:column;
  gap:15px;
}
input,select,button{
  padding:12px;
  border:none;
  border-radius:10px;
  font-size:1rem;
}
input,select{
  background:#1e1e22;
  color:var(--text);
  outline:none;
}
select{
  cursor:pointer;
}
button{
  background:linear-gradient(90deg,var(--pink),var(--purple));
  color:#111;
  font-weight:700;
  cursor:pointer;
  transition:.2s;
}
button:hover{
  box-shadow:0 0 15px var(--pink-strong);
  transform:scale(1.05);
}
.hasil{
  margin-top:15px;
  padding:15px;
  background:#1e1e22;
  border-radius:10px;
  font-size:1.3rem;
  text-align:center;
  color:var(--purple);
  text-shadow:0 0 10px rgba(255,20,147,0.6);
}
</style>
</head>
<body>
  <div class="calc">
    <h2>Kalkulator Function</h2>
    <form method="post">
      <input type="number" step="any" name="angka1" placeholder="Angka pertama" required>
      <select name="op" required>
        <option value="+">➕ Tambah</option>
        <option value="-">➖ Kurang</option>
        <option value="*">✖ Kali</option>
        <option value="/">➗ Bagi</option>
      </select>
      <input type="number" step="any" name="angka2" placeholder="Angka kedua" required>
      <button type="submit" name="hitung">Hitung</button>
    </form>
    <?php if($hasil!==""): ?>
      <div class="hasil">Hasil: <?= $hasil ?></div>
    <?php endif; ?>
  </div>
</body>
</html>