<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GenderDiskurs.uz — Media diskursdagi gender stereotiplari tadqiqot platformasi</title>
<meta name="description" content="Media diskursdagi gender stereotiplarning sotsiopragmatik xususiyatlari — PhD dissertatsiyasi asosidagi ilmiy-tahliliy platforma.">
@if(isset($csrf) ? $csrf : true)
<meta name="csrf-token" content="{{ csrf_token() ?? '' }}">
@endif
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0' stop-color='%236d28d9'/%3E%3Cstop offset='1' stop-color='%23db2777'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='64' height='64' rx='16' fill='url(%23g)'/%3E%3Ccircle cx='24' cy='27' r='13' fill='none' stroke='%23fff' stroke-width='4.4'/%3E%3Ccircle cx='38' cy='27' r='13' fill='none' stroke='%23fff' stroke-width='4.4' stroke-opacity='.72'/%3E%3Cpath d='M40 38 L49 47 L38 44 Z' fill='%23fff'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700;9..144,900&family=Inter:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/wordcloud2.js/1.2.2/wordcloud2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<style>
:root{
 --bg:#f5f4fb; --surface:#ffffff; --surface-2:#f0eef9; --surface-3:#e9e5f7; --border:#e4e0f3;
 --text:#171223; --text-2:#5f5877; --text-3:#8b84a3;
 --primary:#6d28d9; --primary-2:#4f46e5; --accent:#db2777; --accent-2:#f9d976;
 --success:#0f9d70; --danger:#e0304a; --warning:#d18a1a; --info:#0ea5c9;
 --grad-brand:linear-gradient(135deg,#6d28d9 0%,#db2777 100%);
 --grad-brand-soft:linear-gradient(135deg,rgba(109,40,217,.12),rgba(219,39,119,.12));
 --grad-mesh:radial-gradient(circle at 15% 20%,rgba(219,39,119,.35),transparent 45%),radial-gradient(circle at 85% 0%,rgba(79,70,229,.35),transparent 45%),radial-gradient(circle at 50% 100%,rgba(109,40,217,.3),transparent 55%);
 --sidebar-bg:linear-gradient(190deg,#1c1233 0%,#140c26 55%,#0d0819 100%);
 --sidebar-border:rgba(255,255,255,.08);
 --sidebar-text:rgba(255,255,255,.62);
 --sidebar-text-active:#ffffff;
 --shadow-sm:0 2px 10px rgba(30,20,60,.06);
 --shadow-md:0 16px 40px -14px rgba(43,20,90,.24);
 --shadow-lg:0 26px 60px -20px rgba(43,20,90,.35);
 --radius:18px; --radius-sm:12px;
 --ease:cubic-bezier(.22,.85,.28,1);
 color-scheme:light;
}
html[data-theme="dark"]{
 --bg:#0b0913; --surface:#151022; --surface-2:#1a1429; --surface-3:#231b38; --border:#2b2444;
 --text:#f4f2fb; --text-2:#b3aacf; --text-3:#867db0;
 --shadow-sm:0 2px 10px rgba(0,0,0,.4); --shadow-md:0 16px 40px -14px rgba(0,0,0,.6); --shadow-lg:0 26px 60px -20px rgba(0,0,0,.7);
 color-scheme:dark;
}
*{box-sizing:border-box;}
html,body{height:100%;}
body{
 margin:0; background:var(--bg); color:var(--text);
 font-family:'Inter',sans-serif; line-height:1.6; -webkit-font-smoothing:antialiased;
 overflow:hidden;
}
h1,h2,h3,h4,.font-display{font-family:'Fraunces',serif;}
a{color:inherit;text-decoration:none;}
img,video{max-width:100%;display:block;}
button{font-family:inherit;}
::selection{background:var(--primary);color:#fff;}
::-webkit-scrollbar{width:10px;height:10px;}
::-webkit-scrollbar-thumb{background:var(--border);border-radius:6px;}

.eyebrow{
 display:inline-flex;align-items:center;gap:8px;font-family:'Space Mono',monospace;
 font-size:11.5px;letter-spacing:.11em;text-transform:uppercase;color:var(--primary);
 background:rgba(109,40,217,.09);border:1px solid rgba(109,40,217,.2);
 padding:7px 14px;border-radius:999px;font-weight:700;
}
.section-title{font-size:clamp(24px,3.2vw,36px);font-weight:700;margin:12px 0 14px;letter-spacing:-.01em;}
.section-sub{color:var(--text-2);font-size:15.5px;max-width:640px;}
.btn{
 display:inline-flex;align-items:center;gap:9px;border-radius:12px;font-weight:700;
 font-size:14px;padding:13px 24px;cursor:pointer;border:none;transition:.25s var(--ease);white-space:nowrap;
}
.btn-primary{background:var(--grad-brand);color:#fff;box-shadow:0 14px 30px -10px rgba(219,39,119,.5);}
.btn-primary:hover{transform:translateY(-2px);box-shadow:0 18px 34px -8px rgba(219,39,119,.58);}
.btn-outline{background:transparent;border:1.5px solid var(--border);color:var(--text);}
.btn-outline:hover{border-color:var(--primary);color:var(--primary);}
.btn-ghost-light{background:rgba(255,255,255,.12);color:#fff;border:1px solid rgba(255,255,255,.28);}
.btn-ghost-light:hover{background:rgba(255,255,255,.22);}
.btn-sm{padding:9px 16px;font-size:12.5px;border-radius:9px;}

.logo-icon{display:block;flex:none;}

/* ============ APP SHELL ============ */
#appShell{display:flex;height:100vh;width:100%;overflow:hidden;}

/* --- Sidebar --- */
#sidebar{
 width:264px;flex:none;background:var(--sidebar-bg);border-right:1px solid var(--sidebar-border);
 display:flex;flex-direction:column;position:relative;z-index:200;transition:transform .35s var(--ease);
}
#sidebar::before{content:'';position:absolute;inset:0;background:var(--grad-mesh);opacity:.5;pointer-events:none;}
.sb-brand{display:flex;align-items:center;gap:12px;padding:24px 22px 20px;position:relative;z-index:1;}
.sb-brand-mark{
 width:42px;height:42px;border-radius:13px;background:var(--grad-brand);display:flex;align-items:center;justify-content:center;
 box-shadow:0 10px 22px -6px rgba(219,39,119,.6);flex:none;
}
.sb-brand-text{color:#fff;font-weight:800;font-size:15.5px;line-height:1.2;}
.sb-brand-text small{display:block;font-weight:500;font-size:10px;color:rgba(255,255,255,.5);letter-spacing:.05em;margin-top:2px;}
.sb-live{
 margin:0 22px 18px;display:flex;align-items:center;gap:8px;font-size:11px;color:rgba(255,255,255,.6);
 background:rgba(255,255,255,.06);border:1px solid var(--sidebar-border);padding:9px 12px;border-radius:11px;position:relative;z-index:1;
}
.sb-live .dot{width:7px;height:7px;border-radius:50%;background:#34d399;box-shadow:0 0 0 3px rgba(52,211,153,.25);animation:pulse 1.8s infinite;flex:none;}
@keyframes pulse{0%{box-shadow:0 0 0 0 rgba(52,211,153,.5)}70%{box-shadow:0 0 0 8px rgba(52,211,153,0)}100%{box-shadow:0 0 0 0 rgba(52,211,153,0)}}
.sb-nav{list-style:none;margin:6px 0 0;padding:0 14px;display:flex;flex-direction:column;gap:3px;position:relative;z-index:1;flex:1;overflow-y:auto;}
.sb-nav a{
 display:flex;align-items:center;gap:12px;padding:11px 12px;border-radius:11px;color:var(--sidebar-text);
 font-size:13.6px;font-weight:600;transition:.2s;position:relative;
}
.sb-nav a .ic{width:20px;text-align:center;font-size:14.5px;flex:none;}
.sb-nav a .idx{margin-left:auto;font-family:'Space Mono',monospace;font-size:10px;color:rgba(255,255,255,.28);}
.sb-nav a:hover{background:rgba(255,255,255,.06);color:#fff;}
.sb-nav a.active{background:linear-gradient(90deg,rgba(109,40,217,.4),rgba(219,39,119,.22));color:var(--sidebar-text-active);box-shadow:inset 0 0 0 1px rgba(255,255,255,.08);}
.sb-nav a.active .idx{color:rgba(255,255,255,.65);}
.sb-foot{padding:16px 22px 22px;border-top:1px solid var(--sidebar-border);position:relative;z-index:1;}
.sb-foot .who{display:flex;align-items:center;gap:10px;margin-bottom:14px;}
.sb-avatar-mini{width:32px;height:32px;border-radius:9px;background:var(--grad-brand);display:flex;align-items:center;justify-content:center;color:#fff;font-size:11.5px;font-weight:800;flex:none;}
.sb-foot .who div{font-size:11.5px;color:rgba(255,255,255,.85);font-weight:700;line-height:1.35;}
.sb-foot .who small{display:block;color:rgba(255,255,255,.4);font-weight:500;font-size:10px;}
.sb-theme{
 width:100%;display:flex;align-items:center;justify-content:center;gap:8px;padding:10px;border-radius:10px;
 background:rgba(255,255,255,.06);border:1px solid var(--sidebar-border);color:#fff;font-size:12px;font-weight:700;cursor:pointer;transition:.2s;
}
.sb-theme:hover{background:rgba(255,255,255,.12);}
#sidebarClose{display:none;}

/* --- Main column --- */
#appMain{flex:1;display:flex;flex-direction:column;min-width:0;position:relative;}
#topbar{
 flex:none;display:flex;align-items:center;gap:16px;padding:0 28px;height:66px;background:var(--surface);
 border-bottom:1px solid var(--border);position:relative;z-index:50;
}
#navToggle{display:none;}
.crumb{display:flex;align-items:center;gap:9px;font-size:13px;color:var(--text-3);font-weight:600;}
.crumb b{color:var(--text);font-family:'Fraunces',serif;font-size:17px;font-weight:700;}
.crumb i{font-size:10px;opacity:.5;}
.topbar-right{margin-left:auto;display:flex;align-items:center;gap:10px;}
.icon-btn{
 width:38px;height:38px;border-radius:10px;border:1px solid var(--border);background:var(--surface-2);
 color:var(--text-2);display:flex;align-items:center;justify-content:center;cursor:pointer;transition:.2s;flex:none;
}
.icon-btn:hover{color:var(--primary);border-color:var(--primary);}
.topbar-pill{
 display:flex;align-items:center;gap:8px;font-size:11.5px;font-weight:700;color:var(--text-2);
 background:var(--surface-2);border:1px solid var(--border);padding:8px 13px;border-radius:999px;
}
.topbar-pill i{color:var(--success);font-size:8px;}

/* --- Progress bar (page-load feel) --- */
#pageProgress{position:absolute;top:0;left:0;height:2.5px;width:0;background:var(--grad-brand);z-index:60;transition:width .28s ease,opacity .25s ease;opacity:0;box-shadow:0 0 10px rgba(219,39,119,.6);}
#pageProgress.on{opacity:1;}

/* --- Page viewport --- */
#pageViewport{flex:1;overflow-y:auto;overflow-x:hidden;position:relative;background:var(--bg);}
.page{display:none;padding:40px 32px 90px;max-width:1220px;margin:0 auto;}
.page.active{display:block;}
.page.p-enter{animation:pageIn .46s var(--ease) both;}
@keyframes pageIn{from{opacity:0;transform:translateY(16px) scale(.99);}to{opacity:1;transform:translateY(0) scale(1);}}
.reveal-el{opacity:0;transform:translateY(16px);transition:opacity .55s var(--ease),transform .55s var(--ease);}
.reveal-el.in{opacity:1;transform:translateY(0);}

.page-hero{
 border-radius:24px;padding:44px 40px;position:relative;overflow:hidden;color:#fff;margin-bottom:36px;
 background:linear-gradient(135deg,#3d2b7a 0%,#6d28d9 45%,#c026a3 100%);
}
.page-hero::before,.page-hero::after{content:'';position:absolute;border-radius:50%;filter:blur(60px);pointer-events:none;}
.page-hero::before{width:340px;height:340px;background:#ec4899;opacity:.45;top:-140px;right:-80px;}
.page-hero::after{width:300px;height:300px;background:#4338ca;opacity:.5;bottom:-140px;left:-60px;}
.page-hero-in{position:relative;z-index:2;}

.appfoot{
 flex:none;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;
 padding:12px 28px;font-size:11.5px;color:var(--text-3);background:var(--surface);border-top:1px solid var(--border);
}
.appfoot a{color:var(--text-2);font-weight:600;}
.appfoot a:hover{color:var(--primary);}

/* ============ GENERIC BLOCKS (reused across pages) ============ */
.grid{display:grid;gap:20px;}
.grid-2{grid-template-columns:repeat(2,1fr);}
.grid-3{grid-template-columns:repeat(3,1fr);}
.grid-4{grid-template-columns:repeat(4,1fr);}
.grid-5{grid-template-columns:repeat(5,1fr);}
@media(max-width:1100px){.grid-4{grid-template-columns:repeat(2,1fr);}.grid-5{grid-template-columns:repeat(3,1fr);}}
@media(max-width:760px){.grid-2,.grid-3,.grid-4,.grid-5{grid-template-columns:1fr;}}

.card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:24px;box-shadow:var(--shadow-sm);transition:.3s var(--ease);}
.card:hover{box-shadow:var(--shadow-md);transform:translateY(-3px);}
.card-icon{width:46px;height:46px;border-radius:13px;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:14px;}
.card h4{font-size:16px;margin:0 0 8px;font-weight:700;}
.card p{color:var(--text-2);font-size:13.6px;margin:0;}

.section-block{margin-bottom:44px;}
.section-block-head{margin-bottom:22px;}
.section-block-head .eyebrow{margin-bottom:10px;}
.section-block-head h3{font-size:21px;margin:0 0 6px;font-weight:700;}
.section-block-head p{color:var(--text-2);font-size:14px;margin:0;max-width:620px;}

/* segmented tabs (in-page sub-pages) */
.segtabs{display:inline-flex;gap:4px;background:var(--surface-2);border:1px solid var(--border);padding:4px;border-radius:12px;margin-bottom:28px;}
.segtabs button{
 border:none;background:transparent;padding:9px 18px;border-radius:9px;font-size:13px;font-weight:700;color:var(--text-2);
 cursor:pointer;transition:.2s;
}
.segtabs button.active{background:var(--surface);color:var(--primary);box-shadow:var(--shadow-sm);}
.subpage{display:none;}
.subpage.active{display:block;animation:pageIn .4s var(--ease) both;}

.tasklist{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:12px;}
.tasklist li{display:flex;gap:14px;align-items:flex-start;background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:15px 17px;font-size:14px;color:var(--text-2);}
.tasklist b{flex:none;width:28px;height:28px;border-radius:9px;background:var(--surface-2);color:var(--primary);display:flex;align-items:center;justify-content:center;font-family:'Space Mono',monospace;font-weight:700;font-size:12px;}

.checklist{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:12px;}
.checklist li{display:flex;gap:11px;font-size:14px;color:var(--text-2);line-height:1.55;}
.checklist i{flex:none;margin-top:3px;color:var(--success);}

.steps{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;counter-reset:step;}
@media(max-width:900px){.steps{grid-template-columns:repeat(2,1fr);}}
@media(max-width:560px){.steps{grid-template-columns:1fr;}}
.step{position:relative;background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:22px 18px;}
.step::before{counter-increment:step;content:counter(step);position:absolute;top:-13px;left:18px;width:28px;height:28px;border-radius:50%;background:var(--grad-brand);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12.5px;box-shadow:0 6px 14px -4px rgba(219,39,119,.5);}
.step h4{margin:8px 0 7px;font-size:14.5px;}
.step p{font-size:12.8px;color:var(--text-2);margin:0;}

.taxo{display:flex;flex-wrap:wrap;gap:9px;}
.taxo span{padding:8px 13px;border-radius:10px;font-size:12px;font-weight:700;border:1px solid var(--border);background:var(--surface-2);color:var(--text-2);}

.timeline{position:relative;padding-left:32px;}
.timeline::before{content:'';position:absolute;left:9px;top:6px;bottom:6px;width:2px;background:linear-gradient(var(--primary),var(--accent));}
.tl-item{position:relative;margin-bottom:30px;}
.tl-item:last-child{margin-bottom:0;}
.tl-item::before{content:'';position:absolute;left:-27px;top:3px;width:13px;height:13px;border-radius:50%;background:var(--surface);border:3px solid var(--primary);}
.tl-item h4{margin:0 0 5px;font-size:15.5px;}
.tl-item .pages{font-family:'Space Mono',monospace;font-size:11px;color:var(--text-3);}
.tl-item ul{margin:9px 0 0;padding-left:17px;color:var(--text-2);font-size:13.3px;line-height:1.65;}
.tl-item p{color:var(--text-2);font-size:13.3px;margin:8px 0 0;}

/* home hub cards */
.hub-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;}
@media(max-width:900px){.hub-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:560px){.hub-grid{grid-template-columns:1fr;}}
.hub-card{
 background:var(--surface);border:1px solid var(--border);border-radius:18px;padding:22px;cursor:pointer;
 transition:.3s var(--ease);position:relative;overflow:hidden;text-align:left;
}
.hub-card:hover{transform:translateY(-4px);box-shadow:var(--shadow-md);border-color:transparent;}
.hub-card .hc-icon{width:44px;height:44px;border-radius:12px;background:var(--grad-brand-soft);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:17px;margin-bottom:14px;}
.hub-card h4{margin:0 0 6px;font-size:15px;}
.hub-card p{margin:0;color:var(--text-2);font-size:12.8px;}
.hub-card .hc-go{position:absolute;top:20px;right:20px;color:var(--text-3);font-size:12px;transition:.25s;}
.hub-card:hover .hc-go{color:var(--primary);transform:translate(2px,-2px);}
.hero-meta-mini{display:flex;flex-wrap:wrap;gap:9px;margin-top:24px;}
.hero-chip{display:flex;align-items:center;gap:7px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.25);padding:8px 13px;border-radius:999px;font-size:12px;font-weight:600;}
.hero-chip i{color:#f9d976;}
.hero-stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-top:26px;}
@media(max-width:760px){.hero-stats-row{grid-template-columns:repeat(2,1fr);}}
.hero-stat{background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);border-radius:14px;padding:16px;}
.hero-stat .num{font-family:'Space Mono',monospace;font-size:25px;font-weight:700;}
.hero-stat .lbl{font-size:11px;color:rgba(255,255,255,.75);text-transform:uppercase;letter-spacing:.05em;margin-top:4px;}

.source-strip{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:16px 0;overflow:hidden;margin-bottom:36px;}
.strip-track{display:flex;gap:40px;align-items:center;width:max-content;animation:marquee 26s linear infinite;}
.strip-track span{display:flex;align-items:center;gap:9px;font-weight:700;color:var(--text-3);font-size:13.5px;white-space:nowrap;padding:0 4px;}
.strip-track i{color:var(--primary);font-size:15px;}
@keyframes marquee{from{transform:translateX(0)}to{transform:translateX(-50%)}}

/* feed */
.feed-toolbar{display:flex;gap:11px;flex-wrap:wrap;margin-bottom:24px;align-items:center;}
.input,.select{border:1.5px solid var(--border);background:var(--surface);color:var(--text);border-radius:11px;padding:11px 14px;font-size:13.6px;font-family:inherit;outline:none;transition:.2s;}
.input:focus,.select:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(109,40,217,.15);}
.input{flex:1;min-width:210px;}
.feed-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:20px;}
.post-card{background:var(--surface);border:1px solid var(--border);border-radius:17px;overflow:hidden;box-shadow:var(--shadow-sm);display:flex;flex-direction:column;transition:.3s var(--ease);}
.post-card:hover{box-shadow:var(--shadow-md);transform:translateY(-3px);}
.post-media{width:100%;background:#000;aspect-ratio:16/10;display:flex;align-items:center;justify-content:center;overflow:hidden;}
.post-media video,.post-media img{width:100%;height:100%;object-fit:cover;}
.post-body{padding:16px 18px 18px;display:flex;flex-direction:column;gap:11px;flex:1;}
.post-top{display:flex;justify-content:space-between;align-items:center;gap:10px;}
.src-badge{display:flex;align-items:center;gap:7px;font-size:11px;font-weight:800;padding:6px 10px;border-radius:8px;background:var(--surface-2);color:var(--text-2);}
.post-date{font-size:10.5px;color:var(--text-3);font-family:'Space Mono',monospace;}
.post-text{font-size:13.6px;color:var(--text);line-height:1.6;display:-webkit-box;-webkit-line-clamp:5;-webkit-box-orient:vertical;overflow:hidden;white-space:pre-wrap;}
.post-tags{display:flex;flex-wrap:wrap;gap:6px;}
.tag{font-size:10.5px;font-weight:800;padding:5px 9px;border-radius:7px;letter-spacing:.02em;}
.tag-danger{background:rgba(224,48,74,.12);color:var(--danger);}
.tag-success{background:rgba(15,157,112,.12);color:var(--success);}
.tag-warning{background:rgba(209,138,26,.12);color:var(--warning);}
.tag-info{background:rgba(14,165,201,.12);color:var(--info);}
.tag-gray{background:var(--surface-2);color:var(--text-3);}
.post-foot{display:flex;gap:10px;margin-top:auto;padding-top:4px;}
.link-btn{font-size:12px;font-weight:700;color:var(--primary);display:flex;align-items:center;gap:6px;cursor:pointer;}
.link-btn:hover{text-decoration:underline;}
.empty-state{text-align:center;padding:54px 22px;border:1.5px dashed var(--border);border-radius:18px;color:var(--text-2);background:var(--surface);}
.empty-state i{font-size:32px;color:var(--primary);margin-bottom:12px;display:block;}
.pagination{display:flex;justify-content:center;align-items:center;gap:14px;margin-top:28px;}
.pagination span{font-family:'Space Mono',monospace;font-size:12.5px;color:var(--text-2);}
.skeleton{background:linear-gradient(90deg,var(--surface-2) 25%,var(--border) 37%,var(--surface-2) 63%);background-size:400% 100%;animation:sk 1.4s ease infinite;border-radius:14px;}
@keyframes sk{0%{background-position:100% 50%}100%{background-position:0 50%}}

/* stats */
.stat-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:20px;display:flex;align-items:center;justify-content:space-between;box-shadow:var(--shadow-sm);}
.stat-card .lbl{font-size:11px;color:var(--text-3);text-transform:uppercase;letter-spacing:.05em;font-weight:700;margin-bottom:6px;}
.stat-card .val{font-family:'Space Mono',monospace;font-size:26px;font-weight:700;}
.stat-ic{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;flex:none;}
.chart-panel{background:var(--surface);border:1px solid var(--border);border-radius:18px;padding:22px;box-shadow:var(--shadow-sm);}
.chart-panel h4{margin:0 0 16px;font-size:14.5px;display:flex;align-items:center;gap:9px;}
.chart-box{position:relative;height:260px;width:100%;}
.chart-box.tall{height:310px;}

/* table */
.table-wrap{overflow-x:auto;border:1px solid var(--border);border-radius:16px;background:var(--surface);}
table{width:100%;border-collapse:collapse;font-size:13px;}
th,td{padding:13px 15px;text-align:left;border-bottom:1px solid var(--border);vertical-align:middle;}
th{font-size:10.5px;text-transform:uppercase;letter-spacing:.05em;color:var(--text-3);background:var(--surface-2);font-weight:800;}
tbody tr:hover{background:var(--surface-2);}
tbody tr{cursor:pointer;}
.row-icon{width:30px;height:30px;border-radius:9px;border:1px solid var(--border);display:inline-flex;align-items:center;justify-content:center;color:var(--text-2);background:var(--surface);}
.row-icon:hover{color:var(--primary);border-color:var(--primary);}

/* author */
.profile-card{background:var(--surface);border:1px solid var(--border);border-radius:20px;padding:28px;text-align:center;box-shadow:var(--shadow-sm);}
.avatar{width:82px;height:82px;border-radius:50%;background:var(--grad-brand);margin:0 auto 16px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:27px;font-weight:800;font-family:'Fraunces',serif;box-shadow:0 12px 26px -8px rgba(219,39,119,.5);}
.profile-card h4{margin:0 0 4px;font-size:16.5px;}
.profile-card .role{color:var(--primary);font-weight:700;font-size:12.5px;margin-bottom:9px;}
.profile-card p{color:var(--text-2);font-size:13px;}
.cite-box{background:var(--surface-2);border:1px dashed var(--border);border-radius:14px;padding:19px 21px;font-family:'Space Mono',monospace;font-size:12.3px;color:var(--text-2);line-height:1.8;}

/* modal */
.modal-overlay{position:fixed;inset:0;background:rgba(10,6,22,.62);z-index:2000;display:none;align-items:center;justify-content:center;padding:20px;backdrop-filter:blur(3px);}
.modal-overlay.active{display:flex;}
.modal-box{background:var(--surface);border-radius:20px;max-width:620px;width:100%;max-height:85vh;overflow-y:auto;padding:0;box-shadow:0 40px 80px -20px rgba(0,0,0,.5);}
.modal-head{display:flex;justify-content:space-between;align-items:center;padding:19px 22px;border-bottom:1px solid var(--border);position:sticky;top:0;background:var(--surface);}
.modal-head h3{margin:0;font-size:15px;display:flex;align-items:center;gap:9px;}
.modal-body{padding:20px 22px 26px;}
.detail-row{border-bottom:1px dashed var(--border);padding:11px 0;}
.detail-row:last-child{border-bottom:none;}
.detail-k{font-size:10.5px;color:var(--primary);font-weight:800;text-transform:uppercase;letter-spacing:.04em;margin-bottom:5px;display:block;}
.detail-v{font-size:13.6px;line-height:1.6;white-space:pre-wrap;}

.toast-container{position:fixed;top:20px;right:20px;z-index:3000;display:flex;flex-direction:column;gap:10px;}
.toast{background:var(--surface);color:var(--text);padding:14px 19px;border-radius:12px;box-shadow:var(--shadow-md);display:flex;align-items:center;gap:11px;border:1px solid var(--border);font-weight:600;font-size:13px;max-width:320px;animation:toastIn .25s ease;}
@keyframes toastIn{from{opacity:0;transform:translateX(20px)}to{opacity:1;transform:translateX(0)}}

#mobileOverlay{display:none;position:fixed;inset:0;background:rgba(8,5,18,.55);z-index:190;}
#mobileOverlay.open{display:block;}

/* --- Responsive: sidebar becomes drawer --- */
@media(max-width:980px){
 #sidebar{position:fixed;top:0;bottom:0;left:0;transform:translateX(-100%);box-shadow:0 0 60px rgba(0,0,0,.4);}
 #sidebar.open{transform:translateX(0);}
 #sidebarClose{display:flex;position:absolute;top:18px;right:16px;}
 #navToggle{display:flex;}
 .page{padding:28px 18px 70px;}
 #topbar{padding:0 16px;}
 .crumb b{font-size:15px;}
}
@media(max-width:600px){
 .hero-stats-row{grid-template-columns:1fr 1fr;}
 .page-hero{padding:30px 22px;}
}
</style>
</head>
<body>

<svg width="0" height="0" style="position:absolute;overflow:hidden;">
 <symbol id="logo-mark" viewBox="0 0 40 40">
 <defs>
 <linearGradient id="logoGrad" x1="0" y1="0" x2="1" y2="1">
 <stop offset="0" stop-color="#fbcfe8"/>
 <stop offset="1" stop-color="#f9d976"/>
 </linearGradient>
 </defs>
 <circle cx="15.5" cy="17" r="10.4" fill="none" stroke="#ffffff" stroke-width="3.3"/>
 <circle cx="25.5" cy="17" r="10.4" fill="none" stroke="url(#logoGrad)" stroke-width="3.3"/>
 <path d="M26.5 27.2 L34.5 34.8 L23.7 31.6 Z" fill="url(#logoGrad)"/>
 </symbol>
</svg>

<div class="toast-container" id="toastContainer"></div>
<div id="mobileOverlay"></div>

<div id="appShell">

 <!-- ============ SIDEBAR ============ -->
 <aside id="sidebar">
 <button class="icon-btn" id="sidebarClose" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.15);color:#fff;"><i class="fas fa-times"></i></button>
 <div class="sb-brand">
 <div class="sb-brand-mark"><svg class="logo-icon" width="24" height="24"><use href="#logo-mark"></use></svg></div>
 <div class="sb-brand-text">GenderDiskurs.uz<small>Sotsiopragmatik tahlil platformasi</small></div>
 </div>
 <div class="sb-live"><span class="dot"></span> Jonli korpus faol — real vaqt rejimida</div>
 <ul class="sb-nav" id="sbNav">
 <li><a href="#/home" data-page="home"><span class="ic"><i class="fas fa-house"></i></span> Bosh sahifa <span class="idx">01</span></a></li>
 <li><a href="#/tadqiqot" data-page="tadqiqot"><span class="ic"><i class="fas fa-book-open"></i></span> Tadqiqot <span class="idx">02</span></a></li>
 <li><a href="#/metodologiya" data-page="metodologiya"><span class="ic"><i class="fas fa-flask"></i></span> Metodologiya <span class="idx">03</span></a></li>
 <li><a href="#/tahlil" data-page="tahlil"><span class="ic"><i class="fas fa-satellite-dish"></i></span> Media tahlil <span class="idx">04</span></a></li>
 <li><a href="#/statistika" data-page="statistika"><span class="ic"><i class="fas fa-chart-line"></i></span> Statistika <span class="idx">05</span></a></li>
 <li><a href="#/korpus" data-page="korpus"><span class="ic"><i class="fas fa-database"></i></span> Korpus <span class="idx">06</span></a></li>
 <li><a href="#/muallif" data-page="muallif"><span class="ic"><i class="fas fa-user-graduate"></i></span> Muallif <span class="idx">07</span></a></li>
 </ul>
 <div class="sb-foot">
 <div class="who">
 <div class="sb-avatar-mini">ZN</div>
 <div>Zaripboyeva N.<small>PhD izlanuvchi</small></div>
 </div>
 <button class="sb-theme" id="themeToggle"><i class="fas fa-moon"></i> <span>Tungi rejim</span></button>
 </div>
 </aside>

 <!-- ============ MAIN COLUMN ============ -->
 <div id="appMain">
 <div id="pageProgress"></div>
 <header id="topbar">
 <button class="icon-btn" id="navToggle"><i class="fas fa-bars"></i></button>
 <div class="crumb">GenderDiskurs <i class="fas fa-chevron-right"></i> <b id="crumbTitle">Bosh sahifa</b></div>
 <div class="topbar-right">
 <span class="topbar-pill"><i class="fas fa-circle"></i> API: /api/discourses</span>
 <button class="icon-btn" id="backToTop" title="Sahifa boshiga"><i class="fas fa-arrow-up"></i></button>
 </div>
 </header>

 <main id="pageViewport">

 <!-- ============ PAGE: HOME ============ -->
 <section class="page" id="page-home" data-title="Bosh sahifa">
 <div class="page-hero">
 <div class="page-hero-in">
 <span class="eyebrow" style="background:rgba(255,255,255,.14);border-color:rgba(255,255,255,.3);color:#fff;"><i class="fas fa-graduation-cap"></i> PhD dissertatsiya &middot; 10.00.11 — Amaliy va kompyuter lingvistikasi</span>
 <h1 class="section-title" style="color:#fff;font-size:clamp(28px,3.6vw,42px);max-width:760px;">Media diskursdagi gender stereotiplarning sotsiopragmatik xususiyatlari</h1>
 <p style="color:rgba(255,255,255,.86);max-width:600px;font-size:15.5px;">Ijtimoiy tarmoqlardagi media statuslar va postlar tahlili asosida gender stereotiplarning lisoniy, pragmatik va sotsiopragmatik voqelanishini o‘rganuvchi ilmiy-tahliliy platforma.</p>
 <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:22px;">
 <a href="#/tahlil" class="btn btn-primary" data-nav="tahlil"><i class="fas fa-satellite-dish"></i> Jonli tahlilni ko‘rish</a>
 <a href="#/tadqiqot" class="btn btn-ghost-light" data-nav="tadqiqot"><i class="fas fa-book-open"></i> Tadqiqot haqida</a>
 </div>
 <div class="hero-meta-mini">
 <span class="hero-chip"><i class="fas fa-user-graduate"></i> Zaripboyeva Nafosat Maratovna</span>
 <span class="hero-chip"><i class="fas fa-chalkboard-teacher"></i> Ilmiy rahbar: R.R. Sayfullayeva</span>
 <span class="hero-chip"><i class="fas fa-landmark"></i> O‘zMU</span>
 <span class="hero-chip"><i class="fas fa-calendar"></i> Toshkent — 2026</span>
 </div>
 <div class="hero-stats-row">
 <div class="hero-stat"><div class="num" id="heroTotal">0</div><div class="lbl">Tahlil qilingan matn</div></div>
 <div class="hero-stat"><div class="num" id="heroStereo">0</div><div class="lbl">Stereotip aniqlandi</div></div>
 <div class="hero-stat"><div class="num" id="heroRegions">0</div><div class="lbl">Hudud qamrovi</div></div>
 <div class="hero-stat"><div class="num" id="heroConf">0%</div><div class="lbl">O‘rtacha aniqlik</div></div>
 </div>
 </div>
 </div>

 <div class="source-strip">
 <div class="strip-track" id="stripTrack">
 <span><i class="fab fa-telegram"></i> Telegram kanallari</span>
 <span><i class="fab fa-instagram"></i> Instagram</span>
 <span><i class="fab fa-facebook"></i> Facebook</span>
 <span><i class="fas fa-newspaper"></i> Daryo.uz</span>
 <span><i class="fas fa-newspaper"></i> Kun.uz</span>
 <span><i class="fas fa-newspaper"></i> Gazeta.uz</span>
 <span><i class="fas fa-newspaper"></i> Qalampir.uz</span>
 <span><i class="fab fa-x-twitter"></i> X (Twitter)</span>
 <span><i class="fas fa-venus-mars"></i> Gender-fokusli monitoring</span>
 </div>
 </div>

 <div class="section-block">
 <div class="section-block-head reveal-el">
 <span class="eyebrow"><i class="fas fa-grip"></i> Bo‘limlar</span>
 <h3>Platformani boshqaring</h3>
 <p>Har bir bo‘lim mustaqil sahifa sifatida ochiladi — pastdagi kartalardan birini tanlang.</p>
 </div>
 <div class="hub-grid">
 <button class="hub-card reveal-el" data-nav="tadqiqot"><i class="fas fa-arrow-up-right hc-go"></i><div class="hc-icon"><i class="fas fa-book-open"></i></div><h4>Tadqiqot</h4><p>Maqsad, vazifalar, ilmiy yangilik va dissertatsiya tuzilishi.</p></button>
 <button class="hub-card reveal-el" data-nav="metodologiya"><i class="fas fa-arrow-up-right hc-go"></i><div class="hc-icon"><i class="fas fa-flask"></i></div><h4>Metodologiya</h4><p>Matndan sotsiopragmatik xulosagacha bo‘lgan 4 bosqichli tahlil.</p></button>
 <button class="hub-card reveal-el" data-nav="tahlil"><i class="fas fa-arrow-up-right hc-go"></i><div class="hc-icon"><i class="fas fa-satellite-dish"></i></div><h4>Media tahlil</h4><p>Jonli media diskurs lentasi — video va rasmlar bilan.</p></button>
 <button class="hub-card reveal-el" data-nav="statistika"><i class="fas fa-arrow-up-right hc-go"></i><div class="hc-icon"><i class="fas fa-chart-line"></i></div><h4>Statistika</h4><p>Dinamik grafiklar, sentiment va hududiy taqsimot.</p></button>
 <button class="hub-card reveal-el" data-nav="korpus"><i class="fas fa-arrow-up-right hc-go"></i><div class="hc-icon"><i class="fas fa-database"></i></div><h4>Korpus</h4><p>To‘liq jadval — qidiruv, filtr va CSV/Excel/PDF eksport.</p></button>
 <button class="hub-card reveal-el" data-nav="muallif"><i class="fas fa-arrow-up-right hc-go"></i><div class="hc-icon"><i class="fas fa-user-graduate"></i></div><h4>Muallif</h4><p>Tadqiqotchi, ilmiy rahbar va rasmiy iqtibos ma’lumotlari.</p></button>
 </div>
 </div>
 </section>

 <!-- ============ PAGE: TADQIQOT ============ -->
 <section class="page" id="page-tadqiqot" data-title="Tadqiqot">
 <div class="section-block-head reveal-el">
 <span class="eyebrow"><i class="fas fa-info-circle"></i> Kirish</span>
 <h2 class="section-title">Tadqiqot haqida</h2>
 <p class="section-sub">Jahon tilshunosligida media diskurs murakkab kommunikativ hodisa sifatida talqin etilib, unda gender stereotiplarning shakllanishi va tarqalishi til, madaniyat hamda ijtimoiy munosabatlar kesishuvida tadqiq etilmoqda. O‘zbek tilshunosligida media matnlar asosida gender stereotiplarning sotsiopragmatik xususiyatlari shu kungacha maxsus o‘rganilmagan — mazkur tadqiqot ushbu bo‘shliqni to‘ldirishga qaratilgan.</p>
 </div>

 <div class="segtabs" id="tadqiqotTabs">
 <button class="active" data-sub="umumiy">Umumiy</button>
 <button data-sub="yangilik">Ilmiy yangilik</button>
 <button data-sub="tuzilma">Tuzilma</button>
 </div>

 <div class="subpage active" id="sub-umumiy">
 <div class="grid grid-4" style="margin-bottom:32px;">
 <div class="card reveal-el"><div class="card-icon" style="background:rgba(109,40,217,.12);color:var(--primary);"><i class="fas fa-bullseye"></i></div><h4>Maqsad</h4><p>Media diskursdagi gender stereotiplarning sotsiopragmatik xususiyatlarini media statuslar va media postlar misolida ochib berish.</p></div>
 <div class="card reveal-el"><div class="card-icon" style="background:rgba(219,39,119,.12);color:var(--accent);"><i class="fas fa-shapes"></i></div><h4>Obyekt</h4><p>Ijtimoiy tarmoqlarda e’lon qilingan status hamda postlar ko‘rinishidagi media matnlar.</p></div>
 <div class="card reveal-el"><div class="card-icon" style="background:rgba(14,165,201,.12);color:var(--info);"><i class="fas fa-layer-group"></i></div><h4>Predmet</h4><p>Gender stereotiplar hamda ularda pragmatik va sotsiopragmatik xususiyatlarning mazmuni, shakli, vositalari.</p></div>
 <div class="card reveal-el"><div class="card-icon" style="background:rgba(15,157,112,.12);color:var(--success);"><i class="fas fa-diagram-project"></i></div><h4>Metodlar</h4><p>Zidlash, tasniflash, diskursiv, kontekstual, struktural hamda qiyoslash va chog‘ishtirish metodlari.</p></div>
 </div>

 <div class="grid grid-2" style="align-items:start;">
 <div class="reveal-el">
 <h3 style="font-size:18px;margin-bottom:14px;"><i class="fas fa-list-check" style="color:var(--primary);margin-right:8px;"></i>Tadqiqot vazifalari</h3>
 <ul class="tasklist">
 <li><b>01</b>media diskurs va gender stereotiplarning nazariy asoslarini ilmiy adabiyotlar asosida o‘rganish;</li>
 <li><b>02</b>ijtimoiy media postlaridagi statuslar asosida gender stereotiplarning lisoniy, pragmatik va sotsiopragmatik xususiyatlarini ochib berish;</li>
 <li><b>03</b>gender stereotiplarning media matnlarida ifodalanishidagi ijtimoiy-madaniy farqlarini taqqoslash asosida ularning nutq aktlari tizimidagi o‘rnini belgilash;</li>
 <li><b>04</b>ijtimoiy, milliy hamda diniy qadriyatlar ta’sirida shakllangan gender stereotiplarni aniqlash va tasniflash;</li>
 <li><b>05</b>zamonaviy sotsial tendensiyalar hamda tamoyillarning media matnlarida uchraydigan gender stereotiplarga ta’sirini aniqlash.</li>
 </ul>
 </div>
 <div class="reveal-el">
 <h3 style="font-size:18px;margin-bottom:14px;"><i class="fas fa-scale-balanced" style="color:var(--primary);margin-right:8px;"></i>Dolzarblik</h3>
 <p style="color:var(--text-2);font-size:14px;line-height:1.85;">Ijtimoiy tarmoqlarning keng ommalashuvi, axborot almashuv jarayonlarining jadallashuvi hamda ommaviy kommunikatsiyaning yangi shakllari paydo bo‘lishi natijasida media matnlarning lingvistik xususiyatlarini tahlil qilish o‘zbek tilshunosligining dolzarb yo‘nalishlaridan biriga aylanmoqda. Tadqiqot obyekti bo‘lgan gender stereotiplarning sotsiopragmatik xarakter-xususiyatlari media matnlar asosida shu kungacha maxsus o‘rganilmagan bo‘lib, bu tadqiqot mavzusining dolzarbligini belgilaydi.</p>
 <div style="margin-top:16px;background:var(--surface-2);border:1px solid var(--border);border-radius:14px;padding:17px 19px;">
 <div class="detail-k" style="margin-bottom:7px;">Kafedra va yo‘nalish</div>
 <p style="margin:0;font-size:13.2px;color:var(--text-2);">Mirzo Ulug‘bek nomidagi O‘zbekiston Milliy universiteti, Kompyuter lingvistikasi va amaliy tilshunoslik kafedrasi &middot; “Korpus lingvistikasi. Kompyuter leksikografiyasi. Ontologiya va semantik texnologiyalar” yo‘nalishi.</p>
 </div>
 </div>
 </div>
 </div>

 <div class="subpage" id="sub-yangilik">
 <div class="grid grid-2">
 <div class="card reveal-el">
 <h4 style="display:flex;align-items:center;gap:10px;"><i class="fas fa-star" style="color:var(--accent);"></i> Ilmiy yangilik</h4>
 <ul class="checklist" style="margin-top:15px;">
 <li><i class="fas fa-check-circle"></i>Ijtimoiy tarmoqlar statuslari va postlari tahlili asosida gender stereotiplarning lisoniy va sotsiopragmatik xususiyatlari ilk bor monografik planda yoritildi.</li>
 <li><i class="fas fa-check-circle"></i>Gender stereotiplar nafaqat verbal, balki noverbal vositalar (animatsion, karikatsion tasvirlar) orqali ham ifodalanishi asoslandi.</li>
 <li><i class="fas fa-check-circle"></i>G‘arb va o‘zbek media diskursida gender stereotiplarning til orqali ifodalanish xususiyatlari qiyosiy aniqlandi.</li>
 <li><i class="fas fa-check-circle"></i>Zamonaviy tendensiyalarning an’anaviy gender stereotiplar mazmunini o‘zgartirayotgani isbotlandi.</li>
 </ul>
 </div>
 <div class="card reveal-el">
 <h4 style="display:flex;align-items:center;gap:10px;"><i class="fas fa-award" style="color:var(--primary);"></i> Amaliy natijalar</h4>
 <ul class="checklist" style="margin-top:15px;">
 <li><i class="fas fa-check-circle"></i>Media statuslar va postlarda gender stereotiplarni ifodalovchi lingvistik hamda pragmatik birliklar aniqlandi.</li>
 <li><i class="fas fa-check-circle"></i>Baholovchi stereotipik birliklar va vizual elementlarning o‘zaro uyg‘unligi muhim lingvopragmatik vosita ekanligi dalillandi.</li>
 <li><i class="fas fa-check-circle"></i>Gender stereotiplarning til orqali ifodalanishidagi o‘xshash va farqli jihatlari aniqlandi.</li>
 <li><i class="fas fa-check-circle"></i>Natijalar oliy ta’lim muassasalarida o‘quv qo‘llanma va metodik tavsiyanomalar tayyorlashda qo‘llanilishi mumkin.</li>
 </ul>
 </div>
 </div>
 </div>

 <div class="subpage" id="sub-tuzilma">
 <p class="section-sub reveal-el" style="margin-bottom:26px;">Kirish, uch bob, xulosa va foydalanilgan adabiyotlar ro‘yxatidan iborat — jami 124 sahifa.</p>
 <div class="timeline reveal-el">
 <div class="tl-item">
 <span class="pages">3-bet</span>
 <h4>Kirish</h4>
 <p>Mavzuning dolzarbligi, maqsad va vazifalar, obyekt va predmet, ilmiy yangilik hamda amaliy ahamiyat asoslanadi.</p>
 </div>
 <div class="tl-item">
 <span class="pages">10–53-betlar</span>
 <h4>I bob. Media diskursda gender stereotiplarning lingvistik va sotsial xoslanishi</h4>
 <ul>
 <li>1.1. Media diskursning zamonaviy tadqiqotlar kontekstidagi nazariy asoslari</li>
 <li>1.2. Media matnning lingvistik tabiati va uning media diskurs bilan uzviyligi</li>
 <li>1.3. Stereotip, gender stereotip hamda ularning ijtimoiy, lisoniy xususiyatlari</li>
 </ul>
 </div>
 <div class="tl-item">
 <span class="pages">54–92-betlar</span>
 <h4>II bob. Ijtimoiy media statuslaridagi gender stereotiplarning pragmatik va sotsiopragmatik tahlili</h4>
 <ul>
 <li>2.1. Status matnlaridagi gender stereotiplarning nutq aktlari tizimida voqelanishi</li>
 <li>2.2. Status matnlaridagi gender stereotiplarning ijtimoiy xoslanishi</li>
 </ul>
 </div>
 <div class="tl-item">
 <span class="pages">93–123-betlar</span>
 <h4>III bob. Ijtimoiy media postlarida gender stereotiplar strukturasining shakllanish tendensiyalari</h4>
 <ul>
 <li>3.1. Ijtimoiy tarmoqlardagi postlarda gender stereotiplarning mavqeyi va funksional shakllanishi</li>
 <li>3.2. Ijtimoiy media postlarida zamonaviy tamoyillar hamda ularning gender stereotiplarga ta’siri</li>
 </ul>
 </div>
 <div class="tl-item">
 <span class="pages">124-bet</span>
 <h4>Umumiy xulosalar va foydalanilgan adabiyotlar</h4>
 <p>Tadqiqot natijalarining yakuniy umumlashmasi va manbalar ro‘yxati.</p>
 </div>
 </div>
 </div>
 </section>

 <!-- ============ PAGE: METODOLOGIYA ============ -->
 <section class="page" id="page-metodologiya" data-title="Metodologiya">
 <div class="section-block-head reveal-el">
 <span class="eyebrow"><i class="fas fa-flask"></i> Tahlil dvigateli</span>
 <h2 class="section-title">Metodologiya: matndan sotsiopragmatik xulosagacha</h2>
 <p class="section-sub">Platforma jonli media oqimini yig‘ib, har bir matnni quyidagi to‘rt bosqichda tahlil qiladi va natijani strukturaviy ma’lumot sifatida korpusga saqlaydi.</p>
 </div>
 <div class="steps reveal-el" style="margin-bottom:40px;">
 <div class="step"><h4><i class="fas fa-satellite-dish" style="color:var(--primary);"></i> Yig‘ish</h4><p>Telegram, Instagram, Facebook va yetakchi OAV saytlaridan (Daryo.uz, Kun.uz, Gazeta.uz, Qalampir.uz) media matnlar avtomatik yig‘iladi.</p></div>
 <div class="step"><h4><i class="fas fa-spell-check" style="color:var(--accent);"></i> Lingvistik ajratish</h4><p>Matn kirill/lotin transliteratsiyasi, tozalash va tokenizatsiyadan o‘tkaziladi; eksplitsit va implitsit til vositalari ajratiladi.</p></div>
 <div class="step"><h4><i class="fas fa-brain" style="color:var(--info);"></i> Sotsiopragmatik tahlil</h4><p>Nutq aktlari (direktiv, ekspressiv, komissiv, assertiv), stereotip turi, sentiment, gender fokusi va hududiy xoslanish aniqlanadi.</p></div>
 <div class="step"><h4><i class="fas fa-chart-pie" style="color:var(--success);"></i> Vizuallashtirish</h4><p>Natijalar korpusga saqlanadi va statistik dashboard, so‘zlar buluti hamda hududiy xaritalarda aks ettiriladi.</p></div>
 </div>
 <div class="grid grid-2">
 <div class="card reveal-el">
 <h4 style="margin-bottom:13px;"><i class="fas fa-tags" style="color:var(--primary);margin-right:8px;"></i>Tahlil mezonlari</h4>
 <div class="taxo">
 <span>Stereotip turi</span><span>Sentiment (ijobiy/neytral/salbiy)</span><span>Pragmatik akt</span>
 <span>Eksplitsit vositalar</span><span>Implitsit vositalar</span><span>Gender fokusi</span>
 <span>Hududiy tarqalish</span><span>Aniqlik darajasi</span>
 </div>
 </div>
 <div class="card reveal-el">
 <h4 style="margin-bottom:13px;"><i class="fas fa-comments" style="color:var(--accent);margin-right:8px;"></i>Nutq aktlari tizimi (Searle bo‘yicha)</h4>
 <div class="taxo">
 <span><i class="fas fa-gavel" style="margin-right:5px;"></i>Direktiv — buyruq</span>
 <span><i class="fas fa-face-frown" style="margin-right:5px;"></i>Ekspressiv — hissiyot</span>
 <span><i class="fas fa-handshake" style="margin-right:5px;"></i>Komissiv — qo‘llab-quvvatlash</span>
 <span><i class="fas fa-comment-dots" style="margin-right:5px;"></i>Assertiv — fikr bildirish</span>
 </div>
 </div>
 </div>
 </section>

 <!-- ============ PAGE: MEDIA TAHLIL ============ -->
 <section class="page" id="page-tahlil" data-title="Media tahlil">
 <div class="section-block-head reveal-el">
 <span class="eyebrow"><i class="fas fa-broadcast-tower"></i> Real vaqt</span>
 <h2 class="section-title">Jonli media diskurs lentasi</h2>
 <p class="section-sub">Tizim tomonidan sotsiopragmatik jihatdan tahlil qilingan media statuslar va postlar — video hamda rasmlari bilan birga.</p>
 </div>
 <div class="feed-toolbar">
 <input type="text" id="feedSearch" class="input" placeholder="Matn bo‘yicha qidirish...">
 <select id="feedSource" class="select"><option value="">Barcha manbalar</option></select>
 <select id="feedSentiment" class="select">
 <option value="">Barcha sentimentlar</option>
 <option value="Ijobiy">Ijobiy</option>
 <option value="Neytral">Neytral</option>
 <option value="Salbiy">Salbiy</option>
 </select>
 <button class="btn btn-outline btn-sm" id="feedRefresh"><i class="fas fa-rotate"></i> Yangilash</button>
 </div>
 <div id="feedGrid" class="feed-grid">
 <div class="skeleton" style="height:320px;"></div>
 <div class="skeleton" style="height:320px;"></div>
 <div class="skeleton" style="height:320px;"></div>
 </div>
 <div class="pagination" id="feedPagination"></div>
 </section>

 <!-- ============ PAGE: STATISTIKA ============ -->
 <section class="page" id="page-statistika" data-title="Statistika">
 <div class="section-block-head reveal-el">
 <span class="eyebrow"><i class="fas fa-chart-line"></i> Dashboard</span>
 <h2 class="section-title">Korpus statistikasi</h2>
 <p class="section-sub">Tahlil qilingan barcha media matnlar bo‘yicha umumlashgan ko‘rsatkichlar.</p>
 </div>
 <div class="grid grid-4" style="margin-bottom:24px;">
 <div class="stat-card reveal-el"><div><div class="lbl">Jami diskurslar</div><div class="val" id="statTotal">0</div></div><div class="stat-ic" style="background:rgba(109,40,217,.12);color:var(--primary);"><i class="fas fa-layer-group"></i></div></div>
 <div class="stat-card reveal-el"><div><div class="lbl">Stereotiplar aniqlandi</div><div class="val" id="statStereo">0</div></div><div class="stat-ic" style="background:rgba(224,48,74,.12);color:var(--danger);"><i class="fas fa-venus-mars"></i></div></div>
 <div class="stat-card reveal-el"><div><div class="lbl">Ijobiy / Salbiy</div><div class="val" id="statPosNeg" style="font-size:19px;">0 / 0</div></div><div class="stat-ic" style="background:rgba(15,157,112,.12);color:var(--success);"><i class="fas fa-scale-balanced"></i></div></div>
 <div class="stat-card reveal-el"><div><div class="lbl">O‘rtacha aniqlik</div><div class="val" id="statConf">0%</div></div><div class="stat-ic" style="background:rgba(14,165,201,.12);color:var(--info);"><i class="fas fa-bullseye"></i></div></div>
 </div>
 <div class="grid grid-2" style="margin-bottom:20px;">
 <div class="chart-panel reveal-el"><h4><i class="fas fa-wave-square" style="color:var(--primary);"></i> Dinamik tahlil (oxirgi kunlar)</h4><div class="chart-box"><canvas id="lineChart"></canvas></div></div>
 <div class="chart-panel reveal-el"><h4><i class="fas fa-chart-pie" style="color:var(--accent);"></i> Sentiment taqsimoti</h4><div class="chart-box"><canvas id="doughnutChart"></canvas></div></div>
 </div>
 <div class="grid grid-2" style="margin-bottom:20px;">
 <div class="chart-panel reveal-el"><h4><i class="fas fa-venus-mars" style="color:var(--info);"></i> Gender fokusi balansi</h4><div class="chart-box"><canvas id="genderChart"></canvas></div></div>
 <div class="chart-panel reveal-el"><h4><i class="fas fa-map-location-dot" style="color:var(--success);"></i> Hududiy taqsimot</h4><div class="chart-box"><canvas id="regionChart"></canvas></div></div>
 </div>
 <div class="chart-panel reveal-el">
 <h4><i class="fas fa-cloud" style="color:var(--warning);"></i> Kalit so‘zlar buluti</h4>
 <div class="chart-box tall"><canvas id="wordCloudCanvas" style="width:100%;height:100%;"></canvas></div>
 </div>
 </section>

 <!-- ============ PAGE: KORPUS ============ -->
 <section class="page" id="page-korpus" data-title="Korpus">
 <div class="section-block-head reveal-el">
 <span class="eyebrow"><i class="fas fa-database"></i> To‘liq korpus</span>
 <h2 class="section-title">Media korpus jadvali</h2>
 <p class="section-sub">Barcha tahlil qilingan yozuvlarni qidiring, filtrlang va ilmiy foydalanish uchun eksport qiling.</p>
 </div>
 <div class="feed-toolbar">
 <input type="text" id="corpusSearch" class="input" placeholder="Matn bo‘yicha qidirish...">
 <select id="corpusSource" class="select"><option value="">Barcha manbalar</option></select>
 <select id="corpusSentiment" class="select">
 <option value="">Barcha sentimentlar</option>
 <option value="Ijobiy">Ijobiy</option>
 <option value="Neytral">Neytral</option>
 <option value="Salbiy">Salbiy</option>
 </select>
 <button class="btn btn-outline btn-sm" id="exportCsv"><i class="fas fa-file-csv"></i> CSV</button>
 <button class="btn btn-outline btn-sm" id="exportXlsx"><i class="fas fa-file-excel"></i> Excel</button>
 <button class="btn btn-outline btn-sm" id="exportPdf"><i class="fas fa-file-pdf"></i> PDF</button>
 </div>
 <div class="table-wrap">
 <table>
 <thead><tr><th>Sana / Manba</th><th>Matn</th><th>Stereotip</th><th>Sentiment</th><th>Hudud</th><th></th></tr></thead>
 <tbody id="corpusTbody"><tr><td colspan="6" style="text-align:center;padding:30px;color:var(--text-3);">Yuklanmoqda...</td></tr></tbody>
 </table>
 </div>
 <div class="pagination" id="corpusPagination"></div>
 </section>

 <!-- ============ PAGE: MUALLIF ============ -->
 <section class="page" id="page-muallif" data-title="Muallif">
 <div class="section-block-head reveal-el" style="text-align:center;max-width:none;">
 <span class="eyebrow"><i class="fas fa-users"></i> Ilmiy jamoa</span>
 <h2 class="section-title">Muallif va ilmiy rahbar</h2>
 </div>
 <div class="grid grid-2 reveal-el" style="max-width:720px;margin:0 auto 36px;">
 <div class="profile-card">
 <div class="avatar">ZN</div>
 <h4>Zaripboyeva Nafosat Maratovna</h4>
 <div class="role">Tadqiqotchi &middot; Filologiya fanlari bo‘yicha falsafa doktori (PhD) izlanuvchisi</div>
 <p>10.00.11 — Amaliy va kompyuter lingvistikasi yo‘nalishi. Mirzo Ulug‘bek nomidagi O‘zbekiston Milliy universiteti, Kompyuter lingvistikasi va amaliy tilshunoslik kafedrasi.</p>
 </div>
 <div class="profile-card">
 <div class="avatar" style="background:linear-gradient(135deg,#3d2b7a,#6d28d9 45%,#c026a3);">RS</div>
 <h4>R.R. Sayfullayeva</h4>
 <div class="role">Ilmiy rahbar</div>
 <p>Filologiya fanlari doktori, professor. Mirzo Ulug‘bek nomidagi O‘zbekiston Milliy universiteti.</p>
 </div>
 </div>
 <div class="reveal-el" style="max-width:620px;margin:0 auto;">
 <div class="cite-box">
 Zaripboyeva, N. M. (2026). <em>Media diskursdagi gender stereotiplarning sotsiopragmatik xususiyatlari (media statuslar va media postlar tahlilida)</em>
 [Falsafa doktori (PhD) dissertatsiyasi, 10.00.11 — Amaliy va kompyuter lingvistikasi]. Mirzo Ulug‘bek nomidagi O‘zbekiston Milliy universiteti. Ilmiy rahbar: R.R. Sayfullayeva.
 <div><button class="btn btn-sm btn-outline" id="copyCite" style="margin-top:13px;"><i class="fas fa-copy"></i> Iqtibosni nusxalash</button></div>
 </div>
 </div>
 <div class="reveal-el" style="max-width:620px;margin:34px auto 0;text-align:center;color:var(--text-3);font-size:12.5px;">
 Mirzo Ulug‘bek nomidagi O‘zbekiston Milliy universiteti &middot; Kompyuter lingvistikasi va amaliy tilshunoslik kafedrasi &middot; Toshkent, O‘zbekiston
 </div>
 </section>

 </main>

 <footer class="appfoot">
 <span>&copy; <span id="yearNow">2026</span> GenderDiskurs.uz — Barcha huquqlar himoyalangan.</span>
 <span style="display:flex;gap:14px;">
 <a href="#/tadqiqot" data-nav="tadqiqot">Tadqiqot</a>
 <a href="#/korpus" data-nav="korpus">Korpus</a>
 <a href="#/muallif" data-nav="muallif">Muallif</a>
 </span>
 </footer>
 </div>
</div>

<div class="modal-overlay" id="detailModal">
 <div class="modal-box">
 <div class="modal-head">
 <h3><i class="fas fa-microscope" style="color:var(--primary);"></i> Sotsiopragmatik tahlil natijasi</h3>
 <button class="icon-btn" id="closeModal"><i class="fas fa-times"></i></button>
 </div>
 <div class="modal-body" id="modalBody"></div>
 </div>
</div>

<script>
const API_URL = '/api/discourses';
const state = { data: [], feedPage: 1, feedPerPage: 9, corpusPage: 1, corpusPerPage: 12, loaded: false };
let lineChart, doughnutChart, genderChart, regionChart;

document.getElementById('yearNow').textContent = new Date().getFullYear();

/* ---------- helpers ---------- */
function escapeHtml(str){
 return String(str == null ? '' : str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
}
function safeUrl(u){ u = String(u||'').trim(); return /^https?:\/\//i.test(u) ? u : '#'; }
function plainText(raw){ var s = String(raw||''); var i = s.indexOf('\n\nManba:'); return (i===-1? s : s.substring(0,i)).trim(); }
function extractMeta(raw){
 var s = String(raw||''); var i = s.indexOf('\n\nManba:'); var tail = i===-1? '' : s.substring(i);
 var l = tail.match(/Manba:\s*(\S+)/); var m = tail.match(/Media:\s*(\S+)/);
 return { link: l? l[1] : '', media: m? m[1] : '' };
}
function normalizeRecord(p){
 var content = p.content || p.text || '';
 var meta = extractMeta(content);
 var created = p.created_at ? new Date(p.created_at) : new Date();
 return {
 id: p.id,
 created_at: isNaN(created.getTime()) ? String(p.created_at||'') : created.toLocaleString('uz-UZ'),
 ts: isNaN(created.getTime()) ? 0 : created.getTime(),
 source: p.source_platform || p.source || 'Noma\'lum',
 text: content,
 content: content,
 stereotype: p.stereotype || "Yo'q",
 sentiment: p.sentiment || 'Neytral',
 intent: p.pragmatic_act || p.intent || "Ma'lumot",
 explicit: p.explicit || 'Aniqlanmadi',
 implicit: p.implicit || 'Aniqlanmadi',
 gender_focus: p.gender_focus || p.gender || 'Aniqlanmadi',
 region: (p.region && p.region !== 'Aniqlanmadi') ? p.region : 'Toshkent',
 confidence: parseInt(p.confidence) || 95,
 link: (p.link && p.link !== '#') ? p.link : meta.link || '#',
 videoUrl: p.videoUrl || meta.media || '',
 pending: p.explicit === 'TAHLIL_KUTILMOQDA'
 };
}
function sourceIcon(src){
 var s = String(src||'').toLowerCase();
 if(s.includes('insta')) return {icon:'fab fa-instagram', style:'background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);color:#fff;border:none;'};
 if(s.includes('face')) return {icon:'fab fa-facebook', style:'background:#1877f2;color:#fff;border:none;'};
 if(s.includes('tele')) return {icon:'fab fa-telegram', style:'background:#229ED9;color:#fff;border:none;'};
 if(s.includes('twit') || s.includes('(x)')) return {icon:'fab fa-x-twitter', style:''};
 return {icon:'fas fa-newspaper', style:''};
}
function sentimentTag(sent){
 var s = String(sent||'').toLowerCase();
 if(s.includes('ijobiy')) return 'tag tag-success';
 if(s.includes('salbiy')) return 'tag tag-danger';
 return 'tag tag-gray';
}
function showToast(msg, type){
 var c = document.getElementById('toastContainer');
 var t = document.createElement('div'); t.className = 'toast';
 t.style.borderLeftColor = type==='error' ? 'var(--danger)' : 'var(--success)';
 t.innerHTML = '<i class="fas ' + (type==='error'?'fa-circle-exclamation':'fa-circle-check') + '" style="color:' + (type==='error'?'var(--danger)':'var(--success)') + '"></i><span>' + escapeHtml(msg) + '</span>';
 c.appendChild(t); setTimeout(function(){ t.remove(); }, 4500);
}

/* ---------- data load ---------- */
async function loadCorpus(){
 try{
 const res = await fetch(API_URL, { headers: { 'Accept':'application/json' } });
 if(res.ok){
 let data = await res.json();
 let items = Array.isArray(data) ? data : (data.data || []);
 state.data = items.map(normalizeRecord).filter(function(d){ return !d.pending; });
 }
 }catch(e){ /* backend hali ulanmagan bo'lishi mumkin */ }
 state.loaded = true;
 populateFilters();
 renderHeroStats();
 renderFeed();
 renderCorpusTable();
 if(currentPage==='statistika') renderStats();
}
function populateFilters(){
 var sources = Array.from(new Set(state.data.map(function(d){ return d.source; }))).sort();
 ['feedSource','corpusSource'].forEach(function(id){
 var sel = document.getElementById(id);
 var current = sel.value;
 sel.innerHTML = '<option value="">Barcha manbalar</option>' + sources.map(function(s){ return '<option value="'+escapeHtml(s)+'">'+escapeHtml(s)+'</option>'; }).join('');
 sel.value = current;
 });
}

/* ---------- hero counters ---------- */
function animateCount(el, to, suffix){
 var from = 0, steps = 36, i = 0;
 suffix = suffix || '';
 var timer = setInterval(function(){
 i++; var val = Math.round(from + (to-from) * (i/steps));
 el.textContent = val + suffix;
 if(i>=steps){ el.textContent = to + suffix; clearInterval(timer); }
 }, 22);
}
function renderHeroStats(){
 var total = state.data.length;
 var ste = state.data.filter(function(d){ return d.stereotype && d.stereotype.toLowerCase() !== "yo'q"; }).length;
 var regions = new Set(state.data.map(function(d){ return d.region; })).size;
 var conf = total ? Math.round(state.data.reduce(function(s,d){ return s+d.confidence; },0)/total) : 0;
 animateCount(document.getElementById('heroTotal'), total);
 animateCount(document.getElementById('heroStereo'), ste);
 animateCount(document.getElementById('heroRegions'), regions);
 animateCount(document.getElementById('heroConf'), conf, '%');
}

/* ---------- feed ---------- */
function filteredFeed(){
 var q = (document.getElementById('feedSearch').value||'').toLowerCase();
 var src = document.getElementById('feedSource').value;
 var sent = document.getElementById('feedSentiment').value;
 return state.data.filter(function(d){
 if(q && plainText(d.text).toLowerCase().indexOf(q)===-1) return false;
 if(src && d.source!==src) return false;
 if(sent && d.sentiment!==sent) return false;
 return true;
 });
}
function renderFeed(){
 var grid = document.getElementById('feedGrid');
 var pag = document.getElementById('feedPagination');
 var items = filteredFeed();
 if(!state.data.length){
 grid.innerHTML = '<div class="empty-state" style="grid-column:1/-1;"><i class="fas fa-satellite-dish"></i><h4 style="margin:0 0 8px;">Hozircha ma\'lumot yo‘q</h4><p style="margin:0;">Backend (/api/discourses) ulangach, tahlil qilingan media matnlar shu yerda jonli chiqadi.</p></div>';
 pag.innerHTML = ''; return;
 }
 if(!items.length){
 grid.innerHTML = '<div class="empty-state" style="grid-column:1/-1;"><i class="fas fa-magnifying-glass"></i><h4 style="margin:0 0 8px;">Hech narsa topilmadi</h4><p style="margin:0;">Qidiruv yoki filtrni o‘zgartirib ko‘ring.</p></div>';
 pag.innerHTML = ''; return;
 }
 var totalPages = Math.ceil(items.length / state.feedPerPage);
 if(state.feedPage > totalPages) state.feedPage = totalPages;
 if(state.feedPage < 1) state.feedPage = 1;
 var start = (state.feedPage-1)*state.feedPerPage;
 var page = items.slice(start, start+state.feedPerPage);

 grid.innerHTML = page.map(function(p){
 var meta = extractMeta(p.text);
 var link = safeUrl(p.link!=='#' ? p.link : meta.link);
 var media = safeUrl(p.videoUrl || meta.media);
 var isVideo = /\.(mp4|webm|ogg)(\?|$)/i.test(media) || media.indexOf('video')!==-1;
 var si = sourceIcon(p.source);
 var mediaHtml = media!=='#'
 ? (isVideo ? '<video controls src="'+escapeHtml(media)+'"></video>' : '<img src="'+escapeHtml(media)+'" alt="" loading="lazy">')
 : '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:#555;background:var(--surface-2);"><i class="fas fa-file-lines" style="font-size:30px;"></i></div>';
 var isStereo = p.stereotype && p.stereotype.toLowerCase()!=="yo'q";
 return '<div class="post-card">'
 + '<div class="post-media">'+mediaHtml+'</div>'
 + '<div class="post-body">'
 + '<div class="post-top"><span class="src-badge" style="'+si.style+'"><i class="'+si.icon+'"></i>'+escapeHtml(p.source)+'</span><span class="post-date">'+escapeHtml(p.created_at)+'</span></div>'
 + '<p class="post-text">'+escapeHtml(plainText(p.text))+'</p>'
 + '<div class="post-tags">'
 + '<span class="'+(isStereo?'tag tag-danger':'tag tag-success')+'"><i class="fas fa-venus-mars"></i> '+escapeHtml(p.stereotype)+'</span>'
 + '<span class="'+sentimentTag(p.sentiment)+'">'+escapeHtml(p.sentiment)+'</span>'
 + '<span class="tag tag-info"><i class="fas fa-map-pin"></i> '+escapeHtml(p.region)+'</span>'
 + '</div>'
 + '<div class="post-foot">'
 + '<span class="link-btn" onclick="openDetail(\''+p.id+'\')"><i class="fas fa-microscope"></i> Tahlilni ko‘rish</span>'
 + (link!=='#' ? '<a class="link-btn" href="'+escapeHtml(link)+'" target="_blank" rel="noopener"><i class="fas fa-arrow-up-right-from-square"></i> Manba</a>' : '')
 + '</div></div></div>';
 }).join('');

 pag.innerHTML = totalPages>1 ? (
 '<button class="btn btn-outline btn-sm" onclick="changeFeedPage(-1)" '+(state.feedPage===1?'disabled':'')+'><i class="fas fa-chevron-left"></i></button>'
 + '<span>'+state.feedPage+' / '+totalPages+'</span>'
 + '<button class="btn btn-outline btn-sm" onclick="changeFeedPage(1)" '+(state.feedPage===totalPages?'disabled':'')+'><i class="fas fa-chevron-right"></i></button>'
 ) : '';
}
function changeFeedPage(dir){ state.feedPage += dir; renderFeed(); document.getElementById('pageViewport').scrollTo({top:0,behavior:'smooth'}); }
['feedSearch','feedSource','feedSentiment'].forEach(function(id){
 document.getElementById(id).addEventListener('input', function(){ state.feedPage=1; renderFeed(); });
});
document.getElementById('feedRefresh').addEventListener('click', function(){
 this.querySelector('i').classList.add('fa-spin');
 var btn = this;
 loadCorpus().then(function(){ btn.querySelector('i').classList.remove('fa-spin'); showToast('Ma\'lumotlar yangilandi', 'success'); });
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

/* ---------- stats & charts ---------- */
function renderStats(){
 var total = state.data.length;
 var ste = state.data.filter(function(d){ return d.stereotype.toLowerCase()!=="yo'q"; }).length;
 var pos = state.data.filter(function(d){ return d.sentiment.toLowerCase().includes('ijobiy'); }).length;
 var neg = state.data.filter(function(d){ return d.sentiment.toLowerCase().includes('salbiy'); }).length;
 var neu = Math.max(0, total-pos-neg);
 var conf = total ? Math.round(state.data.reduce(function(s,d){ return s+d.confidence; },0)/total) : 0;

 document.getElementById('statTotal').textContent = total;
 document.getElementById('statStereo').textContent = ste;
 document.getElementById('statPosNeg').textContent = pos + ' / ' + neg;
 document.getElementById('statConf').textContent = conf + '%';

 var isDark = document.documentElement.getAttribute('data-theme')==='dark';
 Chart.defaults.color = isDark ? '#b3aacf' : '#5f5877';
 Chart.defaults.borderColor = isDark ? '#2b2444' : '#e4e0f3';

 if(lineChart) lineChart.destroy();
 lineChart = new Chart(document.getElementById('lineChart').getContext('2d'), {
 type:'line',
 data:{ labels:['3 kun oldin','2 kun oldin','Kecha','Bugun'],
 datasets:[{ label:'Tahlillar', data:[0, Math.max(0,total-2), Math.max(0,total-1), total], borderColor:'#6d28d9', backgroundColor:'rgba(109,40,217,.12)', fill:true, tension:.35 }] },
 options:{ responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}} }
 });

 if(doughnutChart) doughnutChart.destroy();
 doughnutChart = new Chart(document.getElementById('doughnutChart').getContext('2d'), {
 type:'doughnut',
 data:{ labels:['Ijobiy','Neytral','Salbiy'], datasets:[{ data:[pos||0, neu||1, neg||0], backgroundColor:['#0f9d70','#d18a1a','#e0304a'], borderWidth:0 }] },
 options:{ responsive:true, maintainAspectRatio:false }
 });

 if(genderChart) genderChart.destroy();
 var gData = ['Erkak','Ayol','Ikkalasi'].map(function(g){ return state.data.filter(function(d){ return d.gender_focus===g; }).length; });
 genderChart = new Chart(document.getElementById('genderChart').getContext('2d'), {
 type:'pie',
 data:{ labels:['Erkak','Ayol','Ikkalasi'], datasets:[{ data:gData.some(function(v){return v>0;})?gData:[1,1,1], backgroundColor:['#4f46e5','#db2777','#8b5cf6'], borderWidth:0 }] },
 options:{ responsive:true, maintainAspectRatio:false }
 });

 if(regionChart) regionChart.destroy();
 var regCount = {};
 state.data.forEach(function(d){ regCount[d.region] = (regCount[d.region]||0)+1; });
 regionChart = new Chart(document.getElementById('regionChart').getContext('2d'), {
 type:'bar',
 data:{ labels:Object.keys(regCount), datasets:[{ label:'Postlar soni', data:Object.values(regCount), backgroundColor:'#6d28d9', borderRadius:6 }] },
 options:{ responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}}, scales:{ y:{ beginAtZero:true } } }
 });

 var cvs = document.getElementById('wordCloudCanvas');
 var freq = {};
 state.data.forEach(function(d){
 plainText(d.text).toLowerCase().replace(/[^\p{L}\s'’]/gu,' ').split(/\s+/).forEach(function(w){
 if(w.length>3) freq[w] = (freq[w]||0)+1;
 });
 });
 var words = Object.entries(freq).sort(function(a,b){ return b[1]-a[1]; }).slice(0,40);
 if(words.length && typeof WordCloud==='function' && cvs && cvs.offsetWidth){
 cvs.width = cvs.offsetWidth; cvs.height = cvs.offsetHeight;
 WordCloud(cvs, { list:words, weightFactor:10, color: function(){ return ['#6d28d9','#db2777','#4f46e5','#0ea5c9','#0f9d70'][Math.floor(Math.random()*5)]; }, backgroundColor:'transparent', fontFamily:'Inter' });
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
 if(!state.data.length){
 tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:34px;color:var(--text-3);">Hozircha ma\'lumot yo‘q. Backend ulangach korpus shu yerda ko‘rinadi.</td></tr>';
 pag.innerHTML=''; return;
 }
 if(!items.length){
 tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:34px;color:var(--text-3);">Hech qanday mos yozuv topilmadi.</td></tr>';
 pag.innerHTML=''; return;
 }
 var totalPages = Math.ceil(items.length/state.corpusPerPage);
 if(state.corpusPage>totalPages) state.corpusPage = totalPages;
 if(state.corpusPage<1) state.corpusPage = 1;
 var start = (state.corpusPage-1)*state.corpusPerPage;
 var page = items.slice(start, start+state.corpusPerPage);

 tbody.innerHTML = page.map(function(item){
 var clean = plainText(item.text);
 var short = clean.length>60 ? clean.substring(0,60)+'…' : clean;
 var isStereo = item.stereotype.toLowerCase()!=="yo'q";
 return '<tr onclick="openDetail(\''+item.id+'\')">'
 + '<td><div style="font-size:11px;color:var(--text-3);margin-bottom:3px;">'+escapeHtml(item.created_at)+'</div><strong>'+escapeHtml(item.source)+'</strong></td>'
 + '<td>'+escapeHtml(short)+'</td>'
 + '<td><span class="'+(isStereo?'tag tag-danger':'tag tag-success')+'">'+escapeHtml(item.stereotype)+'</span></td>'
 + '<td><span class="'+sentimentTag(item.sentiment)+'">'+escapeHtml(item.sentiment)+'</span></td>'
 + '<td><strong style="color:var(--primary);">'+escapeHtml(item.region)+'</strong></td>'
 + '<td><span class="row-icon" title="Batafsil"><i class="fas fa-eye"></i></span></td>'
 + '</tr>';
 }).join('');

 pag.innerHTML = totalPages>1 ? (
 '<button class="btn btn-outline btn-sm" onclick="changeCorpusPage(-1)" '+(state.corpusPage===1?'disabled':'')+'><i class="fas fa-chevron-left"></i></button>'
 + '<span>'+state.corpusPage+' / '+totalPages+' ('+items.length+' ta yozuv)</span>'
 + '<button class="btn btn-outline btn-sm" onclick="changeCorpusPage(1)" '+(state.corpusPage===totalPages?'disabled':'')+'><i class="fas fa-chevron-right"></i></button>'
 ) : '<span style="font-size:12px;color:var(--text-3);">Jami: '+items.length+' ta yozuv</span>';
}
function changeCorpusPage(dir){ state.corpusPage += dir; renderCorpusTable(); }
['corpusSearch','corpusSource','corpusSentiment'].forEach(function(id){
 document.getElementById(id).addEventListener('input', function(){ state.corpusPage=1; renderCorpusTable(); });
});

/* ---------- export ---------- */
function csvCell(v){ return '"' + String(v==null?'':v).replace(/"/g,'""') + '"'; }
document.getElementById('exportCsv').addEventListener('click', function(){
 if(!state.data.length) return showToast('Eksport uchun ma\'lumot yo‘q', 'error');
 var csv = '﻿Sana,Manba,Matn,Stereotip,Sentiment,Hudud\n' + state.data.map(function(i){
 return [i.created_at, i.source, plainText(i.text), i.stereotype, i.sentiment, i.region].map(csvCell).join(',');
 }).join('\n');
 var a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([csv],{type:'text/csv;charset=utf-8'})); a.download = 'gender_korpus.csv'; a.click();
});
document.getElementById('exportXlsx').addEventListener('click', function(){
 if(!state.data.length || typeof XLSX==='undefined') return showToast('Eksport uchun ma\'lumot yo‘q', 'error');
 var ws = XLSX.utils.json_to_sheet(state.data.map(function(i){ return {Sana:i.created_at, Manba:i.source, Matn:plainText(i.text), Stereotip:i.stereotype, Sentiment:i.sentiment, Hudud:i.region}; }));
 var wb = XLSX.utils.book_new(); XLSX.utils.book_append_sheet(wb, ws, 'Media Korpus'); XLSX.writeFile(wb, 'gender_korpus.xlsx');
});
document.getElementById('exportPdf').addEventListener('click', function(){
 if(!state.data.length || typeof window.jspdf==='undefined') return showToast('Eksport uchun ma\'lumot yo‘q', 'error');
 var doc = new window.jspdf.jsPDF();
 doc.text('GenderDiskurs.uz — Media Korpus Hisoboti', 14, 15);
 doc.autoTable({ startY:20, head:[['Sana','Manba','Stereotip','Sentiment','Hudud']], body: state.data.map(function(i){ return [i.created_at, i.source, i.stereotype, i.sentiment, i.region]; }) });
 doc.save('gender_hisobot.pdf');
});

/* ---------- citation copy ---------- */
document.getElementById('copyCite').addEventListener('click', function(){
 var text = "Zaripboyeva, N. M. (2026). Media diskursdagi gender stereotiplarning sotsiopragmatik xususiyatlari (media statuslar va media postlar tahlilida) [Falsafa doktori (PhD) dissertatsiyasi, 10.00.11 — Amaliy va kompyuter lingvistikasi]. Mirzo Ulug'bek nomidagi O'zbekiston Milliy universiteti.";
 if(navigator.clipboard){ navigator.clipboard.writeText(text).then(function(){ showToast('Iqtibos nusxalandi', 'success'); }); }
});

/* ---------- theme toggle ---------- */
function applyTheme(mode){
 document.documentElement.setAttribute('data-theme', mode);
 var btn = document.getElementById('themeToggle');
 btn.innerHTML = mode==='dark' ? '<i class="fas fa-sun"></i> <span>Kunduzgi rejim</span>' : '<i class="fas fa-moon"></i> <span>Tungi rejim</span>';
 try{ localStorage.setItem('gd_theme', mode); }catch(e){}
 if(state.loaded && currentPage==='statistika') renderStats();
}
(function initTheme(){
 var saved; try{ saved = localStorage.getItem('gd_theme'); }catch(e){}
 var mode = saved || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
 applyTheme(mode);
})();
document.getElementById('themeToggle').addEventListener('click', function(){
 applyTheme(document.documentElement.getAttribute('data-theme')==='dark' ? 'light' : 'dark');
});

/* ============ ROUTER — page-to-page navigation ============ */
var PAGES = ['home','tadqiqot','metodologiya','tahlil','statistika','korpus','muallif'];
var currentPage = 'home';
var pageViewport = document.getElementById('pageViewport');
var progressBar = document.getElementById('pageProgress');

function revealPage(pageEl){
 var els = pageEl.querySelectorAll('.reveal-el');
 els.forEach(function(el, i){
 el.classList.remove('in');
 void el.offsetWidth;
 el.style.transitionDelay = Math.min(i*45, 320) + 'ms';
 requestAnimationFrame(function(){ el.classList.add('in'); });
 });
}

function navigate(pageId, opts){
 opts = opts || {};
 if(PAGES.indexOf(pageId) === -1) pageId = 'home';
 var isSame = pageId === currentPage;
 if(isSame && !opts.force){ closeSidebarMobile(); return; }

 progressBar.classList.add('on');
 progressBar.style.width = '65%';

 var prevEl = document.getElementById('page-' + currentPage);
 var nextEl = document.getElementById('page-' + pageId);

 setTimeout(function(){
 if(prevEl) prevEl.classList.remove('active','p-enter');
 if(nextEl){
 nextEl.classList.add('active');
 void nextEl.offsetWidth;
 nextEl.classList.add('p-enter');
 revealPage(nextEl);
 }
 pageViewport.scrollTo({top:0, behavior:'instant' in document.documentElement.style ? 'instant' : 'auto'});
 currentPage = pageId;

 document.querySelectorAll('.sb-nav a').forEach(function(a){ a.classList.toggle('active', a.dataset.page===pageId); });
 var titleEl = nextEl ? nextEl.dataset.title : 'Bosh sahifa';
 document.getElementById('crumbTitle').textContent = titleEl;
 document.title = titleEl + ' — GenderDiskurs.uz';

 if(!opts.skipHash){ history.replaceState(null, '', '#/' + pageId); }

 progressBar.style.width = '100%';
 setTimeout(function(){ progressBar.classList.remove('on'); progressBar.style.width='0'; }, 260);

 if(pageId==='statistika' && state.loaded) renderStats();
 if(pageId==='tahlil' && state.loaded) renderFeed();
 if(pageId==='korpus' && state.loaded) renderCorpusTable();

 closeSidebarMobile();
 }, isSame ? 0 : 160);
}

document.querySelectorAll('[data-nav]').forEach(function(el){
 el.addEventListener('click', function(e){
 e.preventDefault();
 navigate(el.dataset.nav);
 });
});
document.querySelectorAll('.sb-nav a').forEach(function(a){
 a.addEventListener('click', function(e){
 e.preventDefault();
 navigate(a.dataset.page);
 });
});
window.addEventListener('hashchange', function(){
 var id = (location.hash || '#/home').replace('#/','');
 navigate(id, {skipHash:true});
});

/* segmented sub-tabs inside Tadqiqot page */
document.getElementById('tadqiqotTabs').addEventListener('click', function(e){
 var btn = e.target.closest('button[data-sub]');
 if(!btn) return;
 this.querySelectorAll('button').forEach(function(b){ b.classList.remove('active'); });
 btn.classList.add('active');
 document.querySelectorAll('#page-tadqiqot .subpage').forEach(function(s){ s.classList.remove('active'); });
 var target = document.getElementById('sub-' + btn.dataset.sub);
 if(target){ target.classList.add('active'); revealPage(target); }
});

/* ---------- mobile sidebar drawer ---------- */
var sidebar = document.getElementById('sidebar');
var mobileOverlay = document.getElementById('mobileOverlay');
function openSidebarMobile(){ sidebar.classList.add('open'); mobileOverlay.classList.add('open'); }
function closeSidebarMobile(){ sidebar.classList.remove('open'); mobileOverlay.classList.remove('open'); }
document.getElementById('navToggle').addEventListener('click', openSidebarMobile);
document.getElementById('sidebarClose').addEventListener('click', closeSidebarMobile);
mobileOverlay.addEventListener('click', closeSidebarMobile);

/* back-to-top (scrolls current page viewport) */
var backBtn = document.getElementById('backToTop');
pageViewport.addEventListener('scroll', function(){
 backBtn.style.opacity = pageViewport.scrollTop > 400 ? '1' : '.4';
});
backBtn.addEventListener('click', function(){ pageViewport.scrollTo({top:0, behavior:'smooth'}); });

/* strip marquee duplicate for seamless loop */
(function(){
 var track = document.getElementById('stripTrack');
 track.innerHTML += track.innerHTML;
})();

/* ---------- boot ---------- */
(function initRoute(){
 var id = (location.hash || '#/home').replace('#/','');
 if(PAGES.indexOf(id)===-1) id = 'home';
 currentPage = id;
 document.getElementById('page-' + id).classList.add('active','p-enter');
 document.querySelectorAll('.sb-nav a').forEach(function(a){ a.classList.toggle('active', a.dataset.page===id); });
 document.getElementById('crumbTitle').textContent = document.getElementById('page-' + id).dataset.title;
 revealPage(document.getElementById('page-' + id));
})();
loadCorpus();
window.addEventListener('resize', function(){ if(state.loaded && currentPage==='statistika') renderStats(); });
</script>
</body>
</html>
