<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Artists — LOLOT INK</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>

<style>

/* ================= NAVBAR ================= */
#nav{
  position:fixed;
  top:0;
  left:0;
  width:100%;
  z-index:999;
  background:transparent;
  transition:0.4s;
}

.nav-container{
  max-width:1200px;
  margin:auto;
  padding:22px 30px;
  display:flex;
  justify-content:space-between;
  align-items:center;
}

.logo{
  color:white;
  font-size:14px;
  letter-spacing:0.3em;
  text-decoration:none;
}

.nav-menu{
  display:flex;
  gap:30px;
}

.nav-link{
  color:#888;
  font-size:12px;
  text-transform:uppercase;
  letter-spacing:0.2em;
  text-decoration:none;
  position:relative;
  transition:0.3s;
}

.nav-link:hover{
  color:white;
}

.nav-link::after{
  content:"";
  position:absolute;
  left:0;
  bottom:-5px;
  width:0%;
  height:1px;
  background:white;
  transition:0.3s;
}

.nav-link:hover::after{
  width:100%;
}

.nav-link.active{
  color:white;
}

.nav-link.active::after{
  width:100%;
}

#nav.scrolled{
  background:rgba(0,0,0,0.85);
  backdrop-filter:blur(12px);
  border-bottom:1px solid rgba(255,255,255,0.08);
}

/* ================= CARD ================= */
.card{
  position:relative;
  overflow:hidden;
  border-radius:30px;
  cursor:pointer;
}

.card img{
  width:100%;
  height:320px;
  object-fit:cover;
  transition:0.6s;
  filter:grayscale(100%);
}

.card:hover img{
  transform:scale(1.1);
  filter:grayscale(0%);
}

/* INFO */
.info{
  position:absolute;
  bottom:0;
  width:100%;
  padding:20px;
  background:linear-gradient(to top, rgba(0,0,0,0.9), transparent);
}

.info h3{
  font-size:16px;
  margin-bottom:10px;
}

.info button{
  font-size:11px;
  padding:6px 14px;
  border:1px solid rgba(255,255,255,0.3);
  border-radius:999px;
  transition:0.3s;
}

.info button:hover{
  background:white;
  color:black;
}

</style>
</head>

<body class="bg-black text-white">

<!-- ================= NAVBAR ================= -->
<header id="nav">
  <div class="nav-container">

    <a href="{{ route('home') }}" class="logo">LOLOT INK</a>

    <nav class="nav-menu">
      <a href="{{ route('home') }}" class="nav-link">Home</a>
      <a href="{{ route('about') }}" class="nav-link">About</a>
      <a href="{{ route('gallery') }}" class="nav-link">Gallery</a>
      <a href="{{ route('artist') }}" class="nav-link active">Artist</a>
      <a href="{{ route('booking') }}" class="nav-link">Booking</a>
      <a href="{{ route('news') }}" class="nav-link">News</a>
      <a href="{{ route('contact') }}" class="nav-link">Contact</a>
    </nav>

  </div>
</header>

<div style="height:90px;"></div>

<!-- TITLE -->
<section class="text-center py-20">
  <h1 class="text-4xl md:text-6xl tracking-[0.3em] mb-4">OUR ARTISTS</h1>
  <p class="text-gray-500 text-sm">Crafted by masters of ink</p>
</section>

