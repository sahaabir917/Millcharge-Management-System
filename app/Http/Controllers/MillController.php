<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\usermill;
use DB;

class MillController extends Controller
{
    public function addMill(Request $request){
    	$abc = usermill::insertGetId([
            "milluser"=> $request->milluser,
			"hostel_id"=> $request->hostel_id,
			"millamount"=> $request->millamount,
			"mill_date"=> $request->mill_date,
			"mill_month"=> $request->mill_month,
			"mill_year"=> $request->mill_year
            ]);

        $getmill = usermill::where("id",$abc)->get();

         return ["data"=>$getmill];
    }
    
    public function deleteMill(Request $request){
         $mill_id  = $request->mill_id;
        $abc =  DB::table('usermills')->where('id', $mill_id)->delete();
        return response()->json(["data"=>"data deleted"]);
    }
  
}
