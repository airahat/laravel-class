<?php

use Illuminate\Support\Facades\Route;





Route::get('/', function () {
    $boss = "A.I. Rahat";
    $round= 65;
    return view('pages.welcome', ["boss"=>$boss, "round"=>$round]);
});
Route::get('/about', function () {
    return view('pages.about');
});
Route::get('/students', function () {
    $students = [
    [
        "id" => 1,
        "name" => "Rahim Ahmed",
        "email" => "rahim@example.com",
        "department" => "Computer Science",
        "marks" => [85, 90, 88]
    ],
    [
        "id" => 2,
        "name" => "Karim Hossain",
        "email" => "karim@example.com",
        "department" => "Electrical Engineering",
       
    ],
    [
        "id" => 3,
        "name" => "Nusrat Jahan",
        "email" => "nusrat@example.com",
        "department" => "Business Administration",
        
    ],
    [
        "id" => 4,
        "name" => "Samiul Islam",
        "email" => "samiul@example.com",
        "department" => "Mechanical Engineering",
        
    ],
    [
        "id" => 5,
        "name" => "Tania Akter",
        "email" => "tania@example.com",
        "department" => "Civil Engineering",
     
    ]
];
    return view(   'pages.students.index', 
    ['students'=>$students]);
});

Route::get('/student/{id}', function ($id) {
        $students = [
    [
        "id" => 1,
        "name" => "Rahim Ahmed",
        "email" => "rahim@example.com",
        "department" => "Computer Science",
        "marks" => [85, 90, 88]
    ],
    [
        "id" => 2,
        "name" => "Karim Hossain",
        "email" => "karim@example.com",
        "department" => "Electrical Engineering",
       
    ],
    [
        "id" => 3,
        "name" => "Nusrat Jahan",
        "email" => "nusrat@example.com",
        "department" => "Business Administration",
        
    ],
    [
        "id" => 4,
        "name" => "Samiul Islam",
        "email" => "samiul@example.com",
        "department" => "Mechanical Engineering",
        
    ],
    [
        "id" => 5,
        "name" => "Tania Akter",
        "email" => "tania@example.com",
        "department" => "Civil Engineering",
     
    ]
];
$student = $students[$id - 1];
// dd($student);
    return view('pages.students.show', 
    compact('student'));
});