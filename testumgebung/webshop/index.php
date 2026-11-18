<?php
require __DIR__ . '/inc.php';
$produkte = []; $letzte = []; $anzahl = 0; $umsatz = 0; $dbok = true;
try {
    $db = db();
    $produkte = $db->query('SELECT * FROM produkte ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    $letzte = $db->query('SELECT b.id, b.zeitpunkt, b.kunde_name, b.ort, p.name AS produkt, b.menge, b.summe
                          FROM bestellungen b JOIN produkte p ON p.id = b.produkt_id
                          ORDER BY b.id DESC LIMIT 10')->fetchAll(PDO::FETCH_ASSOC);
    $r = $db->query('SELECT COUNT(*) AS n, COALESCE(SUM(summe),0) AS s FROM bestellungen WHERE DATE(zeitpunkt) = CURDATE()')->fetch(PDO::FETCH_ASSOC);
    $anzahl = $r['n']; $umsatz = $r['s'];
} catch (Throwable $e) { $dbok = false; }
$sym = ['Camping' => '&#9978;', 'Schuhe' => '&#129406;', 'Rucksäcke' => '&#127890;', 'Bekleidung' => '&#129509;', 'Zubehör' => '&#129517;'];
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function eur($v) { return number_format((float)$v, 2, ',', '.') . ' €'; }
?><!doctype html>
<html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Schwarzwald Outdoor GmbH</title>
<meta http-equiv="refresh" content="10">
<style>
:root{--wald:#1f3a2c;--moos:#4f7a4a;--sand:#f3efe6;--holz:#a0703c;--text:#1d231f}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:"Segoe UI",Roboto,Helvetica,Arial,sans-serif;color:var(--text);background:var(--sand);line-height:1.5}
header{background:var(--wald);color:#fff}
.bar{max-width:1100px;margin:auto;display:flex;align-items:center;justify-content:space-between;padding:18px 24px}
.logo{font-weight:700;font-size:1.3rem}.logo span{color:#b9d4a8}
nav a{color:#dfe9d8;text-decoration:none;margin-left:22px;font-size:.95rem}
.hero{background:linear-gradient(160deg,#2b4d3a,#1f3a2c 55%,#16291f);color:#fff;padding:56px 24px}
.hero .in{max-width:1100px;margin:auto}.hero h1{font-size:2.2rem;max-width:620px;line-height:1.15}
.hero p{margin-top:14px;max-width:560px;color:#cfdcc8}
main{max-width:1100px;margin:auto;padding:40px 24px}
h2{font-size:1.4rem;margin:0 0 18px;color:var(--wald)}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:18px;margin-bottom:44px}
.card{background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.06)}
.pic{height:110px;display:flex;align-items:center;justify-content:center;font-size:2.6rem;background:#e4ebdc}
.txt{padding:14px 16px 18px}.txt h3{font-size:1rem}.txt small{color:#6a736c}
.price{margin-top:8px;font-weight:700;color:var(--moos)}
.stats{display:flex;gap:18px;margin-bottom:18px;flex-wrap:wrap}
.stats div{background:#fff;border-left:4px solid var(--moos);padding:12px 18px;border-radius:6px}
.stats b{display:block;font-size:1.3rem}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden}
th,td{padding:9px 12px;text-align:left;font-size:.9rem;border-bottom:1px solid #eee}
th{background:#e4ebdc;color:var(--wald)}
.warn{background:#f6d6cf;color:#7a2416;padding:14px 18px;border-radius:6px;margin-bottom:24px}
footer{background:var(--wald);color:#b9c8b2;text-align:center;padding:22px;font-size:.85rem;margin-top:30px}
</style></head><body>
<header><div class="bar"><div class="logo">Schwarzwald <span>Outdoor</span></div>
<nav><a href="#">Wandern</a><a href="#">Camping</a><a href="#">Bekleidung</a><a href="#">Angebote</a><a href="#">Kontakt</a></nav></div></header>
<section class="hero"><div class="in"><h1>Ausrüstung für jeden Weg durch den Schwarzwald</h1>
<p>Wanderschuhe, Zelte und Funktionskleidung aus dem Nordschwarzwald. Versand innerhalb von 24 Stunden.</p></div></section>
<main>
<?php if (!$dbok): ?><div class="warn">Die Datenbank ist im Moment nicht erreichbar. Bitte versuchen Sie es später erneut.</div><?php endif; ?>
<h2>Unser Sortiment</h2>
<div class="grid">
<?php foreach ($produkte as $p): ?>
<div class="card"><div class="pic"><?= $sym[$p['kategorie']] ?? '&#9968;' ?></div><div class="txt">
<h3><?= e($p['name']) ?></h3><small><?= e($p['kategorie']) ?></small><div class="price"><?= eur($p['preis']) ?></div></div></div>
<?php endforeach; ?>
</div>
<h2>Bestellungen heute</h2>
<div class="stats"><div>Anzahl<b><?= (int)$anzahl ?></b></div><div>Umsatz<b><?= eur($umsatz) ?></b></div></div>
<table><tr><th>Nr.</th><th>Zeit</th><th>Kunde</th><th>Ort</th><th>Produkt</th><th>Menge</th><th>Summe</th></tr>
<?php foreach ($letzte as $b): ?>
<tr><td><?= (int)$b['id'] ?></td><td><?= e(substr($b['zeitpunkt'], 11, 8)) ?></td><td><?= e($b['kunde_name']) ?></td>
<td><?= e($b['ort']) ?></td><td><?= e($b['produkt']) ?></td><td><?= (int)$b['menge'] ?></td><td><?= eur($b['summe']) ?></td></tr>
<?php endforeach; ?>
</table>
</main>
<footer>&copy; 2026 Schwarzwald Outdoor GmbH (fiktives Unternehmen) · Testbetrieb · ausgeliefert von <?= e(gethostname()) ?></footer>
</body></html>
