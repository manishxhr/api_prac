<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Logging\OpenTestReporting\Status;

use function PHPUnit\Framework\isNull;

class UserApiController extends Controller
{
    
    public function create(Request $request){
    //    $data= $request->validate([
    //         'name'=>'required',
    //         'email'=>'required|email',
    //         "password"=>'required',
    //     ]);
    
    //     

    //validation for api (to return data in json format)
          $validator = Validator::make($request->all(),[
            'name'=>'required',
            'email'=>'required|email|unique:users,email',
            'password'=>'required'
        ]);
            if($validator->fails()){
                return response()->json($validator->messages(),400);
            }
            else{
               $data=  $validator->validated();
                $user=User::create($data);
                if($user == null){
                    return response()->json(['message'=>'internal server error'],500);
                }

                return response()->json($user,200);

            }

            // return $request->all();

            //             try {
            //     $user = User::create($data);
            // } catch (\Exception $e) {
            //     return response()->json(['message' => 'Internal server error'], 500);
            // }
    }

    public function index(){
       $users= User::all();
        if(count($users)>0){
            $data=[
                'message'=>count($users).' users found',
                'status'=>1,
                'data'=>$users
            ];
            return response()->json($data,200);
        }
        else{
            $data=[
                'message'=>'no users found',
                'status'=>0,

            ];
            return response()->json($data,200);
        }
    }


    public function show($id){
        $user= User::find($id);
        
        if(is_null($user)){
            $data=[
                'message'=>'no user found with this id',
                'status'=>0
            ];
        }
        else{
            $data=[
                'message'=>'user found',
                'status'=>1,
                'data'=>$user
            ];
        }
        return response()->json($data,200);

    }


    public function delete($id){
        $user = User::find($id);
        if(is_null($user)){
            $data=[
                'message'=>'user not found',
                'status'=>0
            ];
            $code=404;
        }
        else{
            try {
                $user->delete();
                $data=[
                    'message'=>'user deleted successfully',
                    'status'=>1
                ];
                $code=200;
            } catch (\Exception $error) {
                $data=[
                    "message"=>'internal server error',
                    'status'=>0
                ];
                $code=500;

            }
        }
        return response()->json($data,$code);
    }


}
