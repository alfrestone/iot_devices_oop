<?php
    class location {
        private $id;
        private $name;
        private $address;
        private $description;

        public function __construct($id,$name,$address,$description)
        {
            $this -> id = $id;
            $this -> name = $name;
            $this -> address = $address;
            $this -> description = $description;
        }

        public function get_name() {
            return $this -> name;
        }

        public function get_address() {
            return $this ->address;
        }

        public function get_description() {
            return $this -> description;
        }
        
        public function get_id() {
            return $this -> id;
        }

        public function set_name($name) {
            if(trim($name) !== "") {
                $this -> name = trim($name);
            }
        }

        public function set_address($address) {
            if(trim($address) !== "") {
                $this -> address = trim($address);
            }
        }

        public function set_description($description) {
            if(trim($description) !== "") {
                $this -> description = trim($description);
            }
        }
    }
?> 