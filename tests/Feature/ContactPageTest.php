<?php

namespace Tests\Feature;

use App\Models\ContactInquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_it_shows_the_form_and_both_campuses(): void
    {
        $this->get(route('contact'))
            ->assertOk()
            ->assertSee(['Complete name', 'Contact no.', 'Email address', 'Inquiry'])
            ->assertSee(['tel:0524598908"', 'tel:0523258905"'], false)
            ->assertSee(['052 4598908', '052 4598909', '052 4598910', '052 3258905', '052 3258906', '052 3258907', '0300 8678909'])
            ->assertSee(['info@cci.edu.pk', 'pskt01@vu.edu.pk'])
            ->assertSee(['Next to HBL City Branch, Railway Road, Sialkot', 'Near MCB, City Tower, Shahabpura Road, Sialkot']);
    }

    public function test_an_inquiry_is_saved_and_confirmed_beside_the_form(): void
    {
        $inquiry = ['name' => 'Example Student', 'phone' => '0300 0000000', 'email' => 'student@example.com', 'inquiry' => 'When do classes begin?'];

        $this->post(route('contact.store'), $inquiry)->assertRedirect(route('contact').'#inquiry-form');

        $this->assertDatabaseHas(ContactInquiry::class, $inquiry);
        $this->get(route('contact'))->assertSee('Your inquiry has been submitted successfully.');
    }

    public function test_an_invalid_inquiry_keeps_the_input_and_marks_the_field(): void
    {
        $this->from(route('contact'))
            ->followingRedirects()
            ->post(route('contact.store'), ['name' => 'Example Student', 'email' => 'not-an-email', 'inquiry' => 'Hello'])
            ->assertOk()
            ->assertSee('value="Example Student"', false)
            ->assertSee('id="email-error"', false)
            ->assertDontSee('id="name-error"', false);

        $this->assertDatabaseCount(ContactInquiry::class, 0);
    }

    public function test_automated_messages_are_not_saved_and_repeats_are_limited(): void
    {
        $inquiry = ['name' => 'Sender', 'email' => 'sender@example.com', 'inquiry' => 'Hello'];

        $this->post(route('contact.store'), [...$inquiry, 'contact_reference' => 'filled in'])->assertRedirect();
        $this->assertDatabaseCount(ContactInquiry::class, 0);

        foreach (range(1, 9) as $attempt) {
            $this->post(route('contact.store'), $inquiry)->assertRedirect();
        }
        $this->post(route('contact.store'), $inquiry)->assertRedirect(route('contact').'#inquiry-form')->assertSessionHas('error');
        $this->get(route('contact'))->assertSee(['You have tried too many times.', 'value="sender@example.com"'], false);
        $this->assertDatabaseCount(ContactInquiry::class, 9);
    }
}
