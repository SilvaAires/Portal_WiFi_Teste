<?php
    class userModel{
        private $id;
        private $username;
        private $attribute;
        private $op;
        private $value;
        public function __construct(){
            if (func_num_args() != 0) {
                $atributos = func_get_args()[0];
                foreach ($atributos as $atributo => $valor) {
                    if(isset($valor) && property_exists(get_class($this), $atributo)){
                        $this->$atributo = $valor;
                    }    			
                }
            }
        }
        function atualizar($atributos) {
            foreach ($atributos as $atributo => $valor) {
                if(isset($valor) && property_exists(get_class($this), $atributo)){            	
                    $this->$atributo = $valor;
                }
            }
        }
        public function getId(){
            return $this->id;
        } 
        public function setId($id){
            $this->id = $id;
        }
        public function getUsername(){
            return $this->username;
        } 
        public function setUsername($username){
            $this->username = $username;
        }
        public function getAttribute(){
            return $this->attribute;
        } 
        public function setAttribute($attribute){
            $this->attribute = $attribute;
        }
        public function getOp(){
            return $this->op;
        } 
        public function setOp($op){
            $this->op = $op;
        }
        public function getValue(){
            return $this->value;
        } 
        public function setValue($value){
            $this->value = $value;
        }
        
        public function __toString(){
            return " id: " . $this->id . 
                   " username: " . $this->username . 
                   " attribute: " . $this->attribute . 
                   " op: " . $this->op . 
                   " value: " . $this->value . 
                   "<br><br>";
        } 
    }
?>