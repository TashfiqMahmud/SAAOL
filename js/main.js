document.addEventListener('DOMContentLoaded', function(){

  // Intro loader — splash screen, then slides page up to reveal site
  var introLoader = document.getElementById('introLoader');
  if(introLoader){
    window.addEventListener('load', function(){
      setTimeout(function(){
        introLoader.classList.add('intro-hide');
        document.body.classList.remove('intro-active');
        setTimeout(function(){ introLoader.style.display = 'none'; }, 950);
      }, 1500);
    });
    // Fallback in case 'load' already fired or assets are slow
    setTimeout(function(){
      if(!introLoader.classList.contains('intro-hide')){
        introLoader.classList.add('intro-hide');
        document.body.classList.remove('intro-active');
        setTimeout(function(){ introLoader.style.display = 'none'; }, 950);
      }
    }, 3200);
  }

  var toggle = document.getElementById('navToggle');
  var nav = document.getElementById('mainNav');
  if(toggle && nav){
    toggle.addEventListener('click', function(){
      toggle.classList.toggle('open');
      nav.classList.toggle('mobile-open');
    });
  }

  var header = document.getElementById('siteHeader');
  if(header){
    window.addEventListener('scroll', function(){
      header.style.boxShadow = window.scrollY > 30 ? '0 4px 24px rgba(10,46,54,0.06)' : 'none';
    });
  }

  var revealEls = document.querySelectorAll('.reveal');
  if('IntersectionObserver' in window){
    var io = new IntersectionObserver(function(entries){
      entries.forEach(function(entry){
        if(entry.isIntersecting){
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    revealEls.forEach(function(el){ io.observe(el); });
  } else {
    revealEls.forEach(function(el){ el.classList.add('is-visible'); });
  }

  // ===== HERO CAROUSEL — 5 slides =====
  var heroSlides = document.querySelectorAll('.hero-slide');
  var heroDots = document.querySelectorAll('.hero-dot');
  var heroPrev = document.getElementById('heroPrev');
  var heroNext = document.getElementById('heroNext');
  var heroHeadline = document.getElementById('heroHeadline');
  var heroLead = document.getElementById('heroLead');

  var heroContent = [
    { h: 'Let us heal your heart, <span class="accent">naturally</span>', p: "Stop, prevent, and reverse heart disease without surgery or angioplasty. SAAOL's clinically proven natural bypass therapy, now in Bangladesh." },
    { h: 'Say no to <span class="accent">bypass surgery</span>', p: 'EECP therapy improves blood flow to the heart naturally — no incisions, no anesthesia, no hospital stay.' },
    { h: 'A <span class="accent">painless</span> path to recovery', p: 'Stay awake and comfortable through every session. Most patients return to daily life the same day.' },
    { h: 'Founded by <span class="accent">Dr. Bimal Chhajer</span>', p: 'Ex. AIIMS New Delhi — over 750,000 patients treated worldwide through natural, non-invasive heart care.' },
    { h: 'Now treating hearts <span class="accent">in Bangladesh</span>', p: "SAAOL's natural bypass therapy, zero oil cooking, and lifestyle medicine — finally available in Dhaka." }
  ];

  if(heroSlides.length){
    var heroIndex = 0;
    var heroTimer;

    function showHeroSlide(i){
      heroSlides.forEach(function(s){ s.classList.remove('active'); });
      heroDots.forEach(function(d){ d.classList.remove('active'); });
      heroSlides[i].classList.add('active');
      heroDots[i].classList.add('active');
      if(heroContent[i] && heroHeadline && heroLead){
        heroHeadline.innerHTML = heroContent[i].h;
        heroLead.textContent = heroContent[i].p;
      }
      heroIndex = i;
    }

    function nextHeroSlide(){ showHeroSlide((heroIndex + 1) % heroSlides.length); }
    function prevHeroSlide(){ showHeroSlide((heroIndex - 1 + heroSlides.length) % heroSlides.length); }

    function startHeroCycle(){
      clearInterval(heroTimer);
      heroTimer = setInterval(nextHeroSlide, 6000);
    }

    heroDots.forEach(function(dot, i){
      dot.addEventListener('click', function(){ showHeroSlide(i); startHeroCycle(); });
    });
    if(heroNext) heroNext.addEventListener('click', function(){ nextHeroSlide(); startHeroCycle(); });
    if(heroPrev) heroPrev.addEventListener('click', function(){ prevHeroSlide(); startHeroCycle(); });

    showHeroSlide(0);
    startHeroCycle();
  }

  // ===== Bottom tab strip (separate rotating highlights) =====
  var tabs = document.querySelectorAll('.tab-item');
  if(tabs.length){
    var current = 0;
    var interval;
    function activate(i){
      tabs.forEach(function(t){ t.classList.remove('active'); });
      tabs[i].classList.add('active');
      current = i;
    }
    function startCycle(){
      interval = setInterval(function(){ activate((current + 1) % tabs.length); }, 5000);
    }
    tabs.forEach(function(tab, i){
      tab.addEventListener('click', function(){ clearInterval(interval); activate(i); startCycle(); });
    });
    activate(0);
    startCycle();
  }

  var form = document.getElementById('appointmentForm');
  if(form){
    form.addEventListener('submit', function(e){
      e.preventDefault();
      var btn = form.querySelector('button[type=submit]');
      var original = btn.textContent;
      btn.textContent = 'Request received';
      btn.style.background = '#0A2E36';
      setTimeout(function(){
        btn.textContent = original;
        btn.style.background = '';
        form.reset();
      }, 2400);
    });
  }

});
