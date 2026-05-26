<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>LOLOT INK</title>

<!-- TAILWIND -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- FONT -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

<!-- GSAP -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

<!-- LENIS SMOOTH SCROLL -->
<script src="https://unpkg.com/@studio-freight/lenis@1.0.6/bundled/lenis.min.js"></script>

<style>
body{
  background:#000;
  color:#fff;
  font-family:'Inter',sans-serif;
  overflow-x:hidden;
}

h1,h2,h3{
  font-family:'Playfair Display',serif;
}

/* HERO */
.hero{
  height:100vh;
  position:relative;
  overflow:hidden;
}

.hero video{
  position:absolute;
  width:100%;
  height:100%;
  object-fit:cover;
}

/* OVERLAY */
.overlay{
  position:absolute;
  inset:0;
  background:rgba(0,0,0,0.65);
}

/* CENTER TEXT */
.hero-content{
  position:relative;
  z-index:10;
  height:100%;
  display:flex;
  align-items:center;
  justify-content:center;
  text-align:center;
}

/* BIG TEXT */
.big-text{
  font-size:9vw;
  letter-spacing:3px;
}

/* IMAGE BLOCK */
.block{
  display:grid;
  grid-template-columns:1fr 1fr;
}

.block img{
  width:100%;
  height:100vh;
  object-fit:cover;
  transition:1.2s;
}

.block img:hover{
  transform:scale(1.1);
}

/* TEXT BLOCK */
.text-block{
  display:flex;
  align-items:center;
  padding:80px;
}

/* CURSOR */
.cursor-dot{
  width:6px;height:6px;background:#fff;border-radius:50%;
  position:fixed;z-index:9999;pointer-events:none;
}
.cursor-outline{
  width:30px;height:30px;border:1px solid #fff;
  border-radius:50%;position:fixed;z-index:9999;pointer-events:none;
}
</style>
</head>

<body>

<!-- LOADING SCREEN -->
<div id="loader" class="fixed inset-0 bg-black z-[99999] flex items-center justify-center transition-opacity duration-700">

  <div class="text-center">

    <!-- BRAND -->
    <h1 class="text-5xl md:text-6xl tracking-[0.35em] font-light">
      LOLOT INK
    </h1>

    <p class="text-gray-500 mt-4 text-xs tracking-[0.4em] uppercase">
      Crafting Identity
    </p>

    <!-- PROGRESS BAR -->
    <div class="mt-8 w-56 h-[1px] bg-white/10 mx-auto overflow-hidden relative">

      <div id="loaderBar"
        class="absolute left-0 top-0 h-full w-0 bg-white transition-all duration-300 ease-out">
      </div>

    </div>

    <!-- LOADING TEXT -->
    <p id="loaderText" class="text-gray-600 mt-6 text-xs tracking-widest">
      Initializing experience...
    </p>

  </div>

</div>

<!-- CURSOR -->
<div class="cursor-dot" id="dot"></div>
<div class="cursor-outline" id="outline"></div>

<!-- ================= CINEMATIC NAVBAR ================= -->
<header id="nav">

  <div class="nav-container">

    <!-- LOGO -->
    <a href="{{ route('home') }}" class="logo">
      LOLOT INK
    </a>

    <!-- MENU -->
    <nav class="nav-menu" id="navMenu">

      <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
      <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a>
      <a href="{{ route('gallery') }}" class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}">Gallery</a>
      <a href="{{ route('artist') }}" class="nav-link {{ request()->routeIs('artist') ? 'active' : '' }}">Artist</a>
      <a href="{{ route('booking') }}" class="nav-link {{ request()->routeIs('booking') ? 'active' : '' }}">Booking</a>
      <a href="{{ route('news') }}" class="nav-link {{ request()->routeIs('news') ? 'active' : '' }}">News</a>
      <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>

      <!-- UNDERLINE FOLLOW -->
      <span id="nav-indicator"></span>

    </nav>

    <!-- MOBILE -->
    <button id="menuBtn">☰</button>

  </div>

  <!-- MOBILE MENU -->
  <div id="mobileMenu">
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('about') }}">About</a>
    <a href="{{ route('gallery') }}">Gallery</a>
    <a href="{{ route('artist') }}">Artist</a>
    <a href="{{ route('booking') }}">Booking</a>
    <a href="{{ route('news') }}">News</a>
    <a href="{{ route('contact') }}">Contact</a>
  </div>

</header>

<div style="height:80px;"></div>

<style>

/* NAV */
#nav{
  position:fixed;
  width:100%;
  top:0;
  left:0;
  z-index:999;
  background:transparent;
  transition:0.5s;
  opacity:0;
  transform:translateY(-20px);
}

/* FADE */
#nav.show{
  opacity:1;
  transform:translateY(0);
}

/* CONTAINER */
.nav-container{
  max-width:1200px;
  margin:auto;
  padding:20px 30px;
  display:flex;
  justify-content:space-between;
  align-items:center;
}

/* LOGO */
.logo{
  color:white;
  letter-spacing:0.3em;
  font-size:16px;
}

/* MENU */
.nav-menu{
  position:relative;
  display:flex;
  gap:35px;
}

/* LINK */
.nav-link{
  color:#888;
  font-size:12px;
  text-transform:uppercase;
  letter-spacing:0.2em;
  position:relative;
  transition:0.4s;
}

/* HOVER */
.nav-link:hover{
  color:white;
  text-shadow:0 0 10px rgba(255,255,255,0.7);
}

/* ACTIVE */
.nav-link.active{
  color:white;
}

/* FOLLOW UNDERLINE */
#nav-indicator{
  position:absolute;
  bottom:-6px;
  height:2px;
  width:0;
  background:white;
  transition:all 0.4s ease;
  border-radius:10px;
}

/* SCROLL */
#nav.scrolled{
  background:rgba(0,0,0,0.85);
  backdrop-filter:blur(14px);
  border-bottom:1px solid rgba(255,255,255,0.08);
}

/* MOBILE */
#menuBtn{
  display:none;
  font-size:24px;
  background:none;
  border:none;
  color:white;
}

#mobileMenu{
  display:none;
  flex-direction:column;
  background:black;
  text-align:center;
}

#mobileMenu a{
  padding:15px;
  color:white;
}

/* RESPONSIVE */
@media(max-width:768px){
  .nav-menu{display:none;}
  #menuBtn{display:block;}
}

</style>

<script>

// FADE IN
window.addEventListener("load", ()=>{
  document.getElementById("nav").classList.add("show");
});

// SCROLL
window.addEventListener("scroll", ()=>{
  const nav = document.getElementById("nav");
  if(window.scrollY > 50){
    nav.classList.add("scrolled");
  } else {
    nav.classList.remove("scrolled");
  }
});

// MOBILE
const btn = document.getElementById("menuBtn");
const menu = document.getElementById("mobileMenu");

btn.addEventListener("click", ()=>{
  menu.style.display = (menu.style.display === "flex") ? "none" : "flex";
});

// 🔥 CURSOR FOLLOW UNDERLINE
const links = document.querySelectorAll(".nav-link");
const indicator = document.getElementById("nav-indicator");

links.forEach(link => {
  link.addEventListener("mouseenter", (e)=>{
    const rect = link.getBoundingClientRect();
    const parentRect = link.parentElement.getBoundingClientRect();

    indicator.style.width = rect.width + "px";
    indicator.style.left = (rect.left - parentRect.left) + "px";
  });
});

// RESET
document.getElementById("navMenu").addEventListener("mouseleave", ()=>{
  indicator.style.width = "0px";
});

</script>

<section class="relative h-screen overflow-hidden">

  <!-- VIDEO BACKGROUND -->
  <video 
    autoplay 
    muted 
    loop 
    playsinline 
    class="absolute w-full h-full object-cover">

    <source src="{{ asset('video/tattoo.mp4') }}" type="video/mp4">

  </video>

  <!-- OVERLAY -->
  <div class="absolute inset-0 bg-black/70"></div>

  <!-- CONTENT -->
  <div class="relative z-10 flex items-center justify-center h-full text-center">
    <div>

      <!-- TITLE -->
      <h1 class="text-6xl md:text-8xl font-bold text-white tracking-wide">
        LOLOT INK
      </h1>

      <!-- TAGLINE -->
      <p class="mt-4 text-gray-300 text-lg md:text-xl">
        Your Skin, Our Canvas
      </p>

      <!-- BUTTON -->
      <div class="mt-8">
        <a href="#gallery" 
   class="relative inline-block px-10 py-4 text-white uppercase tracking-widest text-sm overflow-hidden group border border-white">

  <span class="relative z-10">View Gallery</span>

  <!-- ANIMATION -->
  <span class="absolute left-0 top-0 w-0 h-full bg-white transition-all duration-500 group-hover:w-full"></span>

  <span class="absolute inset-0 flex items-center justify-center text-black opacity-0 group-hover:opacity-100 transition duration-500">
    View Gallery
  </span>

</a>
      </div>

<!-- ================= LUXURY STATS ================= -->
<div id="stats"
  class="mt-12 flex flex-wrap justify-center gap-12 text-center text-white opacity-0 translate-y-10 transition-all duration-1000">

  <!-- 1 -->
  <div class="stat-item">
    <p class="text-4xl md:text-5xl font-semibold">
      <span class="counter" data-target="3">0</span>+
    </p>
    <p class="text-gray-400 text-xs tracking-[0.3em] mt-2">YEARS EXPERIENCE</p>
  </div>

  <!-- 2 -->
  <div class="stat-item">
    <p class="text-4xl md:text-5xl font-semibold">
      <span class="counter" data-target="5000">0</span>+
    </p>
    <p class="text-gray-400 text-xs tracking-[0.3em] mt-2">TATTOOS COMPLETED</p>
  </div>

  <!-- 3 -->
  <div class="stat-item">
    <p class="text-4xl md:text-5xl font-semibold">
      <span class="counter" data-target="100">0</span>+
    </p>
    <p class="text-gray-400 text-xs tracking-[0.3em] mt-2">CLIENTS WORLDWIDE</p>
  </div>

  <!-- 4 -->
  <div class="stat-item">
    <p class="text-4xl md:text-5xl font-semibold">
      <span class="counter" data-target="50">0</span>+
    </p>
    <p class="text-gray-400 text-xs tracking-[0.3em] mt-2">COUNTRIES REACHED</p>
  </div>

</div>

