<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$src = $root . '/.project/13_INSIGHTPRO_KVANT_Navigator_v2.html';
$out = $root . '/storage/navigator-v2.html';

if (!is_readable($src)) {
    fwrite(STDERR, "navigator v2 source not found: {$src}\n");
    exit(1);
}

$html = (string) file_get_contents($src);

/**
 * Drop pre-insightpro chrome CSS from the standalone export. The embed uses
 * #insightpro-theme for header/sidebar/shell; these blocks only caused FOUC.
 */
$stripLegacyPresentationCss = static function (string $html): string {
  $patterns = [
    '/\n:root\{--ink:#17294b;--red:#c21c3a;--blue:#12366d;--nav:#102c57;--light:#eff4fa;--line:#d5dfeb;--muted:#52647e\}[\s\S]*?\.metric\{color:#c21c3a\}/' => '',
    '/\n\/\* Шапка: девять равных кнопок[\s\S]*?@media print\{header\{display:none!important\}\}/' => '',
    '/\n\/\* Контрастные заголовки левой навигации[\s\S]*?@media screen and \(max-width:850px\)\{\n #nav\{overflow-x:auto;[\s\S]*?\n\}\n/' => '',
    '#</style><style>\.nav-return-controls\{display:flex;[\s\S]*?@media print\{\.nav-return-controls\{display:none!important\}\}\n</style>#' => '</style>',
  ];
  foreach ($patterns as $pattern => $replacement) {
    $next = preg_replace($pattern, $replacement, $html, 1);
    if ($next !== null) {
      $html = $next;
    }
  }

  $fragments = [
    'header{background:#24252c;color:white;padding:18px 26px;display:flex;justify-content:space-between;align-items:center;gap:12px;position:sticky;top:0;z-index:5;border-bottom:3px solid var(--red)}' => '',
    '.brand{font-weight:900;letter-spacing:1px;font-size:23px}.brand span{color:#ff788b}.subtitle{font-size:12px;color:#c9cbd1}' => '',
    '.header-right{display:flex;gap:8px;align-items:center}header button{background:#42444e;color:#fff;padding:9px 14px}' => '',
    '.shell{display:grid;grid-template-columns:235px minmax(0,1fr) 300px;max-width:1800px;margin:auto;min-height:calc(100vh - 82px)}' => '',
    'aside{padding:19px 13px;background:#fff;border-right:1px solid var(--line);position:sticky;top:82px;height:calc(100vh - 82px);overflow:auto}' => '',
    '.nav{width:100%;margin:3px 0;background:transparent;text-align:left;padding:11px 12px;color:var(--ink);display:flex;gap:10px;align-items:center}.nav:hover{background:#f5f0f1}.nav.active{background:#f9e9ed;color:#9e1730;font-weight:700;border-left:3px solid var(--red)}' => '',
    '@media(max-width:850px){header{position:relative;padding:15px}.shell{display:block}aside{height:auto;position:static;display:flex;gap:5px;overflow-x:auto;border-bottom:1px solid var(--line);padding:8px;white-space:nowrap}aside .side-title,.side-foot{display:none}.nav{width:auto;flex-shrink:0;margin:0}.nav.active{border-left:0;border-bottom:3px solid var(--red)}main{padding:14px}' => '@media(max-width:850px){main{padding:14px}',
    'aside .nav.active{border-left:0;border-bottom:3px solid #ff6b7b}header{flex-wrap:wrap}.header-right{gap:4px}.header-right button{font-size:12px}' => '',
    '.compact5 .shell{display:block}.header-right{flex-wrap:wrap}' => '.compact5 .shell{display:block}',
    ".nav-core{border-bottom:1px solid var(--line);padding-bottom:10px;margin-bottom:10px}\n.nav-core .nav{font-weight:bold}\n.nav-group{border-bottom:1px solid var(--line);padding:3px 0}\n.nav-group summary{cursor:pointer;padding:9px 5px;color:#143b74;font-size:13px;font-weight:700}\n.nav-group .nav{font-size:13px;padding:7px 8px}" => '',
    '.side-title{margin-top:16px;letter-spacing:.65px}.nav{padding:9px 12px}.form3 label textarea{margin-top:5px}' => '.side-title{margin-top:16px;letter-spacing:.65px}.form3 label textarea{margin-top:5px}',
    '@media(max-width:1180px){.shell{grid-template-columns:195px minmax(0,1fr) 260px}main{padding:20px 16px}.right{padding:16px 12px}.nav{padding:9px 7px}.grid{grid-template-columns:1fr}}' => '@media(max-width:1180px){.shell{grid-template-columns:195px minmax(0,1fr) 260px}main{padding:20px 16px}.right{padding:16px 12px}.grid{grid-template-columns:1fr}}',
    '@media(max-width:850px){.flow-home{grid-template-columns:1fr}.nav-core{display:flex;border:0;padding:0;margin:0;gap:4px}.nav-group{min-width:145px;white-space:normal}.nav-core .nav{width:auto}.flow-next{padding:10px}}' => '@media(max-width:850px){.flow-home{grid-template-columns:1fr}.flow-next{padding:10px}}',
  ];
  foreach ($fragments as $from => $to) {
    $html = str_replace($from, $to, $html);
  }

  return $html;
};

