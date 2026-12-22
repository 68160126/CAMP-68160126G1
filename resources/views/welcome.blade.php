<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลส่วนตัว | Workshop #HTML-FORM</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600;700&display=swap">
    <style>
        :root {
            --pink: #ff8fb1;
            --pink-dark: #f06292;
            --yellow: #ffdf79;
            --bg: #fff5f8;
            --card-bg: #ffffff;
            --text: #2d2638;
            --muted: #7a7285;
            --border: #e7dce5;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        /* ตั้งค่าฟอนต์และจัดให้อยู่ตรงกลางจอ */
        body.workshop {
            font-family: 'Prompt', sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 10% 20%, rgba(255, 143, 177, 0.25) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(255, 223, 121, 0.3) 0%, transparent 40%),
                var(--bg);
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            line-height: 1.5;
        }

        input, select, textarea, button {
            font-family: 'Prompt', sans-serif;
            font-size: 0.95rem;
        }

        .form-card {
            width: 100%;
            max-width: 680px;
            background: var(--card-bg);
            border: 2px solid var(--text);
            border-radius: 24px;
            padding: 36px;
            box-shadow: 8px 8px 0 var(--text);
        }

        .form-card header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding-bottom: 24px;
            margin-bottom: 24px;
            border-bottom: 2px dashed var(--border);
        }

        .form-card header p {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--pink-dark);
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .form-card header h1 {
            font-size: 1.85rem;
            font-weight: 700;
            color: var(--text);
            line-height: 1.2;
        }

        .form-card header svg {
            width: 96px;
            height: auto;
            color: var(--text);
            flex-shrink: 0;
        }

        .form-card form {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px 20px;
        }

        .form-card .full {
            grid-column: 1 / -1;
        }

        .form-card label {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text);
        }

        .form-card fieldset {
            border: 1.5px solid var(--border);
            border-radius: 14px;
            padding: 12px 14px 14px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px 18px;
            align-items: center;
            background: #fcf9fc;
        }

        .form-card legend {
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0 6px;
            color: var(--text);
        }

        .form-card fieldset label,
        .form-card label:has(input[type="checkbox"]) {
            flex-direction: row;
            align-items: center;
            gap: 8px;
            font-weight: 400;
            cursor: pointer;
        }

        input[type="text"],
        input[type="date"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--border);
            border-radius: 12px;
            background: #ffffff;
            color: var(--text);
            outline: none;
        }

        input[type="file"] {
            padding: 8px 10px;
            font-size: 0.85rem;
        }

        textarea {
            resize: vertical;
            min-height: 76px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--pink-dark);
            box-shadow: 0 0 0 4px rgba(255, 143, 177, 0.25);
        }

        input[type="radio"],
        input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: var(--pink-dark);
            cursor: pointer;
        }

        .form-card footer {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            padding-top: 12px;
            margin-top: 6px;
            border-top: 2px dashed var(--border);
        }

        .form-card button {
            padding: 12px 24px;
            border-radius: 14px;
            font-weight: 600;
            cursor: pointer;
            border: 2px solid var(--text);
        }

        .form-card button.btn-reset {
            background: #ffffff;
            color: var(--text);
        }

        .form-card button.btn-submit {
            background: var(--pink);
            color: var(--text);
            box-shadow: 4px 4px 0 var(--text);
        }

        @media (max-width: 600px) {
            body.workshop {
                padding: 16px;
            }

            .form-card {
                padding: 24px 20px;
            }

            .form-card form {
                grid-template-columns: 1fr;
            }

            .form-card header svg {
                width: 72px;
            }

            .form-card footer {
                flex-direction: column-reverse;
            }

            .form-card button {
                width: 100%;
            }
        }
    </style>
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
                    <circle r="17" fill="var(--yellow)" />
                    <path d="M-6-5v4 M6-5v4 M-6 5Q0 11 6 5" fill="none" stroke-linecap="round" />
                </g>
                <path fill="currentColor"
                    d="M12 8Q13 19 22 20Q13 21 12 32Q11 21 2 20Q11 19 12 8 M99 48Q100 61 111 62Q100 63 99 76Q98 63 87 62Q98 61 99 48" />
            </svg>
        </header>

        <form onsubmit="return false;">
            <label>ชื่อ
                <input type="text" id="fname" name="fname" autocomplete="given-name" placeholder="กรอกชื่อ">
            </label>
            <label>นามสกุล
                <input type="text" id="lname" name="lname" autocomplete="family-name" placeholder="กรอกนามสกุล">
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
            <label class="full">
                <input type="checkbox" id="consent" name="consent"> ยินยอมให้เก็บข้อมูล
            </label>
            <footer class="full">
                <button type="button" class="btn-reset">ล้างข้อมูล</button>
                <button type="button" class="btn-submit">ส่งข้อมูล <span aria-hidden="true">→</span></button>
            </footer>
        </form>
    </main>
</body>

</html>
