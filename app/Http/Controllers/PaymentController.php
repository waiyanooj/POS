<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Contracts\Support\ValidatedData;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // Pay List
    public function list(Request $request){
        $search = $request->search;

        $payment_data = Payment::select('id', 'acc_type', 'acc_number', 'acc_name')
            ->when($search, function($query) use ($search){
                $query->where('acc_name', 'like', '%' . $search . '%')
                      ->orWhere('acc_number', 'like', '%' . $search . '%')
                      ->orWhere('acc_type', 'like', '%' . $search . '%');
            })->orderBy('created_at', 'desc')->get();

        
        $payment_count = $payment_data->count();
        return view('admin_view/payment/list', compact('payment_data', 'payment_count'));
    }

    // Pay Crate Process
    public function create(Request $request){
        $this->validateData($request);

        Payment::create([
            'acc_type' => $request->accType,
            'acc_number' => $request->accNumber,
            'acc_name' => $request->accName,
        ]);

        return back()->with(['success'=>'Payment successfully created']);
    }

    // Pay Update Page Ui
    public function edit($id){
        $payment = Payment::find($id);
        return view('admin_view/payment/edit', compact('payment'));
    }


    // Pay Update Process
    public function update(Request $request, $id){
        $this->validateData($request);
        $request['id'] = $id;
        Payment::where('id', $id)->update([
            'acc_type' => $request->accType,
            'acc_number' => $request->accNumber,
            'acc_name' => $request->accName,
        ]);

        return to_route('admin#payList')->with(['success'=>'Payment successfully Update']);
    }


    // Pay Delete Process
    public function delete($id){
        Payment::destroy($id);

        return back();
    }


    // Validate For Pay
    private function validateData($request){
        $request->validate([
            'accName' => 'required|min:2|max:20',
            'accNumber' => 'required|numeric|min:5',
            'accType' => 'required|min:2|max:20'
        ]);
    }
}
