<?php

namespace App\Http\Controllers;

use DOMDocument;
use DOMXPath;

use App\Models\Marka;
use App\Models\Models;
use Illuminate\Http\Request;
use App\Helpers\ParserMarkaAuto as HelpersParserMarkaAuto;
use App\Http\Resources\CarCardResource;
use App\Http\Resources\MarkResource;
use App\Http\Resources\SpecificationResource;
use App\Jobs\TestWork;
use App\Models\Bodywork;
use App\Models\CarCard;
use App\Models\Color;
use App\Models\Drive;
use App\Models\Engine;
use App\Models\Images;
use App\Models\Modification;
use App\Models\Specification;
use App\Models\Transmission;
use App\Models\User;
use Database\Seeders\ColorSeeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\PersonalAccessToken;
use Junges\Kafka\Facades\Kafka;
use Illuminate\Support\Str;

class IndexController extends Controller

{
    public function getFieldCars(){

        $marks = new Marka;

        return $marks->marksAndModels();
    }


    public function getSpecifications(Request $request){
        $token = PersonalAccessToken::findToken($request->token);
        $user = $token->tokenable;
        $data = [];
        $data['color'] = Color::get();
        $data['drive'] = Drive::get();
        $data['tranmission'] =Transmission::get();
        $data['engine'] = Engine::get();
        $data['bodywork'] = Bodywork::get();
        $data['mode'] = Modification::get();
        $data['user'] = $user;
        return $data; 
    }
    public function test(){
        $users = User::get();
        dd($users[1]->id);
    }

}
