<?php

namespace App\Http\Controllers;


use App\Http\Resources\CarCardResource;
use App\Http\Resources\CharacterResource;
use App\Http\Resources\ModelResource;
use App\Models\CarCard;
use App\Models\Specification;
use App\Models\Announcement_imgs;
use App\Models\Images;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\Marka;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use App\Helpers\ParserColorAuto as HelpersParserColorAuto;
use App\Models\Models;

class AdminController extends Controller
{
    public function dashboard(){
        return view('admin.pages.dashboard');
    }

    public function login(){
        return view('admin.pages.login');
    }

    public function loginRequest(Request $request){
        
        $validator = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($validator)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return redirect()->route('login');
    }

    public function applicationsList(Request $request){

        // $cards = CarCard::get();
       
        if($request->session()->has('id')){
            $cards = CarCard::with('images')->orderBy('id','ASC')->paginate(1);
        }
        else{
            $cards = CarCard::with('images')->orderBy('id','desc')->paginate(1);
        }
        

        foreach ($cards as $card) {
            $card->first_image = $card->images->first();
        }
        
        return view('admin.pages.applications_list', compact('cards'));
    }

    public function runParser(){
        return view('admin.pages.parser_table');
    }
    public function parserDispatch(){
        Artisan::call('app:add-colors',[]);
        Artisan::call('app:parser',[]);
        return redirect()->back();

    }
    public function test(){
        dd(Storage::get('Contents/tixYrvQEe7T9ux0FPFqkknZM0vVjZuTmsNRpeg9s.jpg'));
        return CarCardResource::collection(CarCard::all());
    //    $parser = new HelpersParserColorAuto();
    //     $mark = Marka::where('name', 'Chevrolet')->first();
    //     $html = $parser->fetchUrl('https://otoba.ru/auto/chevrolet.html#captiva');
    //     // dd($html);
    //     if($html){
    //         $dom = $parser->parseHTML($html);
            
    //         $data = $parser->getElementsByClass($dom, 'rubr-title');
    //         // $data = $parser->getElementsByClass($dom, 'tabl-modif-body-1');

    //         dd($data);
    //         foreach($data as $model){
    //             $data = new Models();
    //             $data->model = $model;
    //             $data->mark_id = $mark->id;
    //         }
    //         dd($data);
    //     }
        
    }
    public function sortId(Request $request){
        if($request->session()->has('id')){
            $request->session()->forget('id');

        }
        else{
            $request->session()->put('id', 'ASC');
        }
        
        return redirect()->back();
    }


    // public function deleteApplications($id){
    //     $card = CarCard::where('id', $id)->first();
    //     if(!$card){
    //         return redirect()->route('applicationsList');
    //     }
    //     $card->delete();
    //     return redirect()->route('applicationsList');
    // }

}
