<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Booking — LOLOT INK</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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

<!-- SPACE -->
<div class="h-24"></div>

<!-- TITLE -->
<section class="text-center py-10">
  <h1 class="text-4xl tracking-[0.2em]">BOOKING</h1>
</section>

<section class="pb-20">
<div class="max-w-xl mx-auto px-6">

<!-- PROGRESS -->
<div class="w-full bg-white/10 h-1 mb-10 rounded">
  <div id="progress" class="h-1 bg-white w-1/5 transition-all"></div>
</div>

<form>

<!-- STEP 1 -->
<div class="step">
  <input type="text" placeholder="Full Name" class="input" required>
  <input type="number" placeholder="Age" class="input" required>
  <input type="text" placeholder="City (optional)" class="input">

  <select id="country" class="input select-dark">
    <option value="">Select Country</option>
    <option value="Indonesia" data-code="+62">🇮🇩 Indonesia</option>
    <option value="USA" data-code="+1">🇺🇸 USA</option>
    <option value="Japan" data-code="+81">🇯🇵 Japan</option>
  </select>

  <input type="text" id="phone" placeholder="WhatsApp Number" class="input" required>
  <input type="email" placeholder="Email (optional)" class="input">
</div>

<!-- STEP 2 -->
<div class="step hidden">
  <select class="input select-dark">
    <option>Select Artist</option>
    <option>Artist 1</option>
    <option>Artist 2</option>
  </select>

  <select class="input select-dark">
    <option>Style Tattoo</option>
    <option>Fine Line</option>
    <option>Black & Grey</option>
    <option>Color</option>
    <option>Custom</option>
  </select>

  <textarea placeholder="Tattoo Description" class="input"></textarea>

  <input type="file" class="input" multiple>
</div>

<!-- STEP 3 -->
<div class="step hidden">
  <select multiple class="input select-dark">
    <option>Lengan</option>
    <option>Tangan</option>
    <option>Dada</option>
    <option>Punggung</option>
    <option>Kaki</option>
    <option>Leher</option>
  </select>

  <select class="input select-dark">
    <option>Ukuran Tattoo</option>
    <option>Kecil (&lt;5cm)</option>
    <option>Sedang (5–15cm)</option>
    <option>Besar (&gt;15cm)</option>
  </select>
</div>

<!-- STEP 4 -->
<div class="step hidden">
  <input type="date" class="input">
  <input type="time" class="input">
  <input type="date" class="input">
</div>

<!-- STEP 5 -->
<div class="step hidden">

  <input type="number" placeholder="Budget (IDR)" class="input">

  <select class="input select-dark">
    <option>Have tattoo before?</option>
    <option>Yes</option>
    <option>No</option>
  </select>

  <textarea placeholder="Additional Notes" class="input"></textarea>

  <label class="flex items-center gap-2 text-sm">
    <input type="checkbox"> I understand the risks
  </label>

  <label class="flex items-center gap-2 text-sm mt-2">
    <input type="checkbox"> I agree to studio policy
  </label>

  <button type="button" onclick="sendWA()" class="btn w-full mt-6">
    Request Appointment
  </button>

</div>

</form>

<!-- NAV BUTTON -->
<div class="flex justify-between mt-6">
  <button onclick="prevStep()" class="text-gray-400">Back</button>
  <button onclick="nextStep()" class="text-white">Next</button>
</div>

</div>
</section>

<style>
.input{
  width:100%;
  padding:12px;
  margin-bottom:12px;
  background:black;
  border:1px solid rgba(255,255,255,0.2);
  border-radius:10px;
  color:white;
}
.btn{
  background:white;
  color:black;
  padding:14px;
  border-radius:999px;
}
.select-dark{
  background:black;
  color:white;
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

// AUTO PHONE
$('#country').on('change', function() {
  let code = $(this).find(':selected').data('code');
  if(code) $('#phone').val(code + ' ');
});

// STEP CONTROL
let step = 0;
const steps = document.querySelectorAll(".step");
const progress = document.getElementById("progress");

function showStep(){
  steps.forEach(s=>s.classList.add("hidden"));
  steps[step].classList.remove("hidden");
  progress.style.width = ((step+1)/5)*100 + "%";
}

function nextStep(){ if(step<4) step++; showStep(); }
function prevStep(){ if(step>0) step--; showStep(); }

showStep();

// SEND WA
function sendWA(){
  let inputs = document.querySelectorAll("input, textarea, select");

  let text = `Booking LOLOT INK:%0A
Name: ${inputs[0].value}%0A
Age: ${inputs[1].value}%0A
City: ${inputs[2].value}%0A
Country: ${inputs[3].value}%0A
Phone: ${inputs[4].value}%0A
Style: ${inputs[7].value}%0A
Placement: ${inputs[10].value}%0A
Date: ${inputs[12].value}%0A
Budget: ${inputs[15].value}`;

  window.open(`https://wa.me/6281353985167?text=${text}`, '_blank');
}

</script>

</body>
</html>