<script>
function runCounter() {
  const counters = document.querySelectorAll(".counter");

  counters.forEach(counter => {
    const update = () => {
      const target = +counter.getAttribute("data-target");
      const current = +counter.innerText;
      const increment = Math.ceil(target / 60);

      if (current < target) {
        counter.innerText = current + increment;
        setTimeout(update, 25);
      } else {
        counter.innerText = target;
      }
    };
    update();
  });
}

function showStats() {
  const stats = document.getElementById("stats");

  stats.style.opacity = "1";
  stats.style.transform = "translateY(0)";

  // stagger effect
  document.querySelectorAll(".stat-item").forEach((el, i) => {
    el.style.opacity = "0";
    el.style.transform = "translateY(20px)";
    el.style.transition = "0.8s ease";
    
    setTimeout(() => {
      el.style.opacity = "1";
      el.style.transform = "translateY(0)";
    }, i * 150);
  });

  runCounter();
}
</script>
      
    </div>
  </div>

</section>

<!-- ================= ABOUT (LUXURY) ================= -->
<section id="about" class="relative py-32 bg-black text-white overflow-hidden">

  <!-- BACKGROUND GLOW -->
  <div class="absolute inset-0 opacity-20">
    <div class="absolute w-[500px] h-[500px] bg-white/10 blur-[120px] top-0 left-1/2 -translate-x-1/2"></div>
  </div>

  <div class="relative max-w-7xl mx-auto px-6 md:px-10 grid md:grid-cols-2 gap-16 items-center">

    <!-- IMAGE -->
    <div class="relative group">
      <img src="{{ asset('picture/gambar6.avif') }}"
     class="w-full h-[500px] object-cover rounded-2xl grayscale group-hover:grayscale-0 transition duration-700">

      <!-- OVERLAY -->
      <div class="absolute inset-0 bg-black/40 rounded-2xl group-hover:bg-black/20 transition"></div>

      <!-- FLOAT CARD -->
      <div class="absolute -bottom-8 -right-8 bg-white text-black px-6 py-4 rounded-xl shadow-2xl">
        <p class="text-sm uppercase tracking-widest">Since</p>
        <h3 class="text-2xl font-bold">2021</h3>
      </div>
    </div>

    <!-- CONTENT -->
    <div>

      <h2 class="text-5xl md:text-6xl font-semibold leading-tight mb-6">
        Art Beyond Skin
      </h2>

      <p class="text-gray-400 leading-relaxed mb-6">
        At <span class="text-white">LOLOT INK</span>, we believe tattooing is more than ink — 
        it is identity, emotion, and timeless expression. Every piece is crafted 
        with precision, passion, and a deep understanding of personal stories.
      </p>

      <p class="text-gray-400 leading-relaxed mb-10">
        Our artists combine modern techniques with artistic mastery to deliver 
        tattoos that are not only visually stunning but deeply meaningful. 
        From minimalist designs to full realism, we turn your vision into art.
      </p>

      <!-- FEATURES -->
      <div class="grid grid-cols-2 gap-6 text-sm">

        <div class="border border-white/10 rounded-xl p-5 hover:bg-white/5 transition">
          <h4 class="mb-2 text-white">Premium Quality</h4>
          <p class="text-gray-400">Top-tier ink & hygiene standards</p>
        </div>

        <div class="border border-white/10 rounded-xl p-5 hover:bg-white/5 transition">
          <h4 class="mb-2 text-white">Expert Artists</h4>
          <p class="text-gray-400">Professional & experienced team</p>
        </div>

        <div class="border border-white/10 rounded-xl p-5 hover:bg-white/5 transition">
          <h4 class="mb-2 text-white">Custom Design</h4>
          <p class="text-gray-400">Tailored to your personality</p>
        </div>

        <div class="border border-white/10 rounded-xl p-5 hover:bg-white/5 transition">
          <h4 class="mb-2 text-white">Safe Process</h4>
          <p class="text-gray-400">Sterile & certified equipment</p>
        </div>

      </div>

    </div>

  </div>

</section>

<section class="relative py-40 overflow-hidden bg-black">

  <!-- BACKGROUND IMAGE -->
  <div class="absolute inset-0">
    <img src="https://images.unsplash.com/photo-1598371839696-5c5bb00bdc28?q=80&w=1974&auto=format&fit=crop"
         class="w-full h-full object-cover scale-110 opacity-30"
         id="bgParallax">
  </div>

  <!-- DARK OVERLAY -->
  <div class="absolute inset-0 bg-black/80"></div>

  <!-- CONTENT -->
  <div class="relative z-10 max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-20 items-center">

    <!-- LEFT TEXT -->
    <div class="fade-up">

      <p class="uppercase tracking-[0.5em] text-gray-500 text-xs mb-6">
        Philosophy
      </p>

      <h2 class="text-5xl md:text-7xl font-semibold leading-tight text-white">
        Ink not just art. <br>
        It is identity.
      </h2>

      <p class="mt-8 text-gray-400 text-lg leading-relaxed max-w-xl">
        At <span class="text-white font-medium">LOLOT INK</span>, 
        we transform emotion into permanent expression.  
        Every line, every detail is crafted with purpose — 
        creating a legacy that lives on your skin.
      </p>

      <!-- BUTTON -->
      <div class="mt-10">
        <a href="#gallery"
          class="relative inline-block px-10 py-4 text-white uppercase tracking-widest text-sm border border-white overflow-hidden group">

          <span class="relative z-10">Explore Works</span>

          <span class="absolute left-0 top-0 w-0 h-full bg-white transition-all duration-500 group-hover:w-full"></span>

          <span class="absolute inset-0 flex items-center justify-center text-black opacity-0 group-hover:opacity-100 transition duration-500">
            Explore Works
          </span>

        </a>
      </div>

    </div>

    <!-- RIGHT IMAGE + GLASS CARD -->
    <div class="fade-up relative">

      <!-- IMAGE -->
      <img src="{{ asset('tatto.png') }}"
     class="w-full h-[500px] object-cover rounded-3xl shadow-2xl">

      <!-- GLASS CARD -->
      <div class="absolute bottom-6 left-6 right-6 backdrop-blur-xl bg-white/10 border border-white/10 rounded-2xl p-6">

        <h3 class="text-white text-xl mb-2">Our Craft</h3>

        <p class="text-gray-300 text-sm">
          Premium tattoo experience with world-class artists, 
          custom designs, and precision detailing.
        </p>

      </div>

    </div>

  </div>

</section>

<script>
window.addEventListener("scroll", function () {
  const bg = document.getElementById("bgParallax");
  let scroll = window.scrollY;

  bg.style.transform = "translateY(" + scroll * 0.2 + "px) scale(1.1)";
});
</script>

<style>
.fade-up {
  opacity: 0;
  transform: translateY(80px);
  transition: all 1.2s ease;
}

.fade-up.show {
  opacity: 1;
  transform: translateY(0);
}
</style>

<script>
const els = document.querySelectorAll('.fade-up');

window.addEventListener('scroll', () => {
  els.forEach(el => {
    const top = el.getBoundingClientRect().top;
    if (top < window.innerHeight - 100) {
      el.classList.add('show');
    }
  });
});
</script>

<!-- ================= ULTRA GOD MODE INKVORA ================= -->

<!-- ICON LIB (Lucide style via inline SVG, no dependency) -->
<section class="relative py-40 bg-black text-white overflow-hidden">

  <!-- LUXURY BACKGROUND -->
  <div class="absolute inset-0">
    <div class="absolute top-[-300px] left-1/2 -translate-x-1/2 w-[900px] h-[900px] bg-white/10 blur-[240px] rounded-full animate-pulse"></div>
    <div class="absolute bottom-[-300px] right-[-200px] w-[700px] h-[700px] bg-white/5 blur-[220px] rounded-full"></div>
  </div>

  <div class="relative max-w-6xl mx-auto px-6 text-center">

    <!-- TITLE -->
    <h2 class="text-5xl md:text-6xl font-semibold tracking-tight opacity-0 translate-y-10 reveal">
      Why Choose <span class="text-white/70">LOLOT</span> INK
    </h2>

    <p class="mt-6 text-gray-400 text-lg max-w-2xl mx-auto opacity-0 translate-y-10 reveal">
      A private luxury tattoo experience crafted with precision, silence, and identity.
    </p>

    <div class="w-16 h-[1px] bg-white/20 mx-auto mt-10 opacity-0 reveal"></div>

    <!-- GRID -->
    <div class="mt-16 grid md:grid-cols-3 gap-12 text-left">

      <!-- ITEM 1 -->
      <div class="lux-item opacity-0 translate-y-12">

        <!-- ICON -->
        <div class="mb-4 text-white/80">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M14 9l-3 3m0 0l-3-3m3 3V4m0 16a8 8 0 100-16 8 8 0 000 16z"/>
          </svg>
        </div>

        <h3 class="text-2xl font-medium mb-3">Precision Craftsmanship</h3>
        <p class="text-gray-400 leading-relaxed">
          Surgical-level precision ensuring tattoos that age with elegance and detail.
        </p>
      </div>

      <!-- ITEM 2 -->
      <div class="lux-item opacity-0 translate-y-12">

        <div class="mb-4 text-white/80">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M12 11c0 3-3 3-3 6h6c0-3-3-3-3-6zm0 0V4m0 0L9 7m3-3l3 3"/>
          </svg>
        </div>

        <h3 class="text-2xl font-medium mb-3">Private Experience</h3>
        <p class="text-gray-400 leading-relaxed">
          Exclusive appointment-only sessions for calm, privacy, and luxury atmosphere.
        </p>
      </div>

      <!-- ITEM 3 -->
      <div class="lux-item opacity-0 translate-y-12">

        <div class="mb-4 text-white/80">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>

        <h3 class="text-2xl font-medium mb-3">Global Clients</h3>
        <p class="text-gray-400 leading-relaxed">
          Trusted by clients from 50+ countries seeking premium tattoo artistry.
        </p>
      </div>

      <!-- ITEM 4 -->
      <div class="lux-item opacity-0 translate-y-12">

        <div class="mb-4 text-white/80">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M12 2l3 7h7l-5.5 4 2 7-6.5-4.5L5.5 20l2-7L2 9h7z"/>
          </svg>
        </div>

        <h3 class="text-2xl font-medium mb-3">Custom Only Design</h3>
        <p class="text-gray-400 leading-relaxed">
          No templates. Every design is exclusive and built for your identity.
        </p>
      </div>

      <!-- ITEM 5 -->
      <div class="lux-item opacity-0 translate-y-12">

        <div class="mb-4 text-white/80">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M9 12l2 2l4-4m5 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>

        <h3 class="text-2xl font-medium mb-3">Premium Hygiene</h3>
        <p class="text-gray-400 leading-relaxed">
          Medical-grade sterilization ensuring absolute safety standards.
        </p>
      </div>

      <!-- ITEM 6 -->
      <div class="lux-item opacity-0 translate-y-12">

        <div class="mb-4 text-white/80">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M12 8c-2 0-3 1-3 3s1 3 3 3 3-1 3-3-1-3-3-3zm0 0V4m0 0L9 7m3-3l3 3"/>
          </svg>
        </div>

        <h3 class="text-2xl font-medium mb-3">Timeless Aesthetic</h3>
        <p class="text-gray-400 leading-relaxed">
          Minimal, bold, and timeless tattoo design philosophy.
        </p>
      </div>

    </div>

  </div>
