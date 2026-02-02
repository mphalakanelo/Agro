<?php

namespace App\Http\Controllers;

use App\Models\Admin\FlaggedEmails;
use Facade\FlareClient\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AmazonSesController extends Controller
{
    //
    public function handleBounceOrComplaint(Request $request)
    {
        //Log::info($request->json()->all());
        $data = $request->json()->all();

        if ($request->json('Type') == 'SubscriptionConfirmation') {
            //Log::info("SubscriptionConfirmation came at: ".$data['Timestamp']);
        }
        if ($request->json('Type') == 'Notification') {
            $message = $request->json('Message');
            switch ($message['notificationType']) {
                case 'Bounce':
                    $bounce = $message['bounce'];
                    foreach ($bounce['bouncedRecipients'] as $bouncedRecipient) {
                        $emailAddress = $bouncedRecipient['emailAddress'];

                        $emailRecord = FlaggedEmails::firstOrCreate(['email' => $emailAddress, 'problem_type' => 'Bounce']);
                        if ($emailRecord) {
                            $emailRecord->increment('repeated_attempts', 1);
                        }
                    }
                    break;
                case 'Complaint':
                    $complaint = $message['complaint'];

                    foreach ($complaint['complainedRecipients'] as $complainedRecipient) {

                        $emailAddress = $complainedRecipient['emailAddress'];
                        $emailRecord = FlaggedEmails::firstOrCreate(['email' => $emailAddress, 'problem_type' => 'Complaint']);
                        if ($emailRecord) {
                            $emailRecord->increment('repeated_attempts', 1);
                        }
                    }
                    break;
                default:
                    // Do Nothing
                    break;
            }
        }
        return response()->json(['status' => 200, "message" => 'success']);
    }
}
