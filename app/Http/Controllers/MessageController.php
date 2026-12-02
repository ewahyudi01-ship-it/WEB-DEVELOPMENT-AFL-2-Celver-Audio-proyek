<?php

namespace App\Http\Controllers;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
        'description' => 'required|string|max:1000|min:1',
        ]);

        Message::create($data);

        return redirect('/contact')->with('success', 'Your message has successfully reached to our server, we appreciate for your feedback.');
    }

    public function destroy(Message $message)
    {
        $message->delete();
        return redirect('/dashboard/view/Notification');
    }
}
