<?php

    require '../incld/autoload.php';
    $util = new Model\Util();
    require '../incld/verify.php';
    require '../pconf/check_auth.php';
    require '../incld/header.php';
    require '../incld/top_menu.php';
    require '../pconf/side_menu.php';
    // require '../pconf/dashboard.php';
    

    if(isset($_GET['werks'])) {
        $rqst = json_decode(json_encode($_GET)); 
    } else {
        $rqst = new stdClass();
        $rqst->werks = "1110";
    }
    


    $query = "select * from wcenter where werks = ?";
    $param = array($rqst->werks);
    $items = $util->execQuery($query,$param);
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">List of Work Centers</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Production Conf</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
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
                        <td class="text-center"><a href="list_aobj.php?objty=WCTR&objky=<?php echo $item->objky;?>"><img src="<?php echo "../assets/dist/img/wc_{$item->arbpl}.jpeg"; ?>" style="height:150px;width:250px;"><br><?php echo "{$item->arbpl}_{$item->objnm}";?></a></td>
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