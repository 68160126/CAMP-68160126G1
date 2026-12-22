<!DOCTYPE html>
<html>

<head>
    <title>Workshop#CSS-JS</title>
    <!-- meta -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous">
    </script>
    <!-- font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <!-- custom css -->
    <link rel="stylesheet" href="css/mycss.css" />

</head>

<body>
    <div class="container mt-9">
        <div class="row">
            <div class="col-2"></div>
            <div class="col">
                <form action="#" method="get" data-bs-validate novalidate>
                    <div class="row">
                        <div class="sm:col-6 mb-4">
                            <label for="firstName" class="form-label">ชื่อ</label>
                            <input type="text" class="form-control" id="fname" name="fname" placeholder=""
                                value="" required="">
                            <div class="invalid-feedback">
                                โปรดระบุชื่อ
                            </div>
                        </div>
                        <div class="sm:col-6  mb-4">
                            <label for="lname" class="form-label">นามสกุล</label>
                            <input type="text" class="form-control" id="lname" name="lname" placeholder=""
                                value="" required="">
                            <div class="invalid-feedback">
                                โปรดระบุนามสกุล
                            </div>
                        </div>
                        <div class="sm:col-6 mb-4">
                            <label for="dob" class="form-label">วัน/เดือน/ปีเกิด</label>
                            <input type="date" class="form-control" id="dob" name="dob" required />
                            <div class="invalid-feedback">
                                โปรดระบุ วัน/เดือน/ปีเกิด
                            </div>
                        </div>
                        <div class="sm:col-6 mb-4">
                            <label for="age" class="form-label">อายุ</label>
                            <input type="number" class="form-control" id="age" name="age" />
                        </div>
                        <div class="col-12 mb-4">
                            <label class="form-label">เพศ</label>
                            <div class="form-field">
                                <input id="radio-m" name="gender" type="radio" class="radio" required="">
                                <label for="radio-m">ชาย</label>
                            </div>
                            <div class="form-field">
                                <input id="radio-f" name="gender" type="radio" class="radio" required="">
                                <label for="radio-f">หญิง</label>
                            </div>
                        </div>
                        <div class="col-12 mb-4">
                            <label class="form-label">รูป</label>
                            <div class="input-group mb-3">
                                <label class="input-group-text" for="picture">Upload</label>
                                <input type="file" class="form-control" name="picture" id="picture">
                            </div>
                        </div>
                        <div class="col-12 mb-4">
                            <label class="form-label">ที่อยู่</label>
                            <textarea class="form-control" name="address" id="address" rows="5"></textarea>
                        </div>
                        <div class="col-12 mb-4">
                            <label class="form-label">สีที่ชอบ</label>
                            <select name="mycolor" id="mycolor" class="form-control">
                                <option>สีแดง</option>
                                <option>สีน้ำเงิน</option>
                                <option>สีเหลือง</option>
                                <option>สีเขียว</option>
                            </select>
                        </div>
                        <div class="col-12 mb-4">
                            <label class="form-label">แนวเพลงที่ชอบ
                                <div class="form-field">
                                    <input type="radio" class="radio" id="radio-s1" value="s1"
                                        name="song"required="" />
                                    <label for="radio-s1">เพื่อชีวิต</label>
                                </div>
                                <div class="form-field">
                                    <input type="radio" class="radio" id="radio-s2" value="s2"
                                        name="song"required="" />
                                    <label for="radio-s1">ลูกทุ่ง</label>
                                </div>
                                <div class="form-field">
                                    <input type="radio" class="radio" id="radio-s3" value="s3"
                                        name="song"required="" />
                                    <label for="radio-s1">อื่นๆ</label>
                                </div>
                        </div>
                        <div class="col-12">
                            <div class="form-field">
                                <input type="checkbox" id="consent" name="consent" class="check">
                                <label for="consent">ยินยอมให้เก็บข้อมูล</label>
                            </div>
                        </div>
                        <hr class="my-4">
                        <div class="col-12 mb-9 ">
                            <div class="d-flex justify-content-between">
                                <input type="reset" class="btn-outline theme-secondary">
                                <input type="Submit" class="btn-solid theme-success">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-2"></div>
        </div>
    </div>
</body>

</html>
