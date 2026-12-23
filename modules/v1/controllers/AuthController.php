<?php

declare(strict_types=1);

namespace app\modules\v1\controllers;

use Yii;
use yii\rest\Controller;
use app\models\User;

class AuthController extends Controller
{
    protected function verbs()
    {
        
        return [
            'login' => ['POST'],
            'resetpassword'=>['POST']
        ];
    }

     // Login
    public function actionLogin()
    {
        
        $request = Yii::$app->request;
        //get Request Raw Body
        $request = $request->getRawBody();
        //Convert posted values to array
        $postedjson = json_decode($request,true);
        //parse array value
        $username = $postedjson["username"];
        $password = $postedjson["password"];
        
        // print_r($postedjson);
        //die();
        
        //$response = [];
        
        // validasi jika kosong
        
        if (empty($username) || empty($password)) {
            
            //$response=$postedjson;
            //$postedjson = print_r($request);
            return [
                'status' => false,
                'message' => 'Username and Password is empty !',
                'data' => '',
                'token'=>'',
                'msg'=>'',
            ];
            
            
        }
        
        
        // cari di database, ada nggak username dimaksud
        $user = User::findByUsername($username);
        // jika username ada maka
        if (!empty($user)) {
            // check, valid nggak passwordnya, jika valid maka bikin
            
            if ($user->authenticate($password)) {
                
                $token=$user->generateJWT();
                
                //Generate Log
                
                
                return  [
                    'status' => true,
                    'message' => 'Login successful',
                    'userinfo'=>$user->attributes,
                    'token'=>$token,
                    
                ];
                
                //$this->insertLogs('Hrms Mobile',true,$user->id);
                
            }                // Jika password salah maka bikin response seperti ini
            else {
                return  [
                    'status' => false,
                    'message' => 'Incorrect password!',
                    'token' => ''
                ];
            }
        }            // Jika username tidak ditemukan bikin response kek gini
        
        
        return  [
            'status' => false,
            'message' => 'Invalid login credentials!',
            'token' => ''
        ];
         
        
    }//end of login
    
}