</section>

<script>
const items = document.querySelectorAll(".lux-item");
const reveals = document.querySelectorAll(".reveal");

window.addEventListener("scroll", () => {
  const trigger = window.innerHeight * 0.85;

  // title reveal
  reveals.forEach(el => {
    if (el.getBoundingClientRect().top < trigger) {
      el.classList.add("opacity-100", "translate-y-0");
      el.style.transition = "all 1s ease";
    }
  });

  // stagger luxury items
  items.forEach((item, i) => {
    if (item.getBoundingClientRect().top < trigger) {
      setTimeout(() => {
        item.classList.add("opacity-100", "translate-y-0");
        item.style.transition = "all 0.9s cubic-bezier(.22,1,.36,1)";
      }, i * 120);
    }
  });
});
</script>

<!-- ================= PROCESS ULTRA ================= -->
<section class="py-44 bg-black text-white relative overflow-hidden">

  <!-- BACKGROUND GLOW -->
  <div class="absolute inset-0 opacity-10">
    <div class="absolute w-[600px] h-[600px] bg-white/10 blur-[160px] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2"></div>
  </div>

  <div class="max-w-7xl mx-auto px-6 relative z-10">

    <!-- TITLE -->
    <div class="text-center mb-28">
      <h2 class="text-5xl md:text-6xl font-semibold tracking-[0.2em] mb-6">
        OUR PROCESS
      </h2>
      <p class="text-gray-500 text-sm tracking-widest">
        FROM VISION TO MASTERPIECE
      </p>
    </div>

    <!-- TIMELINE -->
    <div class="relative">

      <!-- LINE -->
      <div class="hidden md:block absolute top-1/2 left-0 w-full h-[1px] bg-white/10"></div>

      <!-- ACTIVE LINE (ANIMATED) -->
      <div id="progressLine"
           class="hidden md:block absolute top-1/2 left-0 h-[2px] bg-white transition-all duration-1000"
           style="width:0%">
      </div>

      <!-- STEPS -->
      <div class="grid md:grid-cols-4 gap-16 text-center">

        <!-- STEP -->
        <div class="step group relative opacity-40">

          <div class="circle mx-auto w-20 h-20 rounded-full border border-white/20 flex items-center justify-center mb-6
                      bg-black/60 backdrop-blur-xl transition-all duration-500">
            <span class="text-lg tracking-widest">01</span>
          </div>

          <h3 class="text-xl mb-3 tracking-wide">Consultation</h3>
          <p class="text-gray-500 text-sm leading-relaxed">
            Deep discussion to understand your story & concept.
          </p>

        </div>

        <!-- STEP -->
        <div class="step group relative opacity-40">

          <div class="circle mx-auto w-20 h-20 rounded-full border border-white/20 flex items-center justify-center mb-6
                      bg-black/60 backdrop-blur-xl transition-all duration-500">
            <span class="text-lg tracking-widest">02</span>
          </div>

          <h3 class="text-xl mb-3 tracking-wide">Design</h3>
          <p class="text-gray-500 text-sm leading-relaxed">
            Custom artwork crafted with artistic precision.
          </p>

        </div>

        <!-- STEP -->
        <div class="step group relative opacity-40">

          <div class="circle mx-auto w-20 h-20 rounded-full border border-white/20 flex items-center justify-center mb-6
                      bg-black/60 backdrop-blur-xl transition-all duration-500">
            <span class="text-lg tracking-widest">03</span>
          </div>

          <h3 class="text-xl mb-3 tracking-wide">Session</h3>
          <p class="text-gray-500 text-sm leading-relaxed">
            Executed with professional technique & hygiene.
          </p>

        </div>

        <!-- STEP -->
        <div class="step group relative opacity-40">

          <div class="circle mx-auto w-20 h-20 rounded-full border border-white/20 flex items-center justify-center mb-6
                      bg-black/60 backdrop-blur-xl transition-all duration-500">
            <span class="text-lg tracking-widest">04</span>
          </div>

          <h3 class="text-xl mb-3 tracking-wide">Aftercare</h3>
          <p class="text-gray-500 text-sm leading-relaxed">
            Healing guidance to maintain perfection.
          </p>

        </div>

      </div>

    </div>

  </div>

</section>

<!-- ================= STYLE ================= -->
<style>

/* ACTIVE STEP */
.step.active {
  opacity: 1;
}

.step.active .circle {
  border-color: white;
  box-shadow: 0 0 25px rgba(255,255,255,0.2);
  transform: scale(1.1);
}

/* HOVER EFFECT */
.step:hover {
  opacity: 1;
}

.step:hover .circle {
  border-color: white;
  transform: scale(1.1);
}

</style>

<!-- ================= SCRIPT ================= -->
<script>

const steps = document.querySelectorAll(".step");
const line = document.getElementById("progressLine");

window.addEventListener("scroll", () => {

  const section = document.querySelector("section");
  const rect = section.getBoundingClientRect();
  const windowHeight = window.innerHeight;

  if(rect.top < windowHeight && rect.bottom > 0){

    let progress = Math.min(1, (windowHeight - rect.top) / (windowHeight + rect.height));

    line.style.width = (progress * 100) + "%";

    steps.forEach((step, i) => {
      if(progress > i * 0.25){
        step.classList.add("active");
      }
    });

  }

});

</script>

<style>

/* IMAGE */
.img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 1s ease, filter 1s ease;
}

/* OVERLAY */
.overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
}

/* TEXT */
.content {
  position: absolute;
  bottom: 80px;
  left: 60px;
}

.content h2 {
  font-size: 60px;
  font-weight: 600;
}

.content p {
  margin-top: 10px;
  color: #ccc;
}

/* HOVER */
.group:hover .img {
  transform: scale(1.08);
  filter: brightness(0.7);
}

/* MODAL */
#modal {
  backdrop-filter: blur(10px);
}

/* ANIMATION */
#modalImg {
  transition: all 0.4s ease;
}

</style>
</head>

<body class="bg-black text-white">

<!-- ================= GALLERY ================= -->
<section id="gallery" class="bg-black text-white">

<!-- ITEM -->
<div class="relative h-screen group cursor-pointer" onclick="openModal(this)">
  <img src="{{ asset('gallery/blackwork1.jpg') }}" class="img">
  <div class="overlay"></div>
  <div class="content">
    <h2>Blackwork Art</h2>
    <p>Bold, powerful, timeless ink.</p>
  </div>
</div>

<div class="relative h-screen group cursor-pointer" onclick="openModal(this)">
  <img src="{{ asset('gallery/realism.webp') }}" class="img">
  <div class="overlay"></div>
  <div class="content">
    <h2>Realism Tattoo</h2>
    <p>Hyper-realistic skin art.</p>
  </div>
</div>

<div class="relative h-screen group cursor-pointer" onclick="openModal(this)">
  <img src="{{ asset('gallery/fineline.jpg') }}" class="img">
  <div class="overlay"></div>
  <div class="content">
    <h2>Fine Line</h2>
    <p>Minimal, elegant precision.</p>
  </div>
</div>

<div class="relative h-screen group cursor-pointer" onclick="openModal(this)">
  <img src="{{ asset('gallery/japanese.jpg') }}" class="img">
  <div class="overlay"></div>
  <div class="content">
    <h2>Japanese Tattoo</h2>
    <p>Traditional symbolism & depth.</p>
  </div>
</div>

<div class="relative h-screen group cursor-pointer" onclick="openModal(this)">
  <img src="{{ asset('gallery/potrait.webp') }}" class="img">
  <div class="overlay"></div>
  <div class="content">
    <h2>Portrait Tattoo</h2>
    <p>Realistic human expression.</p>
  </div>
</div>

</section>

<!-- ================= MODAL ================= -->
<div id="modal" class="fixed inset-0 hidden items-center justify-center bg-black/95 z-50 cursor-pointer">

  <img id="modalImg"
       class="max-w-[90%] max-h-[90%] rounded-xl shadow-2xl scale-95 opacity-0">

</div>

<!-- ================= SCRIPT ================= -->
<script>

const modal = document.getElementById("modal");
const modalImg = document.getElementById("modalImg");

// OPEN MODAL
function openModal(el) {
  const img = el.querySelector("img").src;

  modal.classList.remove("hidden");
  modal.classList.add("flex");

  modalImg.src = img;

  setTimeout(() => {
    modalImg.classList.remove("scale-95", "opacity-0");
    modalImg.classList.add("scale-100", "opacity-100");
  }, 50);
}

// CLOSE MODAL (klik dimana aja)
modal.addEventListener("click", () => {
  modalImg.classList.remove("scale-100", "opacity-100");
  modalImg.classList.add("scale-95", "opacity-0");

  setTimeout(() => {
    modal.classList.add("hidden");
    modal.classList.remove("flex");
  }, 300);
});

</script>


<!-- ================= ARTIST LUXURY FINAL ================= -->
<section id="artist" class="py-40 bg-black text-white text-center">

<h2 class="text-5xl font-semibold mb-6 tracking-wide">Master Artists</h2>
<p class="text-gray-400 max-w-2xl mx-auto mb-16">
Explore our internationally experienced tattoo artists. Each one brings a unique identity and mastery.
</p>

<div class="relative">

  <!-- SCROLL -->
  <div id="artistSlider"
       class="flex gap-8 px-10 overflow-x-auto scroll-smooth scrollbar-hide cursor-grab active:cursor-grabbing">
  </div>

</div>

</section>

