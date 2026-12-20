<?php

$artistDatabase = [
    "the-weeknd" => [
        "name" => "The Weeknd",
        "avatar" => "https://images.unsplash.com/photo-1514525253161-7a46d19cd819?q=80&w=400",
        "genre" => "R&B / Cyber-Pop",
        "tracks" => [
            ["title" => "Blinding Lights", "duration" => "4:22", "youtube_id" => "4NRXx6U8ABQ"],
            ["title" => "Starboy", "duration" => "4:33", "youtube_id" => "34Na4j8AVgA"],
            ["title" => "Save Your Tears", "duration" => "4:08", "youtube_id" => "XXYlFuWEuKI"]
        ]
    ],
    "daft-punk" => [
        "name" => "Daft Punk",
        "avatar" => "https://images.unsplash.com/photo-1498038432885-c6f3f1b912ee?q=80&w=400",
        "genre" => "Electronic / Synthwave",
        "tracks" => [
            ["title" => "Instant Crush ft. Julian Casablancas", "duration" => "5:39", "youtube_id" => "a5uQMwRMHcs"],
            ["title" => "Get Lucky ft. Pharrell Williams", "duration" => "4:08", "youtube_id" => "5NV6Rdv1a3I"],
            ["title" => "One More Time", "duration" => "5:20", "youtube_id" => "FGBhQbmPwH8"]
        ]
    ],
    "billie-eilish" => [
        "name" => "Billie Eilish",
        "avatar" => "https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=400",
        "genre" => "Alternative Pop",
        "tracks" => [
            ["title" => "Ocean Eyes", "duration" => "3:16", "youtube_id" => "viImf5YwBCs"],
            ["title" => "Bad Guy", "duration" => "3:14", "youtube_id" => "DyDfgMOUwCI"],
            ["title" => "Everything I Wanted", "duration" => "4:05", "youtube_id" => "EgBJmlPo8Xw"]
        ]
    ],
    "bruno-mars" => [
        "name" => "Bruno Mars",
        "avatar" => "https://images.unsplash.com/photo-1459749411175-04bf5292ceea?q=80&w=400",
        "genre" => "Funk / Pop / Soul",
        "tracks" => [
            ["title" => "24K Magic", "duration" => "3:46", "youtube_id" => "UqyT8IEBkvY"],
            ["title" => "Locked Out Of Heaven", "duration" => "3:55", "youtube_id" => "e-fAup29cUc"],
            ["title" => "That's What I Like", "duration" => "3:30", "youtube_id" => "kJQP7kiw5Fk"]
        ]
    ],
    "dua-lipa" => [
        "name" => "Dua Lipa",
        "avatar" => "https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?q=80&w=400",
        "genre" => "Nu-Disco / Dance Pop",
        "tracks" => [
            ["title" => "Levitating", "duration" => "3:23", "youtube_id" => "TUVcZfQe-Kw"],
            ["title" => "Don't Start Now", "duration" => "3:01", "youtube_id" => "oygrmJFKYZY"],
            ["title" => "Physical", "duration" => "3:13", "youtube_id" => "9HDEHj2yzew"]
        ]
    ],
    "post-malone" => [
        "name" => "Post Malone",
        "avatar" => "https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?q=80&w=400",
        "genre" => "Hip Hop / Pop Rock",
        "tracks" => [
            ["title" => "Circles", "duration" => "3:34", "youtube_id" => "wXhTHyIgQ_U"],
            ["title" => "Sunflower ft. Swae Lee", "duration" => "2:41", "youtube_id" => "ApXoWvfEYVU"],
            ["title" => "Congratulations", "duration" => "3:40", "youtube_id" => "SC4xMk98Pdc"]
        ]
    ]
];

include 'includes/header.php';
include 'includes/navbar.php';
?>

<style>
    .artist-profile-box {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 16px;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .artist-profile-box:hover {
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(168, 85, 247, 0.25);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
    }
    .avatar-wrapper img {
        transition: transform 0.4s ease;
    }
    .artist-profile-box:hover .avatar-wrapper img {
        transform: scale(1.05);
    }
    .system-track-row {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.03);
        border-radius: 8px;
        transition: all 0.25s ease;
        cursor: pointer;
    }
    .system-track-row:hover {
        background: rgba(168, 85, 247, 0.1);
        border-color: rgba(168, 85, 247, 0.3);
        transform: translateX(4px);
    }
    
    #artistAudioDeck {
        background: rgba(15, 11, 28, 0.85);
        backdrop-filter: blur(15px);
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 -10px 30px rgba(0, 0, 0, 0.5);
        transform: translateY(100%);
        transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        z-index: 9999;
    }
    #artistAudioDeck.deck-active {
        transform: translateY(0);
    }
</style>

