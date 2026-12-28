<?php
require '/var/www/wordpress/wp-load.php';
$admins = get_users(['role' => 'administrator', 'number' => 1]);
wp_set_current_user($admins[0]->ID);

$html = <<<'HTML'
<!-- wp:html -->
<style>
@import url('https://fonts.googleapis.com/css2?family=Bangers&family=Mochiy+Pop+One&display=swap');
header.wp-block-template-part, footer.wp-block-template-part, .wp-block-post-title { display:none !important; }
html, body { overflow-x:hidden; margin:0; }
.wp-site-blocks, .wp-site-blocks main { margin:0 !important; padding:0 !important; }
.tk { width:100vw; max-width:100vw !important; margin-left:calc(50% - 50vw) !important; font-family:'Mochiy Pop One',sans-serif; color:#111; background:#fff3b0 radial-gradient(#ff9ecb 2px, transparent 2.5px) 0 0/18px 18px; }
.tk * { box-sizing:border-box; }
.tk h1, .tk h2, .tk h3 { font-family:'Bangers',cursive; letter-spacing:2px; margin:0; line-height:1.1; }
.tk nav { display:flex; flex-wrap:wrap; justify-content:center; gap:14px; padding:14px; background:#111; }
.tk nav a { color:#fff; text-decoration:none; padding:6px 14px; border:3px solid #fff; border-radius:30px; }
.tk .hero { text-align:center; padding:70px 20px; border-bottom:6px solid #111; background:repeating-conic-gradient(from 0deg, #ff3d7f 0 6deg, #ff7a2f 6deg 12deg); }
.tk .bulle { display:inline-block; background:#fff; border:5px solid #111; border-radius:50%; padding:40px 60px; box-shadow:10px 10px 0 #111; }
.tk h1 { font-size:clamp(56px,11vw,130px); color:#ffe600; -webkit-text-stroke:3px #111; text-shadow:6px 6px 0 #111; }
.tk .boum { font-family:'Bangers',cursive; font-size:44px; color:#fff; -webkit-text-stroke:2px #111; transform:rotate(-6deg); margin:20px 0 0; }
.tk section { padding:50px 6%; }
.tk h2 { font-size:54px; text-align:center; margin-bottom:34px; color:#2b59ff; text-shadow:3px 3px 0 #fff, 6px 6px 0 #111; }
.tk .grille { display:grid; grid-template-columns:repeat(auto-fit,minmax(230px,1fr)); gap:30px; }
.tk .case { background:#fff; border:5px solid #111; box-shadow:9px 9px 0 #111; padding:22px; text-align:center; transform:rotate(-1deg); transition:transform .2s; }
.tk .case:nth-child(even) { transform:rotate(1.5deg); }
.tk .case:hover { transform:scale(1.05); }
.tk .ico { font-size:60px; }
.tk h3 { font-size:30px; }
.tk .jp { color:#ff3d7f; margin:4px 0; }
.tk .prix { display:inline-block; background:#ffe600; border:3px solid #111; border-radius:30px; padding:4px 16px; }
.tk .c1 { background:#8ff0ff; } .tk .c2 { background:#c9ff7a; } .tk .c3 { background:#ffc2e2; }
.tk .pied { background:#111; color:#fff; text-align:center; padding:24px; }
</style>
<div class="tk alignfull">
<nav><a href="#histoire">物語 Histoire</a><a href="#menu">メニュー Menu</a><a href="#infos">情報 Infos</a></nav>
<div class="hero">
  <div class="bulle"><h1>TAKO TAKO!</h1><p>Osaka - Paris</p></div>
  <p class="boum">ジュージュー! PSCHHH!</p>
</div>
<section id="histoire">
  <h2>いらっしゃいませ! Bienvenue!</h2>
  <div class="case">Ici, chaque boulette est retournée à la main, croustillante dehors et fondante dedans, comme dans les rues d'Osaka.</div>
</section>
<section id="menu">
  <h2>メニュー Le Menu</h2>
  <div class="grille">
    <div class="case"><div class="ico">🐙</div><h3>Takoyaki</h3><p class="jp">たこ焼き</p><p>6 boulettes au poulpe, sauce, mayo, bonite</p><span class="prix">7,50 €</span></div>
    <div class="case"><div class="ico">🧀</div><h3>Cheese Takoyaki</h3><p class="jp">チーズたこ焼き</p><p>Poulpe et cœur de fromage</p><span class="prix">8,50 €</span></div>
    <div class="case"><div class="ico">🥞</div><h3>Okonomiyaki</h3><p class="jp">お好み焼き</p><p>Galette au chou et au porc</p><span class="prix">12,00 €</span></div>
    <div class="case"><div class="ico">🍜</div><h3>Ramen Shoyu</h3><p class="jp">醤油ラーメン</p><p>Bouillon soja, porc, œuf mariné</p><span class="prix">13,50 €</span></div>
    <div class="case"><div class="ico">🍗</div><h3>Karaage</h3><p class="jp">唐揚げ</p><p>Poulet frit au gingembre</p><span class="prix">7,00 €</span></div>
    <div class="case"><div class="ico">🥟</div><h3>Gyoza</h3><p class="jp">餃子</p><p>6 raviolis grillés porc et légumes</p><span class="prix">6,50 €</span></div>
    <div class="case"><div class="ico">🍡</div><h3>Mochi</h3><p class="jp">餅</p><p>3 pièces : matcha, sésame, mangue</p><span class="prix">5,50 €</span></div>
    <div class="case"><div class="ico">🥤</div><h3>Ramune</h3><p class="jp">ラムネ</p><p>Limonade japonaise à bille</p><span class="prix">3,50 €</span></div>
  </div>
</section>
<section id="infos">
  <h2>情報 Infos pratiques</h2>
  <div class="grille">
    <div class="case c1"><h3>📍 Adresse</h3><p>12 rue Imaginaire, 75011 Paris</p><p>Métro fictif : Takoyaki (ligne 8)</p></div>
    <div class="case c2"><h3>🕐 Horaires</h3><p>Mardi à dimanche<br>12h à 14h30, 19h à 22h30<br>Fermé le lundi</p></div>
    <div class="case c3"><h3>📞 Contact</h3><p>01 99 00 12 34<br>Sur place et à emporter<br>CB, espèces, titres-restaurant</p></div>
    <div class="case"><h3>⚠️ Allergènes</h3><p>Gluten, œufs, lait, soja, poisson, mollusques, sésame. Demandez-nous !</p></div>
  </div>
</section>
<div class="pied">ごちそうさまでした! · © 2026 Tako Tako</div>
</div>
<!-- /wp:html -->
HTML;

$page = get_page_by_path('accueil');
$id = wp_insert_post(wp_slash([
  'ID' => $page ? $page->ID : 0,
  'post_type' => 'page',
  'post_title' => 'Accueil',
  'post_name' => 'accueil',
  'post_status' => 'publish',
  'post_content' => $html,
]), true);
if (is_wp_error($id)) { exit($id->get_error_message() . "\n"); }

update_option('show_on_front', 'page');
update_option('page_on_front', $id);

foreach (['page-d-exemple' => 'page', 'bonjour-tout-le-monde' => 'post'] as $slug => $type) {
  $old = get_page_by_path($slug, OBJECT, $type);
  if ($old) { wp_trash_post($old->ID); echo "Corbeille : $slug\n"; }
}
echo "Page publiee, ID $id\n";
