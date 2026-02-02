<?php

namespace App\Services;

#use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use AWS;
use App\Models\Admin\SmsLogs;

class Sms
{

    public static function sendText(array $attributes){
        $sms = AWS::createClient('sns');

        $cellphone = '+267'.$attributes['cellphone'];
        $contents = $attributes['contents'];
        $user_id = $attributes['user_id'];

        $result = $sms->publish([
            'Message' => $contents,
           // 'TopicArn' => 'arn:aws:sns:us-west-2:657804707863:Botswana-Services-Welcome-Message',
            'PhoneNumber' => $cellphone,
            'MessageAttributes' => [
                'AWS.SNS.SMS.SMSType'  => [
                    'DataType'    => 'String',
                    'StringValue' => 'Promotional',
                ],
                'AWS.SNS.SMS.SenderID' =>[
                    'DataType' => 'String',
                    'StringValue' => 'BWServices'
                ]
           ],
        ]);


        $response = $result->toArray();


        $message_id = $response['MessageId'];
        $status = $response['@metadata']['statusCode'];

        $data = [
            'user_id' => $user_id,
            'status' => $status,
            'cellphone' => $cellphone,
            'contents' => $contents,
            'message_id' => $message_id,
        ];

        $smsLog = SmsLogs::storeLogs($data);

        return $smsLog;
    }
}
