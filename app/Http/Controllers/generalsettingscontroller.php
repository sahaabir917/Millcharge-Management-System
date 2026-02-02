<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class generalsettingscontroller extends Controller
{
    //
    
public function userhostel(Request $request){
    $numberofhostelId =  DB::table("allhosteluserinfos")
        				  ->select("user_id",DB::raw('Count(hostel_id) as my_hostel'))
        				  ->where("user_id",$request->user_id)
        				  ->where("isconfirmed","yes")
        				  ->get();
        				  
        foreach($numberofhostelId as $numberofhostelId){
            
            if($numberofhostelId->my_hostel >0){
                $userhostel =  DB::table("allhosteluserinfos")
                  ->select("hostel_id")
                  ->where("user_id",$request->user_id)
                  ->where("isconfirmed","yes")
                  ->get();
                  
        return response()->json(['userhostel'=>$userhostel]);     
            }
            else{
                
                return response()->json(['userhostel'=>"no user hostel assigned"],500);  
            }
            
            
        }				  
   
    	}              
   

public function allgeneral(Request $request){

    //   $millcharges = [];

    // array_push($a, 5, 8);
    	  $month = date('m');
            $year = date('Y');
            $hostel_id = $request->hostel_id;
            $user_id = $request->user_id;

            $myTotaldebits =  DB::table("debits")
        				  ->select("name",DB::raw('sum(debit_amount) as my_total_debit'))
       					  ->join("users","debits.debitedBy","users.id")
       					  ->where("debit_hostel_id",$hostel_id)
        				  ->where("debit_month",$month)
       					  ->where("debit_year",$year)
       					  ->where("debitedBy",$user_id)
       					  ->get();

              $myTotalcredit =  DB::table("credits")
                  ->select("name",DB::raw('sum(credit_amount) as my_total_credit'))
                  ->join("users","credits.creditedBy","users.id")
                  ->where("credit_hostel_id",$hostel_id)
                  ->where("credit_month",$month)
                  ->where("credit_year",$year)
                  ->where("creditedBy",$user_id)
                  ->get();
                  
                  
                  
       					  
       					  
       $monthTotalDebits =  DB::table("debits")
        				  ->select("name",DB::raw('sum(debit_amount) as month_total_debit'))
       					  ->join("users","debits.debitedBy","users.id")
       					  ->where("debit_hostel_id",$hostel_id)
        				  ->where("debit_month",$month)
       					  ->where("debit_year",$year)
       					  ->get();					  
             
    $monthTotalCredits =  DB::table("credits")
        				  ->select("name",DB::raw('sum(credit_amount) as month_total_credit'))
       					  ->join("users","credits.creditedBy","users.id")
       					  ->where("credit_hostel_id",$hostel_id)
        				  ->where("credit_month",$month)
       					  ->where("credit_year",$year)
       					  ->get();
       					  
    $monthTotalCredits =  DB::table("credits")
               				  ->select("name",DB::raw('sum(credit_amount) as month_total_credit'))
       			      		  ->join("users","credits.creditedBy","users.id")
       					        ->where("credit_hostel_id",$hostel_id)
        				        ->where("credit_month",$month)
       					        ->where("credit_year",$year)
       					        ->get();

  $monthTotalMills = DB::table("usermills")
        				 ->select(DB::raw('sum(millamount) as total_mills'))
       					 ->where("usermills.hostel_id",$hostel_id)
        				 ->where("mill_month",$month)
       					 ->where("mill_year",$year)
       					 ->get();
       					 
       					 
        $myTotalMill = DB::table("usermills")
        				 ->select("name",DB::raw('sum(millamount) as my_total_mills'))
     					 ->join("users","usermills.milluser","users.id")
       					 ->where("usermills.hostel_id",$hostel_id)
       					 ->where("usermills.milluser",$request->user_id)
        				 ->where("mill_month",$month)
       					 ->where("mill_year",$year)
       					 ->get();       
       					 
       	foreach($myTotalcredit as $myTotalcredit){				 
       	foreach($monthTotalCredits as $monthTotalCredits){
       	    foreach($monthTotalDebits as $monthTotalDebits){
       	    foreach($myTotaldebits as $myTotaldebits){
       	        foreach($monthTotalMills as $monthTotalMills){
       	            foreach($myTotalMill as $myTotalMill){
       	        	$cashInHand = $monthTotalCredits->month_total_credit - $monthTotalDebits->month_total_debit;
       	        	if($monthTotalMills->total_mills >0){
                     $currentMillCharge = $monthTotalDebits->month_total_debit/$monthTotalMills->total_mills; 
                  }
                  else{
                      $currentMillCharge =0;
                  }
       	        	$myTotalCost = $currentMillCharge*$myTotalMill->my_total_mills;
       	        	$getback = $myTotalcredit->my_total_credit - $myTotalCost;
       	        	$addmore =0;
       	        	if($getback<0){
       	        	    $getback =0;
       	        	    	$addmore = $myTotalCost - $myTotalcredit->my_total_credit;
       	        	}
       	        
       	    }
       	}}
       	}}}
       	
       	  
       	
       
       	
       				 
        // print(cashInHand);
             
 return response()->json(['mytotaldebit'=>$myTotaldebits,"mytotalcredit" => $myTotalcredit,"monthTotaldebit" => $monthTotalDebits,"monthTotalCredit" => $monthTotalCredits,"monthsTotalMill" => $monthTotalMills, "mytotalmill"=>$myTotalMill,"cashinhand"=>$cashInHand,"currentMillCharge"=>$currentMillCharge,"mytotalcost"=>$myTotalCost,"back"=>$getback,"addmore"=>$addmore]);
    }
  
  
}