<!-- ================= MODAL ================= -->
<div id="artistModal" class="fixed inset-0 hidden items-center justify-center bg-black/90 z-50">

  <!-- BACKDROP -->
  <div class="absolute inset-0" onclick="closeArtist()"></div>

  <!-- CONTENT -->
  <div class="bg-neutral-900 p-10 rounded-2xl max-w-3xl w-full text-left relative animate-fade z-10">

    <span onclick="closeArtist()" class="absolute top-4 right-6 text-2xl cursor-pointer hover:scale-110 transition">&times;</span>

    <img id="artistImg" class="w-full h-96 object-cover rounded-xl mb-6">

    <h3 id="artistName" class="text-3xl mb-2"></h3>
    <p id="artistRole" class="text-gray-400 mb-2"></p>

    <div class="flex gap-6 text-sm text-gray-400 mb-4">
      <span id="artistExp"></span>
      <span id="artistLoc"></span>
      <span id="artistIg"></span>
    </div>

    <p id="artistBio" class="text-gray-300 leading-relaxed"></p>

  </div>

</div>

<!-- ================= STYLE ================= -->
<style>

/* hide scrollbar */
.scrollbar-hide::-webkit-scrollbar {
  display: none;
}

/* card */
.artist-card {
  min-width: 260px;
  flex-shrink: 0;
  cursor: pointer;
  transition: 0.4s;
}

/* image */
.artist-img {
  width: 100%;
  height: 360px;
  object-fit: cover;
  border-radius: 16px;
  filter: grayscale(100%);
  transition: all 0.7s ease;
}

/* hover */
.artist-card:hover .artist-img {
  filter: grayscale(0%);
  transform: scale(1.08);
}

/* overlay */
.artist-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(to top, black, transparent);
  opacity: 0;
  transition: 0.5s;
}

.artist-card:hover .artist-overlay {
  opacity: 1;
}

/* modal anim */
@keyframes fade {
  from {opacity:0; transform:scale(0.9);}
  to {opacity:1; transform:scale(1);}
}

.animate-fade {
  animation: fade 0.4s ease;
}

</style>

<!-- ================= SCRIPT ================= -->
<script>

const artists = [
  {name:"Alex Ink", role:"Blackwork", img:"https://images.unsplash.com/photo-1527980965255-d3b416303d12", ig:"@alexink", exp:"10+ Years", loc:"Bali", bio:"Bold blackwork identity tattoos."},
  {name:"Rina Black", role:"Fine Line", img:"https://images.unsplash.com/photo-1494790108377-be9c29b29330", ig:"@rinablack", exp:"7+ Years", loc:"Jakarta", bio:"Minimalist emotional tattoos."},
  {name:"Ken Master", role:"Realism", img:"https://images.unsplash.com/photo-1500648767791-00dcc994a43e", ig:"@kenmaster", exp:"12+ Years", loc:"Singapore", bio:"Hyper realistic tattoos."},
  {name:"Maya Ink", role:"Color", img:"https://images.unsplash.com/photo-1544005313-94ddf0286df2", ig:"@mayaink", exp:"8+ Years", loc:"Bangkok", bio:"Vibrant color expression."},
  {name:"Dion Shadow", role:"Dark Art", img:"https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d", ig:"@dionshadow", exp:"9+ Years", loc:"Berlin", bio:"Dark cinematic tattoos."},
  {name:"Luca Noir", role:"Minimalist", img:"https://images.unsplash.com/photo-1535713875002-d1d0cf377fde", ig:"@lucanoir", exp:"6+ Years", loc:"Paris", bio:"Clean modern tattoos."},
  {name:"Hiro Tanaka", role:"Japanese", img:"https://images.unsplash.com/photo-1517841905240-472988babdf9", ig:"@hirotattoo", exp:"15+ Years", loc:"Tokyo", bio:"Traditional Japanese style."},
  {name:"Sofia Luxe", role:"Fine Art", img:"https://images.unsplash.com/photo-1524504388940-b1c1722653e1", ig:"@sofialuxe", exp:"11+ Years", loc:"Milan", bio:"Luxury art tattoos."}
];

const slider = document.getElementById("artistSlider");

// render
artists.forEach(a => {
  slider.innerHTML += `
    <div class="artist-card" onclick='openArtist(${JSON.stringify(a)})'>
      <div class="relative overflow-hidden rounded-2xl">
        <img src="${a.img}" class="artist-img">
        <div class="artist-overlay"></div>
      </div>
      <h3 class="mt-5 text-xl">${a.name}</h3>
      <p class="text-gray-400 text-sm">${a.role}</p>
    </div>
  `;
});

// open modal
function openArtist(a) {
  document.getElementById("artistImg").src = a.img;
  document.getElementById("artistName").innerText = a.name;
  document.getElementById("artistRole").innerText = a.role;
  document.getElementById("artistExp").innerText = a.exp;
  document.getElementById("artistLoc").innerText = a.loc;
  document.getElementById("artistIg").innerText = a.ig;
  document.getElementById("artistBio").innerText = a.bio;

  const modal = document.getElementById("artistModal");
  modal.classList.remove("hidden");
  modal.classList.add("flex");
}

// close modal
function closeArtist() {
  const modal = document.getElementById("artistModal");
  modal.classList.add("hidden");
  modal.classList.remove("flex");
}

// ESC close
document.addEventListener("keydown", function(e){
  if(e.key === "Escape"){
    closeArtist();
  }
});

// DRAG SCROLL
let isDown = false;
let startX;
let scrollLeft;

slider.addEventListener("mousedown", (e) => {
  isDown = true;
  startX = e.pageX - slider.offsetLeft;
  scrollLeft = slider.scrollLeft;
});

slider.addEventListener("mouseleave", () => isDown = false);
slider.addEventListener("mouseup", () => isDown = false);

slider.addEventListener("mousemove", (e) => {
  if (!isDown) return;
  e.preventDefault();
  const x = e.pageX - slider.offsetLeft;
  const walk = (x - startX) * 2;
  slider.scrollLeft = scrollLeft - walk;
});

</script>

<!-- ================= GOD STUDIO CINEMATIC FINAL ================= -->
<section class="py-32 bg-black text-white text-center relative overflow-hidden">

  <!-- LIGHT -->
  <div class="absolute inset-0">
    <div class="absolute top-[-200px] left-1/2 -translate-x-1/2 w-[800px] h-[800px] bg-white/10 blur-[220px] rounded-full animate-pulse"></div>
  </div>

  <!-- TITLE -->
  <h2 class="text-5xl font-semibold tracking-wide mb-4">
    The INKVORA Studio Experience
  </h2>

  <p class="text-gray-400 max-w-3xl mx-auto mb-14">
    A cinematic space where art, silence, and precision merge into a luxury tattoo experience.
  </p>

  <!-- SLIDER -->
  <div id="slider" class="flex gap-8 px-10 overflow-x-auto scroll-smooth snap-x snap-mandatory">

    <div class="studio-card" onclick="openStudio(this)">
      <img src="{{ asset('picture/gambar1.webp') }}">
      <div class="label">Private Work Station</div>
    </div>

    <div class="studio-card" onclick="openStudio(this)">
      <img src="{{ asset('picture/gambar2.jpg') }}">
      <div class="label">Sterile Room Setup</div>
    </div>

    <div class="studio-card" onclick="openStudio(this)">
      <img src="{{ asset('picture/gambar3.webp') }}">
      <div class="label">Artist Zone</div>
    </div>

    <div class="studio-card" onclick="openStudio(this)">
      <img src="{{ asset('picture/gambar4.avif') }}">
      <div class="label">Client Lounge</div>
    </div>

    <div class="studio-card" onclick="openStudio(this)">
      <img src="{{ asset('picture/gambar5.webp') }}">
      <div class="label">Luxury Interior</div>
    </div>

  </div>
</section>

<!-- ================= MODAL ================= -->
<div id="studioModal" class="fixed inset-0 hidden items-center justify-center bg-black/95 z-50">
  <span onclick="closeStudio()" class="absolute top-6 right-8 text-white text-5xl cursor-pointer">&times;</span>
  <img id="studioImg" class="max-w-[90%] max-h-[90%] rounded-2xl shadow-2xl">
</div>

<!-- ================= STYLE ================= -->
<style>

#slider{
  cursor: grab;
}
#slider:active{
  cursor: grabbing;
}

/* CARD */
.studio-card{
  min-width: 340px;
  height: 460px;
  border-radius: 22px;
  overflow: hidden;
  flex-shrink: 0;
  position: relative;
  cursor: pointer;
  border: 1px solid rgba(255,255,255,0.08);
  transition: 0.6s ease;
  scroll-snap-align: center;
}

.studio-card img{
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: 1s ease;
}

/* HOVER */
.studio-card:hover{
  transform: scale(1.03) translateY(-8px);
  box-shadow: 0 30px 80px rgba(255,255,255,0.08);
}

.studio-card:hover img{
  transform: scale(1.15);
  filter: brightness(0.7);
}

/* LABEL */
.label{
  position:absolute;
  bottom:20px;
  left:20px;
  background:rgba(0,0,0,0.4);
  backdrop-filter:blur(10px);
  padding:8px 14px;
  border-radius:999px;
  font-size:12px;
  letter-spacing:2px;
  text-transform:uppercase;
  color:#fff;
  border:1px solid rgba(255,255,255,0.1);
}

/* SCROLL BAR */
::-webkit-scrollbar{
  height:6px;
}
::-webkit-scrollbar-thumb{
  background:#222;
  border-radius:10px;
}

</style>

<!-- ================= SCRIPT ================= -->
<script>

const slider = document.getElementById("slider");

let isDown = false;
let startX;
let scrollLeft;
let auto = true;
let scrollAmount = 0;
let timeout;

// ===== DRAG =====
slider.addEventListener("mousedown", (e) => {
  isDown = true;
  startX = e.pageX - slider.offsetLeft;
  scrollLeft = slider.scrollLeft;
  auto = false;
});

slider.addEventListener("mouseleave", () => isDown = false);
slider.addEventListener("mouseup", () => isDown = false);

slider.addEventListener("mousemove", (e) => {
  if (!isDown) return;
  e.preventDefault();
  const x = e.pageX - slider.offsetLeft;
  const walk = (x - startX) * 2;
  slider.scrollLeft = scrollLeft - walk;
});

// ===== TOUCH =====
slider.addEventListener("touchstart", () => auto = false);

// ===== AUTO SCROLL =====
function autoScroll(){
  if(!auto) return;

  scrollAmount += 0.3;
  slider.scrollLeft = scrollAmount;

  if(scrollAmount >= slider.scrollWidth - slider.clientWidth){
    scrollAmount = 0;
  }

  requestAnimationFrame(autoScroll);
}
autoScroll();

