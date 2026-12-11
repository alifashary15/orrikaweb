<style>
[x-cloak]{display:none!important}
:root{
  /* Palet pastel Orrika: teal, mint, sand, peach */
  --ink:#1C2B2B;--deep:#2F5E60;
  --pink:#F2B28C;   /* aksen utama = peach */
  --star:#E0875C;   /* peach lebih tua untuk bintang rating */
  --lime:#C8E6D6;   /* mint */
  --sky:#BEE4E6;    /* teal pastel */
  --rose:#F3CFB6;   /* peach muda */
  --butter:#E6D8BE; /* sand */
  --mint:#D6EBD0;--lav:#D5E3F0;--violet:#4F8A8D;
  --blush:#F1FAFA;--cream:#F8FCFA;
  --display:'Bricolage Grotesque','Figtree',ui-sans-serif,system-ui,sans-serif;
  --hard:5px 6px 0 var(--sh);
  /* variabel tema (berubah di mode gelap) */
  --fg:#1C2B2B;      /* teks di atas latar/permukaan */
  --paper:#ffffff;   /* permukaan kartu */
  --line:#1C2B2B;    /* warna border */
  --sh:#1C2B2B;      /* warna bayangan keras */
  --soft:rgba(28,43,43,.32);  /* garis putus-putus */
  --muted:rgba(28,43,43,.58); /* teks redup */
  --dot:rgba(28,43,43,.11);   /* pola titik latar */
}
html[data-theme="dark"]{
  color-scheme:dark;
  --blush:#0F1B1B;--cream:#172727;--paper:#1C2E2E;
  --fg:#EAF6F4;--line:#B9D6D3;--sh:#2C6A6D;
  --soft:rgba(234,246,244,.28);--muted:rgba(234,246,244,.62);--dot:rgba(234,246,244,.07);
}
html{scroll-behavior:smooth}
body{background-color:var(--blush);background-image:radial-gradient(var(--dot) 1.3px,transparent 1.4px);background-size:22px 22px;color:var(--fg);transition:background-color .25s,color .25s}
::selection{background:var(--lime);color:var(--ink)}
h1,h2,h3,h4{font-family:var(--display);letter-spacing:-.03em}
a:focus-visible,button:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible{outline:3px solid var(--violet);outline-offset:2px}

/* ---------- layout & tipografi ---------- */
.o-wrap{max-width:1152px;margin:0 auto;padding:0 16px}
.o-h1{font-family:var(--display);font-weight:800;letter-spacing:-.045em;line-height:.96;font-size:clamp(2.7rem,7.2vw,5.4rem)}
.o-h2{font-family:var(--display);font-weight:800;letter-spacing:-.04em;line-height:1;font-size:clamp(2rem,4.8vw,3.6rem)}
.o-lead{font-size:1.08rem;line-height:1.55;max-width:34rem;opacity:.85}
.o-eyebrow{display:inline-flex;align-items:center;gap:.55rem;font-size:.74rem;font-weight:800;letter-spacing:.09em;text-transform:uppercase}
.o-eyebrow::before{content:"";width:11px;height:11px;border-radius:50%;background:var(--pink);border:1.5px solid var(--line)}
.o-dark .o-eyebrow::before{background:var(--lime)}
.o-hl{display:inline-block;background:var(--lime);color:var(--ink);padding:.02em .2em .1em;border-radius:.22em;transform:rotate(-1.6deg);box-shadow:.07em .09em 0 var(--pink);line-height:1.02}
.o-hl.sky{background:var(--sky)}.o-hl.rose{background:var(--rose);box-shadow:.07em .09em 0 var(--sh)}
.o-outline{color:var(--cream);text-shadow:.045em .055em 0 var(--ink)}

