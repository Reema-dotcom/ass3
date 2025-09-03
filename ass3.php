<?php
$students = [
    [
        'stdNo' => '20003',
        'stdName' => 'Ahmed Ali',
        'stdEmail' => 'ahmed@gmail.com',
        'stdGAP' => 88.7
    ],
    [
        'stdNo' => '30304',
        'stdName' => 'Mona Khalid',
        'stdEmail' => 'mona@gmail.com',
        'stdGAP' => 78.5
    ],
    [
        'stdNo' => '10002',
        'stdName' => 'Bilal Hmaza',
        'stdEmail' => 'bilal@gmail.com',
        'stdGAP' => 98.7
    ],
    [
        'stdNo' => '10005',
        'stdName' => 'Said Ali',
        'stdEmail' => 'said@gmail.com',
        'stdGAP' => 98.7
    ],
    [
        'stdNo' => '10007',
        'stdName' => 'Mohammed Ahmed',
        'stdEmail' => 'mohamed@gmail.com',
        'stdGAP' => 98.7
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students Table</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5">
        <h2 class="text-center mb-4"> Students Information</h2>

        <div class="mb-3">
            <input type="text" id="searchInput" class="form-control" placeholder=" Research">
        </div>
        
        <table class="table table-bordered table-striped table-hover shadow-sm" id="studentsTable">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Student No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>GPA</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; foreach ($students as $student): ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= $student['stdNo']; ?></td>
                        <td><?= $student['stdName']; ?></td>
                        <td><?= $student['stdEmail']; ?></td>
                        <td><?= $student['stdGAP']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="alert alert-info text-center fw-bold">
            عدد الطلاب: <?= count($students); ?>
        </div>
    </div>

</body>
</html>