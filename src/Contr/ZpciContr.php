<?php
    namespace Contr;
    use Model\Zpci;
    class ZpciContr extends Zpci {
        public function __construct() {
        }
        public function createZpch($rqst) {
            $item = $this->setZpch($rqst);
            return $item;
        }
        public function modifyZpch($rqst) {
            $item = $this->modifyZpch($rqst);
            return $item;
        }
        public function createZpci($rqst) {
            $item = $this->setZpci($rqst);
            return $item;
        }
        public function modifyZpci($rqst) {
            $item = $this->modZpci($rqst);
            return $item;
        }
    }