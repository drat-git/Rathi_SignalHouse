<?php
$hintCost = 100;
$wrongCost = 50;
$rooms = [
    1 => [
        'name' => 'Tide chamber',
        'label' => 'Tide marks',
        'clue' => '3   6   12   24   ?',
        'question' => 'The brass gauge is missing its last mark. What number comes next?',
        'answer' => '48',
        'hints' => [
            1 => 'Look for a change that repeats at every step.',
            2 => 'Compare each number to the one before it. Try division.',
            3 => 'Each mark is twice the previous one. Apply that rule to 24.'
        ]
    ],
    2 => [
        'name' => 'Radio room',
        'label' => 'Received message',
        'clue' => 'C   F   B   N',
        'question' => 'The radio shifted every letter one place forward in the alphabet. What word did the keeper send?',
        'answer' => 'beam',
        'hints' => [
            1 => 'Undo the shift on each letter separately.',
            2 => 'Move toward the start of the alphabet. For example, D becomes C.',
            3 => 'C becomes B and F becomes E. Move the last two letters back one place too.'
        ]
    ],
    3 => [
        'name' => 'Lantern room',
        'label' => 'Flash sequence',
        'clue' => '•  •  ━   •  •  ?',
        'question' => 'The lamp flashes short, short, long, short, short. Is the next flash short or long?',
        'answer' => 'long',
        'hints' => [
            1 => 'Listen for a repeating rhythm.',
            2 => 'Read the flashes in groups of three.',
            3 => 'The sixth flash matches the third flash. A bar lasts longer than a dot.'
        ]
    ]
];
