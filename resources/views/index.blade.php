<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คะแนน</title>
</head>

<body>
        <h3> ฟอร์มรับข้อมูลคะแนนจากผู้ใช้ </h3>
        <form method="post" action="{{ route('grade.calculate') }}">
            @csrf
            คะแนนเก็บ : <input type="text" name="score" size="30"> <br/>
            คะแนนสอบกลางภาค : <input type="text" name="midterm_score" size="30"> <br/>
            คะแนนสอบปลายภาค : <input type="text" name="final_score" size="30"> <br/>
            <br/>
            <input type="submit" value="ส่งข้อมูล">
            <input type="reset" value="ล้างข้อมูล">
        </form>
</body>
</html>
