<?php
$members = [
    [
        'id' => 1,
        'name' => 'Maya Ortiz',
        'discipline' => 'Ceramics',
        'bio' => 'Wheel-thrown stoneware with hand-carved surface patterns inspired by desert textures.'
    ],
    [
        'id' => 2,
        'name' => 'Devon Clark',
        'discipline' => 'Woodworking',
        'bio' => 'Reclaimed-wood furniture builder focused on joinery over hardware.'
    ],
    [
        'id' => 3,
        'name' => 'Priya Nandan',
        'discipline' => 'Illustration',
        'bio' => 'Bold gouache illustrator working in editorial and album-cover art.'
    ],
    [
        'id' => 4,
        'name' => 'Sam Okafor',
        'discipline' => 'Photography',
        'bio' => 'Analog street photographer shooting exclusively on 35mm film.'
    ],
    [
        'id' => 5,
        'name' => 'Lena Buch',
        'discipline' => 'Weaving',
        'bio' => 'Fiber artist building large-scale wall hangings on a floor loom.'
    ],
    [
        'id' => 6,
        'name' => 'Theo Marsh',
        'discipline' => 'Printmaking',
        'bio' => 'Linocut and screen-print artist producing limited-run poster editions.'
    ]
];

function initials($name) {
    $parts = explode(' ', trim($name));
    $first = mb_substr($parts[0], 0, 1);
    $last  = count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '';
    return strtoupper($first . $last);
}

$disciplines = [
    [
        'name' => 'Ceramics',
        'time' => '6-12 mo to build skill',
        'cost' => '$$$ (wheel, kiln)',
        'level' => 'Beginner-friendly',
        'best_for' => 'Tactile, patient makers'
    ],
    [
        'name' => 'Woodworking',
        'time' => '1-2 yrs for furniture-grade',
        'cost' => '$$$$ (tools, shop space)',
        'level' => 'Intermediate',
        'best_for' => 'Builders who like precision'
    ],
    [
        'name' => 'Illustration',
        'time' => '3-6 mo for consistent style',
        'cost' => '$ (paper, paint)',
        'level' => 'Beginner-friendly',
        'best_for' => 'Visual storytellers'
    ],
    [
        'name' => 'Photography',
        'time' => '3-9 mo to find an eye',
        'cost' => '$$ (camera, film/dev)',
        'level' => 'Beginner-friendly',
        'best_for' => 'Observers, wanderers'
    ],
    [
        'name' => 'Weaving',
        'time' => '1 yr+ for large pieces',
        'cost' => '$$$ (loom, fiber)',
        'level' => 'Intermediate',
        'best_for' => 'Rhythmic, meditative work'
    ],
    [
        'name' => 'Printmaking',
        'time' => '4-8 mo for clean editions',
        'cost' => '$$ (blocks, ink, press)',
        'level' => 'Intermediate',
        'best_for' => 'Pattern & repetition lovers'
    ]
];
