<?php

namespace App\Http\Controllers;

use App\Http\Resources\CarCardResource;
use App\Models\Announcement_imgs;
use App\Models\CarCard;
use App\Models\Images;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;
use Junges\Kafka\Facades\Kafka;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function auth(Request $request){
        
        $user = User::where('email', $request->email)->first();


        if($user && Hash::check($request->password, $user->password)){
            return ["token" => $user->createToken("front")->plainTextToken];
        }
        else{
            throw ValidationException::withMessages([
                "ошибка авторизации"
            ]);
        }
        
    } 

    public function checkUser(Request $request){
        if(isset($request->token)){
            $token = PersonalAccessToken::findToken($request->token);

            if(!$token){
                return null;
            }
            $user = $token->tokenable;
            return $user;
        }

        return null;
    }

    public function registration(Request $request){
        $user = User::where('name',  $request->login)->where('email', $request->email)->first();

        if($user && Hash::check($request->password, $user->password)){
            throw ValidationException::withMessages([
                "ошибка регистрации"
            ]);
        }
        else{
            $model = new User;
            $model->name = $request->login;
            $model->email = $request->email;
            $model->avatar = 'user/avatar/avatar.webp';
            $model->background = 'user/background/background.webp';
            $model->password = Hash::make($request->password);
            $model->save();
        }

    } 


    public function createCard(Request $request){
       
        $model = new CarCard();
        $model->mark_id = $request->mark['id'];
        $model->category_id = $request->category;
        $model->model_id = $request->model['id'];
        $model->drive_id = $request->drive['id'];
        $model->transmission_id = $request->transmission['id'];
        $model->bodywork_id = $request->bodywork['id'];
        $model->color_id = $request->color['id'];
        $model->mileage = $request->mileage;
        $model->description = $request->description;
        $model->year = $request->year;
        $model->price = $request->price;

        $model->availability = $request->availability;
        $model->modification_id = $request->modification['id'];
        $model->complectation_id = 1;
        $model->user_id = $request->user['id'];
        $model->sign = false;
        $model->engine_id = $request->engine['id'];
        $model->location = $request->location;

        $model->save();

        foreach($request->photo as $image){
            $model = new Images();
            $model->image = $image;
            $model->save();
            
            $model = new Announcement_imgs();
            $model->image_id = Images::where('image', $image)->first()->id;
            $model->announcement_id = CarCard::where('description', $request->description)->first()->id;
            $model->save();
        }
        

        return $request->photo;
    }
    public function download(Request $request) {

        $file = Storage::disk('public')->put('Contents', $request->file('file'));

        return $file;
    }
    public function unload(Request $request) {

        Storage::disk('public')->delete($request['path']);
        return response('Successful', 200)->header('Content-Type', 'text/plain');
    }
    public function getCardLk(Request $request){

        return CarCardResource::collection(CarCard::where('user_id', $request->id)->paginate(10));
    }

    public function changeUser(Request $request){

        $background = $request->file('background');
        $avatar = $request->file('avatar');


        $oldPicture = User::where('id',  $request->userId)->first();
        if($oldPicture->background != 'user/background/background.webp'){
             Storage::disk('public')->delete($oldPicture->background);
        }
        if($oldPicture->avatar != 'user/avatar/avatar.webp'){
            Storage::disk('public')->delete($oldPicture->avatar);
        }
        if($request->hasFile('background')){
            $pathBack = Storage::disk('public')->put('user/background', $background);
        }
        if($request->hasFile('avatar')){
            $path = Storage::disk('public')->put('user/avatar', $avatar);
        }
        
        $model = User::where('id', $request->userId)->first();
        $model->name = isset($request->name)?$request->name:$model->name;
        $model->location = isset($request->location)?$request->location:$model->location;
        $model->avatar = isset($path)?$path:$model->avatar;
        $model->background = isset($pathBack)?$pathBack:$model->background;
        $model->save();

        return response([$path, $pathBack], 200)->header('Content-Type', 'text/plain');
    }
    
}
