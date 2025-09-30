<?php
    namespace Contr;
    use Model\SAP;
    class SAPContr extends SAP {

        public function __construct() {
            
        }
        public function createWCenter($rqst) {
            $this->setWCenter($rqst);

        }
        public function createCapacity($rqst) {
            $this->setCapacity($rqst);

        }
        public function readOrder($rqst) {
            $this->getOrder($rqst);

        }

    }