// ===== RESUME AUTO =====
slider.addEventListener("scroll", () => {
  clearTimeout(timeout);
  auto = false;

  timeout = setTimeout(() => {
    auto = true;
    scrollAmount = slider.scrollLeft;
    autoScroll();
  }, 3000);
});

// ===== MODAL =====
function openStudio(el){
  document.getElementById("studioImg").src = el.querySelector("img").src;
  document.getElementById("studioModal").classList.remove("hidden");
  document.getElementById("studioModal").classList.add("flex");
}

function closeStudio(){
  document.getElementById("studioModal").classList.add("hidden");
}

</script>


<!-- ================= STYLE ================= -->
<style>

.studio-card {
  min-width: 320px;
  height: 420px;
  border-radius: 20px;
  overflow: hidden;
  flex-shrink: 0;
  position: relative;
}

.studio-card img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: 0.7s ease;
}

/* HOVER EFFECT */
.studio-card:hover img {
  transform: scale(1.1);
}

/* SCROLL BAR (biar clean) */
::-webkit-scrollbar {
  height: 6px;
}

::-webkit-scrollbar-thumb {
  background: #333;
  border-radius: 10px;
}

</style>

<!-- ================= FAMILY CARE MEMBERSHIP ================= -->
<section class="py-32 bg-black text-white text-center">

  <h2 class="text-5xl font-semibold mb-6">
    Family Care Membership
  </h2>

  <p class="text-gray-400 max-w-2xl mx-auto mb-16">
    Choose your experience — personal, couple, or family.
  </p>

  <div class="scroll-wrap">

    <!-- BASIC -->
    <div class="pack-card">
      <h3>Basic</h3>
      <p class="price">Rp 1.500.000</p>
      <ul class="features">
        <li>1x Small Tattoo (≤5cm)</li>
        <li>Free Consultation</li>
        <li>Standard Aftercare Kit</li>
      </ul>
      <button onclick="choosePackage('Basic','Rp 1.500.000','Small Tattoo + Aftercare')" class="pack-btn">Choose Plan</button>
    </div>

    <!-- DUO -->
    <div class="pack-card">
      <h3>Duo Care</h3>
      <p class="price">Rp 2.800.000</p>
      <ul class="features">
        <li>2 People Tattoo Session</li>
        <li>Matching Design Concept</li>
        <li>Free Touch-Up (1x)</li>
      </ul>
      <button onclick="choosePackage('Duo Care','Rp 2.800.000','2 People Matching Tattoo')" class="pack-btn">Choose Plan</button>
    </div>

    <!-- PREMIUM -->
    <div class="pack-card highlight">
      <span class="badge">Popular</span>
      <h3>Premium</h3>
      <p class="price">Rp 4.500.000</p>
      <ul class="features">
        <li>2x Medium Tattoo</li>
        <li>Priority Booking</li>
        <li>Free Custom Design</li>
      </ul>
      <button onclick="choosePackage('Premium','Rp 4.500.000','2x Medium Tattoo + Priority')" class="pack-btn">Choose Plan</button>
    </div>

    <!-- FAMILY -->
    <div class="pack-card highlight">
      <span class="badge">Best</span>
      <h3>Family Care</h3>
      <p class="price">Rp 6.500.000</p>
      <ul class="features">
        <li>Up to 4 People</li>
        <li>Medium Tattoo Session</li>
        <li>Premium Aftercare Kit</li>
      </ul>
      <button onclick="choosePackage('Family Care','Rp 6.500.000','Family Package')" class="pack-btn">Choose Plan</button>
    </div>

    <!-- ELITE -->
    <div class="pack-card">
      <h3>Elite</h3>
      <p class="price">Rp 10.000.000</p>
      <ul class="features">
        <li>Unlimited Session (1 Month)</li>
        <li>VIP Room Access</li>
        <li>Top Artist Only</li>
      </ul>
      <button onclick="choosePackage('Elite','Rp 10.000.000','Unlimited Session VIP')" class="pack-btn">Choose Plan</button>
    </div>

    <!-- LEGACY -->
    <div class="pack-card">
      <h3>Legacy Care</h3>
      <p class="price">Rp 12.000.000</p>
      <ul class="features">
        <li>Family Unlimited Package</li>
        <li>Exclusive Design Concept</li>
        <li>Private Consultation Room</li>
      </ul>
      <button onclick="choosePackage('Legacy Care','Rp 12.000.000','VIP Family Package')" class="pack-btn">Choose Plan</button>
    </div>

    <!-- VIP -->
    <div class="pack-card">
      <h3>VIP Platinum</h3>
      <p class="price">Rp 20.000.000</p>
      <ul class="features">
        <li>All Access Unlimited</li>
        <li>Personal Tattoo Artist</li>
        <li>Top Priority Booking</li>
      </ul>
      <button onclick="choosePackage('VIP Platinum','Rp 20.000.000','All Access VIP')" class="pack-btn">Choose Plan</button>
    </div>

  </div>

</section>

<!-- ================= STYLE ================= -->
<style>

/* SCROLL */
.scroll-wrap{
  display:flex;
  gap:30px;
  overflow-x:auto;
  padding:30px;
  scroll-snap-type:x mandatory;
}
.scroll-wrap::-webkit-scrollbar{ display:none; }

/* CARD (LEBIH BESAR + BORDER PUTIH) */
.pack-card{
  min-width:340px;
  scroll-snap-align:center;

  position:relative;
  padding:50px 35px;
  border-radius:28px;

  background:rgba(255,255,255,0.02);
  border:1px solid rgba(255,255,255,0.4);

  backdrop-filter:blur(16px);
  transition:0.4s;
}

/* HOVER */
.pack-card:hover{
  transform:translateY(-14px) scale(1.05);
  box-shadow:0 50px 120px rgba(255,255,255,0.15);
}

/* HIGHLIGHT */
.highlight{
  border:2px solid white;
  transform:scale(1.06);
}

/* TEXT */
.price{
  font-size:36px;
  margin:20px 0;
  font-weight:600;
}

.features{
  text-align:left;
  margin-bottom:25px;
  color:#aaa;
}

.features li{
  margin-bottom:10px;
}

/* BUTTON */
.pack-btn{
  width:100%;
  padding:14px;
  border-radius:14px;
  background:white;
  color:black;
  cursor:pointer;
  transition:0.3s;
}

.pack-btn:hover{
  background:black;
  color:white;
  border:1px solid white;
}

/* BADGE */
.badge{
  position:absolute;
  top:-14px;
  right:20px;
  background:white;
  color:black;
  font-size:12px;
  padding:5px 12px;
  border-radius:999px;
}

</style>

<!-- ================= SCRIPT ================= -->
<script>
function choosePackage(name, price, details){

  const message = 
`Hi LOLOT INK 👋
I want this membership:

Package: ${name}
Price: ${price}
Details: ${details}

Please assist 🙏`;

  window.open("https://wa.me/6281353985167?text=" + encodeURIComponent(message), "_blank");
}
</script>


<!-- ================= EXPERIENCE VIDEO ================= -->
<section class="py-32 bg-black text-white">

  <div class="text-center mb-16">
    <h2 class="text-5xl font-semibold mb-4">
      EXPERIENCE OUR ART
    </h2>
    <p class="text-gray-400">
      Real tattoo sessions captured in motion
    </p>
  </div>

  <div class="scroll-x">

    <!-- CARD -->
    <div class="exp-card" onclick="openVideo(this)" data-video="/videos/tattoo1.mp4">
      <video muted loop>
        <source src="/videos/tattoo1.mp4">
      </video>
    </div>

    <div class="exp-card" onclick="openVideo(this)" data-video="/videos/tattoo2.mp4">
      <video muted loop>
        <source src="/videos/tattoo2.mp4">
      </video>
    </div>

    <div class="exp-card" onclick="openVideo(this)" data-video="/videos/tattoo3.mp4">
      <video muted loop>
        <source src="/videos/tattoo3.mp4">
      </video>
    </div>

    <div class="exp-card" onclick="openVideo(this)" data-video="/videos/tattoo4.mp4">
      <video muted loop>
        <source src="/videos/tattoo4.mp4">
      </video>
    </div>

    <div class="exp-card" onclick="openVideo(this)" data-video="/videos/tattoo5.mp4">
      <video muted loop>
        <source src="/videos/tattoo5.mp4">
      </video>
    </div>

  </div>

</section>

<!-- ================= MODAL ================= -->
<div id="videoModal" class="fixed inset-0 hidden items-center justify-center bg-black/95 z-50">

  <!-- BACKDROP CLICK -->
  <div class="absolute inset-0" onclick="closeVideo()"></div>

  <!-- CONTENT -->
  <div class="relative w-full max-w-5xl px-6 z-10">

    <!-- CLOSE BTN -->
    <span onclick="closeVideo()" class="absolute -top-12 right-2 text-4xl cursor-pointer hover:scale-110 transition">
      &times;
    </span>

    <!-- VIDEO -->
    <video id="mainVideo" controls autoplay class="w-full rounded-xl shadow-2xl"></video>

  </div>

</div>

<!-- ================= STYLE ================= -->
<style>

.scroll-x{
  display:flex;
  gap:25px;
  overflow-x:auto;
  padding:20px 40px;
}
.scroll-x::-webkit-scrollbar{ display:none; }

.exp-card{
  min-width:320px;
  height:420px;
  border-radius:24px;
  overflow:hidden;
  cursor:pointer;
  border:1px solid rgba(255,255,255,0.2);
  transition:0.4s;
}

.exp-card video{
  width:100%;
  height:100%;
  object-fit:cover;
}

/* HOVER */
.exp-card:hover{
  transform:scale(1.06);
  box-shadow:0 30px 100px rgba(255,255,255,0.2);
}

</style>

<!-- ================= SCRIPT ================= -->
<script>

// HOVER PLAY
document.querySelectorAll(".exp-card video").forEach(video=>{
  video.parentElement.addEventListener("mouseenter", ()=> video.play());
  video.parentElement.addEventListener("mouseleave", ()=> video.pause());
});

// OPEN
function openVideo(el){
  const src = el.getAttribute("data-video");

  const modal = document.getElementById("videoModal");
  const video = document.getElementById("mainVideo");

  video.src = src;
  video.play();

  modal.classList.remove("hidden");
  modal.classList.add("flex");
}

// CLOSE
function closeVideo(){
  const modal = document.getElementById("videoModal");
  const video = document.getElementById("mainVideo");

  modal.classList.add("hidden");
  modal.classList.remove("flex");

  video.pause();
  video.src = "";
}

// ESC KEY
document.addEventListener("keydown", function(e){
  if(e.key === "Escape"){
    closeVideo();
  }
});

