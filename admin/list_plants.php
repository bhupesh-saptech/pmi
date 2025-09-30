<?php
    require '../incld/verify.php';
    require '../admin/check_auth.php';
    require '../incld/header.php';
    require '../admin/top_menu.php';
    require '../admin/side_menu.php';
    require '../admin/dashboard.php';
    require '../incld/autoload.php';
    $conn = new Model\Util();
    $query = "select * from plants";
    $param = array();
    $items = $conn->execQuery($query,$param);
?>

<div class="card">
        <div class="card-header">
            <?php require '../incld/messages.php'; ?>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-stripped" >
                <tr>
            <?php   $j = 4;
                    $i = 0; 
                    foreach($items as $item) {
                        $i = $i + 1; 
            ?>        
                        <td class="text-center"><a href="list_aobj.php?objty=PLNT&objky=<?php echo $item->objky;?>"><img src="<?php echo "../assets/dist/img/PMI_{$item->objky}.png"; ?>" style="height:150px;width:250px;"><br><?php echo "{$item->objky}_{$item->objnm}";?></a></td>
            <?php       if($i % $j == 0) { ?>
                            </tr>
                            <tr>
            <?php       }
                    }?>
            </table>
        </div>
    </div>
</div>

<?php include '../incld/jslib.php'; ?>
<script>
    $(document).ready(function() {
        $("#dtbl").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        }).buttons().container().appendTo('#dtbl_wrapper .col-md-6:eq(0)');
    });
    function MyLoad() {
    }
</script>
<?php include '../incld/footer.php';?>