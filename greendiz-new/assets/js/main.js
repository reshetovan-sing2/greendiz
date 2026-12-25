'use strict';
const $=(s,root=document)=>root.querySelector(s);
const $$=(s,root=document)=>[...root.querySelectorAll(s)];
const reducedMotion=matchMedia('(prefers-reduced-motion: reduce)');
const heroName=$('#name');
function fitHeroName(){
 if(!heroName)return;
 heroName.style.fontSize='';
 const range=document.createRange();
 range.selectNodeContents(heroName);
 const width=range.getBoundingClientRect().width;
 if(width>0)heroName.style.fontSize=(parseFloat(getComputedStyle(heroName).fontSize)*(heroName.clientWidth-1)/width)+'px';
}
if(heroName){
 fitHeroName();
 document.fonts?.ready.then(fitHeroName);
 window.addEventListener('resize',fitHeroName);
}
const projects=[
 {id:'vdoh',name:'Вдох',title:'Веб-приложение',type:'Веб-приложение',domain:'vdoh-s-kotom.ru',lead:'Практики саморегуляции и дневник настроения',description:'Практики саморегуляции: дыхательные упражнения, распознавание эмоций и дневник настроения.'},
 {id:'yves-rocher',name:'Yves Rocher',title:'Лендинг и рассылки',type:'Лендинг',domain:'yves-rocher.kz',lead:'Клуб привилегий Privée',description:'Клуб привилегий Privée: промо-лендинг, серия email-рассылок и переход от печатных каталогов к онлайну.'},
 {id:'vetreno',name:'Ветрено',title:'Многостраничный сайт',type:'Сайт',domain:'vetreno.ru',lead:'Глэмпинг на берегу Рыбинского моря',description:'Многостраничный сайт глэмпинга на берегу Рыбинского моря: выбор домиков, проверка свободных дат и обзор развлечений.'},
 {id:'alpuzunkol',name:'Узункол',title:'Брендинг и сайт',type:'Сайт',domain:'alpuzunkol.ru',lead:'Альплагерь в горах Кавказа',description:'Фирменный стиль и сайт альплагеря «Узункол» с маршрутами для туристов, учебными сменами для альпинистов и вариантами проживания.'}
];
document.addEventListener('click',event=>{
 if(event.target.closest('a[href="#"]'))event.preventDefault();
});

const nav=$('#nav'),menu=$('.menu'),dismiss=$('.menu-dismiss');
if(nav&&menu&&dismiss){
 function updateBurger(){
  menu.classList.toggle('scrolled',window.scrollY>8);
 }
 updateBurger();
 window.addEventListener('scroll',updateBurger,{passive:true});
 function menuOrigin(){
  const r=menu.getBoundingClientRect();
  const iconLine=menu.querySelector('i');
  const line=iconLine?iconLine.getBoundingClientRect():r;
  const brand=$('header .brand');
  const top=Math.max(0,r.top);
  if(brand)nav.style.setProperty('--brand-x',brand.getBoundingClientRect().left+'px');
  nav.style.setProperty('--button-x',r.left+'px');
  nav.style.setProperty('--button-y',top+'px');
  nav.style.setProperty('--x',line.left+line.width/2+'px');
  nav.style.setProperty('--y',top+r.height/2+'px');
 }
 menu.onclick=()=>{
  if(nav.open)return;
  restCat();
  nav.showModal();
  menuOrigin();
  nav.scrollTop=0;
  menu.setAttribute('aria-expanded','true');
  nav.getBoundingClientRect();
  nav.classList.add('revealed');
 };
 async function closeMenu(){
  if(!nav.open||nav.classList.contains('leaving'))return;
  nav.classList.add('leaving');
  nav.classList.remove('revealed');
  menu.setAttribute('aria-expanded','false');
  if(nav.getAnimations){
   const animations=[...nav.getAnimations(),...dismiss.getAnimations({subtree:true})];
   await Promise.allSettled(animations.map(a=>a.finished));
  }
  nav.close();
  nav.classList.remove('leaving');
  menu.focus({preventScroll:true});
 }
 dismiss.onclick=closeMenu;
 nav.oncancel=e=>{e.preventDefault();closeMenu()};
 nav.onclick=async e=>{
  const link=e.target.closest('a');
  if(!link||!link.hash)return;
  const samePage=link.pathname===window.location.pathname||(link.pathname==='/'&&window.location.pathname==='/index.html')||(link.pathname==='/index.html'&&window.location.pathname==='/');
  if(!samePage)return;
  const target=document.getElementById(link.hash.slice(1));
  if(!target)return;
  e.preventDefault();
  if(nav.classList.contains('leaving'))return;
  await closeMenu();
  target.focus({preventScroll:true});
  target.scrollIntoView({block:'start'});
 };
 window.addEventListener('resize',()=>{if(nav.open)menuOrigin()});
}
function setupCat() {
  const stage = document.querySelector('.stage');
  if (!stage) return () => {};
  const cat = stage.querySelector('.cat');
  const note = stage.querySelector('.cat-note');
  if (!cat || !note) return () => {};
  const part = name => cat.querySelector('.gd-' + name);
  const head = part('head'), eyes = part('open'), lids = part('lids');
  const gaze = part('gaze'), paw = part('raised'), arm = part('arm');
  const pawRest = part('paw-rest'), pawPoint = part('paw-point');
  const speech = cat.querySelector('.cat-speech');
  let awake = 0, reach = 0, x = 0, y = 0, frame = 0, last = 0;
  let mode = 0, dx = 0, dy = 0;
  const move = (node, a, b, angle) =>
    node.setAttribute('transform', `translate(${a} ${b}) rotate(${angle})`);

  function draw(time) {
    const dt = Math.min(48, time - last);
    last = time;
    const ease = (a,b,ms) => reducedMotion.matches || Math.abs(a-b) < .001
      ? b : b + (a-b)*Math.exp(-dt/ms);
    awake = ease(awake, Number(mode > 0), mode ? 90 : 135);
    reach = ease(reach, Number(mode === 2), 105);
    x = ease(x, dx, 55);
    y = ease(y, dy, 55);
    const tilt = -21 + 18*awake;
    move(head, 827 + 6*awake, 440 - 26*awake, tilt);
    const open = Math.min(1, awake*1.65);
    lids.setAttribute('opacity', 1-open);
    eyes.setAttribute('opacity', open);
    eyes.setAttribute('transform', `translate(0 ${4*(1-open)}) scale(1 ${open})`);
    const a = -tilt*Math.PI/180;
    move(gaze, x*Math.cos(a)-y*Math.sin(a), x*Math.sin(a)+y*Math.cos(a), 0);
    const px = 814 + 178*reach + 20*Math.sin(Math.PI*reach);
    const py = 559 - 148*reach;
    const pointBlend = Math.min(1, Math.max(0, (reach - .2) / .45));
    move(paw, px, py, 23 - 42*reach);
    if (pawRest && pawPoint) {
      pawRest.setAttribute('opacity', (1 - pointBlend).toFixed(3));
      pawPoint.setAttribute('opacity', pointBlend.toFixed(3));
    }
    if (speech) {
      const sp = Math.min(1, Math.max(0, (reach - .06) / .82));
      speech.style.opacity = sp.toFixed(3);
      speech.style.transform = `translate(-50%, ${((1 - sp) * 10).toFixed(2)}px) scale(${(.92 + .08 * sp).toFixed(3)}) rotate(${(-2.5 + 1.1 * sp).toFixed(2)}deg)`;
    }
    arm.setAttribute('stroke-width', (55 - 11*reach).toFixed(1));
    arm.setAttribute('d', `M853 509Q${847+84*reach} ${542-50*reach} ${px+13-30*reach} ${py-7+14*reach}`);
    frame = awake === Number(mode>0) && reach === Number(mode===2) &&
      x === dx && y === dy ? 0 : requestAnimationFrame(draw);
  }
  function setPose(next, vx=0, vy=0) {
    mode = next;
    dx = vx;
    dy = vy;
    stage.classList.toggle('gd-awake', !!mode);
    if (!frame) frame = requestAnimationFrame(draw);
  }
  const focused = () => [cat,note].some(el => el.matches(':focus-visible'));
  const reset = () => focused() ? setPose(2,5,-4) : setPose(0);
  stage.addEventListener('pointermove', e => {
    if (e.pointerType === 'touch' || reducedMotion.matches || focused()) return;
    const box = cat.getBoundingClientRect();
    const vx = e.clientX - box.left - box.width*.43;
    const vy = e.clientY - box.top - box.height*.51;
    const distance = Math.hypot(vx,vy)/box.width;
    const pointed = note.contains(e.target) || cat.contains(e.target);
    if (!pointed && distance > (mode ? 1.45 : 1.3)) {
      if (mode) setPose(0);
      return;
    }
    const scale = 7/Math.max(1, Math.hypot(vx,vy), box.width*.1);
    setPose(pointed || distance < (mode===2 ? .68 : .55) ? 2 : 1, vx*scale, vy*scale);
  });
  for (const event of ['pointerleave','pointercancel']) stage.addEventListener(event,reset);
  for (const target of [cat,note]) {
    target.addEventListener('focus',reset);
    target.addEventListener('blur',()=>setPose(0));
  }
  window.addEventListener('blur',()=>setPose(0));
  reducedMotion.addEventListener('change',reset);
  const vdoh=projects.find(p=>p.id==='vdoh');
  for (const trigger of [cat,note]) {
    if (trigger.tagName !== 'A') {
      trigger.onclick=()=>{
        setPose(0);
        showProject(vdoh,trigger);
      };
    }
  }
  return () => setPose(0);
}
const restCat=setupCat();

