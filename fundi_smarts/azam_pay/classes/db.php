<?php

class db{

private $dbname = "fund_fundishop_db";
private $dbhost = "localhost";
private $dbuser = "fund_fundishop_user";
private $dbpwd = "fundishop_password";

protected function connect(){

$dsn = 'mysql:host='.$this->dbhost.';dbname='.$this->dbname.'';
$pdo = new PDO($dsn, $this->dbuser, $this->dbpwd);

$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
return $pdo;

}




}


?>