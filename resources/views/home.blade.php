@extends('layouts.nyet')

@section('content')
<style>
    /* 1. RESET & SMOOTH SCROLL */
    html { scroll-behavior: smooth; }
    
    /* 2. NEON PULSE ANIMATION */
    @keyframes neonPulse {
        0% { box-shadow: 0 0 15px var(--neon-cyan), 0 0 30px var(--neon-cyan); transform: scale(1); }
        50% { box-shadow: 0 0 30px var(--neon-cyan), 0 0 50px var(--neon-cyan); transform: scale(1.05); }
        100% { box-shadow: 0 0 15px var(--neon-cyan), 0 0 30px var(--neon-cyan); transform: scale(1); }
    }
    .btn-play-main.is-playing {
        animation: neonPulse 1.5s infinite ease-in-out;
        background: #fff !important;
        color: #020617 !important;
    }

    /* 3. VISUALIZER BARS */
    .wave-container {
        display: flex;
        justify-content: center;
        align-items: flex-end;
        gap: 6px;
        height: 50px;
        margin: 20px 0;
    }
    .wave-bar {
        width: 8px;
        background: var(--neon-cyan);
        border-radius: 4px;
        height: 8px;
        transition: height 0.1s ease;
        box-shadow: 0 0 10px var(--neon-cyan);
    }

    /* 4. MODAL CUSTOM STYLE (Agar tetap tema Dark-Neon) */
    .modal-content {
        background: #1e293b;
        border: 1px solid var(--neon-cyan);
        border-radius: 25px;
        color: white;
    }
    .modal-header { border-bottom: 1px solid rgba(0,242,255,0.1); }
    .btn-close-white { filter: invert(1) grayscale(100%) brightness(200%); }

    /* 5. LAYOUT UTILS */
    .premium-card {
        background: var(--card-bg);
        border: 1px solid rgba(0, 242, 255, 0.2);
        border-radius: 20px;
        backdrop-filter: blur(10px);
    }
    .news-scroll::-webkit-scrollbar { display: none; }
</style>

<div class="modal fade" id="nyetModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow-lg">
      <div class="modal-header">
        <h5 class="modal-title fw-bold text-info" id="popupTitle">Informasi</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="popupContent" style="font-size: 14px; line-height: 1.6;">
        </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-outline-info w-100 rounded-pill" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<div class="header">
    <div class="user-greet">
        <div class="user-info-row d-flex align-items-center gap-3">
            <img src="https://files.catbox.moe/rse57p.png" style="width: 50px; border-radius: 50%; border: 2px solid var(--neon-cyan);">
            <div>
                <div style="font-size: 11px; opacity: 0.7;">Halo,</div>
                <div style="font-weight: 700; font-size: 16px;">Tile</div>
                <div class="badge bg-info text-dark" style="font-size: 9px; font-weight: 800;">PREMIUM MEMBER</div>
            </div>
        </div>
    </div>
    <div class="right-header-area text-end" style="width: 45%;">
        <div class="p-2 rounded border border-info border-opacity-25 shadow-sm">
            <div id="serverTime" style="font-size: 12px; font-weight: bold; color: var(--neon-cyan);">00:00:00 WIB</div>
            <marquee id="prayerSchedule" style="font-size: 10px; color: var(--neon-yellow);">Memuat Jadwal Sholat...</marquee>
        </div>
    </div>
</div>

<div style="height: 35px;"></div>

<div class="player-card premium-card p-4 mx-3 shadow-lg text-center" style="margin-top: -40px;">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="badge rounded-pill border border-info text-info" style="font-size: 10px; cursor:pointer;" onclick="showPopup('Pendengar Online', 'Saat ini ada 12 pendengar aktif di NyetRadio!')">👥 <span id="countDisplay">0</span> Listening</span>
        <span class="live-tag badge bg-danger" style="font-size: 10px; animation: pulse 1.5s infinite;">ON AIR</span>
    </div>

    <div class="wave-container" id="visualizer">
        @for($i=0; $i<10; $i++) <div class="wave-bar"></div> @endfor
    </div>

    <button id="btnPlayMain" class="btn-play-main" onclick="toggleMainAudio()" style="width: 70px; height: 70px; border-radius: 50%; border:none; background: var(--neon-cyan); font-size: 24px; cursor: pointer;">▶️</button>
    
    <div class="marquee-container mt-3 overflow-hidden">
        <marquee id="nowPlaying" style="font-size: 13px; color: var(--neon-yellow); font-weight: 600;">NyetRadio Live Streaming - Klik Play untuk Mendengar!</marquee>
    </div>

    <audio id="audioPlayer" playsinline preload="none"></audio>
    <div id="statusAudio" class="mt-2" style="font-size: 10px; font-weight: bold; color: var(--neon-cyan);">READY TO STREAM</div>
</div>

