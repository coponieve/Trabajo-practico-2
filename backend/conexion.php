<?php
    class conexion{
        private $host = "mysql";
        private $user = "root";
        private $name = "pedidos";
        private $password = "root";
        private $port ="3306";
        private $pdo;

        function __construct(){
            try{
                $this->pdo = new PDO("mysql:host=$this->host;port=$this->port;dbname=$this->name;charset=utf8",$this->user,$this->password); 
            }catch(Exception $e){
                print "no se pudo conectar".$e->getMessage();
            }
        }
        public function getConexion(){
            return $this->pdo;
        }
        /**
         * ejecuta la consulta que le pasamos con valores y devuelve el resultado
         * @param string $query La consulta sql.
         * @param array $valores Los valores asociados a la consulta.
         * 
         * @return array resultado de la consulta que le hacemos(devuelve un array de arrays)
         * 
         * @throws Exception Lanzara la exception si ocurre algun error con la consulta
        */
        public function Seleccionar($query,$valores=[]){
            try{
                $sentencia= $this->pdo->prepare($query);
                $sentencia->execute($valores); 
                return $sentencia->fetchAll(PDO::FETCH_ASSOC);
            }catch(Exception $e){
                echo "error con la consulta".$e->getMessage();
            }
        }
        /**
         * ejecuta la consulta que le pasamos con valores y devuelve el resultado
         * @param string $query La consulta sql.
         * @param array $valores Los valores asociados a la consulta.
         * 
         * @return array resultado de la consulta que le hacemos(devuelve un solo array)
         * 
         * @throws Exception Lanzara la exception si ocurre algun error con la consulta
        */
        public function SeleccionarUno($query, $valores=[]){
           try{
                $sentencia= $this->pdo->prepare($query);
                $sentencia->execute($valores); 
                return $sentencia->fetch(PDO::FETCH_ASSOC);
            }catch(Exception $e){
                echo 'error con la consulta'.$e->getMessage();
            }
        }
                /**
         * ejecuta la consulta que le pasamos con valores y devuelve el resultado
         * @param string $query La consulta sql.
         * @param array $valores Los valores asociados a la consulta.
         * 
         * @return bool nos dira true si hubo cambios y false si no hay cambios
         * 
         * @throws Exception Lanzara la exception si ocurre algun error con la consulta
        */
        public function Ejecutar($query,$valores=[]){
            try{
                $sentencia= $this->pdo->prepare($query);
                $resultado =$sentencia->execute($valores);
                return $resultado;
            }catch(Exception $e){
                echo "error de la consulta". $e->getMessage();
            }
        } 
    }
?>