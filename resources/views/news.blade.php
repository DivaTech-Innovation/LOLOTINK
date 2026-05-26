<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>News — LOLOT INK</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.tailwindcss.com"></script>

<style>
body{
  background:#050505;
  font-family: 'Inter', sans-serif;
}

/* smooth */
.hover-scale{ transition:0.6s ease; }
.hover-scale:hover{ transform:scale(1.05); }

/* glass */
.glass{
  background:rgba(255,255,255,0.03);
  backdrop-filter:blur(12px);
  border:1px solid rgba(255,255,255,0.08);
}

/* fade */
.fade-up{
  opacity:0;
  transform:translateY(40px);
  transition:1s;
}
.fade-up.show{
  opacity:1;
  transform:translateY(0);
}

/* nav underline */
#nav-indicator{
  position:absolute;
  bottom:-6px;
  height:2px;
  width:0;
  background:white;
  transition:0.4s;
}
</style>
</head>

<body class="text-white font-light">

<!-- ================= NAV ================= -->
<header id="nav" class="fixed w-full z-50 transition">

<div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

<a href="{{ route('home') }}" class="tracking-[0.3em] text-sm">
  LOLOT INK
</a>

<nav class="hidden md:flex gap-10 text-xs uppercase tracking-[0.2em] text-gray-400 relative" id="navMenu">

<a href="{{ route('home') }}" class="nav-link">Home</a>
<a href="{{ route('about') }}" class="nav-link">About</a>
<a href="{{ route('gallery') }}" class="nav-link">Gallery</a>
<a href="{{ route('artist') }}" class="nav-link">Artist</a>
<a href="{{ route('booking') }}" class="nav-link">Booking</a>
<a href="{{ route('news') }}" class="nav-link text-white">News</a>
<a href="{{ route('contact') }}" class="nav-link">Contact</a>

<span id="nav-indicator"></span>

</nav>

</div>
</header>

<div class="h-28"></div>

<!-- ================= HERO ================= -->
<section class="text-center mb-24 fade-up">
  <h1 class="text-6xl tracking-[0.35em] font-semibold mb-4">
    INK NEWS
  </h1>
  <p class="text-gray-500">
    Stories, knowledge, and culture behind every masterpiece
  </p>
</section>

<!-- ================= FEATURE ================= -->
<section class="max-w-7xl mx-auto px-6 mb-32 fade-up">

<div class="grid md:grid-cols-2 gap-16 items-center">

<div class="relative overflow-hidden rounded-2xl">
<img src="https://images.unsplash.com/photo-1541643600914-78b084683601?q=80&w=1200"
class="w-full h-[520px] object-cover hover-scale">

<div class="absolute bottom-0 p-8 bg-gradient-to-t from-black/90 to-transparent">
<p class="text-xs text-gray-400 mb-2 tracking-widest">FEATURED STORY</p>
<h2 class="text-3xl font-semibold leading-snug">
The Meaning Behind Every Tattoo Line
</h2>
</div>
</div>

<div>
<p class="text-gray-500 text-sm tracking-widest mb-4">EDITORIAL</p>

<h2 class="text-4xl font-semibold mb-6 leading-tight">
Tattoo is not just ink.<br>
It is identity, memory, and emotion.
</h2>

<p class="text-gray-400 mb-8 leading-relaxed">
Every tattoo carries a deeper meaning. From pain to growth,
from memories to identity — everything is transformed into art.
</p>

<a href="#" class="border border-white/20 px-6 py-3 rounded-full hover:bg-white hover:text-black transition">
Read Story
</a>
</div>

</div>
</section>

<!-- ================= CATEGORY ================= -->
<section class="max-w-7xl mx-auto px-6 pb-32 fade-up">

<div class="grid md:grid-cols-4 gap-8">