$html = $stripLegacyPresentationCss($html);

$html = preg_replace(
    '/<link href="data:image\/png;base64,[^"]+" rel="icon"\/>/',
    '<link href="/_site/favicon.png" rel="icon"/>',
    $html,
    1,
) ?? $html;

$identityOld = '<div class="app-identity"><button aria-controls="nav" aria-expanded="false" aria-label="Открыть разделы" class="icon-button menu-toggle" title="Разделы" type="button"><svg aria-hidden="true" viewbox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"></path></svg></button><div><div class="brand">Навигатор <span>КВАНТ</span></div><div class="subtitle">ИНСАЙТПРО · Переговоры</div></div></div>';

$identityNew = '<div class="app-identity"><button aria-controls="nav" aria-expanded="false" aria-label="Открыть разделы" class="icon-button menu-toggle" title="Разделы" type="button"><svg aria-hidden="true" viewbox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"></path></svg></button><a class="app-identity-home" href="/" aria-label="ИНСАЙТПРО — на главную"><img src="/_site/favicon.png" alt="" width="36" height="36" class="app-identity-logo"><div><div class="brand">Навигатор <span>КВАНТ</span></div><div class="subtitle">ИНСАЙТПРО · Переговоры</div></div></a></div>';

if (!str_contains($html, $identityOld)) {
    fwrite(STDERR, "app-identity block not found\n");
    exit(2);
}
$html = str_replace($identityOld, $identityNew, $html);

$sidebarOld = <<<'HTML'
<div class="nav-core"><button class="nav active" onclick="go('workspace')">Главная</button><button class="nav" onclick="go('dialogue')">Переговоры</button></div>
HTML;
$sidebarNew = <<<'HTML'
<div class="nav-core"><button class="nav active" onclick="go('workspace')">Главная</button><button class="nav" onclick="go('dialogue')">Переговоры</button><a class="nav nav-overview-link" href="/overview">Назад в КВАНТ</a></div>
HTML;

if (!str_contains($html, $sidebarOld)) {
    fwrite(STDERR, "nav-core block not found in static HTML\n");
    exit(3);
}
$html = str_replace($sidebarOld, $sidebarNew, $html);

$renderNavOld = <<<'HTML'
onclick="go(\'dialogue\')">Переговоры</button></div><div class="side-title">
HTML;
$renderNavNew = <<<'HTML'
onclick="go(\'dialogue\')">Переговоры</button><a class="nav nav-overview-link" href="/overview">Назад в КВАНТ</a></div><div class="side-title">
HTML;

if (!str_contains($html, $renderNavOld)) {
    fwrite(STDERR, "renderNav() snippet not found\n");
    exit(4);
}
$html = str_replace($renderNavOld, $renderNavNew, $html);

$headerNavOld = <<<'HTML'
<nav aria-label="Меню навигатора" class="header-right"><button data-nav="workspace" onclick="go('workspace')">Главная</button><button data-nav="dialogue" onclick="go('dialogue')">Переговоры</button><button class="wide-tab" data-nav="hpv" onclick="go('hpv')">Банк выгод</button><button class="wide-tab" data-nav="objections" onclick="go('objections')">Возражения</button><details class="more-menu"><summary>Ещё <span aria-hidden="true">⌄</span></summary><div class="more-list"><button class="narrow-tab" data-nav="hpv" onclick="go('hpv')">Банк выгод</button><button class="narrow-tab" data-nav="objections" onclick="go('objections')">Возражения</button><button data-nav="touch" onclick="go('touch')">Касания и письма</button><button data-nav="calc" onclick="go('calc')">Калькулятор</button><button data-nav="quiz" onclick="go('quiz')">Тренировка</button><button data-nav="state" onclick="go('state')">Состояние</button></div></details></nav>
HTML;

