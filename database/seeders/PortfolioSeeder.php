<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('settings')->insert([
            ['key' => 'email', 'value' => 'sayhello@ethos.com'],
            ['key' => 'phone', 'value' => '+197 543 2345'],
            ['key' => 'facebook', 'value' => '#0'],
            ['key' => 'instagram', 'value' => '#0'],
            ['key' => 'behance', 'value' => '#0'],
            ['key' => 'copyright', 'value' => '© Copyright Ethos 2019'],
        ]);

        DB::table('hero')->insert([
            'title' => "Hello, I'm John Doe, <br> a frontend developer <br> & designer currently <br> based somewhere.",
            'subtitle' => '',
            'background_image' => 'images/hero-bg-3000.jpg'
        ]);

        DB::table('about')->insert([
            'subhead' => 'About Me',
            'title' => "I'm the kind of person who isn't afraid of challenges.",
            'description' => 'In consectetuer turpis ut velit. Praesent metus tellus, elementum eu, semper a, adipiscing nec, purus. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae; In ac dui quis mi consectetuer lacinia. Fusce neque. Curabitur nisi. Suspendisse nisl elit, rhoncus eget, elementum ac, condimentum eget, diam. Phasellus magna. Duis arcu tortor, suscipit eget, imperdiet nec, imperdiet iaculis, ipsum. Maecenas egestas arcu quis ligula mattis placerat. Suspendisse pulvinar, augue ac venenatis condimentum, sem libero volutpat nibh, nec pellentesque velit pede quis nunc.',
            'profile_pic' => 'images/profile-pic.jpg'
        ]);

        DB::table('experiences')->insert([
            [
                'company' => 'Google',
                'position' => 'Product Designer',
                'timeframe' => 'June 2017 - Present',
                'description' => 'Pellentesque posuere. Etiam rhoncus. Praesent blandit laoreet nibh. Aenean posuere, tortor sed cursus feugiat, nunc augue blandit nunc, eu sollicitudin urna dolor sagittis lacus.'
            ],
            [
                'company' => 'Facebook',
                'position' => 'UX Director',
                'timeframe' => 'August 2015 - June 2017',
                'description' => 'Aliquam erat volutpat. Phasellus volutpat, metus eget egestas mollis, lacus lacus blandit dui, id egestas quam mauris ut lacus. Pellentesque dapibus hendrerit tortor.'
            ],
            [
                'company' => 'Dropbox',
                'position' => 'Mobile App Designer',
                'timeframe' => 'April 2014 - August 2015',
                'description' => 'In hac habitasse platea dictumst. Donec pede justo, fringilla vel, aliquet nec, vulputate eget, arcu. Fusce risus nisl, viverra et, tempor et, pretium in, sapien. Phasellus volutpat, metus eget.'
            ],
            [
                'company' => 'Microsoft',
                'position' => 'Product Designer',
                'timeframe' => 'June 2012 - February 2014',
                'description' => 'Donec pede justo, fringilla vel, aliquet nec, vulputate eget, arcu. Curabitur blandit mollis lacus. Curabitur vestibulum aliquam leo. Vivamus in erat ut urna cursus vestibulum.'
            ],
        ]);

        DB::table('services')->insert([
            ['title' => 'Product Design', 'description' => 'Fusce egestas elit eget lorem. Donec venenatis vulputate lorem. Nam at tortor in tellus interdum sagittis. Vestibulum fringilla pede sit amet augue. Praesent blandit laoreet nibh. Donec quam felis, ultricies nec, pellentesque eu.'],
            ['title' => 'Branding', 'description' => 'Sed cursus turpis vitae tortor. Sed aliquam ultrices mauris. Fusce fermentum. Curabitur turpis. Nunc egestas, augue at pellentesque laoreet, felis eros vehicula leo, at malesuada velit leo quis pede. In consectetuer turpis ut velit. Curabitur at lacus.'],
            ['title' => 'Frontend Development', 'description' => 'Suspendisse non nisl sit amet velit hendrerit rutrum. Etiam vitae tortor. Ut tincidunt tincidunt erat. Praesent nonummy mi in odio. Praesent ut ligula non mi varius sagittis. Curabitur turpis. Nunc egestas, augue at pellentesque laoreet, felis eros vehicula leo, at malesuada velit leo quis pede.'],
            ['title' => 'UX Research', 'description' => 'Nullam quis ante. Sed libero. Curabitur at lacus ac velit ornare lobortis. Morbi nec metus. Aenean vulputate eleifend tellus. Nullam vel sem. Nam ipsum risus, rutrum vitae, vestibulum eu, molestie vel, lacus. Phasellus ullamcorper ipsum rutrum nunc. Cras dapibus. Praesent egestas neque eu enim.'],
            ['title' => 'Visual Design', 'description' => 'Ut id nisl quis enim dignissim sagittis. Pellentesque egestas, neque sit amet convallis pulvinar, justo nulla eleifend augue, ac auctor orci leo non est. Phasellus volutpat, metus eget egestas mollis, lacus lacus blandit dui, id egestas quam mauris ut lacus. Cras dapibus. Praesent adipiscing.'],
            ['title' => 'E-Commerce', 'description' => 'Praesent ac sem eget est egestas volutpat. Nam pretium turpis et arcu. Quisque ut nisi. Vestibulum rutrum, mi nec elementum vehicula, eros quam gravida nisl, id fringilla neque ante vel mi. Phasellus dolor. Aenean vulputate eleifend tellus. Nullam vel sem. Nam ipsum risus, rutrum vitae, vestibulum eu, molestie vel.'],
        ]);

        DB::table('projects')->insert([
            [
                'title' => 'Windows in The City',
                'category' => 'Branding',
                'thumbnail' => 'images/portfolio/windows-in-the-city.jpg',
                'image' => 'images/portfolio/gallery/g-windows-in-the-city.jpg',
                'link' => 'https://www.behance.net/',
                'description' => 'Vero molestiae sed aut natus excepturi. Et tempora numquam. Temporibus iusto quo.Unde dolorem corrupti neque nisi.'
            ],
            [
                'title' => 'Building Blocks',
                'category' => 'Frontend Design',
                'thumbnail' => 'images/portfolio/building-blocks.jpg',
                'image' => 'images/portfolio/gallery/g-building-blocks.jpg',
                'link' => 'https://www.behance.net/',
                'description' => 'Vero molestiae sed aut natus excepturi. Et tempora numquam. Temporibus iusto quo.Unde dolorem corrupti neque nisi.'
            ],
            [
                'title' => 'Shout & Jump',
                'category' => 'Branding',
                'thumbnail' => 'images/portfolio/shout-and-jump.jpg',
                'image' => 'images/portfolio/gallery/g-shout-jump.jpg',
                'link' => 'https://www.behance.net/',
                'description' => 'Vero molestiae sed aut natus excepturi. Et tempora numquam. Temporibus iusto quo.Unde dolorem corrupti neque nisi.'
            ],
            [
                'title' => 'Sand Dunes',
                'category' => 'Frontend Design',
                'thumbnail' => 'images/portfolio/sand-dunes.jpg',
                'image' => 'images/portfolio/gallery/g-sand-dunes.jpg',
                'link' => 'https://www.behance.net/',
                'description' => 'Vero molestiae sed aut natus excepturi. Et tempora numquam. Temporibus iusto quo.Unde dolorem corrupti neque nisi.'
            ],
            [
                'title' => 'Wooocraft',
                'category' => 'Product Design',
                'thumbnail' => 'images/portfolio/woodcraft.jpg',
                'image' => 'images/portfolio/gallery/g-woodcraft.jpg',
                'link' => 'https://www.behance.net/',
                'description' => 'Vero molestiae sed aut natus excepturi. Et tempora numquam. Temporibus iusto quo.Unde dolorem corrupti neque nisi.'
            ],
            [
                'title' => 'The Lamp',
                'category' => 'Product Design',
                'thumbnail' => 'images/portfolio/lamp.jpg',
                'image' => 'images/portfolio/gallery/g-lamp.jpg',
                'link' => 'https://www.behance.net/',
                'description' => 'Vero molestiae sed aut natus excepturi. Et tempora numquam. Temporibus iusto quo.Unde dolorem corrupti neque nisi.'
            ],
        ]);

        DB::table('testimonials')->insert([
            [
                'author' => 'Tim Cook',
                'position' => 'CEO, Apple',
                'quote' => 'Molestiae incidunt consequatur quis ipsa autem nam sit enim magni. Voluptas tempore rem. Explicabo a quaerat sint autem dolore ducimus ut consequatur neque. Nisi dolores quaerat fuga rem nihil nostrum. Laudantium quia consequatur molestias delectus culpa.',
                'avatar' => 'images/avatars/user-02.jpg'
            ],
            [
                'author' => 'Sundar Pichai',
                'position' => 'CEO, Google',
                'quote' => 'Excepturi nam cupiditate culpa doloremque deleniti repellat. Veniam quos repellat voluptas animi adipisci. Nisi eaque consequatur. Voluptatem dignissimos ut ducimus accusantium perspiciatis. Quasi voluptas eius distinctio. Atque eos maxime.',
                'avatar' => 'images/avatars/user-01.jpg'
            ],
            [
                'author' => 'Satya Nadella',
                'position' => 'CEO, Microsoft',
                'quote' => 'Repellat dignissimos libero. Qui sed at corrupti expedita voluptas odit. Nihil ea quia nesciunt. Ducimus aut sed ipsam. Autem eaque officia cum exercitationem sunt voluptatum accusamus. Quasi voluptas eius distinctio. Voluptatem dignissimos ut.',
                'avatar' => 'images/avatars/user-04.jpg'
            ],
            [
                'author' => 'Jeff Bezos',
                'position' => 'CEO, Amazon',
                'quote' => 'Nunc interdum lacus sit amet orci. Vestibulum dapibus nunc ac augue. Fusce vel dui. In ac felis quis tortor malesuada pretium. Curabitur vestibulum aliquam leo. Qui sed at corrupti expedita voluptas odit. Nihil ea quia nesciunt. Ducimus aut sed ipsam.',
                'avatar' => 'images/avatars/user-05.jpg'
            ],
        ]);
    }
}
