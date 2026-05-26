<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About — LOLOT INK</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>

<style>
/* REVEAL ANIMATION */
.reveal{
  opacity:0;
  transform:translateY(80px) scale(0.96);
  filter:blur(10px);
  transition:all 1s ease;
}

.reveal.active{
  opacity:1;
  transform:translateY(0) scale(1);
  filter:blur(0);
}

/* IMAGE */
.img-hover{
  transition:0.8s;
  filter:grayscale(100%);
}

.img-hover:hover{
  transform:scale(1.07);
  filter:grayscale(0%);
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

<!-- ================= HERO ================= -->
<section class="text-center py-28 reveal">
  <h1 class="text-5xl md:text-7xl font-light tracking-[0.3em] mb-6">
    ABOUT US
  </h1>
  <p class="text-gray-500 max-w-xl mx-auto text-sm leading-relaxed">
    Where art meets identity. Every tattoo we create is a story engraved with precision and purpose.
  </p>
</section>

<!-- ================= STORY ================= -->
<section class="py-28">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-20 items-center">

    <!-- IMAGE -->
    <div class="overflow-hidden rounded-3xl reveal">
      <img src="{{ asset('images/tattoo.png') }}" 
           class="w-full h-[500px] object-cover img-hover">
    </div>

    <!-- TEXT -->
    <div class="reveal">

      <p class="text-xs tracking-[0.4em] text-gray-500 mb-4 uppercase">
        Our Story
      </p>

      <h2 class="text-4xl md:text-5xl font-light mb-6 leading-tight">
        Crafting timeless<br>
        <span class="text-white/70">art on skin</span>
      </h2>

      <p class="text-gray-400 leading-relaxed mb-6">
        LOLOT INK is a private tattoo studio dedicated to creating exclusive and meaningful body art.
        Every piece reflects identity, emotion, and personal story.
      </p>

      <p class="text-gray-400 leading-relaxed">
        Our artists combine modern techniques with timeless artistry to deliver pieces that last forever.
      </p>

    </div>

  </div>
</section>

<!-- ================= VALUES ================= -->
<section class="py-28 bg-white text-black text-center">

  <div class="max-w-6xl mx-auto px-6">

    <h2 class="text-4xl font-light mb-16 reveal">
      Our Philosophy
    </h2>

    <div class="grid md:grid-cols-3 gap-10">

      <div class="reveal">
        <h3 class="text-xl mb-3">Precision</h3>
        <p class="text-gray-600 text-sm">
          Every detail is crafted with accuracy and dedication.
        </p>
      </div>

      <div class="reveal">
        <h3 class="text-xl mb-3">Identity</h3>
        <p class="text-gray-600 text-sm">
          Tattoos designed to reflect your personal story.
        </p>
      </div>

      <div class="reveal">
        <h3 class="text-xl mb-3">Luxury Experience</h3>
        <p class="text-gray-600 text-sm">
          Calm, private, and premium tattoo environment.
        </p>
      </div>

    </div>

  </div>

</section>

<!-- ================= CTA ================= -->
<section class="py-28 text-center reveal">

  <h2 class="text-4xl font-light mb-6">
    Ready to start your journey?
  </h2>

  <p class="text-gray-500 mb-10">
    Book your private consultation with our artists.
  </p>

  <a href="{{ route('booking') }}"
     class="px-10 py-4 bg-white text-black rounded-full hover:scale-105 transition">
    Book Consultation
  </a>

</section>

<!-- ================= SCRIPT ================= -->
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

// SCROLL REVEAL
function reveal(){
  const reveals = document.querySelectorAll(".reveal");

  reveals.forEach(el => {
    const windowHeight = window.innerHeight;
    const elementTop = el.getBoundingClientRect().top;

    if(elementTop < windowHeight - 100){
      el.classList.add("active");
    }
  });
}

window.addEventListener("scroll", reveal);
window.addEventListener("load", reveal);

</script>

</body>
</html>