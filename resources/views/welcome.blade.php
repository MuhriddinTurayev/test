<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GenderDiskurs — Media diskursdagi gender stereotiplari</title>
<meta name="description" content="Media diskursdagi gender stereotiplarning sotsiopragmatik xususiyatlari — jonli media lenta va tadqiqot platformasi.">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<style>
:root{
 --bg:#fafafa; --surface:#ffffff; --bg-2:#f5f5f5;
 --border:#dbdbdb; --border-soft:#efefef;
 --text:#262626; --text-2:#737373; --text-3:#a8a8a8;
 --accent:#0095f6;
 --ig-grad:linear-gradient(45deg,#f09433 0%,#e6683c 25%,#dc2743 50%,#cc2366 75%,#bc1888 100%);
 --success:#2ecc71; --danger:#ed4956; --warning:#f5a623; --info:#0095f6;
 --radius:14px;
 color-scheme:light;
}
html[data-theme="dark"]{
 --bg:#000000; --surface:#000000; --bg-2:#121212;
 --border:#262626; --border-soft:#1c1c1c;
 --text:#fafafa; --text-2:#a8a8a8; --text-3:#737373;
 color-scheme:dark;
}
*{box-sizing:border-box;}
body{
 margin:0;background:var(--bg);color:var(--text);font-family:'Inter',-apple-system,sans-serif;
 -webkit-font-smoothing:antialiased;line-height:1.5;
}
a{color:inherit;text-decoration:none;}
img,video{max-width:100%;display:block;}
button{font-family:inherit;}
::selection{background:var(--accent);color:#fff;}
h1,h2,h3,h4{margin:0;}

/* ---------- APP SHELL ---------- */
.app-shell{display:flex;min-height:100vh;}
.sidebar{
 width:260px;flex:none;border-right:1px solid var(--border);padding:22px 12px;
 display:flex;flex-direction:column;position:sticky;top:0;height:100vh;background:var(--surface);
}
.brand{display:flex;align-items:center;gap:11px;padding:10px 12px 26px;font-weight:800;font-size:19px;}
.brand-mark{
 width:34px;height:34px;border-radius:10px;background:var(--ig-grad);flex:none;
 display:flex;align-items:center;justify-content:center;color:#fff;font-size:15px;
}
.sidebar-nav{display:flex;flex-direction:column;gap:2px;flex:1;}
.sidebar-nav a{
 display:flex;align-items:center;gap:17px;padding:12px 13px;border-radius:12px;font-weight:600;
 font-size:15.5px;color:var(--text);cursor:pointer;transition:.15s;
}
.sidebar-nav a i{font-size:21px;width:23px;text-align:center;}
.sidebar-nav a:hover{background:var(--bg-2);}
.sidebar-nav a.active{font-weight:800;}
.sidebar-foot{padding:12px;border-top:1px solid var(--border-soft);margin-top:10px;}
.sidebar-foot .toggle-row{display:flex;align-items:center;justify-content:space-between;padding:10px 4px;}
.sidebar-foot small{display:block;color:var(--text-3);font-size:11px;padding:10px 4px 0;line-height:1.6;}
.switch{width:42px;height:24px;border-radius:99px;background:var(--bg-2);border:1px solid var(--border);position:relative;cursor:pointer;flex:none;}
.switch .dot{position:absolute;top:2px;left:2px;width:18px;height:18px;border-radius:50%;background:var(--text);transition:.2s;}
html[data-theme="dark"] .switch .dot{transform:translateX(18px);background:#fff;}

.topbar-mobile{
 display:none;position:sticky;top:0;z-index:900;background:var(--surface);border-bottom:1px solid var(--border);
 padding:12px 16px;align-items:center;justify-content:space-between;
}
.topbar-mobile .brand{padding:0;font-size:18px;}
.tb-icons{display:flex;gap:6px;}
.icon-btn{
 width:38px;height:38px;border-radius:50%;border:none;background:transparent;color:var(--text);
 display:flex;align-items:center;justify-content:center;font-size:18px;cursor:pointer;
}
.icon-btn:hover{background:var(--bg-2);}

/* ---------- MAIN ---------- */
.main-scroll{flex:1;min-width:0;position:relative;}
.view{display:none;padding-bottom:70px;}
.view.active{display:block;animation:viewIn .3s ease;}
@@keyframes viewIn{from{opacity:0;transform:translateY(10px);}to{opacity:1;transform:translateY(0);}}

.page-head{padding:30px 16px 8px;max-width:1040px;margin:0 auto;}
.page-eyebrow{display:inline-flex;align-items:center;gap:7px;font-size:11.5px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:var(--accent);}
.page-head h1{font-size:25px;font-weight:800;margin:8px 0 8px;letter-spacing:-.01em;}
.page-head p{color:var(--text-2);font-size:14.5px;max-width:600px;}

.feed-col{max-width:470px;margin:0 auto;padding:0 12px;}
.two-col{max-width:1040px;margin:0 auto;padding:0 16px;display:grid;grid-template-columns:1fr 340px;gap:34px;align-items:start;}
@@media(max-width:900px){.two-col{grid-template-columns:1fr;} .two-col .rail{order:-1;}}
.wide{max-width:760px;margin:0 auto;padding:0 16px;}

/* ---------- STORIES ---------- */
.stories-wrap{border-bottom:1px solid var(--border);background:var(--surface);}
.stories{display:flex;gap:17px;overflow-x:auto;padding:16px;scrollbar-width:none;}
.stories::-webkit-scrollbar{display:none;}
.story{display:flex;flex-direction:column;align-items:center;gap:6px;flex:none;cursor:pointer;background:none;border:none;}
.story .ring{width:60px;height:60px;border-radius:50%;padding:2.5px;background:var(--ig-grad);display:flex;align-items:center;justify-content:center;transition:.2s;}
.story .ring-inner{width:100%;height:100%;border-radius:50%;background:var(--surface);display:flex;align-items:center;justify-content:center;font-size:20px;color:var(--text-2);}
.story.all .ring{background:var(--bg-2);}
.story.active .ring{box-shadow:0 0 0 2px var(--surface),0 0 0 4px var(--accent);}
.story span{font-size:11px;color:var(--text-2);max-width:64px;text-align:center;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.story.active span{color:var(--text);font-weight:700;}

/* ---------- POST CARD ---------- */
.post{border:1px solid var(--border);border-radius:var(--radius);margin-bottom:22px;background:var(--surface);overflow:hidden;}
.post-head{display:flex;align-items:center;gap:11px;padding:12px 13px;}
.avatar{width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:15px;flex:none;}
.post-head-meta{flex:1;min-width:0;}
.post-head-meta strong{display:block;font-size:13.5px;font-weight:700;}
.post-head-meta span{font-size:11.5px;color:var(--text-2);}
.post-more{background:none;border:none;color:var(--text);cursor:pointer;font-size:17px;padding:8px;border-radius:50%;}
.post-more:hover{background:var(--bg-2);}
.post-media{width:100%;aspect-ratio:4/5;background:#000;display:flex;align-items:center;justify-content:center;overflow:hidden;position:relative;}
.post-media img,.post-media video{width:100%;height:100%;object-fit:cover;}
.post-media .noimg{color:#4a4a4a;font-size:40px;}
.post-actions{display:flex;align-items:center;gap:15px;padding:11px 13px 2px;}
.act{font-size:22px;cursor:pointer;color:var(--text);background:none;border:none;padding:0;display:flex;align-items:center;}
.act.sentiment-ijobiy{color:var(--success);}
.act.sentiment-salbiy{color:var(--danger);}
.act.flagged{color:var(--danger);}
.act-conf{margin-left:auto;font-size:11.5px;color:var(--text-3);font-weight:700;}
.post-caption{padding:6px 13px 3px;font-size:13.8px;line-height:1.5;}
.post-caption b{margin-right:6px;}
.post-tags{padding:0 13px 4px;font-size:13px;color:var(--accent);font-weight:600;}
.post-time{padding:2px 13px 14px;font-size:10px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;}

/* ---------- RAIL / CARDS ---------- */
.rail-card{border:1px solid var(--border);border-radius:var(--radius);padding:18px;margin-bottom:18px;background:var(--surface);}
.rail-card h4{font-size:13.5px;font-weight:800;margin-bottom:13px;display:flex;align-items:center;gap:8px;text-transform:uppercase;letter-spacing:.03em;color:var(--text-2);}
.rail-stat-row{display:flex;justify-content:space-between;align-items:center;padding:9px 0;border-bottom:1px solid var(--border-soft);font-size:13.5px;}
.rail-stat-row:last-child{border-bottom:none;}
.rail-stat-row b{font-weight:800;font-size:15px;}
.rail-quick a{display:flex;align-items:center;gap:10px;padding:9px 0;font-size:13.5px;font-weight:600;color:var(--text);}
.rail-quick a i{color:var(--accent);width:18px;}

.btn{display:inline-flex;align-items:center;gap:9px;border-radius:10px;font-weight:700;font-size:13.5px;padding:11px 20px;cursor:pointer;border:none;transition:.2s;}
.btn-accent{background:var(--accent);color:#fff;}
.btn-accent:hover{background:#1877c9;}
.btn-outline{background:transparent;border:1.4px solid var(--border);color:var(--text);}
.btn-outline:hover{border-color:var(--text);}
.btn-sm{padding:8px 14px;font-size:12.5px;border-radius:8px;}

/* ---------- TOOLBAR / INPUTS ---------- */
.toolbar{display:flex;gap:10px;flex-wrap:wrap;padding:14px 0 22px;}
.input,.select{
 border:1.3px solid var(--border);background:var(--bg-2);color:var(--text);border-radius:10px;
 padding:11px 14px;font-size:13.8px;font-family:inherit;outline:none;
}
.input:focus,.select:focus{border-color:var(--accent);background:var(--surface);}
.input{flex:1;min-width:180px;}

/* ---------- ABOUT PAGE ---------- */
.grid{display:grid;gap:16px;}
.grid-2{grid-template-columns:repeat(2,1fr);}
@@media(max-width:620px){.grid-2{grid-template-columns:1fr;}}
.card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:20px;}
.card h4{font-size:15px;margin-bottom:8px;font-weight:800;}
.card p{color:var(--text-2);font-size:13.5px;margin:0;line-height:1.6;}
.card-ic{width:42px;height:42px;border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:13px;}

.tasklist{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:11px;}
.tasklist li{display:flex;gap:13px;align-items:flex-start;background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:14px 16px;font-size:13.8px;color:var(--text-2);}
.tasklist b{flex:none;width:27px;height:27px;border-radius:8px;background:var(--bg-2);color:var(--accent);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;}
.checklist{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:12px;}
.checklist li{display:flex;gap:11px;font-size:13.8px;color:var(--text-2);line-height:1.55;}
.checklist i{flex:none;margin-top:3px;color:var(--success);}

.taxo{display:flex;flex-wrap:wrap;gap:9px;}
.taxo span{padding:8px 13px;border-radius:9px;font-size:12.3px;font-weight:700;border:1px solid var(--border);background:var(--bg-2);color:var(--text-2);}

.highlights{display:flex;gap:20px;overflow-x:auto;padding:6px 0 26px;}
.hl{display:flex;flex-direction:column;align-items:center;gap:9px;flex:none;width:92px;text-align:center;}
.hl .ring{width:76px;height:76px;border-radius:50%;background:var(--bg-2);border:1.5px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:26px;color:var(--accent);}
.hl span{font-size:12px;font-weight:700;line-height:1.3;}

.timeline{position:relative;padding-left:32px;}
.timeline::before{content:'';position:absolute;left:10px;top:6px;bottom:6px;width:2px;background:var(--border);}
.tl-item{position:relative;margin-bottom:28px;}
.tl-item:last-child{margin-bottom:0;}
.tl-item::before{content:'';position:absolute;left:-27px;top:3px;width:12px;height:12px;border-radius:50%;background:var(--surface);border:3px solid var(--accent);}
.tl-item h4{margin:0 0 5px;font-size:15px;font-weight:800;}
.tl-item .pages{font-size:11px;color:var(--text-3);font-weight:700;text-transform:uppercase;}
.tl-item ul{margin:8px 0 0;padding-left:17px;color:var(--text-2);font-size:13.3px;line-height:1.7;}
.tl-item p{margin:6px 0 0;color:var(--text-2);font-size:13.3px;}

.empty-state{text-align:center;padding:56px 22px;border:1.5px dashed var(--border);border-radius:var(--radius);color:var(--text-2);background:var(--surface);}
.empty-state i{font-size:32px;color:var(--accent);margin-bottom:12px;display:block;}
.pagination{display:flex;justify-content:center;align-items:center;gap:16px;margin-top:26px;}
.pagination span{font-size:12.5px;color:var(--text-2);font-weight:700;}

/* ---------- PROFILE (about/muallif) ---------- */
.profile-header{display:flex;gap:26px;align-items:center;padding:30px 16px;max-width:1040px;margin:0 auto;flex-wrap:wrap;}
.profile-avatar-lg{width:104px;height:104px;border-radius:50%;flex:none;display:flex;align-items:center;justify-content:center;font-size:32px;font-weight:800;color:#fff;}
.profile-info{flex:1;min-width:240px;}
.profile-info h1{font-size:21px;font-weight:800;}
.profile-info .role{color:var(--accent);font-weight:700;font-size:13px;margin:5px 0 10px;}
.profile-stats{display:flex;gap:26px;margin:6px 0 12px;flex-wrap:wrap;}
.profile-stats div{text-align:left;}
.profile-stats b{display:block;font-size:17px;font-weight:800;}
.profile-stats span{font-size:11.5px;color:var(--text-2);}
.profile-chips{display:flex;flex-wrap:wrap;gap:8px;}
.profile-chips span{font-size:11.5px;font-weight:700;padding:6px 12px;border-radius:8px;background:var(--bg-2);border:1px solid var(--border);color:var(--text-2);}
.cite-box{background:var(--bg-2);border:1px dashed var(--border);border-radius:var(--radius);padding:18px 20px;font-family:monospace;font-size:12.3px;color:var(--text-2);line-height:1.8;}

/* ---------- FOOTER ---------- */
.foot{max-width:1040px;margin:40px auto 0;padding:24px 16px;border-top:1px solid var(--border);display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;font-size:11.8px;color:var(--text-3);}

/* ---------- BOTTOM NAV (mobile) ---------- */
.bottom-nav{
 display:none;position:fixed;bottom:0;left:0;right:0;background:var(--surface);border-top:1px solid var(--border);
 z-index:950;padding:6px 4px calc(6px + env(safe-area-inset-bottom));
}
.bottom-nav-inner{display:flex;justify-content:space-around;}
.bottom-nav button{background:none;border:none;font-size:23px;color:var(--text-2);padding:7px 24px;border-radius:10px;display:flex;flex-direction:column;align-items:center;gap:3px;}
.bottom-nav button span{font-size:10px;font-weight:700;}
.bottom-nav button.active{color:var(--text);}
@@media(max-width:980px){
 .sidebar{display:none;}
 .topbar-mobile{display:flex;}
 .bottom-nav{display:block;}
 body{padding-bottom:60px;}
}

/* ---------- MODAL ---------- */
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.65);z-index:2000;display:none;align-items:center;justify-content:center;padding:18px;}
.modal-overlay.active{display:flex;}
.modal-box{background:var(--surface);border-radius:18px;max-width:600px;width:100%;max-height:85vh;overflow-y:auto;}
.modal-head{display:flex;justify-content:space-between;align-items:center;padding:18px 20px;border-bottom:1px solid var(--border);position:sticky;top:0;background:var(--surface);}
.modal-head h3{margin:0;font-size:15px;font-weight:800;display:flex;align-items:center;gap:9px;}
.modal-body{padding:18px 20px 26px;}
.detail-row{border-bottom:1px dashed var(--border-soft);padding:11px 0;}
.detail-row:last-child{border-bottom:none;}
.detail-k{font-size:10.5px;color:var(--accent);font-weight:800;text-transform:uppercase;letter-spacing:.04em;margin-bottom:5px;display:block;}
.detail-v{font-size:13.8px;line-height:1.6;white-space:pre-wrap;}

.toast-container{position:fixed;top:16px;right:16px;z-index:3000;display:flex;flex-direction:column;gap:9px;}
.toast{background:var(--surface);color:var(--text);padding:14px 18px;border-radius:11px;box-shadow:0 12px 30px rgba(0,0,0,.15);display:flex;align-items:center;gap:11px;border:1px solid var(--border);font-weight:600;font-size:13px;max-width:300px;}
</style>
</head>
<body>

<div class="toast-container" id="toastContainer"></div>

<div class="app-shell">
 <!-- ============ SIDEBAR (desktop) ============ -->
 <aside class="sidebar">
 <div class="brand"><span class="brand-mark"><i class="fas fa-venus-mars"></i></span> GenderDiskurs</div>
 <nav class="sidebar-nav" id="sidebarNav">
 <a data-view="home" onclick="switchView('home');return false;"><i class="fas fa-house"></i> Bosh sahifa</a>
 <a data-view="about" onclick="switchView('about');return false;"><i class="fas fa-book-open"></i> Loyiha haqida</a>
 <a data-view="muallif" onclick="switchView('muallif');return false;"><i class="fas fa-circle-user"></i> Muallif</a>
 </nav>
 <div class="sidebar-foot">
 <div class="toggle-row"><span style="font-weight:700;font-size:13.5px;"><i class="fas fa-moon" style="width:18px;"></i> Tungi rejim</span><div class="switch" id="themeSwitch"><div class="dot"></div></div></div>
 <small>&copy; 2026 GenderDiskurs.uz<br>Mirzo Ulug‘bek nomidagi ONU</small>
 </div>
 </aside>

 <!-- ============ MAIN ============ -->
 <main class="main-scroll" id="mainScroll">
 <!-- ============ TOPBAR (mobile) ============ -->
 <div class="topbar-mobile">
 <div class="brand"><span class="brand-mark"><i class="fas fa-venus-mars"></i></span> GenderDiskurs</div>
 <div class="tb-icons"><button class="icon-btn" id="themeToggleMobile"><i class="fas fa-moon"></i></button></div>
 </div>

 <!-- ============ BOSH SAHIFA (feed) ============ -->
 <section class="view active" id="view-home">
 <div class="stories-wrap"><div class="stories" id="storiesBar"></div></div>
 <div class="two-col" style="padding-top:22px;">
 <div>
 <div class="toolbar">
 <input type="text" id="feedSearch" class="input" placeholder="Matn bo‘yicha qidirish...">
 <select id="feedSentiment" class="select">
 <option value="">Barcha sentimentlar</option><option value="Ijobiy">Ijobiy</option><option value="Neytral">Neytral</option><option value="Salbiy">Salbiy</option>
 </select>
 <button class="btn btn-outline btn-sm" id="feedRefresh"><i class="fas fa-rotate"></i></button>
 </div>
 <div id="feedGrid"></div>
 <div class="pagination" id="feedPagination"></div>
 </div>
 <div class="rail">
 <div class="rail-card">
 <h4><i class="fas fa-tower-broadcast"></i> Jonli holat</h4>
 <div class="rail-stat-row"><span>Tahlil qilingan matn</span><b id="railTotal">0</b></div>
 <div class="rail-stat-row"><span>Stereotip aniqlandi</span><b id="railStereo">0</b></div>
 <div class="rail-stat-row"><span>Hudud qamrovi</span><b id="railRegions">0</b></div>
 </div>
 <div class="rail-card">
 <h4><i class="fas fa-thumbtack"></i> Loyiha haqida</h4>
 <p style="font-size:12.8px;color:var(--text-2);line-height:1.7;margin:0 0 12px;">Ijtimoiy tarmoqlardagi media statuslar va postlar tahlili asosida gender stereotiplarning voqelanishini o‘rganuvchi ilmiy-tahliliy platforma.</p>
 <button class="btn btn-outline btn-sm" style="width:100%;justify-content:center;" onclick="switchView('about')">Batafsil o‘qish</button>
 </div>
 <div class="rail-card">
 <h4><i class="fas fa-landmark"></i> Muassasa</h4>
 <p style="font-size:12.8px;color:var(--text-2);line-height:1.7;margin:0;">Mirzo Ulug‘bek nomidagi O‘zbekiston Milliy universiteti, Kompyuter lingvistikasi va amaliy tilshunoslik kafedrasi.</p>
 </div>
 </div>
 </div>
 </section>

 <!-- ============ LOYIHA HAQIDA ============ -->
 <section class="view" id="view-about">
 <div class="profile-header">
 <div class="profile-avatar-lg" style="background:var(--ig-grad);">PhD</div>
 <div class="profile-info">
 <h1>Media diskursdagi gender stereotiplarning sotsiopragmatik xususiyatlari</h1>
 <div class="role">media statuslar va media postlar tahlilida</div>
 <div class="profile-chips">
 <span><i class="fas fa-landmark"></i> Mirzo Ulug‘bek nomidagi ONU</span>
 <span><i class="fas fa-calendar"></i> Toshkent — 2026</span>
 </div>
 </div>
 </div>
 <div class="wide">
 <p style="color:var(--text-2);font-size:14px;line-height:1.85;">Jahon tilshunosligida media diskurs murakkab kommunikativ hodisa sifatida talqin etilib, unda gender stereotiplarning shakllanishi va tarqalishi til, madaniyat hamda ijtimoiy munosabatlar kesishuvida tadqiq etilmoqda. O‘zbek tilshunosligida media matnlar asosida gender stereotiplarning sotsiopragmatik xususiyatlari shu kungacha maxsus o‘rganilmagan — mazkur platforma ushbu bo‘shliqni to‘ldirishga qaratilgan: u jonli media oqimini yig‘ib, har bir matnni sun’iy intellekt yordamida tahlil qiladi.</p>

 <h4 style="font-size:15.5px;margin:26px 0 13px;"><i class="fas fa-wand-magic-sparkles" style="color:var(--accent);margin-right:7px;"></i>Bu qanday ishlaydi</h4>
 <div class="highlights">
 <div class="hl"><div class="ring"><i class="fas fa-satellite-dish"></i></div><span>Yig‘ish</span></div>
 <div class="hl"><div class="ring"><i class="fas fa-spell-check"></i></div><span>Lingvistik ajratish</span></div>
 <div class="hl"><div class="ring"><i class="fas fa-brain"></i></div><span>Sotsiopragmatik tahlil</span></div>
 <div class="hl"><div class="ring"><i class="fas fa-heart"></i></div><span>Lentaga chiqarish</span></div>
 </div>
 <p style="color:var(--text-2);font-size:13.8px;line-height:1.75;margin-top:-10px;">Telegram, Instagram, Facebook va yetakchi OAV saytlaridan (Daryo.uz, Kun.uz, Gazeta.uz, Qalampir.uz) media matnlar yig‘iladi, tozalanadi va tarjima qilinadi; so‘ng har bir matnda gender stereotip turi, sentiment, nutq akti (direktiv, ekspressiv, komissiv, assertiv) hamda ochiq va yashirin til vositalari aniqlanadi. Natija darhol lentada ko‘rinadi.</p>

 <div class="grid grid-2" style="margin:24px 0;">
 <div class="card"><div class="card-ic" style="background:rgba(0,149,246,.12);color:var(--accent);"><i class="fas fa-bullseye"></i></div><h4>Maqsad</h4><p>Media diskursdagi gender stereotiplarning sotsiopragmatik xususiyatlarini media statuslar va media postlar misolida ochib berish.</p></div>
 <div class="card"><div class="card-ic" style="background:rgba(237,73,86,.12);color:var(--danger);"><i class="fas fa-shapes"></i></div><h4>Nima o‘rganiladi</h4><p>Ijtimoiy tarmoqlarda e’lon qilingan status hamda postlar ko‘rinishidagi media matnlardagi gender stereotiplar.</p></div>
 </div>

 <h4 style="font-size:15.5px;margin-bottom:13px;"><i class="fas fa-star" style="color:var(--accent);margin-right:7px;"></i>Asosiy topilmalar</h4>
 <ul class="checklist" style="margin-bottom:26px;">
 <li><i class="fas fa-check-circle"></i>Ijtimoiy tarmoqlar statuslari va postlari tahlili asosida gender stereotiplarning lisoniy va sotsiopragmatik xususiyatlari ilk bor monografik planda yoritildi.</li>
 <li><i class="fas fa-check-circle"></i>Gender stereotiplar nafaqat verbal, balki noverbal vositalar (animatsion, karikatsion tasvirlar) orqali ham ifodalanishi asoslandi.</li>
 <li><i class="fas fa-check-circle"></i>G‘arb va o‘zbek media diskursida gender stereotiplarning til orqali ifodalanish xususiyatlari qiyosiy aniqlandi.</li>
 <li><i class="fas fa-check-circle"></i>Zamonaviy tendensiyalarning an’anaviy gender stereotiplar mazmunini o‘zgartirayotgani isbotlandi.</li>
 </ul>

 <h4 style="font-size:15.5px;margin-bottom:16px;"><i class="fas fa-sitemap" style="color:var(--accent);margin-right:7px;"></i>Tadqiqot tuzilishi</h4>
 <div class="timeline" style="margin-bottom:10px;">
 <div class="tl-item"><h4>Kirish</h4><p>Mavzuning dolzarbligi, maqsad va vazifalar, obyekt va predmet asoslanadi.</p></div>
 <div class="tl-item">
 <h4>I bob. Media diskursda gender stereotiplarning lingvistik va sotsial xoslanishi</h4>
 <ul><li>Media diskursning zamonaviy tadqiqotlar kontekstidagi nazariy asoslari</li><li>Media matnning lingvistik tabiati va uning media diskurs bilan uzviyligi</li><li>Stereotip, gender stereotip hamda ularning ijtimoiy, lisoniy xususiyatlari</li></ul>
 </div>
 <div class="tl-item">
 <h4>II bob. Ijtimoiy media statuslaridagi gender stereotiplarning pragmatik va sotsiopragmatik tahlili</h4>
 <ul><li>Status matnlaridagi gender stereotiplarning nutq aktlari tizimida voqelanishi</li><li>Status matnlaridagi gender stereotiplarning ijtimoiy xoslanishi</li></ul>
 </div>
 <div class="tl-item">
 <h4>III bob. Ijtimoiy media postlarida gender stereotiplar strukturasining shakllanish tendensiyalari</h4>
 <ul><li>Ijtimoiy tarmoqlardagi postlarda gender stereotiplarning mavqeyi va funksional shakllanishi</li><li>Zamonaviy tamoyillar hamda ularning gender stereotiplarga ta’siri</li></ul>
 </div>
 </div>
 </div>
 </section>

 <!-- ============ MUALLIF ============ -->
 <section class="view" id="view-muallif">
 <div class="page-head"><span class="page-eyebrow"><i class="fas fa-users"></i> Ilmiy jamoa</span><h1>Muallif va ilmiy rahbar</h1></div>
 <div class="wide">
 <div class="grid grid-2" style="margin-bottom:26px;">
 <div class="card" style="text-align:center;padding:30px 22px;">
 <div class="profile-avatar-lg" style="margin:0 auto 16px;background:var(--ig-grad);">ZN</div>
 <h4 style="font-size:16px;">Zaripboyeva Nafosat Maratovna</h4>
 <div class="role" style="color:var(--accent);font-weight:700;font-size:12.5px;margin:4px 0 10px;">Filologiya fanlari bo‘yicha falsafa doktori (PhD) izlanuvchisi</div>
 <p style="font-size:13px;">10.00.11 — Amaliy va kompyuter lingvistikasi. Mirzo Ulug‘bek nomidagi O‘zbekiston Milliy universiteti, Kompyuter lingvistikasi va amaliy tilshunoslik kafedrasi.</p>
 </div>
 <div class="card" style="text-align:center;padding:30px 22px;">
 <div class="profile-avatar-lg" style="margin:0 auto 16px;background:linear-gradient(135deg,#0095f6,#00376b);">RS</div>
 <h4 style="font-size:16px;">R.R. Sayfullayeva</h4>
 <div class="role" style="color:var(--accent);font-weight:700;font-size:12.5px;margin:4px 0 10px;">Ilmiy rahbar</div>
 <p style="font-size:13px;">Filologiya fanlari doktori, professor. Mirzo Ulug‘bek nomidagi O‘zbekiston Milliy universiteti.</p>
 </div>
 </div>
 <div class="cite-box">
 Zaripboyeva, N. M. (2026). <em>Media diskursdagi gender stereotiplarning sotsiopragmatik xususiyatlari (media statuslar va media postlar tahlilida)</em> [Falsafa doktori (PhD) dissertatsiyasi, 10.00.11]. Mirzo Ulug‘bek nomidagi O‘zbekiston Milliy universiteti. Ilmiy rahbar: R.R. Sayfullayeva.
 <div style="margin-top:14px;"><button class="btn btn-sm btn-outline" id="copyCite"><i class="fas fa-copy"></i> Iqtibosni nusxalash</button></div>
 </div>
 </div>
 </section>

 <div class="foot">
 <span>&copy; <span id="yearNow">2026</span> GenderDiskurs.uz</span>
 <span>Mirzo Ulug‘bek nomidagi O‘zbekiston Milliy universiteti &middot; Toshkent</span>
 </div>
 </main>
</div>

<!-- ============ BOTTOM NAV (mobile) ============ -->
<nav class="bottom-nav" id="bottomNav">
 <div class="bottom-nav-inner">
 <button data-view="home" onclick="switchView('home')"><i class="fas fa-house"></i><span>Bosh sahifa</span></button>
 <button data-view="about" onclick="switchView('about')"><i class="fas fa-book-open"></i><span>Loyiha</span></button>
 <button data-view="muallif" onclick="switchView('muallif')"><i class="fas fa-circle-user"></i><span>Muallif</span></button>
 </div>
</nav>

<div class="modal-overlay" id="detailModal">
 <div class="modal-box">
 <div class="modal-head"><h3><i class="fas fa-microscope" style="color:var(--accent);"></i> Sotsiopragmatik tahlil natijasi</h3><button class="icon-btn" id="closeModal"><i class="fas fa-times"></i></button></div>
 <div class="modal-body" id="modalBody"></div>
 </div>
</div>

<script>
const API_URL = '/api/discourses';
const SOURCES = [
 { key:'telegram', name:'Telegram', icon:'fab fa-telegram', style:'background:#229ED9;' },
 { key:'instagram', name:'Instagram', icon:'fab fa-instagram', style:'background:var(--ig-grad);' },
 { key:'facebook', name:'Facebook', icon:'fab fa-facebook', style:'background:#1877f2;' },
 { key:'daryo', name:'Daryo.uz', icon:'fas fa-newspaper', style:'background:#f5a623;' },
 { key:'kun', name:'Kun.uz', icon:'fas fa-newspaper', style:'background:#0095f6;' },
 { key:'gazeta', name:'Gazeta.uz', icon:'fas fa-newspaper', style:'background:#0f9d70;' },
 { key:'qalampir', name:'Qalampir.uz', icon:'fas fa-newspaper', style:'background:#ed4956;' },
 { key:'twitter', name:'X (Twitter)', icon:'fab fa-x-twitter', style:'background:#111;' }
];
const state = { data: [], feedPage: 1, feedPerPage: 8, loaded: false, storyFilter: '', currentView: 'home' };

document.getElementById('yearNow').textContent = new Date().getFullYear();

/* ---------- helpers ---------- */
function escapeHtml(str){ return String(str==null?'':str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;'); }
function safeUrl(u){ u = String(u||'').trim(); return /^https?:\/\//i.test(u) ? u : '#'; }
function plainText(raw){ var s = String(raw||''); var i = s.indexOf('\n\nManba:'); return (i===-1? s : s.substring(0,i)).trim(); }
function extractMeta(raw){
 var s = String(raw||''); var i = s.indexOf('\n\nManba:'); var tail = i===-1? '' : s.substring(i);
 var l = tail.match(/Manba:\s*(\S+)/); var m = tail.match(/Media:\s*(\S+)/);
 return { link: l? l[1] : '', media: m? m[1] : '' };
}
function timeAgo(ts){
 if(!ts) return '';
 var s = Math.floor((Date.now()-ts)/1000);
 if(s<60) return 'hozirgina';
 if(s<3600) return Math.floor(s/60)+' daqiqa oldin';
 if(s<86400) return Math.floor(s/3600)+' soat oldin';
 if(s<604800) return Math.floor(s/86400)+' kun oldin';
 return new Date(ts).toLocaleDateString('uz-UZ');
}
function normalizeRecord(p){
 var content = p.content || p.text || '';
 var meta = extractMeta(content);
 var created = p.created_at ? new Date(p.created_at) : new Date();
 return {
 id: p.id,
 created_at: isNaN(created.getTime()) ? String(p.created_at||'') : created.toLocaleString('uz-UZ'),
 ts: isNaN(created.getTime()) ? 0 : created.getTime(),
 source: p.source_platform || p.source || "Noma'lum",
 text: content, content: content,
 stereotype: p.stereotype || "Yo'q",
 sentiment: p.sentiment || 'Neytral',
 intent: p.pragmatic_act || p.intent || "Ma'lumot",
 explicit: p.explicit || 'Aniqlanmadi',
 implicit: p.implicit || 'Aniqlanmadi',
 gender_focus: p.gender_focus || p.gender || 'Aniqlanmadi',
 region: (p.region && p.region!=='Aniqlanmadi') ? p.region : 'Toshkent',
 confidence: parseInt(p.confidence) || 95,
 link: (p.link && p.link!=='#') ? p.link : (meta.link || '#'),
 videoUrl: p.videoUrl || meta.media || '',
 pending: p.explicit === 'TAHLIL_KUTILMOQDA'
 };
}
function sourceMeta(src){
 var s = String(src||'').toLowerCase();
 for(var i=0;i<SOURCES.length;i++){ if(s.indexOf(SOURCES[i].key)!==-1) return SOURCES[i]; }
 return { key:'', name:src, icon:'fas fa-globe', style:'background:#8a94a3;' };
}
function showToast(msg, type){
 var c = document.getElementById('toastContainer');
 var t = document.createElement('div'); t.className='toast';
 t.innerHTML = '<i class="fas '+(type==='error'?'fa-circle-exclamation':'fa-circle-check')+'" style="color:'+(type==='error'?'var(--danger)':'var(--success)')+'"></i><span>'+escapeHtml(msg)+'</span>';
 c.appendChild(t); setTimeout(function(){ t.remove(); }, 4200);
}

/* ---------- data load ---------- */
async function loadFeedData(){
 try{
 const res = await fetch(API_URL, { headers:{ 'Accept':'application/json' } });
 if(res.ok){
 let data = await res.json();
 let items = Array.isArray(data) ? data : (data.data || []);
 state.data = items.map(normalizeRecord).filter(function(d){ return !d.pending; });
 }
 }catch(e){ /* backend hali ulanmagan bo'lishi mumkin */ }
 state.loaded = true;
 renderStories();
 renderRailStats();
 renderFeed();
}
function renderRailStats(){
 var total = state.data.length;
 var ste = state.data.filter(function(d){ return d.stereotype.toLowerCase()!=="yo'q"; }).length;
 var regions = new Set(state.data.map(function(d){ return d.region; })).size;
 document.getElementById('railTotal').textContent = total;
 document.getElementById('railStereo').textContent = ste;
 document.getElementById('railRegions').textContent = regions;
}

/* ---------- stories ---------- */
function renderStories(){
 var bar = document.getElementById('storiesBar');
 var html = '<button class="story all'+(state.storyFilter===''?' active':'')+'" onclick="filterByStory(\'\')"><div class="ring"><div class="ring-inner"><i class="fas fa-globe"></i></div></div><span>Barchasi</span></button>';
 html += SOURCES.map(function(s){
 var active = state.storyFilter===s.key;
 return '<button class="story'+(active?' active':'')+'" onclick="filterByStory(\''+s.key+'\')"><div class="ring" style="'+(active?'':'background:var(--bg-2);')+'"><div class="ring-inner" style="'+s.style+';color:#fff;">'+ '<i class="'+s.icon+'"></i>' +'</div></div><span>'+escapeHtml(s.name)+'</span></button>';
 }).join('');
 bar.innerHTML = html;
}
function filterByStory(key){
 state.storyFilter = key;
 state.feedPage = 1;
 renderStories();
 renderFeed();
}

/* ---------- post card ---------- */
function postCardHtml(p){
 var meta = extractMeta(p.text);
 var link = safeUrl(p.link!=='#' ? p.link : meta.link);
 var media = safeUrl(p.videoUrl || meta.media);
 var isVideo = /\.(mp4|webm|ogg)(\?|$)/i.test(media) || media.indexOf('video')!==-1;
 var sm = sourceMeta(p.source);
 var mediaHtml = media!=='#'
 ? (isVideo ? '<video controls src="'+escapeHtml(media)+'"></video>' : '<img src="'+escapeHtml(media)+'" alt="" loading="lazy">')
 : '<i class="fas fa-file-lines noimg"></i>';
 var isStereo = p.stereotype && p.stereotype.toLowerCase()!=="yo'q";
 var sentClass = p.sentiment.toLowerCase().includes('ijobiy') ? 'sentiment-ijobiy' : (p.sentiment.toLowerCase().includes('salbiy') ? 'sentiment-salbiy' : '');
 var heartIcon = p.sentiment.toLowerCase().includes('ijobiy') ? 'fa-solid fa-heart' : (p.sentiment.toLowerCase().includes('salbiy') ? 'fa-solid fa-heart-crack' : 'fa-regular fa-heart');
 var caption = escapeHtml(plainText(p.text));
 var tags = '#'+p.stereotype.replace(/[^\p{L}0-9]+/gu,'') + ' #' + p.region.replace(/[^\p{L}0-9]+/gu,'') + (p.gender_focus && p.gender_focus!=='Aniqlanmadi' ? ' #'+p.gender_focus.replace(/[^\p{L}0-9]+/gu,'') : '');
 return ''
 + '<article class="post">'
 + '<div class="post-head"><span class="avatar" style="'+sm.style+'"><i class="'+sm.icon+'"></i></span>'
 + '<div class="post-head-meta"><strong>'+escapeHtml(p.source)+'</strong><span>'+escapeHtml(p.region)+' &middot; '+timeAgo(p.ts)+'</span></div>'
 + '<button class="post-more" onclick="openDetail(\''+p.id+'\')"><i class="fas fa-ellipsis"></i></button></div>'
 + '<div class="post-media">'+mediaHtml+'</div>'
 + '<div class="post-actions">'
 + '<span class="act '+sentClass+'"><i class="'+heartIcon+'"></i></span>'
 + '<span class="act'+(isStereo?' flagged':'')+'" title="'+escapeHtml(p.stereotype)+'"><i class="fas fa-flag'+(isStereo?'':'-o')+'"></i></span>'
 + '<span class="act" onclick="openDetail(\''+p.id+'\')" title="Batafsil tahlil"><i class="fas fa-microscope"></i></span>'
 + (link!=='#' ? '<a class="act" href="'+escapeHtml(link)+'" target="_blank" rel="noopener" title="Manba"><i class="fas fa-arrow-up-right-from-square"></i></a>' : '')
 + '</div>'
 + '<div class="post-caption"><b>'+escapeHtml(p.source)+'</b>'+caption+'</div>'
 + '<div class="post-tags">'+escapeHtml(tags)+'</div>'
 + '<div class="post-time">'+escapeHtml(p.created_at)+'</div>'
 + '</article>';
}

/* ---------- feed ---------- */
function filteredFeed(){
 var q = (document.getElementById('feedSearch').value||'').toLowerCase();
 var sent = document.getElementById('feedSentiment').value;
 return state.data.filter(function(d){
 if(q && plainText(d.text).toLowerCase().indexOf(q)===-1) return false;
 if(sent && d.sentiment!==sent) return false;
 if(state.storyFilter && sourceMeta(d.source).key!==state.storyFilter) return false;
 return true;
 });
}
function renderFeed(){
 var grid = document.getElementById('feedGrid');
 var pag = document.getElementById('feedPagination');
 var items = filteredFeed();
 if(!state.data.length){
 grid.innerHTML = '<div class="empty-state"><i class="fas fa-satellite-dish"></i><h4 style="margin:0 0 6px;">Hozircha ma\'lumot yo‘q</h4><p style="margin:0;">Yangi tahlil qilingan matnlar shu yerda jonli chiqadi.</p></div>';
 pag.innerHTML=''; return;
 }
 if(!items.length){
 grid.innerHTML = '<div class="empty-state"><i class="fas fa-magnifying-glass"></i><h4 style="margin:0 0 6px;">Hech narsa topilmadi</h4><p style="margin:0;">Qidiruv yoki filtrni o‘zgartirib ko‘ring.</p></div>';
 pag.innerHTML=''; return;
 }
 var totalPages = Math.ceil(items.length/state.feedPerPage);
 if(state.feedPage>totalPages) state.feedPage = totalPages;
 if(state.feedPage<1) state.feedPage = 1;
 var start = (state.feedPage-1)*state.feedPerPage;
 grid.innerHTML = items.slice(start, start+state.feedPerPage).map(postCardHtml).join('');
 pag.innerHTML = totalPages>1 ? (
 '<button class="btn btn-outline btn-sm" onclick="changeFeedPage(-1)" '+(state.feedPage===1?'disabled':'')+'><i class="fas fa-chevron-left"></i></button>'
 + '<span>'+state.feedPage+' / '+totalPages+'</span>'
 + '<button class="btn btn-outline btn-sm" onclick="changeFeedPage(1)" '+(state.feedPage===totalPages?'disabled':'')+'><i class="fas fa-chevron-right"></i></button>'
 ) : '';
}
function changeFeedPage(dir){ state.feedPage += dir; renderFeed(); document.getElementById('mainScroll').scrollTo({top:0,behavior:'smooth'}); }
['feedSearch','feedSentiment'].forEach(function(id){
 document.getElementById(id).addEventListener('input', function(){ state.feedPage=1; renderFeed(); });
});
document.getElementById('feedRefresh').addEventListener('click', function(){
 this.querySelector('i').classList.add('fa-spin'); var btn=this;
 loadFeedData().then(function(){ btn.querySelector('i').classList.remove('fa-spin'); showToast('Lenta yangilandi','success'); });
});

/* ---------- detail modal ---------- */
function openDetail(id){
 var item = state.data.find(function(d){ return String(d.id)===String(id); });
 if(!item) return;
 var h = ''
 + '<div class="detail-row"><span class="detail-k">Asosiy matn</span><span class="detail-v">'+escapeHtml(plainText(item.text))+'</span></div>'
 + '<div class="detail-row"><span class="detail-k">Stereotip</span><span class="detail-v" style="color:var(--danger);">'+escapeHtml(item.stereotype)+'</span></div>'
 + '<div class="detail-row"><span class="detail-k">Sentiment</span><span class="detail-v">'+escapeHtml(item.sentiment)+'</span></div>'
 + '<div class="detail-row"><span class="detail-k">Pragmatik akt</span><span class="detail-v" style="color:var(--info);">'+escapeHtml(item.intent)+'</span></div>'
 + '<div class="detail-row"><span class="detail-k">Eksplitsit (ochiq) vositalar</span><span class="detail-v">'+escapeHtml(item.explicit)+'</span></div>'
 + '<div class="detail-row"><span class="detail-k">Implitsit (yashirin) vositalar</span><span class="detail-v">'+escapeHtml(item.implicit)+'</span></div>'
 + '<div class="detail-row"><span class="detail-k">Gender fokusi &amp; hudud</span><span class="detail-v">'+escapeHtml(item.gender_focus)+' &middot; '+escapeHtml(item.region)+'</span></div>'
 + '<div class="detail-row"><span class="detail-k">Aniqlik darajasi</span><span class="detail-v">'+item.confidence+'%</span></div>';
 document.getElementById('modalBody').innerHTML = h;
 document.getElementById('detailModal').classList.add('active');
}
document.getElementById('closeModal').addEventListener('click', function(){ document.getElementById('detailModal').classList.remove('active'); });
document.getElementById('detailModal').addEventListener('click', function(e){ if(e.target===this) this.classList.remove('active'); });

/* ---------- citation copy ---------- */
document.getElementById('copyCite').addEventListener('click', function(){
 var text = "Zaripboyeva, N. M. (2026). Media diskursdagi gender stereotiplarning sotsiopragmatik xususiyatlari (media statuslar va media postlar tahlilida) [Falsafa doktori (PhD) dissertatsiyasi, 10.00.11]. Mirzo Ulug'bek nomidagi O'zbekiston Milliy universiteti.";
 if(navigator.clipboard){ navigator.clipboard.writeText(text).then(function(){ showToast('Iqtibos nusxalandi','success'); }); }
});

/* ---------- theme toggle ---------- */
function applyTheme(mode){
 document.documentElement.setAttribute('data-theme', mode);
 try{ localStorage.setItem('gd_theme', mode); }catch(e){}
}
(function initTheme(){
 var saved; try{ saved = localStorage.getItem('gd_theme'); }catch(e){}
 var mode = saved || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark':'light');
 applyTheme(mode);
})();
document.getElementById('themeSwitch').addEventListener('click', function(){ applyTheme(document.documentElement.getAttribute('data-theme')==='dark' ? 'light':'dark'); });
document.getElementById('themeToggleMobile').addEventListener('click', function(){ applyTheme(document.documentElement.getAttribute('data-theme')==='dark' ? 'light':'dark'); });

/* ---------- view switching (instant "page" navigation) ---------- */
const VIEWS = ['home','about','muallif'];
function switchView(id){
 if(VIEWS.indexOf(id)===-1) id='home';
 state.currentView = id;
 document.querySelectorAll('.view').forEach(function(v){ v.classList.remove('active'); });
 document.getElementById('view-'+id).classList.add('active');
 document.querySelectorAll('#sidebarNav a').forEach(function(a){ a.classList.toggle('active', a.dataset.view===id); });
 document.querySelectorAll('#bottomNav button').forEach(function(b){ b.classList.toggle('active', b.dataset.view===id); });
 document.getElementById('mainScroll').scrollTo({top:0, behavior:'auto'});
 history.replaceState(null, '', '#'+id);
}

/* ---------- boot ---------- */
(function boot(){
 var initial = (location.hash||'').replace('#','');
 if(VIEWS.indexOf(initial)===-1) initial='home';
 switchView(initial);
 loadFeedData();
})();
</script>
</body>
</html>
