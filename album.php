<?php

$albumDatabase = [
    [
        "title" => "Starboy",
        "artist" => "The Weeknd",
        "thumbnail" => "https://images.unsplash.com/photo-1514525253161-7a46d19cd819?q=80&w=400",
        "year" => "2026",
        "youtube_id" => "34Na4j8AVgA"
    ],
    [
        "title" => "Get Lucky",
        "artist" => "Daft Punk ft. Pharrell",
        "thumbnail" => "https://images.unsplash.com/photo-1498038432885-c6f3f1b912ee?q=80&w=400",
        "year" => "2026",
        "youtube_id" => "5NV6Rdv1a3I"
    ],
    [
        "title" => "As It Was",
        "artist" => "Harry Styles",
        "thumbnail" => "https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=400",
        "year" => "2026",
        "youtube_id" => "H5v3kku4y6Q"
    ],
    [
        "title" => "Stay",
        "artist" => "The Kid LAROI & Justin Bieber",
        "thumbnail" => "https://images.unsplash.com/photo-1459749411175-04bf5292ceea?q=80&w=400",
        "year" => "2026",
        "youtube_id" => "kTJczUoc26U"
    ],
    [
        "title" => "Flowers",
        "artist" => "Miley Cyrus",
        "thumbnail" => "https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?q=80&w=400",
        "year" => "2026",
        "youtube_id" => "G7KNmW9a75Y"
    ],
    [
        "title" => "Bad Habits",
        "artist" => "Ed Sheeran",
        "thumbnail" => "https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?q=80&w=400",
        "year" => "2026",
        "youtube_id" => "orJSJGHjBLI"
    ],
    [
        "title" => "Save Your Tears",
        "artist" => "The Weeknd",
        "thumbnail" => "https://images.unsplash.com/photo-1470225620780-dba8ba36b745?q=80&w=400",
        "year" => "2026",
        "youtube_id" => "XXYlFuWEuKI"
    ],
    [
        "title" => "Levitating",
        "artist" => "Dua Lipa",
        "thumbnail" => "https://images.unsplash.com/photo-1518609878373-06d740f60d8b?q=80&w=400",
        "year" => "2026",
        "youtube_id" => "TUVcZfQe-Kw"
    ],
    [
        "title" => "Dynamite",
        "artist" => "BTS",
        "thumbnail" => "https://images.unsplash.com/photo-1465847899084-d164df4dedc6?q=80&w=400",
        "year" => "2026",
        "youtube_id" => "gdZLi9oWNZg"
    ],
    [
        "title" => "Peaches",
        "artist" => "Justin Bieber ft. Daniel Caesar",
        "thumbnail" => "https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?q=80&w=400",
        "year" => "2026",
        "youtube_id" => "tQ0yjYUFKAE"
    ]
];

include 'includes/header.php';
include 'includes/navbar.php';
?>

<style>
    .album-card-node {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .album-card-node:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.07);
        border-color: rgba(168, 85, 247, 0.3);
        box-shadow: 0 12px 24px rgba(168, 85, 247, 0.1);
    }
    .album-banner-box {
        position: relative;
        width: 100%;
        aspect-ratio: 1 / 1;
        border-radius: 8px;
        overflow: hidden;
        background: #12101a;
    }
    .album-banner-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .album-card-node:hover .album-banner-box img {
        transform: scale(1.06);
    }
    .play-overlay-btn {
        background: #a855f7;
        color: white;
        border: none;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        opacity: 0;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -30%);
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(168, 85, 247, 0.4);
    }
    .album-card-node:hover .play-overlay-btn {
        opacity: 1;
        transform: translate(-50%, -50%);
    }
    .album-meta-details {
        margin-top: auto;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    #systemAudioDeck {
        background: rgba(15, 11, 28, 0.85);
        backdrop-filter: blur(15px);
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 -10px 30px rgba(0, 0, 0, 0.5);
        transform: translateY(100%);
        transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        z-index: 9999;
    }
    #systemAudioDeck.deck-active {
        transform: translateY(0);
    }
</style>

