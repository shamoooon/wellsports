<?php

return [
    /*
    | Every permission the admin panel checks. Roles are granted a subset of
    | these keys; the "super-admin" role bypasses all checks.
    */
    'permissions' => [
        'dashboard.view' => ['group' => 'General', 'label' => 'View dashboard & statistics'],
        'products.manage' => ['group' => 'Catalogue', 'label' => 'Manage products'],
        'categories.manage' => ['group' => 'Catalogue', 'label' => 'Manage categories & sports'],
        'kit_builder.manage' => ['group' => 'Kit builder', 'label' => 'Manage kit builder options & settings'],
        'media.manage' => ['group' => 'Catalogue', 'label' => 'Manage product images'],
        'inquiries.manage' => ['group' => 'Sales', 'label' => 'Manage inquiries & RFQs'],
        'customers.manage' => ['group' => 'Sales', 'label' => 'Manage customers'],
        'content.manage' => ['group' => 'Website', 'label' => 'Manage banners, sections, pages, blog & FAQs'],
        'seo.manage' => ['group' => 'Website', 'label' => 'Manage SEO & redirects'],
        'users.manage' => ['group' => 'Administration', 'label' => 'Manage staff accounts'],
        'roles.manage' => ['group' => 'Administration', 'label' => 'Manage roles & permissions'],
        'settings.manage' => ['group' => 'Administration', 'label' => 'Manage website settings'],
        'activity.view' => ['group' => 'Administration', 'label' => 'View activity logs'],
    ],

    'default_roles' => [
        'super-admin' => [
            'name' => 'Super Admin',
            'description' => 'Full, unrestricted access to every module.',
            'permissions' => ['*'],
        ],
        'manager' => [
            'name' => 'Manager',
            'description' => 'Runs the catalogue, sales and website content.',
            'permissions' => ['dashboard.view', 'products.manage', 'categories.manage', 'kit_builder.manage', 'media.manage', 'inquiries.manage', 'customers.manage', 'content.manage', 'seo.manage', 'activity.view'],
        ],
        'sales' => [
            'name' => 'Sales',
            'description' => 'Handles inquiries, quotations and customers.',
            'permissions' => ['dashboard.view', 'inquiries.manage', 'customers.manage'],
        ],
        'editor' => [
            'name' => 'Content Editor',
            'description' => 'Maintains products, images, content and SEO.',
            'permissions' => ['dashboard.view', 'products.manage', 'categories.manage', 'kit_builder.manage', 'media.manage', 'content.manage', 'seo.manage'],
        ],
    ],

    'inquiry_statuses' => [
        'new' => ['label' => 'New', 'tone' => 'blue'],
        'in_progress' => ['label' => 'In progress', 'tone' => 'amber'],
        'quoted' => ['label' => 'Quoted', 'tone' => 'violet'],
        'won' => ['label' => 'Won', 'tone' => 'green'],
        'closed' => ['label' => 'Closed', 'tone' => 'gray'],
        'spam' => ['label' => 'Spam', 'tone' => 'red'],
    ],

    'inquiry_types' => [
        'sample' => 'Sample request',
        'quote' => 'Product RFQ',
        'kit_builder' => 'Kit builder — design yourself',
        'design_request' => 'Kit builder — design request',
        'club_vote' => 'Kit builder — club vote',
    ],
];
