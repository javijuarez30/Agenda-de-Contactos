<?php

require_once "config/database.php";

class Contact{

    private $db;

    public function __construct(){
        $database = new Database();
        $this->db = $database->connect();
    }

    public function getAll(){

        $sql="SELECT * FROM contacts";
        return $this->db->query($sql);

    }

    public function save($name,$email,$phone){

        $sql="INSERT INTO contacts(name,email,phone)
              VALUES('$name','$email','$phone')";

        return $this->db->query($sql);

    }

    public function getById($id){

        $sql="SELECT * FROM contacts WHERE id=$id";
        return $this->db->query($sql)->fetch_object();

    }

    public function update($id,$name,$email,$phone){

        $sql="UPDATE contacts 
              SET name='$name',email='$email',phone='$phone'
              WHERE id=$id";

        return $this->db->query($sql);

    }

    public function delete($id){

        $sql="DELETE FROM contacts WHERE id=$id";
        return $this->db->query($sql);

    }

}