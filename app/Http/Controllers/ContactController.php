<?php

namespace App\Http\Controllers;

use App\Mail\ContactUs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function show()
    {
        return view('emails.contact');
    }

    public function send(Request $request)
    {
        try {
            // Log the incoming request for debugging
            Log::info('Contact form submission attempt', $request->all());

            // Validation logic
            $validator = \Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'subject' => 'required|string|max:255',
                'comments' => 'required|string',
            ]);

            if ($validator->fails()) {
                Log::warning('Contact form validation failed', $validator->errors()->toArray());
                return response()->json([
                    'success' => false,
                    'message' => '<div class="alert alert-danger">Please check your form inputs: ' . implode(', ', $validator->errors()->all()) . '</div>',
                ], 422);
            }

            // Prepare email data
            $data = $request->only(['name', 'email', 'subject', 'comments']);
            
            Log::info('Attempting to send email', [
                'to' => 'alinaail28@gmail.com', 
                'from' => $data['email'],
                'mail_config' => [
                    'host' => config('mail.mailers.smtp.host'),
                    'port' => config('mail.mailers.smtp.port'), 
                    'encryption' => config('mail.mailers.smtp.encryption'),
                    'username' => config('mail.mailers.smtp.username')
                ]
            ]);

            // Send email with better formatting
            $emailBody = "New Contact Form Submission from Redwave Website\n\n" .
                        "Name: " . $data['name'] . "\n" .
                        "Email: " . $data['email'] . "\n" .
                        "Subject: " . $data['subject'] . "\n\n" .
                        "Message:\n" . $data['comments'] . "\n\n" .
                        "---\n" .
                        "Sent from: Redwave Maldives Contact Form\n" .
                        "Time: " . now()->format('Y-m-d H:i:s T');

            Mail::raw($emailBody, function ($message) use ($data) {
                $message->to('alinaail28@gmail.com')
                        ->subject('🔔 Contact Form: ' . $data['subject'] . ' - Redwave Maldives')
                        ->replyTo($data['email'], $data['name'])
                        ->from('support@redwavemaldives.com', 'Redwave Maldives Contact Form');
            });

            Log::info('Contact form email sent successfully', ['name' => $data['name'], 'email' => $data['email']]);

            // Return raw HTML for success
            $successMessage = "
                <div class='alert alert-success'>
                    <h4>Email Sent Successfully!</h4>
                    <p>Thank you <strong>{$data['name']}</strong>, your message has been submitted to us. We'll get back to you soon!</p>
                </div>
            ";

            return response()->json([
                'success' => true,
                'message' => $successMessage,
            ]);

        } catch (\Exception $e) {
            Log::error('Contact form error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'request' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => '<div class="alert alert-danger">Something went wrong. Please try again later. Error: ' . $e->getMessage() . '</div>',
            ], 500);
        }
    }
}
