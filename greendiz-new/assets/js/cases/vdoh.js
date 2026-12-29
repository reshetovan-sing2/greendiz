(() => {
 'use strict';
 if (!document.querySelector('.vdoh-case')) return;

 const $=(s,r=document)=>r.querySelector(s);
 const $$=(s,r=document)=>[...r.querySelectorAll(s)];
 const reducedMotion=matchMedia('(prefers-reduced-motion:reduce)');

 // Shared Dandelion geometry for authentic visual presentation
 const DANDELION_RAYS=[[0,7,0.4,2.1,60.9,11.4,142.2,-11.4,203.1,1,179.9,0.63,9.3],[5.7,6,0.42,2.2,58.3,-2.5,136.1,2.5,194.4,0,172.8,0.57,8.6],[9.4,4,0.38,1.6,51.9,2.3,121.1,-2.3,173.1,0,153.5,0.64,7.8],[15.6,10,0.42,2.2,70.6,-6.9,164.8,6.9,235.5,1,208.2,0.56,10.9],[22.1,11,0.35,1.9,75,9.7,175,-9.7,250,0,225.4,0.64,9.8],[27.8,3,0.42,1.5,45.8,-2.8,106.9,2.8,152.7,1,130.8,0.68,8.8],[31.8,7,0.39,1.6,61.1,7.6,142.6,-7.6,203.7,0,183,0.56,8.3],[36.9,8,0.38,1.9,64,-1.2,149.4,1.2,213.4,1,186.5,0.66,10.7],[42.1,9,0.4,2.4,68.5,-5.6,159.9,5.6,228.5,1,205.7,0.57,9.1],[48.1,8,0.38,2.5,64.4,-4.2,150.4,4.2,214.8,0,194.5,0.64,8.1],[52.6,10,0.38,2.1,73,-7.5,170.4,7.5,243.4,1,217.2,0.68,10.5],[57.5,6,0.35,2.1,57.1,7.5,133.3,-7.5,190.5,0,171.9,0.57,7.4],[63.8,8,0.44,2.2,63.7,3.3,148.6,-3.3,212.3,0,186.3,0.62,10.4],[67.3,8,0.44,1.6,64.9,7.3,151.4,-7.3,216.2,1,191.7,0.65,9.8],[75.9,5,0.38,2.2,54,7.5,126.1,-7.5,180.1,1,156,0.59,9.6],[80,6,0.36,1.8,59.6,6.9,139.1,-6.9,198.8,1,175.7,0.63,9.2],[84.3,3,0.43,1.5,47.6,6.4,111,-6.4,158.6,0,136.6,0.68,8.8],[90.3,8,0.34,2,66.4,-0.1,155,0.1,221.4,1,196.7,0.67,9.9],[93.7,2,0.4,2.4,42.8,4.7,99.8,-4.7,142.6,0,120.1,0.7,9],[98.9,3,0.38,2.1,47.2,-2.1,110.2,2.1,157.4,1,137.2,0.56,8.1],[105.7,4,0.41,1.9,51.7,-2.4,120.6,2.4,172.3,0,152.6,0.61,7.9],[112.9,4,0.36,1.8,52.7,5.2,122.9,-5.2,175.6,0,155.5,0.65,8],[114.6,2,0.42,2.4,45.8,-8.9,107,8.9,152.8,1,136.2,0.64,6.7],[123,9,0.35,2.3,67.5,-14.8,157.4,14.8,224.8,1,198.4,0.57,10.6],[126.5,2,0.4,2.1,43.5,5.1,101.6,-5.1,145.1,0,123.3,0.66,8.7],[131.9,9,0.36,2.2,68.7,-13.3,160.4,13.3,229.1,1,206.9,0.63,8.9],[139.4,10,0.43,2.1,71.5,-16.9,166.9,16.9,238.5,0,213.2,0.59,10.1],[144.7,3,0.39,2.6,45.6,10.4,106.4,-10.4,152,1,129.9,0.62,8.8],[148,2,0.35,2.5,44.2,-9.7,103.2,9.7,147.5,0,130.9,0.64,6.6],[152.5,10,0.42,1.6,73.9,-9,172.5,9,246.5,0,223.9,0.61,9],[157.5,5,0.43,2,55.8,2.4,130.2,-2.4,186.1,0,167.7,0.6,7.3],[164.4,7,0.39,1.8,61.7,14.7,144,-14.7,205.7,0,185,0.61,8.3],[168,4,0.34,2.3,50.1,-10.9,117,10.9,167.1,1,146,0.58,8.4],[174.5,9,0.4,1.9,69,6.5,161,-6.5,230,0,204.8,0.69,10.1],[179.4,9,0.35,2.3,67.2,0.8,156.9,-0.8,224.1,1,203.3,0.69,8.3],[186.8,2,0.38,2.1,45.3,5.1,105.8,-5.1,151.1,0,128.9,0.69,8.9],[190.4,4,0.41,1.6,49.9,5.4,116.4,-5.4,166.3,0,147.7,0.57,7.4],[195.6,9,0.43,1.6,68.3,8.8,159.4,-8.8,227.8,1,204.1,0.58,9.5],[199.4,11,0.41,1.9,74,-8.2,172.8,8.2,246.8,0,222.9,0.66,9.6],[206.9,11,0.42,1.9,74.7,1.9,174.2,-1.9,248.9,1,222.5,0.68,10.6],[210.3,7,0.41,1.7,61.6,0.9,143.8,-0.9,205.4,0,183.3,0.59,8.8],[216.3,2,0.38,2.1,43.6,-9.3,101.7,9.3,145.3,0,123.5,0.58,8.7],[220.7,1,0.43,2.5,41.9,-1.8,97.8,1.8,139.6,1,121.9,0.6,7.1],[228.1,0,0.4,2.3,38.2,6,89.1,-6,127.3,0,110.4,0.69,6.8],[233.4,3,0.35,2.4,47.5,-7.2,110.8,7.2,158.2,1,141.9,0.57,6.5],[236.6,10,0.34,1.5,70.5,-4.9,164.4,4.9,234.9,1,208.2,0.67,10.7],[243.4,0,0.34,2.1,38.3,-2.5,89.4,2.5,127.7,1,113.2,0.68,5.8],[250.3,4,0.35,1.5,50.7,-9.3,118.3,9.3,169,0,150,0.66,7.6],[255.1,5,0.39,2.2,56,-5.6,130.7,5.6,186.7,0,162.7,0.65,9.6],[259,8,0.38,2.6,66.7,-2.8,155.5,2.8,222.2,1,198.7,0.65,9.4],[263.1,8,0.4,2.4,64.8,-9.6,151.1,9.6,215.9,0,195.4,0.58,8.2],[271.7,6,0.36,2.5,57.1,-14.8,133.2,14.8,190.3,1,169.9,0.63,8.2],[276.6,10,0.43,2.1,72.4,-3.9,168.9,3.9,241.2,1,218.6,0.6,9.1],[279.1,1,0.35,2.2,40.1,-4.3,93.5,4.3,133.5,0,117.1,0.59,6.6],[286,8,0.43,2,63.9,-10.5,149.1,10.5,213.1,1,188,0.65,10],[290.5,3,0.37,2.2,46.7,-8.4,108.9,8.4,155.6,1,135.2,0.59,8.2],[295.5,0,0.35,2.1,38.9,-3.7,90.9,3.7,129.8,1,114.9,0.7,6],[302.6,9,0.41,2.5,67.2,-2.9,156.7,2.9,223.9,1,201.6,0.66,8.9],[305.8,4,0.37,2.5,50.1,-11.5,116.8,11.5,166.8,0,143.5,0.59,9.3],[310.5,3,0.34,2.3,46.4,4.4,108.3,-4.4,154.7,0,135.4,0.63,7.7],[316.6,10,0.41,1.9,73.1,-14.9,170.5,14.9,243.6,1,214.4,0.63,11.7],[324.1,11,0.37,2.5,74.4,-4.3,173.6,4.3,248.1,0,225.6,0.62,9],[326.9,8,0.38,2,64.6,13.8,150.7,-13.8,215.3,0,191.5,0.57,9.5],[332.6,8,0.37,1.6,63.2,-7.6,147.4,7.6,210.6,1,185.4,0.68,10.1],[340.3,4,0.38,1.9,52.4,-2.8,122.2,2.8,174.5,0,154.5,0.57,8],[343.5,4,0.36,2.1,49.5,-12.9,115.6,12.9,165.1,1,141.7,0.55,9.4],[350.6,8,0.42,1.6,66.6,-17.6,155.4,17.6,222,1,200.9,0.56,8.4],[352.9,10,0.42,2.2,73.2,5.7,170.9,-5.7,244.1,0,215.7,0.59,11.4]];

 function buildDandelion(svg,idPrefix,staticLevel){
  svg.innerHTML=`<g transform="translate(120 120) scale(.4)"><defs><path id="${idPrefix}-p" d="M0 0C1 0 1.4-1 2.5-1A1 1 0 0 1 2.5 1C1.4 1 1 0 0 0Z"/></defs><g class="dn-spin">${DANDELION_RAYS.map(r=>`<g transform="rotate(${r[0]})"><path class="dn-stem" d="M0 0C${r[4]} ${r[5]} ${r[6]} ${r[7]} ${r[8]} 0"/><g class="dn-tip${r[9]?' b':''}"><use href="#${idPrefix}-p" transform="scale(${r[12]})"/></g></g>`).join('')}</g><circle class="dn-hub" r="15"/></g>`;
  const spin=$('.dn-spin',svg);
  const hub=$('.dn-hub',svg);
  const stems=$$('.dn-stem',svg);
  const tips=$$('.dn-tip',svg);
  function apply(level,rot){
   spin.setAttribute('transform',`rotate(${rot.toFixed(2)})`);
   for(let i=0;i<DANDELION_RAYS.length;i++){
    const r=DANDELION_RAYS[i],k=r[2]+(1-r[2])*level;
    stems[i].setAttribute('transform',`scale(${k.toFixed(3)})`);
    stems[i].setAttribute('stroke-width',(r[3]/k).toFixed(2));
    tips[i].setAttribute('transform',`translate(${(r[10]*k).toFixed(1)} 0) scale(${(r[11]+(1-r[11])*level).toFixed(3)})`);
   }
   hub.setAttribute('r',(15*(0.8+0.45*level)).toFixed(2));
  }
  apply(staticLevel??0.72,18);
  return apply;
 }

 // 2. Hero Silent Showreel Animation (auto-cycles breathing motion & Day/Night)
 const heroReel=$('#hero-reel');
 if(heroReel){
  const disc=$('.vdoh-disc',heroReel);
  const catBody=$('.ch-body',heroReel);
  const catCh=$('.vdoh-cat-ch',heroReel);
  const phaseEl=$('.vdoh-phase',heroReel);
  const countEl=$('.vdoh-count',heroReel);
  const hintEl=$('.vdoh-hint',heroReel);
  const flowerSvg=$('.vdoh-vis-flower',heroReel);
  const reelToggle=$('#reel-toggle');
  const applyFlower=buildDandelion(flowerSvg,'hero-dn',0.65);

  let elapsed=1.6,lastNow=0,raf=0,playing=!reducedMotion.matches;

  let inView=!('IntersectionObserver' in window);
  let pausedByUser=false;

  function setText(node,text){
   if(node.textContent!==text)node.textContent=text;
  }

  function drawReel(){
   const cycle=elapsed%20;
   const dark=cycle>=10;
   heroReel.classList.toggle('is-dark',dark);
   const t=cycle%10;
   const inhale=t<4;
   const p=inhale?t/4:(t-4)/6;
   const eased=(1-Math.cos(Math.PI*p))/2;
   const level=inhale?eased:1-eased;
   const remain=inhale?4-t:10-t;
   disc.setAttribute('r',(66+level*45).toFixed(1));
   catBody.setAttribute('transform',`translate(120 242) scale(${(1+0.1*level).toFixed(4)} ${(1+0.13*level).toFixed(4)}) translate(-120 -242)`);
   catCh.classList.toggle('sleepy',playing&&level>0.35);
   applyFlower(level,(elapsed*2.4)%360);
   setText(phaseEl,inhale?'Вдох носом':'Выдох ртом');
   setText(countEl,String(Math.max(1,Math.ceil(remain))));
   setText(hintEl,inhale?'живот наполняется':'живот сдувается');
  }

  function step(now){
   if(!lastNow)lastNow=now;
   elapsed+=Math.min(0.1,(now-lastNow)/1000);
   lastNow=now;
   drawReel();
   raf=requestAnimationFrame(step);
  }

  function syncReel(){
   if(reelToggle){
    reelToggle.setAttribute('aria-pressed',String(!playing));
    setText(reelToggle,playing?'Пауза':'Продолжить');
   }
   if(playing&&inView&&!document.hidden){
    if(!raf){lastNow=0;raf=requestAnimationFrame(step);}
   }else{
    if(raf){cancelAnimationFrame(raf);raf=0;}
    lastNow=0;
    drawReel();
   }
  }

  reelToggle?.addEventListener('click',()=>{
   playing=!playing;
   pausedByUser=!playing;
   syncReel();
  });
  reducedMotion.addEventListener('change',()=>{
   playing=!pausedByUser&&!reducedMotion.matches;
   syncReel();
  });
  document.addEventListener('visibilitychange',syncReel);
  if('IntersectionObserver' in window){
   new IntersectionObserver(entries=>{
    inView=entries[entries.length-1].isIntersecting;
    syncReel();
   }).observe(heroReel);
  }
  drawReel();
  syncReel();
 }

 // 3. Draggable Day / Night Color-Scheme Comparison Slider
 const compare=$('#theme-compare');
 const compareRange=$('#theme-range');
 if(compare&&compareRange){
  const nightFlower=$('#compare-night-flower');
  if(nightFlower)buildDandelion(nightFlower,'cmp-dn',0.82);

  const quickBtns=$$('.case-compare-quick button[data-pos]');
  function setPos(val){
   const clamped=Math.max(4,Math.min(96,Number(val)));
   compare.style.setProperty('--pos',clamped+'%');
   compareRange.value=String(clamped);
   quickBtns.forEach(b=>b.setAttribute('aria-pressed',String(Math.abs(Number(b.dataset.pos)-clamped)<8)));
  }
  compareRange.addEventListener('input',()=>setPos(compareRange.value));
  quickBtns.forEach(b=>b.addEventListener('click',()=>setPos(b.dataset.pos)));
  setPos(50);
 }

 // 4. Dark High-Contrast Showcase Reel Tabs
 const reelTabs=$$('.case-reel-tab[data-slide]');
 const reelSlides=$$('.case-dark-slide[data-slide]');
 if(reelTabs.length&&reelSlides.length){
  reelTabs.forEach(tab=>{
   tab.addEventListener('click',()=>{
    const id=tab.dataset.slide;
    reelTabs.forEach(t=>{t.setAttribute('aria-selected',String(t===tab));t.tabIndex=t===tab?0:-1});
    $('#showcase').setAttribute('aria-labelledby',tab.id);
    reelSlides.forEach(s=>s.classList.toggle('is-active',s.dataset.slide===id));
   });
  });
 }

 reelTabs.forEach((t,i)=>t.addEventListener('keydown',e=>{
  const j=({ArrowDown:i+1,ArrowUp:i-1,ArrowLeft:i-1,ArrowRight:i+1,Home:0,End:reelTabs.length-1})[e.key];
  if(j===undefined)return;
  e.preventDefault();
  const next=reelTabs[(j+reelTabs.length)%reelTabs.length];next.focus();next.click()
 }));
 const shelf=$('#dark-reel-tabs');
 function describeShelf(){shelf.dataset.description=shelf.querySelector('[aria-selected=true] span').textContent}
 describeShelf();shelf.addEventListener('click',describeShelf);
 const viewer=document.querySelector('#viewer'), photos=[...document.querySelectorAll('.second img,.shot img,.case-device img')];
 let pos=0;
 function showPhoto(i){
  pos=(i+photos.length)%photos.length;
  const p=photos[pos],out=viewer.querySelector('img');
  out.src=p.src;out.alt=p.alt;viewer.querySelector('span').textContent=p.alt;
  if(!viewer.open)viewer.showModal()
 }
 photos.forEach((p,i)=>{
  const b=p.closest('button')||p;
  if(b===p){p.tabIndex=0;p.setAttribute('role','button');p.setAttribute('aria-label','Увеличить — '+p.alt);p.onkeydown=e=>{if(['Enter',' '].includes(e.key)){e.preventDefault();showPhoto(i)}}}
  b.onclick=()=>showPhoto(i)
 });
 const [prevPic,nextPic,closePic]=viewer.querySelectorAll('button');
 prevPic.onclick=()=>showPhoto(pos-1);nextPic.onclick=()=>showPhoto(pos+1);closePic.onclick=()=>viewer.close();
 viewer.onclick=e=>{if(e.target===viewer)viewer.close()};
 viewer.onkeydown=e=>{if(e.key==='ArrowRight')nextPic.click();if(e.key==='ArrowLeft')prevPic.click()};

})();
