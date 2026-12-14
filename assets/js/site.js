document.addEventListener('DOMContentLoaded',()=>{document.querySelectorAll('form[data-mailto]').forEach(form=>form.addEventListener('submit',e=>{e.preventDefault();const data=new FormData(form);const subject=encodeURIComponent(form.dataset.subject||'Rasoi Royale enquiry');const body=encodeURIComponent([...data.entries()].map(([k,v])=>k+': '+v).join('\\n'));location.href='mailto:hello@rasoiroyale.example?subject='+subject+'&body='+body;const msg=form.querySelector('.form-status');if(msg)msg.textContent='Your email application should open with your enquiry details. Please send the email to complete your request.';}));});

// Keep existing page imagery intact; use an included local image only when an image fails.
document.addEventListener('DOMContentLoaded',()=>{
  document.querySelectorAll('img:not(.rr-dish-thumbnail)').forEach(img=>{
    img.addEventListener('error',()=>{
      if(img.dataset.rrFallback==='used') return;
      img.dataset.rrFallback='used';
      img.src='assets/images/menu-cover.webp';
      img.alt=img.alt || 'Rasoi Royale food and dining';
    },{once:true});
  });
  const revealTargets=document.querySelectorAll('.section,.page-hero,.dish,.feature,.offer,.news-card,.two-col,.cta-band');
  revealTargets.forEach(el=>el.classList.add('reveal'));
  if('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches){
    const observer=new IntersectionObserver((entries,obs)=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('is-visible');obs.unobserve(entry.target);}}),{threshold:.08,rootMargin:'0px 0px -35px 0px'});
    revealTargets.forEach(el=>observer.observe(el));
  }else revealTargets.forEach(el=>el.classList.add('is-visible'));
});
