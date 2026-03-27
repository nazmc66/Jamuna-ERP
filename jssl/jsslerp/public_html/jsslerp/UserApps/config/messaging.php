<?php

function ua_chat_ensure_schema($conn) {
    $sql = "CREATE TABLE IF NOT EXISTS user_app_messages (
        id INT(11) NOT NULL AUTO_INCREMENT,
        sender_user_id INT(11) NOT NULL,
        receiver_user_id INT(11) NOT NULL,
        message_text TEXT DEFAULT NULL,
        attachment_name VARCHAR(255) NOT NULL DEFAULT '',
        attachment_path VARCHAR(255) NOT NULL DEFAULT '',
        attachment_mime VARCHAR(120) NOT NULL DEFAULT '',
        is_read TINYINT(1) NOT NULL DEFAULT 0,
        entry_at DATETIME NOT NULL,
        PRIMARY KEY (id),
        KEY idx_sender_receiver (sender_user_id, receiver_user_id),
        KEY idx_receiver_sender (receiver_user_id, sender_user_id),
        KEY idx_entry_at (entry_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

    mysqli_query($conn, $sql);
}

function ua_chat_escape($conn, $value) {
    return mysqli_real_escape_string($conn, $value);
}

function ua_chat_find_user($conn, $user_id) {
    $user_id = (int)$user_id;
    $sql = "SELECT user_id, username, fname, designation, PBI_ID
            FROM user_activity_management
            WHERE user_id = '".$user_id."'
            LIMIT 1";
    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

function ua_chat_find_default_partner($conn, $current_user_id) {
    $current_user_id = (int)$current_user_id;

    $sql = "SELECT CASE
                WHEN sender_user_id = '".$current_user_id."' THEN receiver_user_id
                ELSE sender_user_id
            END AS partner_id
            FROM user_app_messages
            WHERE sender_user_id = '".$current_user_id."' OR receiver_user_id = '".$current_user_id."'
            ORDER BY id DESC
            LIMIT 1";
    $result = mysqli_query($conn, $sql);
    if ($result && $row = mysqli_fetch_assoc($result)) {
        return (int)$row['partner_id'];
    }

    $fallback_sql = "SELECT user_id
                     FROM user_activity_management
                     WHERE user_id <> '".$current_user_id."'
                     ORDER BY CASE WHEN username='admin' THEN 0 ELSE 1 END, user_id ASC
                     LIMIT 1";
    $fallback_result = mysqli_query($conn, $fallback_sql);
    if ($fallback_result && $row = mysqli_fetch_assoc($fallback_result)) {
        return (int)$row['user_id'];
    }

    return $current_user_id;
}

function ua_chat_user_display_name($user_row) {
    if (!$user_row) return 'Unknown User';
    if (!empty($user_row['fname'])) return $user_row['fname'];
    if (!empty($user_row['username'])) return $user_row['username'];
    return 'User #'.$user_row['user_id'];
}

function ua_chat_user_avatar($conn, $user_row) {
    if (!$user_row || empty($user_row['PBI_ID'])) {
        return 'assets/img/user1.jpg';
    }

    $pbi_id = ua_chat_escape($conn, $user_row['PBI_ID']);
    $sql = "SELECT PBI_PICTURE_ATT_PATH
            FROM personnel_basic_info
            WHERE PBI_ID = '".$pbi_id."'
            LIMIT 1";
    $result = mysqli_query($conn, $sql);
    if ($result && $photo = mysqli_fetch_assoc($result)) {
        if (!empty($photo['PBI_PICTURE_ATT_PATH'])) {
            return '../../../assets/support/upload_view.php?name='.urlencode($photo['PBI_PICTURE_ATT_PATH']).'&folder=hrm_emp_pic';
        }
    }

    return 'assets/img/user1.jpg';
}

function ua_chat_conversation_list($conn, $current_user_id) {
    $current_user_id = (int)$current_user_id;
    $conversations = array();

    $sql = "SELECT m1.*
            FROM user_app_messages m1
            INNER JOIN (
                SELECT
                    CASE
                        WHEN sender_user_id = '".$current_user_id."' THEN receiver_user_id
                        ELSE sender_user_id
                    END AS partner_id,
                    MAX(id) AS last_id
                FROM user_app_messages
                WHERE sender_user_id = '".$current_user_id."' OR receiver_user_id = '".$current_user_id."'
                GROUP BY partner_id
            ) m2 ON m1.id = m2.last_id
            ORDER BY m1.entry_at DESC, m1.id DESC";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $partner_id = ((int)$row['sender_user_id'] === $current_user_id) ? (int)$row['receiver_user_id'] : (int)$row['sender_user_id'];
            $partner = ua_chat_find_user($conn, $partner_id);
            if (!$partner) continue;

            $unread_sql = "SELECT COUNT(*) AS unread_total
                           FROM user_app_messages
                           WHERE sender_user_id = '".$partner_id."'
                           AND receiver_user_id = '".$current_user_id."'
                           AND is_read = 0";
            $unread_result = mysqli_query($conn, $unread_sql);
            $unread_total = 0;
            if ($unread_result && $unread_row = mysqli_fetch_assoc($unread_result)) {
                $unread_total = (int)$unread_row['unread_total'];
            }

            $row['partner_id'] = $partner_id;
            $row['partner_name'] = ua_chat_user_display_name($partner);
            $row['partner_username'] = $partner['username'];
            $row['partner_designation'] = $partner['designation'];
            $row['partner_avatar'] = ua_chat_user_avatar($conn, $partner);
            $row['unread_total'] = $unread_total;
            $conversations[] = $row;
        }
    }

    return $conversations;
}

