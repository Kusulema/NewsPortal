<?php
class Database {
    private $conn;
    private $host;
    private $user;
    private $password;
    private $baseName;

    function __construct() {
        $this->host = 'localhost';
        $this->user = 'root';
        $this->password = ''; // ПРОВЕРЬТЕ, что пароль для root в XAMPP пустой!
        $this->baseName = 'newsportal'; // ПРОВЕРЬТЕ, что такая БД существует!
        $this->connect();
    }

    function __destruct() {
        $this->disconnect();
    }


    function connect() {
        // Условие 'if ($this->conn)' не нужно, если метод вызывается только один раз
        // из конструктора, когда $this->conn всегда null.
        // Если вы хотите избежать повторного подключения, логика должна быть такой:
        if ($this->conn == null) {
            try {
                // Если XAMPP использует другой порт (например, 33060), нужно указать его
                $dsn = 'mysql:host='.$this->host.';dbname='.$this->baseName;
                
                $this->conn = new PDO($dsn, $this->user, $this->password, array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8'));
                // Установка режима ошибок PDO
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            } catch (Exception $e) {
                // Если подключение не удалось, здесь будет выведено сообщение, 
                // и выполнение скрипта остановится.
                die('Connection failed: ' . $e->getMessage());
            }
        }
        
        // Возвращаем объект соединения
        return $this->conn;
    }


    function disconnect() {
        if ($this->conn) {
            $this->conn = null;
        }
    }

    function getOne($query) {
        // Ошибка возникала здесь, потому что $this->conn был null
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_ASSOC);
        $response = $stmt->fetch();
        return $response;
    }

    function getAll($query) {
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_ASSOC);
        $response = $stmt->fetchAll();
        return $response;
    }

    function executeRun($query) {
        $response = $this->conn->exec($query);
        return $response;
    }

}
?>