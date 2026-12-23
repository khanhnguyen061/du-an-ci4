<?php

namespace App\Controllers\auth;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Config\Session;
class authControl extends BaseController {
    public function login(){
        if($this->request->is('post') && !empty($this->request->getPost())){
            $name = trim($this->request->getPost('name'));   
            $password =trim($this->request->getPost('password'));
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
                $alertScript = "
                Swal.fire({
                icon: 'su',
                title: 'Mat khau khong dung',
                text: 'Vui long nhap lai',
                confirmButtonText: 'Thu lai'
                })
                ";
                $user_id = $userModel->where('name', $name)->first()['id'];
                $user_name = $userModel->where('name', $name)->first()['name'];
                $role = $userModel->where('name', $name)->first()['role'];
                session()->set('user_id', $user_id);
                session()->set('user_name', $user_name);
                session()->set('role', $role);
                if($role=='admin'){
                    return redirect()->to(base_url('admin'))->with(
                'alertScript',
                "Swal.fire({ icon: 'success', title: 'Đăng nhập thành công', showConfirmButton: false, timer: 1500 });"
            );
                } else {
                    return redirect()->to(base_url('user'))->with(
                'alertScript',
                "Swal.fire({ icon: 'success', title: 'Đăng nhập thành công', showConfirmButton: false, timer: 1500 });"
            );
                }
            }
        }
        return view('templates/login');
    }   
    public function register(){
        $alertScript = '';
        $this->request->getPost('confirm_password');
        if($this->request->is('post') && !empty($this->request->getPost())){
            $password = $this->request->getPost('password');
            $name = $this->request->getPost('name');
            $email = $this->request->getPost('email');
            $checkpassword = $this->request->getPost('confirm_password');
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
                            'name' => $name,
                            'email' => $email,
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
    public function logout()
{
    if ($this->request->is('post') && $this->request->getPost('logout_action') === 'logout') {
        $session = session();
        $session->remove(['user_id', 'user_name', 'role']);
        $session->regenerate();
        $session->setFlashdata(
            'alertScript',
            "Swal.fire({ icon: 'success', title: 'Đăng xuất thành công', showConfirmButton: false, timer: 1500 });"
        );
    }

    return redirect()->to(base_url('home'));
}
}