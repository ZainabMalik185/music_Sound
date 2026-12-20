<?php

$genreDatabase = [
    "synthwave" => [
        [
            "title" => "Kavinsky - Nightcall (Drive Soundtrack)", 
            "artist" => "Kavinsky", 
            "thumbnail" => "https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?q=80&w=400", 
            "duration" => "4:19", 
            "youtube_id" => "MV_3Dpw-BRY"
        ],
        [
            "title" => "The Weeknd - Blinding Lights (Official)", 
            "artist" => "The Weeknd", 
            "thumbnail" => "https://images.unsplash.com/photo-1514525253161-7a46d19cd819?q=80&w=400", 
            "duration" => "4:22", 
            "youtube_id" => "4NRXx6U8ABQ"
        ]
    ],
    "lo-fi" => [
        [
            "title" => "Lofi Hip Hop Radio - Beats to Relax/Study to", 
            "artist" => "Lofi Girl", 
            "thumbnail" => "https://images.unsplash.com/photo-1518609878373-06d740f60d8b?q=80&w=400", 
            "duration" => "Live Stream", 
            "youtube_id" => "jfKfPfyJRdk"
        ],
        [
            "title" => "The xx - Intro (Ambient Studio Cut)", 
            "artist" => "The xx", 
            "thumbnail" => "https://images.unsplash.com/photo-1498038432885-c6f3f1b912ee?q=80&w=400", 
            "duration" => "2:08", 
            "youtube_id" => "AZ1pHmL56JM"
        ]
    ],
    "cyber-pop" => [
        [
            "title" => "Daft Punk - Instant Crush ft. Julian Casablancas", 
            "artist" => "Daft Punk", 
            "thumbnail" => "https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?q=80&w=400", 
            "duration" => "5:39", 
            "youtube_id" => "a5uQMwRMHcs"
        ],
        [
            "title" => "M83 - Midnight City (Official Video)", 
            "artist" => "M83", 
            "thumbnail" => "https://images.unsplash.com/photo-1470225620780-dba8ba36b745?q=80&w=400", 
            "duration" => "4:04", 
            "youtube_id" => "dX3k_BfkfQA"
        ]
    ],
    "rock" => [
        [
            "title" => "Linkin Park - In The End (Official HD Video)", 
            "artist" => "Linkin Park", 
            "thumbnail" => "https://images.unsplash.com/photo-1459749411175-04bf5292ceea?q=80&w=400", 
            "duration" => "3:39", 
            "youtube_id" => "eVTXPUF4Oz4"
        ],
        [
            "title" => "Queen - Another One Bites The Dust", 
            "artist" => "Queen", 
            "thumbnail" => "https://images.unsplash.com/photo-1465847899084-d164df4dedc6?q=80&w=400", 
            "duration" => "3:35", 
            "youtube_id" => "rY0WxgSXdEE"
        ]
    ]
];

include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="py-5" style="min-height: calc(100vh - 120px);">
    <div class="container">
        
        <div class="mb-5 text-center scroll-fade-in is-visible">
    <h2 class="section-headline text-white mb-1">Genre Spectrum <span class="gradient-text">Filters</span></h2>
    <p class="section-subtitle mx-auto text-center" style="max-width: 500px;">Isolate and sort tracks dynamically using tactical acoustic classifications.</p>
</div>

        <div class="d-flex justify-content-center flex-wrap gap-3 mb-5 scroll-fade-in is-visible">
            <button class="btn btn-outline-gradient rounded-pill px-4 genre-filter-btn active" data-target-genre="all">
                <i class="fa-solid fa-layer-group me-2"></i>All Frequencies
            </button>
            <button class="btn btn-outline-gradient rounded-pill px-4 genre-filter-btn" data-target-genre="synthwave">
                Synthwave
            </button>
            <button class="btn btn-outline-gradient rounded-pill px-4 genre-filter-btn" data-target-genre="lo-fi">
                Lo-Fi Ambient
            </button>
            <button class="btn btn-outline-gradient rounded-pill px-4 genre-filter-btn" data-target-genre="cyber-pop">
                Cyber-Pop
            </button>
            <button class="btn btn-outline-gradient rounded-pill px-4 genre-filter-btn" data-target-genre="rock">
                Rock / Alternative
            </button>
        </div>

        <div class="row g-4 scroll-fade-in is-visible" id="genreOutputGrid">
            <?php foreach($genreDatabase as $genreKey => $tracks): ?>
                <?php foreach($tracks as $track): ?>
                    <div class="col-xl-3 col-lg-4 col-md-6 genre-track-card" data-genre="<?= $genreKey; ?>">
                        <div class="album-card h-100 genre-interactive-node" 
                             style="cursor: pointer;"
                             data-youtube-id="<?= $track['youtube_id']; ?>" 
                             data-track-title="<?= htmlspecialchars($track['title']); ?>">
                            
                            <div class="album-banner-box position-relative style-container-aspect" style="aspect-ratio: 16/9; overflow: hidden;">
                                <img src="<?= $track['thumbnail']; ?>" alt="<?= $track['title']; ?>" class="w-100 h-100 object-cover transition-fast">
                                <div class="track-overlay-mask d-flex align-items-center justify-content-center">
                                    <button class="track-play-trigger bg-pink text-white border-0 transition-fast" style="width:55px; height:55px; border-radius:50%;" aria-label="Stream Track">
                                        <i class="fa-solid fa-play fs-5 ms-1"></i>
                                    </button>
                                </div>
                                <span class="position-absolute bottom-0 end-0 bg-dark bg-opacity-75 text-white font-xxs px-2 py-1 m-2 rounded-sm" style="backdrop-filter: blur(4px); font-size: 0.75rem;">
                                    <?= $track['duration']; ?>
                                </span>
                            </div>
                            
                            <div class="album-meta-details p-3">
                                <span class="badge bg-purple-gradient font-xxs text-uppercase mb-2 px-2 py-0.5" style="font-size: 0.65rem;">
                                    <?= $genreKey; ?>
                                </span>
                                <h4 class="text-white h6 mb-1 text-truncate fw-semibold"><?= $track['title']; ?></h4>
                                <p class="text-secondary font-sm mb-0"><?= $track['artist']; ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<div class="modal fade" id="genrePlaybackModal" tabindex="-1" aria-labelledby="genrePlaybackModalLabel" aria-hidden="true" style="background: rgba(9, 7, 15, 0.85); backdrop-filter: blur(10px);">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border border-secondary border-opacity-10 bg-dark text-white shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header border-bottom border-secondary border-opacity-10 d-flex justify-content-between align-items-center bg-dark p-3">
                <h5 class="modal-title h6 text-truncate text-white" id="genrePlaybackModalLabel">System Video Stream</h5>
                <button type="button" class="btn-close btn-close-white font-sm shadow-none" data-bs-dismiss="modal" aria-label="Disconnect Terminal" style="background-size: 40%;"></button>
            </div>
            <div class="modal-body p-0 bg-black position-relative" style="aspect-ratio: 16/9;">
                <iframe id="modalGenreIframe" class="w-100 h-100 position-absolute top-0 start-0" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>