const reading=$('#reading');
if(reading){
 const articleLinks=$$('.article-link',reading);
 function shiftArticles(direction){
  const step=reading.children.length>=2?reading.children[1].offsetLeft-reading.children[0].offsetLeft:reading.clientWidth;
  if(step<=0)return;
  const limit=reading.scrollWidth-reading.clientWidth;
  if(limit<=0)return;
  const index=Math.round(reading.scrollLeft/step)+direction;
  const target=index<0?limit:index>Math.round(limit/step)?0:step*index;
  reading.scrollTo({left:target,behavior:reducedMotion.matches?'instant':'smooth'});
 }
 const prevArticleBtn=$('.article-controls .prev');
 const nextArticleBtn=$('.article-controls .next');
 if(prevArticleBtn)prevArticleBtn.onclick=()=>shiftArticles(-1);
 if(nextArticleBtn)nextArticleBtn.onclick=()=>shiftArticles(1);
 reading.addEventListener('keydown',e=>{
  if(e.key!=='ArrowLeft'&&e.key!=='ArrowRight')return;
  e.preventDefault();
  const direction=e.key==='ArrowRight'?1:-1;
  const index=articleLinks.indexOf(e.target);
  if(index<0||!articleLinks.length)shiftArticles(direction);
  else articleLinks[(index+direction+articleLinks.length)%articleLinks.length].focus();
 });
}

