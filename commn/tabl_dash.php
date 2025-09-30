<?php
    $sess = json_decode(json_encode($_SESSION));
    if(isset($_GET['werks'])) {
        $rqst = json_decode(json_encode($_GET)); 
    } else {
        $rqst = new stdClass();
        $rqst->werks = "1110";
    }
    $query = "select * from wcenter as a left outer join usr_auth as b on b.objky = a.objky where a.werks = ? and b.user_id = ?";
    $param = array($rqst->werks,$sess->user_id);
    $items = $util->execQuery($query,$param);
?>
<div class="card ">
    <div class="card-header">
        <h2 class="card-title">List of WorkCenters</h2>
        <?php include('../incld/messages.php'); ?>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table class="table table-bordered table-stripped" >
            <tr>
        <?php   if(isset($items)) {
                $j = 5;
                $i = 0; 
                if(!is_null($items)) {
                    foreach($items as $item) {
                        $i = $i + 1; 
        ?>        
                    <td class="text-center"><a href="<?php echo "../pconf/list_pconf.php?werks={$item->werks}&arbpl={$item->arbpl}"; ?>" ><img src="<?php echo "../assets/dist/img/wc_{$item->arbpl}.jpeg"; ?>" style="height:130px;width:200px;"><br><?php echo "{$item->arbpl}_{$item->objnm}";?></a></td>
            <?php       if($i % $j == 0) { ?>
                            </tr>
                            <tr>
            <?php       }
                    }
                }
            }
            ?>
        </table>
    </div>
</div>

<?php
    include('../incld/jslib.php'); ?>
    <script>
        function MyLoad() {
        }
        function newTab(url) {
            window.open(url,'_blank');
        }
    </script>
<?php
    include('../incld/footer.php');
?>