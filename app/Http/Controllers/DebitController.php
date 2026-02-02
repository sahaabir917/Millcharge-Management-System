<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use App\debit;
use DB;

class DebitController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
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
        $image = new Image;
        $getImage = $request->image;
        $imageName = time().'.'.$getImage->extension();
        $imagePath = public_path(). '/uploads/';
        $image->path = $imagePath;
        $image->image = $imageName;
        

        $getImage->move($imagePath, $imageName);
        $file_name = $imageName;
        // return ["result"=>$file_name];


        $abc = debit::insertGetId([
            'debit_date' => $request->debit_date,
            'debit_amount' => $request->debit_amount,
            'debit_description' => $request->debit_description,
            'debit_notes' => $request->debit_notes,
            'debit_month' => $request->debit_month,
            'debit_year' => $request->debit_year,
            'debitedBy' => $request->debitedby,
            'debit_image' => $file_name,
            'debit_hostel_id' => $request->debit_hostel_id
            ]);

        $getdebit = debit::where("id",$abc)->get();

         return ["data"=>$getdebit];
    }

    public function getDebitWithMonth(Request $request){
        
        
              $alldebits = DB::table("debits")
             ->join("allhostels","debits.debit_hostel_id","allhostels.id")
            ->join("users","debits.debitedBy","users.id")
            ->select("debits.*","users.name","allhostels.hostel_name")
            ->where("debit_hostel_id",$request->hostel_id)
            ->where("debit_month",$request->month)
            ->where("debit_year",$request->year)
            ->orderBy('debits.id', 'desc')
            ->get();
            // dd($allcredits);

            return response()->json(["data"=>$alldebits]); 
        
        
        
    }
    
    public function deleteDebit(Request $request){
        $debit_id  = $request->debit_id;
        $abc =  DB::table('debits')->where('id', $debit_id)->delete();
        return response()->json(["data"=>"data deleted"]);
    }
    
    
      
        public function getMillSum(Request $request){
        
        
               $hostel_id = $request->hostel_id;

        $month = $request->month;
        $year = $request->year;

       $groupbyusermill = DB::table("usermills")
        ->select("name",DB::raw('sum(millamount) as total_mills'))
        ->join("users","usermills.milluser","users.id")
       ->where("hostel_id",$hostel_id)
            ->where("mill_month",$month)
            ->where("mill_year",$year)
        ->groupBy("name")
        ->get();

        return response()->json(["millsum"=>$groupbyusermill]);
        
        
        
    }
    
    
    
      public function getallmills(Request $request){
        
        
        $hostel_id = $request->hostel_id;
        $day = $request->day;
        $month = $request->month;
        $year = $request->year;
        // dd($day);

         if($day ==null){
            $allmills = DB::table("usermills")
            ->select("name","millamount","mill_date","usermills.id")
            ->join("users","usermills.milluser","users.id")
             ->where("hostel_id",$hostel_id)
            ->where("mill_month",$month)
            ->where("mill_year",$year)
            ->orderBy("usermills.id","desc")
            ->get();

        return response()->json(["allmills"=>$allmills]);  
    }
    
    else {
        $allmills = DB::table("usermills")
            ->select("name","millamount","mill_date")
            ->join("users","usermills.milluser","users.id")
             ->where("hostel_id",$hostel_id)
             ->where("mill_date",$day)
            ->orderBy("usermills.id","desc")
            ->get();

        return response()->json(["allmills"=>$allmills]);  
    }

    
        
        
        
    }
    


    public function getDebit(Request $request){
       
        $hostel_id = $request->hostel_id;
        $is_current_month = $request->is_current_month;
        $debit_date = $request->debit_date;
        $isAll = $request->isAll;
        
        if($isAll == "no"){
         
          if($is_current_month == "yes"){

            $month = date('m');
            $year = date('Y');


            $alldebits = DB::table("debits")
             ->join("allhostels","debits.debit_hostel_id","allhostels.id")
            ->join("users","debits.debitedBy","users.id")
            ->select("debits.*","users.name","allhostels.hostel_name")
            ->where("debit_hostel_id",$hostel_id)
            ->where("debit_month",$month)
            ->where("debit_year",$year)
            ->orderBy('debits.id', 'desc')
            ->paginate(10);

            return response()->json($alldebits); 

        }
        else{
            $alldebits = DB::table("debits")
            ->join("allhostels","debits.debit_hostel_id","allhostels.id")
            ->join("users","debits.debitedBy","users.id")
            ->select("debits.*","users.name","allhostels.hostel_name")
            ->select("*")
            ->where("debit_date",$debit_date)
            ->where("debit_hostel_id",$hostel_id)
            ->orderBy('debits.id', 'desc')
            ->paginate(10);

            return response()->json($alldebits);   
        } 
            
        }
        
        else if(isAll == "yes"){
            if($is_current_month == "yes"){

            $month = date('m');
            $year = date('Y');


            $alldebits = DB::table("debits")
             ->join("allhostels","debits.debit_hostel_id","allhostels.id")
            ->join("users","debits.debitedBy","users.id")
            ->select("debits.*","users.name","allhostels.hostel_name")
            ->where("debit_hostel_id",$hostel_id)
            ->where("debit_month",$month)
            ->where("debit_year",$year)
            ->orderBy('debits.id', 'desc')
            ->get();

            return response()->json(["data"=>$alldebits]); 

        }
        else{
            $alldebits = DB::table("debits")
            ->join("allhostels","debits.debit_hostel_id","allhostels.id")
            ->join("users","debits.debitedBy","users.id")
            ->select("debits.*","users.name","allhostels.hostel_name")
            ->select("*")
            ->where("debit_date",$debit_date)
            ->where("debit_hostel_id",$hostel_id)
            ->orderBy('debits.id', 'desc')
            ->get();

            return response()->json(["data" => $alldebits]);   
        }
        }
    }

  public function getDebitSum(Request $request){

        $hostel_id = $request->hostel_id;

        $month = $request->month;
        $year = $request->year;

       $groupbyusercredit = DB::table("debits")
        ->select("name",DB::raw('sum(debit_amount) as total_debit'))
        ->join("users","debits.debitedBy","users.id")
       ->where("debit_hostel_id",$hostel_id)
            ->where("debit_month",$month)
            ->where("debit_year",$year)
        ->groupBy("name")
        ->get();

        return response()->json(["data"=>$groupbyusercredit]);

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
}
