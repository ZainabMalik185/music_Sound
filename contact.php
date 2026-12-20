<?php
include "db.php"; 
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'includes/header.php';
include 'includes/navbar.php';

$msg = "";

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $st = $conn->prepare("INSERT INTO contacts(name,email,subject,message) VALUES(?,?,?,?)");
    $st->bind_param("ssss",$name,$email,$subject,$message);

    if($st->execute()){
        $msg = "Data Saved Successfully";
    }else{
        $msg = "Error";
    }
}

$review_message = "";
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'submitted') {
        $review_message = "Review Submitted Successfully!";
    } elseif ($_GET['status'] == 'updated') {
        $review_message = "Review Updated Successfully!";
    } elseif ($_GET['status'] == 'empty' || $_GET['status'] == 'missing') {
        $review_message = "Please fill in all required fields.";
    } elseif ($_GET['status'] == 'error' && isset($_GET['msg'])) {
        $review_message = "Error: " . htmlspecialchars($_GET['msg']);
    }
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    .glass-panel {
        background: rgba(18, 14, 33, 0.65);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.07);
        border-radius: 20px;
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        transition: all 0.4s cubic-bezier(0.25, 1, 0.5, 1);
    }
    .form-control:focus {
        background-color: #120e21 !important;
        border-color: #a855f7 !important;
        box-shadow: 0 0 15px rgba(168, 85, 247, 0.3);
        color: #fff;
    }
    .btn-gradient {
        background: linear-gradient(135deg, #a855f7 0%, #ec4899 100%);
        color: #fff;
        border: none;
        transition: all 0.2s ease;
    }
    .btn-gradient:hover {
        background: linear-gradient(135deg, #c084fc 0%, #f472b6 100%);
        box-shadow: 0 0 25px rgba(168, 85, 247, 0.4);
        color: #fff;
    }
    .btn-outline-matrix {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.07);
        color: #9ca3af;
        transition: all 0.2s ease;
    }
    .btn-outline-matrix:hover, .btn-outline-matrix.active-toggle {
        background: rgba(168, 85, 247, 0.15);
        border-color: #a855f7;
        color: #fff;
    }
    .font-xxs { font-size: 0.75rem; }
</style>

<section class="py-5" style="background-color: #09070f; min-height: 85vh;">
    <div class="container">
        
        <div class="mb-5 text-center scroll-fade-in is-visible">
            <h1 class="gradient-text fw-bold display-4">Contact & Feedback</h1>
            <p class="text-secondary">Initiate secure connection vectors or log your terminal data streams.</p>
        </div>

        <div class="row justify-content-center mb-5">
            <div class="col-md-8 text-center">
                <div class="btn-group p-1 glass-panel rounded-pill" role="group">
                    <button type="button" class="btn btn-outline-matrix rounded-pill px-4 py-2 active-toggle" onclick="switchInterface('contact-panel', this)">
                        <i class="fa-solid fa-envelope me-2"></i>Contact Secure
                    </button>
                    <button type="button" class="btn btn-outline-matrix rounded-pill px-4 py-2" onclick="switchInterface('review-panel', this)">
                        <i class="fa-solid fa-comment-dots me-2"></i>Review Stream
                    </button>
                </div>
            </div>
        </div>

        <div class="row g-5 justify-content-center">
            <div class="col-lg-8">
                
                <div id="contact-panel" class="glass-panel p-4 p-md-5 dynamic-interface-panel">
                    <h3 class="text-white fw-bold mb-4">Details</h3>
                    <?php if(!empty($msg)): ?>
                        <div class="alert alert-info bg-dark text-white border-secondary text-center small mb-4">
                            <?php echo $msg; ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="text-secondary font-xxs text-uppercase mb-2">User Name</label>
                                <input type="text" name="name" class="form-control bg-dark text-white border-secondary" placeholder="Enter name..." required>
                            </div>
                            <div class="col-md-6">
                                <label class="text-secondary font-xxs text-uppercase mb-2">Email Address</label>
                                <input type="type" name="email" class="form-control bg-dark text-white border-secondary" placeholder="Enter email..." required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="text-secondary font-xxs text-uppercase mb-2">Vector Objective Topic</label>
                            <input type="text" name="subject" class="form-control bg-dark text-white border-secondary" placeholder="Infrastructure bug, account encryption, streaming logic...">
                        </div>
                        <div class="mb-4">
                            <label class="text-secondary font-xxs text-uppercase mb-2">Message</label>
                            <textarea class="form-control bg-dark text-white border-secondary" name="message" rows="5" placeholder="Compile clear details here..." required></textarea>
                        </div>
                        <button name="submit" type="submit" class="btn btn-gradient w-100 py-3 fw-bold">Submit Matrix</button>
                    </form>
                </div>

              <div id="review-panel" class="glass-panel p-4 p-md-5 dynamic-interface-panel d-none">
    <h3 class="text-white fw-bold mb-2">
        <i class="fa-solid fa-comments text-purple me-2" style="color:#a855f7"></i>Global Feedback Feed
    </h3>
    <p class="text-muted small mb-4">Inject decentralized review logs transparently into our ecosystem data streams.</p>
    
    <?php if(!empty($review_message)): ?>
        <div class="alert alert-info bg-dark text-white border-secondary text-center small mb-4" style="border-left: 5px solid #a855f7;">
            <?php echo $review_message; ?>
        </div>
    <?php endif; ?>

    <form action="process-review.php" method="POST">
        <input type="hidden" name="username" value="<?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : ''; ?>">

        <div class="mb-4">
            <label class="text-secondary font-xxs text-uppercase mb-2">Write Your Review Here</label>
            <textarea class="form-control bg-dark text-white border-secondary" name="review_text" rows="4" placeholder="Compile user review architecture logs..." required></textarea>
        </div>
        
        <div class="row g-2">
            <div class="col-6">
                <button type="submit" name="submit" class="btn btn-gradient w-100 py-3 fw-bold">Submit Review</button>
            </div>
            <div class="col-6">
                <button type="submit" name="update" class="btn btn-outline-matrix w-100 py-3 fw-bold text-white">Update Reviews</button>
            </div>
        </div>
    </form>
</div>

            </div>
        </div>
    </div>
</section>

<script>
function switchInterface(targetId, buttonElement) {
    document.querySelectorAll('.dynamic-interface-panel').forEach(panel => {
        panel.classList.add('d-none');
    });
 
    document.querySelectorAll('.btn-outline-matrix').forEach(btn => {
        btn.classList.remove('active-toggle');
    });
    
    document.getElementById(targetId).classList.remove('d-none');
    buttonElement.classList.add('active-toggle');
}
</script>

<?php include 'includes/footer.php'; ?>