<!-- CARD -->
<div class="group cursor-pointer">
<div class="overflow-hidden rounded-xl mb-4">
<img src="https://images.unsplash.com/photo-1541534401786-2077eed87a72"
class="h-64 w-full object-cover hover-scale">
</div>
<p class="text-xs text-gray-500 mb-1">ARTICLE & TIPS</p>
<h3 class="text-lg">Choosing Your First Tattoo</h3>
</div>

<!-- CARD -->
<div class="group cursor-pointer">
<div class="overflow-hidden rounded-xl mb-4">
<img src="https://images.unsplash.com/photo-1520975869018-5c2f1b2d3f3c"
class="h-64 w-full object-cover hover-scale">
</div>
<p class="text-xs text-gray-500 mb-1">AFTERCARE</p>
<h3 class="text-lg">Healing Process Explained</h3>
</div>

<!-- CARD -->
<div class="group cursor-pointer">
<div class="overflow-hidden rounded-xl mb-4">
<img src="https://images.unsplash.com/photo-1514996937319-344454492b37"
class="h-64 w-full object-cover hover-scale">
</div>
<p class="text-xs text-gray-500 mb-1">TREND</p>
<h3 class="text-lg">Tattoo Trends 2026</h3>
</div>

<!-- CARD -->
<div class="group cursor-pointer">
<div class="overflow-hidden rounded-xl mb-4">
<img src="https://images.unsplash.com/photo-1527980965255-d3b416303d12"
class="h-64 w-full object-cover hover-scale">
</div>
<p class="text-xs text-gray-500 mb-1">BEHIND THE INK</p>
<h3 class="text-lg">Client Story & Experience</h3>
</div>

</div>
</section>

<!-- ================= LATEST ================= -->
<section class="max-w-4xl mx-auto px-6 pb-32 fade-up">

<h2 class="text-2xl mb-10 tracking-widest text-gray-400">
LATEST STORIES
</h2>

<div class="space-y-8">

<div class="flex justify-between border-b border-white/10 pb-4 hover:text-white transition">
<p>How to Prepare Before Getting Tattoo</p>
<span class="text-gray-500 text-sm">Guide</span>
</div>

<div class="flex justify-between border-b border-white/10 pb-4 hover:text-white transition">
<p>Aftercare Mistakes You Must Avoid</p>
<span class="text-gray-500 text-sm">Education</span>
</div>

<div class="flex justify-between border-b border-white/10 pb-4 hover:text-white transition">
<p>Minimal Tattoo vs Realism</p>
<span class="text-gray-500 text-sm">Trend</span>
</div>

<div class="flex justify-between border-b border-white/10 pb-4 hover:text-white transition">
<p>Real Story From Our Client</p>
<span class="text-gray-500 text-sm">Story</span>
</div>

</div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="text-center text-gray-500 text-xs py-12 border-t border-white/10">
© 2026 LOLOT INK. All rights reserved.
</footer>

<!-- ================= SCRIPT ================= -->
<script>

// NAV SCROLL
window.addEventListener("scroll",()=>{
const nav = document.getElementById("nav");
if(window.scrollY > 50){
nav.classList.add("bg-black/80","backdrop-blur");
}else{
nav.classList.remove("bg-black/80","backdrop-blur");
}
});

// FADE ANIMATION
const observer = new IntersectionObserver(entries=>{
entries.forEach(entry=>{
if(entry.isIntersecting){
entry.target.classList.add("show");
}
});
});

document.querySelectorAll(".fade-up").forEach(el=>{
observer.observe(el);
});

// NAV UNDERLINE
const links = document.querySelectorAll(".nav-link");
const indicator = document.getElementById("nav-indicator");

links.forEach(link=>{
link.addEventListener("mouseenter",()=>{
const rect = link.getBoundingClientRect();
const parent = link.parentElement.getBoundingClientRect();

indicator.style.width = rect.width+"px";
indicator.style.left = (rect.left - parent.left)+"px";
});
});

document.getElementById("navMenu").addEventListener("mouseleave",()=>{
indicator.style.width="0px";
});

</script>

</body>
</html>