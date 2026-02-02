<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use App\credit;
use App\allhostel;
use App\allhosteluserinfo;
use DB;
class CreditController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // // $uploaded_files = $request->file->store('public/uploads/');
        // // return ["result"=>$uploaded_files];
        // $file_name = time().'.'.$request->picture->extension();
        // $request->picture->move(public_path('images'),$file_name);
        // $path = "public/images/$file_name";
        // return ["result"=>$path];

        $image = new Image;
        $getImage = $request->image;
        if($getImage!=null){
             $imageName = time().'.'.$getImage->extension();
        }
        else{
            $imageName = "defaultmoney.png";
        }
       
        $imagePath = public_path(). '/uploads/';
        $image->path = $imagePath;
        $image->image = $imageName;
        

        $getImage->move($imagePath, $imageName);
        $file_name = $imageName;
        // return ["result"=>$file_name];
        $abc = credit::insertGetId([
            'credit_date' => $request->credit_date,
            'credit_amount' => $request->credit_amount,
            'credit_description' => $request->credit_description,
            'notes' => $request->notes,
            'credit_month' => $request->credit_month,
            'credit_year' => $request->credit_year,
            'creditedBy' => $request->creditedBy,
            'credit_image' => $file_name,
            'credit_hostel_id' => $request->credit_hostel_id
            ]);

        $getcredit = credit::where("id",$abc)->get();

         return ["data"=>$getcredit];

    }


    public function hostelrequest(Request $request){
        $hostel_id = $request->hostel_id;
        
    $requests = DB::table("allhosteluserinfos")
                ->join("users","allhosteluserinfos.user_id","users.id")
                ->select("allhosteluserinfos.id","users.name","users.email")
                ->where("allhosteluserinfos.hostel_id",$hostel_id)
                ->where("isconfirmed","no")
                ->get();
             
             return response()->json(["requests"=>$requests]); 
    }
    
    
      public function hostelmembers(Request $request){
        $hostel_id = $request->hostel_id;
        
    $requests = DB::table("allhosteluserinfos")
                ->join("users","allhosteluserinfos.user_id","users.id")
                ->select("allhosteluserinfos.id","users.name","users.email")
                ->where("allhosteluserinfos.hostel_id",$hostel_id)
                ->where("isconfirmed","yes")
                ->get();
             
             return response()->json(["requests"=>$requests]); 
    }
    
    
    
    
     public function confirmhostelrequest(Request $request){
        $isconfirm = $request->isconfirm;
        $request_id = $request->id;
        
        if($isconfirm == "yes"){
            
             DB::table('allhosteluserinfos')
              ->where('id', $request_id )
              ->update(['isconfirmed' => "yes"]);
              
         return response()->json(["requests"=>"assign to hostel"]);       
        }
        
        else if($isconfirm == "no"){
             DB::table('allhosteluserinfos')->where('id',$request_id)->delete();
        return response()->json(["data"=>"user request deleted succesfully"]);
        }
        
            
    }
    

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
    
    public function deleteCredit(Request $request){
        $credit_id = $request->credit_id;
        DB::table('credits')->where('id', $credit_id)->delete();
        return response()->json(["data"=>"data deleted"]);
    }
     
    
    public function getCreditWithMonth(Request $request){
        
           $allcredits = DB::table("credits")
             ->join("allhostels","credits.credit_hostel_id","allhostels.id")
            ->join("users","credits.creditedBy","users.id")
            ->select("credits.id","credit_date","credit_amount","credit_description","notes","credit_month","credit_year","creditedBy","credit_image","credit_hostel_id","allhostels.hostel_name","users.name")
            ->where("credit_hostel_id",$request->hostel_id)
            ->where("credit_month",$request->month)
            ->where("credit_year",$request->year)
            ->orderBy('credits.id', 'desc')
            ->get();
            
            // dd($allcredits);

            return response()->json(["data"=>$allcredits]); 
        
        
        
    }
    
    public function getCredit(Request $request){
       
        $hostel_id = $request->hostel_id;
        $is_current_month = $request->is_current_month;
        $isAll = $request->isAll;
        
        
        
        if($isAll == "no"){
            
             if($is_current_month == "yes"){

            $month = date('m');
            $year = date('Y');


            $allcredits = DB::table("credits")
          ->join("allhostels","credits.credit_hostel_id","allhostels.id")
            ->join("users","credits.creditedBy","users.id")
            ->select("credit_date","credit_amount","credit_description","notes","credit_month","credit_year","creditedBy","credit_image","credit_hostel_id","allhostels.hostel_name","users.name")
            ->where("credit_hostel_id",$hostel_id)
            ->where("credit_month",$month)
            ->where("credit_year",$year)
            ->orderBy('credits.id', 'desc')
            ->paginate(10);
            
            // dd($allcredits);

            return response()->json($allcredits); 

        }
        else if($is_current_month == "no"){
            $allcredits = DB::table("credits")
          ->join("allhostels","credits.credit_hostel_id","allhostels.id")
            ->join("users","credits.creditedBy","users.id")
            ->select("credit_date","credit_amount","credit_description","notes","credit_month","credit_year","creditedBy","credit_image","credit_hostel_id","allhostels.hostel_name","users.name")
            ->where("credit_hostel_id",$hostel_id)
            ->where("credit_date",$request->credit_date)
            ->orderBy('credits.id', 'desc')
            ->paginate(10);

            return response()->json($allcredits);   
        }
            
        }
        
        
        else if($isAll == "yes"){
        
         if($is_current_month == "yes"){

            $month = date('m');
            $year = date('Y');


            $allcredits = DB::table("credits")
             ->join("allhostels","credits.credit_hostel_id","allhostels.id")
            ->join("users","credits.creditedBy","users.id")
            ->select("credit_date","credit_amount","credit_description","notes","credit_month","credit_year","creditedBy","credit_image","credit_hostel_id","allhostels.hostel_name","users.name")
            ->where("credit_hostel_id",$hostel_id)
            ->where("credit_month",$month)
            ->where("credit_year",$year)
            ->orderBy('credits.id', 'desc')
            ->get();
            
            // dd($allcredits);

            return response()->json(["data"=>$allcredits]); 

        }
        else if($is_current_month == "no"){
            $allcredits = DB::table("credits")
          ->join("allhostels","credits.credit_hostel_id","allhostels.id")
            ->join("users","credits.creditedBy","users.id")
            ->select("credit_date","credit_amount","credit_description","notes","credit_month","credit_year","creditedBy","credit_image","credit_hostel_id","allhostels.hostel_name","users.name")
            ->where("credit_hostel_id",$hostel_id)
            ->where("credit_date",$request->credit_date)
            ->orderBy('credits.id', 'desc')
            ->get();

            return response()->json(["data" => $allcredits]);   
        }
        }

       
    }
    
    public function getCreditSum(Request $request){

        $hostel_id = $request->hostel_id;

        $month = $request->month;
        $year = $request->year;

       $groupbyusercredit = DB::table("credits")
        ->select("name",DB::raw('sum(credit_amount) as total_credit'))
        ->join("users","credits.creditedby","users.id")
       ->where("credit_hostel_id",$hostel_id)
            ->where("credit_month",$month)
            ->where("credit_year",$year)
        ->groupBy("name")
        ->get();

         return response()->json(["data"=>$groupbyusercredit]);

    }
    
       public function createnewhostel(Request $request){
              $abc = allhostel::insertGetId([
            'hostel_name' => $request->hostel_name,
            'hostel_location' =>$request->hostel_location
            ]);

        $getcredit = allhostel::where("id",$abc)->get();
        return response()->json(["data"=>$getcredit]);
    }
    
      public function addtoUserHostel(Request $request){
        $abc = allhosteluserinfo::insertGetId([
            "hostel_id" => $request->hostel_id,
            "user_id" => $request->user_id,
            "isconfirmed" => $request->isconfirmed
            ]);
        $getcredit = allhosteluserinfo::where("id",$abc)->get();   
        return response()->json(["data"=>$abc]);
    }
    
    public function searchHostel(Request $request){
        $request->hostel_name;
        
       $searchedhostels = allhostel::Where('hostel_name','like',"%{$request->hostel_name}%")->get();
        return response()->json(["data"=>$searchedhostels]);
    }
    
    public function deleteuserhostelrequest(Request $request){
        DB::table('allhosteluserinfos')->where('user_id', $request->user_id)->delete();
        return response()->json(["data"=>"userhostel deleted succesfully"]);
    }
}
