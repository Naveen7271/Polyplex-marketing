<?php

namespace Tests\Feature;

use App\Models\ContactEnquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContactEnquiryTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test guest cannot access admin enquiries routes.
     */
    public function test_guest_is_redirected_from_admin_enquiries(): void
    {
        $enquiry = ContactEnquiry::create([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '+91 98765 00000',
            'city' => 'Pune',
            'state' => 'Maharashtra',
            'country' => 'India',
            'nature_of_enquiry' => 'Product Information',
            'application_requirement' => 'Commercial Print',
            'privacy_agreed' => true,
        ]);

        $this->get('/admin/enquiries')->assertRedirect('/admin/login');
        $this->get('/admin/enquiries/'.$enquiry->id)->assertRedirect('/admin/login');
        $this->patch('/admin/enquiries/'.$enquiry->id.'/toggle-read')->assertRedirect('/admin/login');
        $this->delete('/admin/enquiries/'.$enquiry->id)->assertRedirect('/admin/login');
    }

    /**
     * Test admin dashboard and sidebar show Enquiries count and navigation link.
     */
    public function test_admin_dashboard_and_sidebar_display_enquiries(): void
    {
        ContactEnquiry::create([
            'name' => 'Unread User',
            'email' => 'unread@example.com',
            'phone' => '+91 90000 11111',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'country' => 'India',
            'nature_of_enquiry' => 'Sample Request',
            'application_requirement' => 'Labels',
            'privacy_agreed' => true,
            'is_read' => false,
        ]);

        $response = $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'])
            ->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Enquiries', false);
        $response->assertSee('1 unread', false);
        $response->assertSee('View Enquiries', false);
        $response->assertSee(route('admin.enquiries.index'), false);
    }

    /**
     * Test submitted contact form data appears in admin enquiries list and can be filtered.
     */
    public function test_submitted_contact_form_appears_in_admin_enquiries_index(): void
    {
        $this->post(route('contact.submit'), [
            'name' => 'Aarav Mehta',
            'company' => 'Mehta Graphics',
            'email' => 'aarav@mehtagraphics.in',
            'phone' => '+91 99887 76655',
            'city' => 'Ahmedabad',
            'state' => 'Gujarat',
            'country' => 'India',
            'nature_of_enquiry' => 'Technical Support',
            'product_category' => 'Non-Tear Media',
            'printing_technology' => 'Dry Toner Laser',
            'application_requirement' => 'Menus and Catalogues',
            'message' => 'Need thickness recommendations for restaurant menus.',
            'privacy_agreed' => '1',
        ])->assertSessionHasNoErrors();

        ContactEnquiry::create([
            'name' => 'Read Sender',
            'email' => 'read@example.com',
            'phone' => '+91 91234 56789',
            'city' => 'Delhi',
            'state' => 'Delhi',
            'country' => 'India',
            'nature_of_enquiry' => 'Other',
            'application_requirement' => 'Packaging',
            'privacy_agreed' => true,
            'is_read' => true,
            'read_at' => now(),
        ]);

        $adminSession = ['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'];

        $indexResponse = $this->withSession($adminSession)->get(route('admin.enquiries.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Aarav Mehta');
        $indexResponse->assertSee('Mehta Graphics');
        $indexResponse->assertSee('aarav@mehtagraphics.in');
        $indexResponse->assertSee('Technical Support');
        $indexResponse->assertSee('Menus and Catalogues');

        $unreadResponse = $this->withSession($adminSession)->get(route('admin.enquiries.index', ['status' => 'unread']));
        $unreadResponse->assertStatus(200);
        $unreadResponse->assertSee('Aarav Mehta');
        $unreadResponse->assertDontSee('Read Sender');

        $searchResponse = $this->withSession($adminSession)->get(route('admin.enquiries.index', ['search' => 'Mehta']));
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('Aarav Mehta');
        $searchResponse->assertDontSee('Read Sender');
    }

    /**
     * Test viewing an enquiry displays full details and marks it as read.
     */
    public function test_admin_can_view_enquiry_details_and_it_marks_as_read(): void
    {
        $enquiry = ContactEnquiry::create([
            'name' => 'Priya Nair',
            'company' => 'Nair Print Studio',
            'email' => 'priya@nairprint.com',
            'phone' => '+91 98200 12345',
            'city' => 'Kochi',
            'state' => 'Kerala',
            'country' => 'India',
            'nature_of_enquiry' => 'Sample Request',
            'product_category' => 'Inkjet Photo Media',
            'printing_technology' => 'Aqueous Inkjet',
            'application_requirement' => 'Wedding Albums',
            'message' => 'Please share sample swatch book details.',
            'privacy_agreed' => true,
            'is_read' => false,
        ]);

        $response = $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'])
            ->get(route('admin.enquiries.show', $enquiry));

        $response->assertStatus(200);
        $response->assertSee('Priya Nair');
        $response->assertSee('Nair Print Studio');
        $response->assertSee('priya@nairprint.com');
        $response->assertSee('+91 98200 12345');
        $response->assertSee('Kochi');
        $response->assertSee('Kerala');
        $response->assertSee('India');
        $response->assertSee('Sample Request');
        $response->assertSee('Inkjet Photo Media');
        $response->assertSee('Aqueous Inkjet');
        $response->assertSee('Wedding Albums');
        $response->assertSee('Please share sample swatch book details.');

        $enquiry->refresh();
        $this->assertTrue($enquiry->is_read);
        $this->assertNotNull($enquiry->read_at);
    }

    /**
     * Test admin can toggle read status and delete an enquiry.
     */
    public function test_admin_can_toggle_read_and_delete_enquiry(): void
    {
        $enquiry = ContactEnquiry::create([
            'name' => 'Vikram Rao',
            'email' => 'vikram@example.com',
            'phone' => '+91 98111 22233',
            'city' => 'Bengaluru',
            'state' => 'Karnataka',
            'country' => 'India',
            'nature_of_enquiry' => 'Distributor / Business Enquiry',
            'application_requirement' => 'Regional Distribution',
            'privacy_agreed' => true,
            'is_read' => true,
            'read_at' => now(),
        ]);

        $adminSession = ['admin_logged_in' => true, 'admin_email' => 'admin@polyplex.in'];

        $this->withSession($adminSession)
            ->patch(route('admin.enquiries.toggle-read', $enquiry))
            ->assertRedirect();

        $this->assertFalse($enquiry->fresh()->is_read);
        $this->assertNull($enquiry->fresh()->read_at);

        $this->withSession($adminSession)
            ->delete(route('admin.enquiries.destroy', $enquiry))
            ->assertRedirect(route('admin.enquiries.index'));

        $this->assertDatabaseMissing('contact_enquiries', ['id' => $enquiry->id]);
    }
}
