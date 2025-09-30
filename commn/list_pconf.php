<?php

    require '../incld/autoload.php';
    $util = new Model\Util();
    $cntr = new Contr\ZpciContr();
    if(isset($_GET['readCap'])) {
        $rqst = json_decode(json_encode($_GET));
        $rqst->wkday = date("N",strtotime($rqst->budat));
        $rqst->wkday = str_pad($rqst->wkday,3,'0',STR_PAD_LEFT);
        $rqst->objky = $rqst->werks .$rqst->arbpl.$rqst->wkday.$rqst->tprog;
        $query = "select * from shift where tprog = ?";
        $param = array($rqst->tprog);
        $shft  = $util->execQuery($query,$param,1);
        $query = "select * from capacity where objky = ?";
        $param = array($rqst->objky);
        $item  = $util->execQuery($query,$param,1);
        $item->begzt = $shft->begzt;
        $item->endzt = $shft->endzt;
        
        echo json_encode($item);
        die();
    }
    if(isset($_POST['action'])) {
        $rqst = json_decode(json_encode($_POST));
        $util->writeLog(json_encode($rqst));
        $cntr->createZpch($rqst);
    }

    require '../incld/verify.php';
    require '../pconf/check_auth.php';
    require '../incld/header.php';
    require '../incld/top_menu.php';
    require '../pconf/side_menu.php';
    require '../pconf/dashboard.php';
    

    if(isset($_GET['arbpl'])) {
        $rqst = json_decode(json_encode($_GET)); 
    } else {
        $rqst = new stdClass();
        $rqst->werks = "1110";
        $rqst->arbpl = "1110117";
    }
    
    $query = "select * from yusr";
    $param = array();
    $users = $util->execQuery($query,$param);

    $query = "select * from shift";
    $param = array();
    $shift = $util->execQuery($query,$param);

    $query = "select * from wcenter where werks = ? and arbpl = ?";
    $param = array($rqst->werks,$rqst->arbpl);
    $wctr  = $util->execQuery($query,$param,1);  

    $query = "select * from zpch where werks = ? and arbpl = ?";
    $param = array($rqst->werks,$rqst->arbpl);
    $items = $util->execQuery($query,$param);
?>
    <table class="table table-bordered table-stripped" >
        <form method="post">
            <tr>
                <td style="width:8%;">
                    <label class="form-label">Plant</label>
                    <input type="text" name="werks" class="form-control" value="<?php echo "{$wctr->werks}"; ?>">
                </td>
                <td style="width:8%;">
                    <label class="form-label">WorkCenter</label>
                    <input type="text" name="arbpl" class="form-control" value="<?php echo "{$wctr->arbpl}"; ?>">
                </td>
                <td style="width:15%;">
                    <label class="form-label">Work Center Desc</label>
                    <input type="text" name="ktext" class="form-control" value="<?php echo "{$wctr->ktext}"; ?>">
                </td>
                <td style="width:10%;">
                    <label class="form-label">Confirm Dt</label>
                    <input type="date" name="budat" class="form-control" value="<?php echo date('Y-m-d') ;?>">
                </td>
                <td style="width:12%;">
                    <label class="form-label">Shift</label>
                    <select name="tprog" class="form-control" onchange="getShift(this);" required >
                        <option value="">select Shift</option>
                        <?php foreach($shift as $shft) { ?>
                            <option value="<?php echo "{$shft->tprog}";?>" ><?php echo "{$shft->tprog}_{$shft->ktext}";?></option>
                        <?php } ?>
                    </select>
                </td>
                <td style="width:10%;">
                    <label class="form-label">Start Time</label>
                    <input type="text" name="begzt" class="form-control" value="">
                </td>
                <td style="width:10%;">
                    <label class="form-label">End Time</label>
                    <input type="text" name="endzt" class="form-control" value="">
                </td>
                <td style="width:8%;">
                    <label class="form-label">Inst.Cap</label>
                    <input type="text" name="zicap" class="form-control" value="">
                </td>
                <td style="width:14%;">
                    <label class="form-label">User</label>
                    <select name="zunam" class="form-control" required >
                        <option value="">select user</option>
                        <?php foreach($users as $user) { ?>
                            <option value="<?php echo "{$user->user_nm}";?>"><?php echo "{$user->user_nm}";?></option>
                        <?php } ?>
                    </select>
                </td>
                <td style="width:5%;">
                    <lable for="" class="form-label">Action</label>
                    <button type="submit" name="action" value="addConf" class="btn btn-primary">
                        <i class="fa fa-plus"></i>
                    </button>
                </td>
            </tr>
        </form>
    </table>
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
    function getShift(obj) {
        let rowno = $(obj).closest('tr'); // ✅ Find the correct row
        let werks = rowno.find('input[name="werks"]').val();
        let arbpl = rowno.find('input[name="arbpl"]').val();
        let budat = rowno.find('input[name="budat"]').val();
        let tprog = $(obj).val();
        $.get(window.location.href, { werks: werks,arbpl:arbpl,budat:budat,tprog:tprog, readCap: true }, function(data) {
             var oData = JSON.parse(data);
             rowno.find('input[name="begzt"]').val(oData.begzt);
             rowno.find('input[name="endzt"]').val(oData.endzt);
             rowno.find('input[name="zicap"]').val(oData.zicap).trigger('change');
        });
    }
</script>
<?php include '../incld/footer.php';?>