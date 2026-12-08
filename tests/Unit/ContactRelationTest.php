<?php

namespace Tests\Unit;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Tests\TestCase;

class ContactRelationTest extends TestCase
{
    public function test_category_relation_is_belongs_to()
    {
        $contact = new Contact;

        $this->assertInstanceOf(
            BelongsTo::class,
            $contact->category()
        );
    }

    public function test_tags_relation_is_belongs_to_many()
    {
        $contact = new Contact;

        $this->assertInstanceOf(
            BelongsToMany::class,
            $contact->tags()
        );
    }
}
