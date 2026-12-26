(() => {
  'use strict'
  const root=document.querySelector('.uz-case')
  if(!root)return
  const all = s => Array.from(root.querySelectorAll(s)), one = s => root.querySelector(s)
  const strip=one('.uz-photos')
  for (const b of all('[data-dir]')) b.onclick=()=>{
    const end=strip.scrollWidth-strip.clientWidth
    const n=Number(b.dataset.dir)
    const to=n>0&&strip.scrollLeft>=end-3?0:n<0&&strip.scrollLeft<3?end:strip.scrollLeft+n*strip.clientWidth*.55
    strip.scrollTo({left:to,behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'instant':'smooth'})
  }
  const route=one('.uz-journey'), audience=all('.uz-switch button'), topics=all('.uz-journey .uz-topics button'), cards=all('.uz-focuscard')
  const chosen=[0,3]
  function focusTopic(n){
    chosen[Number(route.dataset.group)]=n
    topics.forEach((b,i)=>{
      b.setAttribute('aria-pressed',n===i)
      cards[i].hidden=n!==i
    })
  }
  audience.forEach((button,i)=>button.onclick=()=>{
    if(route.dataset.group===String(i))return
    route.dataset.group=i
    audience.forEach((b,n)=>b.setAttribute('aria-pressed',i===n))
    all('.uz-group').forEach((group,n)=>group.setAttribute('aria-hidden',n!==i))
    focusTopic(chosen[i])
  })
  topics.forEach((btn,n)=>btn.onclick=e=>{
    focusTopic(n)
    if(e.detail===0)cards[n].querySelector('button[aria-pressed=true], [data-flip]')?.focus({preventScroll:true})
    if(matchMedia('(max-width:760px)').matches && cards[n].getBoundingClientRect().top<0){
      cards[n].scrollIntoView({block:'start'})
    }
  })
  route.onkeydown=e=>{
    if(e.key==='Escape')topics[chosen[Number(route.dataset.group)]].focus({preventScroll:true})
  }
  const levels=all('.uz-difficulty button')
  levels.forEach(button=>button.onclick=()=>{
    levels.forEach(item=>{
      const active=item===button
      item.setAttribute('aria-pressed',active)
      one('#'+item.getAttribute('aria-controls')).hidden=!active
    })
  })
  const sides=all('.uz-excursion .uz-mail-side')
  sides.forEach((side,i)=>side.querySelector('[data-flip]').onclick=()=>{
    const next=sides[1-i]
    side.hidden=true
    next.hidden=false
    next.querySelector('[data-flip]').focus({preventScroll:true})
  })
  const pages=all('.uz-prints figure')
  let photoIndex=0
  function flip(step){
    photoIndex=(photoIndex+step+pages.length)%pages.length
    pages.forEach((page,i)=>page.setAttribute('aria-hidden',i!==photoIndex))
    one('.uz-count').textContent=(photoIndex+1)+' / '+pages.length
  }
  all('[data-step]').forEach(b=>b.onclick=()=>flip(Number(b.dataset.step)))
  const prints=one('.uz-prints')
  let startX,startY
  prints.addEventListener('touchstart',e=>{startX=e.touches[0].clientX;startY=e.touches[0].clientY},{passive:true})
  prints.addEventListener('touchend',e=>{
    const dx=e.changedTouches[0].clientX-startX,dy=e.changedTouches[0].clientY-startY
    if(Math.abs(dx)>45&&Math.abs(dx)>Math.abs(dy)*1.4)flip(dx<0?1:-1)
  },{passive:true})
  const services=all('.uz-services button'), texts=all('.uz-descriptions p'), screens=all('.uz-device img')
  services.forEach((btn,i)=>btn.onclick=()=>{
    services.forEach((b,k)=>{
      b.setAttribute('aria-pressed',k===i)
      texts[k].setAttribute('aria-hidden',k!==i)
      screens[k].hidden=k!==i
    })
    one('.uz-demo').style.background=['#eadcc5','#dce7cb','#c6dcea','#d2dfce'][i]
  })
  services[0].onclick()
  const range=one('.uz-develop input'),patch=one('.uz-patch'), labels=all('.uz-stops button')
  const reduced=matchMedia('(prefers-reduced-motion: reduce)').matches
  let raf,manual=false
  function adjust(v){
    range.value=v
    const n=Number(range.value)
    patch.style.setProperty('--ink-strength',Math.min(1,n/48))
    patch.style.setProperty('--photo',n<=50?1-.0064*n:(100-n)*.0136)
      range.setAttribute('aria-valuetext',n===0?'Фотография':n===100?'Знак':'Наложение '+n+'%')
    labels.forEach(b=>b.setAttribute('aria-pressed',n===Number(b.dataset.value)))
  }
  function play(to,duration){
    cancelAnimationFrame(raf)
    if(reduced){adjust(to);return}
    const start=performance.now(),from=Number(range.value)
    function step(t){
      const k=Math.max(0,Math.min(1,(t-start)/duration))
      adjust(Math.round(from+(to-from)*k*k*(3-2*k)))
      if(k<1)raf=requestAnimationFrame(step)
    }
    raf=requestAnimationFrame(step)
  }
  range.onpointerdown=()=>{manual=true;cancelAnimationFrame(raf)}
  range.oninput=()=>{manual=true;cancelAnimationFrame(raf);adjust(Number(range.value))}
  labels.forEach(b=>b.onclick=()=>{manual=true;play(Number(b.dataset.value),470)})
  if(!reduced&&'IntersectionObserver' in window){
    adjust(0)
    const watch=new IntersectionObserver(entries=>{
      if(entries.some(entry=>entry.intersectionRatio>=.6)){
        watch.disconnect()
        if(!manual)play(50,1700)
      }
    },{threshold:.6})
    watch.observe(patch)
  }
})()
