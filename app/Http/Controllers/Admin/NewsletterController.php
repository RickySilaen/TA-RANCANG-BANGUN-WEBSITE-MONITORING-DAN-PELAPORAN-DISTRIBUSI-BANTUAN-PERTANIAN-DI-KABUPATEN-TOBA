<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NewsletterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    /**
     * Display a listing of subscribers.
     */
    public function index()
    {
        $subscribers = Newsletter::latest()->paginate(10);
        return view('admin.newsletter.index', compact('subscribers'));
    }

    /**
     * Show the form for creating a new subscriber.
     */
    public function create()
    {
        return view('admin.newsletter.create');
    }

    /**
     * Store a new subscriber.
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:newsletters,email',
            'nama' => 'nullable|string|max:255',
            'status' => 'nullable|string',
        ]);

        Newsletter::create([
            'email' => $request->email,
            'nama' => $request->nama,
            'status' => $request->status ?? 'active',
            'subscribed_at' => now(),
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('admin.newsletter.index')->with('success', 'Subscriber berhasil ditambahkan.');
    }

    /**
     * Display subscriber detail.
     */
    public function show($id)
    {
        $subscriber = Newsletter::findOrFail($id);
        return view('admin.newsletter.show', compact('subscriber'));
    }

    /**
     * Show the form for editing subscriber.
     */
    public function edit($id)
    {
        $subscriber = Newsletter::findOrFail($id);
        return view('admin.newsletter.edit', compact('subscriber'));
    }

    /**
     * Update subscriber.
     */
    public function update(Request $request, $id)
    {
        $subscriber = Newsletter::findOrFail($id);

        $request->validate([
            'email' => 'required|email|unique:newsletters,email,' . $id,
            'nama' => 'nullable|string|max:255',
            'status' => 'nullable|string',
        ]);

        $subscriber->update([
            'email' => $request->email,
            'nama' => $request->nama,
            'status' => $request->status,
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('admin.newsletter.index')->with('success', 'Subscriber berhasil diperbarui.');
    }

    /**
     * Delete subscriber.
     */
    public function destroy($id)
    {
        $subscriber = Newsletter::findOrFail($id);
        $subscriber->delete();

        return redirect()->route('admin.newsletter.index')->with('success', 'Subscriber berhasil dihapus.');
    }

    /**
     * Get all active subscriber emails (for sending newsletter).
     */
    public function getSubscribers()
    {
        $emails = Newsletter::where('status', 'active')->pluck('email')->toArray();
        return response()->json($emails);
    }
}
