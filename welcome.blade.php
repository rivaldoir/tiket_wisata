<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TiketKu | Sistem Tiket Wisata</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

:root {
  --bg-dark: radial-gradient(circle at top left, #1e3a8a, #0f172a);
  --bg-light: linear-gradient(135deg, #f9fafb, #e0f2fe);
  --text-dark: #f9fafb;
  --text-light: #1e293b;
  --accent: #2563eb;
  --btn-dark: linear-gradient(135deg, #2563eb, #1e40af);
  --btn-light: linear-gradient(135deg, #3b82f6, #60a5fa);
}

body {
  font-family: 'Poppins', sans-serif;
  margin: 0;
  height: 100vh;
  background: var(--bg-dark);
  color: var(--text-dark);
  overflow: hidden;
  display: flex;
  justify-content: center;
  align-items: center;
  position: relative;
  opacity: 0;
  animation: fadeInPage 1.2s ease forwards;
  transition: all 0.8s ease;
}

@keyframes fadeInPage {
  from { opacity: 0; transform: scale(1.02); }
  to { opacity: 1; transform: scale(1); }
}

.fade-out {
  animation: fadeOutPage 0.8s ease forwards;
}
@keyframes fadeOutPage {
  from { opacity: 1; transform: scale(1); }
  to { opacity: 0; transform: scale(0.98); }
}

/* Sprinkle background */
.bokeh {
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  overflow: hidden;
  z-index: 0;
  pointer-events: none;
}
.bokeh span {
  position: absolute;
  display: block;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(255,255,255,0.25), transparent 70%);
  animation: drift 18s linear infinite;
}
@keyframes drift {
  0% { transform: translateY(100vh) scale(0.5); opacity: 0.6; }
  50% { opacity: 0.8; }
  100% { transform: translateY(-10vh) scale(1.2); opacity: 0; }
}

/* Logo TiketKu */
.logo-container {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  position: absolute;
  top: 40px;
  animation: fadeSlide 1.5s ease forwards;
  opacity: 0;
}
@keyframes fadeSlide {
  from { opacity: 0; transform: translateY(-15px); }
  to { opacity: 1; transform: translateY(0); }
}
.ticket-icon {
  position: relative;
  width: 45px;
  height: 28px;
  background: linear-gradient(135deg, #2563eb, #1e40af);
  border-radius: 6px;
  box-shadow: 0 4px 10px rgba(37,99,235,0.3);
  animation: pulse 3s ease-in-out infinite;
}
.ticket-hole, .ticket-cut {
  position: absolute;
  width: 12px; height: 12px;
  background: #facc15;
  border-radius: 50%;
  top: 50%;
  transform: translateY(-50%);
}
.ticket-hole { left: -6px; }
.ticket-cut { right: -6px; }
@keyframes pulse {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.05); }
}
.logo-text {
  font-size: 26px;
  font-weight: 600;
  color: white;
}
.logo-text span { color: #facc15; }

/* Main card */
.card {
  position: relative;
  z-index: 1;
  background: rgba(255,255,255,0.08);
  border: 1px solid rgba(255,255,255,0.15);
  border-radius: 20px;
  backdrop-filter: blur(20px);
  padding: 60px 60px 50px;
  text-align: center;
  width: 900px;
  max-width: 95%;
  box-shadow: 0 8px 25px rgba(0,0,0,0.3);
  transition: all 0.5s ease;
}

h1 { font-size: 28px; margin-bottom: 10px; }
p { color: #cbd5e1; margin-bottom: 30px; }

.ticket-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 20px;
}
@media (min-width: 768px) {
  .ticket-grid {
    grid-template-columns: repeat(3, 1fr);
  }
}

.ticket-option {
  position: relative;
  border-radius: 16px;
  overflow: hidden;
  height: 180px;
  display: flex;
  align-items: flex-end;
  text-decoration: none;
  transition: transform 0.4s ease, box-shadow 0.4s ease;
  box-shadow: 0 4px 12px rgba(0,0,0,0.3);
  background-size: cover;
  background-position: center;
}
.ticket-option .overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(to top, rgba(0,0,0,0.5), rgba(0,0,0,0.1));
  transition: opacity 0.3s ease;
}
.ticket-info {
  position: relative;
  z-index: 2;
  color: white;
  padding: 15px;
  width: 100%;
}
.ticket-info h3 {
  margin: 0;
  font-size: 18px;
  font-weight: 600;
}
.ticket-info p {
  margin: 5px 0 0;
  font-size: 16px;
  color: #facc15;
}
.ticket-option:hover {
  transform: scale(1.05);
  box-shadow: 0 8px 25px rgba(0,0,0,0.4);
}
.ticket-option:hover .overlay {
  opacity: 0.3;
}

footer {
  margin-top: 30px;
  font-size: 13px;
  color: #94a3b8;
}

/* Toggle button */
.toggle-btn {
  position: absolute;
  top: 20px; right: 20px;
  background: rgba(255,255,255,0.1);
  border: none;
  border-radius: 50%;
  width: 50px; height: 50px;
  cursor: pointer;
  font-size: 22px;
  color: white;
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
  transition: all 0.3s ease;
  z-index: 10;
}
.toggle-btn:hover { transform: scale(1.05); }

/* Light Mode */
body.light {
  background: var(--bg-light);
  color: var(--text-light);
}
body.light .card {
  background: rgba(255,255,255,0.75);
  border: 1px solid rgba(255,255,255,0.6);
  box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}
body.light .ticket-icon { background: linear-gradient(135deg, #3b82f6, #60a5fa); }
body.light .logo-text { color: #1e293b; }
body.light .logo-text span { color: #2563eb; }
body.light .ticket-option .overlay {
  background: linear-gradient(to top, rgba(255,255,255,0.5), rgba(255,255,255,0.1));
}
body.light .ticket-option:hover {
  box-shadow: 0 8px 25px rgba(96,165,250,0.3);
}
</style>
</head>
<body>
<button class="toggle-btn" id="themeToggle">🌙</button>

<div class="bokeh">
  <span style="left:10%; width:80px; height:80px; animation-delay:0s; animation-duration:20s;"></span>
  <span style="left:25%; width:60px; height:60px; animation-delay:3s; animation-duration:18s;"></span>
  <span style="left:45%; width:100px; height:100px; animation-delay:6s; animation-duration:22s;"></span>
  <span style="left:65%; width:70px; height:70px; animation-delay:2s; animation-duration:17s;"></span>
  <span style="left:80%; width:90px; height:90px; animation-delay:5s; animation-duration:21s;"></span>
</div>

<div class="logo-container">
  <div class="ticket-icon">
    <div class="ticket-hole"></div>
    <div class="ticket-cut"></div>
  </div>
  <h1 class="logo-text">Tiket<span>Ku</span></h1>
</div>

<div class="card">
  <h1>🎟️ <span class="accent">Pilih Destinasi Wisata</span></h1>
  <p>Pilih destinasi wisata untuk melihat harga tiket:</p>

  <div class="ticket-grid">
    <a href="{{ url('/tiket/Papuma/20000') }}" class="ticket-option" style="background-image: url('https://img.inews.co.id/media/600/files/networks/2022/11/27/78811_pantai-papuma.jpeg');">
      <div class="overlay"></div>
      <div class="ticket-info">
        <h3>Papuma Beach</h3>
        <p>Rp 20.000</p>
      </div>
    </a>

    <a href="{{ url('/tiket/WatuUlo/15000') }}" class="ticket-option" style="background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80');">
      <div class="overlay"></div>
      <div class="ticket-info">
        <h3>Watu Ulo</h3>
        <p>Rp 15.000</p>
      </div>
    </a>

    <a href="{{ url('/tiket/PancerPuger/10000') }}" class="ticket-option" style="background-image: url('https://jatimnow.com/po-content/uploads/202301/pantai-sangar-tulungagung.jpg');">
      <div class="overlay"></div>
      <div class="ticket-info">
        <h3>Pancer Puger</h3>
        <p>Rp 10.000</p>
      </div>
    </a>
  </div>

  <footer>© 2025 <span class="accent">TiketKu</span> — Sistem Tiket Wisata</footer>
</div>

<script>
  document.querySelectorAll("a").forEach(link => {
    link.addEventListener("click", e => {
      e.preventDefault();
      document.body.classList.add("fade-out");
      setTimeout(() => window.location = link.href, 600);
    });
  });

  const toggle = document.getElementById("themeToggle");
  toggle.addEventListener("click", () => {
    document.body.classList.toggle("light");
    toggle.textContent = document.body.classList.contains("light") ? "🌞" : "🌙";
  });
</script>
</body>
</html>