</script>

<!-- ================= AFTERCARE ULTRA LUXURY CLEAN ================= -->
<section class="relative py-32 bg-black text-white overflow-hidden">

  <!-- BACKGROUND GLOW -->
  <div class="absolute inset-0 pointer-events-none">
    <div class="absolute top-[-200px] left-1/2 -translate-x-1/2 w-[700px] h-[700px] bg-white/10 blur-[200px] rounded-full"></div>
  </div>

  <div class="relative max-w-6xl mx-auto px-6 text-center">

    <!-- TITLE -->
    <h2 class="text-5xl md:text-6xl font-semibold tracking-wide mb-6">
      Tattoo Aftercare
    </h2>

    <p class="text-gray-400 max-w-2xl mx-auto mb-16">
      Your tattoo is a lifetime investment. Treat it with precision and care to preserve its beauty forever.
    </p>

    <!-- STEPS -->
    <div class="grid md:grid-cols-4 gap-8">

      <!-- ITEM -->
      <div class="aftercare-card">
        <div class="number">01</div>
        <h3>Clean Daily</h3>
        <p>Gently wash with mild soap and lukewarm water to remove bacteria and excess ink.</p>
      </div>

      <div class="aftercare-card">
        <div class="number">02</div>
        <h3>Avoid Sun</h3>
        <p>Keep your tattoo away from direct sunlight to prevent fading and skin damage.</p>
      </div>

      <div class="aftercare-card">
        <div class="number">03</div>
        <h3>Moisturize</h3>
        <p>Apply a thin layer of fragrance-free moisturizer to keep skin hydrated.</p>
      </div>

      <div class="aftercare-card">
        <div class="number">04</div>
        <h3>No Picking</h3>
        <p>Let scabs fall naturally to avoid scars and preserve tattoo detail.</p>
      </div>

    </div>

  </div>
</section>

<!-- ================= STYLE ================= -->
<style>

.aftercare-card{
  padding:30px 20px;
  border-radius:20px;
  border:1px solid rgba(255,255,255,0.08);
  background:rgba(255,255,255,0.03);
  backdrop-filter:blur(12px);
  transition:0.4s ease;
  position:relative;
  overflow:hidden;
}

.aftercare-card:hover{
  transform:translateY(-8px);
  box-shadow:0 20px 60px rgba(255,255,255,0.08);
}

/* NUMBER */
.aftercare-card .number{
  font-size:40px;
  color:rgba(255,255,255,0.1);
  margin-bottom:10px;
  font-weight:600;
}

/* TITLE */
.aftercare-card h3{
  font-size:20px;
  margin-bottom:8px;
}

/* TEXT */
.aftercare-card p{
  font-size:14px;
  color:#aaa;
  line-height:1.6;
}

/* LIGHT SWEEP EFFECT */
.aftercare-card::before{
  content:"";
  position:absolute;
  top:0;
  left:-100%;
  width:100%;
  height:100%;
  background:linear-gradient(120deg, transparent, rgba(255,255,255,0.15), transparent);
  transition:0.6s;
}

.aftercare-card:hover::before{
  left:100%;
}

</style>

<!-- ================= EXPERIENCE PRO ================= -->
<section class="py-32 bg-black text-white text-center">

  <h2 class="text-5xl font-semibold mb-6">
    CLIENT STORIES
  </h2>

  <p class="text-gray-400 mb-16">
    Real tattoo experiences in motion
  </p>

  <!-- SCROLL -->
  <div class="scroll-x" id="reelScroll">

    <!-- CARD -->
    <div class="exp-card" data-video="/videos/reel1.mp4">
      <video muted loop></video>
      <div class="overlay"></div>
      <div class="label">Story 01</div>
      <div class="progress"></div>
    </div>

    <div class="exp-card" data-video="/videos/reel2.mp4">
      <video muted loop></video>
      <div class="overlay"></div>
      <div class="label">Story 02</div>
      <div class="progress"></div>
    </div>

    <div class="exp-card" data-video="/videos/reel3.mp4">
      <video muted loop></video>
      <div class="overlay"></div>
      <div class="label">Story 03</div>
      <div class="progress"></div>
    </div>

    <div class="exp-card" data-video="/videos/reel4.mp4">
      <video muted loop></video>
      <div class="overlay"></div>
      <div class="label">Story 04</div>
      <div class="progress"></div>
    </div>

  </div>

</section>


<!-- ================= MODAL ================= -->
<div id="videoModal" class="fixed inset-0 hidden items-center justify-center bg-black/90 backdrop-blur-xl z-50">

  <div class="relative w-full max-w-5xl px-6">

    <span onclick="closeVideo()" 
      class="absolute -top-12 right-2 text-4xl cursor-pointer text-white">&times;</span>

    <button onclick="toggleSound()" 
      class="absolute top-4 left-4 z-50 px-4 py-1 bg-white/20 rounded-full text-sm">
      🔇 Sound
    </button>

    <video id="mainVideo" controls autoplay class="w-full rounded-xl bg-black"></video>

  </div>

</div>


<!-- ================= STYLE ================= -->
<style>

/* SCROLL */
.scroll-x{
  display:flex;
  gap:25px;
  overflow-x:auto;
  padding:20px 40px;
  scroll-snap-type:x mandatory;
}
.scroll-x::-webkit-scrollbar{ display:none; }

/* CARD */
.exp-card{
  min-width:320px;
  height:420px;
  border-radius:24px;
  overflow:hidden;
  position:relative;
  cursor:pointer;
  background:#111;
  border:1px solid rgba(255,255,255,0.1);
  transition:0.5s;
  scroll-snap-align:start;
}

.exp-card video{
  width:100%;
  height:100%;
  object-fit:cover;
}

/* HOVER CINEMATIC */
.exp-card:hover{
  transform:scale(1.07);
  box-shadow:0 40px 120px rgba(255,255,255,0.2);
}

.exp-card:hover video{
  filter:brightness(0.6);
}

/* OVERLAY */
.overlay{
  position:absolute;
  inset:0;
  background:linear-gradient(to top, black, transparent);
}

/* TEXT */
.label{
  position:absolute;
  bottom:20px;
  left:20px;
  font-size:14px;
  letter-spacing:2px;
}

/* PROGRESS BAR */
.progress{
  position:absolute;
  bottom:0;
  left:0;
  height:3px;
  width:0%;
  background:white;
}

/* MODAL */
#videoModal{
  transition:0.4s;
}

</style>


<!-- ================= SCRIPT ================= -->
<script>

let mainVideo = document.getElementById("mainVideo");
let soundOn = false;

/* LOAD VIDEO SOURCE */
document.querySelectorAll(".exp-card").forEach(card=>{
  const vid = card.querySelector("video");
  vid.src = card.dataset.video;

  /* CLICK OPEN */
  card.addEventListener("click", ()=>{
    openVideo(card.dataset.video);
  });

  /* PROGRESS */
  vid.addEventListener("timeupdate", ()=>{
    const progress = card.querySelector(".progress");
    if(vid.duration){
      progress.style.width = (vid.currentTime / vid.duration) * 100 + "%";
    }
  });
});


/* AUTOPLAY WHEN VISIBLE */
const observer = new IntersectionObserver(entries=>{
  entries.forEach(entry=>{
    const vid = entry.target.querySelector("video");

    if(entry.isIntersecting){
      vid.play().catch(()=>{});
    } else {
      vid.pause();
    }
  });
},{ threshold:0.6 });

document.querySelectorAll(".exp-card").forEach(card=>{
  observer.observe(card);
});


/* OPEN */
function openVideo(src){
  const modal = document.getElementById("videoModal");

  mainVideo.src = src;
  mainVideo.muted = !soundOn;

  modal.classList.remove("hidden");
  modal.classList.add("flex");
}

/* CLOSE */
function closeVideo(){
  const modal = document.getElementById("videoModal");

  modal.classList.add("hidden");
  mainVideo.pause();
  mainVideo.src = "";
}

/* SOUND */
function toggleSound(){
  soundOn = !soundOn;
  mainVideo.muted = !soundOn;
}

/* CLICK OUTSIDE */
document.getElementById("videoModal").addEventListener("click", function(e){
  if(e.target.id === "videoModal"){
    closeVideo();
  }
});

/* ESC */
document.addEventListener("keydown", function(e){
  if(e.key === "Escape"){
    closeVideo();
  }
});

</script>

<!-- ================= FAQ SECTION ================= -->
<section class="py-32 bg-black text-white">

  <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-start">

    <!-- ================= LEFT SIDE ================= -->
    <div class="flex flex-col justify-center">

      <h2 class="text-5xl font-semibold leading-tight mb-6">
        LOLOT INK<br>FAQ
      </h2>

      <p class="text-gray-400 text-lg mb-10 leading-relaxed">
        Everything you need to know before getting your tattoo.
        We believe in clarity, comfort, and a luxury experience from start to finish.
      </p>

      <!-- WHATSAPP BUTTON -->
      <a href="https://wa.me/0000000000"
         class="inline-flex items-center justify-center px-8 py-4 rounded-full bg-white text-black font-medium text-lg hover:bg-gray-200 transition w-full md:w-fit">
        Ask Us on WhatsApp
      </a>

    </div>
    

    <!-- ================= RIGHT SIDE (FAQ) ================= -->
    <div class="space-y-2">

      <!-- ITEM -->
      <div class="faq-item">
        <button class="faq-question">
          Do tattoos hurt?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          Pain levels vary depending on placement, but most clients describe it as manageable. Our artists ensure comfort throughout the session.
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">
          How much does a tattoo cost?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          Pricing depends on size, detail, and artist. We always provide transparent quotes before starting.
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">
          Is the studio safe and hygienic?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          Yes. We follow strict international hygiene standards with single-use needles and medical-grade sterilization.
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">
          Can I book in advance?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          Absolutely. We recommend booking in advance to secure your preferred artist and schedule.
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">
          Do you accept walk-ins?
          <span class="icon">+</span>
        </button>
        <div class="faq-answer">
          Walk-ins are welcome depending on availability, but appointments are highly recommended.
        </div>
      </div>

    </div>

  </div>
</section>

<!-- ================= STYLE ================= -->
<style>

.faq-item {
  border-bottom: 1px solid rgba(255,255,255,0.1);
  padding: 18px 0;
}

.faq-question {
  width: 100%;
  text-align: left;
  font-size: 18px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  cursor: pointer;
  background: none;
  border: none;
  color: white;
  font-weight: 500;
}