function coverContent(id){
 const tpl=document.getElementById(id+'-cover');
 return tpl?tpl.content.cloneNode(true):document.createDocumentFragment();
}
const cardTemplateEl=$('#project-card');
const gallery=$('.gallery');
const project=$('#case');
let showProject=()=>{};
if(cardTemplateEl&&gallery&&project){
const cardTemplate=cardTemplateEl.content;
function makeCard(p){
 const card=cardTemplate.querySelector('button').cloneNode(true);
 const poster=$('.poster',card);
 card.classList.add(p.id);
 poster.classList.add(p.id);
 poster.append(coverContent(p.id));
 $('strong',card).textContent=p.name;
 $('.case-type',card).textContent=p.type;
 $('.card-description',card).textContent=p.description;
 card.onclick=()=>showProject(p,card);
 card.addEventListener('pointerenter',()=>preloadProjectSlides(p.id),{once:true});
 card.addEventListener('focus',()=>preloadProjectSlides(p.id),{once:true});
 return card;
}
for(const p of projects)gallery.append(makeCard(p));

const closeCase=$('.case-close'),options=$('.screen-options'),art=$('.preview-art');
const motion=()=>!reducedMotion.matches&&!!project.animate;
let opener,activeProject,screenIndex=0,closing=false,syncVdohDemo=()=>{};
const nextProject=p=>projects[(projects.indexOf(p)+1)%projects.length];
const letters=$$('.rose-mail button');
for(const letter of letters)letter.onclick=e=>{
 if(swiped&&e.detail!==0)return;
 for(const item of letters)item.setAttribute('aria-pressed',String(item===letter));
};
const scenes={
 alpuzunkol:{labels:['Главная','Жильё','Услуги'],slides:$$('.alpine-slide')},
 'yves-rocher':{labels:['Лендинг','Письма','Каталог'],slides:$$('.rose-slide')},
 vetreno:{labels:['Главная','Жильё','Досуг'],slides:$$('.lake-slide')},
 vdoh:{labels:['Дыхание','Практики','Зарядка','Дневник'],slides:$$('.app-scene .vdoh-slide')}
};
const preloadedPopupUrls=new Set();
function preloadPopupImages(imgEls){
 for(const img of imgEls){
  const src=img.getAttribute('src');
  if(!src)continue;
  img.loading='eager';
  if(preloadedPopupUrls.has(src))continue;
  preloadedPopupUrls.add(src);
  const loader=new Image();
  loader.decoding='async';
  loader.src=src;
  if(typeof loader.decode==='function')loader.decode().catch(()=>{});
 }
}
function preloadProjectSlides(id){
 const scene=scenes[id];
 if(!scene)return;
 const imgs=[];
 for(const slide of scene.slides){
  if(slide.tagName==='IMG')imgs.push(slide);
  else imgs.push(...$$('img',slide));
 }
 preloadPopupImages(imgs);
}
function schedulePopupPreload(){
 const run=()=>{
  const firstSlides=[],restSlides=[];
  for(const id of Object.keys(scenes)){
   scenes[id].slides.forEach((slide,idx)=>{
    const list=slide.tagName==='IMG'?[slide]:$$('img',slide);
    (idx===0?firstSlides:restSlides).push(...list);
   });
  }
  preloadPopupImages(firstSlides);
  setTimeout(()=>{preloadPopupImages(restSlides);preloadPopupImages($$('img',art));},250);
 };
 const start=()=>{
  if('requestIdleCallback' in window)requestIdleCallback(run,{timeout:1500});
  else setTimeout(run,120);
 };
 if(document.readyState==='complete')start();
 else addEventListener('load',start,{once:true});
}
schedulePopupPreload();
for(const trigger of $$('.cat,.cat-note')){
 trigger.addEventListener('pointerenter',()=>preloadProjectSlides('vdoh'),{once:true});
}
function selectScreen(index,animate=true){
 const {slides}=scenes[activeProject.id];
 const next=(index+slides.length)%slides.length;
 if(animate&&next===screenIndex)return;
 screenIndex=next;
 slides.forEach((slide,i)=>{
  const selected=i===next;
  const tab=options.children[i];
  tab.setAttribute('aria-selected',String(selected));
  slide.hidden=!selected;
 });
 syncVdohDemo();
 const note=$('.preview-note');
 note.textContent=slides[next].dataset.caption;
 if(!animate||!motion())return;
 note.animate([{opacity:0,transform:'translateY(8px)'},{opacity:1,transform:'none'}],{duration:260,easing:'ease-out'});
 if(activeProject.id==='vdoh')slides[next].animate([{opacity:.4,transform:'translateX(8%)'},{opacity:1,transform:'none'}],{duration:260,easing:'ease-out'});
 else slides[next].animate([{opacity:0,transform:'translateY(6%) rotate(4deg) scale(.93)'},{opacity:1,transform:'none'}],{duration:480,easing:'cubic-bezier(.18,.8,.25,1)'});
}
function renderProject(p){
 resetWheel();
 swipeStart=null;
 swiped=false;
 activeProject=p;
 project.className=p.id;
 $('#case-title').textContent=p.name;
 $('.preview-kicker').textContent=p.title+' · '+p.domain;
 $('.preview-lead').textContent=p.lead;
 const coverTpl=document.getElementById(p.id+'-cover');
 const previewLink=$('.preview-link');
 if(previewLink)previewLink.href=(coverTpl&&coverTpl.dataset.url)||('/portfolio/'+p.id+'/');
 $('.preview-next')?.setAttribute('aria-label','Следующий проект — '+nextProject(p).name);
 options.replaceChildren();
 scenes[p.id].labels.forEach((label,i)=>{
  const b=document.createElement('button');
  b.type='button';
  b.className='case-tab';
  b.setAttribute('role','tab');
  b.textContent=label;
  b.onclick=()=>selectScreen(i);
  options.append(b);
 });
 selectScreen(0,false);
 project.scrollTop=0;
}
function originClip(r){
 const radius=opener.classList.contains('card')?getComputedStyle($('.poster',opener)).borderTopLeftRadius:'20px';
 return 'inset('+r.top+'px '+(innerWidth-r.right)+'px '+(innerHeight-r.bottom)+'px '+r.left+'px round '+radius+')';
}
showProject=function(p,source){
 if(project.open)return;
 opener=source;
 const start=($('.poster',source)||source).getBoundingClientRect();
 renderProject(p);
 if(!CSS.supports('scrollbar-gutter:stable')){
  document.documentElement.style.setProperty('--case-gutter',(innerWidth-document.documentElement.clientWidth)+'px');
 }
 project.showModal();
 syncVdohDemo();
 closeCase.focus({preventScroll:true});
 if(!motion())return;
 const timing={duration:570,easing:'cubic-bezier(.19,.76,.25,1)'};
 project.animate([{clipPath:originClip(start)},{clipPath:'inset(0px 0px 0px 0px round 0px)'}],timing);
 art.animate([{opacity:.4,transform:'scale(.78) rotate(-6deg)'},{opacity:1,transform:'none'}],{...timing,duration:670});
 $$('.preview-info > *',project).forEach((el,i)=>el.animate([{opacity:0,transform:'translateY(18px)'},{opacity:1,transform:'none'}],{...timing,duration:380,delay:90+38*i,fill:'backwards'}));
}
async function exitProject(){
 if(closing||!project.open)return;
 closing=true;
 if(motion()&&opener.offsetWidth){
  const dest=($('.poster',opener)||opener).getBoundingClientRect();
  const start=getComputedStyle(project).clipPath;
  const anim=project.animate([{clipPath:start==='none'?'inset(0px 0px 0px 0px round 0px)':start},{clipPath:originClip(dest)}],{duration:360,easing:'cubic-bezier(.62,0,.29,1)',fill:'forwards'});
  await anim.finished.catch(()=>{});
  anim.cancel();
 }
 project.close();
 syncVdohDemo();
 document.documentElement.style.removeProperty('--case-gutter');
 opener.focus({preventScroll:true});
 closing=false;
}
project.oncancel=e=>{e.preventDefault();exitProject()};
closeCase.onclick=exitProject;
$('.preview-exit').onclick=exitProject;
$('.preview-next').onclick=()=>{
 if(closing)return;
 renderProject(nextProject(activeProject));
 if(motion())$('.preview-body').animate([{transform:'translateX(4%)',opacity:.2},{transform:'none',opacity:1}],{duration:400,easing:'ease-out'});
};
let wheelTotal,wheelTime,wheelDirection,wheelUsed;
function resetWheel(){
 wheelTotal=0;
 wheelTime=-Infinity;
 wheelDirection=0;
 wheelUsed=false;
}
project.addEventListener('wheel',e=>{
 if(!project.open||closing||e.ctrlKey||e.metaKey||e.altKey||e.defaultPrevented)return;
 const horizontal=Math.abs(e.deltaX)>Math.abs(e.deltaY);
 const delta=horizontal?e.deltaX:e.deltaY;
 if(!delta)return;
 const direction=Math.sign(delta);
 const overflow=project.scrollHeight-project.clientHeight;
 if(!horizontal&&overflow>1&&!art.contains(e.target)){
  const room=direction>0?overflow-project.scrollTop:project.scrollTop;
  if(room>1){wheelUsed=true;wheelDirection=direction;wheelTime=e.timeStamp;return}
 }
 e.preventDefault();
 if(e.timeStamp-wheelTime>160||direction!==wheelDirection){
  wheelTotal=0;
  wheelUsed=false;
 }
 wheelDirection=direction;
 wheelTime=e.timeStamp;
 if(wheelUsed)return;
 wheelTotal+=Math.abs(delta);
 if(wheelTotal<28&&e.deltaMode===0)return;
 wheelUsed=true;
 selectScreen(screenIndex+direction);
},{passive:false});
project.onkeydown=e=>{
 if(e.altKey||e.ctrlKey||e.metaKey||!['ArrowLeft','ArrowRight','ArrowUp','ArrowDown'].includes(e.key))return;
 e.preventDefault();
 selectScreen(screenIndex+((e.key==='ArrowRight'||e.key==='ArrowDown')?1:-1));
 if(options.contains(e.target))options.children[screenIndex].focus({preventScroll:true});
};
if('ResizeObserver' in window){
 const swipeArea=new ResizeObserver(()=>{
  art.classList.toggle('swipe-both',project.open&&project.scrollHeight<=project.clientHeight+1);
 });
 swipeArea.observe(project);
 swipeArea.observe($('.preview-body'));
}
let swipeStart=null,swiped=false;
art.onpointerdown=e=>{
 if(!e.isPrimary||e.button!==0||e.target.closest('.vdoh-demo button'))return;
 swipeStart={x:e.clientX,y:e.clientY,id:e.pointerId};
 swiped=false;
 e.target.setPointerCapture(e.pointerId);
};
art.onpointercancel=()=>{swipeStart=null};
art.onpointerup=e=>{
 if(!swipeStart||e.pointerId!==swipeStart.id)return;
 const dx=e.clientX-swipeStart.x,dy=e.clientY-swipeStart.y;
 swipeStart=null;
 const distance=Math.abs(dx)>Math.abs(dy)?dx:dy;
 if(Math.abs(distance)>40){
  swiped=true;
  selectScreen(screenIndex+(distance<0?1:-1));
 }
};
const appDevice=$('.app-scene .device');
if(appDevice){
 appDevice.onclick=e=>{
  if(e.target.closest('.vdoh-demo'))return;
  if(!swiped||e.detail===0)selectScreen(screenIndex+1);
 };
}

// Interactive breathing demo inside Vdoh case popup (ported from Vdoh app)
const vdohDemo=$('.vdoh-demo');
const vdohDisc=vdohDemo?$('.vdoh-disc',vdohDemo):null;
const vdohCatCh=vdohDemo?$('.vdoh-cat-ch',vdohDemo):null;
const vdohCatBody=vdohDemo?$('.ch-body',vdohDemo):null;
const vdohFlowerSvg=vdohDemo?$('.vdoh-vis-flower',vdohDemo):null;
const vdohPhase=vdohDemo?$('.vdoh-phase',vdohDemo):null;
const vdohCount=vdohDemo?$('.vdoh-count',vdohDemo):null;
const vdohHint=vdohDemo?$('.vdoh-hint',vdohDemo):null;
const vdohPlay=vdohDemo?$('.vdoh-play-btn',vdohDemo):null;
const vdohTheme=vdohDemo?$('.vdoh-theme-btn',vdohDemo):null;

if(vdohDemo&&vdohDisc&&vdohCatCh&&vdohCatBody&&vdohFlowerSvg&&vdohPhase&&vdohCount&&vdohHint&&vdohPlay&&vdohTheme){
const DANDELION_RAYS=[[0,7,0.4,2.1,60.9,11.4,142.2,-11.4,203.1,1,179.9,0.63,9.3],[5.7,6,0.42,2.2,58.3,-2.5,136.1,2.5,194.4,0,172.8,0.57,8.6],[9.4,4,0.38,1.6,51.9,2.3,121.1,-2.3,173.1,0,153.5,0.64,7.8],[15.6,10,0.42,2.2,70.6,-6.9,164.8,6.9,235.5,1,208.2,0.56,10.9],[22.1,11,0.35,1.9,75,9.7,175,-9.7,250,0,225.4,0.64,9.8],[27.8,3,0.42,1.5,45.8,-2.8,106.9,2.8,152.7,1,130.8,0.68,8.8],[31.8,7,0.39,1.6,61.1,7.6,142.6,-7.6,203.7,0,183,0.56,8.3],[36.9,8,0.38,1.9,64,-1.2,149.4,1.2,213.4,1,186.5,0.66,10.7],[42.1,9,0.4,2.4,68.5,-5.6,159.9,5.6,228.5,1,205.7,0.57,9.1],[48.1,8,0.38,2.5,64.4,-4.2,150.4,4.2,214.8,0,194.5,0.64,8.1],[52.6,10,0.38,2.1,73,-7.5,170.4,7.5,243.4,1,217.2,0.68,10.5],[57.5,6,0.35,2.1,57.1,7.5,133.3,-7.5,190.5,0,171.9,0.57,7.4],[63.8,8,0.44,2.2,63.7,3.3,148.6,-3.3,212.3,0,186.3,0.62,10.4],[67.3,8,0.44,1.6,64.9,7.3,151.4,-7.3,216.2,1,191.7,0.65,9.8],[75.9,5,0.38,2.2,54,7.5,126.1,-7.5,180.1,1,156,0.59,9.6],[80,6,0.36,1.8,59.6,6.9,139.1,-6.9,198.8,1,175.7,0.63,9.2],[84.3,3,0.43,1.5,47.6,6.4,111,-6.4,158.6,0,136.6,0.68,8.8],[90.3,8,0.34,2,66.4,-0.1,155,0.1,221.4,1,196.7,0.67,9.9],[93.7,2,0.4,2.4,42.8,4.7,99.8,-4.7,142.6,0,120.1,0.7,9],[98.9,3,0.38,2.1,47.2,-2.1,110.2,2.1,157.4,1,137.2,0.56,8.1],[105.7,4,0.41,1.9,51.7,-2.4,120.6,2.4,172.3,0,152.6,0.61,7.9],[112.9,4,0.36,1.8,52.7,5.2,122.9,-5.2,175.6,0,155.5,0.65,8],[114.6,2,0.42,2.4,45.8,-8.9,107,8.9,152.8,1,136.2,0.64,6.7],[123,9,0.35,2.3,67.5,-14.8,157.4,14.8,224.8,1,198.4,0.57,10.6],[126.5,2,0.4,2.1,43.5,5.1,101.6,-5.1,145.1,0,123.3,0.66,8.7],[131.9,9,0.36,2.2,68.7,-13.3,160.4,13.3,229.1,1,206.9,0.63,8.9],[139.4,10,0.43,2.1,71.5,-16.9,166.9,16.9,238.5,0,213.2,0.59,10.1],[144.7,3,0.39,2.6,45.6,10.4,106.4,-10.4,152,1,129.9,0.62,8.8],[148,2,0.35,2.5,44.2,-9.7,103.2,9.7,147.5,0,130.9,0.64,6.6],[152.5,10,0.42,1.6,73.9,-9,172.5,9,246.5,0,223.9,0.61,9],[157.5,5,0.43,2,55.8,2.4,130.2,-2.4,186.1,0,167.7,0.6,7.3],[164.4,7,0.39,1.8,61.7,14.7,144,-14.7,205.7,0,185,0.61,8.3],[168,4,0.34,2.3,50.1,-10.9,117,10.9,167.1,1,146,0.58,8.4],[174.5,9,0.4,1.9,69,6.5,161,-6.5,230,0,204.8,0.69,10.1],[179.4,9,0.35,2.3,67.2,0.8,156.9,-0.8,224.1,1,203.3,0.69,8.3],[186.8,2,0.38,2.1,45.3,5.1,105.8,-5.1,151.1,0,128.9,0.69,8.9],[190.4,4,0.41,1.6,49.9,5.4,116.4,-5.4,166.3,0,147.7,0.57,7.4],[195.6,9,0.43,1.6,68.3,8.8,159.4,-8.8,227.8,1,204.1,0.58,9.5],[199.4,11,0.41,1.9,74,-8.2,172.8,8.2,246.8,0,222.9,0.66,9.6],[206.9,11,0.42,1.9,74.7,1.9,174.2,-1.9,248.9,1,222.5,0.68,10.6],[210.3,7,0.41,1.7,61.6,0.9,143.8,-0.9,205.4,0,183.3,0.59,8.8],[216.3,2,0.38,2.1,43.6,-9.3,101.7,9.3,145.3,0,123.5,0.58,8.7],[220.7,1,0.43,2.5,41.9,-1.8,97.8,1.8,139.6,1,121.9,0.6,7.1],[228.1,0,0.4,2.3,38.2,6,89.1,-6,127.3,0,110.4,0.69,6.8],[233.4,3,0.35,2.4,47.5,-7.2,110.8,7.2,158.2,1,141.9,0.57,6.5],[236.6,10,0.34,1.5,70.5,-4.9,164.4,4.9,234.9,1,208.2,0.67,10.7],[243.4,0,0.34,2.1,38.3,-2.5,89.4,2.5,127.7,1,113.2,0.68,5.8],[250.3,4,0.35,1.5,50.7,-9.3,118.3,9.3,169,0,150,0.66,7.6],[255.1,5,0.39,2.2,56,-5.6,130.7,5.6,186.7,0,162.7,0.65,9.6],[259,8,0.38,2.6,66.7,-2.8,155.5,2.8,222.2,1,198.7,0.65,9.4],[263.1,8,0.4,2.4,64.8,-9.6,151.1,9.6,215.9,0,195.4,0.58,8.2],[271.7,6,0.36,2.5,57.1,-14.8,133.2,14.8,190.3,1,169.9,0.63,8.2],[276.6,10,0.43,2.1,72.4,-3.9,168.9,3.9,241.2,1,218.6,0.6,9.1],[279.1,1,0.35,2.2,40.1,-4.3,93.5,4.3,133.5,0,117.1,0.59,6.6],[286,8,0.43,2,63.9,-10.5,149.1,10.5,213.1,1,188,0.65,10],[290.5,3,0.37,2.2,46.7,-8.4,108.9,8.4,155.6,1,135.2,0.59,8.2],[295.5,0,0.35,2.1,38.9,-3.7,90.9,3.7,129.8,1,114.9,0.7,6],[302.6,9,0.41,2.5,67.2,-2.9,156.7,2.9,223.9,1,201.6,0.66,8.9],[305.8,4,0.37,2.5,50.1,-11.5,116.8,11.5,166.8,0,143.5,0.59,9.3],[310.5,3,0.34,2.3,46.4,4.4,108.3,-4.4,154.7,0,135.4,0.63,7.7],[316.6,10,0.41,1.9,73.1,-14.9,170.5,14.9,243.6,1,214.4,0.63,11.7],[324.1,11,0.37,2.5,74.4,-4.3,173.6,4.3,248.1,0,225.6,0.62,9],[326.9,8,0.38,2,64.6,13.8,150.7,-13.8,215.3,0,191.5,0.57,9.5],[332.6,8,0.37,1.6,63.2,-7.6,147.4,7.6,210.6,1,185.4,0.68,10.1],[340.3,4,0.38,1.9,52.4,-2.8,122.2,2.8,174.5,0,154.5,0.57,8],[343.5,4,0.36,2.1,49.5,-12.9,115.6,12.9,165.1,1,141.7,0.55,9.4],[350.6,8,0.42,1.6,66.6,-17.6,155.4,17.6,222,1,200.9,0.56,8.4],[352.9,10,0.42,2.2,73.2,5.7,170.9,-5.7,244.1,0,215.7,0.59,11.4]];

function makeLevelHistory(span){
 const ts=[],vs=[];
 return{
  push(t,v){
   ts.push(t);vs.push(v);
   let n=0;
   while(n<ts.length-2&&ts[n+1]<t-span)n++;
   if(n>8){ts.splice(0,n);vs.splice(0,n);}
  },
  at(x){
   const n=ts.length;
   if(!n||x<=ts[0])return n?vs[0]:0;
   for(let i=n-1;i>0;i--){
    if(x>=ts[i-1]){
     const a=ts[i-1],b=ts[i];
     return b===a?vs[i]:vs[i-1]+(vs[i]-vs[i-1])*(x-a)/(b-a);
    }
   }
   return vs[0];
  }
 };
}

const SVG_NS='http://www.w3.org/2000/svg';
function svgEl(tag,attrs){
 const el=document.createElementNS(SVG_NS,tag);
 for(const [k,v] of Object.entries(attrs))el.setAttribute(k,String(v));
 return el;
}
const dnRoot=svgEl('g',{transform:'translate(120 120) scale(.4)'});
const dnDefs=svgEl('defs',{});
dnDefs.append(svgEl('path',{id:'vdoh-bpdl',d:'M0 0C1 0 1.4-1 2.5-1A1 1 0 0 1 2.5 1C1.4 1 1 0 0 0Z'}));
const dnSpin=svgEl('g',{class:'dn-spin'});
const dnStems=[],dnTips=[];
for(const r of DANDELION_RAYS){
 const gRay=svgEl('g',{transform:`rotate(${r[0]})`});
 const stem=svgEl('path',{class:'dn-stem',d:`M0 0C${r[4]} ${r[5]} ${r[6]} ${r[7]} ${r[8]} 0`});
 const tip=svgEl('g',{class:r[9]?'dn-tip b':'dn-tip'});
 tip.append(svgEl('use',{href:'#vdoh-bpdl',transform:`scale(${r[12]})`}));
 gRay.append(stem,tip);
 dnSpin.append(gRay);
 dnStems.push(stem);
 dnTips.push(tip);
}
const dnHub=svgEl('circle',{class:'dn-hub',r:'15'});
dnRoot.append(dnDefs,dnSpin,dnHub);
vdohFlowerSvg.replaceChildren(dnRoot);

const dnHist=makeLevelHistory(1.4);
const dnLv=new Array(12).fill(0);

let demoFrame=0,demoElapsed=1.4,demoLast=0,demoPlaying=!reducedMotion.matches,catSleepTimer=0;
const INHALE_S=4,EXHALE_S=6,CYCLE_S=INHALE_S+EXHALE_S;

function drawDandelion(level,nowSec,spinSec){
 dnHist.push(nowSec,level);
 for(let b=0;b<12;b++)dnLv[b]=dnHist.at(nowSec-b*0.1);
 dnSpin.setAttribute('transform','rotate('+(spinSec*2.4%360).toFixed(2)+')');
 for(let i=0;i<DANDELION_RAYS.length;i++){
  const r=DANDELION_RAYS[i],p=dnLv[r[1]],k=r[2]+(1-r[2])*p;
  dnStems[i].setAttribute('transform','scale('+k.toFixed(3)+')');
  dnStems[i].setAttribute('stroke-width',(r[3]/k).toFixed(2));
  dnTips[i].setAttribute('transform','translate('+(r[10]*k).toFixed(1)+' 0) scale('+(r[11]+(1-r[11])*p).toFixed(3)+')');
 }
 dnHub.setAttribute('r',(15*(0.8+0.45*level)).toFixed(2));
}

function renderVdohDemo(){
 const t=demoElapsed%CYCLE_S;
 const inhaling=t<INHALE_S;
 const p=inhaling?t/INHALE_S:1-(t-INHALE_S)/EXHALE_S;
 const level=(1-Math.cos(Math.PI*p))/2;
 const remain=inhaling?INHALE_S-t:CYCLE_S-t;
 vdohDisc.setAttribute('r',(66+level*45).toFixed(1));
 vdohCatBody.setAttribute('transform',`translate(120 242) scale(${(1+0.1*level).toFixed(4)} ${(1+0.13*level).toFixed(4)}) translate(-120 -242)`);
 drawDandelion(level,demoElapsed,demoElapsed);
 if(!demoPlaying){
  vdohPhase.textContent='Пауза';
  vdohCount.textContent='';
  vdohHint.textContent='нажми, когда захочется продолжить';
 }else{
  vdohPhase.textContent=inhaling?'Вдох носом':'Выдох ртом';
  vdohCount.textContent=String(Math.max(1,Math.ceil(remain)));
  vdohHint.textContent=inhaling?'живот наполняется':'живот сдувается';
 }
}
function tickVdohDemo(now){
 if(!demoLast)demoLast=now;
 demoElapsed+=Math.min(0.1,(now-demoLast)/1000);
 demoLast=now;
 renderVdohDemo();
 demoFrame=requestAnimationFrame(tickVdohDemo);
}
function updateDemoPlayUI(){
 vdohPlay.setAttribute('aria-pressed',String(demoPlaying));
 vdohPlay.setAttribute('aria-label',demoPlaying?'Пауза':'Продолжить');
}
syncVdohDemo=function(){
 const active=project.open&&activeProject?.id==='vdoh'&&screenIndex===0;
 clearTimeout(catSleepTimer);
 if(active&&demoPlaying&&!reducedMotion.matches){
  if(!demoFrame){demoLast=0;demoFrame=requestAnimationFrame(tickVdohDemo);}
  catSleepTimer=setTimeout(()=>vdohCatCh.classList.add('sleepy'),1300);
 }else{
  if(demoFrame){cancelAnimationFrame(demoFrame);demoFrame=0;}
  demoLast=0;
  if(!active||!demoPlaying)vdohCatCh.classList.remove('sleepy');
  if(active)renderVdohDemo();
 }
 updateDemoPlayUI();
};
vdohPlay.onclick=e=>{
 e.stopPropagation();
 demoPlaying=!demoPlaying;
 syncVdohDemo();
};
vdohTheme.onclick=e=>{
 e.stopPropagation();
 const dark=vdohDemo.classList.toggle('is-dark');
 vdohTheme.setAttribute('aria-pressed',String(dark));
 vdohTheme.setAttribute('aria-label',dark?'Включить дневной режим':'Включить ночной режим');
};
reducedMotion.addEventListener('change',()=>{
 if(reducedMotion.matches)demoPlaying=false;
 syncVdohDemo();
});
renderVdohDemo();
}
}

