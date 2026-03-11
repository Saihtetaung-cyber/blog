<?php 
    try{
        $sever_name = "localhost";
        $dbname = "my_blog";
        $dbuser="root";
        $password ="";

        //data sourse name
        $dsn = "mysql:host=$sever_name;dbname=$dbname";

        $conn =new PDO($dsn,$dbuser,$password);

        $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

        //echo "connection success";
    }catch (PDOException $e){
        die("connection fail".$e->getMessage());
    }
?>