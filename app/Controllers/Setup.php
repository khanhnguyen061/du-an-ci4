<?php

namespace App\Controllers;

use Exception;

class Setup extends BaseController
{
    public function index()
    {
        $migration = service('migrations');
        try{
            $migration->latest();
            echo 'Migration setup successful';
        } catch (Exception $e){
            echo 'Error in creating database ' . $e->getMessage();
        }
    }
    public function dropTable(){
        $migration = service('migrations');
        try {
            $migration->regress(0);
            echo 'Migration drop successful';
        } catch (Exception $e){
            echo 'Error in drop databas' . $e->getMessage();
        }
    }
    public function userSeed(){
        $seeder = \Config\Database::seeder();
        try{
            $seeder->call('UserSeeder');
            echo 'Seeding setup successfull';
        } catch (Exception $e){
            echo 'Error in instering data in database ' . $e->getMessage(); 
        }
    }
}
