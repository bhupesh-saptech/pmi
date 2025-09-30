<?php
    require '../incld/verify.php';
    require '../admin/check_auth.php';
    require '../incld/header.php';
    require '../admin/top_menu.php';
    require '../admin/side_menu.php';
    require '../admin/dashboard.php';
    require '../incld/autoload.php';
    $util = new Model\Util();
    $query = "select * from usr_role";
    $param = array();
    $items = $util->execQuery($query,$param);
    

?>
<div class="card">
    <div class="card-header">
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table id="dtbl" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Role_ID</th> 
                    <th>Role Name</th>
                    <th>Home Page</th>
                    <th>Contact</th>
                    <th>Users Count</th>
                    <th>Action</th>
                </tr>
            </thead>
            <?php 
                foreach($items as $item) { 
                    $query = "select count(*) as count from users where role_id = ?";
                    $param = array($item->role_id);
                    $user  = $util->execQuery($query,$param,1);
                    $user->count = str_pad($user->count, 5, "0", STR_PAD_LEFT);
            ?>
            <tr>
                <td><?php echo "{$item->role_id}"; ?> <input type="hidden" name="role_id" value="<?php echo $item->role_id ;?>"></td>
                <td><?php echo "{$item->role_nm}"; ?> </td>
                <td><?php echo "{$item->home_pg}"; ?> </td>
                <td><?php echo "";                 ?> </td>
                <td class="text-center"><a class="text-decoration-underline" href="list_users.php?role_nm=<?php echo $item->role_nm;?>"><?php echo $user->count;?></a></td>
                <td class="text-center"><a class="btn btn-primary" href="disp_user.php?role_nm=<?php echo $item->role_nm;?>">Add User</a></td>
            </tr>
            <?php 
                    } 
            ?>
        </table>
    </div>
</div>

<?php
    require '../incld/jslib.php';
    require '../incld/footer.php';
?>