(() => {
'use strict';
const $=(s,root=document)=>root.querySelector(s);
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

const banner = $('#cookie-banner');
const preferences = $('#preferences');
const save = $('#save-cookies');
const accept = $('[data-cookie-accept]');
const decline = $('[data-cookie-decline]');
const notice = $('#cookie-notice');
if (!banner || !cookies || !analytics || !preferences || !save || !accept || !decline) return;
const {endpoint, version, ymId} = banner.dataset;
const counter = Number(ymId);
if (!counter || !endpoint || !version) {
 analytics.disabled = true;
 $('#analytics-info').textContent = 'Сбор статистики отключён.';
 save.onclick = () => cookies.close();
 preferences.onclick = () => { showDocuments(false); cookies.showModal(); };
 return;
}
const key = 'greendiz.analytics';
const pending = key + '.revoke';
const validId = id => typeof id === 'string' && /^[a-f0-9]{8}-(?:[a-f0-9]{4}-){3}[a-f0-9]{12}$/.test(id);
let tag, timer, observer, request;
let choice = null;

function expiry(start) {
 const date = new Date(start);
 const day = date.getUTCDate();
 date.setUTCMonth(date.getUTCMonth() + 6, 1);
 const last = new Date(Date.UTC(date.getUTCFullYear(), date.getUTCMonth() + 1, 0));
 return date.setUTCDate(Math.min(day, last.getUTCDate()));
}

function read() {
 try {
  const item = JSON.parse(localStorage.getItem(key));
  if (!item || !Number.isSafeInteger(item.time) || expiry(item.time) <= Date.now()) {
   if (item !== null) localStorage.removeItem(key);
   return null;
  }
  if (item.version === version && item.time <= Date.now() &&
      (item.receipt === null || validId(item.receipt))) return item;
 } catch {}
 return null;
}

async function record(data) {
 const controller = new AbortController();
 const timeout = setTimeout(() => controller.abort(), 8000);
 try {
  const response = await fetch(endpoint, {
   method: 'POST', mode: 'same-origin', credentials: 'omit', keepalive: true,
   headers: {'Content-Type': 'application/json'}, body: JSON.stringify(data), signal: controller.signal
  });
  if (!response.ok) throw new Error('Consent log unavailable');
  return await response.json();
 } finally {
  clearTimeout(timeout);
 }
}

async function revoke(receipt) {
 if (!validId(receipt)) return;
 try { localStorage.setItem(pending, receipt); } catch {}
 try {
  const result = await record({action: 'revoke', receipt});
  if (result.revoked && localStorage.getItem(pending) === receipt) localStorage.removeItem(pending);
 } catch {} // Retry on the next page. Local opt-out is immediate.
}

function stop() {
 window['disableYaCounter' + counter] = true;
 if (tag) {
  tag.remove();
  tag = null;
  observer?.disconnect();
  try { window.ym?.(counter, 'destruct'); } catch {}
 }
 try {
  for (const pair of document.cookie.split(';')) {
   const name = pair.split('=')[0].trim();
   if (!/^(_ym_|yandexuid$|yuidss$|ymex$)/i.test(name)) continue;
   for (const scope of ['', '; Domain=' + location.hostname]) {
    document.cookie = name + '=; Max-Age=0; Path=/' + scope;
   }
  }
  for (const name of Object.keys(localStorage)) {
   if (name.startsWith('_ym')) localStorage.removeItem(name);
  }
 } catch {}
}

function maskFields(root) {
 const selector = 'input,textarea';
 if (root.matches?.(selector)) root.classList.add('ym-disable-keys');
 root.querySelectorAll?.(selector).forEach(field => field.classList.add('ym-disable-keys'));
}

function start() {
 if (tag || !Number.isSafeInteger(counter) || counter <= 0) return;
 maskFields(document);
 observer = new MutationObserver(changes => {
  for (const change of changes) change.addedNodes.forEach(maskFields);
 });
 observer.observe(document.body, {childList: true, subtree: true});
 window['disableYaCounter' + counter] = false;
 window.ym = window.ym || function() { (window.ym.a = window.ym.a || []).push(arguments); };
 window.ym.l = Date.now();
 const script = document.createElement('script');
 tag = script;
 script.async = true;
 script.src = 'https://mc.yandex.ru/metrika/tag.js';
 script.onload = () => {
  if (tag !== script || !choice?.receipt || read()?.receipt !== choice.receipt) return;
  window.ym?.(counter, 'init', {clickmap:true, trackLinks:true, accurateTrackBounce:true, webvisor:true});
 };
 document.head.append(script);
}

function sync() {
 clearTimeout(timer);
 choice = read();
 banner.hidden = !!choice;
 if (choice?.receipt) start();
 else stop();
 if (choice) timer = setTimeout(sync, Math.min(expiry(choice.time) - Date.now(), 2147483647));
}

function persist(receipt) {
 const item = {version, time: Date.now(), receipt};
 try {
  localStorage.setItem(key, JSON.stringify(item));
  if (read()?.receipt === receipt) return true;
 } catch {}
 try { localStorage.removeItem(key); } catch {}
 return false;
}

function busy(value) {
 accept.disabled = save.disabled = analytics.disabled = value;
}

async function choose(allow) {
 const previous = read()?.receipt;
 cookies.close();
 notice.hidden = true;
 request = null;
 busy(false);
 if (!allow) {
  const saved = persist(null);
  sync();
  if (!saved) banner.hidden = true;
  if (previous) revoke(previous);
  return;
 }
 if (previous) return sync();
 const token = {};
 request = token;
 busy(true);
 banner.hidden = false;
 try {
  const {receipt} = await record({action:'grant', version});
  if (!validId(receipt)) throw new Error('Invalid receipt');
  if (request !== token || !persist(receipt)) {
   revoke(receipt);
   throw new Error('Consent not saved');
  }
  sync();
 } catch {
  if (request === token) {
   notice.textContent = 'Выбор не сохранён. Аналитика выключена. Попробуйте ещё раз или откажитесь.';
   notice.hidden = false;
  }
 } finally {
  if (request === token) { request = null; busy(false); }
 }
}

preferences.onclick = () => {
 showDocuments(false);
 legalToggle?.focus({preventScroll:true});
 analytics.setAttribute('aria-checked', String(!!read()?.receipt));
 cookies.showModal();
 cookies.scrollTop = 0;
};
analytics.onclick = () => analytics.setAttribute('aria-checked', String(analytics.getAttribute('aria-checked') !== 'true'));
save.onclick = () => choose(analytics.getAttribute('aria-checked') === 'true');
accept.onclick = () => choose(true);
decline.onclick = () => choose(false);
window.addEventListener('storage', event => {
 if (event.key !== key && event.key !== null) return;
 request = null;
 busy(false);
 sync();
 analytics.setAttribute('aria-checked', String(!!choice?.receipt));
});
window.addEventListener('pageshow', event => { if (event.persisted) sync(); });
document.addEventListener('visibilitychange', () => { if (!document.hidden) sync(); });
function retryWithdrawal() {
 try { revoke(localStorage.getItem(pending)); } catch {}
}
window.addEventListener('online', retryWithdrawal);
retryWithdrawal();
sync();
})();
