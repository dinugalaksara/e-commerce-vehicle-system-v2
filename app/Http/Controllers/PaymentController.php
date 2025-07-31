<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
   public function showPaymentForm()
{
    return view('payment'); // ✅ This matches payment.blade.php
}

}
