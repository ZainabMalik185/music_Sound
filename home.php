<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<style>
:root {
    --bg-dark-core: #09070f;
    --bg-dark-surface: #120e21;
    --bg-dark-glass: rgba(18, 14, 33, 0.65);
    --border-glass: rgba(255, 255, 255, 0.07);
    --border-glass-hover: rgba(255, 255, 255, 0.15);
    
    --primary-gradient: linear-gradient(135deg, #a855f7 0%, #ec4899 100%);
    --hover-gradient: linear-gradient(135deg, #c084fc 0%, #f472b6 100%);
    --bg-glow-purple: rgba(168, 85, 247, 0.12);
    --bg-glow-pink: rgba(236, 72, 153, 0.1);
    
    --text-primary: #f3f4f6;
    --text-secondary: #9ca3af;
    --text-muted: #6b7280;
    
    --font-main: 'Poppins', sans-serif;
    --transition-smooth: all 0.4s cubic-bezier(0.25, 1, 0.5, 1);
    --transition-fast: all 0.2s ease;
    --radius-lg: 20px;
    --radius-md: 14px;
    --radius-sm: 8px;
    --shadow-glass: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
    --shadow-glow: 0 0 25px rgba(168, 85, 247, 0.4);
}

    body {
        background-color: var(--bg-dark-core);
        color: var(--text-primary);
        font-family: var(--font-main);
        padding-bottom: 120px;
    }

   
    .glass-panel {
        background: var(--bg-dark-glass);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--border-glass);
        box-shadow: var(--shadow-glass);
        border-radius: var(--radius-md);
        transition: var(--transition-smooth);
    }

    .glass-panel:hover {
        border-color: var(--border-glass-hover);
    }

   
    .gradient-text {
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .btn-gradient {
        background: var(--primary-gradient);
        color: #fff;
        border: none;
        border-radius: var(--radius-sm);
        transition: var(--transition-fast);
        box-shadow: 0 4px 15px rgba(168, 85, 247, 0.3);
    }

    .btn-gradient:hover {
        background: var(--hover-gradient);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(236, 72, 153, 0.4);
    }

    .btn-outline-gradient {
        background: transparent;
        border: 1px solid #a855f7;
        color: #f3f4f6;
        border-radius: var(--radius-sm);
        transition: var(--transition-fast);
    }

    .btn-outline-gradient:hover {
        background: var(--primary-gradient);
        color: #fff;
        border-color: transparent;
        box-shadow: var(--shadow-glow);
    }

    .bg-purple-gradient {
        background: var(--primary-gradient);
        color: #fff;
    }

    .text-pink { color: #ec4899; }
    .text-purple { color: #a855f7; }

    /* Category Cards & Hover Modifiers */
    .category-hub-card {
        cursor: pointer;
        transition: var(--transition-smooth);
    }
    .category-hub-card:hover {
        background: var(--bg-glow-purple) !important;
        border-color: #a855f7 !important;
        transform: translateY(-4px);
        box-shadow: 0 5px 20px rgba(168, 85, 247, 0.2);
    }

    /* Core Track Modules Layout */
    .track-card {
        transition: var(--transition-smooth);
        cursor: pointer;
        background: var(--bg-dark-surface);
        border: 1px solid var(--border-glass);
        border-radius: var(--radius-md);
        padding: 12px;
    }
    .track-card:hover {
        transform: translateY(-5px);
        border-color: rgba(236, 72, 153, 0.4);
        box-shadow: 0 10px 25px rgba(0,0,0,0.4);
    }
    .track-image-container {
        position: relative;
        border-radius: var(--radius-sm);
        overflow: hidden;
        margin-bottom: 12px;
        aspect-ratio: 1/1;
    }
    .track-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition-smooth);
    }
    .track-card:hover .track-img {
        transform: scale(1.08);
    }
    .track-overlay-mask {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(9, 7, 15, 0.6);
        display: flex; align-items: center; justify-content: center;
        opacity: 0; transition: var(--transition-fast);
    }
    .track-card:hover .track-overlay-mask { opacity: 1; }
    .track-play-trigger {
        width: 45px; height: 45px; border-radius: 50%;
        background: var(--primary-gradient); border: none; color: #fff;
        font-size: 1.1rem; display: flex; align-items: center; justify-content: center;
        box-shadow: var(--shadow-glow); transform: scale(0.8); transition: var(--transition-fast);
    }
    .track-card:hover .track-play-trigger { transform: scale(1); }

    .track-card.active-playing {
        border: 1px solid #ec4899;
        background: rgba(236, 72, 153, 0.08);
        box-shadow: 0 0 15px rgba(236, 72, 153, 0.25);
    }

   
    .artist-circle-card {
        border-radius: var(--radius-lg);
    }
    .artist-avatar-wrapper {
        border: 2px solid var(--border-glass);
        transition: var(--transition-smooth);
    }
    .artist-circle-card:hover .artist-avatar-wrapper {
        border-color: #ec4899;
        box-shadow: 0 0 20px rgba(236, 72, 153, 0.3);
        transform: scale(1.03);
    }

    .album-card {
        border-radius: var(--radius-lg);
    }
    .album-card:hover {
        transform: translateY(-4px);
        border-color: rgba(168, 85, 247, 0.3);
    }

    /* Floating Structural Widgets */
    .floating-glass-widget {
        position: absolute;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 16px;
        background: rgba(9, 7, 15, 0.75);
        border: 1px solid var(--border-glass-hover);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border-radius: var(--radius-md);
        box-shadow: var(--shadow-glass);
    }
    .widget-1 { top: 20%; left: -30px; }
    .widget-2 { bottom: 15%; right: -20px; }
    .widget-icon-box {
        width: 32px; height: 32px; border-radius: 8px;
        background: var(--primary-gradient); display: flex;
        align-items: center; justify-content: center; color: #fff; font-size: 0.9rem;
    }


    .master-deck-player {
        position: fixed;
        bottom: 0; left: 0; right: 0;
        z-index: 1050;
        background: rgba(9, 7, 15, 0.95);
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 -10px 40px rgba(0,0,0,0.6);
        padding: 16px 0;
    }
    .btn-action-circle {
        width: 42px; height: 42px;
        border-radius: 50%;
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.08);
        color: #9ca3af;
        display: inline-flex;
        align-items: center; justify-content: center;
        transition: var(--transition-fast);
    }
    .btn-action-circle:hover {
        border-color: #ec4899;
        color: #fff;
        box-shadow: 0 0 12px rgba(236, 72, 153, 0.3);
    }
    
    /* Interactive Hero Framework Elements */
    .hero-wrapper-section {
        position: relative;
        padding: 100px 0 60px 0;
        overflow: hidden;
    }
    .hero-tagline {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(168, 85, 247, 0.1);
        border: 1px solid rgba(168, 85, 247, 0.2);
        padding: 6px 16px;
        border-radius: 30px;
        color: #f3f4f6;
        font-size: 0.85rem;
        font-weight: 500;
        margin-bottom: 24px;
    }
    .btn-pulse-visualizer {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(168, 85, 247, 0.4);
        color: #fff;
        position: relative;
        overflow: hidden;
        transition: var(--transition-smooth);
        box-shadow: 0 0 15px rgba(168, 85, 247, 0.1);
        border-radius: var(--radius-sm);
    }
    .btn-pulse-visualizer:hover {
        background: rgba(168, 85, 247, 0.15);
        color: #a855f7;
        border-color: #a855f7;
        box-shadow: 0 0 25px rgba(168, 85, 247, 0.3);
        transform: translateY(-2px);
    }
    .btn-pulse-visualizer .pulse-ring {
        position: absolute;
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        width: 100%; height: 100%;
        border: 2px solid rgba(236, 72, 153, 0.4);
        border-radius: 6px;
        animation: btnPulse 2s infinite linear;
        opacity: 0; pointer-events: none;
    }
    @keyframes btnPulse {
        0% { width: 100%; height: 100%; opacity: 0.6; }
        100% { width: 115%; height: 135%; opacity: 0; }
    }
    .instrument-showcase-matrix {
        position: relative;
        width: 100%;
        max-width: 520px;
        margin: 0 auto;
    }
    .instrument-neon-glow-back {
        position: absolute;
        width: 80%; height: 80%; top: 10%; left: 10%;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.25) 0%, rgba(168, 85, 247, 0.2) 50%, transparent 100%);
        filter: blur(40px);
        z-index: 1;
        animation: breathGlow 4s infinite ease-in-out;
    }
    .instrument-frame {
        position: relative;
        z-index: 2;
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.12);
        background: linear-gradient(145deg, rgba(20, 16, 35, 0.7) 0%, rgba(9, 7, 15, 0.9) 100%);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        overflow: hidden;
        transform: perspective(800px) rotateY(-8deg) rotateX(4deg);
        transition: transform 0.5s ease;
    }
    .instrument-showcase-matrix:hover .instrument-frame {
        transform: perspective(800px) rotateY(0deg) rotateX(0deg) translateY(-8px);
    }
    .vinyl-record-underlay {
        position: absolute;
        right: -40px; top: 20%;
        width: 220px; height: 220px;
        background: radial-gradient(circle, #09070f 20%, #1e1b2e 40%, #000 70%);
        border: 4px solid rgba(255,255,255,0.05);
        border-radius: 50%;
        z-index: 1;
        box-shadow: 0 10px 30px rgba(0,0,0,0.7);
        animation: spinRecord 12s infinite linear;
    }
    @keyframes spinRecord { 100% { transform: rotate(360deg); } }
    @keyframes breathGlow {
        0%, 100% { transform: scale(1); opacity: 0.8; }
        50% { transform: scale(1.15); opacity: 1; }
    }
</style>
<?php
include 'includes/header.php';
include 'includes/navbar.php';

$trendingTracks = [
    ["title" => "Astral Echoes", "artist" => "Kaelen Voss", "image" => "https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?q=80&w=400&auto=format&fit=crop", "duration" => "3:42", "src" => "https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3", "genre" => "EDM", "lang" => "English"],
    ["title" => "Neon Horizon", "artist" => "Lyra Belacqua", "image" => "https://images.unsplash.com/photo-1514525253161-7a46d19cd819?q=80&w=400&auto=format&fit=crop", "duration" => "4:15", "src" => "https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3", "genre" => "Pop", "lang" => "Punjabi"],
    ["title" => "Midnight Pulse", "artist" => "Zane Paradox", "image" => "https://images.unsplash.com/photo-1498038432885-c6f3f1b912ee?q=80&w=400&auto=format&fit=crop", "duration" => "2:58", "src" => "https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3", "genre" => "Rock", "lang" => "Urdu"],
    ["title" => "Cybernetic Dream", "artist" => "Scythe", "image" => "https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=400&auto=format&fit=crop", "duration" => "3:10", "src" => "https://www.soundhelix.com/examples/mp3/SoundHelix-Song-4.mp3", "genre" => "Hip Hop", "lang" => "Hindi"],
    ["title" => "Solar Flare", "artist" => "Artemis Group", "image" => "https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?q=80&w=400&auto=format&fit=crop", "duration" => "5:01", "src" => "https://www.soundhelix.com/examples/mp3/SoundHelix-Song-5.mp3", "genre" => "Jazz", "lang" => "Arabic"],
    ["title" => "Velvet Shadows", "artist" => "Amara Vance", "image" => "https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=400&auto=format&fit=crop", "duration" => "3:34", "src" => "https://www.soundhelix.com/examples/mp3/SoundHelix-Song-6.mp3", "genre" => "Classical", "lang" => "English"]
];

$featuredArtists = [
    ["name" => "Kaelen Voss", "followers" => "1.2M Followers", "image" => "https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=400&auto=format&fit=crop"],
    ["name" => "Lyra Belacqua", "followers" => "892K Followers", "image" => "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=400&auto=format&fit=crop"],
    ["name" => "Zane Paradox", "followers" => "2.4M Followers", "image" => "https://images.unsplash.com/photo-1501196354995-cbb51c65aaea?q=80&w=400&auto=format&fit=crop"],
    ["name" => "Amara Vance", "followers" => "654K Followers", "image" => "https://images.unsplash.com/photo-1517841905240-472988babdf9?q=80&w=400&auto=format&fit=crop"]
];

$latestAlbums = [
    ["title" => "Subliminal Matrix", "year" => "2026", "image" => "https://images.unsplash.com/photo-1470225620780-dba8ba36b745?q=80&w=500&auto=format&fit=crop"],
    ["title" => "Synthetic Paradox", "year" => "2025", "image" => "https://images.unsplash.com/photo-1518609878373-06d740f60d8b?q=80&w=500&auto=format&fit=crop"],
    ["title" => "Quantum Resonance", "year" => "2026", "image" => "https://images.unsplash.com/photo-1459749411175-04bf5292ceea?q=80&w=500&auto=format&fit=crop"]
];

$genres = ["Pop", "Rock", "Hip Hop", "Jazz", "Classical", "EDM"];
$languages = ["English", "Urdu", "Hindi", "Punjabi", "Arabic"];

?>

<section class="hero-wrapper-section d-flex align-items-center">
    <canvas id="heroParticlesCanvas" class="particle-canvas-layer"></canvas>
    <div class="container position-relative z-index-2">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 text-center text-lg-start scroll-fade-in is-visible">
                <div class="hero-tagline">
                    <i class="fa-solid fa-wand-magic-sparkles text-pink"></i>
                    <span>Next-Gen Audio Synthesis Matrix</span>
                </div>
                <h1 class="hero-title text-white mb-4">
                    Immerse into the <br><span class="gradient-text">Ultimate Dimension</span> of Sound
                </h1>
                <p class="hero-subtitle mb-5 mx-auto mx-lg-0 text-secondary">
                    Discover professional curated spatial tracks, acoustic anomalies, and customized live frequency rendering dashboards designed directly for sonic perfection.
                </p>
                <div class="d-flex flex-sm-row flex-column justify-content-center justify-content-lg-start gap-3">
                    <a href="music.php" class="btn btn-gradient px-4 py-3"><i class="fa-solid fa-bolt me-2"></i>Stream Dynamic Tracks</a>
                    <a href="search.php" class="btn btn-pulse-visualizer px-4 py-3 d-inline-flex align-items-center justify-content-center">
                        <span class="pulse-ring"></span>
                        <i class="fa-solid fa-circle-nodes me-2 text-pink"></i>
                        <span>Launch Matrix Visualizer</span>
                        <i class="fa-solid fa-arrow-right ms-2 font-xs opacity-75"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="instrument-showcase-matrix scroll-fade-in is-visible">
                    <div class="instrument-neon-glow-back"></div>
                    <div class="vinyl-record-underlay d-none d-sm-block"></div>
                    
                    <div class="floating-glass-widget widget-1" style="z-index:3;">
                        <div class="widget-icon-box"><i class="fa-solid fa-sliders"></i></div>
                        <div>
                            <span class="text-white d-block fw-semibold font-sm">8D Audio Engine</span>
                            <small class="text-secondary font-xxs text-uppercase">Matrix Operational</small>
                        </div>
                    </div>

                    <div class="instrument-frame p-2">
                        <img src="https://images.unsplash.com/photo-1598653222000-6b7b7a552625?q=80&w=600&auto=format&fit=crop" alt="Pro Audio Synthesizer Controller console" class="w-100 object-cover d-block rounded-4" style="aspect-ratio: 4/3; min-height:320px;">
                    </div>

                    <div class="floating-glass-widget widget-2" style="z-index:3;">
                        <div class="widget-icon-box"><i class="fa-solid fa-volume-high"></i></div>
                        <div>
                            <span class="text-white d-block fw-semibold font-sm">Acoustic Matrix</span>
                            <small class="text-secondary font-xxs text-uppercase">99.8% Fidelity</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 my-4">
    <div class="container">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end mb-4 pb-2 scroll-fade-in">
            <div>
                <h2 class="section-headline text-white mb-1">Trending Compositions</h2>
                <p class="text-secondary mb-0">High velocity frequencies streaming live from global node aggregates.</p>
            </div>
            <a href="music.php" class="btn btn-outline-gradient btn-sm mt-3 mt-sm-0">View Entire Engine</a>
        </div>
        <div class="row g-4 scroll-fade-in">
            <?php foreach($trendingTracks as $index => $track): ?>
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
                    <div class="track-card native-track-node" 
                         data-idx="<?= $index; ?>"
                         data-src="<?= $track['src']; ?>"
                         data-title="<?= $track['title']; ?>"
                         data-artist="<?= $track['artist']; ?>"
                         data-genre="<?= $track['genre']; ?>"
                         data-lang="<?= $track['lang']; ?>"
                         data-thumb="<?= $track['image']; ?>">
                        <div class="track-image-container">
                            <img src="<?= $track['image']; ?>" alt="<?= $track['title']; ?>" class="track-img">
                            <div class="track-overlay-mask">
                                <button class="track-play-trigger" aria-label="Play Track"><i class="fa-solid fa-play"></i></button>
                            </div>
                        </div>
                        <h4 class="track-title text-white h6 mb-1 text-truncate" style="font-size: 0.95rem; font-weight:600;"><?= $track['title']; ?></h4>
                        <p class="track-artist text-secondary font-sm mb-0 text-truncate" style="font-size: 0.85rem;"><?= $track['artist']; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5 my-4 bg-dark-surface position-relative overflow-hidden" style="border-top: 1px solid var(--border-glass); border-bottom: 1px solid var(--border-glass);">
    <div class="container">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end mb-5 pb-2 scroll-fade-in">
            <div>
                <h2 class="section-headline text-white mb-1">Architectural Sound Maestros</h2>
                <p class="text-secondary mb-0">Meet the multi-dimensional synthesizer designers shifting the audio matrix definitions.</p>
            </div>
            <a href="artist.php" class="btn btn-outline-gradient btn-sm mt-3 mt-sm-0">All Creators</a>
        </div>
        <div class="row g-4 scroll-fade-in">
            <?php foreach($featuredArtists as $artist): ?>
                <div class="col-xl-3 col-sm-6">
                    <div class="artist-circle-card glass-panel p-4 text-center">
                        <div class="artist-avatar-wrapper mx-auto mb-3" style="width: 100px; height: 100px; border-radius: 50%; overflow: hidden;">
                            <img src="<?= $artist['image']; ?>" alt="<?= $artist['name']; ?>" class="w-100 h-100 object-cover">
                        </div>
                        <h4 class="artist-name text-white h5 mb-1" style="font-weight: 600; font-size:1.15rem;"><?= $artist['name']; ?></h4>
                        <p class="artist-followers text-secondary mb-3" style="font-size: 0.85rem;"><?= $artist['followers']; ?></p>
                        <button class="btn btn-outline-gradient btn-sm w-100">Synchronize Frequency</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5 my-4">
    <div class="container">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end mb-4 pb-2 scroll-fade-in">
            <div>
                <h2 class="section-headline text-white mb-1">Fresh Album Manifests</h2>
                <p class="text-secondary mb-0">Deep structural collections mapping holistic sensory paths.</p>
            </div>
            <a href="album.php" class="btn btn-outline-gradient btn-sm mt-3 mt-sm-0">All Albums</a>
        </div>
        <div class="row g-4 scroll-fade-in">
            <?php foreach($latestAlbums as $album): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="album-card glass-panel overflow-hidden h-100">
                        <div class="album-banner-box" style="aspect-ratio: 16/10; overflow: hidden;">
                            <img src="<?= $album['image']; ?>" alt="<?= $album['title']; ?>" class="w-100 h-100 object-cover" style="transition: var(--transition-smooth);">
                        </div>
                        <div class="album-meta-details p-3">
                            <h4 class="album-title-text text-white h5 mb-2" style="font-weight: 600;"><?= $album['title']; ?></h4>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <span class="album-year-stamp text-secondary font-sm" style="font-size: 0.85rem;"><i class="fa-regular fa-calendar me-1"></i> Release Cycle: <?= $album['year']; ?></span>
                                <span class="badge bg-purple-gradient font-xxs text-uppercase px-2 py-1" style="font-size: 0.65rem; border-radius:4px;">Lossless FLAC</span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5 my-4">
    <div class="container">
        <div class="mb-4 pb-2 scroll-fade-in">
            <h2 class="section-headline text-white mb-1">Acoustic Classifications (Genres)</h2>
            <p class="text-secondary mb-0">Navigate through curated architectural style subdivisions. Click to stream category node.</p>
        </div>
        <div class="row g-3 scroll-fade-in">
            <?php foreach($genres as $genre): ?>
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="category-hub-card genre-filter-node position-relative overflow-hidden p-4 rounded text-center border border-secondary border-opacity-10" 
                         style="background: var(--bg-dark-surface); border-radius: var(--radius-md) !important;"
                         data-target-genre="<?= $genre; ?>">
                        <div class="category-overlay-fill position-absolute top-0 start-0 w-100 h-100" style="background: var(--primary-gradient); opacity: 0.03;"></div>
                        <span class="category-title text-white fw-semibold position-relative z-index-2"><i class="fa-solid fa-compact-disc me-2 text-secondary small"></i><?= $genre; ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5 my-4">
    <div class="container">
        <div class="mb-4 pb-2 scroll-fade-in">
            <h2 class="section-headline text-white mb-1">Linguistic Overlays (Languages)</h2>
            <p class="text-secondary mb-0">Isolate localized frequency arrays tailored to structural syntax channels.</p>
        </div>
        <div class="row g-3 scroll-fade-in">
            <?php foreach($languages as $lang): ?>
                <div class="col-md-2 col-sm-4 col-6 flex-grow-1">
                    <div class="category-hub-card lang-filter-node position-relative overflow-hidden p-4 rounded text-center border border-secondary border-opacity-10"
                         style="border-radius: var(--radius-md) !important;"
                         data-target-lang="<?= $lang; ?>">
                        <div class="category-overlay-fill position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(135deg, rgba(236, 72, 153, 0.15) 0%, rgba(9, 7, 15, 0.85) 100%);"></div>
                        <span class="category-title text-white fs-6 fw-semibold position-relative z-index-2"><i class="fa-solid fa-language me-2 text-secondary small"></i><?= $lang; ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="stats-dashboard-panel scroll-fade-in my-5">
    <div class="container">
        <div class="row g-4 glass-panel mx-0 py-5 text-center">
            <div class="col-md-3 col-6">
                <div class="counter-metric-card">
                    <div class="counter-icon-circle mb-2 text-pink fs-3"><i class="fa-solid fa-music"></i></div>
                    <div class="counter-numerical-run text-white display-6 fw-bold" data-target="15000" data-suffix="+">15K+</div>
                    <div class="counter-label-text text-secondary font-sm">Synthesized Tracks</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="counter-metric-card">
                    <div class="counter-icon-circle mb-2 text-purple fs-3"><i class="fa-solid fa-guitar"></i></div>
                    <div class="counter-numerical-run text-white display-6 fw-bold" data-target="420" data-suffix="+">420+</div>
                    <div class="counter-label-text text-secondary font-sm">Sonic Designers</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="counter-metric-card">
                    <div class="counter-icon-circle mb-2 text-pink fs-3"><i class="fa-solid fa-compact-disc"></i></div>
                    <div class="counter-numerical-run text-white display-6 fw-bold" data-target="1800" data-suffix="">1,800</div>
                    <div class="counter-label-text text-secondary font-sm">Holistic Vaults</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="counter-metric-card">
                    <div class="counter-icon-circle mb-2 text-purple fs-3"><i class="fa-solid fa-users"></i></div>
                    <div class="counter-numerical-run text-white display-6 fw-bold" data-target="98000" data-suffix="+">98K+</div>
                    <div class="counter-label-text text-secondary font-sm">Active Nodes</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 my-4">
    <div class="container">
        <div class="newsletter-broadcast-card glass-panel scroll-fade-in p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <h3 class="text-white fw-bold mb-2">Subscribe to the Frequency Stream</h3>
                    <p class="text-secondary mb-0 font-sm" style="font-size: 0.9rem;">Get diagnostic network patch logs, exclusive sonic algorithms, and high fidelity release schedules beamed directly to your data matrix terminal.</p>
                </div>
                <div class="col-lg-6">
                    <form action="#" method="POST" onsubmit="event.preventDefault();" class="newsletter-input-group d-flex gap-2">
                        <input type="email" class="form-control border-secondary text-white" placeholder="Enter security connection node email..." required aria-label="Email Field" style="background: rgba(9, 7, 15, 0.6); border-radius:var(--radius-sm); border: 1px solid var(--border-glass-hover);">
                        <button type="submit" class="btn btn-gradient text-nowrap px-4">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="master-deck-player">
    <div class="container">
        <div class="row align-items-center justify-content-between g-3">
            <div class="col-md-4 col-12 d-flex align-items-center">
                <audio id="global-audio-engine" style="display:none;"></audio>
                <div id="deck-track-thumb" class="me-3" style="width:50px; height:50px; border-radius:8px; background:var(--bg-dark-surface); background-size:cover; background-position:center; display:flex; align-items:center; justify-content:center; border:1px solid var(--border-glass-hover);">
                    <i class="fa-solid fa-compact-disc fa-spin text-purple" id="deck-disc-icon" style="animation-play-state: paused;"></i>
                </div>
                <div>
                    <h6 class="text-white mb-0 text-truncate" id="deck-title-display" style="max-width:220px; font-weight:600;">System Terminal Idle</h6>
                    <small class="text-muted d-block text-truncate" id="deck-artist-display">Select audio vector link</small>
                </div>
            </div>
            <div class="col-md-4 col-12 text-center">
                <div class="d-flex justify-content-center align-items-center gap-3">
                    <button class="btn-action-circle bg-transparent border-0" id="deck-prev-node"><i class="fa-solid fa-backward-step"></i></button>
                    <button class="btn-action-circle" id="deck-play-toggle" style="width:48px; height:48px; background: var(--primary-gradient); color:#fff; border:none;"><i class="fa-solid fa-play"></i></button>
                    <button class="btn-action-circle bg-transparent border-0" id="deck-next-node"><i class="fa-solid fa-forward-step"></i></button>
                </div>
            </div>
            <div class="col-md-3 d-none d-md-block text-end">
                <span class="badge border border-secondary border-opacity-20 px-3 py-2 text-muted bg-dark bg-opacity-40" id="deck-status-codec" style="border-radius:20px; font-weight:500; font-size:0.75rem;">Matrix Standby</span>
            </div>
        </div>
    </div>
</div>

<?php  
include 'includes/footer.php'; 
?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const audioPlayer = document.getElementById('global-audio-engine');
    const playToggleBtn = document.getElementById('deck-play-toggle');
    const titleDisplay = document.getElementById('deck-title-display');
    const artistDisplay = document.getElementById('deck-artist-display');
    const thumbDisplay = document.getElementById('deck-track-thumb');
    const codecDisplay = document.getElementById('deck-status-codec');
    const discIcon = document.getElementById('deck-disc-icon');
    
    const trackNodes = document.querySelectorAll('.native-track-node');
    let currentTrackIdx = -1;

    function playTrackElement(index) {
        if(index < 0 || index >= trackNodes.length) return;
        
        currentTrackIdx = index;
        trackNodes.forEach(node => node.classList.remove('active-playing'));
        
        const activeNode = trackNodes[index];
        activeNode.classList.add('active-playing');
        
        const src = activeNode.getAttribute('data-src');
        const title = activeNode.getAttribute('data-title');
        const artist = activeNode.getAttribute('data-artist');
        const thumb = activeNode.getAttribute('data-thumb');
        const genre = activeNode.getAttribute('data-genre');
        
        titleDisplay.textContent = title;
        artistDisplay.textContent = artist;
        thumbDisplay.style.backgroundImage = `url('${thumb}')`;
        discIcon.style.display = 'none';
        codecDisplay.innerHTML = `<span class="text-pink" style="font-weight:600;">[${genre}] Stream Live</span>`;
        
        audioPlayer.src = src;
        audioPlayer.load();
        audioPlayer.play().then(() => {
            togglePlayUIState(true);
        }).catch(err => console.log('Matrix engine loading error: ', err));
    }

    function togglePlayUIState(isPlaying) {
        const icon = playToggleBtn.querySelector('i');
        if(isPlaying) {
            icon.className = 'fa-solid fa-pause';
            discIcon.style.animationPlayState = 'running';
        } else {
            icon.className = 'fa-solid fa-play';
            discIcon.style.animationPlayState = 'paused';
        }
    }

    trackNodes.forEach((node, idx) => {
        node.addEventListener('click', () => playTrackElement(idx));
    });

    document.querySelectorAll('.genre-filter-node').forEach(genreCard => {
        genreCard.addEventListener('click', function() {
            const targetedGenre = this.getAttribute('data-target-genre');
            let foundMatchIdx = -1;
            for(let i = 0; i < trackNodes.length; i++) {
                if(trackNodes[i].getAttribute('data-genre').toLowerCase() === targetedGenre.toLowerCase()) {
                    foundMatchIdx = i;
                    break;
                }
            }
            if(foundMatchIdx !== -1) {
                playTrackElement(foundMatchIdx);
            } else {
                playTrackElement(0);
            }
        });
    });

    document.querySelectorAll('.lang-filter-node').forEach(langCard => {
        langCard.addEventListener('click', function() {
            const targetedLang = this.getAttribute('data-target-lang');
            let foundMatchIdx = -1;
            for(let i = 0; i < trackNodes.length; i++) {
                if(trackNodes[i].getAttribute('data-lang').toLowerCase() === targetedLang.toLowerCase()) {
                    foundMatchIdx = i;
                    break;
                }
            }
            if(foundMatchIdx !== -1) {
                playTrackElement(foundMatchIdx);
            } else {
                playTrackElement(0);
            }
        });
    });

    playToggleBtn.addEventListener('click', () => {
        if(currentTrackIdx === -1) { playTrackElement(0); return; }
        if(audioPlayer.paused) { audioPlayer.play(); togglePlayUIState(true); } 
        else { audioPlayer.pause(); togglePlayUIState(false); }
    });

    document.getElementById('deck-next-node').addEventListener('click', () => {
        let next = currentTrackIdx + 1;
        if(next >= trackNodes.length) next = 0;
        playTrackElement(next);
    });

    document.getElementById('deck-prev-node').addEventListener('click', () => {
        let prev = currentTrackIdx - 1;
        if(prev < 0) prev = trackNodes.length - 1;
        playTrackElement(prev);
    });

    audioPlayer.addEventListener('ended', () => document.getElementById('deck-next-node').click());
});
</script>