<?php
session_start();
$data = json_decode(file_get_contents("keys.json"), true);

/* LOGIN */
if (!isset($_SESSION['admin'])) {
 if ($_SERVER['REQUEST_METHOD']=="POST" && $_POST['pass']=="XIRUSMODZTEAM") {
   $_SESSION['admin']=true; header("Location: admin.php"); exit;
 }
 echo "<form method='post' style='background:#000;color:#00ff41;font-family:monospace;text-align:center'>
 <h2>ADMIN LOGIN</h2>
 <input type='password' name='pass' placeholder='PASSWORD'><br><br>
 <button>LOGIN</button></form>"; exit;
}

/* GENERATE */
if(isset($_POST['gen'])){
 $key=$_POST['prefix']."-".strtoupper(bin2hex(random_bytes(4)))."-".$_POST['type'];
 $data['keys'][]=[
  "key"=>$key,
  "type"=>$_POST['type'],
  "expire"=>time()+($_POST['days']*86400),
  "devices"=>$_POST['devices'],
  "used_devices"=>[],
  "ip"=>$_SERVER['REMOTE_ADDR'],
  "created"=>date("Y-m-d")
 ];
 file_put_contents("keys.json",json_encode($data,JSON_PRETTY_PRINT));
}

/* STATS */
$today=date("Y-m-d");
$todayCount=0;
foreach($data['keys'] as $k) if($k['created']==$today) $todayCount++;
?>
<!DOCTYPE html>
<html>
<head>
<style>
body{background:#05000f;color:#00ffea;font-family:monospace}
.box{border:1px solid #00ffea;padding:10px;margin:8px}
</style>
</head>
<body>

<h2>XIRUS MODZ ADMIN</h2>
<p>Today: <?= $todayCount ?> | Total: <?= count($data['keys']) ?></p>

<form method="post">
<input name="prefix" value="XIRUS">
<input name="days" placeholder="Days">
<input name="devices" placeholder="Devices">
<select name="type"><option>FREE</option><option>VIP</option></select>
<button name="gen">GENERATE</button>
</form>

<h3>FREE KEYS</h3>
<?php foreach($data['keys'] as $k) if($k['type']=="FREE"): ?>
<div class="box"><?= $k['key'] ?> | Used <?= count($k['used_devices']) ?>/<?= $k['devices'] ?></div>
<?php endif; ?>

<h3>VIP KEYS</h3>
<?php foreach($data['keys'] as $k) if($k['type']=="VIP"): ?>
<div class="box"><?= $k['key'] ?> | IP <?= $k['ip'] ?></div>
<?php endif; ?>

</body>
</html>
