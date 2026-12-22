<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ข้อมูลส่วนตัว | Workshop #HTML-FORM</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600;700&display=swap">
    @if (file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json')))
        @vite('resources/css/app.css')
    @else
        <style>
            {!! \Illuminate\Support\Str::after(file_get_contents(resource_path('css/app.css')), '/* Profile */') !!}
        </style>
    @endif
</head>

<body class="workshop">
    <main class="form-card">
        <header>
            <div>
                <p>Workshop #HTML-FORM</p>
                <h1>ข้อมูลส่วนตัว</h1>
            </div>
            <svg viewBox="0 0 112 80" aria-hidden="true">
                <g transform="translate(57 40) rotate(12)" stroke="currentColor" stroke-width="2.3">
                    <path fill="var(--pink)"
                        d="M-12-20 C-12-42 12-42 12-20 C31-32 44-10 23 0 C44 10 31 32 12 20 C12 42-12 42-12 20 C-31 32-44 10-23 0 C-44-10-31-32-12-20Z" />
                    <circle r="17" fill="#ffdf79" />
                    <path d="M-6-5v4 M6-5v4 M-6 5Q0 11 6 5" fill="none" stroke-linecap="round" />
                </g>
                <path fill="currentColor"
                    d="M12 8Q13 19 22 20Q13 21 12 32Q11 21 2 20Q11 19 12 8 M99 48Q100 61 111 62Q100 63 99 76Q98 63 87 62Q98 61 99 48" />
            </svg>
        </header>
        <form>
            <label>ชื่อ
                <input type="text" id="fname" name="fname" autocomplete="given-name" placeholder="กรอกชื่อ">
            </label>
            <label>นามสกุล
                <input type="text" id="lname" name="lname" autocomplete="family-name"
                    placeholder="กรอกนามสกุล">
            </label>
            <label>วัน/เดือน/ปีเกิด
                <input type="date" id="bdate" name="bdate" autocomplete="bday">
            </label>
            <label>อายุ
                <input type="text" inputmode="numeric" id="age" name="age" placeholder="ระบุอายุ (ปี)">
            </label>
            <fieldset>
                <legend>เพศ</legend>
                <label><input type="radio" id="male" name="gender" value="male"> ชาย</label>
                <label><input type="radio" id="female" name="gender" value="female"> หญิง</label>
            </fieldset>
            <label>รูปภาพ
                <input type="file" id="photo" name="photo">
            </label>
            <label class="full">ที่อยู่
                <textarea id="address" name="address" rows="2" autocomplete="street-address" placeholder="กรอกที่อยู่"></textarea>
            </label>
            <label>สีที่ชอบ
                <select id="color" name="color">
                    <option value="red">สีแดง</option>
                    <option value="green">สีเขียว</option>
                    <option value="blue">สีน้ำเงิน</option>
                </select>
            </label>
            <fieldset>
                <legend>แนวเพลงที่ชอบ</legend>
                <label><input type="radio" id="forlife" name="music" value="forlife"> เพื่อชีวิต</label>
                <label><input type="radio" id="lukthung" name="music" value="lukthung"> ลูกทุ่ง</label>
                <label><input type="radio" id="other" name="music" value="other"> อื่นๆ</label>
            </fieldset>
            <label class="full"><input type="checkbox" id="consent" name="consent"> ยินยอมให้เก็บข้อมูล</label>
            <footer class="full">
                <button type="reset">ล้างข้อมูล</button>
                <button type="submit">ส่งข้อมูล <span aria-hidden="true">→</span></button>
            </footer>
        </form>
    </main>
</body>

</html>
