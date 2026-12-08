<?php

namespace Tests\Unit;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Tests\TestCase;

class TagRelationTest extends TestCase
{
    public function test_contacts_relation_is_belongs_to_many()
    {
        $tag = new Tag;

        $this->assertInstanceOf(
            BelongsToMany::class,
            $tag->contacts()
        );
    }
}
