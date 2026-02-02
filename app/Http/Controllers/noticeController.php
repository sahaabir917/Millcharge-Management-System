<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\notice;
use DB;

class noticeController extends Controller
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

    public function addnotice(Request $request){

         $abc = notice::insertGetId([
            "notice_description" => $request->notice_description,
            "notice_date" => $request->notice_date,
            "notice_month" => $request->notice_month,
            "notice_year" => $request->notice_year,
            "notice_status" => $request->notice_status,
            "notedBy" => $request->notedBy,
            "note_hostel_id" =>$request->note_hostel_id
            ]);

        $getNotice = notice::where("id",$abc)->get();

         return ["data"=>$getNotice];


    }

    public function getnotice(Request $request){
         $hostel_id = $request->hostel_id;
        $is_current_month = $request->is_current_month;
        $note_date = $request->note_date;

        if($is_current_month == "yes"){

            $month = date('m');
            $year = date('Y');


            $allnotes = DB::table("notices")
            ->join("allhostels","notices.note_hostel_id","allhostels.id")
            ->join("users","notices.notedBy","users.id")
            ->select("notices.*","users.name","allhostels.hostel_name")
            ->where("note_hostel_id",$hostel_id)
            ->where("notice_month",$month)
            ->where("notice_year",$year)
            ->orderBy('notices.id', 'desc')
            ->paginate(10);

            return response()->json($allnotes); 

        }
        else if($is_current_month == "no"){
            $allnotes = DB::table("notices")
            ->join("allhostels","notices.note_hostel_id","allhostels.id")
            ->join("users","notices.notedBy","users.id")
            ->select("notices.*","users.name","allhostels.hostel_name")
            ->where("notice_date",$note_date)
            ->where("note_hostel_id",$hostel_id)
            ->orderBy('notices.id', 'desc')
            ->paginate(10);

            return response()->json($allnotes);   
        }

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
        //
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
    
      public function deleteNote(Request $request){
         $note_id  = $request->note_id;
        $abc =  DB::table('notices')->where('id', $note_id)->delete();
        return response()->json(["data"=>"data deleted"]);
    }
}