.icon {
  font-size: 22px;
  transition: 0.3s;
  opacity: 0.7;
}

.faq-answer {
  max-height: 0;
  overflow: hidden;
  color: #aaa;
  transition: all 0.4s ease;
  margin-top: 10px;
  line-height: 1.6;
}

.faq-item.active .faq-answer {
  max-height: 200px;
}

.faq-item.active .icon {
  transform: rotate(45deg);
}

</style>

<!-- ================= SCRIPT ================= -->
<script>

document.querySelectorAll(".faq-question").forEach(btn => {
  btn.addEventListener("click", () => {
    const item = btn.parentElement;

    // close others
    document.querySelectorAll(".faq-item").forEach(i => {
      if (i !== item) i.classList.remove("active");
    });

    item.classList.toggle("active");
  });
});

</script>

<!-- ================= PRICING ================= -->
<section class="py-24 bg-black text-white text-center">

  <h2 class="text-5xl font-semibold mb-6">
    Investment
  </h2>

  <p class="text-gray-400 mb-16">
    Every piece is custom. Pricing depends on size, detail, and artist expertise.
  </p>

  <div class="grid md:grid-cols-4 gap-8 px-10 max-w-6xl mx-auto">

    <div class="p-8 border border-white/10 rounded-2xl bg-white/5 backdrop-blur">
      <h3 class="text-xl mb-2">Small Piece</h3>
      <p class="text-gray-400 text-sm mb-4">Minimal / Fine Line</p>
      <p class="text-3xl">$80+</p>
    </div>

    <div class="p-8 border border-white/10 rounded-2xl bg-white/5 backdrop-blur">
      <h3 class="text-xl mb-2">Medium Tattoo</h3>
      <p class="text-gray-400 text-sm mb-4">Detailed design</p>
      <p class="text-3xl">$200+</p>
    </div>

    <div class="p-8 border border-white/10 rounded-2xl bg-white/5 backdrop-blur">
      <h3 class="text-xl mb-2">Large Piece</h3>
      <p class="text-gray-400 text-sm mb-4">Half sleeve / complex</p>
      <p class="text-3xl">$600+</p>
    </div>

    <div class="p-8 border border-white/10 rounded-2xl bg-white/5 backdrop-blur">
      <h3 class="text-xl mb-2">Full Custom</h3>
      <p class="text-gray-400 text-sm mb-4">Full sleeve / body</p>
      <p class="text-3xl">Consultation</p>
    </div>

  </div>

</section>

<!-- ================= BOOKING GOD AI MODE ================= -->

<section class="relative py-40 bg-black text-white overflow-hidden">

  <!-- BACKGROUND GLOW -->
  <div class="absolute inset-0">
    <div class="absolute top-[-300px] left-1/2 -translate-x-1/2 w-[900px] h-[900px] bg-white/10 blur-[220px] rounded-full"></div>
  </div>

  <div class="relative max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-20 items-center">

    <!-- ================= LEFT (AI EXPERIENCE) ================= -->
    <div class="reveal">

      <h1 class="text-6xl md:text-7xl font-semibold leading-tight">
        AI Booking<br>
        <span class="text-white/60">Concierge</span>
      </h1>

      <p class="mt-6 text-gray-400 max-w-md">
        Our AI assistant will review your tattoo idea and prepare a personalized consultation before we contact you.
      </p>

      <!-- AI STATUS -->
      <div class="mt-10 p-5 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-xl">
        <p class="text-sm text-gray-400">AI Status</p>
        <p id="aiStatus" class="text-white mt-2">Waiting for your request...</p>
      </div>

      <p class="text-red-400 mt-4 text-sm">
⚠ Only 5–8 clients accepted per day
</p>

    </div>

    <!-- ================= RIGHT (FORM) ================= -->
    <div class="reveal">

      <div class="bg-white/5 border border-white/10 rounded-3xl p-10 backdrop-blur-2xl">

        <h2 class="text-3xl font-semibold mb-8">Private Booking</h2>

        <form id="aiBookingForm" class="space-y-5">

          <input type="text" id="name" placeholder="Full Name" class="input">

          <input type="text" id="wa" placeholder="WhatsApp Number" class="input">

          <textarea id="idea" rows="5" placeholder="Describe your tattoo idea..." class="input"></textarea>

          <button id="submitBtn" class="submit-btn">
            Send to AI Concierge
          </button>

        </form>

      </div>

    </div>

  </div>
</section>

<!-- ================= SUCCESS MODAL ================= -->
<div id="modal" class="modal">
  <div class="modal-box">
    <h2>AI Analysis Complete ✨</h2>
    <p>Your request has been prepared for our artist.</p>
  </div>
</div>

<style>
.input{
  width:100%;
  padding:14px;
  border-radius:14px;
  background:rgba(0,0,0,0.4);
  border:1px solid rgba(255,255,255,0.1);
  color:white;
  outline:none;
  transition:0.3s;
}

.input:focus{
  border-color:rgba(255,255,255,0.4);
  box-shadow:0 0 20px rgba(255,255,255,0.08);
}

.submit-btn{
  width:100%;
  padding:14px;
  border-radius:14px;
  background:white;
  color:black;
  font-weight:500;
  transition:0.3s;
}

.submit-btn:hover{
  transform:scale(1.03);
}

/* MODAL */
.modal{
  position:fixed;
  inset:0;
  display:none;
  align-items:center;
  justify-content:center;
  background:rgba(0,0,0,0.75);
  backdrop-filter:blur(10px);
  z-index:9999;
}

.modal-box{
  background:rgba(255,255,255,0.05);
  border:1px solid rgba(255,255,255,0.1);
  padding:40px;
  border-radius:20px;
  text-align:center;
  animation:pop 0.4s ease;
}

@keyframes pop{
  from{transform:scale(0.8);opacity:0;}
  to{transform:scale(1);opacity:1;}
}
</style>

<script>
const form = document.getElementById("aiBookingForm");
const modal = document.getElementById("modal");
const aiStatus = document.getElementById("aiStatus");
const submitBtn = document.getElementById("submitBtn");

form.addEventListener("submit", (e)=>{
  e.preventDefault();

  const name = document.getElementById("name").value;
  const wa = document.getElementById("wa").value;
  const idea = document.getElementById("idea").value;

  // AI fake processing stages
  aiStatus.innerText = "Analyzing tattoo concept...";
  submitBtn.innerText = "AI Processing...";

  setTimeout(()=>{
    aiStatus.innerText = "Matching with expert artist...";
  }, 1200);

  setTimeout(()=>{
    aiStatus.innerText = "Design preview generated...";
  }, 2500);

  setTimeout(()=>{
    aiStatus.innerText = "Ready for consultation ✔";

    modal.style.display = "flex";

    submitBtn.innerText = "Send to AI Concierge";

    form.reset();

    // AUTO WHATSAPP REDIRECT (optional)
    const message = `Hi INKVORA, I want a tattoo consultation.%0AName: ${name}%0AWhatsApp: ${wa}%0AIdea: ${idea}`;
    
    setTimeout(()=>{
      window.open(`https://wa.me/6281234567890?text=${message}`, "_blank");
    }, 2000);

    setTimeout(()=>{
      modal.style.display = "none";
    }, 3000);

  }, 3500);
});
</script>


<!-- ================= CONTACT FINAL BOSS ================= -->
<section id="contact" class="py-40 bg-black text-white relative overflow-hidden">

  <!-- AMBIENT LIGHT -->
  <div class="absolute inset-0 opacity-20">
    <div class="absolute w-[500px] h-[500px] bg-white/10 blur-[150px] top-1/3 left-1/3"></div>
  </div>

  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-20 items-center relative z-10">

    <!-- LEFT -->
    <div>

      <h2 class="text-5xl md:text-6xl font-semibold mb-6 tracking-[0.15em]">
        CONTACT
      </h2>

      <p class="text-gray-400 mb-14 text-lg leading-relaxed max-w-md">
        Private appointment-only tattoo studio crafted for those who value precision, silence, and timeless artistry.
      </p>

      <!-- INFO -->
      <div class="space-y-8 text-gray-300 text-lg">

        <div class="flex items-center gap-5 group">
          <div class="iconBox">
            <svg xmlns="http://www.w3.org/2000/svg" class="iconSvg" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M12 21c4.5-4.5 7-7.5 7-11a7 7 0 10-14 0c0 3.5 2.5 6.5 7 11z"/>
              <circle cx="12" cy="10" r="2.5"/>
            </svg>
          </div>
          <span>Bali, Indonesia</span>
        </div>

        <div class="flex items-center gap-5 group">
          <div class="iconBox">
            <svg xmlns="http://www.w3.org/2000/svg" class="iconSvg" fill="none" stroke="currentColor" stroke-width="1.5">
              <circle cx="12" cy="12" r="9"/>
              <path d="M12 7v5l3 2"/>
            </svg>
          </div>
          <span>10:00 - 22:00</span>
        </div>

        <div class="flex items-center gap-5 group">
          <div class="iconBox">
            <svg xmlns="http://www.w3.org/2000/svg" class="iconSvg" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M3 5a2 2 0 012-2h2.2l1 3-1.5 1.5a14 14 0 006 6l1.5-1.5 3 1V19a2 2 0 01-2 2h-1C9 21 3 15 3 7V5z"/>
            </svg>
          </div>
          <span>+62 812 3456 7890</span>
        </div>

      </div>

      <!-- BUTTON -->
      <a href="https://wa.me/6281353985167"
         class="cta-btn mt-16 inline-block px-12 py-5 rounded-full text-black bg-white tracking-widest text-sm uppercase">
        Book via WhatsApp
      </a>

    </div>

    <!-- RIGHT MAP -->
    <div>

      <a href="https://www.google.com/maps?q=Bali,Indonesia"
         target="_blank"
         class="block relative group rounded-[30px] overflow-hidden border border-white/10 shadow-[0_0_80px_rgba(255,255,255,0.06)]">

        <!-- MAP -->
        <iframe
          src="https://www.google.com/maps?q=Bali,Indonesia&output=embed"
          width="100%"
          height="460"
          style="border:0;"
          loading="lazy">
        </iframe>

        <!-- DARK GLASS -->
        <div class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition"></div>

        <!-- CUSTOM PIN -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">

          <div class="relative flex items-center justify-center">

            <!-- GLOW -->
            <div class="absolute w-20 h-20 bg-white/20 rounded-full blur-2xl animate-pulse"></div>

            <!-- PIN -->
            <div class="w-10 h-10 rounded-full bg-white text-black flex items-center justify-center text-xs font-bold shadow-lg">
              LI
            </div>

          </div>

        </div>

        <!-- FLOATING INFO -->
        <div class="absolute bottom-6 left-6 bg-black/70 backdrop-blur-md px-6 py-4 rounded-xl border border-white/10 shadow-lg transition group-hover:translate-y-[-4px]">

          <p class="text-sm tracking-wide text-gray-200">LOLOT INK STUDIO</p>
          <p class="text-xs text-gray-400">Open in Google Maps →</p>

        </div>

      </a>

    </div>

  </div>

