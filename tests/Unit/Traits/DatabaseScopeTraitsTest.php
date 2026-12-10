<?php

namespace MrJohnMain\Nina\Tests\Unit\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Traits\Active;
use MrJohnMain\Nina\Traits\Featurable;
use MrJohnMain\Nina\Traits\Highlightable;
use MrJohnMain\Nina\Traits\Identifiable;
use MrJohnMain\Nina\Traits\Orderable;
use MrJohnMain\Nina\Traits\Referenceable;
use MrJohnMain\Nina\Traits\Sequenced;

class TraitScopeFixture extends Model
{
    use Active, Featurable, Highlightable, Identifiable, Orderable, Referenceable, Sequenced;

    protected $table = 'nina_trait_scope_fixtures';
    protected $guarded = [];
    public $timestamps = false;
}

class DatabaseScopeTraitsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('nina_trait_scope_fixtures', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('reference')->nullable();
            $table->string('identifier')->nullable();
            $table->boolean('active')->default(false);
            $table->boolean('featured')->default(false);
            $table->boolean('highlight')->default(false);
            $table->unsignedInteger('sequence')->nullable();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('nina_trait_scope_fixtures');
        parent::tearDown();
    }

    public function test_boolean_scopes_filter_records(): void
    {
        TraitScopeFixture::create(['name' => 'First', 'active' => true, 'featured' => true, 'highlight' => true]);
        TraitScopeFixture::create(['name' => 'Second', 'active' => false, 'featured' => false, 'highlight' => false]);

        $this->assertSame(['First'], TraitScopeFixture::active()->pluck('name')->all());
        $this->assertSame(['Second'], TraitScopeFixture::inactive()->pluck('name')->all());
        $this->assertSame(['First'], TraitScopeFixture::featured()->pluck('name')->all());
        $this->assertSame(['Second'], TraitScopeFixture::unfeatured()->pluck('name')->all());
        $this->assertSame(['First'], TraitScopeFixture::highlighted()->pluck('name')->all());
        $this->assertSame(['Second'], TraitScopeFixture::unhighlighted()->pluck('name')->all());
    }

    public function test_ordering_scopes_sort_by_name_and_sequence(): void
    {
        TraitScopeFixture::create(['name' => 'Charlie', 'sequence' => 3]);
        TraitScopeFixture::create(['name' => 'Alpha', 'sequence' => 1]);
        TraitScopeFixture::create(['name' => 'Bravo', 'sequence' => 2]);

        $this->assertSame(['Alpha', 'Bravo', 'Charlie'], TraitScopeFixture::ordered()->pluck('name')->all());
        $this->assertSame(['Alpha', 'Bravo', 'Charlie'], TraitScopeFixture::sequenced()->pluck('name')->all());
    }

    public function test_sequenced_trait_assigns_the_next_sequence_when_omitted(): void
    {
        TraitScopeFixture::create(['name' => 'First', 'sequence' => 1]);
        $next = TraitScopeFixture::create(['name' => 'Second']);

        $this->assertSame(2, $next->sequence);
    }

    public function test_identifiable_and_referenceable_traits_find_records(): void
    {
        $record = TraitScopeFixture::create([
            'name' => 'Target',
            'reference' => 'target-ref',
            'identifier' => 'target-id',
        ]);

        $this->assertSame($record->id, TraitScopeFixture::findByIdentifier('target-id')->id);
        $this->assertSame($record->id, TraitScopeFixture::findByReference('target-ref')->id);
        $this->assertSame($record->id, TraitScopeFixture::findByReference((string) $record->id)->id);
        $this->assertNull(TraitScopeFixture::findByReference('missing-ref'));
    }

    public function test_identifiable_trait_generates_a_temporary_identifier_on_access(): void
    {
        $record = new TraitScopeFixture(['name' => 'Temporary']);

        $this->assertMatchesRegularExpression('/^\\d{14}-\\d{1,3}$/', $record->identifier);
    }
}
