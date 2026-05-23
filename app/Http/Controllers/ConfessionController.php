<?php

namespace App\Http\Controllers;

use App\Models\Confession;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class ConfessionController extends Controller
{
    /**
     * Store a new confession registration
     */
    public function store(Request $request)
    {
        // Validate the incoming request
        $validated = $request->validate([
            'full_name' => [
                'required',
                'string',
                Rule::in(['Nadya Prita Ramadhani'])
            ],
            'call_name' => [
                'required',
                'string',
                Rule::in(['honey', 'sayang', 'baby'])
            ],
            'instagram_username' => 'required|string|max:255',
            'hobby' => 'required|string',
            'preference' => 'required|string',
            'terms_accepted' => 'required|accepted'
        ], [
            'full_name.in' => 'Full name must be exactly "Nadya Prita Ramadhani"',
            'call_name.in' => 'Call name must be one of: honey, sayang, baby',
            'terms_accepted.accepted' => 'You must accept the terms and conditions'
        ]);

        // Create the confession registration
        $confession = Confession::create($validated);

        // Send WhatsApp notification about new registration
        try {
            $message = $this->formatWhatsAppMessage('registration', $validated);
            $whatsappUrl = $this->generateWhatsAppUrl($message);
            
            Log::info('Confession registration created', [
                'confession_id' => $confession->id,
                'whatsapp_url' => $whatsappUrl
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to generate WhatsApp notification: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Registration successful!',
            'data' => $confession
        ], 201);
    }

    /**
     * Check if user has valid access
     */
    public function checkAccess(Request $request)
    {
        // Check if there's a valid registration
        $confession = Confession::where('full_name', 'Nadya Prita Ramadhani')
                                  ->where('terms_accepted', true)
                                  ->first();

        if ($confession) {
            return response()->json([
                'access_granted' => true,
                'registration' => $confession
            ]);
        }

        return response()->json([
            'access_granted' => false,
            'message' => 'No valid registration found'
        ], 403);
    }

    /**
     * Get proposal content
     */
    public function getProposal()
    {
        return response()->json([
            'message' => 'Welcome to the special proposal page!',
            'content' => [
                'title' => 'A Beautiful Proposal 💖',
                'subtitle' => 'A question that could change everything...',
                'proposal_text' => 'After all the memories we\'ve shared, all the laughter and dreams... Will you be my girlfriend?',
                'agreement_needed' => true
            ]
        ]);
    }

    /**
     * Submit proposal agreement
     */
    public function submitAgreement(Request $request)
    {
        $validated = $request->validate([
            'agreement' => 'required|in:yes,no,reconsider,friends',
            'message' => 'nullable|string|max:1000'
        ]);

        // Update the confession record with the proposal response
        $confession = Confession::where('full_name', 'Nadya Prita Ramadhani')
                                  ->where('terms_accepted', true)
                                  ->latest()
                                  ->first();

        if ($confession) {
            $confession->update([
                'proposal_response' => $validated['agreement'],
                'proposal_message' => $validated['message'] ?? null,
                'proposal_responded_at' => now()
            ]);
        }

        // Send WhatsApp notification about the response
        try {
            $message = $this->formatWhatsAppMessage('proposal_response', $validated);
            $whatsappUrl = $this->generateWhatsAppUrl($message);
            $whatsappData = ['whatsapp_url' => $whatsappUrl];
            
            Log::info('Proposal response received', [
                'agreement' => $validated['agreement'],
                'whatsapp_url' => $whatsappUrl
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp notification: ' . $e->getMessage());
            $whatsappData = null;
        }

        if (in_array($validated['agreement'], ['yes', 'reconsider'])) {
            return response()->json([
                'success' => true,
                'message' => 'Yay! 🎉💕 Thank you for saying yes!',
                'celebration' => true,
                'whatsapp_url' => $whatsappData['whatsapp_url'] ?? null
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Maybe someday... 💙',
                'celebration' => false,
                'whatsapp_url' => $whatsappData['whatsapp_url'] ?? null
            ]);
        }
    }

    /**
     * Format WhatsApp message based on type
     */
    private function formatWhatsAppMessage($type, $data)
    {
        $timestamp = now()->format('Y-m-d H:i:s');
        
        if ($type === 'registration') {
            return "🎉 *NEW CONFESSION REGISTRATION!* 🎉\n\n" .
                   "Someone just registered on your confession website! 💕\n\n" .
                   "👤 *Full Name:* {$data['full_name']}\n" .
                   "💖 *Call Name:* {$data['call_name']}\n" .
                   "📱 *Instagram:* @{$data['instagram_username']}\n" .
                   "🎯 *Hobby:* {$data['hobby']}\n" .
                   "💭 *Preference:* {$data['preference']}\n\n" .
                   "🕒 *Time:* {$timestamp}\n\n" .
                   "They're now viewing your beautiful memories! 📸✨";
        }
        
        if ($type === 'proposal_response') {
            $response = $data['agreement'];
            $message = $data['message'] ?? 'No message provided';
            
            if ($response === 'yes') {
                return "🎊 *SHE SAID YES!!!* 🎊\n\n" .
                       "💕 *AMAZING NEWS!* 💕\n" .
                       "Your proposal was accepted! 🎉\n\n" .
                       "✅ *Response:* YES! She wants to be your girlfriend! 💖\n" .
                       "💌 *Her Message:* \"{$message}\"\n\n" .
                       "🕒 *Time:* {$timestamp}\n\n" .
                       "CONGRATULATIONS! 🥳🎉💕\n" .
                       "Time to celebrate! 🍾🎊";
            } else {
                return "💙 *Proposal Response Received* 💙\n\n" .
                       "She responded to your proposal.\n\n" .
                       "📝 *Response:* {$response}\n" .
                       "💌 *Her Message:* \"{$message}\"\n\n" .
                       "🕒 *Time:* {$timestamp}\n\n" .
                       "Don't worry, maybe it's just not the right time yet. 💫\n" .
                       "You're still amazing! 💙";
            }
        }
        
        return "📱 Notification from your confession website at {$timestamp}";
    }

    /**
     * Generate WhatsApp URL with message
     */
    private function generateWhatsAppUrl($message)
    {
        $encodedMessage = urlencode($message);
        $targetNumber = '+6285156846659'; // Your WhatsApp number
        $cleanNumber = str_replace(['+', '-', ' '], '', $targetNumber);
        
        return "https://wa.me/{$cleanNumber}?text={$encodedMessage}";
    }
}
