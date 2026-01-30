<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\SendEmailChatbot;
use App\Services\TagService;
use Illuminate\Support\Facades\Mail;
use App\Traits\ResponseTrait;
use Carbon\Carbon;

class SendEmailController extends Controller
{
    use ResponseTrait;

    protected $tag_service;

    public function __construct(
        TagService $tag_service
    ){
        $this->tag_service = $tag_service;
    }

    public function sendEmailResponse(Request $request, $tag_id){

        $result = $this->successResponse('Email Successfully');
        try {
            $tag = $this->tag_service->showTag($tag_id);
            $main_faq = $this->tag_service->showFaqTagIdSendEmail($tag['context_filter']);
            $current_date_time = Carbon::now();
            $formatted_date_time = $current_date_time->format('Y-m-d H:i:s');

            if($current_date_time->format('H') < 12){
                $mail_greet = 'Good Morning';
            } elseif ($current_date_time->format('H') > 11 && $current_date_time->format('H') < 18) {
                $mail_greet = 'Good Afternoon';
            } else {
                $mail_greet = 'Good Evening';
            }

            $mail_data = [
                'patterns' => $tag['patterns']['pattern'],
                'responses' => $tag['responses']['response'],
                'required_input_label' => $tag['user_input_email_send_without_trashed']['required_input_label'],
                'required_input_data' => $request['required_input_data'],
                'current_date' => $formatted_date_time,
                'mail_greet' => $mail_greet,
                'main_faq' => $main_faq,
            ];
        //    $result['data'] = $mail_data;
            Mail::to($tag['user_input_email_send_without_trashed']['email_send_email_address']['employer_section_email_address']['employer_email_address'])->send(new SendEmailChatbot($mail_data));
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }
}
