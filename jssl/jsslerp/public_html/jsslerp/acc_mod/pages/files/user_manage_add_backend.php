<?php

$now = time();
$crud = new crud($table);

$$unique = isset($_GET[$unique]) ? $_GET[$unique] : null;

$userManageFields = array(
    'username',
    'password',
    'level',
    'group_for',
    'fname',
    'designation',
    'address',
    'email',
    'mobile',
    'warehouse_id',
    'expire_date',
    'status'
);

foreach ($userManageFields as $fieldName) {
    if (!isset($$fieldName)) {
        $$fieldName = '';
    }
}

function user_manage_add_upload_image($path, $userId)
{
    if (
        empty($userId) ||
        !isset($_FILES['pic']['tmp_name']) ||
        $_FILES['pic']['tmp_name'] === '' ||
        !is_uploaded_file($_FILES['pic']['tmp_name'])
    ) {
        return;
    }

    $targetFile = $path . $userId . '.jpg';
    move_uploaded_file($_FILES['pic']['tmp_name'], $targetFile);
}

if (isset($_POST[$unique_field])) {
    $$unique = isset($_POST[$unique]) ? $_POST[$unique] : null;

    if (isset($_POST['record'])) {
        user_manage_add_upload_image('../../user_pic/', $$unique);

        $crud->insert();
        $type = 1;
        $msg = 'New Entry Successfully Inserted.';
        unset($_POST);
        unset($$unique);
    }

    if (isset($_POST['modify'])) {
        user_manage_add_upload_image('../../user_pic/', $$unique);

        $crud->update($unique);
        $type = 1;
        $msg = 'Successfully Updated.';
    }

    if (isset($_POST['delete'])) {
        $condition = $unique . "=" . $$unique;
        $crud->delete($condition);
        unset($$unique);
        $type = 1;
        $msg = 'Successfully Deleted.';
    }
}

if (isset($$unique) && $$unique !== '' && $$unique !== null) {
    $condition = $unique . "=" . $$unique;
    $data = db_fetch_object($table, $condition);

    if ($data) {
        while (list($key, $value) = each($data)) {
            $$key = $value;
        }
    }
}

if (!isset($$unique) || $$unique === '' || $$unique === null) {
    $$unique = db_last_insert_id($table, $unique);
}

$isEditMode = isset($_GET[$unique]) && $_GET[$unique] !== '';