function ua_chat_get_messages($conn, $current_user_id, $partner_id, $limit) {
    $current_user_id = (int)$current_user_id;
    $partner_id = (int)$partner_id;
    $limit = (int)$limit;
    if ($limit < 1) $limit = 100;

    $messages = array();
    $sql = "SELECT *
            FROM user_app_messages
            WHERE (
                sender_user_id = '".$current_user_id."' AND receiver_user_id = '".$partner_id."'
            ) OR (
                sender_user_id = '".$partner_id."' AND receiver_user_id = '".$current_user_id."'
            )
            ORDER BY id ASC
            LIMIT ".$limit;
    $result = mysqli_query($conn, $sql);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $messages[] = $row;
        }
    }
    return $messages;
}

function ua_chat_mark_read($conn, $current_user_id, $partner_id) {
    $current_user_id = (int)$current_user_id;
    $partner_id = (int)$partner_id;
    $sql = "UPDATE user_app_messages
            SET is_read = 1
            WHERE sender_user_id = '".$partner_id."'
            AND receiver_user_id = '".$current_user_id."'
            AND is_read = 0";
    mysqli_query($conn, $sql);
}

function ua_chat_store_attachment($file) {
    if (!isset($file['tmp_name']) || $file['tmp_name'] === '' || !is_uploaded_file($file['tmp_name'])) {
        return array();
    }

    $base_dir = dirname(__DIR__).'/files/chat';
    if (!is_dir($base_dir)) {
        @mkdir($base_dir, 0777, true);
    }

    $original_name = basename($file['name']);
    $extension = pathinfo($original_name, PATHINFO_EXTENSION);
    $safe_name = uniqid('chat_', true);
    if ($extension !== '') {
        $safe_name .= '.'.$extension;
    }

    $target_path = $base_dir.'/'.$safe_name;
    if (!move_uploaded_file($file['tmp_name'], $target_path)) {
        return array();
    }

    return array(
        'attachment_name' => $original_name,
        'attachment_path' => 'files/chat/'.$safe_name,
        'attachment_mime' => !empty($file['type']) ? $file['type'] : 'application/octet-stream'
    );
}

function ua_chat_send_message($conn, $sender_user_id, $receiver_user_id, $message_text, $attachment) {
    $sender_user_id = (int)$sender_user_id;
    $receiver_user_id = (int)$receiver_user_id;
    $message_text = trim($message_text);

    if ($sender_user_id < 1 || $receiver_user_id < 1) {
        return false;
    }

    if ($message_text === '' && empty($attachment['attachment_path'])) {
        return false;
    }

    $message_text = ua_chat_escape($conn, $message_text);
    $attachment_name = !empty($attachment['attachment_name']) ? ua_chat_escape($conn, $attachment['attachment_name']) : '';
    $attachment_path = !empty($attachment['attachment_path']) ? ua_chat_escape($conn, $attachment['attachment_path']) : '';
    $attachment_mime = !empty($attachment['attachment_mime']) ? ua_chat_escape($conn, $attachment['attachment_mime']) : '';

    $sql = "INSERT INTO user_app_messages
            (sender_user_id, receiver_user_id, message_text, attachment_name, attachment_path, attachment_mime, is_read, entry_at)
            VALUES
            ('".$sender_user_id."', '".$receiver_user_id."', '".$message_text."', '".$attachment_name."', '".$attachment_path."', '".$attachment_mime."', 0, '".date('Y-m-d H:i:s')."')";

    return mysqli_query($conn, $sql);
}

function ua_chat_time_ago($datetime) {
    $timestamp = strtotime($datetime);
    if (!$timestamp) return '';
    $diff = time() - $timestamp;
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff / 60).' min';
    if ($diff < 86400) return floor($diff / 3600).' hr';
    return date('d M', $timestamp);
}

function ua_chat_format_time($datetime) {
    $timestamp = strtotime($datetime);
    if (!$timestamp) return '';
    return strtolower(date('g:i a', $timestamp));
}

?>
