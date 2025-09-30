<?php    
    $conn = new Model\Conn();
    if(isset($_GET['pstatus'])) {
        $_SESSION['pstatus'] = $_GET['pstatus'];
    } else {
        $_SESSION['pstatus'] = "";
    }
    $sess = json_decode(json_encode($_SESSION));
    $query = "select * from veh_data where cstat = ? and erdat between ? and ? order by pass_id desc";
    $param = array($sess->pstatus,
                   $sess->from_dt,
                   $sess->upto_dt);
    $items = $conn->execQuery($query,$param);
    $_SESSION['pref_id'] = 'https://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']; 
?>
<div class="card">
    <div class="card-header">
        <?php include('../incld/messages.php'); ?>
    </div>
    <!-- /.card-header -->
    <div class="card-body"> 
    <table class="table table-bordered table-stripped" id="dtbl">
        <thead>
            <tr>
                <th>Plant</th>
                <th>Work Center</th>
                <th>Description</th>
                <th>Confirm Dt</th>
                <th>Shift</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Install Cap</th>
                <th>Utilized Cap</th>
                <th>Details</th>
            </tr>
        </thead>
        </tbody>
        <?php if(isset($items)) {
                foreach($items as $item) {?>
            
                <tr>
                    <td class="text-left"  ><?php echo "{$item->werks}"; ?> </td>
                    <td class="text-left"  ><?php echo "{$item->arbpl}"; ?> </td>
                    <td class="text-left"  ><?php echo "{$wctr->ktext}"; ?> </td>
                    <td class="text-left"  ><?php echo "{$item->budat}"; ?> </td>
                    <td class="text-left"  ><?php echo "{$item->tprog}"; ?> </td>
                    <td class="text-right" ><?php echo "{$item->begzt}"; ?> </td>
                    <td class="text-right" ><?php echo "{$item->endzt}"; ?> </td>
                    <td class="text-right" ><?php echo "{$item->zicap}"; ?> </td>
                    <td class="text-right" ><?php echo "{$item->zucap}"; ?> </td>
                    <td class="text-center"><a href="<?php echo "disp_pconf.php?objky={$item->objky}"; ?>"><i class="fa fa-search"></i></a></td>
                </tr>
            
        <?php }
            }?>
        </tbody>
    </table>
    </div>
</div>
<?php
    include('../incld/jslib.php'); 
?>
<script>
    $(function () {
        $("#list_pass").DataTable({
        "pageLength": 20,"responsive": true, "lengthChange": false, "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        }).buttons().container().appendTo('#list_pass_wrapper .col-md-6:eq(0)');

    });
    function newTab(url) {
        window.open(url,'_blank');
    }
</script>
<?php
    include('../incld/footer.php');
?>