const legal=$('.legal'),legalToggle=$('#legal-toggle'),docs=$('#documents');
const cookies=$('#cookies'),analytics=$('#analytics');
if(cookies){
 const closeCookies=$('.close',cookies);
 if(closeCookies)closeCookies.onclick=()=>cookies.close();
 cookies.onclick=e=>{
  if(e.target!==cookies)return;
  const r=cookies.getBoundingClientRect();
  if(e.clientX<r.left||e.clientX>r.right||e.clientY<r.top||e.clientY>r.bottom)cookies.close();
 };
}
const preferenceKey='greendiz.analytics';
const cookieBanner=$('#cookie-banner');
const ymRawId=cookieBanner?.dataset.ymId||cookies?.dataset.ymId||'';
const ymCounterId=/^\d+$/.test(ymRawId)?Number(ymRawId):0;
let storedConsent=null;
try{storedConsent=localStorage.getItem(preferenceKey)}catch{}
let analyticsEnabled=storedConsent==='true';
let ymLoaded=false;

function clearYandexCookies(){
 const host=location.hostname;
 const parts=host.split('.');
 const domains=['',host];
 if(parts.length>=2)domains.push('.'+parts.slice(-2).join('.'));
 document.cookie.split(';').forEach(pair=>{
  const name=pair.split('=')[0].trim();
  if(/^(_ym_|yandexuid|yuidss|ymex)/i.test(name)){
   domains.forEach(d=>{
    document.cookie=name+'=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/'+(d?'; domain='+d:'');
   });
  }
 });
}
function loadYandexMetrika(){
 if(!ymCounterId||ymLoaded)return;
 ymLoaded=true;
 window['disableYaCounter'+ymCounterId]=false;
 window.ym=window.ym||function(){(window.ym.a=window.ym.a||[]).push(arguments)};
 window.ym.l=Number(new Date());
 const s=document.createElement('script');
 s.async=true;
 s.src='https://mc.yandex.ru/metrika/tag.js';
 document.head.append(s);
 window.ym(ymCounterId,'init',{clickmap:true,trackLinks:true,accurateTrackBounce:true});
}
function applyAnalyticsConsent(granted,persist){
 analyticsEnabled=Boolean(granted);
 analytics?.setAttribute('aria-checked',String(analyticsEnabled));
 if(persist){
  storedConsent=String(analyticsEnabled);
  try{localStorage.setItem(preferenceKey,storedConsent)}catch{}
 }
 if(cookieBanner)cookieBanner.hidden=true;
 if(analyticsEnabled){
  loadYandexMetrika();
 }else{
  if(ymCounterId)window['disableYaCounter'+ymCounterId]=true;
  clearYandexCookies();
 }
}
if(storedConsent==='true'){
 loadYandexMetrika();
}else if(storedConsent===null&&cookieBanner){
 cookieBanner.hidden=false;
}
if(cookieBanner){
 $('[data-cookie-accept]',cookieBanner)?.addEventListener('click',()=>applyAnalyticsConsent(true,true));
 $('[data-cookie-decline]',cookieBanner)?.addEventListener('click',()=>applyAnalyticsConsent(false,true));
}
function showDocuments(open){
 if(!docs||!legalToggle)return;
 docs.hidden=!open;
 legalToggle.setAttribute('aria-expanded',String(open));
}
if(legal&&legalToggle&&docs){
 legalToggle.onclick=()=>showDocuments(docs.hidden);
 const closeDocs=$('.close',docs);
 if(closeDocs)closeDocs.onclick=()=>{showDocuments(false);legalToggle.focus({preventScroll:true});};
 document.addEventListener('click',e=>{if(!legal.contains(e.target))showDocuments(false)});
 legal.addEventListener('focusout',e=>{if(e.relatedTarget&&!legal.contains(e.relatedTarget))showDocuments(false)});
 document.addEventListener('keydown',e=>{
  if(e.key==='Escape'&&!docs.hidden){showDocuments(false);legalToggle.focus({preventScroll:true})}
 });
}
const preferencesBtn=$('#preferences');
if(preferencesBtn&&cookies&&analytics){
 preferencesBtn.onclick=()=>{
  showDocuments(false);
  legalToggle?.focus({preventScroll:true});
  analytics.setAttribute('aria-checked',String(analyticsEnabled));
  cookies.showModal();
  cookies.scrollTop=0;
 };
}
if(analytics){
 analytics.onclick=()=>analytics.setAttribute('aria-checked',String(analytics.getAttribute('aria-checked')!=='true'));
}
const saveCookiesBtn=$('#save-cookies');
if(saveCookiesBtn&&cookies&&analytics){
 saveCookiesBtn.onclick=()=>{
  applyAnalyticsConsent(analytics.getAttribute('aria-checked')==='true',true);
  cookies.close();
 };
}

