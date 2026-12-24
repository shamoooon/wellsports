<?php

namespace Tests\Feature\Admin;

use App\Mail\NewInquiryNotification;
use App\Models\Enquiry;
use App\Models\KitGroup;
use App\Models\KitOption;
use App\Models\SportCategory;
use App\Support\Settings;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class KitBuilderTest extends AdminTestCase
{
    protected SportCategory $soccer;

    protected SportCategory $rugby;

    protected KitOption $fullKit;

    protected KitOption $shirt;

    protected KitOption $rugbyShirt;

    protected function setUp(): void
    {
        parent::setUp();

        $this->soccer = SportCategory::create(['number' => '01', 'slug' => 'soccer', 'name' => 'Soccer', 'sort_order' => 1, 'is_active' => true]);
        $this->rugby = SportCategory::create(['number' => '02', 'slug' => 'rugby', 'name' => 'Rugby', 'sort_order' => 2, 'is_active' => true]);

        $group = KitGroup::create(['name' => 'Playing kit', 'slug' => 'playing-kit', 'description' => 'Includes shirt numbers, names, unlimited sponsors and unlimited logos.', 'sort_order' => 1, 'is_active' => true]);

        $this->fullKit = KitOption::create(['kit_group_id' => $group->id, 'name' => 'Full Football Playing Kits', 'slug' => 'full-football-playing-kits', 'tagline' => 'Best value', 'badge' => 'Bespoke Designs', 'style' => 'standard', 'kids_price' => 28.30, 'adult_price' => 34.00, 'image_path' => 'images/kit-builder/full-kit.svg', 'sort_order' => 1, 'is_active' => true]);
        $this->shirt = KitOption::create(['kit_group_id' => $group->id, 'name' => 'Eco Football Shirt', 'slug' => 'eco-football-shirt', 'style' => 'eco', 'kids_price' => 23.50, 'adult_price' => 28.20, 'sort_order' => 2, 'is_active' => true, 'min_quantity' => 5]);
        $this->rugbyShirt = KitOption::create(['kit_group_id' => $group->id, 'name' => 'Rugby Shirt', 'slug' => 'rugby-shirt', 'style' => 'standard', 'kids_price' => 20, 'adult_price' => 25, 'sort_order' => 3, 'is_active' => true]);

        $this->fullKit->sports()->sync([$this->soccer->id]);
        $this->shirt->sports()->sync([$this->soccer->id]);
        $this->rugbyShirt->sports()->sync([$this->rugby->id]);
    }

    protected function design(array $overrides = []): array
    {
        return array_merge([
            'mode' => 'design',
            'sport_id' => $this->soccer->id,
            'kits' => [$this->fullKit->id, $this->shirt->id],
            'logo_positions' => ['Left chest', 'Centre chest'],
            'primary_colour' => '#1f2a6b',
            'secondary_colour' => '#ffffff',
            'pattern' => 'Stripes',
            'player_numbers' => '1',
            'qty' => [
                $this->fullKit->id => ['kids' => 10, 'adult' => 15],
                $this->shirt->id => ['kids' => 0, 'adult' => 6],
            ],
            'name' => 'Alex Taylor',
            'email' => 'alex@hillingdonfc.co.uk',
            'club' => 'Hillingdon FC',
            'consent' => '1',
        ], $overrides);
    }

    public function test_builder_page_renders_steps_tabs_notice_and_kit_cards(): void
    {
        $this->get(route('kit-builder'))
            ->assertOk()
            ->assertSee('Design Yourself')->assertSee('Request Designs')->assertSee('Club Vote')->assertSee('NEW')
            ->assertDontSee('Already have a club account?')
            ->assertSeeInOrder(['Sport', 'Kit', 'Logos', 'Playing kit', 'Confirm'])
            ->assertSee('Choose your kit');

        $this->get(route('kit-builder'))
            ->assertSee('Playing kit')
            ->assertSee('Includes shirt numbers, names, unlimited sponsors and unlimited logos.')
            ->assertSee('Full Football Playing Kits')->assertSee('Best value')->assertSee('Bespoke Designs')
            ->assertSee('£28.30')->assertSee('£34.00')
            ->assertSee('data-sports="'.$this->soccer->id.'"', false)
            ->assertSee('kb-card is-eco', false);

        $this->get(route('home'))->assertSee(route('kit-builder'));

        // The sign-in notice needs a working link.
        config(['wellsports.kit_builder.notice.link_url' => '/account']);
        $this->get(route('kit-builder'))->assertSee('Already have a club account?')->assertSee('href="/account"', false);
    }

    public function test_design_yourself_request_is_saved_with_full_configuration_and_files(): void
    {
        Mail::fake();
        Storage::fake('public');

        $this->post(route('kit-builder.store'), $this->design([
            'crest' => UploadedFile::fake()->image('crest.png'),
            'sponsors' => [UploadedFile::fake()->image('sponsor-a.png'), UploadedFile::fake()->create('sponsor-b.pdf', 50, 'application/pdf')],
            'required_by' => now()->addMonth()->toDateString(),
            'notes' => 'Home kit for the new season.',
        ]))->assertRedirect(route('kit-builder', ['mode' => 'design']))->assertSessionHas('kit_submitted');

        $enquiry = Enquiry::firstOrFail();
        $this->assertSame('kit_builder', $enquiry->type);
        $this->assertSame('Soccer', $enquiry->sport);
        $this->assertSame('31 items (10 kids, 21 adult)', $enquiry->quantity);
        // 10 × 28.30 + 15 × 34.00 + 6 × 28.20
        $this->assertSame('962.20', $enquiry->estimated_total);
        $config = $enquiry->kit_config;
        $this->assertCount(2, $config['kits']);
        $this->assertEquals(793, $config['kits'][0]['line_total']);
        $this->assertSame(['hex' => '#1f2a6b', 'name' => 'Navy'], $config['design']['primary']);
        $this->assertSame(['Left chest', 'Centre chest'], $config['logos']['positions']);
        $this->assertTrue($config['design']['player_numbers']);
        $this->assertCount(3, $enquiry->kitFiles());
        $this->assertSame('Club crest', $enquiry->kitFiles()[0]['kind']);
        Storage::disk('public')->assertExists($enquiry->kitFiles()[1]['path']);
        $this->assertStringContainsString('Home kit for the new season.', $enquiry->details);
        $this->assertSame('hillingdon fc', strtolower($enquiry->customer->company));
        Mail::assertSent(NewInquiryNotification::class);

        // Admin sees everything
        $this->actingAsAdmin();
        $this->get(route('admin.kit-requests.index'))->assertOk()->assertSee($enquiry->reference())->assertSee('Hillingdon FC')->assertSee('£962.20');
        $this->get(route('admin.inquiries.show', $enquiry))->assertOk()
            ->assertSee('Kit configuration')->assertSee('Full Football Playing Kits')->assertSee('£793.00')
            ->assertSee('Left chest, Centre chest')->assertSee('Stripes')->assertSee('Shirt numbers')
            ->assertSee('sponsor-b.pdf')->assertSee('Sponsor logo');
        $this->get(route('admin.inquiries.file', [$enquiry, 2]))->assertOk()->assertDownload();
        $this->get(route('admin.inquiries.file', [$enquiry, 9]))->assertNotFound();

        $paths = array_column($enquiry->kitFiles(), 'path');
        $this->delete(route('admin.inquiries.destroy', $enquiry))->assertRedirect();
        foreach ($paths as $path) {
            Storage::disk('public')->assertMissing($path);
        }
    }

    public function test_design_validation_rejects_missing_kits_zero_quantities_min_order_and_other_sports(): void
    {
        $this->from(route('kit-builder'))->post(route('kit-builder.store'), $this->design(['kits' => []]))
            ->assertSessionHasErrors('kits');

        $this->post(route('kit-builder.store'), $this->design(['qty' => [$this->fullKit->id => ['kids' => 0, 'adult' => 0]]]))
            ->assertSessionHasErrors("qty.{$this->fullKit->id}.adult");

        $this->post(route('kit-builder.store'), $this->design(['qty' => [$this->shirt->id => ['kids' => 0, 'adult' => 2]]]))
            ->assertSessionHasErrors("qty.{$this->shirt->id}.adult");

        // A rugby-only kit cannot be ordered for soccer
        $this->post(route('kit-builder.store'), $this->design(['kits' => [$this->rugbyShirt->id], 'qty' => [$this->rugbyShirt->id => ['adult' => 10]]]))
            ->assertSessionHasErrors('kits');

        $this->post(route('kit-builder.store'), $this->design(['primary_colour' => 'red']))->assertSessionHasErrors('primary_colour');
        $this->post(route('kit-builder.store'), $this->design(['consent' => null]))->assertSessionHasErrors('consent');

        $this->assertSame(0, Enquiry::count());
    }

    public function test_request_designs_and_club_vote_tabs_create_requests(): void
    {
        Storage::fake('public');

        $this->post(route('kit-builder.store'), [
            'mode' => 'request', 'sport_id' => $this->rugby->id, 'kits' => [$this->rugbyShirt->id],
            'quantity' => '25 adults', 'ideas' => 'Black and gold hoops.', 'primary_colour' => '#111111',
            'inspiration' => [UploadedFile::fake()->image('idea.jpg')],
            'name' => 'Sam', 'email' => 'sam@club.test', 'club' => 'Uxbridge RFC', 'consent' => '1',
        ])->assertSessionHasNoErrors()->assertSessionHas('kit_submitted');

        $request = Enquiry::where('type', 'design_request')->firstOrFail();
        $this->assertSame('Rugby Shirt', $request->kit_config['kits'][0]['name']);
        $this->assertSame('Black and gold hoops.', $request->kit_config['request']['ideas']);
        $this->assertCount(1, $request->kitFiles());

        $deadline = now()->addWeeks(2)->toDateString();
        $this->post(route('kit-builder.store'), [
            'mode' => 'vote', 'sport_id' => $this->soccer->id, 'design_count' => 4, 'voters' => 60, 'vote_deadline' => $deadline,
            'name' => 'Jo', 'email' => 'jo@club.test', 'club' => 'Ruislip Rangers', 'consent' => '1',
        ])->assertSessionHasNoErrors();

        $vote = Enquiry::where('type', 'club_vote')->firstOrFail();
        $this->assertSame(4, $vote->kit_config['vote']['design_count']);

        $this->post(route('kit-builder.store'), [
            'mode' => 'vote', 'sport_id' => $this->soccer->id, 'design_count' => 9, 'vote_deadline' => now()->subDay()->toDateString(),
            'name' => 'Jo', 'email' => 'jo@club.test', 'club' => 'Ruislip Rangers', 'consent' => '1',
        ])->assertSessionHasErrors(['design_count', 'vote_deadline']);

        $this->actingAsAdmin();
        $this->get(route('admin.kit-requests.index', ['type' => 'club_vote']))->assertOk()->assertSee('Ruislip Rangers')->assertDontSee('Uxbridge RFC');
        $this->get(route('admin.inquiries.show', $vote))->assertOk()->assertSee('Designs to vote on')->assertSee('Voting closes');
        $this->get(route('admin.inquiries.show', $request))->assertOk()->assertSee('Black and gold hoops.')->assertSee('idea.jpg');
    }

    public function test_admin_manages_groups_and_kit_options(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $this->get(route('admin.kit-builder.groups.index'))->assertOk()->assertSee('Playing kit');
        $this->post(route('admin.kit-builder.groups.store'), ['name' => 'Training wear', 'description' => 'Tops and jackets', 'is_active' => '1'])
            ->assertRedirect(route('admin.kit-builder.groups.index'));
        $training = KitGroup::where('slug', 'training-wear')->firstOrFail();

        $this->get(route('admin.kit-builder.options.index'))->assertOk()->assertSee('Full Football Playing Kits')->assertSee('£28.30');
        $this->get(route('admin.kit-builder.options.index', ['sport' => $this->rugby->id]))->assertOk()->assertSee('Rugby Shirt')->assertDontSee('Eco Football Shirt');
        $this->get(route('admin.kit-builder.options.create'))->assertOk();

        $this->post(route('admin.kit-builder.options.store'), [
            'kit_group_id' => $training->id, 'name' => 'Training Top', 'tagline' => 'Quarter zip', 'badge' => 'Bespoke Designs',
            'style' => 'standard', 'kids_price' => '18.50', 'adult_price' => '22', 'is_active' => '1',
            'image' => UploadedFile::fake()->image('top.png'),
        ])->assertRedirect();
        $top = KitOption::where('name', 'Training Top')->firstOrFail();
        $this->assertNotNull($top->image_path);
        $this->assertTrue($top->availableFor($this->rugby->id), 'No sports ticked means every sport');

        $this->get(route('admin.kit-builder.options.edit', $top))->assertOk()->assertSee('Quarter zip');
        $this->put(route('admin.kit-builder.options.update', $top), [
            'kit_group_id' => $training->id, 'name' => 'Training Top', 'style' => 'eco', 'adult_price' => '24', 'sports' => [$this->soccer->id], 'is_active' => '1',
        ])->assertRedirect();
        $top->refresh();
        $this->assertSame('eco', $top->style);
        $this->assertFalse($top->availableFor($this->rugby->id));

        $this->post(route('admin.kit-builder.options.duplicate', $top))->assertRedirect();
        $this->assertFalse(KitOption::where('name', 'Training Top (copy)')->firstOrFail()->is_active);

        $this->postJson(route('admin.kit-builder.options.reorder'), ['ids' => [$this->shirt->id, $this->fullKit->id]])->assertOk();
        $this->assertSame(1, $this->shirt->fresh()->sort_order);

        // Groups with options cannot be deleted
        $this->delete(route('admin.kit-builder.groups.destroy', $training))->assertSessionHas('error');
        $this->delete(route('admin.kit-builder.options.destroy', $top))->assertRedirect();
        $this->assertModelMissing($top);

        // Hidden options disappear from the public page
        $this->fullKit->update(['is_active' => false]);
        $this->get(route('kit-builder'))->assertDontSee('Full Football Playing Kits');
    }

    public function test_builder_settings_drive_the_public_page(): void
    {
        $this->actingAsAdmin();
        $this->get(route('admin.kit-builder.settings.edit'))->assertOk()->assertSee('Sign-in notice');

        $steps = collect(['sport', 'kit', 'logos', 'playing_kit', 'confirm'])->mapWithKeys(fn ($k) => [$k => ['label' => ucfirst($k).' L', 'title' => ucfirst($k).' heading', 'intro' => '']])->all();
        $steps['kit']['title'] = 'Pick your kit now';

        $this->put(route('admin.kit-builder.settings.update'), [
            'enabled' => '1', 'nav_label' => 'Kit Designer', 'page_title' => 'Kit designer', 'accent_color' => '#ff0000', 'eco_color' => '#00aa00',
            'currency' => '€', 'price_prefix' => 'From', 'kids_label' => 'Junior', 'adult_label' => 'Senior', 'show_prices' => '1',
            'success_message' => 'Thanks!',
            'tabs' => ['design' => ['enabled' => '1', 'label' => 'Build it', 'badge' => ''], 'request' => ['enabled' => '1', 'label' => 'Ask us', 'badge' => 'HOT'], 'vote' => ['enabled' => '0', 'label' => 'Club Vote', 'badge' => 'NEW']],
            'notice' => ['enabled' => '0', 'text' => 'x', 'link_text' => 'y', 'link_url' => '#', 'suffix' => 'z'],
            'steps' => $steps,
            'logo_positions' => "Left chest\nBack",
            'patterns' => "Plain\nHoops",
            'colours' => [['name' => 'Gold', 'hex' => '#d4a017'], ['name' => '', 'hex' => '#000000']],
            'request_title' => 'Ask our designers', 'request_intro' => '', 'vote_title' => 'Vote', 'vote_intro' => '',
        ])->assertRedirect(route('admin.kit-builder.settings.edit'))->assertSessionHasNoErrors();

        $this->assertSame([['name' => 'Gold', 'hex' => '#d4a017']], Settings::get('kit_builder.colours'));

        auth()->logout();
        $this->get(route('kit-builder'))->assertOk()
            ->assertSee('Build it')->assertSee('Ask us')->assertSee('HOT')->assertDontSee('kb-tab-vote', false)
            ->assertDontSee('Already have a club account?')
            ->assertSee('Pick your kit now')->assertSee('Junior')->assertSee('€28.30')->assertSee('--kb-accent: #ff0000', false)
            ->assertSee('Gold')->assertSee('Hoops');
        $this->get(route('home'))->assertSee('Kit Designer');

        // A switched-off tab cannot be submitted
        $this->post(route('kit-builder.store'), ['mode' => 'vote'])->assertSessionHasErrors('mode');

        Settings::set(['kit_builder.enabled' => false]);
        $this->get(route('kit-builder'))->assertNotFound();
    }

    public function test_kit_builder_admin_requires_permission(): void
    {
        $this->actingAsAdmin('sales');
        $this->get(route('admin.kit-builder.options.index'))->assertForbidden();
        $this->get(route('admin.kit-builder.settings.edit'))->assertForbidden();
        $this->get(route('admin.kit-requests.index'))->assertOk();

        $this->actingAsAdmin('editor');
        $this->get(route('admin.kit-builder.options.index'))->assertOk();
        $this->get(route('admin.kit-requests.index'))->assertForbidden();
    }
}
