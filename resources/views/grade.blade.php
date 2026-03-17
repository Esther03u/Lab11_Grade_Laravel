<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คำนวนเกรด</title>
</head>
<body>
        <h2>ผลการเรียน</h2>
        คะแนนรวม : {{ $total }}
        <br>
        เกรด : {{ $grade }}
        <br>
        เกรดเฉลี่ย : {{ $gradePoint }}
        <br>
        <br>
        <a href="{{ route('grade.index') }}">
            <button>ย้อนกลับ</button>
        </a>
</body>
</html>
