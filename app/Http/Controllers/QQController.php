<?php

namespace App\Http\Controllers;

use App\Core\v1\PsuQRCodePayment\Models\SlipXBilling;
use App\Core\v1\PsuQRCodePayment\src\CreateBilling;
use App\Core\v1\PsuQRCodePayment\src\Factory\ClientFactory;
use App\Core\v1\PsuQRCodePayment\src\QrCodeEnquery;
use App\Domains\Partner\Models\ParticipantEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use LdapRecord\Container;
use LdapRecord\Models\ActiveDirectory\User;

class QQController extends Controller
{

    public function __invoke()
    {
            $p = ParticipantEvent::first();
            $p->participantTypeEvent;
            $p->participantTypeEvent;
            $p->participantTypeEvent;
            $p->participantTypeEvent;
            $p->participantTypeEvent;
            $p->participantTypeEvent;
            $p->participantTypeEvent;
            $p->participantTypeEvent->campEvent;
            return response()->json([
                'data'=> $p->toArray()
            ]);
    }
    public function test1(Request $request)
    {
        
        $user = User::where('userprincipalname','=','phusit.s@psu.ac.th')->firstOrFail();
        dd($user->cn[0]);
        $pmcBilling = new SlipXBilling(
            'CUST001',
            'John Doe',
            '1234567890',
            '123 Main St',
            'john@example.com',
            '123-456-7890',
            'Sample Remark',
            100.00,
            'REF123456',
            'OtherRef1',
            'OtherRef2',
            'CASHIER001',
            '2023-10-15',
            [
                ['LineOrder' => 1, 'ReceiptItemName' => 'Item 1', 'RevenueItemCode' => env('REVENUE_ITEM_CODE',0), 'Amount' => 50.00],
            ]
        );

        $pay = new CreateBilling(new ClientFactory);
        $response = $pay->process($pmcBilling);
        $qrcode = new QrCodeEnquery(new ClientFactory);
        dd($qrcode->id($response->referenceId()));
    }


}




