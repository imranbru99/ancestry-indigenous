<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Uluru'],
            [
                'title' => 'Uluru',
                'happened_on' => 'A request from the custodians',
                'place' => 'Anangu country',
                'summary' => 'Visitors are asked not to climb. The request is the cultural fact.',
                'practice' => 'Photograph from the published viewing areas.',
                'source' => 'Parks Australia visitor guidance',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A weaving with a teacher'],
            [
                'title' => 'A weaving with a teacher',
                'happened_on' => 'Harakeke, pandanus, and others',
                'place' => 'The teacher\'s people',
                'summary' => 'Flax weaving and pandanus weaving are taught. The pattern can belong to a family.',
                'practice' => 'Learn from a named teacher. Do not copy a cloak pattern onto a tote bag.',
                'source' => 'Craft ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A chant you were taught'],
            [
                'title' => 'A chant you were taught',
                'happened_on' => 'Not a sample pack',
                'place' => 'The teacher\'s people',
                'summary' => 'Haka, meke, and Aboriginal songlines are not loops for a video.',
                'practice' => 'Perform what you were taught, in the setting you were taught.',
                'source' => 'Performance ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A hāngī and an umu'],
            [
                'title' => 'A hāngī and an umu',
                'happened_on' => 'A pit oven',
                'place' => 'Māori and wider Polynesian practice',
                'summary' => 'Food cooked in an earth oven for a gathering. The stones and the leaves are local.',
                'practice' => 'You attend if invited. You do not stage one for content.',
                'source' => 'Food custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Wear what you were given'],
            [
                'title' => 'Wear what you were given',
                'happened_on' => 'A festival',
                'place' => 'Pacific hosts',
                'summary' => 'An ie faitaga, a puletasi, or a printed shirt may be specified by the host.',
                'practice' => 'Do not invent a \'tribal print\'.',
                'source' => 'Dress custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Watch the front row'],
            [
                'title' => 'Watch the front row',
                'happened_on' => 'Kapa haka',
                'place' => 'Aotearoa',
                'summary' => 'A group performance with its own tutors. The actions have meanings.',
                'practice' => 'Learn from the rōpū. Do not teach it from a clip.',
                'source' => 'Performance custom',
            ]
        );
    }
}
