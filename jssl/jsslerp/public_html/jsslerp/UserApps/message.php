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

function ua_message_json($data) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

function ua_render_message_html($message, $current_user_id) {
    $is_self = ((int)$message['sender_user_id'] === (int)$current_user_id);
    $wrapper_class = $is_self ? 'right-chat' : 'left-chat';
    $time_class = $is_self ? 'text-end' : '';
    $text = trim($message['message_text']);
    $html = '<div class="row no-margin '.$wrapper_class.' dynamic-chat-message" data-message-id="'.(int)$message['id'].'">';
    $html .= '<div class="col-12"><div class="chat-block"><div class="row"><div class="col">';

    if (!empty($message['attachment_path'])) {
        $attachment_url = htmlspecialchars($message['attachment_path']);
        $attachment_name = htmlspecialchars($message['attachment_name']);
        $attachment_mime = $message['attachment_mime'];
        if (strpos($attachment_mime, 'image/') === 0) {
            $html .= '<div class="mw-100 position-relative mb-2 figure">';
            $html .= '<a href="'.$attachment_url.'" target="_blank"><img src="'.$attachment_url.'" alt="'.$attachment_name.'" class="mw-100 rounded-15"></a>';
            $html .= '</div>';
        } else {
            $html .= '<a class="chat-file-pill mb-2" href="'.$attachment_url.'" target="_blank"><i class="bi bi-paperclip"></i><span>'.$attachment_name.'</span></a>';
        }
    }

    if ($text !== '') {
        $html .= '<div>'.nl2br(htmlspecialchars($text)).'</div>';
    }

    $html .= '</div></div></div></div>';
    $html .= '<div class="col-12 '.$time_class.'"><p class="text-secondary small time">';
    $html .= '<i class="bi '.($is_self ? 'bi-check-all text-primary' : 'bi-check').'"></i> '.htmlspecialchars(ua_chat_format_time($message['entry_at']));
    $html .= '</p></div></div>';

    return $html;
}

$partner_id = isset($_REQUEST['partner_id']) ? (int)$_REQUEST['partner_id'] : 0;
if ($partner_id < 1) {
    $partner_id = ua_chat_find_default_partner($conn, $current_user_id);
}

if (isset($_GET['ajax']) && $_GET['ajax'] === 'fetch') {
    ua_chat_mark_read($conn, $current_user_id, $partner_id);
    $messages = ua_chat_get_messages($conn, $current_user_id, $partner_id, 300);
    $payload = array();
    foreach ($messages as $message) {
        $payload[] = array(
            'id' => (int)$message['id'],
            'html' => ua_render_message_html($message, $current_user_id)
        );
    }
    ua_message_json(array('success' => true, 'messages' => $payload));
}

if (isset($_GET['ajax']) && $_GET['ajax'] === 'send') {
    $attachment = array();
    if (!empty($_FILES['attachment']['name'])) {
        $attachment = ua_chat_store_attachment($_FILES['attachment']);
    }
    $message_text = isset($_POST['message']) ? $_POST['message'] : '';
    $saved = ua_chat_send_message($conn, $current_user_id, $partner_id, $message_text, $attachment);
    if (!$saved) {
        ua_message_json(array('success' => false, 'message' => 'Message could not be sent.'));
    }

    $last_id = mysqli_insert_id($conn);
    $result = mysqli_query($conn, "SELECT * FROM user_app_messages WHERE id='".(int)$last_id."' LIMIT 1");
    $message = $result ? mysqli_fetch_assoc($result) : null;

    ua_message_json(array(
        'success' => true,
        'message_html' => $message ? ua_render_message_html($message, $current_user_id) : '',
        'message_id' => $message ? (int)$message['id'] : 0
    ));
}

$partner = ua_chat_find_user($conn, $partner_id);
if (!$partner) {
    $partner_id = ua_chat_find_default_partner($conn, $current_user_id);
    $partner = ua_chat_find_user($conn, $partner_id);
}