</section>

<!-- ================= STYLE ================= -->
<style>

/* ICON */
.iconBox {
  width: 48px;
  height: 48px;
  border: 1px solid rgba(255,255,255,0.15);
  border-radius: 999px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: 0.4s;
}

.iconSvg {
  width: 20px;
  height: 20px;
}

/* HOVER ICON */
.group:hover .iconBox {
  border-color: white;
  box-shadow: 0 0 20px rgba(255,255,255,0.2);
  transform: scale(1.1);
}

/* BUTTON */
.cta-btn {
  transition: 0.4s;
}

.cta-btn:hover {
  transform: scale(1.05);
  background: #e5e5e5;
}

</style>


<!-- ================= HIGH-CONVERSION LUXURY FOOTER ================= -->
<footer class="relative bg-black text-white pt-28 pb-14 overflow-hidden">

  <!-- SOFT LUXURY GLOW -->
  <div class="absolute inset-0">
    <div class="absolute bottom-[-250px] left-1/2 -translate-x-1/2 w-[900px] h-[900px] bg-white/5 blur-[240px] rounded-full"></div>
  </div>

  <div class="relative max-w-6xl mx-auto px-6">

    <!-- ================= TOP ENGAGEMENT SECTION ================= -->
    <div class="text-center mb-20">

      <p class="text-xs tracking-[0.4em] text-gray-500 uppercase">
        LOLOT INK
      </p>

      <h1 class="mt-6 text-4xl md:text-6xl font-light leading-tight">
        Your skin deserves<br>
        <span class="text-white/70">something timeless</span>
      </h1>

      <p class="mt-6 text-gray-500 max-w-xl mx-auto text-sm leading-relaxed">
        We don’t just create tattoos — we design identity.
        Every piece is crafted with precision, silence, and intention.
      </p>

      <!-- CTA -->
      <div class="mt-10 flex justify-center gap-4 flex-wrap">

        <a href="{{ route('booking') }}"
   class="book-btn px-8 py-3 rounded-full bg-white text-black font-medium transition">
  Book Consultation
</a>

        <a href="#gallery"
           class="px-8 py-3 rounded-full border border-white/20 text-white hover:bg-white hover:text-black transition">
          View Work
        </a>

      </div>

    </div>

    <!-- DIVIDER -->
    <div class="h-[1px] bg-white/10 mt-16 mb-8"></div>

    <!-- ================= BOTTOM BAR ================= -->
    <div class="flex flex-col md:flex-row justify-between items-center gap-6 text-xs text-gray-500">

      <p class="tracking-[0.3em] text-center md:text-left">
        © 2026 LOLOT INK — ALL RIGHTS RESERVED
      </p>

      <div class="flex gap-8 tracking-widest">
        <a href="#" class="hover:text-white transition">INSTAGRAM</a>
        <a href="#" class="hover:text-white transition">WHATSAPP</a>
        <a href="#" class="hover:text-white transition">LOCATION</a>
      </div>

    </div>

  </div>
</footer>

<!-- ================= FLOATING SOCIAL GOD MODE ================= -->
<div id="socialFloat" class="social-wrapper">

  <!-- LABEL -->
  <div class="social-label">
    <span class="title">Connect With Us</span>
    <span class="sub">WhatsApp & Instagram</span>
  </div>

  <!-- ICONS -->
  <div class="social-icons">

    <!-- WHATSAPP -->
    <a href="https://wa.me/6281353985167" target="_blank" class="icon-btn wa">
      <img src="{{ asset('icon/whatsapp.png') }}" alt="WhatsApp">
    </a>

    <!-- INSTAGRAM -->
    <a href="https://instagram.com/divapradana.id" target="_blank" class="icon-btn ig">
      <img src="{{ asset('icon/instagram.png') }}" alt="Instagram">
    </a>

  </div>

</div>

<style>
.social-wrapper{
  position:fixed;
  right:24px;
  bottom:24px;
  display:flex;
  align-items:center;
  gap:14px;
  z-index:9999;
}

/* LABEL */
.social-label{
  background:rgba(0,0,0,0.65);
  backdrop-filter:blur(12px);
  padding:10px 14px;
  border-radius:12px;
  color:#fff;
  opacity:0;
  transform:translateX(10px);
  transition:0.35s ease;
  white-space:nowrap;
}

.social-wrapper:hover .social-label{
  opacity:1;
  transform:translateX(0);
}

.title{
  display:block;
  font-size:13px;
  font-weight:600;
}

.sub{
  display:block;
  font-size:11px;
  color:#bbb;
  margin-top:2px;
}

/* ICON WRAPPER */
.social-icons{
  display:flex;
  gap:10px;
}

/* BUTTON STYLE */
.icon-btn{
  width:58px;
  height:58px;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  background:rgba(20,20,20,0.9);
  backdrop-filter:blur(10px);
  box-shadow:0 10px 30px rgba(0,0,0,0.4);
  position:relative;
  transition:0.3s ease;
  animation:float 3s ease-in-out infinite;
}

/* hover glow */
.icon-btn:hover{
  transform:scale(1.12);
  box-shadow:0 15px 45px rgba(0,0,0,0.6);
}

/* WA glow */
.icon-btn.wa::before{
  content:"";
  position:absolute;
  inset:-6px;
  border-radius:50%;
  background:radial-gradient(circle, rgba(37,211,102,0.35), transparent 65%);
  z-index:-1;
}

/* IG glow */
.icon-btn.ig::before{
  content:"";
  position:absolute;
  inset:-6px;
  border-radius:50%;
  background:radial-gradient(circle, rgba(225,48,108,0.35), transparent 65%);
  z-index:-1;
}

/* icon image */
.icon-btn img{
  width:26px;
  height:26px;
}

/* float animation */
@keyframes float{
  0%{transform:translateY(0);}
  50%{transform:translateY(-5px);}
  100%{transform:translateY(0);}
}

/* hide on footer */
.hide-social{
  opacity:0;
  pointer-events:none;
  transform:translateY(20px);
  transition:0.4s ease;
}
</style>

<script>
const social = document.getElementById("socialFloat");
const footer = document.querySelector("footer");

window.addEventListener("scroll", () => {
  if(footer && footer.getBoundingClientRect().top < window.innerHeight * 0.9){
    social.classList.add("hide-social");
  } else {
    social.classList.remove("hide-social");
  }
});
</script>

<script>

// LENIS SMOOTH SCROLL
const lenis = new Lenis({
  smooth:true
});

function raf(time){
  lenis.raf(time);
  requestAnimationFrame(raf);
}
requestAnimationFrame(raf);

// CURSOR
const dot = document.getElementById("dot");
const outline = document.getElementById("outline");

document.addEventListener("mousemove",(e)=>{
  dot.style.left = e.clientX+"px";
  dot.style.top = e.clientY+"px";
  outline.style.left = e.clientX+"px";
  outline.style.top = e.clientY+"px";
});

// NAV BACKGROUND
window.addEventListener("scroll",()=>{
  document.getElementById("nav").classList.toggle("bg-black",window.scrollY>50);
});

// GSAP SCROLL
gsap.utils.toArray("section").forEach(sec=>{
  gsap.from(sec,{
    opacity:0,
    y:120,
    duration:1.2,
    scrollTrigger:{
      trigger:sec,
      start:"top 80%"
    }
  });
});

</script>

<!-- semua section kamu di sini -->

<!-- SCRIPT LOADER (PASTE DI PALING BAWAH) -->
<script>
let progress = 0;
const bar = document.getElementById("loaderBar");
const text = document.getElementById("loaderText");
const loader = document.getElementById("loader");

const messages = [
  "Loading assets...",
  "Preparing ink visuals...",
  "Building luxury experience...",
  "Almost ready..."
];

let msgIndex = 0;

const interval = setInterval(() => {
  progress += Math.random() * 18;

  if (progress > 100) progress = 100;

  bar.style.width = progress + "%";

  if (msgIndex < messages.length && progress > (msgIndex + 1) * 25) {
    text.innerText = messages[msgIndex];
    msgIndex++;
  }

  if (progress === 100) {
  clearInterval(interval);

  setTimeout(() => {

    loader.style.opacity = "0";

    setTimeout(() => {
      loader.remove();

      // 🔥 TRIGGER STATS AFTER LOADER
      if (typeof showStats === "function") {
        showStats();
      }

    }, 700);

  }, 400);
}

}, 120);
</script>

<audio id="bgMusic" loop preload="auto">
  <source src="{{ asset('audio/tattoo.mp3') }}" type="audio/mpeg">
</audio>

<script>
document.addEventListener("DOMContentLoaded", function(){

  const audio = document.getElementById("bgMusic");
  const loading = document.getElementById("loadingScreen");

  let started = false;
  const MAX_VOLUME = 0.6;

  function fadeIn(){
    audio.volume = 0;
    let v = 0;

    const fade = setInterval(() => {
      if(v < MAX_VOLUME){
        v += 0.02;
        audio.volume = v;
      } else {
        clearInterval(fade);
      }
    }, 80);
  }

  function startMusic(){
    if(started) return;

    audio.play().then(() => {
      fadeIn();
      started = true;
    }).catch(err => {
      console.log("Autoplay blocked:", err);
    });
  }

  // 🔥 1. TRIGGER SETELAH LOADING SCREEN HILANG
  const observer = new MutationObserver(() => {
    if(!loading || loading.style.display === "none" || loading.classList.contains("hidden")){
      startMusic();
    }
  });

  if(loading){
    observer.observe(loading, { attributes: true, attributeFilter: ["style", "class"] });
  }

  // 🔥 2. BACKUP TRIGGER (biar pasti jalan)
  window.addEventListener("load", () => {
    setTimeout(startMusic, 200);
  });

  // 🔥 3. FALLBACK USER GESTURE (kalau browser ngeblok)
  document.addEventListener("scroll", startMusic, { once:true });
  document.addEventListener("touchstart", startMusic, { once:true });
  document.addEventListener("mousemove", startMusic, { once:true });

});
</script>

</body>
</html>