<!-- GRID -->
<div class="grid md:grid-cols-3 lg:grid-cols-4 gap-8 max-w-7xl mx-auto px-6 pb-24">

  <!-- REPEAT CARD -->
  <div class="card" onclick="openArtist(0)">
    <img src="https://randomuser.me/api/portraits/men/11.jpg">
    <div class="info">
      <h3>Ryo Tanaka</h3>
      <button>View Artist</button>
    </div>
  </div>

  <div class="card" onclick="openArtist(1)">
    <img src="https://randomuser.me/api/portraits/women/12.jpg">
    <div class="info">
      <h3>Elena Cruz</h3>
      <button>View Artist</button>
    </div>
  </div>

  <div class="card" onclick="openArtist(2)">
    <img src="https://randomuser.me/api/portraits/men/13.jpg">
    <div class="info">
      <h3>Kai Nakamura</h3>
      <button>View Artist</button>
    </div>
  </div>

  <div class="card" onclick="openArtist(3)">
    <img src="https://randomuser.me/api/portraits/women/14.jpg">
    <div class="info">
      <h3>Maya Lopez</h3>
      <button>View Artist</button>
    </div>
  </div>

  <div class="card" onclick="openArtist(4)">
    <img src="https://randomuser.me/api/portraits/men/15.jpg">
    <div class="info">
      <h3>Jin Park</h3>
      <button>View Artist</button>
    </div>
  </div>

  <div class="card" onclick="openArtist(5)">
    <img src="https://randomuser.me/api/portraits/women/16.jpg">
    <div class="info">
      <h3>Sofia Rossi</h3>
      <button>View Artist</button>
    </div>
  </div>

  <div class="card" onclick="openArtist(6)">
    <img src="https://randomuser.me/api/portraits/men/17.jpg">
    <div class="info">
      <h3>Luca Moretti</h3>
      <button>View Artist</button>
    </div>
  </div>

  <div class="card" onclick="openArtist(7)">
    <img src="https://randomuser.me/api/portraits/women/18.jpg">
    <div class="info">
      <h3>Aiko Sato</h3>
      <button>View Artist</button>
    </div>
  </div>

</div>

<!-- MODAL -->
<div id="modal" class="hidden fixed inset-0 bg-black/90 flex items-center justify-center z-50">

  <div class="bg-black border border-white/10 p-10 max-w-lg rounded-3xl text-center relative">

    <button onclick="closeModal()" class="absolute top-5 right-5 text-xl">✕</button>

    <img id="modalImg" class="w-32 h-32 object-cover rounded-full mx-auto mb-6">
    <h2 id="modalName" class="text-2xl mb-3"></h2>
    <p id="modalDesc" class="text-gray-400 text-sm"></p>

  </div>

</div>

<script>

// SCROLL NAVBAR
window.addEventListener("scroll", ()=>{
  const nav = document.getElementById("nav");
  if(window.scrollY > 50){
    nav.classList.add("scrolled");
  } else {
    nav.classList.remove("scrolled");
  }
});

// DATA
const artists = [
  {name:"Ryo Tanaka",img:"https://randomuser.me/api/portraits/men/11.jpg",desc:"Japanese master tattoo artist."},
  {name:"Elena Cruz",img:"https://randomuser.me/api/portraits/women/12.jpg",desc:"Minimalist fine-line expert."},
  {name:"Kai Nakamura",img:"https://randomuser.me/api/portraits/men/13.jpg",desc:"Blackwork specialist."},
  {name:"Maya Lopez",img:"https://randomuser.me/api/portraits/women/14.jpg",desc:"Realism portrait artist."},
  {name:"Jin Park",img:"https://randomuser.me/api/portraits/men/15.jpg",desc:"Fusion tattoo artist."},
  {name:"Sofia Rossi",img:"https://randomuser.me/api/portraits/women/16.jpg",desc:"Elegant floral designs."},
  {name:"Luca Moretti",img:"https://randomuser.me/api/portraits/men/17.jpg",desc:"Geometric tattoo master."},
  {name:"Aiko Sato",img:"https://randomuser.me/api/portraits/women/18.jpg",desc:"Japanese minimal style."}
];

// OPEN MODAL
function openArtist(i){
  document.getElementById("modal").classList.remove("hidden");
  document.getElementById("modalName").innerText = artists[i].name;
  document.getElementById("modalImg").src = artists[i].img;
  document.getElementById("modalDesc").innerText = artists[i].desc;
}

// CLOSE
function closeModal(){
  document.getElementById("modal").classList.add("hidden");
}

</script>

</body>
</html>