$headerNavNew = <<<'HTML'
<nav aria-label="Меню навигатора" class="header-right"><button data-nav="workspace" onclick="go('workspace')">Главная</button><button data-nav="dialogue" onclick="go('dialogue')">Переговоры</button><button class="header-overflow-tab" data-nav="hpv" onclick="go('hpv')">Банк выгод</button><button class="header-overflow-tab" data-nav="objections" onclick="go('objections')">Возражения</button><button class="header-overflow-tab" data-nav="touch" onclick="go('touch')">Касания и письма</button><button class="header-overflow-tab" data-nav="calc" onclick="go('calc')">Калькулятор</button><button class="header-overflow-tab" data-nav="quiz" onclick="go('quiz')">Тренировка</button><button class="header-overflow-tab" data-nav="state" onclick="go('state')">Состояние</button><details class="more-menu" hidden><summary>Ещё <span aria-hidden="true">⌄</span></summary><div class="more-list" role="menu"></div></details></nav>
HTML;

if (!str_contains($html, $headerNavOld)) {
    fwrite(STDERR, "header-right block not found\n");
    exit(7);
}
$html = str_replace($headerNavOld, $headerNavNew, $html);

$html = str_replace(
    'header.navigator-header .header-right>.wide-tab{display:none}.narrow-tab{display:block}.',
    '',
    $html,
);

$html = str_replace(
    '.more-list button:hover,.more-list button.main-active{background:var(--soft)!important}.narrow-tab{display:none}',
    '.more-list button:hover,.more-list button.main-active{background:var(--soft)!important}.more-menu[hidden]{display:none!important}',
    $html,
);

$html = str_replace(
    'header.navigator-header .header-right>button{flex:1;padding:0 12px;font-size:13px}.more-menu{flex:1}',
    'header.navigator-header .header-right>button{flex:0 0 auto;padding:0 8px;font-size:12px}.more-menu{flex:0 0 auto}',
    $html,
);

$chromeCss = <<<'CSS'
html:not(.header-layout-ready) header.navigator-header .header-right > button[data-nav]:not([data-nav="workspace"]),
html:not(.header-layout-ready) header.navigator-header .more-menu{display:none!important}
body header.navigator-header{overflow:visible}
header.navigator-header .header-right{display:flex!important;flex-wrap:nowrap!important;overflow:visible!important;min-width:0;grid-template-columns:none!important;grid-auto-rows:auto!important;width:auto!important}
header.navigator-header .header-right>button{display:flex!important;align-items:center!important;flex:0 0 auto!important;flex-shrink:0!important;width:auto!important;min-width:0!important;max-width:none!important;white-space:nowrap!important}
header.navigator-header .header-right>.more-menu{flex:0 0 auto!important;flex-shrink:0!important;position:relative;z-index:40}
header.navigator-header .more-list{z-index:41}
@media(max-width:760px){
 header.navigator-header .header-right{gap:2px}
 header.navigator-header .header-right>button{padding:0 8px!important;font-size:12px!important}
 header.navigator-header .more-menu>summary{padding:0 10px!important;font-size:12px!important;white-space:nowrap}
}
.app-identity-home{display:flex;align-items:center;gap:10px;text-decoration:none;color:inherit;min-width:0}
.app-identity-home:hover,.app-identity-home:focus-visible{text-decoration:none}
.app-identity-home .brand,.app-identity-home .subtitle{color:inherit}
.app-identity-logo{flex-shrink:0;border-radius:6px;object-fit:contain;box-shadow:none;filter:drop-shadow(0 0 .6px rgba(16,44,87,.5)) drop-shadow(0 0 1.5px rgba(16,44,87,.28)) drop-shadow(0 2px 4px rgba(16,44,87,.18))}
#nav button.nav,#nav a.nav{width:100%;max-width:100%;display:flex;align-items:center;justify-content:flex-start;text-align:left;background:transparent!important;box-shadow:none!important;white-space:normal;overflow-wrap:anywhere;line-height:1.45}
#nav .nav-overview-link{text-decoration:none;display:flex;align-items:center;gap:10px}
#nav .nav-core .nav-overview-link:before{content:'▦';font-size:18px;color:var(--nav-muted);width:20px;text-align:center;line-height:1}
header.navigator-header .nav-return-controls{align-items:center}
header.navigator-header .nav-return-controls button{display:inline-flex!important;align-items:center!important;justify-content:center!important;line-height:1!important;padding:0!important;font:600 17px/1 var(--font-body)!important}
header.navigator-header .more-list .header-overflow-tab{width:100%;justify-content:flex-start;text-align:left;border-radius:6px;padding:11px 12px!important;font:500 13px var(--font-body)!important;height:auto!important;min-height:0!important}
@media(min-width:1400px){
 body{font-size:15px;line-height:1.58}
 header.navigator-header .header-right>button,header.navigator-header .more-list .header-overflow-tab{font-size:14px}
 #nav .nav-core .nav{font-size:15px}
 #nav .nav{font-size:13px}
 #nav .nav-group summary{font-size:14px}
 .wd-head p,.wd-start p,.wd-footnote,.wd-kpi small{font-size:13px}
 .wd-actions-grid b{font-size:15px}
 .wd-actions-grid span{font-size:13px}
 h1{font-size:30px!important}
 h2{font-size:22px}
 .ng-stage .ng-script,.uf-stage .ud-speech,.fc-speech{font-size:19px}
}
@media(min-width:1680px){
 body{font-size:15.5px}
 header.navigator-header .header-right>button{font-size:14px}
}
CSS;