$partner_name = ua_chat_user_display_name($partner);
$partner_avatar = ua_chat_user_avatar($conn, $partner);
$partner_designation = $partner && !empty($partner['designation']) ? $partner['designation'] : 'Support';

ua_chat_mark_read($conn, $current_user_id, $partner_id);
$messages = ua_chat_get_messages($conn, $current_user_id, $partner_id, 300);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?=htmlspecialchars($partner_name)?> | Messages</title>
    <link rel="apple-touch-icon" href="assets/img/favicon180.png" sizes="180x180">
    <link rel="icon" href="assets/img/favicon32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="assets/img/favicon16.png" sizes="16x16" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/vendor/swiperjs-6.6.2/swiper-bundle.min.css">
    <link href="assets/scss/style.css" rel="stylesheet" id="style">
    <style>
    .chat-header-meta { line-height: 1.2; }
    .chat-header-meta .name { font-weight: 600; font-size: 15px; margin: 0; }
    .chat-header-meta .role { font-size: 12px; color: #7b8798; margin: 0; }
    .chat-file-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 12px;
        border-radius: 14px;
        background: rgba(255,255,255,0.16);
        color: inherit;
        font-size: 13px;
        text-decoration: none;
    }
    .chat-file-pill i { font-size: 16px; }
    .chat-attachment-preview {
        margin-top: 10px;
        padding: 10px 12px;
        border: 1px solid rgba(39, 86, 150, 0.16);
        background: #eef5ff;
        border-radius: 14px;
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .chat-attachment-preview.active { display: flex; }
    .chat-attachment-meta { min-width: 0; }
    .chat-attachment-name {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #183153;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .chat-attachment-size { font-size: 12px; color: #5d6d84; }
    .chat-image-preview {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        object-fit: cover;
        display: none;
    }
    .chat-image-preview.active { display: block; }
    .chat-empty-state {
        padding: 40px 20px 110px;
        text-align: center;
        color: #7b8798;
    }
    </style>
</head>
<body class="body-scroll theme-pink" data-page="">
    <main class="h-100">
        <header class="header position-fixed header-filled">
            <div class="row align-items-center">
                <div class="col-auto">
                    <a href="chat.php" class="btn btn-light btn-44 back-btn btn-rounded">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                </div>
                <div class="col">
                    <div class="logo-small rounded-circle">
                        <img src="<?=htmlspecialchars($partner_avatar)?>" alt="<?=htmlspecialchars($partner_name)?>" class="rounded-circle" onerror="this.onerror=null;this.src='assets/img/user1.jpg';" />
                        <div class="chat-header-meta">
                            <p class="name"><?=htmlspecialchars($partner_name)?></p>
                            <p class="role"><?=htmlspecialchars($partner_designation)?></p>
                        </div>
                    </div>
                </div>
                <div class="col-auto">
                    <a href="profile.php" target="_self" class="btn btn-light btn-44 btn-rounded">
                        <i class="bi bi-person-circle"></i>
                    </a>
                </div>
            </div>
        </header>

        <div class="main-container container">
            <div class="row mb-5">
                <div class="col-12 chat-list scroll-y mb-3" id="chatMessageList">
                    <?php if (count($messages) > 0) { ?>
                        <?php foreach ($messages as $message) { ?>
                            <?=ua_render_message_html($message, $current_user_id)?>
                        <?php } ?>
                    <?php } else { ?>
                        <div class="chat-empty-state" id="chatEmptyState">
                            Start a conversation with <?=htmlspecialchars($partner_name)?>.
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="position-fixed bottom-0 start-0 chat-post">
            <form class="row gx-3" id="chatMessageForm" enctype="multipart/form-data">
                <div class="col-auto">
                    <button class="btn btn-outline-primary btn-44 avatar p-0" type="button" data-bs-toggle="modal" data-bs-target="#attachefiles">
                        <i class="bi bi-plus"></i>
                    </button>
                </div>
                <div class="col">
                    <div class="input-group">
                        <input type="text" class="form-control" id="chatMessageInput" placeholder="Write your message">
                        <button class="btn btn-44 btn-outline-primary" type="submit"><i class="bi bi-cursor"></i></button>
                    </div>
                    <div class="chat-attachment-preview" id="chatAttachmentPreview">
                        <div class="d-flex align-items-center gap-2 min-width-0">
                            <img src="" alt="preview" class="chat-image-preview" id="chatImagePreview">
                            <div class="chat-attachment-meta">
                                <span class="chat-attachment-name" id="chatAttachmentName"></span>
                                <span class="chat-attachment-size" id="chatAttachmentSize"></span>
                            </div>
                        </div>
                        <button class="btn btn-sm btn-link text-danger p-0" type="button" id="clearChatAttachment">
                            <i class="bi bi-x-circle"></i>
                        </button>
                    </div>
                </div>
                <input type="file" id="chatAttachmentInput" hidden>
            </form>
        </div>

        <div class="modal fade" id="attachefiles" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-ends">
                <div class="modal-content shadow border-0">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mx-auto">
                                <div class="row justify-content-center align-items-center mb-3 gx-3">
                                    <div class="col-auto"><button class="btn btn-outline-secondary avatar-50 avatar p-0 rounded-circle attachment-trigger" type="button" data-accept="image/*" data-bs-dismiss="modal"><i class="bi bi-file-earmark-image fs-5"></i></button></div>
                                    <div class="col-auto"><button class="btn btn-outline-secondary avatar-50 avatar p-0 rounded-circle attachment-trigger" type="button" data-accept=".txt,.doc,.docx,.rtf" data-bs-dismiss="modal"><i class="bi bi-file-earmark-richtext fs-5"></i></button></div>
                                    <div class="col-auto"><button class="btn btn-outline-secondary avatar-50 avatar p-0 rounded-circle attachment-trigger" type="button" data-accept=".zip,.rar,.7z" data-bs-dismiss="modal"><i class="bi bi-file-earmark-zip fs-5"></i></button></div>
                                    <div class="col-auto"><button class="btn btn-outline-secondary avatar-50 avatar p-0 rounded-circle attachment-trigger" type="button" data-accept="audio/*" data-bs-dismiss="modal"><i class="bi bi-file-earmark-music fs-5"></i></button></div>
                                </div>
                                <div class="row justify-content-center align-items-center gx-3">
                                    <div class="col-auto"><button class="btn btn-outline-secondary avatar-50 avatar p-0 rounded-circle attachment-trigger" type="button" data-accept=".pdf" data-bs-dismiss="modal"><i class="bi bi-file-earmark-pdf fs-5"></i></button></div>
                                    <div class="col-auto"><button class="btn btn-outline-secondary avatar-50 avatar p-0 rounded-circle attachment-trigger" type="button" data-accept=".vcf,.csv,.xls,.xlsx" data-bs-dismiss="modal"><i class="bi bi-file-earmark-person fs-5"></i></button></div>
                                    <div class="col-auto"><button class="btn btn-outline-secondary avatar-50 avatar p-0 rounded-circle attachment-trigger" type="button" data-accept="image/*" data-bs-dismiss="modal"><i class="bi bi-camera fs-5"></i></button></div>
                                    <div class="col-auto"><button class="btn btn-outline-secondary avatar-50 avatar p-0 rounded-circle attachment-trigger" type="button" data-accept="video/*" data-bs-dismiss="modal"><i class="bi bi-camera-video fs-5"></i></button></div>
                                </div>
                            </div>
                        </div>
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
    <script>
    (function () {
        var partnerId = <?=json_encode((int)$partner_id)?>;
        var list = document.getElementById('chatMessageList');
        var form = document.getElementById('chatMessageForm');
        var input = document.getElementById('chatMessageInput');
        var fileInput = document.getElementById('chatAttachmentInput');
        var attachmentButtons = document.querySelectorAll('.attachment-trigger');
        var attachmentPreview = document.getElementById('chatAttachmentPreview');
        var attachmentName = document.getElementById('chatAttachmentName');
        var attachmentSize = document.getElementById('chatAttachmentSize');
        var imagePreview = document.getElementById('chatImagePreview');
        var clearButton = document.getElementById('clearChatAttachment');
        var emptyState = document.getElementById('chatEmptyState');
        var latestMessageId = 0;

        function formatFileSize(bytes) {
            if (!bytes) return '';
            var units = ['B', 'KB', 'MB', 'GB'];
            var size = bytes;
            var index = 0;
            while (size >= 1024 && index < units.length - 1) {
                size = size / 1024;
                index++;
            }
            return size.toFixed(index === 0 ? 0 : 1) + ' ' + units[index];
        }

        function clearAttachment() {
            fileInput.value = '';
            attachmentPreview.classList.remove('active');
            imagePreview.classList.remove('active');
            imagePreview.src = '';
            attachmentName.textContent = '';
            attachmentSize.textContent = '';
        }

        function syncLatestMessageId() {
            var items = list.querySelectorAll('.dynamic-chat-message');
            latestMessageId = 0;
            items.forEach(function (item) {
                var id = parseInt(item.getAttribute('data-message-id') || '0', 10);
                if (id > latestMessageId) latestMessageId = id;
            });
        }

        function scrollToBottom() {
            list.scrollTop = list.scrollHeight;
        }

        function setAttachment(file) {
            if (!file) {
                clearAttachment();
                return;
            }
            attachmentName.textContent = file.name;
            attachmentSize.textContent = formatFileSize(file.size);
            attachmentPreview.classList.add('active');

            if ((file.type || '').indexOf('image/') === 0) {
                var reader = new FileReader();
                reader.onload = function (event) {
                    imagePreview.src = event.target.result;
                    imagePreview.classList.add('active');
                };
                reader.readAsDataURL(file);
            } else {
                imagePreview.classList.remove('active');
                imagePreview.src = '';
            }
        }

        attachmentButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                fileInput.setAttribute('accept', button.getAttribute('data-accept') || '*/*');
                fileInput.click();
            });
        });

        fileInput.addEventListener('change', function () {
            setAttachment(fileInput.files[0]);
        });

        clearButton.addEventListener('click', clearAttachment);

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            var message = input.value.trim();
            if (!message && !fileInput.files.length) {
                return;
            }

            var formData = new FormData();
            formData.append('message', message);
            formData.append('partner_id', partnerId);
            if (fileInput.files.length) {
                formData.append('attachment', fileInput.files[0]);
            }

            fetch('message.php?ajax=send&partner_id=' + encodeURIComponent(partnerId), {
                method: 'POST',
                body: formData
            })
            .then(function (response) { return response.json(); })
            .then(function (data) {
                if (!data.success) {
                    alert(data.message || 'Message send failed.');
                    return;
                }

                if (emptyState) {
                    emptyState.remove();
                    emptyState = null;
                }

                if (data.message_html) {
                    list.insertAdjacentHTML('beforeend', data.message_html);
                    syncLatestMessageId();
                    scrollToBottom();
                }

                input.value = '';
                clearAttachment();
            });
        });

        function pollMessages() {
            fetch('message.php?ajax=fetch&partner_id=' + encodeURIComponent(partnerId))
                .then(function (response) { return response.json(); })
                .then(function (data) {
                    if (!data.success || !data.messages) {
                        return;
                    }

                    var hasNew = false;
                    data.messages.forEach(function (message) {
                        if (message.id > latestMessageId) {
                            if (emptyState) {
                                emptyState.remove();
                                emptyState = null;
                            }
                            list.insertAdjacentHTML('beforeend', message.html);
                            hasNew = true;
                        }
                    });

                    if (hasNew) {
                        syncLatestMessageId();
                        scrollToBottom();
                    }
                });
        }

        syncLatestMessageId();
        scrollToBottom();
        setInterval(pollMessages, 5000);
    })();
    </script>
</body>
</html>
