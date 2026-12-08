<?php

namespace Tests\Unit;

use App\Models\Category;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Tests\TestCase;

class CategoryRelationTest extends TestCase
{
    public function test_contacts_relation_is_has_many()
    {
        $category = new Category;

        $this->assertInstanceOf(
            HasMany::class,
            $category->contacts()
        );
    }
}