const transitions=new WeakMap();
const expanded=item=>item.open&&!item.classList.contains('collapsing');
function setDisclosure(item,open){
 const body=$('.disclosure-body',item);
 if(!body){
  item.open=open;
  return;
 }
 const from=item.open?body.getBoundingClientRect().height:0;
 const opacity=item.open?getComputedStyle(body).opacity:0;
 transitions.get(item)?.cancel();
 transitions.delete(item);
 body.inert=!open;
 if(!body.animate||reducedMotion.matches){
  item.open=open;
  item.classList.remove('collapsing');
  return;
 }
 item.classList.toggle('collapsing',!open);
 item.open=true;
 const to=open?body.getBoundingClientRect().height:0;
 const animation=body.animate([
  {height:from+'px',opacity},
  {height:to+'px',opacity:open?1:0}
 ],{duration:open?300:270,easing:'cubic-bezier(.22,.78,.24,1)',fill:'both'});
 transitions.set(item,animation);
 animation.onfinish=()=>{
  if(transitions.get(item)!==animation)return;
  item.open=open;
  item.classList.remove('collapsing');
  transitions.delete(item);
  animation.cancel();
 };
}
for(const group of $$('.offers, .answers, .article-faq')){
 const items=$$('details',group);
 for(const item of items){
  const summary=$('summary',item);
  if(!summary)continue;
  item.removeAttribute('name');
  summary.onclick=e=>{
   e.preventDefault();
   const opening=!expanded(item);
   if(opening)for(const other of items){
    if(other!==item&&expanded(other))setDisclosure(other,false);
   }
   setDisclosure(item,opening);
  };
 }
}
// Interactive review card stack
const reviewCards=$$('.review-card');
if(reviewCards.length){
 const reviewContainer=$('#review-cards');
 const reviewCounter=$('.review-counter');
 const reviewPrev=$('.review-nav .prev');
 const reviewNext=$('.review-nav .next');
 const reviewsSection=$('#reviews');
 let reviewIndex=0;
 function updateReviews(animateDir=0){
  const total=reviewCards.length;
  const prevTop=reviewCards.find(c=>c.dataset.pos==='0');
  reviewCards.forEach((card,i)=>{
   const offset=(i-reviewIndex+total)%total;
   const pos=offset<3?String(offset):'rest';
   card.dataset.pos=pos;
   card.inert=offset!==0;
  });
  if(reviewCounter)reviewCounter.textContent=`${reviewIndex+1} / ${total}`;
  if(animateDir&&prevTop&&!reducedMotion.matches&&prevTop.animate){
   const shift=animateDir>0?'-28px':'28px';
   const tilt=animateDir>0?'-4deg':'4deg';
   prevTop.animate([
    {transform:'none',opacity:1},
    {transform:`translate(${shift},-10px) rotate(${tilt})`,opacity:.35,offset:.45},
    {transform:'translate(18px,21px) rotate(4.2deg)',opacity:1}
   ],{duration:420,easing:'cubic-bezier(.22,.78,.24,1)'});
  }
 }
 function stepReview(dir){
  if(reviewCards.length<=1)return;
  reviewIndex=(reviewIndex+dir+reviewCards.length)%reviewCards.length;
  updateReviews(dir);
 }
 if(reviewPrev)reviewPrev.onclick=()=>stepReview(-1);
 if(reviewNext)reviewNext.onclick=()=>stepReview(1);
 if(reviewContainer&&reviewCards.length>1){
  let revSwipe=null,revSwiped=false;
  reviewContainer.addEventListener('pointerdown',e=>{
   if(!e.isPrimary||e.button!==0||e.target.closest('a'))return;
   revSwipe={x:e.clientX,y:e.clientY,id:e.pointerId};
   revSwiped=false;
  });
  reviewContainer.addEventListener('pointerup',e=>{
   if(!revSwipe||e.pointerId!==revSwipe.id)return;
   const dx=e.clientX-revSwipe.x,dy=e.clientY-revSwipe.y;
   revSwipe=null;
   if(Math.abs(dx)>40&&Math.abs(dx)>Math.abs(dy)){
    revSwiped=true;
    stepReview(dx<0?1:-1);
   }
  });
  reviewContainer.addEventListener('pointercancel',()=>{revSwipe=null});
  reviewContainer.addEventListener('click',e=>{
   if(revSwiped){revSwiped=false;return;}
   if(e.target.closest('a'))return;
   if(e.target.closest('.review-card[data-pos="0"]'))stepReview(1);
  });
 }
 if(reviewsSection&&reviewCards.length>1){
  reviewsSection.addEventListener('keydown',e=>{
   if(e.key==='ArrowRight'){e.preventDefault();stepReview(1);}
   else if(e.key==='ArrowLeft'){e.preventDefault();stepReview(-1);}
  });
 }
 updateReviews(0);
}
