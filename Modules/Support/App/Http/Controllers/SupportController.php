<?php

namespace Modules\Support\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Support\App\Models\Tickets;
use Modules\Support\App\Models\TicketsFiles;
use Modules\Support\App\Models\TicketsReplay;
use Modules\Vendors\App\Models\Vendors;

class SupportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tickets = Tickets::with('user')->get();
        $tickets = $tickets->sortByDesc('created_at');
        foreach ($tickets as $ticket){
            $ticket->created_at_jalali = jdate($ticket->created_at)->format('%Y/%m/%d');
        }
        return view('support::index')->with('tickets', $tickets);
    }

    public function ticketDetail($id) {
        $ticket = Tickets::where('id' , $id)->with('user')->first();
        $replays = TicketsReplay::where('ticket_id', $id)->get();
        foreach ($replays as $replay){
            $replay->file = TicketsFiles::where(['ticket_reply_id' => $replay->id , 'ticket_id' => $id])->select('path')->first();
        }
        return view('support::details')->with(['ticket' => $ticket , 'replays' => $replays]);
    }

    public function replayTicket(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'replay' => 'required|string',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
            'ticket_id' => 'required|exists:tickets,id',
        ]);

        // Create a new replay
        $replay = new TicketsReplay();
        $replay->message = $validatedData['replay'];
        $replay->ticket_id = $validatedData['ticket_id'];
        $replay->is_replay = 1; // Assuming 1 indicates a replay from support
        $replay->responding_user = auth()->user()->id;
        $replay->save();

        // Handle file upload if a file is provided
        if ($request->hasFile('file')) {
            $file = $request->file('file');

            $path = $file->store('uploads/support', 'public');
            $file = new TicketsFiles();
            $file->path = $path;
            $file->ticket_reply_id = $replay->id;
            $file->ticket_id = $request->ticket_id;
            $file->save();

        }

        // Update ticket status if needed
        $ticket = Tickets::find($validatedData['ticket_id']);
        $ticket->status = 2; // Assuming 2 indicates the ticket has been replied to
        $ticket->save();

        // Redirect back with a success message
        return redirect()->back()->with('success', 'پاسخ شما با موفقیت ارسال شد.');
    }

    public function ticketStatus($status , $id) {

        $ticket = Tickets::find($id);
        $ticket->status = $status;
        $ticket->save();

        return \response()->json(['status' => $status]);
    }


}