<section class="py-5" style="min-height: calc(100vh - 120px); background: #09070f;">
    <div class="container mb-5">
        
        <div class="mb-5 text-center">
            <h2 class="text-white fw-bold mb-1">Verified <span style="background: linear-gradient(135deg, #a855f7, #3b82f6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Artists</span></h2>
            <p class="text-secondary small">Select an artist identity matrix to initialize individual dynamic audio playback hooks.</p>
        </div>

        <div class="row g-4">
            <?php foreach($artistDatabase as $key => $artist): ?>
                <div class="col-xl-4 col-md-6">
                    <div class="artist-profile-box p-4 h-100 d-flex flex-column">
                        
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="avatar-wrapper rounded-circle overflow-hidden" style="width: 70px; height: 70px; border: 2px solid rgba(168, 85, 247, 0.4); background: #12101a;">
                                <img src="<?= $artist['avatar']; ?>" alt="<?= $artist['name']; ?>" class="w-100 h-100 object-cover">
                            </div>
                            <div>
                                <h3 class="text-white h5 mb-0 fw-semibold"><?= $artist['name']; ?></h3>
                                <p class="text-muted small mb-0" style="font-size: 0.8rem;"><i class="fa-solid fa-music me-1 text-info"></i> <?= $artist['genre']; ?></p>
                            </div>
                        </div>

                        <div class="artist-tracklist-container mt-auto">
                            <p class="text-secondary font-monospace tracking-wider text-uppercase mb-2" style="font-size: 0.65rem;">Top Core Releases</p>
                            <div class="d-flex flex-column gap-2">
                                <?php foreach($artist['tracks'] as $index => $track): ?>
                                    <div class="system-track-row p-2.5 px-3 d-flex align-items-center justify-content-between artist-audio-trigger"
                                         data-youtube-id="<?= $track['youtube_id']; ?>"
                                         data-track-title="<?= htmlspecialchars($track['title']); ?>"
                                         data-artist-name="<?= htmlspecialchars($artist['name']); ?>"
                                         data-artist-avatar="<?= $artist['avatar']; ?>">
                                        
                                        <div class="d-flex align-items-center gap-3 text-truncate">
                                            <span class="text-muted font-monospace small" style="font-size: 0.75rem;"><?= sprintf("%02d", $index + 1); ?></span>
                                            <h4 class="text-white-50 small mb-0 text-truncate fw-normal" style="font-size: 0.85rem;"><?= $track['title']; ?></h4>
                                        </div>
                                        <span class="text-muted small font-monospace" style="font-size: 0.75rem;"><i class="fa-solid fa-play font-xxs me-1 opacity-20"></i><?= $track['duration']; ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<div id="artistAudioDeck" class="position-fixed bottom-0 start-0 w-100 py-3">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3" style="min-width: 240px; max-width: 320px;">
                <img id="artistDeckAvatar" src="" alt="Avatar" class="rounded-circle object-cover" style="width: 50px; height: 50px; border: 2px solid rgba(168, 85, 247, 0.4);">
                <div class="text-truncate">
                    <h5 id="artistDeckTitle" class="text-white h6 text-truncate mb-0" style="font-size: 0.9rem;">Track Title</h5>
                    <p id="artistDeckName" class="text-secondary small text-truncate mb-0" style="font-size: 0.75rem;">Artist Name</p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="badge text-info tracking-wider border border-info border-opacity-20 px-3 py-1.5 font-monospace" style="background: rgba(59, 130, 246, 0.08); font-size: 0.75rem;">
                    <i class="fa-solid fa-wave-sine me-2 animate-pulse text-info"></i>STREAM MATRIX ROUTED
                </span>
            </div>

            <div>
                <button type="button" id="killArtistDeckBtn" class="btn btn-outline-secondary btn-sm rounded-pill px-3 text-white" style="font-size: 0.75rem;">
                    <i class="fa-solid fa-power-off me-1 text-danger"></i> Disconnect
                </button>
            </div>
        </div>
    </div>
</div>

<div class="d-none">
    <iframe id="artistAudioSandboxEngine" src="" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const trackTriggerRows = document.querySelectorAll('.artist-audio-trigger');
    const audioDeck = document.getElementById('artistAudioDeck');
    const sandboxEngine = document.getElementById('artistAudioSandboxEngine');
    const closeDeckBtn = document.getElementById('killArtistDeckBtn');

    // Deck Interface DOM Targets
    const deckAvatar = document.getElementById('artistDeckAvatar');
    const deckTitle = document.getElementById('artistDeckTitle');
    const deckArtist = document.getElementById('artistDeckName');

    if (trackTriggerRows.length > 0 && sandboxEngine && audioDeck) {
        trackTriggerRows.forEach(row => {
            row.addEventListener('click', function () {
                const youtubeId = this.getAttribute('data-youtube-id');
                const title = this.getAttribute('data-track-title');
                const artist = this.getAttribute('data-artist-name');
                const avatar = this.getAttribute('data-artist-avatar');

                if (youtubeId) {
                    
                    const engineStreamUrl = `https://www.youtube.com/embed/${youtubeId}?autoplay=1&controls=0&modestbranding=1&rel=0`;
                    
        
                    sandboxEngine.setAttribute('src', engineStreamUrl);

                    deckAvatar.setAttribute('src', avatar);
                    deckTitle.textContent = title;
                    deckArtist.textContent = artist;

                  
                    audioDeck.classList.add('deck-active');
                }
            });
        });

       
        closeDeckBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            sandboxEngine.setAttribute('src', '');
            audioDeck.classList.remove('deck-active');
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>