<div class="row g-3 p-4 text-center">
    @php
        $menus = [
            ['icon' => '🎵', 'label' => 'Request', 'color' => '#ff4757', 'msg' => 'Silahkan ketik <b>[REQUEST] Nama Lagu</b> di kolom chat box untuk memesan lagu favoritmu!'],
            ['icon' => '📊', 'label' => 'Charts', 'color' => '#facc15', 'msg' => '<b>Top 3 Minggu Ini:</b><br>1. APT - Rose & Bruno Mars<br>2. Die With A Smile - Lady Gaga<br>3. Birds of a Feather - Billie Eilish'],
            ['icon' => '📅', 'label' => 'Jadwal', 'color' => '#1e90ff', 'msg' => '<b>Jadwal Siaran:</b><br>Senin - Jumat: 19:00 - 22:00 WIB<br>Sabtu - Minggu: Full Music 24 Jam'],
            ['icon' => '💎', 'label' => 'Elite', 'color' => '#00f2ff', 'msg' => 'Fitur Elite Member memberikan akses bebas iklan dan kualitas audio 320kbps. Hubungi Admin untuk aktivasi!'],
        ];
    @endphp
    @foreach($menus as $m)
    <div class="col-3">
        <div class="p-3 premium-card" style="border-radius: 18px; cursor: pointer;" onclick="showPopup('{{ $m['label'] }}', '{!! $m['msg'] !!}')">
            <div style="font-size: 24px;">{{ $m['icon'] }}</div>
            <div style="font-size: 9px; margin-top: 5px; color: #cbd5e1; font-weight: bold;">{{ $m['label'] }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="px-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="text-info fw-bold mb-0">🔥 NyetNews Terupdate</h6>
    </div>
    <div class="news-scroll d-flex gap-3 overflow-auto pb-2">
        @forelse($berita ?? [] as $n)
        <div class="premium-card overflow-hidden" style="min-width: 180px; cursor:pointer;" onclick="showPopup('Detail Berita', '{{ $n->judul }}')">
            <img src="{{ $n->gambar }}" style="width: 100%; height: 100px; object-fit: cover;">
            <div class="p-2">
                <span class="text-info" style="font-size: 8px; font-weight: 800;">TRENDING</span>
                <div style="font-size: 11px; font-weight: 600; line-height: 1.3; color: #fff;">{{ $n->judul }}</div>
            </div>
        </div>
        @empty
        <div class="w-100 text-center py-3 premium-card"><small class="text-muted">Belum ada berita...</small></div>
        @endforelse
    </div>
</div>

<div class="px-4 pb-5">
    <h6 class="fw-bold mb-2">💬 Chat Box</h6>
    <div id="chatBox" class="p-3 mb-2 rounded-4" style="height: 200px; background: rgba(0,0,0,0.4); border: 1px solid rgba(0,242,255,0.1); overflow-y: auto;">
        <div class="chat-bubble mb-2 p-2 border-start border-info" style="background: rgba(255,255,255,0.05); border-radius: 0 10px 10px 0;">
            <small class="text-info fw-bold">System:</small>
            <small class="d-block text-white-50">Selamat bergabung di NyetRadio!</small>
        </div>
    </div>
    <input type="text" id="chatInput" class="form-control bg-dark border-0 text-white p-3" placeholder="Ketik pesan..." style="border-radius: 15px; font-size: 13px;">
</div>

@push('scripts')
<script>
    // --- POPUP LOGIC ---
    const myModal = new bootstrap.Modal(document.getElementById('nyetModal'));
    
    function showPopup(title, content) {
        document.getElementById('popupTitle').innerText = title;
        document.getElementById('popupContent').innerHTML = content;
        myModal.show();
    }

    // --- AUDIO & VISUALIZER LOGIC ---
    let audioCtx = null;
    let analyser = null;
    let source = null;
    let animationId = null;

    const audio = document.getElementById('audioPlayer');
    const bars = document.querySelectorAll('.wave-bar');
    const btnPlay = document.getElementById('btnPlayMain');
    const statusAudio = document.getElementById('statusAudio');
    const streamUrl = "https://95.154.196.37:26618/stream;";

    function initVisualizer() {
        if (!audioCtx) {
            audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            analyser = audioCtx.createAnalyser();
            source = audioCtx.createMediaElementSource(audio);
            source.connect(analyser);
            analyser.connect(audioCtx.destination);
            analyser.fftSize = 64; 
        }
        
        function draw() {
            animationId = requestAnimationFrame(draw);
            const dataArray = new Uint8Array(analyser.frequencyBinCount);
            analyser.getByteFrequencyData(dataArray);
            bars.forEach((bar, index) => {
                const val = dataArray[index * 2] || 0; 
                const height = (val / 255) * 45 + 8;
                bar.style.height = `${height}px`;
                bar.style.opacity = 0.5 + (val / 255);
            });
        }
        draw();
    }

    function toggleMainAudio() {
        if (audio.paused || audio.src === "") {
            statusAudio.innerText = "CONNECTING...";
            audio.src = streamUrl + "?t=" + new Date().getTime();
            if (audioCtx && audioCtx.state === 'suspended') audioCtx.resume();

            audio.play().then(() => {
                btnPlay.innerText = "⏸️";
                btnPlay.classList.add('is-playing');
                statusAudio.innerText = "STREAMING ACTIVE";
                initVisualizer();
            }).catch(() => { statusAudio.innerText = "GAGAL MEMUTAR"; });
        } else {
            audio.pause(); audio.src = "";
            btnPlay.innerText = "▶️";
            btnPlay.classList.remove('is-playing');
            statusAudio.innerText = "STOPPED";
            cancelAnimationFrame(animationId);
            bars.forEach(bar => bar.style.height = '8px');
        }
    }

    function updateTime() {
        const now = new Date();
        document.getElementById('serverTime').innerText = now.toLocaleTimeString('id-ID') + ' WIB';
    }
    setInterval(updateTime, 1000);

    async function fetchPrayer() {
        try {
            const res = await fetch('https://api.aladhan.com/v1/timingsByCity?city=Jakarta&country=Indonesia&method=2');
            const data = await res.json();
            const t = data.data.timings;
            document.getElementById('prayerSchedule').innerText = `Imsak ${t.Imsak} • Subuh ${t.Fajr} • Dzuhur ${t.Dhuhr} • Ashar ${t.Asr} • Maghrib ${t.Maghrib} • Isya ${t.Isha}`;
        } catch (e) { }
    }
    fetchPrayer();
</script>
@endpush
@endsection