<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>InvenTour · Inventário turístico vivo para destinos inteligentes</title>
<meta name="description" content="InvenTour: inventário da oferta turística sempre atualizado, coleta de campo com app, caderno oficial, portal do destino e inteligência de demanda, para Destinos Turísticos Inteligentes.">
<meta name="theme-color" content="#08080A">
<link rel="canonical" href="https://inventour.com.br/">
<meta property="og:type" content="website">
<meta property="og:locale" content="pt_BR">
<meta property="og:site_name" content="InvenTour">
<meta property="og:url" content="https://inventour.com.br/">
<meta property="og:title" content="InvenTour · Inventário turístico vivo para destinos inteligentes">
<meta property="og:description" content="O inventário da oferta turística deixa de ser um PDF que envelhece e vira dado vivo, publicado e medido.">
<meta property="og:image" content="https://inventour.com.br/assets/emblema.png">
<link rel="icon" href="/assets/icone.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/assets/emblema-180.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Stack+Sans+Headline:wght@400..600&family=Stack+Sans+Text:wght@400;500;600&display=swap" rel="stylesheet">
<script type="application/ld+json">{"@context":"https://schema.org","@type":"SoftwareApplication","name":"InvenTour","applicationCategory":"BusinessApplication","operatingSystem":"Web, Android","description":"Inventário da oferta turística sempre atualizado: coleta de campo com app, caderno oficial, portal do destino e inteligência de demanda.","publisher":{"@type":"Organization","name":"Softsul Software"},"url":"https://inventour.com.br/","inLanguage":"pt-BR"}</script>
<script>document.documentElement.classList.add('js');</script>
<style>
  /* Mesmo molde do site do EventCity (que segue o softsul.com), nas cores
     do InvenTour: azul-marinho, verde-água, azul e o ouro da rota. */
  :root{
    --preto:#08080A; --preto2:#000; --gelo:#F3F3F0; --nevoa:#F5F5F7; --branco:#fff;
    --tinta:#080808; --cinza:#5E5E62; --cinza-claro:#8A8A90;
    --marinho:#003C60; --verde:#0C6C78; --verde-vivo:#18A890; --verde-claro:#7FDCC9; --azul:#2E7CA6; --azul-claro:#8CC6E8; --ouro:#D6B23C;
    --titulo:"Stack Sans Headline","Helvetica Neue",Arial,sans-serif;
    --texto:"Stack Sans Text","Helvetica Neue",Arial,sans-serif;
  }
  *{box-sizing:border-box;margin:0;padding:0}
  html{scroll-behavior:smooth}
  body{font-family:var(--texto);color:var(--tinta);background:var(--branco);line-height:1.55;overflow-x:hidden;-webkit-font-smoothing:antialiased}
  a{color:inherit}
  img,svg{display:block}
  .wrap{width:min(1250px,100% - 40px);margin:0 auto}
  h1,h2,h3{font-family:var(--titulo);font-weight:500;letter-spacing:-.04em;line-height:1.02}
  section{position:relative;padding:clamp(80px,11vw,150px) 0}
  .escuro{background:var(--preto);color:#fff}
  .gelo{background:var(--gelo)}
  .nevoa{background:var(--nevoa)}

  .rotulo{display:block;font-size:.72rem;font-weight:600;letter-spacing:.16em;text-transform:uppercase;color:var(--tinta)}
  .escuro .rotulo{color:rgba(255,255,255,.55)}
  .titulo-grande{font-size:clamp(2.6rem,6.2vw,5.3rem)}
  .titulo-medio{font-size:clamp(2.2rem,4.8vw,4.2rem)}
  .sub{font-family:var(--titulo);font-size:clamp(1.5rem,2.8vw,2.4rem);font-weight:500;letter-spacing:-.03em;line-height:1.12;color:var(--cinza-claro);margin-top:24px}
  .texto{color:var(--cinza);font-size:1.02rem;max-width:58ch}
  .escuro .texto{color:rgba(255,255,255,.62)}
  .cab-duplo{display:grid;grid-template-columns:1fr 2fr;gap:40px;align-items:start;margin-bottom:clamp(48px,7vw,90px)}
  .cab-duplo .rotulo{padding-top:1.1em}
  .cab-duplo .texto{margin-top:28px}

  /* marca: o emblema e o nome */
  .marca{display:flex;align-items:center;gap:10px;text-decoration:none}
  .marca img{width:30px;height:30px}
  .palavra{font-family:var(--titulo);font-weight:600;font-size:1.22rem;letter-spacing:-.03em}
  .palavra em{font-style:normal;color:var(--verde)}
  .escuro .palavra em,.topo:not(.claro) .palavra em{color:var(--verde-claro)}

  /* botões em pílula */
  .botao{display:inline-flex;align-items:center;gap:10px;font:500 .92rem var(--texto);text-decoration:none;padding:12px 22px;border-radius:999px;border:1px solid transparent;cursor:pointer;
    background:var(--tinta);color:#fff;transition:transform .25s,background .25s,color .25s,border-color .25s}
  .botao:hover{transform:translateY(-1px)}
  .botao:disabled{opacity:.6;cursor:default;transform:none}
  .botao svg{width:16px;height:16px;transition:transform .25s}
  .botao:hover svg{transform:translateX(3px)}
  .botao.branco{background:#fff;color:var(--tinta)}
  .botao.contorno{background:transparent;color:var(--tinta);border-color:rgba(0,0,0,.22)}
  .botao.contorno:hover{border-color:var(--tinta)}
  .botao.fantasma{background:transparent;color:#fff;padding-inline:8px}
  .botao.pequeno{padding:9px 18px;font-size:.84rem}

  /* ---- topo: troca de tom conforme a seção que está por baixo ---- */
  .topo{position:fixed;inset:0 0 auto 0;z-index:20;color:#fff;transition:background .3s,color .3s,border-color .3s;border-bottom:1px solid transparent;padding-top:env(safe-area-inset-top)}
  .topo.rolou{background:rgba(8,8,10,.62);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);border-bottom-color:rgba(255,255,255,.08)}
  .topo.claro{color:var(--tinta)}
  .topo.claro.rolou{background:rgba(255,255,255,.72);border-bottom-color:rgba(0,0,0,.06)}
  .topo .wrap{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:20px;height:68px}
  .menu{display:flex;align-items:center;gap:28px;list-style:none}
  .menu a{text-decoration:none;font-size:.86rem;opacity:.78;transition:opacity .2s}
  .menu a:hover{opacity:1}
  .topo .acao{justify-self:end;display:flex;align-items:center;gap:6px}
  .topo .entrar{text-decoration:none;font-size:.86rem;opacity:.85;padding:9px 12px;border-radius:999px}
  .topo .entrar:hover{opacity:1}
  .topo .botao{background:#fff;color:var(--tinta)}
  .topo.claro .botao{background:var(--tinta);color:#fff}
  .abrir-menu{display:none;background:none;border:0;color:inherit;padding:8px;cursor:pointer;justify-self:end}
  .abrir-menu svg{width:24px;height:24px}

  /* ---- abertura: o mapa vivo do painel, em luz sobre o escuro ---- */
  .hero{--tam:min(290px,28vh,60vw);height:100vh;height:100svh;min-height:500px;display:flex;align-items:center;justify-content:center;text-align:center;overflow:hidden;padding:calc(68px + 1vh) 0 7vh;
    background:radial-gradient(42% 46% at 50% 40%,rgba(12,108,120,.55),transparent 70%),radial-gradient(30% 30% at 50% 38%,rgba(46,124,166,.28),transparent 70%),var(--preto2)}
  .hero::before{content:"";position:absolute;inset:0;background-image:radial-gradient(rgba(255,255,255,.55) 1px,transparent 1px);background-size:140px 140px;opacity:.12;pointer-events:none}
  .faixa{position:absolute;left:50%;top:34%;width:min(1100px,120vw);height:120px;translate:-50% -50%;rotate:-6deg;pointer-events:none;
    background:radial-gradient(50% 50% at 50% 50%,rgba(255,255,255,.5),rgba(127,220,201,.25) 30%,transparent 70%);filter:blur(18px);opacity:.5;animation:faixa 9s ease-in-out infinite}
  .hero .wrap{position:relative;display:flex;flex-direction:column;align-items:center}
  .hero .rotulo{color:rgba(255,255,255,.62);margin-top:min(10px,1.2vh);font-size:min(.72rem,1.6vh)}
  .hero h1{font-size:min(clamp(1.6rem,5.6vw,4.9rem),7vh);font-weight:500;letter-spacing:-.045em;line-height:1.02;margin:min(22px,2.4vh) 0 min(26px,2.8vh);max-width:20ch}
  .hero h1 em{font-style:normal;background:linear-gradient(95deg,#fff 10%,var(--verde-claro) 60%,var(--azul-claro));-webkit-background-clip:text;background-clip:text;color:transparent}
  .hero .lead{font-size:max(.86rem,min(clamp(1.05rem,1.7vw,1.25rem),2.5vh));color:rgba(255,255,255,.78);max-width:54ch}
  .hero .acoes{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-top:min(36px,4vh)}
  .hero .pe{position:absolute;bottom:min(26px,2.6vh);left:0;right:0;font-size:.78rem;color:rgba(255,255,255,.45)}

  .mapa-marca{position:relative;width:var(--tam);height:var(--tam);margin:0 auto;flex:none;animation:aparece 1.2s ease both}
  .mapa-marca .halo{position:absolute;left:50%;top:50%;width:66%;height:66%;translate:-50% -50%;border-radius:50%;
    background:radial-gradient(circle,rgba(24,168,144,.5),rgba(46,124,166,.2) 45%,transparent 70%);filter:blur(14px);animation:halo 6s ease-in-out infinite}
  .mapa-vivo{position:absolute;inset:0;width:100%;height:100%;overflow:visible;animation:revela .95s cubic-bezier(.2,.85,.25,1) both}
  .mapa-vivo .mapa-disco{fill:rgba(255,255,255,.025);stroke:rgba(127,220,201,.32);stroke-width:1.3}
  .mapa-vivo .curvas{fill:none;stroke:rgba(140,198,232,.24);stroke-width:1.2;animation:deriva 18s ease-in-out infinite alternate}
  .mapa-vivo .grade{fill:none;stroke:rgba(255,255,255,.12);stroke-width:1;stroke-dasharray:3 6}
  .mapa-vivo .rota{fill:none;stroke:var(--ouro);stroke-width:2.6;stroke-linecap:round;stroke-dasharray:1 9;opacity:.95;animation:rota 9s linear infinite}
  .mapa-vivo .pino{transform-box:fill-box;transform-origin:50% 100%;opacity:0;animation:pino .7s cubic-bezier(.3,1.5,.5,1) both}
  .mapa-vivo .pino path{fill:currentColor}
  .mapa-vivo .pino circle:not(.ping){fill:#08080A}
  .mapa-vivo .pino .sombra{fill:rgba(0,0,0,.45)}
  .mapa-vivo .pino .ping{fill:none;stroke:currentColor;stroke-width:2;transform-box:fill-box;transform-origin:center;animation:ping 2.8s ease-out infinite}
  .mapa-vivo .pino.verde{color:var(--verde-claro)}
  .mapa-vivo .pino.ouro{color:var(--ouro)}
  .mapa-vivo .pino.azul{color:var(--azul-claro)}
  .mapa-vivo > g:nth-of-type(2) .pino{animation-delay:.5s}
  .mapa-vivo > g:nth-of-type(3) .pino{animation-delay:.9s}
  .mapa-vivo > g:nth-of-type(4) .pino{animation-delay:1.3s}
  .mapa-vivo > g:nth-of-type(5) .pino{animation-delay:1.7s}
  .mapa-vivo > g:nth-of-type(6) .pino{animation-delay:2.1s}
  .mapa-vivo > g:nth-of-type(3) .ping{animation-delay:.9s}
  .mapa-vivo > g:nth-of-type(4) .ping{animation-delay:1.6s}
  .mapa-vivo > g:nth-of-type(5) .ping{animation-delay:2.3s}
  .mapa-vivo > g:nth-of-type(6) .ping{animation-delay:.4s}
  .mapa-marca .ondas{position:absolute;left:50%;top:50%;width:34%;height:34%;translate:-50% -50%}
  .mapa-marca .ondas span{position:absolute;inset:0;border-radius:50%;border:2px solid var(--verde-claro);opacity:0;animation:onda 3.6s cubic-bezier(.2,.6,.3,1) infinite}
  .mapa-marca .ondas span:nth-child(2){animation-delay:1.2s}
  .mapa-marca .ondas span:nth-child(3){animation-delay:2.4s}
  .mapa-marca .emblema{position:absolute;left:50%;top:50%;width:31%;height:auto;translate:-50% -50%;padding:4%;background:#fff;border-radius:50%;
    box-shadow:0 0 0 6px rgba(255,255,255,.06),0 10px 40px rgba(24,168,144,.5);animation:respira 5.5s ease-in-out infinite}
  @keyframes rota{to{stroke-dashoffset:-200}}
  @keyframes pino{from{opacity:0;transform:translateY(-26px) scale(.6)}to{opacity:1;transform:none}}
  @keyframes ping{0%{opacity:.8;transform:scale(.6)}80%,100%{opacity:0;transform:scale(3.2)}}
  @keyframes onda{0%{opacity:.6;transform:scale(.85)}100%{opacity:0;transform:scale(2.9)}}
  @keyframes deriva{from{transform:translateX(-6px)}to{transform:translateX(6px)}}
  @keyframes halo{0%,100%{opacity:.65;scale:1}50%{opacity:1;scale:1.08}}
  @keyframes revela{from{scale:.55;opacity:0}to{scale:1;opacity:1}}
  @keyframes respira{0%,100%{scale:1}50%{scale:1.045}}
  @keyframes aparece{from{opacity:0}to{opacity:1}}
  @keyframes faixa{0%,100%{opacity:.4;scale:1 1}50%{opacity:.6;scale:1.06 1.15}}

  /* entrada suave ao rolar (desfoque que some) */
  .js .surge{opacity:0;filter:blur(10px);transform:translateY(24px);transition:opacity .9s ease,filter .9s ease,transform .9s cubic-bezier(.2,.8,.2,1)}
  .js .surge.visto{opacity:1;filter:none;transform:none}

  /* ---- cartões grandes (fundo claro) ---- */
  .duas{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
  .tres{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
  .cartao{background:var(--nevoa);border:1px solid rgba(0,0,0,.07);border-radius:30px;padding:30px 30px 34px;display:flex;flex-direction:column}
  .gelo .cartao{background:#F7F7F5}
  .cartao .rotulo{font-size:.66rem;color:var(--cinza)}
  .cartao h3{font-size:clamp(1.7rem,2.6vw,2.4rem);margin:auto 0 14px;padding-top:70px}
  .cartao p{color:var(--cinza);font-size:.95rem}
  .cartao a{color:var(--tinta);font-size:.88rem;margin-top:18px;text-underline-offset:4px}
  .cartao.escuro-cartao{background:radial-gradient(80% 60% at 100% 100%,rgba(46,124,166,.32),transparent 70%),radial-gradient(70% 60% at 20% 110%,rgba(12,108,120,.85),transparent 70%),#0B1214;color:#fff;border-color:#0B1214}
  .cartao.escuro-cartao .rotulo{color:rgba(255,255,255,.55)}
  .cartao.escuro-cartao p,.cartao.escuro-cartao li{color:rgba(255,255,255,.74)}
  .cartao.escuro-cartao ul{border-top-color:rgba(255,255,255,.14)}
  .cartao.escuro-cartao li::before{background:var(--verde-claro)}
  .cartao.escuro-cartao li a{color:#fff}
  .cartao ul{list-style:none;margin-top:18px;padding-top:16px;border-top:1px solid rgba(0,0,0,.08);display:grid;gap:9px}
  .cartao li{display:flex;gap:10px;font-size:.92rem;color:var(--cinza)}
  .cartao li::before{content:"";flex:none;width:6px;height:6px;border-radius:50%;background:var(--verde-vivo);margin-top:.6em}
  .cartao li a{font-size:inherit;margin:0}
  .camadas .cartao h3{padding-top:56px}

  /* ---- o problema: cinco dores em cartões menores ---- */
  .dores{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,210px),1fr));gap:14px;margin-top:clamp(56px,8vw,100px)}
  .dor{background:#F7F7F5;border:1px solid rgba(0,0,0,.07);border-radius:26px;padding:22px 22px 26px;display:flex;flex-direction:column;min-height:220px}
  .dor small{font-size:.72rem;color:var(--cinza-claro)}
  .dor h3{font-size:1.45rem;letter-spacing:-.03em;line-height:1.1;margin:auto 0 10px;padding-top:40px}
  .dor p{color:var(--cinza);font-size:.9rem}

  /* ---- como funciona ---- */
  .nota{border-left:1px solid rgba(0,0,0,.14);padding-left:22px;max-width:340px;justify-self:end}
  .nota b{display:block;font-family:var(--titulo);font-weight:500;font-size:1.25rem;letter-spacing:-.02em;line-height:1.2}
  .nota span{display:block;color:var(--cinza);font-size:.88rem;margin-top:10px}

  /* ---- recursos: grade limpa, sem caixas ---- */
  .recursos-grade{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:0 40px}
  .recurso{border-top:1px solid rgba(0,0,0,.12);padding:26px 0 40px;display:grid;grid-template-columns:auto 1fr;gap:6px 16px;align-items:start}
  .recurso svg{width:22px;height:22px;color:var(--verde);margin-top:2px;grid-row:span 2}
  .recurso h3{font-size:1.32rem;letter-spacing:-.025em;line-height:1.15}
  .recurso p{color:var(--cinza);font-size:.92rem}

  /* ---- para quem: cartões escuros com brilho ---- */
  .publicos{overflow:hidden;background:radial-gradient(40% 50% at 0% 10%,rgba(12,108,120,.5),transparent 70%),var(--preto)}
  .cartao-escuro{position:relative;border-radius:30px;border:1px solid rgba(255,255,255,.16);padding:28px 30px 32px;display:flex;flex-direction:column;min-height:340px;
    background:linear-gradient(180deg,rgba(255,255,255,.04),rgba(255,255,255,.01));box-shadow:0 28px 90px rgba(0,0,0,.28);transition:border-color .3s,background .3s}
  .cartao-escuro:hover{border-color:rgba(255,255,255,.32)}
  .cartao-escuro.brilho{background:radial-gradient(80% 60% at 100% 100%,rgba(46,124,166,.34),transparent 70%),radial-gradient(70% 60% at 30% 110%,rgba(12,108,120,.85),transparent 70%),#0B1214;border-color:rgba(255,255,255,.28)}
  .cartao-escuro .topo-cartao{display:flex;align-items:center;gap:12px;font-size:.72rem;color:rgba(255,255,255,.5)}
  .pilula{display:inline-block;padding:4px 10px;border-radius:999px;border:1px solid rgba(255,255,255,.2);font-size:.62rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.75)}
  .cartao-escuro h3{font-size:clamp(2rem,3.2vw,2.9rem);margin:auto 0 22px;padding-top:60px}
  .cartao-escuro p{color:rgba(255,255,255,.72);font-size:.95rem;padding-top:20px;border-top:1px solid rgba(255,255,255,.12)}

  /* ---- antes e depois: o caminho do dado ---- */
  .destaque{background:radial-gradient(45% 60% at 85% 50%,rgba(12,108,120,.5),transparent 70%),var(--preto)}
  .destaque .wrap{display:grid;grid-template-columns:1fr 1fr;gap:clamp(40px,6vw,90px);align-items:center}
  .destaque h2{margin:20px 0 24px}
  .lista-ok{list-style:none;margin-top:30px;display:flex;flex-direction:column;counter-reset:passo}
  .lista-ok li{padding:14px 0;border-top:1px solid rgba(255,255,255,.1);color:rgba(255,255,255,.62);font-size:.95rem;display:flex;gap:16px;align-items:baseline}
  .lista-ok li::before{counter-increment:passo;content:"0" counter(passo);font-size:.72rem;letter-spacing:.1em;color:rgba(255,255,255,.35)}
  .lista-ok b{color:#fff;font-weight:500}
  .painel{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.16);border-radius:30px;padding:26px;box-shadow:0 28px 90px rgba(0,0,0,.35);display:grid;gap:14px}
  .lado-a,.lado-b{border-radius:22px;padding:22px 24px;border:1px solid rgba(255,255,255,.1)}
  .lado-a{background:rgba(255,255,255,.02)}
  .lado-a p{color:rgba(255,255,255,.5)}
  .lado-b{background:radial-gradient(80% 80% at 100% 100%,rgba(46,124,166,.3),transparent 70%),radial-gradient(70% 70% at 10% 110%,rgba(12,108,120,.7),transparent 70%),#0B1214;border-color:rgba(127,220,201,.35)}
  .lado-b p{color:rgba(255,255,255,.85)}
  .painel h3{font-family:var(--texto);font-size:.7rem;font-weight:600;letter-spacing:.14em;text-transform:uppercase;color:rgba(255,255,255,.45);margin-bottom:10px}
  .lado-b h3{color:var(--verde-claro)}
  .painel p{font-family:var(--titulo);font-size:clamp(1.15rem,1.8vw,1.45rem);letter-spacing:-.02em;line-height:1.25}

  /* ---- quem faz ---- */
  .autoria .cartao h3{padding-top:90px}

  /* ---- ponto de partida ---- */
  .partida{text-align:center}
  .partida h2{margin:18px auto 18px;max-width:16ch}
  .partida .texto{margin:0 auto}
  .frase{max-width:780px;margin:44px auto 0;text-align:left}
  .frase label{font-size:.8rem;color:var(--cinza);margin-left:4px}
  .frase-caixa{display:flex;gap:8px;align-items:center;background:#fff;border-radius:22px;padding:8px 8px 8px 22px;margin-top:8px;box-shadow:0 18px 60px -24px rgba(0,60,96,.35),0 0 0 1px rgba(0,0,0,.05)}
  .frase-caixa input{flex:1;border:0;outline:0;font:inherit;font-size:1rem;background:transparent;min-width:0;padding:10px 0;color:var(--tinta)}
  .frase-caixa .botao{border-radius:14px;padding:13px 20px}
  .comece{margin-top:30px}
  .comece small{display:block;font-size:.66rem;font-weight:600;letter-spacing:.14em;text-transform:uppercase;color:var(--cinza-claro);margin-bottom:12px}
  .chips{display:flex;flex-wrap:wrap;justify-content:center;gap:8px}
  .chip{border:1px solid rgba(0,0,0,.1);background:#fff;border-radius:999px;padding:8px 14px;font:inherit;font-size:.8rem;color:var(--tinta);cursor:pointer;transition:border-color .2s}
  .chip:hover{border-color:var(--tinta)}

  /* ---- contato e rodapé ---- */
  .contato{padding-bottom:40px}
  .contato .wrap{display:grid;grid-template-columns:1.1fr 1fr;gap:40px;align-items:end}
  .contato h2{margin:18px 0 30px}
  .contato .acoes{display:flex;flex-wrap:wrap;gap:10px}
  .colunas{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px;font-size:.84rem}
  .colunas b{display:block;font-size:.66rem;font-weight:600;letter-spacing:.14em;text-transform:uppercase;color:var(--cinza-claro);margin-bottom:12px}
  .colunas a,.colunas span,.colunas button{display:block;text-decoration:none;color:var(--tinta);margin-bottom:8px;background:none;border:0;padding:0;font:inherit;cursor:pointer;text-align:left}
  .colunas a:hover,.colunas button:hover{text-decoration:underline;text-underline-offset:3px}
  .colunas span{color:var(--cinza-claro)}
  footer{padding:0 0 calc(34px + env(safe-area-inset-bottom))}
  footer .wrap{display:flex;flex-wrap:wrap;gap:16px 28px;align-items:flex-end;justify-content:space-between;border-top:1px solid rgba(0,0,0,.1);padding-top:28px}
  footer small{display:block;font-size:.74rem;font-weight:600;margin-top:8px}
  footer .direita{font-size:.74rem;color:var(--cinza)}
  footer .direita a{text-decoration:none}
  footer .direita a:hover{text-decoration:underline}

  a:focus-visible,button:focus-visible,input:focus-visible,textarea:focus-visible{outline:2px solid var(--verde-vivo);outline-offset:3px}

  /* ---- Fale conosco: modal largo, em grade, nas cores do site ---- */
  dialog.contato-modal{margin:auto;width:min(760px,calc(100vw - 32px));max-height:calc(100dvh - 32px);padding:0;border:0;border-radius:28px;background:#fff;color:var(--tinta);
    box-shadow:0 40px 120px -20px rgba(0,0,0,.45);overflow:auto;scrollbar-width:none}
  dialog.contato-modal::-webkit-scrollbar{display:none}
  dialog.contato-modal::backdrop{background:rgba(8,8,10,.55);backdrop-filter:blur(6px)}
  .contato-form{padding:24px 30px 24px}
  .contato-cab{display:flex;justify-content:space-between;align-items:flex-start;gap:12px}
  .contato-cab h2{font-size:1.7rem}
  .fechar{border:0;background:transparent;font-size:1.8rem;line-height:1;color:var(--cinza-claro);cursor:pointer;width:44px;height:44px;margin:-10px -12px 0 0;border-radius:12px}
  .fechar:hover{color:var(--tinta);background:rgba(0,0,0,.04)}
  .contato-sub{color:var(--cinza);font-size:.93rem;margin:4px 0 12px}
  .campos{display:grid;grid-template-columns:1fr 1fr;gap:10px 16px}
  .campos .c{display:flex;flex-direction:column;gap:4px;min-width:0}
  .campos .inteiro{grid-column:1 / -1}
  .contato-form label,.contato-form .rot{font-size:.8rem;font-weight:500;color:var(--cinza)}
  .contato-form input,.contato-form textarea{width:100%;font:inherit;font-size:16px;color:var(--tinta);border:1px solid rgba(0,0,0,.12);border-radius:14px;padding:.7rem .9rem;background:var(--nevoa)}
  .contato-form textarea{resize:vertical;min-height:70px}
  .contato-form input:focus,.contato-form textarea:focus{outline:2px solid var(--tinta);outline-offset:0;background:#fff}
  .pilulas{display:flex;flex-wrap:wrap;gap:6px}
  .pilulas label{position:relative;display:inline-flex;align-items:center;min-height:36px;padding:6px 14px;border:1px solid rgba(0,0,0,.14);border-radius:999px;
    background:#fff;color:var(--tinta);font-size:.84rem;font-weight:500;cursor:pointer;transition:border-color .15s,background .15s}
  .pilulas label:hover{border-color:var(--tinta)}
  .pilulas input{position:absolute;opacity:0;width:1px;height:1px;pointer-events:none}
  .pilulas label:has(input:checked){background:var(--tinta);border-color:var(--tinta);color:#fff}
  .pilulas label:has(input:focus-visible){outline:2px solid var(--verde-vivo);outline-offset:2px}
  .isca{position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden}
  .contato-pe{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;margin-top:16px}
  .captcha{min-height:78px}
  .contato-pe .lado{display:flex;flex-direction:column;gap:8px;align-items:flex-end;flex:1;min-width:220px}
  .recado{font-size:.9rem;font-weight:500;padding:.55rem .9rem;border-radius:12px;background:#FDE7EC;color:#A3123A}
  .recado.bom{background:#E3F5EF;color:#0C6C58}
  .contato-acoes{display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap}
  .lgpd{font-size:.76rem;color:var(--cinza-claro);text-align:right}

  /* ---- telas menores ---- */
  @media (max-width:1050px){
    .recursos-grade,.tres{grid-template-columns:repeat(2,minmax(0,1fr))}
    .destaque .wrap,.contato .wrap{grid-template-columns:1fr}
  }
  @media (max-width:960px){
    .topo .wrap{grid-template-columns:1fr auto}
    .topo .acao{display:none}
    .menu{position:fixed;inset:calc(68px + env(safe-area-inset-top)) 0 auto 0;flex-direction:column;align-items:stretch;gap:0;padding:8px 20px 20px;background:#08080A;color:#fff;display:none;box-shadow:0 24px 40px -20px rgba(0,0,0,.4)}
    .topo.claro .menu{background:#fff;color:var(--tinta)}
    .menu.aberto{display:flex}
    .menu li a{display:block;padding:14px 2px;border-bottom:1px solid rgba(127,127,127,.18);opacity:1;font-size:1rem}
    .menu .so-celular{display:block;margin-top:14px}
    .menu .so-celular .botao{width:100%;justify-content:center}
    .menu .so-celular a.botao.contorno{display:flex;background:transparent;color:inherit;border-color:rgba(127,127,127,.45);padding:12px 22px;border-bottom:1px solid rgba(127,127,127,.45)}
    .menu .so-celular + .so-celular{margin-top:8px}
    .abrir-menu{display:inline-flex}
    .cab-duplo{grid-template-columns:1fr !important;gap:14px}
    .cab-duplo .rotulo{padding-top:0}
    .duas{grid-template-columns:1fr}
    .nota{justify-self:start}
  }
  @media (min-width:961px){ .menu .so-celular{display:none} }
  @media (max-height:640px){ .hero .pe{display:none} .hero{padding-bottom:3vh} }
  @media (max-width:640px){
    dialog.contato-modal{width:100vw;max-width:100vw;height:100dvh;max-height:100dvh;border-radius:0;scrollbar-width:auto}
    .contato-form{padding:calc(16px + env(safe-area-inset-top)) 18px calc(18px + env(safe-area-inset-bottom))}
    .campos{grid-template-columns:1fr}
    .contato-pe .lado{align-items:stretch} .lgpd{text-align:left}
    .contato-acoes .botao{flex:1;justify-content:center}
  }
  @media (max-width:620px){
    .recursos-grade,.tres{grid-template-columns:1fr}
    .dor{min-height:180px}
    .cartao-escuro{min-height:300px}
    .colunas{grid-template-columns:repeat(2,minmax(0,1fr))}
    .frase-caixa{flex-direction:column;align-items:stretch;padding:8px}
    .frase-caixa input{padding:10px 12px}
    .hero .pe{display:none}
    .hero{--tam:min(220px,22vh,52vw);padding-bottom:4vh}
    .hero h1{font-size:min(8.6vw,5.4vh)}
    .hero .lead{font-size:max(.8rem,min(1rem,2.3vh))}
  }
  @media (prefers-reduced-motion:reduce){
    *{animation:none !important;scroll-behavior:auto !important}
    .mapa-vivo .pino{opacity:1}
    .mapa-marca .ondas span:first-child{opacity:.4;transform:scale(1.6)}
    .js .surge{opacity:1;filter:none;transform:none;transition:none}
  }
</style>
</head>
<body>

<header class="topo" id="topo">
  <div class="wrap">
    <a class="marca" href="#inicio" aria-label="InvenTour, início"><img src="/assets/icone.svg" alt="" width="30" height="30"><span class="palavra">Inven<em>Tour</em></span></a>
    <ul class="menu" id="menu">
      <li><a href="#como-funciona">Como funciona</a></li>
      <li><a href="#recursos">O que muda</a></li>
      <li><a href="#para-quem">Para quem</a></li>
      <li><a href="#ecossistema">Ecossistema</a></li>
      <li><a href="#solucao">A solução</a></li>
      <li><a href="#quem-faz">Quem faz</a></li>
      <li class="so-celular"><button type="button" class="botao" data-abrir-contato data-assunto="demonstracao">Agendar demonstração</button></li>
      <li class="so-celular"><a class="botao contorno" href="https://app.inventour.com.br/login" target="_blank" rel="noopener">Entrar no painel</a></li>
    </ul>
    <div class="acao">
      <a class="entrar" href="https://app.inventour.com.br/login" target="_blank" rel="noopener">Entrar</a>
      <button type="button" class="botao pequeno" data-abrir-contato data-assunto="demonstracao">Agendar demonstração</button>
    </div>
    <button type="button" class="abrir-menu" aria-controls="menu" aria-expanded="false" aria-label="Abrir o menu">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 8h16M4 16h16"/></svg>
    </button>
  </div>
</header>

<main id="inicio">
  <section class="hero escuro" data-tom="escuro">
    <div class="faixa" aria-hidden="true"></div>
    <div class="wrap">
      <!-- O mesmo mapa vivo da entrada do painel (explosaoDaMarca em
           app/svg.php): rota que se desenha entre cinco pinos e as ondas
           de localização, aqui em luz sobre o escuro. -->
      <div class="mapa-marca" aria-hidden="true">
        <div class="halo"></div>
        <svg class="mapa-vivo" viewBox="0 0 400 400" aria-hidden="true" focusable="false">
          <defs><clipPath id="mapa-redondo"><circle cx="200" cy="200" r="188"/></clipPath></defs>
          <circle class="mapa-disco" cx="200" cy="200" r="188"/>
          <g clip-path="url(#mapa-redondo)"><g class="curvas"><path d="M-20 90C60 60 120 120 200 96S330 40 420 70"/><path d="M-20 150C70 120 130 180 210 156S340 100 420 132"/><path d="M-20 262C80 236 140 296 220 270S350 214 420 246"/><path d="M-20 322C70 300 150 352 230 330S360 282 420 306"/><ellipse cx="300" cy="190" rx="54" ry="34"/><ellipse cx="300" cy="190" rx="30" ry="17"/><ellipse cx="110" cy="205" rx="40" ry="26"/></g><g class="grade"><path d="M0 200H400M200 0V400"/><circle cx="200" cy="200" r="120"/></g></g>
          <path class="rota" d="M96 128C160 70 236 70 298 92S352 190 334 246 230 330 150 312 50 290 62 236"/>
          <g transform="translate(96 128)"><g class="pino verde"><ellipse class="sombra" cx="0" cy="1" rx="7" ry="2.4"/><path d="M0 0C-6-9-11-14-11-21a11 11 0 1 1 22 0c0 7-5 12-11 21z"/><circle cx="0" cy="-21" r="4.2"/><circle class="ping" cx="0" cy="0" r="6"/></g></g>
          <g transform="translate(298 92)"><g class="pino ouro"><ellipse class="sombra" cx="0" cy="1" rx="7" ry="2.4"/><path d="M0 0C-6-9-11-14-11-21a11 11 0 1 1 22 0c0 7-5 12-11 21z"/><circle cx="0" cy="-21" r="4.2"/><circle class="ping" cx="0" cy="0" r="6"/></g></g>
          <g transform="translate(334 246)"><g class="pino azul"><ellipse class="sombra" cx="0" cy="1" rx="7" ry="2.4"/><path d="M0 0C-6-9-11-14-11-21a11 11 0 1 1 22 0c0 7-5 12-11 21z"/><circle cx="0" cy="-21" r="4.2"/><circle class="ping" cx="0" cy="0" r="6"/></g></g>
          <g transform="translate(150 312)"><g class="pino verde"><ellipse class="sombra" cx="0" cy="1" rx="7" ry="2.4"/><path d="M0 0C-6-9-11-14-11-21a11 11 0 1 1 22 0c0 7-5 12-11 21z"/><circle cx="0" cy="-21" r="4.2"/><circle class="ping" cx="0" cy="0" r="6"/></g></g>
          <g transform="translate(62 236)"><g class="pino ouro"><ellipse class="sombra" cx="0" cy="1" rx="7" ry="2.4"/><path d="M0 0C-6-9-11-14-11-21a11 11 0 1 1 22 0c0 7-5 12-11 21z"/><circle cx="0" cy="-21" r="4.2"/><circle class="ping" cx="0" cy="0" r="6"/></g></g>
        </svg>
        <div class="ondas"><span></span><span></span><span></span></div>
        <img class="emblema" src="/assets/icone.svg" alt="" width="96" height="96">
      </div>
      <span class="rotulo">Inteligência em informações turísticas</span>
      <h1>O inventário turístico que <em>não morre no dia seguinte</em>.</h1>
      <p class="lead">O InvenTour transforma o Inventário da Oferta Turística em dado vivo: coletado em campo, mantido pelo próprio trade, homologado pelo município, publicado para o turista e medido em tempo real.</p>
      <div class="acoes">
        <button type="button" class="botao branco" data-abrir-contato data-assunto="demonstracao">Agendar demonstração
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
        <a class="botao fantasma" href="#como-funciona">Como funciona
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></a>
      </div>
    </div>
    <p class="pe">Prefeituras · COMTUR · Regiões turísticas e IGR · Turismólogos e consultores · Trade turístico</p>
  </section>

  <section class="gelo" data-tom="claro">
    <div class="wrap">
      <div class="surge">
        <span class="rotulo">O apagão de dados do turismo</span>
        <h2 class="titulo-grande" style="margin-top:18px">O município paga pelo inventário e recebe um PDF.</h2>
        <p class="sub">No dia seguinte, os dados começam a envelhecer.</p>
        <p class="texto" style="margin-top:26px">Empresas fecham, hotéis novos abrem, o número de leitos muda. É a falta que os diagnósticos de Destino Turístico Inteligente apontam: tecnologia para gerir a oferta e ligá-la ao visitante.</p>
      </div>
      <div class="dores">
        <article class="dor surge"><small>01</small><h3>Relatório estático</h3><p>Word ou PDF, entregue uma vez e desatualizado logo depois.</p></article>
        <article class="dor surge"><small>02</small><h3>Recomeço a cada mandato</h3><p>Arquivos se perdem na troca de gestão e o mapeamento recomeça do zero.</p></article>
        <article class="dor surge"><small>03</small><h3>Trade invisível</h3><p>Hotéis, restaurantes e atrativos não aparecem, ou aparecem com dado errado.</p></article>
        <article class="dor surge"><small>04</small><h3>Turista frustrado</h3><p>Telefone que não atende, endereço que mudou, lugar que já fechou.</p></article>
        <article class="dor surge"><small>05</small><h3>Site fora do ar na eleição</h3><p>Sites municipais saem do ar por restrição legal e a promoção do destino para.</p></article>
      </div>
    </div>
  </section>

  <section id="como-funciona" data-tom="claro">
    <div class="wrap">
      <div class="cab-duplo surge" style="grid-template-columns:2fr 1fr;align-items:end">
        <div>
          <span class="rotulo">Como funciona</span>
          <h2 class="titulo-medio" style="margin-top:18px">Uma plataforma, três camadas.</h2>
        </div>
        <div class="nota"><b>Da coleta em campo ao comportamento do visitante.</b><span>O mesmo dado, conferido uma vez, serve ao técnico, ao turista e à gestão.</span></div>
      </div>
      <div class="tres camadas">
        <article class="cartao escuro-cartao surge">
          <span class="rotulo">Camada 1</span>
          <h3>Back-office técnico</h3>
          <p>O trabalho de campo do turismólogo, digital e na nuvem.</p>
          <ul>
            <li>As 54 fichas do Inventário da Oferta Turística do MTur, item a item</li>
            <li>App de campo que funciona sem sinal, com GPS, mapa e fotos</li>
            <li>O trade cadastra e atualiza os próprios dados</li>
            <li>O município confere e homologa cada registro</li>
            <li>Caderno oficial do inventário em PDF, com QR de verificação</li>
          </ul>
        </article>
        <article class="cartao surge">
          <span class="rotulo">Camada 2</span>
          <h3>Web app oficial do destino</h3>
          <p>O portal de turismo da cidade, só com a oferta validada.</p>
          <ul>
            <li>Abre na hora, pelo navegador, sem instalar nada</li>
            <li>Onde dormir, onde comer, o que fazer e serviços, com mapa</li>
            <li>Roteiros da equipe e o roteiro montado pelo próprio visitante</li>
            <li>Endereço próprio: cidade.inventour.com.br</li>
            <li><span>Agenda de eventos do <a href="https://eventcity.com.br" target="_blank" rel="noopener">EventCity</a> integrada</span></li>
          </ul>
        </article>
        <article class="cartao surge">
          <span class="rotulo">Camada 3</span>
          <h3>Phygital e inteligência</h3>
          <p>QR Codes pela cidade que ligam o físico ao digital, e os números que saem disso.</p>
          <ul>
            <li>QR Codes urbanos com cartaz pronto e contagem de leituras</li>
            <li>Relatórios mensais e radar do que está ficando desatualizado</li>
            <li>Leitos do destino cruzados com a agenda de eventos</li>
            <li>Diagnóstico de Destino Turístico Inteligente pela metodologia do MTur</li>
          </ul>
        </article>
      </div>
    </div>
  </section>

  <section id="recursos" class="nevoa" data-tom="claro">
    <div class="wrap">
      <div class="cab-duplo surge">
        <span class="rotulo">O que muda</span>
        <h2 class="titulo-medio">Feito para o destino continuar sabendo o que tem, gestão após gestão.</h2>
      </div>
      <div class="recursos-grade">
        <div class="recurso surge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z"/><path d="M9 12l2 2 4-4"/></svg><h3>Continuidade garantida</h3><p>A guarda dos dados fica com o COMTUR, órgão permanente do destino. O portal não depende do mandato e segue no ar nos anos eleitorais.</p></div>
        <div class="recurso surge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5z"/><path d="M8 7h8M8 11h6"/></svg><h3>Do campo ao caderno oficial</h3><p>Turismólogos e consultores fazem o inventário na plataforma, com licença de coleta gratuita, e entregam ao município o caderno oficial gerado por ela. O dado não se perde depois da entrega.</p></div>
        <div class="recurso surge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0"/><path d="M16 11h5M18.5 8.5v5"/></svg><h3>Alimentação distribuída</h3><p>Cada hotel, restaurante e atrativo pede a responsabilidade pelo próprio lugar e mantém o cadastro em dia. O município só modera: o inventário se atualiza sozinho.</p></div>
        <div class="recurso surge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="6" cy="6" r="2.5"/><circle cx="18" cy="6" r="2.5"/><circle cx="12" cy="18" r="2.5"/><path d="M8 7.5l3 8M16 7.5l-3 8M8.5 6h7"/></svg><h3>Um destino ou uma região</h3><p>Cada município tem o seu espaço, o seu endereço e o seu mapa, e a plataforma consolida os portais regionais das Instâncias de Governança Regional.</p></div>
        <div class="recurso surge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/><circle cx="18" cy="17" r="3"/></svg><h3>Ligado aos dados oficiais</h3><p>No padrão do Inventário da Oferta Turística do Ministério do Turismo, com Cadastur, Mapa do Turismo Brasileiro e a divisa do município pelo IBGE na mesma base.</p></div>
        <div class="recurso surge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg><h3>Gestão com evidência</h3><p>O que o visitante procura, por onde passa e o que abre, mais o diagnóstico de Destino Turístico Inteligente: dados para o plano municipal, para o COMTUR e para a jornada DTI.</p></div>
      </div>
    </div>
  </section>

  <section id="para-quem" class="publicos escuro" data-tom="escuro">
    <div class="wrap">
      <div class="cab-duplo surge">
        <span class="rotulo">Para quem</span>
        <h2 class="titulo-medio">Cada um cuida da sua parte, e todos ganham com o dado em dia.</h2>
      </div>
      <div class="duas">
        <article class="cartao-escuro brilho surge">
          <div class="topo-cartao">01 <span class="pilula">Município</span></div>
          <h3>Prefeituras e COMTUR</h3>
          <p>O inventário vivo, o portal oficial do destino e os relatórios de demanda, por assinatura anual.</p>
        </article>
        <article class="cartao-escuro surge">
          <div class="topo-cartao">02 <span class="pilula">Campo</span></div>
          <h3>Turismólogos e consultores</h3>
          <p>A coleta de campo digital, com o caderno oficial pronto para entregar.</p>
        </article>
        <article class="cartao-escuro surge">
          <div class="topo-cartao">03 <span class="pilula">Trade</span></div>
          <h3>Trade turístico</h3>
          <p>Visibilidade com informação certa, atualizada pelo próprio negócio.</p>
        </article>
        <article class="cartao-escuro surge">
          <div class="topo-cartao">04 <span class="pilula">Turista</span></div>
          <h3>Visitante</h3>
          <p>Informação conferida pelo destino, no celular, na hora.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="destaque escuro" data-tom="escuro" style="padding-top:0">
    <div class="wrap">
      <div class="surge">
        <span class="rotulo">O caminho do dado</span>
        <h2 class="titulo-medio">Do PDF que envelhece à base viva.</h2>
        <ul class="lista-ok">
          <li><span><b>Coleta em campo.</b> O app do turismólogo, com ou sem sinal.</span></li>
          <li><span><b>Trade atualiza.</b> Cada lugar mantém o próprio cadastro.</span></li>
          <li><span><b>Município homologa.</b> Só entra o que foi conferido.</span></li>
          <li><span><b>Portal publica.</b> A oferta validada, no celular do visitante.</span></li>
          <li><span><b>QR Code mede.</b> As leituras pela cidade viram número.</span></li>
        </ul>
      </div>
      <div class="painel surge">
        <div class="lado-a"><h3>Inventário tradicional</h3><p>Relatório fechado, feito de tempos em tempos, guardado num arquivo que se perde na troca de gestão.</p></div>
        <div class="lado-b"><h3>Com o InvenTour</h3><p>Base viva e homologada, publicada para o turista, medida pelos QR Codes e guardada pelo COMTUR.</p></div>
      </div>
    </div>
  </section>

  <section id="ecossistema" class="gelo" data-tom="claro">
    <div class="wrap">
      <div class="cab-duplo surge">
        <span class="rotulo">Ecossistema</span>
        <div>
          <h2 class="titulo-medio">A oferta é onde tudo começa.</h2>
          <p class="texto">O InvenTour funciona sozinho. Ligado aos outros dois produtos da família, fecha o ciclo entre oferta, eventos e inteligência sobre o território.</p>
        </div>
      </div>
      <div class="tres">
        <article class="cartao escuro-cartao surge">
          <span class="rotulo">Oferta</span>
          <h3>InvenTour</h3>
          <p>O inventário turístico vivo: atrativos, equipamentos, leitos e serviços, mantidos pelo trade e homologados pelo município.</p>
        </article>
        <article class="cartao surge">
          <span class="rotulo">Eventos</span>
          <h3>EventCity</h3>
          <p>A agenda oficial do destino: eventos, curadoria, conflitos de datas, público e impacto econômico.</p>
          <a href="https://eventcity.com.br" target="_blank" rel="noopener">eventcity.com.br</a>
        </article>
        <article class="cartao surge">
          <span class="rotulo">Inteligência</span>
          <h3>ObservaTour</h3>
          <p>O observatório de turismo: consolida oferta, demanda e território em indicadores comparáveis, boletins e mapas.</p>
          <a href="https://observatour.com.br" target="_blank" rel="noopener">observatour.com.br</a>
        </article>
      </div>
    </div>
  </section>

<!-- ==========================================================================
  Seção "Uma solução, três plataformas". Softsul Software.

  O MESMO bloco vai nas três landing pages (eventcity.com.br,
  inventour.com.br e observatour.com.br). Só muda o data-aqui da <section>:
  "eventcity", "inventour" ou "observatour", que marca "Você está aqui" no
  cartão do site atual. Tudo tem o prefixo tri- para não conflitar com o CSS
  de cada site; a fonte é herdada do site.

  Arquivos: a pasta triade/ (emblemas, capa dos vídeos e os dois vídeos) vai
  na raiz de cada site, em /triade/. Fonte: docs/pitch-triade/site/ no
  repositório do EventCity. Os vídeos são gerados por docs/pitch-triade/video/.
=========================================================================== -->
<section class="tri" id="solucao" data-aqui="inventour" data-tom="escuro" aria-labelledby="tri-titulo">
<style>
  .tri{--tri-it:#18A890;--tri-ec:#E81850;--tri-ot:#7B70E0;--tri-fundo:#0B1628;
    background:radial-gradient(60% 50% at 0% 0%,rgba(24,168,144,.22),transparent 70%),radial-gradient(55% 50% at 100% 100%,rgba(75,63,181,.32),transparent 70%),var(--tri-fundo);
    color:#fff;padding:clamp(80px,11vw,140px) 0;position:relative}
  .tri *{box-sizing:border-box}
  .tri-wrap{width:min(1180px,100% - 40px);margin:0 auto}
  .tri-rotulo{display:block;font-size:.72rem;font-weight:600;letter-spacing:.16em;text-transform:uppercase;color:rgba(255,255,255,.6)}
  .tri h2{font-size:clamp(2rem,4.4vw,3.6rem);line-height:1.05;letter-spacing:-.035em;font-weight:500;margin:16px 0 0;max-width:20ch;color:#fff}
  .tri-lead{font-size:clamp(1rem,1.4vw,1.15rem);line-height:1.6;color:rgba(255,255,255,.74);max-width:62ch;margin:22px 0 0}
  .tri-lead b{color:#fff;font-weight:600}
  .tri-cor{display:flex;width:120px;height:5px;border-radius:3px;overflow:hidden;margin-top:26px}
  .tri-cor i{flex:1}.tri-cor i:nth-child(1){background:var(--tri-it)}.tri-cor i:nth-child(2){background:var(--tri-ec)}.tri-cor i:nth-child(3){background:var(--tri-ot)}

  .tri-video{margin-top:clamp(36px,5vw,56px);border-radius:22px;overflow:hidden;background:#000;box-shadow:0 30px 80px rgba(0,0,0,.45);border:1px solid rgba(255,255,255,.14);aspect-ratio:16/9}
  .tri-video video{display:block;width:100%;height:100%;object-fit:cover}

  .tri-tres{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-top:22px}
  .tri-p{position:relative;display:flex;flex-direction:column;gap:6px;padding:24px 24px 26px;border-radius:22px;text-decoration:none;color:#fff;
    background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.14);transition:border-color .2s,background .2s,transform .2s}
  .tri-p:hover{background:rgba(255,255,255,.09);border-color:rgba(255,255,255,.32);transform:translateY(-2px)}
  .tri-p:focus-visible{outline:2px solid #fff;outline-offset:3px}
  .tri-p img{width:46px;height:46px;background:#fff;border-radius:50%;padding:6px;margin-bottom:10px}
  .tri-p em{font-style:normal;font-size:.68rem;font-weight:600;letter-spacing:.16em;text-transform:uppercase}
  .tri-p.it em{color:#5FD6BF}.tri-p.ec em{color:#FF6F95}.tri-p.ot em{color:#A79EF5}
  .tri-p b{font-size:1.5rem;font-weight:600;letter-spacing:-.02em}
  .tri-p span{color:rgba(255,255,255,.7);font-size:.95rem;line-height:1.5}
  .tri-p .tri-ir{margin-top:auto;padding-top:14px;font-size:.84rem;color:rgba(255,255,255,.85);display:flex;align-items:center;gap:6px}
  .tri-p .tri-ir svg{width:15px;height:15px}
  .tri-p::before{content:"";position:absolute;left:24px;right:24px;top:0;height:3px;border-radius:0 0 3px 3px}
  .tri-p.it::before{background:var(--tri-it)}.tri-p.ec::before{background:var(--tri-ec)}.tri-p.ot::before{background:var(--tri-ot)}
  .tri-selo{position:absolute;top:22px;right:20px;font-style:normal;font-size:.62rem;font-weight:600;letter-spacing:.12em;text-transform:uppercase;padding:5px 10px;border-radius:999px}
  .tri-selo.dev{background:#F2B33D;color:#10203A}
  .tri-selo.aqui{display:none;background:#fff;color:#10203A}
  .tri[data-aqui="inventour"] .tri-p.it .aqui,.tri[data-aqui="eventcity"] .tri-p.ec .aqui,.tri[data-aqui="observatour"] .tri-p.ot .aqui{display:inline-block}
  .tri[data-aqui="observatour"] .tri-p.ot .dev{top:54px}
  .tri[data-aqui="inventour"] .tri-p.it,.tri[data-aqui="eventcity"] .tri-p.ec,.tri[data-aqui="observatour"] .tri-p.ot{background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.38)}

  .tri-juntas{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:28px;margin-top:clamp(40px,6vw,64px);padding-top:30px;border-top:1px solid rgba(255,255,255,.14)}
  .tri-juntas h3{font-size:1.1rem;font-weight:600;letter-spacing:-.01em;margin:0 0 8px;color:#fff;line-height:1.3}
  .tri-juntas p{color:rgba(255,255,255,.66);font-size:.93rem;line-height:1.55;margin:0}
  .tri-bolas{display:flex;gap:5px;margin-bottom:12px}.tri-bolas i{width:11px;height:11px;border-radius:50%}
  .tri-bolas .it{background:var(--tri-it)}.tri-bolas .ec{background:var(--tri-ec)}.tri-bolas .ot{background:var(--tri-ot)}

  .tri-acoes{display:flex;flex-wrap:wrap;align-items:center;gap:14px;margin-top:clamp(40px,6vw,60px)}
  .tri-bt{display:inline-flex;align-items:center;gap:10px;font:inherit;font-weight:500;font-size:.95rem;padding:13px 24px;border-radius:999px;cursor:pointer;text-decoration:none;
    background:#fff;color:#10203A;border:1px solid #fff;transition:transform .2s}
  .tri-bt:hover{transform:translateY(-1px)}
  .tri-bt.contorno{background:transparent;color:#fff;border-color:rgba(255,255,255,.4)}
  .tri-bt svg{width:17px;height:17px}

  .tri-modal{margin:auto;position:fixed;inset:0;width:min(1180px,100% - 24px);height:fit-content;max-height:calc(100% - 24px);padding:0;border:0;border-radius:18px;background:#000;overflow:hidden}
  .tri-modal::backdrop{background:rgba(5,10,20,.82)}
  .tri-modal video{display:block;width:100%;height:auto;max-height:calc(100vh - 80px)}
  .tri-modal .tri-fechar{position:absolute;top:10px;right:10px;z-index:1;width:40px;height:40px;border-radius:50%;border:0;background:rgba(255,255,255,.92);color:#10203A;font-size:1.4rem;line-height:1;cursor:pointer}

  @media (max-width:900px){.tri-tres,.tri-juntas{grid-template-columns:1fr}}
</style>
  <div class="tri-wrap">
    <span class="tri-rotulo">Uma solução, três plataformas</span>
    <h2 id="tri-titulo">O turismo inteligente do município, em três peças que trabalham juntas.</h2>
    <p class="tri-lead">O <b>InvenTour</b> mostra o que a cidade tem. O <b>EventCity</b> organiza o que acontece. O <b>ObservaTour</b> vai medir o que isso traz. Cada uma funciona sozinha; juntas, uma alimenta a outra, e a informação é digitada uma vez só.</p>
    <div class="tri-cor" aria-hidden="true"><i></i><i></i><i></i></div>

    <div class="tri-video">
      <video controls playsinline preload="none" poster="/triade/capa.jpg" aria-label="Vídeo: turismo inteligente no município, em dois minutos">
        <source src="/triade/Turismo-Inteligente-video-curto.mp4" type="video/mp4">
      </video>
    </div>

    <div class="tri-tres">
      <a class="tri-p it" href="https://inventour.com.br" target="_blank" rel="noopener">
        <i class="tri-selo aqui">Você está aqui</i>
        <img src="/triade/emblema-inventour.svg" alt="">
        <em>Conhecer</em><b>InvenTour</b>
        <span>O inventário turístico vivo e o portal da cidade, com formulários baseados em metodologia oficial.</span>
        <span class="tri-ir">inventour.com.br <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg></span>
      </a>
      <a class="tri-p ec" href="https://eventcity.com.br" target="_blank" rel="noopener">
        <i class="tri-selo aqui">Você está aqui</i>
        <img src="/triade/emblema-eventcity.svg" alt="">
        <em>Movimentar</em><b>EventCity</b>
        <span>A agenda oficial de eventos, com curadoria do conselho, alertas de conflito e impacto medido.</span>
        <span class="tri-ir">eventcity.com.br <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg></span>
      </a>
      <a class="tri-p ot" href="https://observatour.com.br" target="_blank" rel="noopener">
        <i class="tri-selo aqui">Você está aqui</i>
        <i class="tri-selo dev">Em desenvolvimento</i>
        <img src="/triade/emblema-observatour.svg" alt="">
        <em>Medir</em><b>ObservaTour</b>
        <span>O observatório do turismo: dados oficiais, pesquisas com o visitante e indicadores.</span>
        <span class="tri-ir">observatour.com.br <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg></span>
      </a>
    </div>

    <div class="tri-juntas">
      <div><div class="tri-bolas" aria-hidden="true"><i class="it"></i><i class="ec"></i></div>
        <h3>O lugar e os seus eventos, juntos</h3>
        <p>A página de um teatro ou de um parque no portal da cidade mostra o que vai acontecer ali.</p></div>
      <div><div class="tri-bolas" aria-hidden="true"><i class="it"></i><i class="ec"></i></div>
        <h3>Leitos contra eventos</h3>
        <p>Os leitos do inventário entram no alerta de hospedagem da agenda. A gestão vê as noites apertadas antes.</p></div>
      <div><div class="tri-bolas" aria-hidden="true"><i class="it"></i><i class="ec"></i><i class="ot"></i></div>
        <h3>Um boletim com tudo</h3>
        <p>Oferta, agenda, dados oficiais e pesquisas no mesmo relatório, com a identidade do município. Em desenvolvimento.</p></div>
    </div>

    <div class="tri-acoes">
      <button type="button" class="tri-bt" data-tri-completo>
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
        Assistir à apresentação completa</button>
      <span class="tri-rotulo" style="letter-spacing:.1em">Cerca de 7 minutos, narrada e legendada</span>
    </div>
  </div>

  <dialog class="tri-modal" id="tri-modal" aria-label="Apresentação completa">
    <button type="button" class="tri-fechar" data-tri-fechar aria-label="Fechar">&times;</button>
    <video controls playsinline preload="none" poster="/triade/capa.jpg">
      <source src="/triade/Turismo-Inteligente-video-completo.mp4" type="video/mp4">
    </video>
  </dialog>
<script>
(function () {
  var m = document.getElementById('tri-modal');
  if (!m || !m.showModal) { return; }
  var v = m.querySelector('video');
  document.querySelectorAll('[data-tri-completo]').forEach(function (b) {
    b.addEventListener('click', function () {
      var curto = document.querySelector('.tri-video video');
      if (curto) { curto.pause(); }
      m.showModal(); m.querySelector('[data-tri-fechar]').focus();
      try { v.play(); } catch (e) { }
    });
  });
  m.querySelector('[data-tri-fechar]').addEventListener('click', function () { m.close(); });
  m.addEventListener('click', function (e) { if (e.target === m) { m.close(); } });
  m.addEventListener('close', function () { v.pause(); });
})();
</script>
</section>

  <section id="quem-faz" class="autoria" data-tom="claro">
    <div class="wrap">
      <div class="surge">
        <span class="rotulo">Quem faz</span>
        <h2 class="titulo-grande" style="margin-top:18px">Tecnologia e turismo, juntos desde o primeiro dia.</h2>
      </div>
      <div class="duas" style="margin-top:clamp(48px,7vw,90px)">
        <article class="cartao surge">
          <span class="rotulo">01 · Tecnologia</span>
          <h3>Softsul Software</h3>
          <p>Tecnologia, segurança, infraestrutura e suporte. Desenvolve sistemas de gestão para o setor público e privado há mais de 30 anos.</p>
          <a href="https://softsul.com" target="_blank" rel="noopener">softsul.com</a>
        </article>
        <article class="cartao surge">
          <span class="rotulo">02 · Turismo</span>
          <h3>Zapping Consultoria</h3>
          <p>Produto, metodologia e governança de turismo. Experiência com inventários, diagnósticos, conselhos municipais e destinos.</p>
          <a href="https://azapping.com.br" target="_blank" rel="noopener">azapping.com.br</a>
        </article>
      </div>
    </div>
  </section>

  <section class="partida nevoa" data-tom="claro">
    <div class="wrap surge">
      <span class="rotulo">Seu ponto de partida</span>
      <h2 class="titulo-medio">Quer levar o InvenTour para o seu destino?</h2>
      <p class="texto">Prefeitura, COMTUR, IGR, turismólogo ou consultor: conte quem você é e marcamos uma conversa com a demonstração.</p>
      <form class="frase" id="frase">
        <label for="frase-texto">Descreva em uma frase</label>
        <div class="frase-caixa">
          <input id="frase-texto" maxlength="300" placeholder="Ex.: atualizar o inventário e abrir o portal da cidade" autocomplete="off">
          <button type="submit" class="botao">Agendar demonstração
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
        </div>
      </form>
      <div class="comece">
        <small>Ou comece por aqui</small>
        <div class="chips">
          <button type="button" class="chip">Fazer o inventário da oferta turística</button>
          <button type="button" class="chip">Abrir o portal de turismo da cidade</button>
          <button type="button" class="chip">Espalhar QR Codes pela cidade</button>
          <button type="button" class="chip">Fazer o diagnóstico de Destino Turístico Inteligente</button>
        </div>
      </div>
    </div>
  </section>

  <section class="contato" data-tom="claro">
    <div class="wrap">
      <div class="surge">
        <span class="rotulo">Contato</span>
        <h2 class="titulo-medio">Leve o InvenTour para o seu destino.</h2>
        <div class="acoes">
          <button type="button" class="botao" data-abrir-contato data-assunto="demonstracao">Agendar demonstração</button>
          <a class="botao contorno" href="https://app.inventour.com.br/login" target="_blank" rel="noopener">Entrar no painel</a>
        </div>
      </div>
      <nav class="colunas" aria-label="Rodapé">
        <div><b>Plataforma</b><a href="#como-funciona">Como funciona</a><a href="#recursos">O que muda</a><a href="#para-quem">Para quem</a><a href="#ecossistema">Ecossistema</a><a href="#solucao">A solução</a></div>
        <div><b>Acesso</b><a href="https://app.inventour.com.br/login" target="_blank" rel="noopener">Entrar</a><a href="https://app.inventour.com.br/privacidade" target="_blank" rel="noopener">Privacidade</a><button type="button" data-abrir-contato data-assunto="outro">Fale conosco</button></div>
        <div><b>Autoria</b><a href="https://softsul.com" target="_blank" rel="noopener">Softsul Software</a><a href="https://azapping.com.br" target="_blank" rel="noopener">Zapping Consultoria</a><span>Paraná, Brasil</span></div>
      </nav>
    </div>
  </section>
</main>

<footer>
  <div class="wrap">
    <div><span class="marca"><img src="/assets/icone.svg" alt="" width="28" height="28"><span class="palavra">Inven<em>Tour</em></span></span><small>O inventário vivo do seu destino.</small></div>
    <span class="direita">Da mesma equipe do <a href="https://eventcity.com.br" target="_blank" rel="noopener">EventCity</a> e do <a href="https://observatour.com.br" target="_blank" rel="noopener">ObservaTour</a>.</span>
    <span class="direita">Produto <a href="https://softsul.com" target="_blank" rel="noopener">Softsul Software</a> e <a href="https://azapping.com.br" target="_blank" rel="noopener">Zapping Consultoria</a> · © 2026 InvenTour</span>
  </div>
</footer>

<dialog class="contato-modal" id="modal-contato" aria-labelledby="contato-titulo">
  <form class="contato-form" novalidate>
    <div class="contato-cab"><h2 id="contato-titulo">Fale conosco</h2><button type="button" class="fechar" data-fechar-contato aria-label="Fechar">&times;</button></div>
    <p class="contato-sub">Conte quem você é e o que precisa. Respondemos no e-mail que você informar.</p>
    <div class="campos">
      <div class="c inteiro"><span class="rot">Assunto</span>
        <div class="pilulas" role="radiogroup" aria-label="Assunto">
          <label><input type="radio" name="assunto" value="demonstracao" checked>Quero uma demonstração</label>
          <label><input type="radio" name="assunto" value="outro">Outro assunto</label>
        </div></div>
      <div class="c"><label for="contato-nome">Nome</label><input id="contato-nome" name="nome" autocomplete="name" maxlength="120" required></div>
      <div class="c"><label for="contato-email">E-mail</label><input id="contato-email" name="email" type="email" autocomplete="email" maxlength="160" required></div>
      <div class="c"><label for="contato-fone">WhatsApp</label><input id="contato-fone" name="fone" type="tel" autocomplete="tel" maxlength="20" placeholder="(46) 99999-9999"></div>
      <div class="c"><label for="contato-cidade">Cidade e UF</label><input id="contato-cidade" name="cidade" maxlength="80" placeholder="Pato Branco, PR"></div>
      <div class="c inteiro"><label for="contato-orgao">Órgão ou empresa</label><input id="contato-orgao" name="orgao" maxlength="120" placeholder="Prefeitura, conselho, IGR, consultoria, hotel"></div>
      <div class="c inteiro"><span class="rot">Você é</span>
        <div class="pilulas" role="radiogroup" aria-label="Você é">
          <label><input type="radio" name="perfil" value="Prefeitura ou secretaria de turismo" checked>Prefeitura</label>
          <label><input type="radio" name="perfil" value="COMTUR ou conselho">COMTUR</label>
          <label><input type="radio" name="perfil" value="Instância de Governança Regional (IGR)">IGR</label>
          <label><input type="radio" name="perfil" value="Turismólogo ou consultor">Turismólogo ou consultor</label>
          <label><input type="radio" name="perfil" value="Trade turístico">Trade turístico</label>
          <label><input type="radio" name="perfil" value="Outro">Outro</label>
        </div></div>
      <div class="c inteiro"><label for="contato-recado">Mensagem (opcional)</label><textarea id="contato-recado" name="recado" rows="3" maxlength="3000" placeholder="O que vocês querem resolver no turismo da cidade"></textarea></div>
    </div>
    <input type="hidden" name="mensagem" value=""><input type="hidden" name="pagina" value="https://inventour.com.br/">
    <div class="isca" aria-hidden="true"><label for="contato-site">Não preencha</label><input id="contato-site" name="site" tabindex="-1" autocomplete="off"></div>
    <div class="contato-pe">
      <div class="captcha"></div>
      <div class="lado">
        <p class="recado" role="alert" hidden></p>
        <div class="contato-acoes"><button type="button" class="botao contorno" data-fechar-contato>Cancelar</button><button type="submit" class="botao enviar">Enviar</button></div>
        <p class="lgpd">Usamos o seu contato só para responder e, se for o caso, marcar a demonstração.</p>
      </div>
    </div>
  </form>
</dialog>

<script>
(function () {
  'use strict';
  // Topo: fica com fundo ao rolar e troca de tom conforme a seção por baixo.
  var topo = document.getElementById('topo'), secoes = document.querySelectorAll('[data-tom]');
  function ajustarTopo() {
    topo.classList.toggle('rolou', window.scrollY > 10);
    var y = 34, tom = 'escuro';
    for (var i = 0; i < secoes.length; i++) {
      var r = secoes[i].getBoundingClientRect();
      if (r.top <= y && r.bottom > y) { tom = secoes[i].getAttribute('data-tom'); break; }
    }
    topo.classList.toggle('claro', tom === 'claro');
  }
  window.addEventListener('scroll', ajustarTopo, { passive: true }); window.addEventListener('resize', ajustarTopo); ajustarTopo();

  // Menu do celular.
  var menu = document.getElementById('menu'), abrir = document.querySelector('.abrir-menu');
  abrir.addEventListener('click', function () { var a = menu.classList.toggle('aberto'); abrir.setAttribute('aria-expanded', a ? 'true' : 'false'); });

  // Links internos rolam sem deixar # na barra de endereço.
  document.addEventListener('click', function (ev) {
    var a = ev.target.closest('a[href^="#"]'); if (!a) { return; }
    var alvo = document.querySelector(a.getAttribute('href')); if (!alvo) { return; }
    ev.preventDefault(); menu.classList.remove('aberto'); abrir.setAttribute('aria-expanded', 'false');
    alvo.scrollIntoView({ behavior: 'smooth' });
  });

  // Entrada suave dos blocos ao rolar.
  var blocos = document.querySelectorAll('.surge');
  if ('IntersectionObserver' in window) {
    var obs = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('visto'); obs.unobserve(e.target); } }); }, { rootMargin: '0px 0px -8% 0px' });
    blocos.forEach(function (b) { obs.observe(b); });
  } else { blocos.forEach(function (b) { b.classList.add('visto'); }); }

  // Fale conosco: modal com reCAPTCHA que posta no contato do próprio
  // InvenTour (app.inventour.com.br/api/contato), como o site do EventCity.
  // Nada de mailto. CHAVE é a chave pública do reCAPTCHA v2 de
  // inventour.com.br (a secreta fica no config do painel).
  var CHAVE = '6LcJRCwuAAAAAE2arTBJHemZd8th8zxPbus7UL1N', API = 'https://app.inventour.com.br/api/contato';
  var modal = document.getElementById('modal-contato'), form = modal.querySelector('form'), caixa = modal.querySelector('.captcha'),
      recado = modal.querySelector('.recado'), enviar = modal.querySelector('.enviar'), widget = null, pedido = false;
  function avisar(t, bom) { recado.textContent = t; recado.hidden = !t; recado.classList.toggle('bom', !!bom); }
  window.itRecaptchaPronto = function () { if (widget === null && window.grecaptcha) { widget = grecaptcha.render(caixa, { sitekey: CHAVE }); } };
  function carregar() {
    if (pedido) { return; } pedido = true;
    var s = document.createElement('script'); s.async = true; s.src = 'https://www.google.com/recaptcha/api.js?onload=itRecaptchaPronto&render=explicit&hl=pt-BR';
    s.onerror = function () { pedido = false; avisar('Não conseguimos carregar a verificação "Não sou um robô". Tente de novo.'); };
    document.head.appendChild(s);
  }
  function abrirContato(assunto) {
    form.reset(); avisar(''); if (widget !== null) { grecaptcha.reset(widget); }
    var op = form.querySelector('input[name=assunto][value="' + (assunto || 'demonstracao') + '"]');
    if (op) { op.checked = true; }
    modal.showModal(); form.nome.focus(); carregar();
  }

  // Ponto de partida: a frase (ou o atalho) vira a mensagem da demonstração.
  var frase = document.getElementById('frase'), fraseTexto = document.getElementById('frase-texto');
  function demonstrar(t) { abrirContato('demonstracao'); if (t) { form.recado.value = t; } }
  frase.addEventListener('submit', function (ev) { ev.preventDefault(); demonstrar(fraseTexto.value.trim()); });
  document.querySelectorAll('.chip').forEach(function (c) { c.addEventListener('click', function () { demonstrar(c.textContent.trim()); }); });

  document.addEventListener('click', function (ev) {
    var b = ev.target.closest('[data-abrir-contato]');
    if (b) { abrirContato(b.getAttribute('data-assunto')); }
    else if (ev.target.closest('[data-fechar-contato]')) { modal.close(); }
  });
  // Clique no fundo escurecido fecha.
  modal.addEventListener('click', function (ev) { if (ev.target === modal) { modal.close(); } });
  // Enter passa para o próximo campo; na mensagem, quebra linha.
  form.addEventListener('keydown', function (ev) {
    if (ev.key !== 'Enter' || ev.target.tagName === 'TEXTAREA' || ev.target.type === 'submit') { return; }
    var campos = Array.prototype.filter.call(form.querySelectorAll('input:not([type=hidden]):not([type=radio]):not([tabindex="-1"]),textarea'), function (c) { return c.offsetParent; });
    var i = campos.indexOf(ev.target);
    if (i >= 0 && i < campos.length - 1) { ev.preventDefault(); campos[i + 1].focus(); }
    else if (ev.target.type === 'radio') { ev.preventDefault(); }
  });
  form.addEventListener('submit', function (ev) {
    ev.preventDefault();
    if (!form.nome.value.trim()) { avisar('Digite o seu nome.'); form.nome.focus(); return; }
    if (!form.email.value || !form.email.checkValidity()) { avisar('Digite um e-mail válido.'); form.email.focus(); return; }
    var assunto = form.assunto.value, texto = form.recado.value.trim();
    if (assunto === 'outro' && texto.length < 10) { avisar('Escreva a sua mensagem.'); form.recado.focus(); return; }
    if (widget !== null && !grecaptcha.getResponse(widget)) { avisar('Marque a caixa "Não sou um robô".'); return; }
    form.mensagem.value = (assunto === 'demonstracao' ? 'Pedido de demonstração pelo site.' : 'Mensagem pelo Fale conosco do site.')
      + '\nPerfil: ' + form.perfil.value + '\nÓrgão ou empresa: ' + (form.orgao.value.trim() || 'não informado')
      + '\nCidade: ' + (form.cidade.value.trim() || 'não informada') + '\nWhatsApp: ' + (form.fone.value.trim() || 'não informado')
      + (texto ? '\n\n' + texto : '');
    enviar.disabled = true; avisar('Enviando...', true);
    fetch(API, { method: 'POST', body: new URLSearchParams(new FormData(form)) })
      .then(function (r) { return r.json().catch(function () { return { erro: r.status === 429 ? 'Muitos pedidos em pouco tempo. Tente mais tarde.' : 'Não conseguimos enviar agora.' }; }); })
      .then(function (r) {
        enviar.disabled = false;
        if (r && r.ok) {
          form.reset();
          avisar(assunto === 'demonstracao' ? 'Pedido recebido. Entramos em contato para marcar a demonstração.' : 'Mensagem recebida. Respondemos no seu e-mail.', true);
        } else { avisar((r && r.erro) || 'Não conseguimos enviar agora.'); }
        if (widget !== null) { grecaptcha.reset(widget); }
      })
      .catch(function () { enviar.disabled = false; avisar('Sem conexão. Tente de novo.'); });
  });
})();
</script>
</body>
</html>
