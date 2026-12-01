<?php

namespace App\Http\Controllers\Admin;

use App\Models\ContactEnquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminContactEnquiryController
{
    /**
     * Display a listing of submitted contact enquiries.
     */
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'all');
        $search = trim((string) $request->query('search', ''));

        $query = ContactEnquiry::query()->latest();

        if ($status === 'unread') {
            $query->where('is_read', false);
        } elseif ($status === 'read') {
            $query->where('is_read', true);
        }

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where('name', 'like', '%'.$search.'%')
                    ->orWhere('company', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%')
                    ->orWhere('city', 'like', '%'.$search.'%')
                    ->orWhere('country', 'like', '%'.$search.'%')
                    ->orWhere('nature_of_enquiry', 'like', '%'.$search.'%')
                    ->orWhere('application_requirement', 'like', '%'.$search.'%');
            });
        }

        $enquiries = $query->paginate(20)->withQueryString();
        $totalCount = ContactEnquiry::count();
        $unreadCount = ContactEnquiry::where('is_read', false)->count();

        return view('admin.enquiries.index', compact(
            'enquiries',
            'totalCount',
            'unreadCount',
            'status',
            'search'
        ));
    }

    /**
     * Display the specified contact enquiry and mark it as read.
     */
    public function show(ContactEnquiry $enquiry): View
    {
        if (! $enquiry->is_read) {
            $enquiry->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        return view('admin.enquiries.show', compact('enquiry'));
    }

    /**
     * Toggle the read/unread status of a contact enquiry.
     */
    public function toggleRead(ContactEnquiry $enquiry): RedirectResponse
    {
        $nextReadState = ! $enquiry->is_read;

        $enquiry->update([
            'is_read' => $nextReadState,
            'read_at' => $nextReadState ? now() : null,
        ]);

        $label = $nextReadState ? 'read' : 'unread';

        return back()->with('success', 'Enquiry from "'.$enquiry->name.'" marked as '.$label.'.');
    }

    /**
     * Remove the specified contact enquiry from storage.
     */
    public function destroy(ContactEnquiry $enquiry): RedirectResponse
    {
        $name = $enquiry->name;
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')
            ->with('success', 'Enquiry from "'.$name.'" deleted successfully.');
    }
}