<section class="py-5" style="min-height: calc(100vh - 120px); background: #09070f;">
    <div class="container mb-5">
        
        <div class="mb-5 text-center">
            <h2 class="text-white fw-bold mb-1">New Releases <span style="background: linear-gradient(135deg, #a855f7, #3b82f6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Albums</span></h2>
            <p class="text-secondary small">Deploy live streaming audio layers directly from our premium database matrix modules.</p>
        </div>

        <div class="row g-4 d-flex align-items-stretch">
            <?php foreach($albumDatabase as $track): ?>
                <div class="col-xl-2 col-lg-3 col-md-4 col-6 d-flex">
                    <div class="album-card-node p-3 audio-trigger-node flex-fill" 
                         style="cursor: pointer;"
                         data-youtube-id="<?= $track['youtube_id']; ?>"
                         data-track-title="<?= htmlspecialchars($track['title']); ?>"
                         data-track-artist="<?= htmlspecialchars($track['artist']); ?>"
                         data-track-thumb="<?= $track['thumbnail']; ?>">
                        
                        <div class="album-banner-box mb-3">
                            <img src="<?= $track['thumbnail']; ?>" alt="<?= $track['title']; ?>">
                            
                            <button class="play-overlay-btn d-flex align-items-center justify-content-center" aria-label="Stream Audio Feed">
                                <i class="fa-solid fa-play fs-6 ms-0.5"></i>
                            </button>
                        </div>
                        
                        <div class="album-meta-details">
                            <h4 class="text-white h6 mb-0 text-truncate fw-semibold" style="font-size: 0.9rem;"><?= $track['title']; ?></h4>
                            <p class="text-secondary small text-truncate mb-0" style="font-size: 0.75rem;"><?= $track['artist']; ?></p>
                            <div>
                                <span class="badge bg-dark border border-secondary ..."><?= $track['year']; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<div id="systemAudioDeck" class="position-fixed bottom-0 start-0 w-100 py-3">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3" style="min-width: 240px; max-width: 320px;">
                <img id="deckTrackThumb" src="" alt="Cover" class="rounded" style="width: 50px; height: 50px; object-fit: cover; border: 1px solid rgba(255,255,255,0.1);">
                <div class="text-truncate">
                    <h5 id="deckTrackTitle" class="text-white h6 text-truncate mb-0" style="font-size: 0.9rem;">Track Title</h5>
                    <p id="deckTrackArtist" class="text-secondary small text-truncate mb-0" style="font-size: 0.75rem;">Artist Name</p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="badge text-success tracking-wider border border-success border-opacity-20 px-3 py-1.5 font-monospace" style="background: rgba(40, 167, 69, 0.08); font-size: 0.75rem;">
                    <i class="fa-solid fa-signal-stream me-2 animate-pulse text-success"></i>AUDIO PIPELINE ACTIVE
                </span>
            </div>

            <div>
                <button type="button" id="closeAudioDeckBtn" class="btn btn-outline-secondary btn-sm rounded-pill px-3 text-white" style="font-size: 0.75rem;">
                    <i class="fa-solid fa-power-off me-1 text-danger"></i> Disconnect
                </button>
            </div>
        </div>
    </div>
</div>

<div class="d-none">
    <iframe id="hiddenAudioEngine" src="" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const audioNodes = document.querySelectorAll('.audio-trigger-node');
    const audioDeck = document.getElementById('systemAudioDeck');
    const audioEngine = document.getElementById('hiddenAudioEngine');
    const closeDeckBtn = document.getElementById('closeAudioDeckBtn');

    const deckThumb = document.getElementById('deckTrackThumb');
    const deckTitle = document.getElementById('deckTrackTitle');
    const deckArtist = document.getElementById('deckTrackArtist');

    if (audioNodes.length > 0 && audioEngine && audioDeck) {
        audioNodes.forEach(node => {
            node.addEventListener('click', function () {
                const youtubeId = this.getAttribute('data-youtube-id');
                const title = this.getAttribute('data-track-title');
                const artist = this.getAttribute('data-track-artist');
                const thumb = this.getAttribute('data-track-thumb');

                if (youtubeId) {
                    const secureStreamUrl = `https://www.youtube.com/embed/${youtubeId}?autoplay=1&controls=0&modestbranding=1&rel=0`;
                    audioEngine.setAttribute('src', secureStreamUrl);

                    deckThumb.setAttribute('src', thumb);
                    deckTitle.textContent = title;
                    deckArtist.textContent = artist;
                    audioDeck.classList.add('deck-active');
                }
            });
        });

        closeDeckBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            audioEngine.setAttribute('src', '');
            audioDeck.classList.remove('deck-active');
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>