<?php

require_once "model/Contact.php";

class ContactController{

    public function index(){

        $contact = new Contact();
        $contacts = $contact->getAll();

        require_once "views/contacts/index.php";
    }

    public function create(){

        require_once "views/contacts/create.php";

    }

    public function save(){

        if(isset($_POST)){

            $name=$_POST['name'];
            $email=$_POST['email'];
            $phone=$_POST['phone'];

            if($name && $email && $phone){

                $contact=new Contact();
                $contact->save($name,$email,$phone);

            }

        }

        header("Location:index.php");
    }

    public function edit(){

        if(isset($_GET['id'])){

            $id=$_GET['id'];

            $contact=new Contact();
            $contact=$contact->getById($id);

            require_once "views/contacts/edit.php";
        }

    }

    public function update(){

        if(isset($_POST)){

            $id=$_POST['id'];
            $name=$_POST['name'];
            $email=$_POST['email'];
            $phone=$_POST['phone'];

            $contact=new Contact();
            $contact->update($id,$name,$email,$phone);

        }

        header("Location:index.php");

    }

    public function delete(){

        if(isset($_GET['id'])){

            $id=$_GET['id'];

            $contact=new Contact();
            $contact->delete($id);

        }

        header("Location:index.php");

    }

}