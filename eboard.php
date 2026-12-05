<?php require_once $_SERVER['DOCUMENT_ROOT'] . "/include/header.php"; ?>
<link rel="stylesheet" type="text/css" href="/css/eboard.css?css_version=1">

<?php
//update for new E-board. 
$eboard = [
    [
        'name'  => 'Danielle Idzi',
        'role'  => 'President',
        'photo' => 'president.jpg',
        'bio'   => "Danielle is a senior majoring in Computer Science with minors in Mathematics and Data Science. When she’s not in Cudahy hall, she interns at Johnson Controls and participates in two dance clubs at Marquette University. She’s excited to start her second year as President and make this competition even better than before!",
    ],
    [
        'name'  => 'Valerie (Val) Ehrman',
        'role'  => 'Vice President',
        'photo' => 'vice-president.jpg',
        'bio'   => "Val is a junior majoring in Computer Science with minors in Arabic and Naval Science. When she’s not studying, she’s PTing with Navy ROTC and teaching computer science through Girls Who Code. This is her second year working with the programming competition, and is excited to make this year better than the last!",
    ],
    [
        'name'  => 'Arabella Carrion',
        'role'  => 'Secretary',
        'photo' => 'secretary.jpg',
        'bio'   => "Arabella is a junior majoring in Computer Science with a minor in Data Science. Outside of the competition, Arabella is involved on campus through her work at the Lemonis Center for Student Success and Girls Who Code. She has volunteered at the coding competition for the past two years and is excited to take on her first year as Secretary.",
    ],
    [
        'name'  => 'Ethan Jones',
        'role'  => 'Outreach Coordinator',
        'photo' => 'outreach-coordinator.jpg',
        'bio'   => "Ethan is a senior majoring in computer science with minors in cybersecurity, information systems, and Spanish. Outside of ACM Ethan helps lead Marquette’s Spanish honor society, and works for the university’s office of advancement. He has been participating in the Wisconsin-Dairyland Programming Competition for the past three years and is excited for another successful year.",
    ],
    [
        'name'  => 'Luke Sharba',
        'role'  => 'Webmaster',
        'photo' => 'webmaster.jpg',
        'bio'   => "Luke is a senior majoring in Computer Science with a minor in Mathematics. He also works as a math tutor with Marquette’s Tutoring Program and enjoys playing the saxophone in an OPM band. This year he’s taking on the role of webmaster and ensuring that our website will be set up for competition day.",
    ],
    [
        'name'  => 'Leyton Meadows',
        'role'  => 'Treasurer',
        'photo' => 'treasurer.jpg',
        'bio'   => "Leyton is a senior majoring in Computer Science, with a focus in cybersecurity. Outside of ACM, he’s a Facility Manager for Marquette’s Office of Residence Life and a Teaching Assistant in the Computer Science department. In his free time, he enjoys playing guitar, pickleball, and running. He has been involved in the Wisconsin Dairyland Programming Competition for the past three years, and is excited to help make this year’s competition a success!",
    ],
];
?>

<h1 class="title" page="eboard">Meet the E-board</h1>

<div class="eboard">
    <?php foreach ($eboard as $member): ?>
        <div class="eboard-member">
            <img class="eboard-photo"
                 src="/assets/eboard/<?= htmlspecialchars($member['photo']) ?>"
                 alt="Photo of <?= htmlspecialchars($member['name']) ?>"
                 loading="lazy">
            <div class="eboard-text">
                <h3>
                    <?= htmlspecialchars($member['name']) ?>
                    <span class="eboard-role"><?= htmlspecialchars($member['role']) ?></span>
                </h3>
                <p><?= htmlspecialchars($member['bio']) ?></p>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<div style ="height: 8rem;"></div>