<?php
   
    $sess = json_decode(json_encode($_SESSION));

    // switch($sess->role_nm) {
    //     case 'sgate' :
    //         $param = ['VP','VA','QA','CI','SC','CO'];
    //         break;
    //     case 'qinsp' :
    //         $param = ['VP','VA','QA','QR','QX','CI'];
    //         break;
    //     case 'gpent' :
    //         $param = ['CI','GP','ID','ID','GR','SC'];
    //         break;
    //     case 'stloc' :
    //         $param = ['GP','ID','SL','GW','UL','GR'];
    //         break;
    //     case 'waybr' :
    //         $param = ['SL','GW','UL','TW','GR','GR'];
    //         break;
    //     default      :
    //         $param = ['VP','VA','QA','QR','QX','CI'];
    //         break;
    // }
    // $place = implode(',', array_fill(0, count($param), '?'));
    // $query = "select * from veh_data where cstat in ($place)
    //             order by pass_id desc limit 10";

    $query = "select * from yusr";
    $param = array();
    $users = $util->execQuery($query,$param);

    $query = "select * from shift";
    $param = array();
    $shift = $util->execQuery($query,$param);

    $query = "select * from zpch order by budat desc limit 10";
    $param = array();
    $items = $util->execQuery($query,$param);

    $query = "select * from wcenter order by arbpl";
    $param = array();
    $wctrs = $util->execQuery($query,$param);

    $_SESSION['pref_id'] = 'https://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']; 
?>
<div class="card ">
    <div class="card-header">
        <?php include('../incld/messages.php'); ?>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table class="table table-bordered table-stripped" >
            <form method="post">
                <tr>
                    <td style="width:8%;">
                        <label class="form-label">Plant</label>
                        <input name="werks" type="text" class="form-control" value="1110">
                    </td>
                    <td colspan="2" style="width:25%">
                        <label class="form-label">WorkCenter</label>
                        <select name="arbpl" class="form-control">
                            <option value="">Select WorkCenter</option>
                        <?php foreach($wctrs as $wctr) { ?>
                            <option value="<?php echo "{$wctr->arbpl}"; ?>"><?php echo "{$wctr->arbpl}_{$wctr->ktext}"; ?></option>
                        <?php } ?>
                        </select>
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
                    foreach($items as $item) {
                        $query = "select * from wcenter where werks = ? and arbpl = ?";
                        $param = array($item->werks,$item->arbpl);
                        $wctr  = $util->execQuery($query,$param,1);  
            ?>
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
    include('../incld/jslib.php'); ?>
    <script>
        $(function () {
            $("#list_pass").DataTable({
            "responsive": true, "lengthChange": false, "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            }).buttons().container().appendTo('#list_pass_wrapper .col-md-6:eq(0)');

        });
        function MyLoad() {
        }
        function newTab(url) {
            window.open(url,'_blank');
        }
        function getShift(obj) {
            let rowno = $(obj).closest('tr'); // ✅ Find the correct row
            let werks = rowno.find('input[name="werks"]').val();
            let arbpl = rowno.find('select[name="arbpl"]').val();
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
<?php
    include('../incld/footer.php');
?>