<?php
include 'includes/header.php';
include 'includes/navbar.php';
?>

<style>
    .pulse-glow {
        animation: neonPulse 3s infinite alternate;
    }
    @keyframes neonPulse {
        0% { text-shadow: 0 0 4px rgba(168, 85, 247, 0.4), 0 0 12px rgba(59, 130, 246, 0.2); }
        100% { text-shadow: 0 0 12px rgba(168, 85, 247, 0.8), 0 0 24px rgba(59, 130, 246, 0.6); }
    }


    .architecture-glass-node {
        background-size: cover !important;
        background-position: center !important;
        background-repeat: no-repeat !important;
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.06) !important;
        border-radius: 16px;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
        overflow: hidden;
    }
    .architecture-glass-node:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 40px rgba(168, 85, 247, 0.22);
    }
    
    
    .architecture-glass-node.filter-card:hover {
        border-color: rgba(168, 85, 247, 0.5) !important;
    }
    .architecture-glass-node.pipeline-card:hover {
        border-color: rgba(59, 130, 246, 0.5) !important;
    }
    .architecture-glass-node.layout-card:hover {
        border-color: rgba(236, 72, 153, 0.5) !important;
    }


    .stat-counter {
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.08), rgba(59, 130, 246, 0.08));
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    .stat-counter:hover {
        transform: scale(1.05);
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.15), rgba(59, 130, 246, 0.15));
        border-color: rgba(59, 130, 246, 0.3);
    }

    .reveal-node {
        animation: smoothFadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
    }
    @keyframes smoothFadeUp {
        0% {
            opacity: 0;
            transform: translateY(30px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<section class="py-5 position-relative overflow-hidden d-flex align-items-center" style="min-height: 70vh; background: radial-gradient(circle at 10% 20%, rgba(9, 7, 15, 1) 0%, rgba(15, 11, 30, 0.7) 100%);">
    <div class="container position-relative" style="z-index: 10;">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal-node">
                <span class="badge bg-primary text-uppercase tracking-wider px-3 py-1.5 rounded-pill mb-3" style="background: linear-gradient(135deg, #a855f7, #3b82f6) !important;">System Manifesto</span>
                <h1 class="display-4 text-white fw-bold mb-3"> <span class="gradient-text pulse-glow" style="background: linear-gradient(135deg, #a855f7, #3b82f6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">SOUNDWAVE</span></h1>
                <p class="text-secondary leading-relaxed fs-5">SOUNDWAVE is a high-performance, full-stack multimedia streaming framework designed to unify auditory frequencies and high-fidelity optical data pipelines into a singular glassmorphic ecosystem.</p>
                <div class="d-flex gap-3 pt-2">
                    <a href="music.php" class="btn text-white rounded-pill px-4 py-2.5 fw-bold" style="background: linear-gradient(135deg, #a855f7, #3b82f6);"><i class="fa-solid fa-waveform me-2"></i>Listen Music</a>
                    <a href="video.php" class="btn btn-outline-light rounded-pill px-4 py-2.5 fw-bold">Watch Videos</a>
                </div>
            </div>
            <div class="col-lg-6 text-center reveal-node" style="animation-delay: 0.2s;">
                <div class="position-relative d-inline-block">
                    <div class="position-absolute top-50 start-50 translate-middle rounded-circle opacity-20 blur-xl" style="width: 300px; height: 300px; background: linear-gradient(135deg, #a855f7, #3b82f6);"></div>
                    <img src="https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?q=80&w=600" alt="Soundwave Core" class="img-fluid shadow-lg position-relative" style="max-height: 400px; object-fit: cover; border-radius: 20px; border: 1px solid rgba(255,255,255,0.1); z-index: 10;">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-black bg-opacity-40 border-top border-bottom border-secondary border-opacity-10">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3 col-6 reveal-node" style="animation-delay: 0.1s;">
                <div class="stat-counter p-4">
                    <h3 class="display-6 fw-bold text-white mb-1">12+</h3>
                    <p class="text-muted small text-uppercase tracking-wider mb-0">Regional Channels</p>
                </div>
            </div>
            <div class="col-md-3 col-6 reveal-node" style="animation-delay: 0.2s;">
                <div class="stat-counter p-4">
                    <h3 class="display-6 fw-bold text-info mb-1">&lt; 140ms</h3>
                    <p class="text-muted small text-uppercase tracking-wider mb-0">Buffer Latency</p>
                </div>
            </div>
            <div class="col-md-3 col-6 reveal-node" style="animation-delay: 0.3s;">
                <div class="stat-counter p-4">
                    <h3 class="display-6 fw-bold text-white mb-1">100%</h3>
                    <p class="text-muted small text-uppercase tracking-wider mb-0">Responsive Matrix</p>
                </div>
            </div>
            <div class="col-md-3 col-6 reveal-node" style="animation-delay: 0.4s;">
                <div class="stat-counter p-4">
                    <h3 class="display-6 fw-bold text-danger mb-1" style="color: #ec4899 !important;">24/7</h3>
                    <p class="text-muted small text-uppercase tracking-wider mb-0">Live Production</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5" style="background: radial-gradient(circle at center, rgba(15, 11, 30, 0.4) 0%, rgba(9, 7, 15, 1) 100%);">
    <div class="container">
        <div class="mb-5 text-center reveal-node">
            <h2 class="text-white h3 fw-bold mb-1">The Platform Ecosystem Architecture</h2>
            <p class="text-secondary small">Explore the engine layers driving content sorting, delivery, and interface scaling metrics.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6 reveal-node" style="animation-delay: 0.2s;">
                <div class="p-4 h-100 architecture-glass-node filter-card" style="background: linear-gradient(180deg, rgba(18, 14, 33, 0.88) 0%, rgba(9, 7, 15, 0.98) 100%), url('https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=500');">
                    <h3 class="text-white h5 mb-2">Dynamic Client Filtering</h3>
                    <p class="text-secondary small mb-0">Utilizes direct vanilla JavaScript event routing layers to parse dataset tags instantly. Filter languages, track modules, or genre sectors in real-time without executing database blocking loops.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 reveal-node" style="animation-delay: 0.3s;">
                <div class="p-4 h-100 architecture-glass-node pipeline-card" style="background: linear-gradient(180deg, rgba(18, 14, 33, 0.88) 0%, rgba(9, 7, 15, 0.98) 100%), url('https://images.unsplash.com/photo-1470225620780-dba8ba36b745?q=80&w=500');">
                    <h3 class="text-white h5 mb-2">YouTube Core Pipeline</h3>
                    <p class="text-secondary small mb-0">Direct integration with YouTube's globally balanced streaming CDN architecture via structured query arrays. Safely streams encoded audio/video vectors inside custom web views.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-12 reveal-node" style="animation-delay: 0.4s;">
                <div class="p-4 h-100 architecture-glass-node layout-card" style="background: linear-gradient(180deg, rgba(18, 14, 33, 0.88) 0%, rgba(9, 7, 15, 0.98) 100%), url('https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?q=80&w=500');">
                    <h3 class="text-white h5 mb-2">Modular System Layout</h3>
                    <p class="text-secondary small mb-0">An atomic PHP framework architecture featuring separate, isolated nodes for genres, languages, and searches. Everything hooks directly into a centralized security access terminal wrapper.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>