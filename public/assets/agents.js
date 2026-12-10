const search = document.getElementById('search');
const chapters = [...document.querySelectorAll('.chapter')];
const links = [...document.querySelectorAll('.nav-link')];
search.addEventListener('input', () => {
 const q = search.value.trim().toLowerCase();
 let shown = 0;
 chapters.forEach(ch => {
   const match = !q || ch.innerText.toLowerCase().includes(q);
   ch.style.display = match ? '' : 'none';
   if(match) shown++;
 });
 document.getElementById('empty').style.display = shown ? 'none' : 'block';
 links.forEach(a => {
   const target = document.querySelector(a.getAttribute('href'));
   a.style.opacity = (!q || (target && target.style.display !== 'none')) ? '1' : '.35';
 });
});
const observer = new IntersectionObserver(entries => {
 entries.forEach(entry => {
  if(entry.isIntersecting) {
   links.forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#' + entry.target.id));
  }
 });
}, {rootMargin:'-15% 0px -70% 0px'});
chapters.forEach(ch => observer.observe(ch));
