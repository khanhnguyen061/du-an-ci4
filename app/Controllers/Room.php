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
        if($this->request->is('post')){
            $admin_action = $this->request->getPost('admin_action'); 
            if($admin_action == 'add_room'){
                $name = $this->request->getPost('name');
                $capacity = $this->request->getPost('capacity');
                $location = $this->request->getPost('location');
                $status = $this->request->getPost('status');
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
               
            }        
        }
        return view('templates/roomAdd',['alertScript' => $alertScript]);
    }
   
}