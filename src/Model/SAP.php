<?php
    namespace Model;
    use Model\Util;
    class SAP extends Util {
        protected function setWCenter($rqst) {
            $conn = $this->connect();
            foreach($rqst->items as $item) {
                $item->objky = "{$item->werks}{$item->arbpl}";
                $sqls = "INSERT INTO wcenter  ( objky,
                                                werks,
                                                arbpl, 
                                                objnm,
                                                objty,
                                                objid,
                                                kapid )
                                      values  ( :objky,
                                                :werks,
                                                :arbpl,
                                                :objnm,
                                                :objty,
                                                :objid,
                                                :kapid ) 
                            ON DUPLICATE KEY UPDATE 
                                werks  = values(werks),
                                arbpl  = values(arbpl),
                                objnm  = values(objnm),
                                objty  = values(objty),
                                objid  = values(objid),
                                kapid  = values(kapid),
                                cngdt  = NOW()";

                $stmt = $conn->prepare($sqls);
                $stmt->execute(array(   $item->objky,
                                        $item->werks,
                                        $item->arbpl,
                                        $item->ktext,
                                        $item->objty,
                                        $item->objid,
                                        $item->kapid));
            }
            $conn = null;
        }
        protected function setCapacity($rqst) {
            $conn = $this->connect();
            foreach($rqst->items as $item) {
                $item->ztunt = 'MIN';
                $item->tagnr = str_pad($item->tagnr, 3, "0", STR_PAD_LEFT);
                $item->objky = "{$item->werks}{$item->arbpl}{$item->tagnr}{$item->tprog}";
                $sqls = "INSERT INTO capacity ( objky, 
                                                werks,
                                                arbpl,
                                                tagnr,
                                                tprog,
                                                schnr,
                                                kurzt,
                                                langt,
                                                einzt,
                                                anzhl,
                                                zicap,
                                                ztunt,
                                                cngdt ) 
                                      values  (:objky,
                                               :werks,
                                               :arbpl,
                                               :tagnr,
                                               :tprog,
                                               :schnr,
                                               :kurzt,
                                               :langt,
                                               :einzt,
                                               :anzhl,
                                               :zicap,
                                               :ztunt,
                                               now() ) 
                            ON DUPLICATE KEY UPDATE 
                                    werks = values(werks),
                                    arbpl = values(arbpl),
                                    tagnr = values(tagnr),
                                    tprog = values(tprog),
                                    schnr = values(schnr),
                                    kurzt = values(kurzt),
                                    langt = values(langt),
                                    einzt = values(einzt),
                                    anzhl = values(anzhl),
                                    zicap = values(zicap),
                                    ztunt = values(ztunt),
                                    cngdt = NOW()";

                $stmt = $conn->prepare($sqls);
                $stmt->execute(array(   $item->objky,
                                        $item->werks,
                                        $item->arbpl,
                                        $item->tagnr,
                                        $item->tprog,
                                        $item->schnr,
                                        $item->kurzt,
                                        $item->langt,
                                        $item->einzt,
                                        $item->anzhl,
                                        $item->zicap,
                                        $item->ztunt));
            }
            $conn = null;
        }
      protected function getOrder($rqst) {
        $rqst->im_werks = substr($rqst->objky,0,4);
        $rqst->im_arbpl = substr($rqst->objky,4,6);
        $rqst->im_aufnr = str_pad($rqst->im_aufnr, 12, "0", STR_PAD_LEFT);
        $query =  [ 'im_werks' => $rqst->im_werks,
                    'im_arbpl' => $rqst->im_arbpl,
                    'im_aufnr' => $rqst->im_aufnr ];
        $headr =  [ 'Accept' => 'application/json'];
        try {
            $resp = $client->request('GET',"/sap/bc/bsp/sap/zprd_conf/read_afpo.html", ["query" => $query,"header" => $headr]);  
            return  $resp->getBody()->getContents();
        } catch (RequestException $e) {
            if ($e->hasResponse()) {
                echo "Error Response: " . $e->getResponse()->getBody();
            } else {
                echo "Request Error: " . $e->getMessage();
            }
        }
      }
    }