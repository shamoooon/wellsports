<?php

return [
    'meta' => [
        'title' => 'Well Sports | Custom Teamwear for UK Teams',
        'description' => 'Custom teamwear for clubs, schools, universities and groups across the UK. Designed in the UK for your team.',
    ],

    'brand' => [
        'name' => 'Well Sports',
        'legal_entity' => 'WELLSPORTSWEAR LTD',
        'topbar_tagline' => 'Custom teamwear. Made for your team.',
        'footer_tagline' => 'Custom teamwear for UK teams. Designed in the UK and made to order for your team.',
        'phone' => '+44 7888 631022',
        'phone_href' => 'tel:+447888631022',
        'whatsapp_href' => 'https://wa.me/447888631022',
        'email' => 'info@wellsports.co.uk',
        'address_lines' => [
            '27 Westbourne Road, Hillingdon,',
            'Uxbridge UB8 3AZ, London',
        ],
        'manufacturing' => 'Manufacturing: Sialkot, Pakistan',
        'website' => 'www.wellsports.co.uk',
        'website_url' => 'https://www.wellsports.co.uk',
        'copyright' => '© 2026 WELLSPORTSWEAR LTD. All rights reserved.',
        'logo' => 'images/well-sports-logo.png',
        'logo_white' => 'images/well-sports-logo-white.png',
        'favicon' => null,
    ],

    'social' => [
        'facebook' => null,
        'instagram' => null,
        'x' => null,
        'linkedin' => null,
        'youtube' => null,
        'tiktok' => null,
    ],

    'seo' => [
        'title_suffix' => ' | Well Sports',
        'allow_indexing' => true,
        'organization_schema' => true,
        'robots_extra' => '',
        'google_verification' => null,
        'bing_verification' => null,
        'og_image' => 'images/hero-slide-1.jpg',
    ],

    'catalogue' => [
        'currency' => '£',
        'currency_code' => 'GBP',
        'show_prices' => true,
        'products_per_page' => 12,
    ],

    'notifications' => [
        'notify_email' => 'info@wellsports.co.uk',
        'notify_on_inquiry' => true,
    ],

    /*
    | Kit builder (/design-your-kit). Every value here can be changed in
    | Admin → Kit builder → Builder settings; stored settings override these.
    */
    'kit_builder' => [
        'enabled' => true,
        'nav_label' => 'Design Your Kit',
        'page_title' => 'Design your kit',
        'meta_description' => 'Design your own custom teamwear online: pick your sport, choose your kit, add your logos and colours, and get a quote.',
        'accent_color' => '#2453c7',
        'eco_color' => '#3d7a1c',
        'currency' => '£',
        'show_prices' => true,
        'price_prefix' => 'From',
        'kids_label' => 'Kids',
        'adult_label' => 'Adult',
        'success_message' => 'Thank you — your kit request has been received. Our design team will be in touch within 24 hours.',
        'tabs' => [
            'design' => ['enabled' => true, 'label' => 'Design Yourself', 'badge' => ''],
            'request' => ['enabled' => true, 'label' => 'Request Designs', 'badge' => ''],
            'vote' => ['enabled' => true, 'label' => 'Club Vote', 'badge' => 'NEW'],
        ],
        'notice' => [
            'enabled' => true,
            'text' => 'Already have a club account?',
            'link_text' => 'Sign in',
            'link_url' => '#',
            'suffix' => 'and add designs from your Kit page.',
        ],
        'steps' => [
            'sport' => ['label' => 'Sport', 'title' => 'Choose your sport', 'intro' => 'Pick the sport you are kitting out. You can request more sports afterwards.'],
            'kit' => ['label' => 'Kit', 'title' => 'Choose your kit', 'intro' => ''],
            'logos' => ['label' => 'Logos', 'title' => 'Add your logos', 'intro' => 'Upload your club crest and any sponsor logos, then choose where they go. Unlimited logos and sponsors are included.'],
            'playing_kit' => ['label' => 'Playing kit', 'title' => 'Design your playing kit', 'intro' => 'Choose your colours and style, then tell us how many you need.'],
            'confirm' => ['label' => 'Confirm', 'title' => 'Confirm your request', 'intro' => 'Check your selections and tell us where to send your free design and quote.'],
        ],
        'logo_positions' => ['Left chest', 'Right chest', 'Centre chest', 'Back (top)', 'Left sleeve', 'Right sleeve', 'Shorts', 'Socks'],
        'patterns' => ['Plain', 'Stripes', 'Hoops', 'Sash', 'Halves', 'Gradient', 'Pinstripes', 'Chevron'],
        'colours' => [
            ['name' => 'Navy', 'hex' => '#1f2a6b'],
            ['name' => 'Royal blue', 'hex' => '#2453c7'],
            ['name' => 'Sky blue', 'hex' => '#6cb4ee'],
            ['name' => 'Red', 'hex' => '#c8102e'],
            ['name' => 'Maroon', 'hex' => '#750505'],
            ['name' => 'Green', 'hex' => '#1e8a3c'],
            ['name' => 'Yellow', 'hex' => '#f6c700'],
            ['name' => 'Orange', 'hex' => '#f26b1d'],
            ['name' => 'Purple', 'hex' => '#5b2a86'],
            ['name' => 'Black', 'hex' => '#111111'],
            ['name' => 'White', 'hex' => '#ffffff'],
            ['name' => 'Grey', 'hex' => '#8a8f98'],
        ],
        'request' => [
            'title' => 'Request designs',
            'intro' => 'Not sure where to start? Tell us about your club and our designers will create bespoke kit concepts for you — free of charge.',
        ],
        'vote' => [
            'title' => 'Club Vote',
            'intro' => 'Let your players, parents and members choose. We create up to 6 designs and send you a private voting link to share — the winning design goes straight into production.',
        ],
    ],

    'sections' => [
        'sports' => [
            'eyebrow' => '01 / The collection',
            'title' => 'Find your sport',
            'intro' => 'A complete range of custom teamwear for clubs, schools, universities and groups across the UK. Performance kit, in your colours, for your sport.',
            'cta_label' => 'Explore all sports',
            'cta_href' => '#cats',
        ],
        'kit' => [
            'eyebrow' => '02 / Who we serve',
            'title' => 'Sectors we serve',
            'intro' => 'Whatever your level, we build kit that fits the way your team plays, travels and is seen.',
            'strip' => 'Built for the team. Ready for the game',
        ],
        'process' => [
            'eyebrow' => '03 / How it works',
            'title' => "From first enquiry\nto match day",
            'intro' => 'A clear four-step process, so you always know where your order is.',
        ],
        'categories' => [
            'eyebrow' => '04 / Products',
            'title' => "Beyond\nmatch day",
            'intro' => 'A wider range of performance wear to keep your team comfortable, prepared and united, on and off the field. Every category, built to order.',
            'cta_label' => 'Explore all categories',
            'cta_href' => null,
        ],
        'media' => [
            'eyebrow' => '05 / The people. The process.',
            'title' => 'Inside Well Sports',
            'intro' => 'Brand film and factory gallery. Client videos and photos will be added here.',
            'items' => [
                ['caption' => 'Behind the kit', 'tag' => null, 'image' => null, 'video_url' => null],
                ['caption' => null, 'tag' => 'Photo · fabric detail', 'image' => null, 'video_url' => null],
                ['caption' => null, 'tag' => 'Photo · stitching', 'image' => null, 'video_url' => null],
            ],
        ],
        'size' => [
            'title' => 'A better fit starts here',
            'text' => 'Use our size guide to find the right fit for your team.',
            'link_label' => 'View size guide →',
            'link_href' => null,
        ],
        'enquiry' => [
            'eyebrow' => 'Get started',
            'title' => "Let’s make your\nnext kit count",
            'intro' => 'Request a sample or tell us what your team needs. We reply within 24 hours.',
            'success_message' => 'Thank you — your enquiry has been received. We reply within 24 hours.',
        ],
    ],

    'nav' => [
        'who_we_serve' => [
            ['label' => 'Sports clubs', 'href' => '#kit'],
            ['label' => 'Wholesalers', 'href' => '#kit'],
            ['label' => 'Schools & colleges', 'href' => '#kit'],
            ['label' => 'Universities', 'href' => '#kit'],
            ['label' => 'Team shops', 'href' => '#kit'],
            ['label' => 'Events & groups', 'href' => '#kit'],
        ],
        'products' => [
            ['label' => 'Soccer', 'href' => '#sports'],
            ['label' => 'Basketball', 'href' => '#sports'],
            ['label' => 'Cricket', 'href' => '#sports'],
            ['label' => 'Rugby', 'href' => '#sports'],
            ['label' => 'Netball', 'href' => '#sports'],
            ['label' => 'Cheerleading', 'href' => '#sports'],
            ['label' => 'All categories', 'href' => '#cats'],
        ],
        'about' => [
            ['label' => 'How we work', 'href' => '#process'],
            ['label' => 'Inside Well Sports', 'href' => '#media'],
        ],
        'contact' => [
            ['label' => 'Request a sample', 'href' => '#enquiry'],
            ['label' => 'Size guide', 'href' => '#size'],
        ],
    ],

    'hero_slides' => [
        [
            'eyebrow' => 'Custom teamwear · Designed in the UK',
            'title_lines' => ['Your team', 'Your colours'],
            'title_accent' => 'Your identity',
            'subtitle' => 'Made-to-order match kits and training wear, designed around your club and built for performance.',
            'primary_cta' => ['label' => 'Build your team kit', 'href' => '#enquiry'],
            'secondary_cta' => ['label' => 'Explore the collection →', 'href' => '#sports'],
            'image' => 'images/hero-slide-1.jpg',
            'image_alt' => 'Rugby, soccer and basketball players wearing custom crimson, black and white Well Sports teamwear',
        ],
        [
            'eyebrow' => 'Sublimated match kits · Any club, any colour',
            'title_lines' => ['Match day', 'Built to'],
            'title_accent' => 'perform',
            'subtitle' => 'Lightweight, breathable fabrics with full-sublimation graphics, custom names and numbers on every shirt.',
            'primary_cta' => ['label' => 'Start your project', 'href' => '#enquiry'],
            'secondary_cta' => ['label' => 'Explore our products →', 'href' => '#cats'],
            'image' => 'images/hero-slide-2.jpg',
            'image_alt' => 'Soccer and basketball athletes in action wearing full-sublimated crimson and black Well Sports match kits',
        ],
        [
            'eyebrow' => 'Schools · Universities · Clubs · Events',
            'title_lines' => ['One order', 'Every player'],
            'title_accent' => 'covered',
            'subtitle' => 'From first enquiry to full team packs. Training wear, travel wear and match kit, all in one consistent look.',
            'primary_cta' => ['label' => 'Request a sample', 'href' => '#enquiry'],
            'secondary_cta' => ['label' => 'Who we serve →', 'href' => '#kit'],
            'image' => 'images/hero-slide-3.jpg',
            'image_alt' => 'Four athletes wearing coordinated Well Sports training wear, polo shirt, match kit and travel hoodie',
        ],
    ],

    'trust_items' => [
        ['icon' => 'crest', 'label' => 'Your colours & crest'],
        ['icon' => 'numbers', 'label' => 'Names & numbers'],
        ['icon' => 'support', 'label' => 'UK team support'],
        ['icon' => 'factory', 'label' => 'Built to order'],
    ],

    'sports' => [
        ['number' => '01', 'name' => 'Soccer', 'href' => '#enquiry'],
        ['number' => '02', 'name' => 'Basketball', 'href' => '#enquiry'],
        ['number' => '03', 'name' => 'Cricket', 'href' => '#enquiry'],
        ['number' => '04', 'name' => 'Rugby', 'href' => '#enquiry'],
        ['number' => '05', 'name' => 'Netball', 'href' => '#enquiry'],
        ['number' => '06', 'name' => 'Cheerleading', 'href' => '#enquiry'],
    ],

    'identity_band' => [
        'eyebrow' => 'Team uniforms',
        'title_lines' => ['Team uniforms', 'Made to belong'],
        'description' => 'High-quality, custom teamwear built for performance, unity and pride. From match kits to training and travel wear, we deliver a complete solution for your team.',
        'checks' => [
            'Match-day kits',
            'Training & travel wear',
            'Crests, names & numbers',
        ],
        'cta_label' => 'Design your team kit',
        'cta_href' => '#enquiry',
        'photo_tag' => 'Kit flat-lay photo · client to supply',
        'image' => null,
    ],

    'kit_cards' => [
        [
            'number' => '01',
            'tag' => 'Sports clubs photo',
            'title' => 'Sports clubs',
            'description' => 'Custom kit for local and competitive clubs.',
            'bullets' => [
                'Home, away and training',
                'Club crest and sponsors',
                'Easy reorders each season',
            ],
            'link_label' => 'View club kit →',
            'href' => '#enquiry',
        ],
        [
            'number' => '02',
            'tag' => 'Wholesalers photo',
            'title' => 'Wholesalers',
            'description' => 'Bulk custom teamwear and white-label supply for distributors.',
            'bullets' => [
                'Competitive bulk pricing tiers',
                'Private label and custom branding',
                'Reliable repeat stock runs',
            ],
            'link_label' => 'Explore wholesale →',
            'href' => '#enquiry',
        ],
        [
            'number' => '03',
            'tag' => 'Schools photo',
            'title' => 'Schools & colleges',
            'description' => 'Professional teamwear for school and college teams.',
            'bullets' => [
                'PE and fixture kit',
                'Durable, easy-care fabrics',
                'Youth and adult sizing',
            ],
            'link_label' => 'View school kit →',
            'href' => '#enquiry',
        ],
        [
            'number' => '04',
            'tag' => 'Universities photo',
            'title' => 'Universities',
            'description' => 'Bespoke teamwear for university sports teams.',
            'bullets' => [
                'Society and team identity',
                'Hoodies, jackets and kit',
                'Fast turnaround on freshers’ orders',
            ],
            'link_label' => 'View university kit →',
            'href' => '#enquiry',
        ],
        [
            'number' => '05',
            'tag' => 'Team shops photo',
            'title' => 'Team shops',
            'description' => 'A custom range for your team shop or supporters.',
            'bullets' => [
                'Supporter and fan wear',
                'Consistent branded range',
                'Bulk and repeat supply',
            ],
            'link_label' => 'Open a team shop →',
            'href' => '#enquiry',
        ],
        [
            'number' => '06',
            'tag' => 'Events photo',
            'title' => 'Events & groups',
            'description' => 'Branded kit for events, leagues and group activities.',
            'bullets' => [
                'Tournament and league kit',
                'Charity and community events',
                'Single design, many sizes',
            ],
            'link_label' => 'Plan your event →',
            'href' => '#enquiry',
        ],
    ],

    'process_steps' => [
        [
            'number' => '01',
            'title' => 'Tell us your brief',
            'description' => 'Share your sport, colours and quantities. We come back with a quote.',
        ],
        [
            'number' => '02',
            'title' => 'Approve your design',
            'description' => 'We create your artwork and confirm sizing before anything is made.',
        ],
        [
            'number' => '03',
            'title' => 'Sample & production',
            'description' => 'Review your sample, then we move into full production for your team.',
        ],
        [
            'number' => '04',
            'title' => 'Delivery & reorders',
            'description' => 'Your teamwear arrives ready for the game, with easy reorders next season.',
        ],
    ],

    'categories' => [
        [
            'number' => '01',
            'label' => 'Rashguards',
            'tag' => 'Compression fit',
            'image' => 'images/products/rashguards.jpg',
            'href' => '#enquiry',
        ],
        [
            'number' => '02',
            'label' => 'Training shirts',
            'tag' => 'Breathable mesh',
            'image' => 'images/products/training-shirts.jpg',
            'href' => '#enquiry',
        ],
        [
            'number' => '03',
            'label' => 'Training shorts',
            'tag' => '4-way stretch',
            'image' => 'images/products/training-shorts.jpg',
            'href' => '#enquiry',
        ],
        [
            'number' => '04',
            'label' => 'Polo shirts',
            'tag' => 'Travel & sidelines',
            'image' => 'images/products/polo-shirts.jpg',
            'href' => '#enquiry',
        ],
        [
            'number' => '05',
            'label' => 'Training pants',
            'tag' => 'Tapered track fit',
            'image' => 'images/products/training-pants.jpg',
            'href' => '#enquiry',
        ],
        [
            'number' => '06',
            'label' => 'Running shorts',
            'tag' => 'Featherweight cut',
            'image' => 'images/products/running-shorts.jpg',
            'href' => '#enquiry',
        ],
        [
            'number' => '07',
            'label' => 'Oversized T-shirts',
            'tag' => 'Heavyweight cotton',
            'image' => 'images/products/oversized-tshirts.jpg',
            'href' => '#enquiry',
        ],
        [
            'number' => '08',
            'label' => 'Sports socks',
            'tag' => 'Cushioned knit',
            'image' => 'images/products/sports-socks.jpg',
            'href' => '#enquiry',
        ],
    ],

    'enquiry_sports' => [
        'Soccer',
        'Basketball',
        'Cricket',
        'Rugby',
        'Netball',
        'Cheerleading',
        'Training wear',
        'Other',
    ],

    'shipping_options' => [
        'single_product' => [
            'label' => 'Single product',
            'description' => 'Single jersey, shorts, hoodie or sample item',
            'regular_price' => 55,
            'sale_price' => 35,
            'currency' => '$',
        ],
        'complete_uniform' => [
            'label' => 'Complete uniform',
            'description' => 'Full kit set (shirt, shorts, socks or full pack)',
            'regular_price' => 79,
            'sale_price' => 59,
            'currency' => '$',
        ],
    ],

    'footer_columns' => [
        'explore' => [
            ['label' => 'Sports kits', 'href' => '#sports'],
            ['label' => 'Training wear', 'href' => '#cats'],
            ['label' => 'Team uniforms', 'href' => '#kit'],
            ['label' => 'How we work', 'href' => '#process'],
        ],
        'help' => [
            ['label' => 'Size guide', 'href' => '#size'],
            ['label' => 'Request a sample', 'href' => '#enquiry'],
            ['label' => 'Contact', 'href' => '#enquiry'],
        ],
    ],
];
