<?php

namespace App\Http\Controllers\Backend;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Property;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OrderController extends Controller
{
public function AdminPendingOrder(){

        $payment = Payment::where('status','pending')->orderBy('id','DESC')->get();
        return view('backend.orders.pending_orders',compact('payment'));

    } // End Method

public function AdminOrderDetails($payment_id){

        $payment = Payment::where('id',$payment_id)->first();
        $orderItem = Order::where('payment_id',$payment_id)->orderBy('id','DESC')->get();

        return view('backend.orders.admin_order_details',compact('payment','orderItem'));

    }// End Method 



    // public function PendingToConfirm($payment_id){
    //     Payment::find($payment_id)->update(['status' => 'confirm']);

    //     $notification = array(
    //         'message' => 'Order Confrim Successfully',
    //         'alert-type' => 'success'
    //     );
    //     return redirect()->back()->with($notification);  


    // }// End Method 


    public function PendingToConfirm($payment_id)
{
    // 1) Confirm the payment
    $payment = Payment::findOrFail($payment_id);
    $payment->update(['status' => 'confirm']);

    // 2) Grab all orders that used this payment
    $orders = Order::where('payment_id', $payment_id)->get();

    // 3) For each order, disable its property
    foreach ($orders as $order) {
        if ($order->property_id) {
            Property::where('id', $order->property_id)
                    ->update(['status' => '0']);
        }
    }

    // 4) Redirect back with a success message
    return redirect()
        ->route('admin.confirm.order')
        ->with([
            'message'    => 'Payment confirmed. All related properties set to status = 0.',
            'alert-type' => 'success'
        ]);
}



public function AdminConfirmOrder(){

        $payment = Payment::where('status','confirm')->orderBy('id','DESC')->get();
        return view('backend.orders.confirm_orders',compact('payment'));

    } // End Method 



}