<?php
    namespace Model;
    use Model\Util;
    class Zpci extends Util {
        protected function setZpch($rqst) {
            $rqst->objky = $rqst->werks . $rqst->arbpl . date("Ymd",strtotime($rqst->budat)) . $rqst->tprog; 
            $rqst->zucap = 0;
            $rqst->zbcap = $rqst->zicap + $rqst->zacap; 
            $conn = $this->connect();
            $sqls = "insert ignore 
                        into zpch(  objky,
                                    werks,
                                    arbpl,
                                    ktext,
                                    budat,
                                    tprog,
                                    begzt,
                                    endzt,
                                    zicap, 
                                    zacap,
                                    zucap,
                                    zbcap,
                                    zunam,
                                    zrmks)
                             values(:objky,
                                    :werks,
                                    :arbpl,
                                    :ktext,
                                    :budat,
                                    :tprog,
                                    :begzt,
                                    :endzt,
                                    :zicap,
                                    :zacap,
                                    :zucap,
                                    :zbcap,
                                    :zunam,
                                    :zrmks)"; 
            $stmt = $conn->prepare($sqls);
            $rset = $stmt->execute(array(   ':objky' => $rqst->objky,
                                            ':werks' => $rqst->werks,
                                            ':arbpl' => $rqst->arbpl,
                                            ':ktext' => $rqst->ktext,
                                            ':budat' => $rqst->budat,
                                            ':tprog' => $rqst->tprog,
                                            ':begzt' => $rqst->begzt,
                                            ':endzt' => $rqst->endzt,
                                            ':zicap' => $rqst->zicap,
                                            ':zacap' => $rqst->zacap,
                                            ':zucap' => $rqst->zucap,
                                            ':zbcap' => $rqst->zbcap,
                                            ':zunam' => $rqst->zunam,
                                            ':zrmks' => $rqst->zrmks ));  
            $conn = new Util();
            $query = "select * from zpch  where objky = :objky";
            $param = array( ':objky' => $rqst->objky );      
            $item  = $conn->execQuery($query,$param,1);
            $conn = null;
            return $item; 
        }
        protected function modZpch($rqst) {
            $conn = $this->connect();
            $sqls = "update zpch set    werks = :werks,
                                        arbpl = :arbpl,
                                        budat = :budat,
                                        tprog = :tprog,
                                        begzt = :begzt,
                                        endzt = :endzt,
                                        einzt = :einzt,
                                        zicap = :zicap,
                                        zacap = :zacap,
                                        zucap = :zucap,
                                        zbcap = :zbcap,
                                        zunam = :zunam,
                                        zrmks = :zrmks,
                                where   objky = :objky";
            $stmt = $conn->prepare($sqls);
            $rset = $stmt->execute(array(   ':werks' => $rqst->werks,
                                            ':arbpl' => $rqst->arbpl,
                                            ':budat' => $rqst->budat,
                                            ':tprog' => $rqst->tprog,
                                            ':begzt' => $rqst->begzt,
                                            ':endzt' => $rqst->endzt,
                                            ':einzt' => $rqst->einzt,
                                            ':zicap' => $rqst->zicap,
                                            ':zacap' => $rqst->zacap,
                                            ':zucap' => $rqst->zucap,
                                            ':zbcap' => $rqst->zbcap,
                                            ':zunam' => $rqst->zunam,
                                            ':zrmks' => $rqst->zrmks,
                                            ':objky' => $rqst->objky ));  
            $conn  = new Util();
            $query = "select * from zpch where objky = :objky";
            $param = array( ':objky' => $rqst->objky );        
            $item = $conn->execQuery($query,$param,1);
            $conn = null;
            return $item; 
          
        }
        protected function setZpci($rqst) {
            $conn = $this->connect();
            $util = new Util();
            if($rqst->lmnga == 0 ) {
                $rqst->ztype = 'C';
            } else {
                $rqst->ztype = 'Q';
            }
            $sqls = "insert ignore 
                        into zpci(  objky,
                                    aufnr,
                                    vornr,
                                    ztype,
                                    ltxa1,
                                    gstrp,
                                    steus,
                                    matnr,
                                    maktx,
                                    psmng,
                                    zcytm,
                                    lmnga,
                                    meinh,
                                    zot00,
                                    zdt01,
                                    zdt02,
                                    zdt03,
                                    zdt04,
                                    zdt05, 
                                    zdt06,
                                    zdt07,
                                    zdt08,
                                    zcalc,
                                    zrmks)
                             values(:objky,
                                    :aufnr,
                                    :vornr,
                                    :ztype,
                                    :ltxa1,
                                    :gstrp,
                                    :steus,
                                    :matnr,
                                    :maktx,
                                    :psmng,
                                    :zcytm,
                                    :lmnga,
                                    :meinh,
                                    :zot00,
                                    :zdt01,
                                    :zdt02,
                                    :zdt03,
                                    :zdt04,
                                    :zdt05,
                                    :zdt06,
                                    :zdt07,
                                    :zdt08,
                                    :zcalc,
                                    :zrmks)"; 
            $stmt = $conn->prepare($sqls);
            $rset = $stmt->execute(array(   ':objky' => $rqst->objky,
                                            ':aufnr' => $rqst->aufnr,
                                            ':vornr' => $rqst->vornr,
                                            ':ztype' => $rqst->ztype,
                                            ':ltxa1' => $rqst->ltxa1,
                                            ':gstrp' => $rqst->gstrp,
                                            ':steus' => $rqst->steus,
                                            ':matnr' => $rqst->matnr,
                                            ':maktx' => $rqst->maktx,
                                            ':psmng' => $rqst->psmng,
                                            ':zcytm' => $rqst->zcytm,
                                            ':lmnga' => $rqst->lmnga,
                                            ':meinh' => $rqst->meinh,
                                            ':zot00' => $rqst->zot00,
                                            ':zdt01' => $rqst->zdt01,
                                            ':zdt02' => $rqst->zdt02,
                                            ':zdt03' => $rqst->zdt03,
                                            ':zdt04' => $rqst->zdt04,
                                            ':zdt05' => $rqst->zdt05,
                                            ':zdt06' => $rqst->zdt06,
                                            ':zdt07' => $rqst->zdt07,
                                            ':zdt08' => $rqst->zdt08,
                                            ':zcalc' => $rqst->zcalc,
                                            ':zrmks' => $rqst->zrmks ));   
            
            $query = "select * from zpci  where objky = :objky
                                            and aufnr = :aufnr
                                            and vornr = :vornr";
             $param = array( ':objky' => $rqst->objky,
                             ':aufnr' => $rqst->aufnr,
                             ':vornr' => $rqst->vornr);        
            $item = $util->execQuery($query,$param,1);
            $conn = null;
            return $item; 
        }
        protected function updtTot($rqst) {
            $conn = new Conn();
            $query = "select sum(zot00+zdt01+zdt02+zdt03+zdt04+zdt05+zdt06+zdt07+zdt08) as total from zpci
                      where objky = :objky";
            $param = array(':objky' => $rqst->objky);
            $item  = $conn->execQuery($query,$param,1);

            $query = "update zpch set zbcap = {$item->total} where objky = :objky" ;
            $param = array(':objky' => $rqst->objky);
            $item  = $conn->execQuery($query,$param,1);
            
            $conn  = null;
        }
        protected function modZpci($rqst) {
            $conn = $this->connect();
            $sqls = "update zpci set    ltxa1 = :ltxa1,
                                        matnr = :matnr,
                                        maktx = :maktx,
                                        psmng = :psmng,
                                        zcytm = :zcytm,
                                        lmnga = :lmnga,
                                        zot00 = :zot00,
                                        zdt01 = :zdt01,
                                        zdt02 = :zdt02,
                                        zdt03 = :zdt03,
                                        zdt04 = :zdt04,
                                        zdt05 = :zdt05,
                                        zdt06 = :zdt06,
                                        zdt07 = :zdt07,
                                        zdt08 = :zdt08,
                                        zrmks = :zrmks
                                where   objky = :objky 
                                  and   aufnr = :aufnr 
                                  and   vornr = :vornr ";
            $stmt = $conn->prepare($sqls);
            $rset = $stmt->execute(array(   ':ltxa1' => $rqst->ltxa1,
                                            ':matnr' => $rqst->matnr,
                                            ':maktx' => $rqst->maktx,
                                            ':psmng' => $rqst->psmng,
                                            ':zcytm' => $rqst->zcytm,
                                            ':lmnga' => $rqst->lmnga,
                                            ':zot00' => $rqst->zot00,
                                            ':zdt01' => $rqst->zdt01,
                                            ':zdt02' => $rqst->zdt02,
                                            ':zdt03' => $rqst->zdt03,
                                            ':zdt04' => $rqst->zdt04,
                                            ':zdt05' => $rqst->zdt05,
                                            ':zdt06' => $rqst->zdt06,
                                            ':zdt07' => $rqst->zdt07,
                                            ':zdt08' => $rqst->zdt08,
                                            ':zrmks' => $rqst->zrmks,
                                            ':objky' => $rqst->objky,
                                            ':aufnr' => $rqst->aufnr,
                                            ':vornr' => $rqst->vornr  ));  
            $util  = new Util();
            $query = "select * from zpci  where objky = :objky
                                            and aufnr = :aufnr
                                            and vornr = :vornr";
             $param = array( ':objky' => $rqst->objky,
                             ':aufnr' => $rqst->aufnr,
                             ':vornr' => $rqst->vornr);        
            $item = $util->execQuery($query,$param,1);
            $conn = null;

            return $item; 
          
        }
    }