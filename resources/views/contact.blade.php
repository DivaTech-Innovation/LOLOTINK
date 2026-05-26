<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact — LOLOT INK</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>

<style>

/* NAV */
#nav{
  position:fixed;
  width:100%;
  z-index:999;
  transition:0.4s;
}
#nav.scrolled{
  background:rgba(0,0,0,0.85);
  backdrop-filter:blur(12px);
  border-bottom:1px solid rgba(255,255,255,0.08);
}

/* ICON */
.icon{
  width:40px;
  height:40px;
  display:flex;
  align-items:center;
  justify-content:center;
  border-radius:10px;
  background:rgba(255,255,255,0.05);
}

/* REVEAL */
.reveal{
  opacity:0;
  transform:translateY(60px);
  transition:1s;
}
.reveal.active{
  opacity:1;
  transform:translateY(0);
}

/* PARALLAX BG */
#parallax-bg{
  will-change: transform;
  transition: transform 0.1s linear;
}

/* ZOOM EFFECT */
@keyframes zoom {
  from { transform: scale(1); }
  to { transform: scale(1.1); }
}
#parallax-bg{
  animation: zoom 25s ease-in-out infinite alternate;
}

</style>
</head>

<body class="bg-black text-white">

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

<div class="h-24"></div>

<!-- ================= PARALLAX CONTACT ================= -->
<section class="relative h-[110vh] flex items-center justify-center overflow-hidden">

  <!-- BACKGROUND -->
  <div id="parallax-bg" 
       class="absolute inset-0 bg-cover bg-center"
       style="background-image:url('{{ asset('images/tattoo-bg.jpg') }}');">
  </div>

  <!-- OVERLAY -->
  <div class="absolute inset-0 bg-black/70 backdrop-blur-sm"></div>

  <!-- CONTENT -->
  <div class="relative z-10 max-w-6xl w-full px-6 grid md:grid-cols-2 gap-16 items-center">

    <!-- LEFT -->
    <div class="space-y-8 reveal">

      <h2 class="text-4xl md:text-5xl font-light leading-tight">
        Contact<br>
        <span class="text-white/60">LOLOT INK</span>
      </h2>

      <p class="text-gray-400 text-sm max-w-md">
        Private consultation only. Designed for clients who value precision, silence, and a luxury tattoo experience.
      </p>

      <div class="space-y-6 text-sm">

        <div class="flex items-center gap-4">
          <div class="icon">
            <svg class="w-5 h-5" fill="none" stroke="white" stroke-width="1.5" viewBox="0 0 24 24">
              <path d="M12 21s-6-4.35-6-10a6 6 0 1112 0c0 5.65-6 10-6 10z"/>
              <circle cx="12" cy="11" r="2"/>
            </svg>
          </div>
          <span>Bali, Indonesia</span>
        </div>

        <div class="flex items-center gap-4">
          <div class="icon">
            <svg class="w-5 h-5" fill="none" stroke="white" stroke-width="1.5" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="9"/>
              <path d="M12 7v5l3 3"/>
            </svg>
          </div>
          <span>10:00 — 22:00</span>
        </div>

        <div class="flex items-center gap-4">
          <div class="icon">
            <svg class="w-5 h-5" fill="none" stroke="white" stroke-width="1.5" viewBox="0 0 24 24">
              <path d="M22 16.92V21a1 1 0 01-1.1 1A19.8 19.8 0 013 5.1 1 1 0 014 4h4.09a1 1 0 011 .75l.7 3.11a1 1 0 01-.27.95L8.91 10.91a16 16 0 006.18 6.18l1.1-1.1a1 1 0 01.95-.27l3.11.7a1 1 0 01.75 1z"/>
            </svg>
          </div>
          <span>+62 812 3456 7890</span>
        </div>

      </div>

      <!-- BUTTON -->
      <a href="https://wa.me/6281353985167?text=Hello LOLOT INK"
         class="inline-block mt-6 px-8 py-4 bg-white text-black rounded-full hover:scale-105 transition">
        Start Conversation
      </a>

    </div>

    <!-- RIGHT MAP -->
    <div class="reveal">

      <div class="rounded-3xl overflow-hidden border border-white/10 shadow-2xl">

        <iframe
          src="https://www.google.com/maps?q=Bali,Indonesia&output=embed"
          width="100%"
          height="400"
          style="border:0; filter:saturate(1.3) contrast(1.1);"
          loading="lazy">
        </iframe>

      </div>

    </div>

  </div>

</section>

<script>

// NAV SCROLL
window.addEventListener("scroll", ()=>{
  const nav = document.getElementById("nav");
  if(window.scrollY > 50){
    nav.classList.add("scrolled");
  } else {
    nav.classList.remove("scrolled");
  }
});

// PARALLAX
window.addEventListener("scroll", ()=>{
  const bg = document.getElementById("parallax-bg");
  let offset = window.scrollY;
  bg.style.transform = "translateY(" + offset * 0.4 + "px)";
});

// REVEAL
function reveal(){
  document.querySelectorAll(".reveal").forEach(el=>{
    if(el.getBoundingClientRect().top < window.innerHeight - 100){
      el.classList.add("active");
    }
  });
}
window.addEventListener("scroll", reveal);
window.addEventListener("load", reveal);

</script>

</body>
</html>