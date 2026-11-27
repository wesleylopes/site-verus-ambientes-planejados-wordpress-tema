function toggleMenu(btn){let open=document.querySelector('#links').classList.toggle('open');btn.classList.toggle('active',open);btn.setAttribute('aria-expanded',open)}
function toggleSubmenu(btn){btn.setAttribute('aria-expanded',btn.parentElement.classList.toggle('open'))}
document.querySelectorAll('.vCarousel').forEach(carousel => {
 const slides = Array.from(carousel.querySelectorAll('.vSlide'));
 const controls = carousel.querySelector('.vControls');
 if (!controls || slides.length < 2) return;
 const indicators = Array.from(controls.querySelectorAll('[data-slide]'));
 let active = 0;
 function select(index) {
   slides[active].hidden = true;
   active = (index + slides.length) % slides.length;
   slides[active].hidden = false;
   indicators.forEach((button, i) => button.setAttribute('aria-current', String(i === active)));
   controls.querySelector('.vCount').textContent = [active + 1, slides.length].map(n => String(n).padStart(2, '0')).join(' / ');
 }
 controls.addEventListener('click', event => {
   const button = event.target.closest('button');
   if (button) select(button.hasAttribute('data-slide') ? Number(button.dataset.slide) : active + Number(button.dataset.step));
 });
 controls.addEventListener('keydown', event => {
   if (!['ArrowLeft','ArrowRight'].includes(event.key)) return;
   event.preventDefault();
   select(active + (event.key === 'ArrowLeft' ? -1 : 1));
   indicators[active].focus();
 });
});
function sendToWhatsApp(e){e.preventDefault();const d=new FormData(e.target),u=new URL(e.target.dataset.url);u.searchParams.set('text',['Olá! Gostaria de um orçamento.',...['ambiente','cidade'].filter(k=>d.get(k)?.trim()).map(k=>k+': '+d.get(k).trim())].join('\n'));location.href=u.toString()}
const footer=document.querySelector('footer');if(footer && 'IntersectionObserver' in window)new IntersectionObserver(([e])=>document.body.classList.toggle('footer-in-view',e.isIntersecting)).observe(footer);
const prefs=document.querySelector('#v-prefs'),notice=document.querySelector('#v-notice');
function seen(){try{return localStorage.getItem('verus-essenciais')==='1'}catch(e){return false}}
if(notice)notice.hidden=seen();document.querySelectorAll('[data-v-prefs]').forEach(b=>b.onclick=()=>prefs.showModal());
document.querySelectorAll('[data-v-save]').forEach(b=>b.onclick=()=>{try{localStorage.setItem('verus-essenciais','1')}catch(e){}notice.hidden=true;prefs.close()});
