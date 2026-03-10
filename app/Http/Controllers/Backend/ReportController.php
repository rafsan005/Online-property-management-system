<?php

namespace App\Http\Controllers\Backend;


use App\Models\User;
use App\Models\Payment;
// use DateTime;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;


class ReportController extends Controller
{
    public function AdminReportView(){
        return view('backend.report.report_view');

    }


public function downloadPDF()
{
    // Fetch the table data (same query as used in your table)
    $payment = Payment::all(); // Or you can apply your query for a specific date

    // Load the view that contains the table
    $pdf = PDF::loadView('backend.report.report_pdf', compact('payment'));

    // Return the PDF as a download
    return $pdf->download('report_by_date.pdf');
}



    public function AdminSearchByDate(Request $request)
{
    // Convert input date (like 2025-05-28) to the format you store it as
    $date = Carbon::parse($request->date);
    $formateDate = $date->format('d M Y'); // must match your DB format exactly

    $payment = Payment::where('order_date', $formateDate)->latest()->get();

    $notification = [
        'message' => 'Daily Report Shows Successfully',
        'alert-type' => 'success'
    ];

    return view('backend.report.report_by_date', compact('payment', 'formateDate'))->with($notification);
}




    public function AdminSearchByMonth(Request $request){
        $month = $request->month;
        $year = $request->year_name;
        $payment = Payment::where('order_month', $month)->where('order_year',$year)->latest()->get();
        $notification = array(
            'message' => 'Monthly Report Shows Successfully',
            'alert-type' => 'success'
        );
        return view('backend.report.report_by_month', compact('payment','month','year'))->with($notification);
    }//end method

    public function AdminSearchByYear(Request $request){
        $year = $request->year;
        $payment = Payment::where('order_year', $year)->latest()->get();
        $notification = array(
            'message' => 'Yearly Report Shows Successfully',
            'alert-type' => 'success'
        );
        return view('backend.report.report_by_year', compact('payment','year'))->with($notification);
    }//end method



}
