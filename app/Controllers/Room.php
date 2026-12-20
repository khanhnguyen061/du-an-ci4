<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\RoomModel;
use App\Models\UserModel;

class Room extends BaseController{
    public function index(){
        $roomModel   = new RoomModel();
        $rooms = $roomModel->findAll();
        return view('templates/listroom', $rooms);     
    }
    public function insertRoom(){  
        $alertScript = '';
        $roomModel   = new RoomModel();
        if($_SERVER['REQUEST_METHOD']==='POST'){
            $admin_action = $_POST['admin_action']; 
            if($admin_action == 'add_room'){
                $name = $_POST['name'];
                $capacity = $_POST['capacity'];
                $location = $_POST['location'];
                $status = $_POST['status'];
                $data = [
                    'name' => $name,
                    'capacity' => $capacity,
                    'location' => $location,
                    'status' => $status,
                ];
                
                if($roomModel->insert($data)){
                    $alertScript = "
                    Swal.fire({
                    icon: 'success',
                    title: 'Dang ky thanh cong',
                    text: 'Dang chuyen huong...',
                    showConfirmButton: false,
                    timer: 1500
                    })
                ";
                }
                return view('templates/main', ['alertScript' => $alertScript]);
            }    
            
        }
        return view('templates/roomAdd').view('templates/main');
    }
   
}