if (!str_contains($html, 'id="insightpro-theme"')) {
    fwrite(STDERR, "insightpro-theme style block not found\n");
    exit(5);
}
$needle = '@media print{body header.navigator-header,body #nav';
if (!str_contains($html, $needle)) {
    fwrite(STDERR, "could not inject chrome CSS\n");
    exit(6);
}
$html = str_replace($needle, $chromeCss . $needle, $html);

$headerLayoutJs = <<<'JS'
(()=>{
 const finish=()=>document.documentElement.classList.add('header-layout-ready');
 const headerNav=document.querySelector('header.navigator-header .header-right');
 const more=headerNav?.querySelector('.more-menu');
 const moreList=more?.querySelector('.more-list');
 if(!headerNav||!more||!moreList){finish();return;}
 const gap=4;
 const optional=()=>Array.from(headerNav.querySelectorAll(':scope > button[data-nav]'));
 const movable=()=>optional().filter(b=>b.dataset.nav!=='workspace');
 const rowWidth=()=>{
  let total=0,count=0;
  for(const el of headerNav.children){
   if(el===more&&more.hidden)continue;
   total+=el.getBoundingClientRect().width;
   count++;
  }
  return total+Math.max(0,count-1)*gap;
 };
 const budget=()=>headerNav.clientWidth;
 const layout=()=>{
  const tabs=movable();
  tabs.forEach(btn=>{if(btn.parentElement===moreList)headerNav.insertBefore(btn,more);});
  while(tabs.some(b=>b.parentElement===headerNav)&&rowWidth()>budget()+0.5){
   const visible=tabs.filter(b=>b.parentElement===headerNav);
   const last=visible.at(-1);
   if(!last)break;
   moreList.prepend(last);
  }
  const overflow=moreList.children.length>0;
  more.hidden=!overflow;
  if(!overflow)more.removeAttribute('open');
 };
 layout();
 finish();
 let frame=0;
 const schedule=()=>{cancelAnimationFrame(frame);frame=requestAnimationFrame(layout);};
 if(typeof ResizeObserver!=='undefined'){
  const header=headerNav.closest('header');
  const ro=new ResizeObserver(schedule);
  ro.observe(headerNav);
  if(header)ro.observe(header);
 }else{
  window.addEventListener('resize',schedule,{passive:true});
 }
 window.addEventListener('load',layout,{once:true});
 window.addEventListener('orientationchange',schedule,{passive:true});
 document.fonts?.ready?.then(layout);
})();
JS;

$headerLayoutScript = '<script>' . $headerLayoutJs . '</script>';
$headerAfter = "</header>\n<div class=\"shell\">";
if (!str_contains($html, $headerAfter)) {
    fwrite(STDERR, "header/shell boundary not found\n");
    exit(8);
}
$html = str_replace($headerAfter, $headerAfter . $headerLayoutScript, $html);

$layoutAnchor = ' window.matchMedia(\'(min-width:1101px)\').addEventListener(\'change\',e=>{if(e.matches)close();});';
if (!str_contains($html, $layoutAnchor)) {
    fwrite(STDERR, "presentation script anchor not found\n");
    exit(11);
}

// insightpro-theme lives at the end of the source file (after ~3k lines of markup). Until it
// parses, legacy header/aside rules flash. Hoist the block into <head> so v2 chrome applies
// before the first paint.
$themePattern = '#<style id="insightpro-theme">[\s\S]*?</style>#';
if (!preg_match($themePattern, $html, $themeMatch)) {
    fwrite(STDERR, "insightpro-theme style block not found\n");
    exit(9);
}
$themeBlock = $themeMatch[0];
$html = preg_replace($themePattern, '', $html, 1);
if (!str_contains($html, '</head>')) {
    fwrite(STDERR, "</head> not found\n");
    exit(10);
}
$html = preg_replace('#</head>#', $themeBlock . '</head>', $html, 1);

if (!is_dir(dirname($out))) {
    mkdir(dirname($out), 0755, true);
}
file_put_contents($out, $html);
echo "ok navigator-v2 -> storage/navigator-v2.html\n";