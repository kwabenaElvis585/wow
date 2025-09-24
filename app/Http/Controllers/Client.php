<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Client extends Controller
{
    //
    /**
     * the controller function contain CREATE,READ,UPDATE,DELETE (CRUD) METHODS
     */
    public function __construct()
    {
        
    }

    public function view(){
        //view clients(users)
    }

    public function edit($id){
       //edit clients(users)
    }

    public function store(Request $request){
            //create new clients(users)
    }

    public function clientInfo($user_id){
          //add client(registered users) organisation info
    }
    
}
