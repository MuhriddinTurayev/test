<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GenderDiskurs — Media diskursdagi gender stereotiplari</title>
<meta name="description" content="Media diskursdagi gender stereotiplarning sotsiopragmatik xususiyatlari — PhD dissertatsiyasi asosidagi jonli media tahlil platformasi.">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/wordcloud2.js/1.2.2/wordcloud2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<style>
:root{
 --bg:#fafafa; --surface:#ffffff; --bg-2:#f5f5f5;
 --border:#dbdbdb; --border-soft:#efefef;
 --text:#262626; --text-2:#737373; --text-3:#a8a8a8;
 --accent:#0095f6; --accent-ink:#00376b;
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
.hide{display:none !important;}

/* ---------- APP SHELL ---------- */
.app-shell{display:flex;min-height:100vh;}
.sidebar{
 width:270px;flex:none;border-right:1px solid var(--border);padding:22px 12px;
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
.sidebar-nav a.active i{transform:scale(1.05);}
.sidebar-foot{padding:12px;border-top:1px solid var(--border-soft);margin-top:10px;}
.sidebar-foot .toggle-row{display:flex;align-items:center;justify-content:space-between;padding:10px 4px;}
.sidebar-foot small{display:block;color:var(--text-3);font-size:11px;padding:10px 4px 0;line-height:1.6;}
.switch{width:42px;height:24px;border-radius:99px;background:var(--bg-2);border:1px solid var(--border);position:relative;cursor:pointer;flex:none;}
.switch .dot{position:absolute;top:2px;left:2px;width:18px;height:18px;border-radius:50%;background:var(--text);transition:.2s;}
html[data-theme="dark"] .switch .dot{transform:translateX(18px);background:#fff;}

/* mobile top bar */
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
.progress-bar{position:fixed;top:0;left:270px;right:0;height:3px;background:var(--accent);width:0;z-index:999;transition:width .3s ease;opacity:0;}
.progress-bar.show{opacity:1;}
@@media(max-width:980px){.progress-bar{left:0;}}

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
.wide{max-width:1040px;margin:0 auto;padding:0 16px;}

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
.post-caption .more-link{color:var(--text-2);cursor:pointer;font-weight:600;}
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
.pinned-card{
 border:1px solid var(--border);border-radius:var(--radius);padding:20px;margin-bottom:22px;background:var(--surface);
 background-image:linear-gradient(135deg,rgba(0,149,246,.05),rgba(220,39,67,.04));
}
.pinned-card .tag{display:inline-flex;align-items:center;gap:6px;font-size:11px;font-weight:800;color:var(--accent);text-transform:uppercase;letter-spacing:.05em;margin-bottom:10px;}
.pinned-card h3{font-size:17px;font-weight:800;margin-bottom:8px;line-height:1.35;}
.pinned-card p{font-size:13.5px;color:var(--text-2);margin:0 0 14px;line-height:1.6;}

.btn{display:inline-flex;align-items:center;gap:9px;border-radius:10px;font-weight:700;font-size:13.5px;padding:11px 20px;cursor:pointer;border:none;transition:.2s;}
.btn-accent{background:var(--accent);color:#fff;}
.btn-accent:hover{background:#1877c9;}
.btn-outline{background:transparent;border:1.4px solid var(--border);color:var(--text);}
.btn-outline:hover{border-color:var(--text);}
.btn-sm{padding:8px 14px;font-size:12.5px;border-radius:8px;}
.btn-block{width:100%;justify-content:center;}

/* ---------- TOOLBAR / INPUTS ---------- */
.toolbar{display:flex;gap:10px;flex-wrap:wrap;padding:14px 0 22px;}
.input,.select{
 border:1.3px solid var(--border);background:var(--bg-2);color:var(--text);border-radius:10px;
 padding:11px 14px;font-size:13.8px;font-family:inherit;outline:none;
}
.input:focus,.select:focus{border-color:var(--accent);background:var(--surface);}
.input{flex:1;min-width:180px;}

/* ---------- GRIDS / CARDS (content pages) ---------- */
.grid{display:grid;gap:16px;}
.grid-2{grid-template-columns:repeat(2,1fr);}
.grid-4{grid-template-columns:repeat(4,1fr);}
@@media(max-width:820px){.grid-4{grid-template-columns:repeat(2,1fr);}}
@@media(max-width:560px){.grid-2,.grid-4{grid-template-columns:1fr;}}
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

/* ---------- STAT / CHART (statistika page) ---------- */
.stat-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:18px;display:flex;align-items:center;justify-content:space-between;}
.stat-card .lbl{font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:.04em;font-weight:700;margin-bottom:5px;}
.stat-card .val{font-size:24px;font-weight:800;}
.stat-ic{width:42px;height:42px;border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:17px;flex:none;}
.chart-panel{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:20px;}
.chart-panel h4{margin:0 0 16px;font-size:14px;font-weight:800;display:flex;align-items:center;gap:8px;}
.chart-box{position:relative;height:250px;width:100%;}
.chart-box.tall{height:300px;}

/* ---------- TABLE ---------- */
.table-wrap{overflow-x:auto;border:1px solid var(--border);border-radius:var(--radius);background:var(--surface);}
table{width:100%;border-collapse:collapse;font-size:13px;}
th,td{padding:13px 15px;text-align:left;border-bottom:1px solid var(--border-soft);vertical-align:middle;}
th{font-size:10.5px;text-transform:uppercase;letter-spacing:.04em;color:var(--text-3);background:var(--bg-2);font-weight:800;}
tbody tr:hover{background:var(--bg-2);}
tbody tr{cursor:pointer;}
.row-src{display:flex;align-items:center;gap:9px;}
.row-avatar{width:26px;height:26px;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:11px;flex:none;}
.tag{font-size:10.8px;font-weight:800;padding:4px 9px;border-radius:7px;display:inline-block;}
.tag-danger{background:rgba(237,73,86,.12);color:var(--danger);}
.tag-success{background:rgba(46,204,113,.12);color:#1a9c53;}
.tag-warning{background:rgba(245,166,35,.14);color:#b06b05;}
.tag-gray{background:var(--bg-2);color:var(--text-3);}
.row-icon{width:30px;height:30px;border-radius:9px;border:1px solid var(--border);display:inline-flex;align-items:center;justify-content:center;color:var(--text-2);}
.pagination{display:flex;justify-content:center;align-items:center;gap:16px;margin-top:26px;}
.pagination span{font-size:12.5px;color:var(--text-2);font-weight:700;}
.empty-state{text-align:center;padding:56px 22px;border:1.5px dashed var(--border);border-radius:var(--radius);color:var(--text-2);background:var(--surface);}
.empty-state i{font-size:32px;color:var(--accent);margin-bottom:12px;display:block;}
.skeleton{background:linear-gradient(90deg,var(--bg-2) 25%,var(--border) 37%,var(--bg-2) 63%);background-size:400% 100%;animation:sk 1.4s ease infinite;border-radius:var(--radius);}
@@keyframes sk{0%{background-position:100% 50%}100%{background-position:0 50%}}

/* ---------- PROFILE HEADER (tadqiqot/muallif) ---------- */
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
.bottom-nav button{background:none;border:none;font-size:23px;color:var(--text-2);padding:7px 12px;border-radius:10px;}
.bottom-nav button.active{color:var(--text);}
@@media(max-width:980px){
 .sidebar{display:none;}
 .topbar-mobile{display:flex;}
 .bottom-nav{display:block;}
 .progress-bar{display:none;}
 body{padding-bottom:56px;}
}

/* ---------- SHEET (mobile "more") ---------- */
.sheet-overlay{position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1190;display:none;}
.sheet-overlay.open{display:block;}
.sheet{
 position:fixed;left:0;right:0;bottom:0;background:var(--surface);border-radius:18px 18px 0 0;
 z-index:1200;padding:10px 10px calc(20px + env(safe-area-inset-bottom));transform:translateY(100%);
 transition:transform .3s cubic-bezier(.2,.8,.2,1);max-height:75vh;overflow-y:auto;
}
.sheet.open{transform:translateY(0);}
.sheet-handle{width:40px;height:4px;background:var(--border);border-radius:3px;margin:8px auto 14px;}
.sheet a{display:flex;align-items:center;gap:16px;padding:14px 14px;font-weight:700;font-size:15px;border-radius:12px;color:var(--text);}
.sheet a i{width:22px;color:var(--accent);font-size:19px;}
.sheet a:hover{background:var(--bg-2);}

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
 <a data-view="tahlil" onclick="switchView('tahlil');return false;"><i class="fas fa-compass"></i> Media tahlil</a>
 <a data-view="statistika" onclick="switchView('statistika');return false;"><i class="fas fa-chart-simple"></i> Statistika</a>
 <a data-view="korpus" onclick="switchView('korpus');return false;"><i class="fas fa-database"></i> Korpus</a>
 <a data-view="tadqiqot" onclick="switchView('tadqiqot');return false;"><i class="fas fa-graduation-cap"></i> Tadqiqot</a>
 <a data-view="metodologiya" onclick="switchView('metodologiya');return false;"><i class="fas fa-flask"></i> Metodologiya</a>
 <a data-view="muallif" onclick="switchView('muallif');return false;"><i class="fas fa-circle-user"></i> Muallif</a>
 </nav>
 <div class="sidebar-foot">
 <div class="toggle-row"><span style="font-weight:700;font-size:13.5px;"><i class="fas fa-moon" style="width:18px;"></i> Tungi rejim</span><div class="switch" id="themeSwitch"><div class="dot"></div></div></div>
 <small>&copy; 2026 GenderDiskurs.uz<br>Mirzo Ulug‘bek nomidagi ONU</small>
 </div>
 </aside>

 <!-- ============ MAIN ============ -->
 <main class="main-scroll" id="mainScroll">
 <!-- ============ TOPBAR (mobile, stacked above content, not a flex sibling of sidebar) ============ -->
 <div class="topbar-mobile">
 <div class="brand"><span class="brand-mark"><i class="fas fa-venus-mars"></i></span> GenderDiskurs</div>
 <div class="tb-icons">
 <button class="icon-btn" id="themeToggleMobile"><i class="fas fa-moon"></i></button>
 <button class="icon-btn" id="moreOpen"><i class="fas fa-bars"></i></button>
 </div>
 </div>
 <div class="progress-bar" id="progressBar"></div>

 <!-- ============ HOME ============ -->
 <section class="view active" id="view-home">
 <div class="stories-wrap">
 <div class="stories" id="storiesBar"></div>
 </div>
 <div class="two-col" style="padding-top:22px;">
 <div>
 <div class="pinned-card">
 <span class="tag"><i class="fas fa-thumbtack"></i> PhD dissertatsiya</span>
 <h3>Media diskursdagi gender stereotiplarning sotsiopragmatik xususiyatlari</h3>
 <p>Ijtimoiy tarmoqlardagi media statuslar va postlar tahlili asosida gender stereotiplarning lisoniy, pragmatik va sotsiopragmatik voqelanishini o‘rganuvchi jonli tahlil platformasi. Muallif: Zaripboyeva Nafosat Maratovna &middot; Ilmiy rahbar: R.R. Sayfullayeva.</p>
 <div style="display:flex;gap:10px;flex-wrap:wrap;">
 <button class="btn btn-accent" onclick="switchView('tahlil')"><i class="fas fa-compass"></i> Media tahlilni ko‘rish</button>
 <button class="btn btn-outline" onclick="switchView('tadqiqot')"><i class="fas fa-graduation-cap"></i> Tadqiqot haqida</button>
 </div>
 </div>
 <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;">
 <h4 style="font-size:14px;font-weight:800;">So‘nggi tahlillar</h4>
 <span class="link-mini" style="color:var(--accent);font-weight:700;font-size:12.5px;cursor:pointer;" onclick="switchView('tahlil')">Barchasi &rarr;</span>
 </div>
 <div id="homeFeed"></div>
 </div>
 <div class="rail">
 <div class="rail-card">
 <h4><i class="fas fa-tower-broadcast"></i> Jonli holat</h4>
 <div class="rail-stat-row"><span>Tahlil qilingan matn</span><b id="railTotal">0</b></div>
 <div class="rail-stat-row"><span>Stereotip aniqlandi</span><b id="railStereo">0</b></div>
 <div class="rail-stat-row"><span>Hudud qamrovi</span><b id="railRegions">0</b></div>
 <div class="rail-stat-row"><span>O‘rtacha aniqlik</span><b id="railConf">0%</b></div>
 </div>
 <div class="rail-card">
 <h4><i class="fas fa-list"></i> Tezkor havolalar</h4>
 <div class="rail-quick">
 <a onclick="switchView('metodologiya')"><i class="fas fa-flask"></i> Metodologiya</a>
 <a onclick="switchView('statistika')"><i class="fas fa-chart-simple"></i> Statistika dashboard</a>
 <a onclick="switchView('korpus')"><i class="fas fa-database"></i> To‘liq korpus</a>
 <a onclick="switchView('muallif')"><i class="fas fa-circle-user"></i> Muallif va iqtibos</a>
 </div>
 </div>
 <div class="rail-card">
 <h4><i class="fas fa-landmark"></i> Muassasa</h4>
 <p style="font-size:12.8px;color:var(--text-2);line-height:1.7;margin:0;">Mirzo Ulug‘bek nomidagi O‘zbekiston Milliy universiteti, Kompyuter lingvistikasi va amaliy tilshunoslik kafedrasi. 10.00.11 — Amaliy va kompyuter lingvistikasi.</p>
 </div>
 </div>
 </div>
 </section>

 <!-- ============ MEDIA TAHLIL (full feed) ============ -->
 <section class="view" id="view-tahlil">
 <div class="page-head">
 <span class="page-eyebrow"><i class="fas fa-broadcast-tower"></i> Real vaqt</span>
 <h1>Media tahlil lentasi</h1>
 <p>Sotsiopragmatik jihatdan tahlil qilingan media statuslar va postlar — video hamda rasmlari bilan birga.</p>
 </div>
 <div class="feed-col">
 <div class="toolbar">
 <input type="text" id="feedSearch" class="input" placeholder="Matn bo‘yicha qidirish...">
 <select id="feedSource" class="select"><option value="">Barcha manbalar</option></select>
 <select id="feedSentiment" class="select">
 <option value="">Barcha sentimentlar</option><option value="Ijobiy">Ijobiy</option><option value="Neytral">Neytral</option><option value="Salbiy">Salbiy</option>
 </select>
 <button class="btn btn-outline btn-sm" id="feedRefresh"><i class="fas fa-rotate"></i></button>
 </div>
 <div id="feedGrid"></div>
 <div class="pagination" id="feedPagination"></div>
 </div>
 </section>

 <!-- ============ STATISTIKA ============ -->
 <section class="view" id="view-statistika">
 <div class="page-head">
 <span class="page-eyebrow"><i class="fas fa-chart-line"></i> Dashboard</span>
 <h1>Korpus statistikasi</h1>
 <p>Tahlil qilingan barcha media matnlar bo‘yicha umumlashgan ko‘rsatkichlar.</p>
 </div>
 <div class="wide">
 <div class="grid grid-4" style="margin-bottom:18px;">
 <div class="stat-card"><div><div class="lbl">Jami diskurslar</div><div class="val" id="statTotal">0</div></div><div class="stat-ic" style="background:rgba(0,149,246,.12);color:var(--accent);"><i class="fas fa-layer-group"></i></div></div>
 <div class="stat-card"><div><div class="lbl">Stereotiplar</div><div class="val" id="statStereo">0</div></div><div class="stat-ic" style="background:rgba(237,73,86,.12);color:var(--danger);"><i class="fas fa-venus-mars"></i></div></div>
 <div class="stat-card"><div><div class="lbl">Ijobiy / Salbiy</div><div class="val" id="statPosNeg" style="font-size:18px;">0 / 0</div></div><div class="stat-ic" style="background:rgba(46,204,113,.12);color:var(--success);"><i class="fas fa-scale-balanced"></i></div></div>
 <div class="stat-card"><div><div class="lbl">O‘rtacha aniqlik</div><div class="val" id="statConf">0%</div></div><div class="stat-ic" style="background:rgba(245,166,35,.14);color:var(--warning);"><i class="fas fa-bullseye"></i></div></div>
 </div>
 <div class="grid grid-2" style="margin-bottom:16px;">
 <div class="chart-panel"><h4><i class="fas fa-wave-square" style="color:var(--accent);"></i> Dinamik tahlil</h4><div class="chart-box"><canvas id="lineChart"></canvas></div></div>
 <div class="chart-panel"><h4><i class="fas fa-chart-pie" style="color:var(--danger);"></i> Sentiment taqsimoti</h4><div class="chart-box"><canvas id="doughnutChart"></canvas></div></div>
 </div>
 <div class="grid grid-2" style="margin-bottom:16px;">
 <div class="chart-panel"><h4><i class="fas fa-venus-mars" style="color:var(--info);"></i> Gender fokusi</h4><div class="chart-box"><canvas id="genderChart"></canvas></div></div>
 <div class="chart-panel"><h4><i class="fas fa-map-location-dot" style="color:var(--success);"></i> Hududiy taqsimot</h4><div class="chart-box"><canvas id="regionChart"></canvas></div></div>
 </div>
 <div class="chart-panel" style="margin-bottom:16px;">
 <h4><i class="fas fa-cloud" style="color:var(--warning);"></i> Kalit so‘zlar buluti</h4>
 <div class="chart-box tall"><canvas id="wordCloudCanvas" style="width:100%;height:100%;"></canvas></div>
 </div>
 </div>
 </section>

 <!-- ============ KORPUS ============ -->
 <section class="view" id="view-korpus">
 <div class="page-head">
 <span class="page-eyebrow"><i class="fas fa-database"></i> To‘liq korpus</span>
 <h1>Media korpus jadvali</h1>
 <p>Barcha tahlil qilingan yozuvlarni qidiring, filtrlang va ilmiy foydalanish uchun eksport qiling.</p>
 </div>
 <div class="wide">
 <div class="toolbar">
 <input type="text" id="corpusSearch" class="input" placeholder="Matn bo‘yicha qidirish...">
 <select id="corpusSource" class="select"><option value="">Barcha manbalar</option></select>
 <select id="corpusSentiment" class="select">
 <option value="">Barcha sentimentlar</option><option value="Ijobiy">Ijobiy</option><option value="Neytral">Neytral</option><option value="Salbiy">Salbiy</option>
 </select>
 <button class="btn btn-outline btn-sm" id="exportCsv"><i class="fas fa-file-csv"></i> CSV</button>
 <button class="btn btn-outline btn-sm" id="exportXlsx"><i class="fas fa-file-excel"></i> Excel</button>
 <button class="btn btn-outline btn-sm" id="exportPdf"><i class="fas fa-file-pdf"></i> PDF</button>
 </div>
 <div class="table-wrap">
 <table>
 <thead><tr><th>Sana / Manba</th><th>Matn</th><th>Stereotip</th><th>Sentiment</th><th>Hudud</th><th></th></tr></thead>
 <tbody id="corpusTbody"><tr><td colspan="6" style="text-align:center;padding:28px;color:var(--text-3);">Yuklanmoqda...</td></tr></tbody>
 </table>
 </div>
 <div class="pagination" id="corpusPagination"></div>
 </div>
 </section>

 <!-- ============ TADQIQOT ============ -->
 <section class="view" id="view-tadqiqot">
 <div class="profile-header">
 <div class="profile-avatar-lg" style="background:var(--ig-grad);">PhD</div>
 <div class="profile-info">
 <h1>Media diskursdagi gender stereotiplarning sotsiopragmatik xususiyatlari</h1>
 <div class="role">media statuslar va media postlar tahlilida</div>
 <div class="profile-stats">
 <div><b>3</b><span>Bob</span></div>
 <div><b>124</b><span>Sahifa</span></div>
 <div><b>5</b><span>Vazifa</span></div>
 <div><b>10.00.11</b><span>Ixtisoslik</span></div>
 </div>
 <div class="profile-chips">
 <span><i class="fas fa-landmark"></i> Mirzo Ulug‘bek nomidagi ONU</span>
 <span><i class="fas fa-calendar"></i> Toshkent — 2026</span>
 </div>
 </div>
 </div>
 <div class="wide">
 <p style="color:var(--text-2);font-size:14px;line-height:1.85;max-width:760px;">Jahon tilshunosligida media diskurs murakkab kommunikativ hodisa sifatida talqin etilib, unda gender stereotiplarning shakllanishi va tarqalishi til, madaniyat hamda ijtimoiy munosabatlar kesishuvida tadqiq etilmoqda. O‘zbek tilshunosligida media matnlar asosida gender stereotiplarning sotsiopragmatik xususiyatlari shu kungacha maxsus o‘rganilmagan — mazkur tadqiqot ushbu bo‘shliqni to‘ldirishga qaratilgan.</p>

 <div class="grid grid-4" style="margin:22px 0 30px;">
 <div class="card"><div class="card-ic" style="background:rgba(0,149,246,.12);color:var(--accent);"><i class="fas fa-bullseye"></i></div><h4>Maqsad</h4><p>Media diskursdagi gender stereotiplarning sotsiopragmatik xususiyatlarini media statuslar va media postlar misolida ochib berish.</p></div>
 <div class="card"><div class="card-ic" style="background:rgba(237,73,86,.12);color:var(--danger);"><i class="fas fa-shapes"></i></div><h4>Obyekt</h4><p>Ijtimoiy tarmoqlarda e’lon qilingan status hamda postlar ko‘rinishidagi media matnlar.</p></div>
 <div class="card"><div class="card-ic" style="background:rgba(0,149,246,.12);color:var(--info);"><i class="fas fa-layer-group"></i></div><h4>Predmet</h4><p>Gender stereotiplar hamda ularda pragmatik va sotsiopragmatik xususiyatlarning mazmuni, shakli, vositalari.</p></div>
 <div class="card"><div class="card-ic" style="background:rgba(46,204,113,.12);color:var(--success);"><i class="fas fa-diagram-project"></i></div><h4>Metodlar</h4><p>Zidlash, tasniflash, diskursiv, kontekstual, struktural hamda qiyoslash va chog‘ishtirish metodlari.</p></div>
 </div>

 <div class="grid grid-2" style="align-items:start;margin-bottom:36px;">
 <div>
 <h4 style="font-size:15.5px;margin-bottom:13px;"><i class="fas fa-list-check" style="color:var(--accent);margin-right:7px;"></i>Tadqiqot vazifalari</h4>
 <ul class="tasklist">
 <li><b>01</b>media diskurs va gender stereotiplarning nazariy asoslarini ilmiy adabiyotlar asosida o‘rganish;</li>
 <li><b>02</b>ijtimoiy media postlaridagi statuslar asosida gender stereotiplarning lisoniy, pragmatik va sotsiopragmatik xususiyatlarini ochib berish;</li>
 <li><b>03</b>gender stereotiplarning media matnlarida ifodalanishidagi ijtimoiy-madaniy farqlarini taqqoslash asosida ularning nutq aktlari tizimidagi o‘rnini belgilash;</li>
 <li><b>04</b>ijtimoiy, milliy hamda diniy qadriyatlar ta’sirida shakllangan gender stereotiplarni aniqlash va tasniflash;</li>
 <li><b>05</b>zamonaviy sotsial tendensiyalarning media matnlarida uchraydigan gender stereotiplarga ta’sirini aniqlash.</li>
 </ul>
 </div>
 <div>
 <h4 style="font-size:15.5px;margin-bottom:13px;"><i class="fas fa-star" style="color:var(--accent);margin-right:7px;"></i>Ilmiy yangilik</h4>
 <ul class="checklist">
 <li><i class="fas fa-check-circle"></i>Ijtimoiy tarmoqlar statuslari va postlari tahlili asosida gender stereotiplarning lisoniy va sotsiopragmatik xususiyatlari ilk bor monografik planda yoritildi.</li>
 <li><i class="fas fa-check-circle"></i>Gender stereotiplar nafaqat verbal, balki noverbal vositalar (animatsion, karikatsion tasvirlar) orqali ham ifodalanishi asoslandi.</li>
 <li><i class="fas fa-check-circle"></i>G‘arb va o‘zbek media diskursida gender stereotiplarning til orqali ifodalanish xususiyatlari qiyosiy aniqlandi.</li>
 <li><i class="fas fa-check-circle"></i>Zamonaviy tendensiyalarning an’anaviy gender stereotiplar mazmunini o‘zgartirayotgani isbotlandi.</li>
 </ul>
 </div>
 </div>

 <h4 style="font-size:15.5px;margin-bottom:16px;"><i class="fas fa-sitemap" style="color:var(--accent);margin-right:7px;"></i>Dissertatsiya tuzilishi</h4>
 <div class="timeline" style="max-width:760px;margin-bottom:20px;">
 <div class="tl-item"><span class="pages">3-bet</span><h4>Kirish</h4><p>Mavzuning dolzarbligi, maqsad va vazifalar, obyekt va predmet, ilmiy yangilik hamda amaliy ahamiyat asoslanadi.</p></div>
 <div class="tl-item">
 <span class="pages">10–53-betlar</span><h4>I bob. Media diskursda gender stereotiplarning lingvistik va sotsial xoslanishi</h4>
 <ul><li>1.1. Media diskursning zamonaviy tadqiqotlar kontekstidagi nazariy asoslari</li><li>1.2. Media matnning lingvistik tabiati va uning media diskurs bilan uzviyligi</li><li>1.3. Stereotip, gender stereotip hamda ularning ijtimoiy, lisoniy xususiyatlari</li></ul>
 </div>
 <div class="tl-item">
 <span class="pages">54–92-betlar</span><h4>II bob. Ijtimoiy media statuslaridagi gender stereotiplarning pragmatik va sotsiopragmatik tahlili</h4>
 <ul><li>2.1. Status matnlaridagi gender stereotiplarning nutq aktlari tizimida voqelanishi</li><li>2.2. Status matnlaridagi gender stereotiplarning ijtimoiy xoslanishi</li></ul>
 </div>
 <div class="tl-item">
 <span class="pages">93–123-betlar</span><h4>III bob. Ijtimoiy media postlarida gender stereotiplar strukturasining shakllanish tendensiyalari</h4>
 <ul><li>3.1. Ijtimoiy tarmoqlardagi postlarda gender stereotiplarning mavqeyi va funksional shakllanishi</li><li>3.2. Ijtimoiy media postlarida zamonaviy tamoyillar hamda ularning gender stereotiplarga ta’siri</li></ul>
 </div>
 <div class="tl-item"><span class="pages">124-bet</span><h4>Umumiy xulosalar va foydalanilgan adabiyotlar</h4></div>
 </div>
 </div>
 </section>

 <!-- ============ METODOLOGIYA ============ -->
 <section class="view" id="view-metodologiya">
 <div class="page-head">
 <span class="page-eyebrow"><i class="fas fa-flask"></i> Tahlil dvigateli</span>
 <h1>Metodologiya</h1>
 <p>Platforma jonli media oqimini yig‘ib, har bir matnni to‘rt bosqichda tahlil qiladi.</p>
 </div>
 <div class="wide">
 <div class="highlights">
 <div class="hl"><div class="ring"><i class="fas fa-satellite-dish"></i></div><span>Yig‘ish</span></div>
 <div class="hl"><div class="ring"><i class="fas fa-spell-check"></i></div><span>Lingvistik ajratish</span></div>
 <div class="hl"><div class="ring"><i class="fas fa-brain"></i></div><span>Sotsiopragmatik tahlil</span></div>
 <div class="hl"><div class="ring"><i class="fas fa-chart-pie"></i></div><span>Vizuallashtirish</span></div>
 </div>
 <div class="grid grid-2" style="margin-bottom:22px;">
 <div class="card"><h4><i class="fas fa-satellite-dish" style="color:var(--accent);margin-right:7px;"></i>Yig‘ish</h4><p>Telegram, Instagram, Facebook va yetakchi OAV saytlaridan (Daryo.uz, Kun.uz, Gazeta.uz, Qalampir.uz) media matnlar avtomatik yig‘iladi.</p></div>
 <div class="card"><h4><i class="fas fa-spell-check" style="color:var(--danger);margin-right:7px;"></i>Lingvistik ajratish</h4><p>Matn kirill/lotin transliteratsiyasi, tozalash va tokenizatsiyadan o‘tkaziladi; eksplitsit va implitsit til vositalari ajratiladi.</p></div>
 <div class="card"><h4><i class="fas fa-brain" style="color:var(--info);margin-right:7px;"></i>Sotsiopragmatik tahlil</h4><p>Nutq aktlari, stereotip turi, sentiment, gender fokusi va hududiy xoslanish aniqlanadi.</p></div>
 <div class="card"><h4><i class="fas fa-chart-pie" style="color:var(--success);margin-right:7px;"></i>Vizuallashtirish</h4><p>Natijalar korpusga saqlanadi va statistik dashboard, so‘zlar buluti hamda hududiy jadvallarda aks ettiriladi.</p></div>
 </div>
 <div class="grid grid-2">
 <div class="card">
 <h4 style="margin-bottom:12px;"><i class="fas fa-tags" style="color:var(--accent);margin-right:7px;"></i>Tahlil mezonlari</h4>
 <div class="taxo"><span>Stereotip turi</span><span>Sentiment</span><span>Pragmatik akt</span><span>Eksplitsit vositalar</span><span>Implitsit vositalar</span><span>Gender fokusi</span><span>Hududiy tarqalish</span><span>Aniqlik darajasi</span></div>
 </div>
 <div class="card">
 <h4 style="margin-bottom:12px;"><i class="fas fa-comments" style="color:var(--danger);margin-right:7px;"></i>Nutq aktlari (Searle bo‘yicha)</h4>
 <div class="taxo"><span><i class="fas fa-gavel"></i> Direktiv — buyruq</span><span><i class="fas fa-face-frown"></i> Ekspressiv — hissiyot</span><span><i class="fas fa-handshake"></i> Komissiv — qo‘llab-quvvatlash</span><span><i class="fas fa-comment-dots"></i> Assertiv — fikr</span></div>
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
 <div class="cite-box" style="max-width:680px;">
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
 <button data-view="home" onclick="switchView('home')"><i class="fas fa-house"></i></button>
 <button data-view="tahlil" onclick="switchView('tahlil')"><i class="fas fa-compass"></i></button>
 <button data-view="statistika" onclick="switchView('statistika')"><i class="fas fa-chart-simple"></i></button>
 <button data-view="korpus" onclick="switchView('korpus')"><i class="fas fa-database"></i></button>
 <button data-view="muallif" onclick="switchView('muallif')"><i class="fas fa-circle-user"></i></button>
 </div>
</nav>

<div class="sheet-overlay" id="sheetOverlay"></div>
<div class="sheet" id="moreSheet">
 <div class="sheet-handle"></div>
 <a onclick="switchView('home')"><i class="fas fa-house"></i> Bosh sahifa</a>
 <a onclick="switchView('tahlil')"><i class="fas fa-compass"></i> Media tahlil</a>
 <a onclick="switchView('statistika')"><i class="fas fa-chart-simple"></i> Statistika</a>
 <a onclick="switchView('korpus')"><i class="fas fa-database"></i> Korpus</a>
 <a onclick="switchView('tadqiqot')"><i class="fas fa-graduation-cap"></i> Tadqiqot haqida</a>
 <a onclick="switchView('metodologiya')"><i class="fas fa-flask"></i> Metodologiya</a>
 <a onclick="switchView('muallif')"><i class="fas fa-circle-user"></i> Muallif</a>
</div>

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
const state = { data: [], feedPage: 1, feedPerPage: 8, corpusPage: 1, corpusPerPage: 12, loaded: false, storyFilter: '', currentView: 'home' };
let lineChart, doughnutChart, genderChart, regionChart;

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
function initials(name){ var w=String(name||'?').trim().split(/\s+/); return ((w[0]||'?')[0]||'?').toUpperCase(); }
function sentimentTagClass(sent){
 var s = String(sent||'').toLowerCase();
 if(s.includes('ijobiy')) return 'tag tag-success';
 if(s.includes('salbiy')) return 'tag tag-danger';
 return 'tag tag-gray';
}
function showToast(msg, type){
 var c = document.getElementById('toastContainer');
 var t = document.createElement('div'); t.className='toast';
 t.innerHTML = '<i class="fas '+(type==='error'?'fa-circle-exclamation':'fa-circle-check')+'" style="color:'+(type==='error'?'var(--danger)':'var(--success)')+'"></i><span>'+escapeHtml(msg)+'</span>';
 c.appendChild(t); setTimeout(function(){ t.remove(); }, 4200);
}

/* ---------- data load ---------- */
async function loadCorpus(){
 try{
 const res = await fetch(API_URL, { headers:{ 'Accept':'application/json' } });
 if(res.ok){
 let data = await res.json();
 let items = Array.isArray(data) ? data : (data.data || []);
 state.data = items.map(normalizeRecord).filter(function(d){ return !d.pending; });
 }
 }catch(e){ /* backend hali ulanmagan bo'lishi mumkin */ }
 state.loaded = true;
 populateFilters();
 renderStories();
 renderRailStats();
 renderHomeFeed();
 renderFeed();
 renderCorpusTable();
}
function populateFilters(){
 var sources = Array.from(new Set(state.data.map(function(d){ return d.source; }))).sort();
 ['feedSource','corpusSource'].forEach(function(id){
 var sel = document.getElementById(id); var cur = sel.value;
 sel.innerHTML = '<option value="">Barcha manbalar</option>' + sources.map(function(s){ return '<option value="'+escapeHtml(s)+'">'+escapeHtml(s)+'</option>'; }).join('');
 sel.value = cur;
 });
}
function renderRailStats(){
 var total = state.data.length;
 var ste = state.data.filter(function(d){ return d.stereotype.toLowerCase()!=="yo'q"; }).length;
 var regions = new Set(state.data.map(function(d){ return d.region; })).size;
 var conf = total ? Math.round(state.data.reduce(function(s,d){ return s+d.confidence; },0)/total) : 0;
 document.getElementById('railTotal').textContent = total;
 document.getElementById('railStereo').textContent = ste;
 document.getElementById('railRegions').textContent = regions;
 document.getElementById('railConf').textContent = conf+'%';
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
 renderStories();
 var meta = SOURCES.find(function(s){ return s.key===key; });
 document.getElementById('feedSource').value = '';
 switchView('tahlil');
 state.feedPage = 1;
 renderFeed();
}

/* ---------- post card renderer (shared) ---------- */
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
 + '<span class="act-conf">'+p.confidence+'% aniqlik</span>'
 + '</div>'
 + '<div class="post-caption"><b>'+escapeHtml(p.source)+'</b>'+caption+'</div>'
 + '<div class="post-tags">'+escapeHtml(tags)+'</div>'
 + '<div class="post-time">'+escapeHtml(p.created_at)+'</div>'
 + '</article>';
}

/* ---------- home feed (preview) ---------- */
function renderHomeFeed(){
 var box = document.getElementById('homeFeed');
 if(!state.data.length){
 box.innerHTML = '<div class="empty-state"><i class="fas fa-satellite-dish"></i><h4 style="margin:0 0 6px;">Hozircha ma\'lumot yo‘q</h4><p style="margin:0;">Backend (/api/discourses) ulangach, tahlil qilingan matnlar shu yerda jonli chiqadi.</p></div>';
 return;
 }
 box.innerHTML = state.data.slice(0,4).map(postCardHtml).join('');
}

/* ---------- full feed ---------- */
function filteredFeed(){
 var q = (document.getElementById('feedSearch').value||'').toLowerCase();
 var src = document.getElementById('feedSource').value;
 var sent = document.getElementById('feedSentiment').value;
 return state.data.filter(function(d){
 if(q && plainText(d.text).toLowerCase().indexOf(q)===-1) return false;
 if(src && d.source!==src) return false;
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
 grid.innerHTML = '<div class="empty-state"><i class="fas fa-satellite-dish"></i><h4 style="margin:0 0 6px;">Hozircha ma\'lumot yo‘q</h4><p style="margin:0;">Backend (/api/discourses) ulangach, tahlil qilingan matnlar shu yerda jonli chiqadi.</p></div>';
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
['feedSearch','feedSource','feedSentiment'].forEach(function(id){
 document.getElementById(id).addEventListener('input', function(){ state.feedPage=1; renderFeed(); });
});
document.getElementById('feedRefresh').addEventListener('click', function(){
 this.querySelector('i').classList.add('fa-spin'); var btn=this;
 loadCorpus().then(function(){ btn.querySelector('i').classList.remove('fa-spin'); showToast('Ma\'lumotlar yangilandi','success'); });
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

/* ---------- stats & charts (lazy: only when statistika view active) ---------- */
function renderStats(){
 var total = state.data.length;
 var ste = state.data.filter(function(d){ return d.stereotype.toLowerCase()!=="yo'q"; }).length;
 var pos = state.data.filter(function(d){ return d.sentiment.toLowerCase().includes('ijobiy'); }).length;
 var neg = state.data.filter(function(d){ return d.sentiment.toLowerCase().includes('salbiy'); }).length;
 var neu = Math.max(0, total-pos-neg);
 var conf = total ? Math.round(state.data.reduce(function(s,d){ return s+d.confidence; },0)/total) : 0;

 document.getElementById('statTotal').textContent = total;
 document.getElementById('statStereo').textContent = ste;
 document.getElementById('statPosNeg').textContent = pos+' / '+neg;
 document.getElementById('statConf').textContent = conf+'%';

 if(typeof Chart==='undefined'){ renderWordCloudOnly(); return; }

 var isDark = document.documentElement.getAttribute('data-theme')==='dark';
 Chart.defaults.color = isDark ? '#a8a8a8' : '#737373';
 Chart.defaults.borderColor = isDark ? '#262626' : '#efefef';

 if(lineChart) lineChart.destroy();
 lineChart = new Chart(document.getElementById('lineChart').getContext('2d'), {
 type:'line',
 data:{ labels:['3 kun oldin','2 kun oldin','Kecha','Bugun'], datasets:[{ label:'Tahlillar', data:[0, Math.max(0,total-2), Math.max(0,total-1), total], borderColor:'#0095f6', backgroundColor:'rgba(0,149,246,.12)', fill:true, tension:.35 }] },
 options:{ responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}} }
 });
 if(doughnutChart) doughnutChart.destroy();
 doughnutChart = new Chart(document.getElementById('doughnutChart').getContext('2d'), {
 type:'doughnut',
 data:{ labels:['Ijobiy','Neytral','Salbiy'], datasets:[{ data:[pos||0, neu||1, neg||0], backgroundColor:['#2ecc71','#f5a623','#ed4956'], borderWidth:0 }] },
 options:{ responsive:true, maintainAspectRatio:false }
 });
 if(genderChart) genderChart.destroy();
 var gData = ['Erkak','Ayol','Ikkalasi'].map(function(g){ return state.data.filter(function(d){ return d.gender_focus===g; }).length; });
 genderChart = new Chart(document.getElementById('genderChart').getContext('2d'), {
 type:'pie',
 data:{ labels:['Erkak','Ayol','Ikkalasi'], datasets:[{ data:gData.some(function(v){return v>0;})?gData:[1,1,1], backgroundColor:['#0095f6','#ed4956','#8b5cf6'], borderWidth:0 }] },
 options:{ responsive:true, maintainAspectRatio:false }
 });
 if(regionChart) regionChart.destroy();
 var regCount = {};
 state.data.forEach(function(d){ regCount[d.region] = (regCount[d.region]||0)+1; });
 regionChart = new Chart(document.getElementById('regionChart').getContext('2d'), {
 type:'bar',
 data:{ labels:Object.keys(regCount), datasets:[{ label:'Postlar', data:Object.values(regCount), backgroundColor:'#0095f6', borderRadius:6 }] },
 options:{ responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}}, scales:{ y:{ beginAtZero:true } } }
 });
 renderWordCloudOnly();
}
function renderWordCloudOnly(){
 var cvs = document.getElementById('wordCloudCanvas');
 if(!cvs || typeof WordCloud!=='function') return;
 var freq = {};
 state.data.forEach(function(d){
 plainText(d.text).toLowerCase().replace(/[^\p{L}\s'’]/gu,' ').split(/\s+/).forEach(function(w){ if(w.length>3) freq[w]=(freq[w]||0)+1; });
 });
 var words = Object.entries(freq).sort(function(a,b){ return b[1]-a[1]; }).slice(0,40);
 if(words.length){
 cvs.width = cvs.offsetWidth; cvs.height = cvs.offsetHeight;
 WordCloud(cvs, { list:words, weightFactor:10, color:function(){ return ['#0095f6','#ed4956','#2ecc71','#f5a623','#8b5cf6'][Math.floor(Math.random()*5)]; }, backgroundColor:'transparent', fontFamily:'Inter' });
 }
}

/* ---------- corpus table ---------- */
function filteredCorpus(){
 var q = (document.getElementById('corpusSearch').value||'').toLowerCase();
 var src = document.getElementById('corpusSource').value;
 var sent = document.getElementById('corpusSentiment').value;
 return state.data.filter(function(d){
 if(q && plainText(d.text).toLowerCase().indexOf(q)===-1) return false;
 if(src && d.source!==src) return false;
 if(sent && d.sentiment!==sent) return false;
 return true;
 });
}
function renderCorpusTable(){
 var tbody = document.getElementById('corpusTbody');
 var pag = document.getElementById('corpusPagination');
 var items = filteredCorpus();
 if(!state.data.length){ tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:32px;color:var(--text-3);">Hozircha ma\'lumot yo‘q. Backend ulangach korpus shu yerda ko‘rinadi.</td></tr>'; pag.innerHTML=''; return; }
 if(!items.length){ tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:32px;color:var(--text-3);">Hech qanday mos yozuv topilmadi.</td></tr>'; pag.innerHTML=''; return; }
 var totalPages = Math.ceil(items.length/state.corpusPerPage);
 if(state.corpusPage>totalPages) state.corpusPage = totalPages;
 if(state.corpusPage<1) state.corpusPage = 1;
 var start = (state.corpusPage-1)*state.corpusPerPage;
 tbody.innerHTML = items.slice(start, start+state.corpusPerPage).map(function(item){
 var clean = plainText(item.text); var short = clean.length>55 ? clean.substring(0,55)+'…' : clean;
 var isStereo = item.stereotype.toLowerCase()!=="yo'q";
 var sm = sourceMeta(item.source);
 return '<tr onclick="openDetail(\''+item.id+'\')">'
 + '<td><div class="row-src"><span class="row-avatar" style="'+sm.style+'"><i class="'+sm.icon+'"></i></span><div><div style="font-size:10.5px;color:var(--text-3);">'+escapeHtml(item.created_at)+'</div><strong>'+escapeHtml(item.source)+'</strong></div></div></td>'
 + '<td>'+escapeHtml(short)+'</td>'
 + '<td><span class="'+(isStereo?'tag tag-danger':'tag tag-success')+'">'+escapeHtml(item.stereotype)+'</span></td>'
 + '<td><span class="'+sentimentTagClass(item.sentiment)+'">'+escapeHtml(item.sentiment)+'</span></td>'
 + '<td><strong style="color:var(--accent);">'+escapeHtml(item.region)+'</strong></td>'
 + '<td><span class="row-icon"><i class="fas fa-eye"></i></span></td></tr>';
 }).join('');
 pag.innerHTML = totalPages>1 ? (
 '<button class="btn btn-outline btn-sm" onclick="changeCorpusPage(-1)" '+(state.corpusPage===1?'disabled':'')+'><i class="fas fa-chevron-left"></i></button>'
 + '<span>'+state.corpusPage+' / '+totalPages+' ('+items.length+' ta)</span>'
 + '<button class="btn btn-outline btn-sm" onclick="changeCorpusPage(1)" '+(state.corpusPage===totalPages?'disabled':'')+'><i class="fas fa-chevron-right"></i></button>'
 ) : '<span style="font-size:12px;color:var(--text-3);">Jami: '+items.length+' ta yozuv</span>';
}
function changeCorpusPage(dir){ state.corpusPage += dir; renderCorpusTable(); }
['corpusSearch','corpusSource','corpusSentiment'].forEach(function(id){
 document.getElementById(id).addEventListener('input', function(){ state.corpusPage=1; renderCorpusTable(); });
});

/* ---------- export ---------- */
function csvCell(v){ return '"'+String(v==null?'':v).replace(/"/g,'""')+'"'; }
document.getElementById('exportCsv').addEventListener('click', function(){
 if(!state.data.length) return showToast('Eksport uchun ma\'lumot yo‘q','error');
 var csv = '﻿Sana,Manba,Matn,Stereotip,Sentiment,Hudud\n' + state.data.map(function(i){ return [i.created_at,i.source,plainText(i.text),i.stereotype,i.sentiment,i.region].map(csvCell).join(','); }).join('\n');
 var a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([csv],{type:'text/csv;charset=utf-8'})); a.download='gender_korpus.csv'; a.click();
});
document.getElementById('exportXlsx').addEventListener('click', function(){
 if(!state.data.length || typeof XLSX==='undefined') return showToast('Eksport uchun ma\'lumot yo‘q','error');
 var ws = XLSX.utils.json_to_sheet(state.data.map(function(i){ return {Sana:i.created_at,Manba:i.source,Matn:plainText(i.text),Stereotip:i.stereotype,Sentiment:i.sentiment,Hudud:i.region}; }));
 var wb = XLSX.utils.book_new(); XLSX.utils.book_append_sheet(wb, ws, 'Media Korpus'); XLSX.writeFile(wb, 'gender_korpus.xlsx');
});
document.getElementById('exportPdf').addEventListener('click', function(){
 if(!state.data.length || typeof window.jspdf==='undefined') return showToast('Eksport uchun ma\'lumot yo‘q','error');
 var doc = new window.jspdf.jsPDF();
 doc.text('GenderDiskurs.uz — Media Korpus Hisoboti', 14, 15);
 doc.autoTable({ startY:20, head:[['Sana','Manba','Stereotip','Sentiment','Hudud']], body: state.data.map(function(i){ return [i.created_at,i.source,i.stereotype,i.sentiment,i.region]; }) });
 doc.save('gender_hisobot.pdf');
});

/* ---------- citation copy ---------- */
document.getElementById('copyCite').addEventListener('click', function(){
 var text = "Zaripboyeva, N. M. (2026). Media diskursdagi gender stereotiplarning sotsiopragmatik xususiyatlari (media statuslar va media postlar tahlilida) [Falsafa doktori (PhD) dissertatsiyasi, 10.00.11]. Mirzo Ulug'bek nomidagi O'zbekiston Milliy universiteti.";
 if(navigator.clipboard){ navigator.clipboard.writeText(text).then(function(){ showToast('Iqtibos nusxalandi','success'); }); }
});

/* ---------- theme toggle ---------- */
function applyTheme(mode){
 document.documentElement.setAttribute('data-theme', mode);
 try{ localStorage.setItem('gd_theme', mode); }catch(e){}
 if(state.loaded && state.currentView==='statistika') renderStats();
}
(function initTheme(){
 var saved; try{ saved = localStorage.getItem('gd_theme'); }catch(e){}
 var mode = saved || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark':'light');
 applyTheme(mode);
})();
document.getElementById('themeSwitch').addEventListener('click', function(){ applyTheme(document.documentElement.getAttribute('data-theme')==='dark' ? 'light':'dark'); });
document.getElementById('themeToggleMobile').addEventListener('click', function(){ applyTheme(document.documentElement.getAttribute('data-theme')==='dark' ? 'light':'dark'); });

/* ---------- view switching (instant "page" navigation, like separate blade pages) ---------- */
const VIEWS = ['home','tahlil','statistika','korpus','tadqiqot','metodologiya','muallif'];
function switchView(id){
 if(VIEWS.indexOf(id)===-1) id='home';
 state.currentView = id;
 var bar = document.getElementById('progressBar');
 bar.style.width='0%'; bar.classList.add('show');
 requestAnimationFrame(function(){ bar.style.width='70%'; });

 document.querySelectorAll('.view').forEach(function(v){ v.classList.remove('active'); });
 document.getElementById('view-'+id).classList.add('active');

 document.querySelectorAll('#sidebarNav a').forEach(function(a){ a.classList.toggle('active', a.dataset.view===id); });
 document.querySelectorAll('#bottomNav button').forEach(function(b){ b.classList.toggle('active', b.dataset.view===id); });

 document.getElementById('mainScroll').scrollTo({top:0, behavior:'auto'});
 history.replaceState(null, '', '#'+id);
 closeSheet();

 if(id==='statistika') renderStats();
 if(id==='korpus') renderCorpusTable();
 if(id==='tahlil') renderFeed();
 if(id==='home') renderHomeFeed();

 setTimeout(function(){ bar.style.width='100%'; setTimeout(function(){ bar.classList.remove('show'); bar.style.width='0%'; }, 250); }, 120);
}

/* ---------- mobile sheet ---------- */
var sheet = document.getElementById('moreSheet');
var sheetOverlay = document.getElementById('sheetOverlay');
function openSheet(){ sheet.classList.add('open'); sheetOverlay.classList.add('open'); }
function closeSheet(){ sheet.classList.remove('open'); sheetOverlay.classList.remove('open'); }
document.getElementById('moreOpen').addEventListener('click', openSheet);
sheetOverlay.addEventListener('click', closeSheet);
sheet.querySelectorAll('a').forEach(function(a){ a.addEventListener('click', closeSheet); });

/* ---------- boot ---------- */
(function boot(){
 var initial = (location.hash||'').replace('#','');
 if(VIEWS.indexOf(initial)===-1) initial='home';
 switchView(initial);
 loadCorpus();
})();
window.addEventListener('resize', function(){ if(state.loaded && state.currentView==='statistika') renderStats(); });
</script>
</body>
</html>
