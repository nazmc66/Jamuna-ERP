<?php
session_start();

include 'config/db.php';
include 'config/function.php';
include 'config/access.php';
include 'config/messaging.php';

ua_chat_ensure_schema($conn);

$current_user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
if ($current_user_id < 1) {
    header('Location: logout.php');
    exit;
}

$conversations = ua_chat_conversation_list($conn, $current_user_id);
if (count($conversations) === 0) {
    $partner_id = ua_chat_find_default_partner($conn, $current_user_id);
    $partner = ua_chat_find_user($conn, $partner_id);
    if ($partner) {
        $conversations[] = array(
            'partner_id' => $partner_id,
            'partner_name' => ua_chat_user_display_name($partner),
            'partner_username' => $partner['username'],
            'partner_designation' => $partner['designation'],
            'partner_avatar' => ua_chat_user_avatar($conn, $partner),
            'message_text' => 'Start a new conversation',
            'entry_at' => date('Y-m-d H:i:s'),
            'attachment_name' => '',
            'unread_total' => 0,
            'sender_user_id' => $partner_id
        );
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Messages</title>
    <link rel="apple-touch-icon" href="assets/img/favicon180.png" sizes="180x180">
    <link rel="icon" href="assets/img/favicon32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="assets/img/favicon16.png" sizes="16x16" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/vendor/swiperjs-6.6.2/swiper-bundle.min.css">
    <link href="assets/scss/style.css" rel="stylesheet" id="style">
</head>
<body class="body-scroll theme-pink" data-page="">
    <main class="h-100">
        <header class="header position-fixed header-filled">
            <div class="row">
                <div class="col-auto">
                    <a href="home.php" class="btn btn-light btn-44 btn-rounded">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                </div>
                <div class="col">
                    <div class="logo-small">
                        <img src="assets/img/logo.png" alt="" class="rounded-circle" />
                        <h5>Messages<br /><span class="text-secondary fw-light">Recent conversations</span></h5>
                    </div>
                </div>
                <div class="col-auto">
                    <a href="profile.php" target="_self" class="btn btn-light btn-44 btn-rounded">
                        <i class="bi bi-person-circle"></i>
                    </a>
                </div>
            </div>
        </header>

        <div class="main-container container top-20">
            <div class="row">
                <div class="col-12 px-0">
                    <div class="list-group list-group-flush rounded-0 bg-none">
                        <?php foreach ($conversations as $conversation) { ?>
                            <?php
                            $preview_text = trim($conversation['message_text']);
                            if ($preview_text === '' && !empty($conversation['attachment_name'])) {
                                $preview_text = 'Attachment: '.$conversation['attachment_name'];
                            } elseif ($preview_text === '') {
                                $preview_text = 'No message yet';
                            }
                            ?>
                            <a href="message.php?partner_id=<?=(int)$conversation['partner_id']?>" class="list-group-item">
                                <div class="row">
                                    <div class="col-auto">
                                        <div class="avatar avatar-50 rounded-15 p-0 shadow-sm bg-white">
                                            <img src="<?=htmlspecialchars($conversation['partner_avatar'])?>" alt="<?=htmlspecialchars($conversation['partner_name'])?>" onerror="this.onerror=null;this.src='assets/img/user1.jpg';" />
                                        </div>
                                    </div>
                                    <div class="col align-self-center">
                                        <p class="mb-0">
                                            <?=htmlspecialchars($conversation['partner_name'])?>
                                            <span class="float-end size-12 text-muted"><?=htmlspecialchars(ua_chat_time_ago($conversation['entry_at']))?></span>
                                        </p>
                                        <p class="text-secondary mb-0">
                                            <?php if ((int)$conversation['unread_total'] > 0) { ?>
                                                <span class="badge bg-primary rounded-pill me-1"><?=(int)$conversation['unread_total']?></span>
                                            <?php } else { ?>
                                                <i class="bi bi-check-all text-primary"></i>
                                            <?php } ?>
                                            <?=htmlspecialchars($preview_text)?>
                                        </p>
                                    </div>
                                </div>
                            </a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="assets/js/jquery-3.3.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/vendor/bootstrap-5/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/color-scheme.js"></script>
    <script src="assets/js/pwa-services.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>
