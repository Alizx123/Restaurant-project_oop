<?php

namespace Aslam\Test\Controller;

use Aslam\Test\Model\User;
use Aslam\Test\public\Request;
use Aslam\Test\View;


class Register
{
    private $userModel;

   public function __construct()
   {
       $this->userModel = new User();
   } 

   public function showRegister()
   {
       View::Render('register.php');
   }

   public function handleRegister()
   {
       $userData = filter_input_array(INPUT_POST);
       

        if($this->userModel->findUserByUsername($userData['username'])){
            throw new \Exception("Username already Exists");
        }
        $password_hash = password_hash($userData['password'], PASSWORD_BCRYPT);
        $user = [
            'firstname' => $userData['firstname'],
            'middlename' => $userData['middlename'],
            'lastname' => $userData['lastname'],
            'username' => $userData['username'],
            'password' => $password_hash
        ];
        if($this->userModel->Register($user)){
            Request ::redirect('login/showLogin');
        }else{
            Request ::redirect('register/showRegister');
        }
    }   
          
        
}
