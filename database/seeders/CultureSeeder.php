<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Nowruz beside Lent'],
            [
                'title' => 'Nowruz beside Lent',
                'happened_on' => 'March 2026',
                'place' => 'Iran and Catholic Europe',
                'summary' => '21 March is Nowruz. Carnival and Lent are on another calendar. A global planner shows both and does not merge them.',
                'practice' => 'Two columns, two sources.',
                'source' => 'National and church calendars',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Do not mash the rites'],
            [
                'title' => 'Do not mash the rites',
                'happened_on' => 'A playlist',
                'place' => 'Global',
                'summary' => 'A hymn, a raga, and a haka do not belong in one \'world spirituality\' mix.',
                'practice' => 'Separate the tracks and name the people.',
                'source' => 'Listening ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A heritage list is not a passport'],
            [
                'title' => 'A heritage list is not a passport',
                'happened_on' => 'UNESCO and the unmarked',
                'place' => 'Global',
                'summary' => 'A World Heritage inscription is one list. A family\'s shrine may matter more and be unpublished.',
                'practice' => 'Do not map what people asked you not to map.',
                'source' => 'Heritage ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'The pattern has an owner'],
            [
                'title' => 'The pattern has an owner',
                'happened_on' => 'Worldwide',
                'place' => 'Workshops',
                'summary' => 'A motif can be a clan\'s. Buying a tourist copy is not the same as commissioning a maker.',
                'practice' => 'Name the maker.',
                'source' => 'Craft ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'The same moon, three new years'],
            [
                'title' => 'The same moon, three new years',
                'happened_on' => '17 February 2026',
                'place' => 'China, Korea, Vietnam',
                'summary' => 'Spring Festival, Seollal, and Tết can fall on the same moon and still be different meals, clothes, and greetings.',
                'practice' => 'Write three cards or write none.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice; Seoul Metropolitan Government, holidays and events for 2026',
            ]
        );
    }
}
