<?php

namespace App\Controllers\auth;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Config\Session;
class authControl extends BaseController {
    public function login(){
        $alertScript = session()->getFlashdata('alertScript') ?? '';
        if($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)){
            $name = trim($_POST['name']);   
            $password =trim($_POST['password']);
            $userModel = new UserModel();
            $user = $userModel->where('name', $name)->first();
            if(!$userModel->where('name', $name)->first())
            {
                $alertScript = "
                Swal.fire({
                icon: 'error',
                title: 'Khong tim thay ten dang nhap',
                text: 'Vui long dang ky',
                confirmButtonText: 'Thu lai'
                })
            ";
            return view('templates/login', ['alertScript' => $alertScript]);
            }
            //check pass
            if(!password_verify($password,$user['password']))
            {
                $alertScript = "
                Swal.fire({
                icon: 'error',
                title: 'Mat khau khong dung',
                text: 'Vui long nhap lai',
                confirmButtonText: 'Thu lai'
                })
            ";
            return view('templates/login', ['alertScript' => $alertScript]);
            }else{
                $user_id = $userModel->where('name', $name)->first()['id'];
                $user_name = $userModel->where('name', $name)->first()['name'];
                $role = $userModel->where('name', $name)->first()['role'];
                session()->set('user_id', $user_id);
                session()->set('user_name', $user_name);
                session()->set('role', $role);
                if($role=='admin'){
                    return redirect()->to(base_url('admin'));
                } else {
                    return redirect()->to(base_url('user'));
                }
            }
        }
        return view('templates/login',  ['alertScript' => $alertScript]);
    }   
    public function register(){
        $alertScript = '';
        if($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)){
            $password = trim($_POST['password']);
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $checkpassword = trim($_POST['confirm_password']);
            $userModel = new UserModel();
            if($userModel->where('name', $name)->first()){
                $alertScript = "
                Swal.fire({
                icon: 'error',
                title: 'Tai khoan nay da ton tai roi',
                text: 'Vui long dat ten tai khoan khac',
                confirmButtonText: 'Thu lai'
                })
            ";
            return view('templates/register', ['alertScript' => $alertScript]);
            }
            if($userModel->where('email', $email)->first()){
                $alertScript = "
                Swal.fire({
                icon: 'error',
                title: 'Email nay da ton tai roi',
                text: 'Vui long doi email tai khoan khac',
                confirmButtonText: 'Thu lai'
                })
            ";
            return view('templates/register', ['alertScript' => $alertScript]);
            }
            if($checkpassword!=$password){
                $alertScript = "
                Swal.fire({
                icon: 'error',
                title: 'Mat khau khong trung',
                text: 'Vui long nhap lai mat khau',
                confirmButtonText: 'Thu lai'
                })
            ";
            return view('templates/register', ['alertScript' => $alertScript]);
            }
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $data = array(
                            'name' => trim($_POST['name']),
                            'email' => trim($_POST['email']),
                            'password' => $hashedPassword,
                        );
            if($userModel->insert($data)){
            return redirect()->to(base_url('login'))->with(
                'alertScript',
                "Swal.fire({ icon: 'success', title: 'Đăng ký thành công', text: 'Bạn có thể đăng nhập ngay.', showConfirmButton: false, timer: 1500 });"
            );
            } else {
                $alertScript = "
                Swal.fire({
                icon: 'error',
                title: 'Loi dang ky',
                text: 'Khong the dang nhap!',
                confirmButtonText: 'Thu lai'
                })
            ";
                return view('templates/register', ['alertScript' => $alertScript]);
            }
        }
        return view('templates/register', ['alertScript' => $alertScript,]);
    } 
    public function logout(){
        $alertScript = '';
        if($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)){
            $action = $_POST['logout_action'];
            if($action == 'logout'){
            session()->destroy();
                $alertScript = "
                        Swal.fire({
                        icon: 'success',
                        title: 'Dang xuat thanh cong',
                        confirmButtonText: 'Dong'
                        })
                    ";
            }
            return view('templates/home', ['alertScript' => $alertScript]);
        }
    }
}