<?php
    namespace Model;
    use \PDO;
    class Util extends \PDO {
        private  $host = "agilesaptech.com";
        private  $user = "agiletwn_pmi_mfg";
        private  $pass = "agiletwn_pmi_mfg";
        private  $dbnm = "agiletwn_pmi_mfg";
        private  $options;
        private  $conn;
        public function __construct() {
        }
        public function connect() {
            try {
                $this->options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Enable exceptions
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ, // Set fetch mode to associative array
                    PDO::ATTR_EMULATE_PREPARES => false // Disable emulated prepared statements
                ];
                $this->conn = new PDO("mysql:host={$this->host};dbname={$this->dbnm};charset=utf8;", $this->user,$this->pass,$this->options);
            } catch (\PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }
            return $this->conn;
        }
        public function execQuery($query, $param = [],$rows = 0 ) {
            $conn = $this->connect();
            $stmt = $conn->prepare($query);
            $rset = $stmt->execute($param);
            if($stmt->rowCount() > 0 ) {
                if ( $rows == 1 ) {
                    return $stmt->fetch();
                } else {
                    return $stmt->fetchAll();
                } 
            } 
        }
        public function writeLog($message) {
            $logFile = 'error_log';
            $logMesg = date('Y-m-d H:i:s') . " - " . $message . PHP_EOL;
            file_put_contents($logFile, $logMesg, FILE_APPEND);
        }
        function setConf($rqst) {
            $api_url = "https://prd.pmipl.in:44300/sap/bc/bsp/sap/zprd_conf/zprd_updt.html";
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $api_url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $rqst);
            $resp = curl_exec($ch);

            // Check for errors
            if(curl_errno($ch)) {
                echo 'Error:' . curl_error($ch);
            } else {
                return  json_decode($resp);
            }

            // Close the cURL session
            curl_close($ch);
        }
        function readCap($rqst) {
            $api_url = "https://prd.pmipl.in:44300/sap/bc/bsp/sap/zprd_conf/read_wcap.html";
            $params = [
                'werks' => '1110',
                'arbpl' => '1110117',
                'kapdt' => '2025-04-14',
                'tprog' => 'PMS1'
            ];
            $query = http_build_query($params);
            $api_url = $api_url.'?'.$query;
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $api_url);
            // curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            // curl_setopt($ch, CURLOPT_POSTFIELDS, $rqst);
            $resp = curl_exec($ch);

            // Check for errors
            if(curl_errno($ch)) {
                echo 'Error:' . curl_error($ch);
            } else {
                return  json_decode($resp);
            }

            // Close the cURL session
            curl_close($ch);
        }
        public function __destruct() {
            // $this->close(); 
        }
    }
