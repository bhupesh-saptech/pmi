<?php
    require '../incld/verify.php';
    require '../admin/check_auth.php';
    require '../incld/autoload.php';
    $conn = new Model\Util();
    if(isset($_GET['valForm'])) {
        $rqst  = json_decode(json_encode($_GET));
        $query = "select 'user_id' as attr count(*) as count from users where user_id = ?
                  union
                  select 'mail_id' as attr count(*) as count from users where mail_id = ?
                  union
                  select 'user_ph' as attr count(*) as count from users where user_ph = ?";
        $param = array($rqst->user_id,$rqst->mail_id,$rqst->user_ph);
        $items  = $conn->execQuery($query,$param);
        echo (json_encode($items));
        die();
    }
    if(isset($_GET['objty'])) {
        $rqst  = json_decode(json_encode($_GET));
        $query = "select * from obj_type where objty = ?";
        $param = array($rqst->objty);
        $objty = $conn->execQuery($query,$param,1);
        $query = "select objky,objnm from {$objty->table} where objky not in (select objky from usr_auth where user_id = ? and objty = ? )";
        $param = array($rqst->user_id,$rqst->objty);
        $items = $conn->execQuery($query,$param);
        echo json_encode($items);
        die();
    }
    if(isset($_GET['role_id'])) {
        $rqst  = json_decode(json_encode($_GET));
        $query = "select * from usr_role where role_id = ?";
        $param = array($rqst->role_id);
        $role  = $conn->execQuery($query,$param,1);
        echo json_encode($role);
        die();    
    }
    $cntr = new Contr\UserContr();
    if(isset($_REQUEST['user_id'])) {
        $action = "view";
    } else {
        $action = "add";
    }
    if(isset($_POST['setUser'])) {
        $rqst = json_decode(json_encode($_POST));
        $action = $_POST['setUser'];
        switch($action) {
            case 'add' :
                $user = $cntr->createUser($rqst);
                $query = "select * from usr_data where user_id = ?";
                $param = array($rqst->user_id);
                $user  = $conn->execQuery($query,$param,1);
                $_SESSION['status'] = "User : {$user->user_id} Created";
                $action = 'view';
                break;
            case 'mod' :
                $item = $cntr->modifyUser($rqst);
                
                $_SESSION['status'] = "User : {$item->user_id} Modified";
                $action = 'view';
                break;
            case 'view' :
                $action = 'mod';
                break;
        }
    } 
    require '../incld/header.php';
    require '../admin/top_menu.php';
    require '../admin/side_menu.php';

    
    if(isset($_REQUEST['user_id'])) {
        $rqst = json_decode(json_encode($_REQUEST));
        if ($action == "") {
            $action = "view";
        }
        $query = "select * from usr_data where user_id = ?";
        $param = array($rqst->user_id);
        $user  = $conn->execQuery($query,$param,1);
        $query = "select * from usr_role where role_id = ?";
        $param = array($user->role_id);
        $role = $conn->execQuery($query,$param,1);
        if(!isset($role)) {
            $role = new stdClass();
            $role->role_id = "2";
            $role->role_nm = "pconf";
        }
        $query = "select * from obj_type where objty = ?";
        $param = array($user->objty);
        $objt  = $conn->execQuery($query,$param,1);
        $query = "select objky,objnm from {$objt->table}";
        $param = array();
        $items = $conn->execQuery($query,$param);
    } else {
        $user = new Contr\UserContr();
    }
    if(isset($_REQUEST['role_nm'])) {
        $user->role_nm = $_REQUEST['role_nm'];
        $query = "select * from usr_role where role_nm = ?";
        $param = array($user->role_nm);
        $role = $conn->execQuery($query,$param,1);
        $query = "select * from obj_type where objty = ?";
        $param = array($role->aobj_ty);
        $objt  = $conn->execQuery($query,$param,1);
        $query = "select objky,objnm from {$objt->table}";
        $param = array();
        $items = $conn->execQuery($query,$param);
    } 
    

    require '../admin/form_user.php'; 
    require '../incld/jslib.php'; ?>
<script>
    $(document).ready(function () {
        let text = $('#action').val(); // Missing `let`
        switch (text) {
            case 'add':
                $("input").attr('readonly', false);
                $("select").prop('disabled', false);
                break;
            case 'mod':
                $("input").attr('readonly', false);
                $("select").prop('disabled', false);
                $("input[name='user_id']").attr('readonly', true);
                break;
            case 'view':
                $("input").attr('readonly', true);
                $("select").prop('disabled', true);
                break;
        }
    });

    function chkForm(obj) {
        let isValid = true; // Use `let`, and initialize before usage
        $('.error').text('');
        let user_id = $('#user_id').val().trim();
        let mail_id = $('#mail_id').val().trim();
        let user_ph = $('#user_ph').val().trim();
        let user_bt = $('#setUser').val().trim();

        if (user_bt === 'add') {
            // Incorrect: `window.location.href(mail_id:mail_id)`
            // Fixed: Use URLSearchParams or properly construct the URL
            $.get(window.location.href + "?mail_id=" + encodeURIComponent(mail_id), function (data) {
                let users = JSON.parse(data);
                console.log(users);
                $.each(users, function (i, user) { // Fix: incorrect parentheses here
                    if (user.count > 0) {
                        switch (user.attr) {
                            case 'user_id':
                                isValid = false; // Fix: previously was `isValue`
                                $('#user_id').next().text('User ID Already Exists');
                                break;
                            case 'mail_id':
                                isValid = false;
                                $('#mail_id').next().text('Email ID Already Exists');
                                break;
                            case 'user_ph':
                                isValid = false;
                                $('#user_ph').next().text('Phone No Already Exists');
                                break;
                        }
                    }
                });
            });
        }

        // Add `event` to function or use return false instead
        if (!isValid) {
            return false;
        }
        return true;
    }

    function setObjty(obj) {
        let role_id = $(obj).val();
        $.get(window.location.href, { role_id: role_id }, function (data) {
            data = JSON.parse(data);
            console.log(data.aobj_ty);
            $('#objty').val(data.aobj_ty);
        });
    }

    function getObjects(obj) {
        let objty = $(obj).val();
        let value = $('#objky').val();
        let options = $('#objky');
        $.get(window.location.href, { objty: objty }, function (data) {
            data = JSON.parse(data);
            options.empty();
            options.append("<option value=''>Select a Object</option>");
            for (let i = 0; i < data.length; i++) {
                console.log("Object : " + i + data[i].objky + data[i].objnm);
                options.append("<option value='" + data[i].objky + "'>" + data[i].objky + " : " + data[i].objnm + "</option>");
            }
            options.val(value); // move inside the callback to restore the selection
        });
    }
</script>
<?php
    require '../incld/footer.php';
?>