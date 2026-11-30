<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $topics[] = [['name' => 'EXCESSIVE ACTIVITY', 'topic' => 'USER'],
            ['name' => 'BANNED', 'topic' => 'USER'],
            ['name' => 'ON HOLD', 'topic' => 'USER'],
            ['name' => 'INACTIVE', 'topic' => 'USER']];

        // $topics[] = [['name' => '0603', 'topic' => 'PRODUCT', 'sort_order' => 3],
        //     ['name' => '0805', 'topic' => 'PRODUCT', 'sort_order' => 2],
        //     ['name' => '0402', 'topic' => 'PRODUCT', 'sort_order' => 4],
        //     ['name' => '1206', 'topic' => 'PRODUCT', 'sort_order' => 1],
        //     ['name' => '1/8 watt', 'topic' => 'PRODUCT', 'sort_order' => 1],
        //     ['name' => '1/4 watt', 'topic' => 'PRODUCT', 'sort_order' => 2],
        //     ['name' => '1/2 watt', 'topic' => 'PRODUCT', 'sort_order' => 3],
        //     ['name' => '1 watt', 'topic' => 'PRODUCT', 'sort_order' => 4]];

        // $topics[] = [['name' => 'HOT', 'topic' => 'PROMOTIONAL', 'sort_order' => 1],
        //     ['name' => 'SALE', 'topic' => 'PROMOTIONAL', 'sort_order' => 3],
        //     ['name' => 'CLEARING', 'topic' => 'PROMOTIONAL', 'sort_order' => 4],
        //     ['name' => 'NEW', 'topic' => 'PROMOTIONAL', 'sort_order' => 2]];

        // $topics[] = [['name' => 'BACK-ORDERED', 'topic' => 'ORDER', 'sort_order' => 1]];

        // $topics[] = [['name' => 'LANDING-SIDE-MENU', 'topic' => 'MENU'],
        //     ['name' => 'SHORT-MENU', 'topic' => 'MENU'],
        //     ['name' => 'BRICKS', 'topic' => 'MENU'],
        //     ['name' => 'CATEGORIES', 'topic' => 'MENU'],
        //     ['name' => 'UNCATEGORIZED', 'topic' => 'MENU'],
        //     ['name' => 'COMPONENTS', 'topic' => 'MENU']];

        foreach ($topics as $topic) {
            foreach ($topic as $tag) {
                $visible = empty($tag['visible']) ? 'YES' : $tag['visible'];
                $sortOrder = empty($tag['sort_order']) ? null : $tag['sort_order'];
                $expirestAt = empty($tag['expires_at']) ? null : $tag['expires_at'];

                $topic = str_ireplace('/', '-', $tag['topic']);
                $slug = Str::slug(str_ireplace('/', '-', $tag['name']));

                $tag = new Tag(['name' => $tag['name'],
                    'slug' => $slug,
                    'topic' => $topic,
                    'visible' => $visible,
                    'sort_order' => $sortOrder,
                    'expires_at' => $expirestAt]);
                $tag->save();
            }
        }
    }
}