/* ---------- navbar (pil melayang) ---------- */
.o-nav{position:sticky;top:0;z-index:40;display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:12px;padding:14px 18px;pointer-events:none}
.o-nav>*{pointer-events:auto}
.o-logo{display:inline-flex;align-items:center;gap:2px;justify-self:start;background:var(--deep);color:#fff;font-family:var(--display);font-weight:800;font-size:1.45rem;letter-spacing:-.05em;line-height:1;padding:.55rem 1.05rem .6rem;border-radius:999px}
.o-logo i{width:8px;height:8px;border-radius:50%;background:var(--pink);margin:-8px 0 0 2px;display:inline-block}
.o-navpill{display:flex;align-items:center;gap:1.6rem;background:var(--paper);border:2px solid var(--line);border-radius:999px;padding:.4rem .4rem .4rem 1.5rem;box-shadow:0 0 0 3px var(--paper),0 0 0 5px var(--line);font-weight:700;font-size:.94rem}
.o-navpill a.o-link{position:relative;white-space:nowrap}
.o-navpill a.o-link:hover::after,.o-navpill a.o-link.on::after{content:"";position:absolute;left:0;right:0;bottom:-4px;height:3px;border-radius:3px;background:var(--pink)}
.o-cta{display:inline-flex;align-items:center;gap:.7rem;background:var(--pink);color:var(--ink);border:2px solid var(--line);border-radius:999px;padding:.42rem .45rem .42rem 1.1rem;font-weight:800;white-space:nowrap;transition:transform .15s,box-shadow .15s}
.o-cta:hover{transform:translate(-1px,-2px);box-shadow:3px 4px 0 var(--sh)}
.o-ic{display:inline-grid;place-items:center;width:28px;height:28px;border-radius:50%;background:var(--ink);color:#fff;font-size:.8rem;line-height:1;flex:none}
.o-navright{display:flex;align-items:center;gap:10px;justify-self:end}
.o-navmobile{display:none}
@media(max-width:900px){
  .o-nav{grid-template-columns:auto 1fr;padding:10px 12px}
  .o-navpill{display:none}
  .o-navmobile{display:flex;gap:1.2rem;grid-column:1/-1;overflow-x:auto;background:var(--paper);border:2px solid var(--line);border-radius:999px;padding:.55rem 1.1rem;font-weight:700;font-size:.88rem;white-space:nowrap}
}

/* ---------- tombol, kartu, input ---------- */
.o-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:.62rem 1.25rem;border-radius:999px;border:2px solid var(--line);background:var(--deep);color:#fff;font-weight:800;font-size:.92rem;cursor:pointer;transition:transform .15s,box-shadow .15s;line-height:1.2}
.o-btn:hover{transform:translate(-1px,-2px);box-shadow:3px 4px 0 var(--pink)}
.o-btn.alt{background:var(--pink);color:var(--ink)}.o-btn.alt:hover{box-shadow:3px 4px 0 var(--sh)}
.o-btn.ghost{background:var(--paper);color:var(--fg)}.o-btn.ghost:hover{box-shadow:3px 4px 0 var(--sh)}
.o-btn.lime{background:var(--lime);color:var(--ink)}.o-btn.lime:hover{box-shadow:3px 4px 0 var(--sh)}
.o-btn.danger{background:#FFD3D3;color:#7d1a2b}.o-btn.danger:hover{box-shadow:3px 4px 0 var(--sh)}
.o-btn:disabled{opacity:.45;cursor:not-allowed;transform:none;box-shadow:none}
.o-btn .o-ic{background:var(--pink);color:var(--ink);width:24px;height:24px;margin-right:-.5rem}
.o-btn.ghost .o-ic,.o-btn.lime .o-ic{background:var(--ink);color:#fff}
.o-card{background:var(--paper);border:2px solid var(--line);border-radius:26px;box-shadow:var(--hard)}
a.o-card{transition:transform .15s,box-shadow .15s}
a.o-card:hover{transform:translate(-2px,-3px);box-shadow:8px 10px 0 var(--sh)}
.o-in{width:100%;border:2px solid var(--line);border-radius:16px;padding:.62rem .95rem;background:var(--cream);color:var(--fg)}
.o-in:focus{outline:none;background:var(--paper);box-shadow:3px 4px 0 var(--pink)}
select.o-in{padding-right:2rem}
.o-pill{background:var(--paper);border:1.5px solid var(--line);border-radius:999px;padding:.18rem .75rem;font-size:.74rem;font-weight:800;color:var(--fg)}
.o-iconbtn{position:relative;width:42px;height:42px;border-radius:50%;border:2px solid var(--line);background:var(--paper);display:grid;place-items:center;font-weight:800;transition:background .15s,transform .15s}
.o-iconbtn:hover{background:var(--lime);transform:translateY(-1px)}
.o-dot{position:absolute;top:-6px;right:-6px;min-width:20px;height:20px;padding:0 5px;border-radius:99px;background:var(--pink);color:var(--ink);font-size:11px;font-weight:800;display:grid;place-items:center;border:2px solid var(--line)}
.o-pop{position:absolute;right:0;top:calc(100% + 12px);width:330px;max-width:90vw;background:var(--paper);border:2px solid var(--line);border-radius:22px;box-shadow:var(--hard);overflow:hidden;z-index:60}
.o-pop-item{display:block;padding:.75rem 1rem;font-size:.88rem;border-top:1.5px dashed var(--soft)}
.o-pop-item:hover{background:var(--cream)}.o-pop-item.new{background:var(--lime);font-weight:800}
.o-pop-head{display:flex;justify-content:space-between;align-items:center;padding:.8rem 1rem}
.o-sep{border-top:1.5px dashed var(--soft)}.o-sep:first-child{border-top:0}
.o-flash{background:var(--lime);border:2px solid var(--line);border-radius:18px;padding:.75rem 1.1rem;margin-bottom:1rem;font-weight:700;box-shadow:3px 4px 0 var(--sh)}
.o-avatar{background:var(--sky);border:2px solid var(--line);border-radius:50%;display:grid;place-items:center;font-weight:800}
.o-avatar-xl{width:88px;height:88px;border-radius:50%;border:2px solid var(--line);background:var(--pink);color:var(--ink);font-family:var(--display);font-weight:800;font-size:2.4rem;display:grid;place-items:center;box-shadow:3px 4px 0 var(--sh)}

/* ---------- warna cover (pengganti gradien) ---------- */
.o-g1{background:var(--sky)}.o-g2{background:var(--rose)}.o-g3{background:var(--lime)}
.o-g4{background:var(--butter)}.o-g5{background:var(--mint)}.o-g6{background:var(--lav)}

/* ---------- badge status ---------- */
.o-badge{display:inline-block;padding:.18rem .75rem;border-radius:999px;border:1.5px solid var(--line);font-size:.74rem;font-weight:800}
.o-b-pending{background:var(--butter)}.o-b-awaiting_payment{background:var(--rose)}
.o-b-in_progress,.o-b-revision{background:var(--sky)}.o-b-review{background:var(--lime)}
.o-b-completed{background:var(--mint)}.o-b-rejected,.o-b-cancelled{background:#FFD3D3}.o-b-refunded{background:var(--lav)}

/* ---------- tracker pesanan ---------- */
.o-steps{display:flex;gap:8px;flex-wrap:wrap}
.o-step{flex:1;min-width:92px;text-align:center;font-size:.74rem;font-weight:800;padding:.55rem .3rem;border-radius:16px;background:var(--paper);color:var(--muted);border:2px dashed var(--soft)}
.o-step span{display:block;width:24px;height:24px;margin:0 auto 3px;line-height:20px;border-radius:50%;background:var(--blush);border:2px solid var(--soft);font-size:.72rem}
.o-step.on{background:var(--lime);color:var(--ink);border:2px solid var(--line)}
.o-step.on span{background:var(--ink);color:#fff;border-color:var(--ink)}
.o-stage{margin-top:.9rem;padding:.95rem 1.05rem;border-radius:18px;border:2px dashed var(--line)}
.o-stage-none{background:var(--butter)}.o-stage-final{background:var(--mint);border-style:solid}

/* ---------- rating, galeri ---------- */
.o-star{color:var(--star);letter-spacing:1px}.o-star-off{color:#cfe3e2}
.o-gal{aspect-ratio:1/1;border:2px solid var(--line);border-radius:20px;background-size:cover;background-position:center;position:relative;overflow:hidden;display:block;transition:transform .15s,box-shadow .15s}
a.o-gal:hover{transform:translate(-2px,-2px) rotate(-1deg);box-shadow:5px 6px 0 var(--sh)}
.o-gal span{position:absolute;left:0;right:0;bottom:0;padding:.4rem .7rem;font-size:.74rem;font-weight:800;background:var(--paper);border-top:2px solid var(--line)}

/* ---------- chat ---------- */
.o-chat-btn{width:60px;height:60px;border-radius:50%;border:2px solid var(--line);background:var(--pink);color:var(--ink);font-size:25px;box-shadow:4px 5px 0 var(--sh);position:relative;transition:transform .15s}
.o-chat-btn:hover{transform:translate(-1px,-2px)}
.o-chat{position:absolute;right:0;bottom:74px;width:350px;max-width:calc(100vw - 32px);height:470px;max-height:70vh;background:var(--paper);border:2px solid var(--line);border-radius:26px;box-shadow:var(--hard);display:flex;flex-direction:column;overflow:hidden}
.o-chat-h{padding:.85rem 1rem;background:var(--sky);border-bottom:2px solid var(--line);font-weight:800;display:flex;align-items:center;gap:.5rem}
.o-chat-row{border-bottom:1.5px dashed var(--soft)}.o-chat-row:hover{background:var(--cream)}
.o-chat-body{background:var(--cream)}
.o-msg{max-width:78%;padding:.5rem .85rem;border-radius:18px;font-size:.88rem;line-height:1.35;border:2px solid var(--line);word-break:break-word}
.o-msg.me{align-self:flex-end;background:var(--deep);color:#fff;border-bottom-right-radius:4px}
.o-msg.them{align-self:flex-start;background:var(--rose);color:var(--ink);border-bottom-left-radius:4px}
.o-msg small{display:block;font-size:.65rem;opacity:.7;margin-top:2px}

/* ---------- form ---------- */
input[type=file].o-in{padding:.5rem .8rem;border:2px dashed var(--line);background:var(--cream);color:var(--muted);font-size:.85rem;cursor:pointer;transition:background .15s}
input[type=file].o-in:hover{background:var(--paper)}
input[type=file].o-in::file-selector-button{font:inherit;font-weight:800;font-size:.85rem;background:var(--ink);color:#fff;border:2px solid var(--line);border-radius:999px;padding:.38rem 1rem;margin-right:.8rem;cursor:pointer}
input[type=checkbox],input[type=radio],input[type=range]{accent-color:var(--pink)}
.o-choice{display:block;border:2px solid var(--line);border-radius:18px;padding:.8rem;text-align:center;font-size:.88rem;background:var(--paper);transition:background .15s,box-shadow .15s}
.o-choice.on{background:var(--lime);box-shadow:3px 4px 0 var(--sh);font-weight:800}

/* ---------- filter jelajah (fun) ---------- */
.o-fpanel{position:relative;background:var(--paper);border:2px solid var(--line);border-radius:30px;box-shadow:var(--hard);padding:1.3rem 1.4rem 1.5rem;margin-bottom:1.6rem}
.o-fsearch{display:flex;gap:.7rem;flex-wrap:wrap}
.o-fsearch-in{position:relative;flex:1 1 260px}
.o-fsearch-in>span{position:absolute;left:1.05rem;top:50%;transform:translateY(-50%);font-size:1.05rem;pointer-events:none}
.o-fsearch-in .o-in{border-radius:999px;padding:.78rem 1.2rem .78rem 2.8rem;font-weight:600;background:var(--cream)}
.o-flabel{font-family:var(--display);font-weight:800;font-size:1rem;letter-spacing:-.02em;margin:1.2rem 0 .6rem}
.o-fchips{display:flex;flex-wrap:wrap;gap:.6rem;align-items:center}
.o-fchip{position:relative;cursor:pointer}
.o-fchip input{position:absolute;inset:0;opacity:0;cursor:pointer;margin:0}
.o-fchip span,.o-fchip-btn{display:inline-block;padding:.45rem 1.05rem;border:2px solid var(--line);border-radius:999px;background:var(--paper);font-weight:800;font-size:.88rem;box-shadow:2px 3px 0 var(--sh);transition:transform .15s,box-shadow .15s,background .15s;white-space:nowrap}
.o-fchips .o-fchip:nth-child(6n+1) span{background:var(--sky)}
.o-fchips .o-fchip:nth-child(6n+2) span{background:var(--lime)}
.o-fchips .o-fchip:nth-child(6n+3) span{background:var(--rose)}
.o-fchips .o-fchip:nth-child(6n+4) span{background:var(--butter)}
.o-fchips .o-fchip:nth-child(6n+5) span{background:var(--lav)}
.o-fchips .o-fchip:nth-child(6n+6) span{background:var(--mint)}
.o-fchips .o-fchip:nth-child(odd) span{transform:rotate(-1.6deg)}
.o-fchips .o-fchip:nth-child(even) span{transform:rotate(1.2deg)}
.o-fchips.plain .o-fchip span{background:var(--paper);transform:none}
.o-fchip:hover span,.o-fchip-btn:hover{transform:translateY(-3px) rotate(0)!important;box-shadow:3px 5px 0 var(--sh)}
.o-fchips .o-fchip input:checked+span{background:var(--deep);color:#fff;box-shadow:3px 4px 0 var(--pink);transform:rotate(0)}
.o-fchip input:checked+span::after{content:" ✓"}
.o-fchip input:focus-visible+span{outline:3px solid var(--violet);outline-offset:2px}
.o-fchip-btn{cursor:pointer;border-style:dashed;background:var(--cream)}
.o-fchip-btn.on{background:var(--pink);border-style:solid}
.o-fprice{margin-top:1rem;max-width:30rem;background:var(--cream);border:2px dashed var(--line);border-radius:22px;padding:1rem 1.2rem}
.o-range{-webkit-appearance:none;appearance:none;width:100%;height:16px;border:2px solid var(--line);border-radius:99px;background:linear-gradient(90deg,var(--pink) var(--p,100%),var(--paper) var(--p,100%));outline:none;cursor:pointer}
.o-range::-webkit-slider-thumb{-webkit-appearance:none;appearance:none;width:28px;height:28px;border-radius:50%;background:var(--lime);border:2px solid var(--line);box-shadow:2px 3px 0 var(--sh);cursor:grab}
.o-range::-moz-range-thumb{width:24px;height:24px;border-radius:50%;background:var(--lime);border:2px solid var(--line);box-shadow:2px 3px 0 var(--sh);cursor:grab}
.o-count{font-weight:700;font-size:.95rem;margin-bottom:.9rem}
.o-count b{font-family:var(--display);font-size:1.4rem;letter-spacing:-.03em}
.o-btn.alt .o-ic{background:var(--ink);color:#fff}

/* ---------- beranda ---------- */
.o-hero{display:grid;grid-template-columns:1.15fr .85fr;gap:2rem;align-items:center;padding:2.2rem 0 1rem}
.o-chips{display:flex;flex-wrap:wrap;gap:.5rem;margin-top:1.4rem}
.o-chip{background:var(--paper);border:1.5px solid var(--line);border-radius:999px;padding:.3rem .9rem;font-size:.82rem;font-weight:700;transition:background .15s}
.o-chip:hover{background:var(--lime)}
.o-stats{display:flex;flex-wrap:wrap;gap:2rem;margin-top:1.8rem}
.o-stats b{display:block;font-family:var(--display);font-size:2rem;font-weight:800;letter-spacing:-.04em;line-height:1}
.o-stats span{font-size:.8rem;font-weight:700;opacity:.7}
.o-stack{position:relative;height:430px}
.o-sticker{position:absolute;border:2px solid var(--line);border-radius:28px;padding:1.1rem 1.25rem;box-shadow:var(--hard)}
.o-sticker b{display:block;font-family:var(--display);font-size:1.5rem;font-weight:800;letter-spacing:-.04em;line-height:1.05}
.o-sticker small{display:block;margin-top:.35rem;font-weight:700;font-size:.8rem}
.o-sticker.a{background:var(--rose);left:2%;top:4%;width:62%;transform:rotate(-5deg)}
.o-sticker.b{background:var(--lime);right:0;top:30%;width:60%;transform:rotate(4deg);z-index:2}
.o-sticker.c{background:var(--sky);left:8%;bottom:2%;width:58%;transform:rotate(-2deg);z-index:3}
.o-sticker .o-pill{display:inline-block;margin-bottom:.6rem}
.o-spark{position:absolute;font-size:2.4rem;line-height:1;color:var(--pink);animation:o-spin 9s linear infinite}
.o-spark.s1{right:6%;top:2%}.o-spark.s2{left:0;bottom:30%;color:var(--violet);font-size:1.8rem}
@keyframes o-spin{to{transform:rotate(360deg)}}
@media(max-width:860px){.o-hero{grid-template-columns:1fr}.o-stack{height:340px}}

.o-ribbons{position:relative;height:170px;overflow:hidden;margin:2rem 0}
.o-ribbon{position:absolute;left:-6%;width:112%;overflow:hidden;white-space:nowrap;padding:.8rem 0}
.o-ribbon.lime{background:var(--lime);transform:rotate(2.2deg);top:70px;border-block:2px solid var(--line)}
.o-ribbon.ink{background:var(--deep);color:#fff;transform:rotate(-2deg);top:36px;z-index:2}
.o-track{display:inline-flex;gap:1.5rem;align-items:center;font-family:var(--display);font-weight:800;font-size:1.7rem;letter-spacing:-.02em;text-transform:uppercase;animation:o-marq 30s linear infinite}
.o-ribbon.lime .o-track{animation-direction:reverse;animation-duration:36s}
.o-track em{font-style:normal;color:var(--pink)}.o-ribbon.lime .o-track em{color:var(--ink)}
@keyframes o-marq{to{transform:translateX(-50%)}}
@media(prefers-reduced-motion:reduce){.o-track,.o-spark{animation:none}html{scroll-behavior:auto}}

.o-dark{background:var(--deep);color:var(--cream);border-radius:46px;margin:0 8px;padding:4.5rem 0 4rem}
.o-steps4{display:grid;grid-template-columns:repeat(4,1fr);gap:1.1rem;margin-top:2.4rem}
.o-sc{border:2px solid var(--line);border-radius:30px;padding:1.3rem;color:var(--ink);box-shadow:6px 7px 0 var(--pink);min-height:250px;display:flex;flex-direction:column}
.o-sc .num{width:48px;height:48px;border-radius:50%;background:var(--ink);color:#fff;display:grid;place-items:center;font-family:var(--display);font-weight:800;font-size:1.3rem}
.o-sc h3{font-size:1.5rem;font-weight:800;line-height:1.05;margin-top:1.4rem}
.o-sc p{font-size:.9rem;margin-top:.6rem;line-height:1.45}
.o-sc .o-pill{margin-left:auto;align-self:flex-start}
.o-sc .top{display:flex;align-items:flex-start}
@media(max-width:1000px){.o-steps4{grid-template-columns:repeat(2,1fr)}}
@media(max-width:560px){.o-steps4{grid-template-columns:1fr}.o-dark{border-radius:32px}}

.o-why{display:grid;grid-template-columns:repeat(3,1fr);gap:1.1rem;margin-top:2rem}
.o-why>div{border:2px dashed var(--line);border-radius:26px;padding:1.4rem;background:var(--cream)}
.o-why .ico{width:52px;height:52px;border-radius:16px;border:2px solid var(--line);display:grid;place-items:center;font-size:1.5rem;margin-bottom:1rem}
.o-why h3{font-size:1.35rem;font-weight:800;line-height:1.1}.o-why p{font-size:.92rem;margin-top:.5rem;line-height:1.5;opacity:.85}
@media(max-width:760px){.o-why{grid-template-columns:1fr}}

.o-faqgrid{display:grid;grid-template-columns:.8fr 1.2fr;gap:2.5rem;align-items:start}
.o-faq{border:2px solid var(--line);border-radius:24px;background:var(--cream);box-shadow:4px 5px 0 var(--sh);margin-bottom:.9rem;overflow:hidden;transition:background .2s}
.o-faq.open{background:var(--lime)}
.o-faq button{display:flex;width:100%;justify-content:space-between;align-items:center;gap:1rem;text-align:left;padding:1.1rem 1.3rem;font-family:var(--display);font-weight:800;font-size:1.15rem;letter-spacing:-.02em}
.o-faq .tg{width:30px;height:30px;border-radius:50%;border:2px solid var(--line);background:var(--paper);display:grid;place-items:center;flex:none;font-size:1.1rem;line-height:1}
.o-faq.open .tg{background:var(--pink)}
.o-faq .ans{padding:0 1.3rem 1.2rem;font-size:.93rem;line-height:1.55}
.o-note{background:var(--sky);border:2px solid var(--line);border-radius:24px;padding:1.2rem;box-shadow:5px 6px 0 var(--sh);margin-top:1.6rem;max-width:22rem}
@media(max-width:860px){.o-faqgrid{grid-template-columns:1fr}}

/* ---------- dekorasi latar (halaman login/daftar) ---------- */
.o-deco{position:fixed;inset:0;overflow:hidden;pointer-events:none;z-index:0}
.o-deco i{position:absolute;display:block;border:2px solid var(--line);box-shadow:5px 6px 0 var(--sh);animation:o-float 7s ease-in-out infinite}
.o-deco b{position:absolute;line-height:1;font-size:3.2rem;color:var(--pink);text-shadow:2px 3px 0 var(--sh);animation:o-spin 12s linear infinite}
.o-deco .d1{width:190px;height:190px;border-radius:50%;background:var(--sky);left:-55px;top:11%}
.o-deco .d2{--r:14deg;width:150px;height:150px;border-radius:38px;background:var(--rose);right:7%;top:9%;animation-delay:-2s}
.o-deco .d3{--r:-8deg;width:240px;height:86px;border-radius:99px;background:var(--lime);left:6%;bottom:9%;animation-delay:-4s}
.o-deco .d4{width:130px;height:130px;border-radius:50%;background:var(--butter);right:-34px;bottom:16%;animation-delay:-1s}
.o-deco .d5{--r:-20deg;width:96px;height:96px;border-radius:26px;background:var(--lav);left:17%;top:6%;animation-delay:-3s}
.o-deco .s1{left:11%;top:46%}.o-deco .s2{right:12%;bottom:8%;color:var(--lime);font-size:2.4rem}
@keyframes o-float{0%,100%{transform:translateY(0) rotate(var(--r,0deg))}50%{transform:translateY(-16px) rotate(var(--r,0deg))}}
@media(max-width:700px){.o-deco .d2,.o-deco .d3,.o-deco .d5{display:none}.o-deco .d1{width:130px;height:130px}}
@media(prefers-reduced-motion:reduce){.o-deco i,.o-deco b{animation:none}}
.o-demo{display:grid;grid-template-columns:1fr 1fr;gap:.7rem}
.o-demo button{border:2px solid var(--line);border-radius:20px;padding:.8rem .6rem;text-align:center;box-shadow:3px 4px 0 var(--sh);font-weight:800;line-height:1.2;cursor:pointer;transition:transform .15s,box-shadow .15s}
.o-demo button:hover{transform:translate(-1px,-3px);box-shadow:4px 7px 0 var(--sh)}
.o-demo button:active{transform:translate(1px,1px);box-shadow:1px 1px 0 var(--sh)}
.o-demo span{display:block;font-size:1.6rem;margin-bottom:.2rem}
.o-demo small{display:block;font-weight:600;font-size:.72rem;opacity:.75;margin-top:.15rem}
.o-or{display:flex;align-items:center;gap:.8rem;margin:1.2rem 0;font-size:.78rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase}
.o-or::before,.o-or::after{content:"";flex:1;border-top:1.5px dashed var(--soft)}

/* ---------- profil artist ---------- */
.o-anchor{scroll-margin-top:96px}
.o-aphero{position:relative;overflow:hidden;background:var(--sky);border:2px solid var(--line);border-radius:44px;box-shadow:var(--hard);padding:2.6rem 2.4rem}
.o-aphero .shape{position:absolute;border:2px solid var(--line);z-index:0}
.o-aphero .sh1{width:230px;height:230px;border-radius:50%;background:var(--rose);right:-70px;top:-80px}
.o-aphero .sh2{width:210px;height:72px;border-radius:99px;background:var(--lime);right:7%;bottom:-26px;transform:rotate(-8deg)}
.o-aphero .sh3{width:88px;height:88px;border-radius:26px;background:var(--butter);right:24%;top:14%;transform:rotate(14deg)}
.o-aphero .o-spark{z-index:1;right:14%;top:44%}
.o-apgrid{position:relative;z-index:1;display:grid;grid-template-columns:auto 1fr;gap:2.2rem;align-items:center}
.o-apavatar{position:relative;width:170px;height:170px;border-radius:50%;background:var(--pink);border:2px solid var(--line);box-shadow:6px 7px 0 var(--sh);display:grid;place-items:center;font-family:var(--display);font-weight:800;font-size:4.8rem;transform:rotate(-4deg)}
.o-apstatus{position:absolute;bottom:-14px;left:50%;transform:translateX(-50%) rotate(4deg);background:var(--lime);border:2px solid var(--line);border-radius:999px;padding:.22rem .85rem;font-family:'Figtree',sans-serif;font-size:.75rem;font-weight:800;white-space:nowrap;box-shadow:2px 3px 0 var(--sh)}
.o-apstatus.off{background:var(--paper)}
.o-apname{font-family:var(--display);font-weight:800;letter-spacing:-.045em;line-height:.95;font-size:clamp(2.5rem,6vw,4.6rem)}
.o-handle{display:inline-block;margin-top:.7rem;background:var(--paper);border:2px solid var(--line);border-radius:999px;padding:.12rem .8rem;font-weight:800;font-size:.85rem}
.o-ribbons.one{height:96px;margin:1.8rem 0}
.o-ribbons.one .o-ribbon.ink{top:22px}
.o-apstats{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin:2.2rem 0 .5rem}
.o-stat{border:2px solid var(--line);border-radius:26px;padding:1.1rem 1.2rem;box-shadow:4px 5px 0 var(--sh);transition:transform .15s}
.o-stat:nth-child(odd){transform:rotate(-1.2deg)}.o-stat:nth-child(even){transform:rotate(1deg)}
.o-stat:hover{transform:rotate(0) translateY(-3px)}
.o-stat b{display:block;font-family:var(--display);font-weight:800;font-size:2.2rem;letter-spacing:-.04em;line-height:1}
.o-stat span{display:block;margin-top:.35rem;font-size:.8rem;font-weight:800}
.o-sec{margin-top:4rem}
.o-masonry{column-count:3;column-gap:1.1rem}
.o-frame{display:block;width:100%;break-inside:avoid;margin-bottom:1.1rem;background:var(--paper);border:2px solid var(--line);border-radius:24px;padding:.55rem;box-shadow:4px 5px 0 var(--sh);cursor:zoom-in;text-align:left;transition:transform .15s,box-shadow .15s}
.o-frame:nth-child(3n+1){transform:rotate(-1.2deg)}.o-frame:nth-child(3n+2){transform:rotate(.9deg)}.o-frame:nth-child(3n){transform:rotate(-.5deg)}
.o-frame:hover{transform:rotate(0) translateY(-4px);box-shadow:7px 9px 0 var(--sh)}
.o-frame img{display:block;width:100%;border-radius:16px}
.o-frame span{display:block;padding:.55rem .45rem .2rem;font-weight:800;font-size:.85rem}
.o-lightbox{position:fixed;inset:0;z-index:100;background:rgba(28,43,43,.82);display:flex;align-items:center;justify-content:center;padding:1.2rem;cursor:zoom-out}
.o-lightbox img{max-width:min(92vw,1100px);max-height:86vh;border:3px solid var(--line);border-radius:22px;box-shadow:8px 10px 0 var(--pink);background:var(--paper)}
.o-lightbox button{position:absolute;top:18px;right:18px;width:46px;height:46px;border-radius:50%;border:2px solid var(--line);background:var(--lime);font-size:1.5rem;font-weight:800;line-height:1}
.o-empty{border:2px dashed var(--line);border-radius:26px;background:var(--cream);padding:2.2rem 1.4rem;text-align:center;font-weight:700}
.o-empty span{display:block;font-size:2.2rem;margin-bottom:.4rem}
.o-rvgrid{display:grid;grid-template-columns:.8fr 1.2fr;gap:1.4rem;align-items:start}
.o-rvsum{position:sticky;top:96px;background:var(--rose);border:2px solid var(--line);border-radius:30px;box-shadow:var(--hard);padding:1.5rem}
.o-big{font-family:var(--display);font-weight:800;font-size:4.6rem;line-height:1;letter-spacing:-.05em}
.o-bar{display:flex;align-items:center;gap:.6rem;font-size:.82rem;font-weight:800;margin-top:.5rem}
.o-bar i{flex:1;height:14px;border:2px solid var(--line);border-radius:99px;background:var(--paper);overflow:hidden}
.o-bar u{display:block;height:100%;background:var(--deep);text-decoration:none}
.o-bar em{font-style:normal;min-width:1.4rem;text-align:right}
.o-rv{position:relative;background:var(--paper);border:2px solid var(--line);border-radius:26px;padding:1.2rem 1.3rem 1.2rem 1.4rem;box-shadow:4px 5px 0 var(--sh);margin-bottom:1.1rem}
.o-rv:nth-child(odd){transform:rotate(-.5deg)}.o-rv:nth-child(even){transform:rotate(.5deg)}
.o-rv .who{display:flex;align-items:center;gap:.7rem;flex-wrap:wrap}
.o-rv .o-avatar{width:40px;height:40px;flex:none}
.o-rv blockquote{margin-top:.7rem;font-size:.95rem;line-height:1.5;white-space:pre-line}
.o-rv::after{content:"”";position:absolute;right:16px;top:-8px;font-family:var(--display);font-weight:800;font-size:4.6rem;line-height:1;color:var(--pink);text-shadow:2px 3px 0 var(--sh)}
.o-apcta{background:var(--pink);border:2px solid var(--line);border-radius:40px;box-shadow:var(--hard);padding:2.2rem;display:flex;flex-wrap:wrap;gap:1.2rem;align-items:center;justify-content:space-between}
@media(max-width:860px){.o-apgrid{grid-template-columns:1fr;text-align:center;justify-items:center}.o-apgrid .o-row{justify-content:center}.o-masonry{column-count:2}.o-apstats{grid-template-columns:repeat(2,1fr)}.o-rvgrid{grid-template-columns:1fr}.o-rvsum{position:static}.o-aphero{padding:2rem 1.2rem}}
@media(max-width:520px){.o-masonry{column-count:1}}

/* ---------- ikon outline ---------- */
.o-i{width:1.15em;height:1.15em;vertical-align:-.2em;flex:none;display:inline-block}
.o-i-lg{width:1.7rem;height:1.7rem;margin-bottom:.15rem}
.o-iconbtn .o-i{width:1.2rem;height:1.2rem;vertical-align:middle}
.o-pop-item .o-i{margin-right:.5rem;width:1.05em;height:1.05em}
.o-chat-btn .o-i{width:1.7rem;height:1.7rem;vertical-align:middle}
.o-btn .o-i{vertical-align:-.22em}
.o-fsearch-in>span .o-i{width:1.1rem;height:1.1rem;vertical-align:middle}
.o-fchip span .o-i,.o-fchip-btn .o-i,.o-flabel .o-i{margin-right:.15rem}
.o-demo span .o-i{width:1.8rem;height:1.8rem}
.o-why .ico .o-i{width:1.7rem;height:1.7rem;vertical-align:middle}
.o-empty .o-i{display:block;width:2.4rem;height:2.4rem;margin:0 auto .5rem}
.o-stat span .o-i{width:1.05em;height:1.05em;vertical-align:-.18em}
.o-ic .o-i{width:.95rem;height:.95rem;stroke-width:2.6;vertical-align:baseline}
.o-step span .o-i{width:.8rem;height:.8rem;stroke-width:3.2;vertical-align:-.12em}
.o-flash .o-i{stroke-width:3}
.o-live{display:inline-block;width:.6rem;height:.6rem;border-radius:50%;background:#3DBE7A;border:1.5px solid var(--ink);margin-right:.4rem;vertical-align:.05em}
.o-live.off{background:transparent}
.o-choice .o-i-lg{display:inline-block}

/* ---------- util ---------- */
.o-dim{opacity:.7}
.o-row{display:flex;flex-wrap:wrap;gap:.75rem;align-items:center}

/* ---------- footer ---------- */
.o-foot{background:var(--pink);color:var(--ink);border:2px solid var(--line);border-radius:46px;margin:5rem 8px 8px;padding:3.5rem 0 1.6rem;overflow:hidden}
.o-foot-cta{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:1.5rem;padding-bottom:2.4rem;border-bottom:2px solid var(--line);margin-bottom:2rem}
.o-foot-cols{display:grid;grid-template-columns:repeat(4,1fr);gap:1.5rem}
.o-foot-cols h4{font-family:var(--display);font-size:.78rem;font-weight:800;letter-spacing:.1em;text-transform:uppercase;margin-bottom:.8rem}
.o-foot-cols a{display:block;font-weight:600;padding:.2rem 0}.o-foot-cols a:hover{text-decoration:underline}
.o-word{font-family:var(--display);font-weight:800;letter-spacing:-.07em;line-height:.78;font-size:clamp(5rem,23vw,17rem);margin:2rem 0 -.05em;white-space:nowrap}
.o-foot-bottom{display:flex;flex-wrap:wrap;justify-content:space-between;gap:.5rem;font-size:.82rem;font-weight:600;margin-top:1rem}
@media(max-width:700px){.o-foot-cols{grid-template-columns:repeat(2,1fr)}.o-foot{border-radius:32px}}

/* ---------- mode gelap: elemen berlatar pastel selalu pakai teks gelap ---------- */
.o-g1,.o-g2,.o-g3,.o-g4,.o-g5,.o-g6,.o-badge,.o-stage,.o-flash,.o-pop-item.new,.o-choice.on,.o-sticker,.o-note,.o-rvsum,.o-aphero,.o-apcta,.o-faq.open,.o-avatar,.o-chat-h,.o-msg.them,.o-apstatus,.o-chip:hover,.o-iconbtn:hover,.o-fchip-btn.on,.o-fchips .o-fchip span,.o-fchips.plain .o-fchip-btn.on{color:var(--ink)}
.o-fchips.plain .o-fchip span,.o-fchip-btn{color:var(--fg)}
.o-fchips .o-fchip input:checked+span{color:#fff}
.o-fchip-btn.on{color:var(--ink)}
.o-g1 [class*="text-gray"],.o-g2 [class*="text-gray"],.o-g3 [class*="text-gray"],.o-g4 [class*="text-gray"],.o-flash [class*="text-gray"],.o-stage [class*="text-gray"],.o-aphero [class*="text-gray"]{color:inherit!important}
.o-handle,.o-apstatus.off{color:var(--fg)}
.o-lightbox button{color:var(--ink)}
/* kelas Tailwind yang dipakai di view */
html[data-theme="dark"] .text-gray-500{color:var(--muted)}
html[data-theme="dark"] .text-gray-600,html[data-theme="dark"] .text-gray-700,html[data-theme="dark"] .text-gray-800,html[data-theme="dark"] .text-gray-900{color:var(--fg)}
html[data-theme="dark"] .bg-white{background-color:var(--paper)}
html[data-theme="dark"] .bg-gray-50,html[data-theme="dark"] .bg-gray-100{background-color:var(--cream)}
html[data-theme="dark"] .border-gray-300{border-color:var(--soft)}
html[data-theme="dark"] .border-black{border-color:var(--line)}
html[data-theme="dark"] .text-red-600{color:#ff9a9a}
html[data-theme="dark"] .text-green-600{color:#86e3ac}
html[data-theme="dark"] .text-indigo-700,html[data-theme="dark"] .text-indigo-800{color:var(--pink)}
html[data-theme="dark"] .bg-indigo-50,html[data-theme="dark"] .bg-indigo-100{background-color:var(--paper)}
html[data-theme="dark"] .o-gal span,html[data-theme="dark"] .o-frame span{color:var(--fg)}
html[data-theme="dark"] .o-btn.danger{background:#5b2630;color:#ffd9de}
html[data-theme="dark"] .o-star-off{color:#35504f}
html[data-theme="dark"] img{filter:brightness(.94)}
</style>
