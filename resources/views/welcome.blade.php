<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>
<body>
    <div>
        <h1>Workshop #HTML - FORM</h1>

        <form>
            <table cellpadding="3">
                <tr>
                    <td><label for="firstname"><b>ชื่อ</b></label></td>
                    <td><input type="text" id="firstname" name="firstname"></td>
                </tr>
                <tr>
                    <td><label for="lastname"><b>สกุล</b></label></td>
                    <td><input type="text" id="lastname" name="lastname"></td>
                </tr>
                <tr>
                    <td><label for="birthdate"><b>วัน/เดือน/ปีเกิด</b></label></td>
                    <td><input type="date" id="birthdate" name="birthdate"></td>
                </tr>
                <tr>
                    <td><label for="age"><b>อายุ</b></label></td>
                    <td><input type="number" id="age" name="age"></td>
                </tr>
                <tr>
                    <td><b>เพศ</b></td>
                    <td>
                        <input type="radio" id="male" name="gender" value="male">
                        <label for="male"><b>ชาย</b></label>
                        <input type="radio" id="female" name="gender" value="female">
                        <label for="female"><b>หญิง</b></label>
                    </td>
                </tr>
                <tr>
                    <td><label for="photo"><b>รูป</b></label></td>
                    <td><input type="file" id="photo" name="photo"></td>
                </tr>
                <tr>
                    <td><label for="address"><b>ที่อยู่</b></label></td>
                    <td><textarea id="address" name="address" rows="5" cols="24"></textarea></td>
                </tr>
                <tr>
                    <td><label for="color"><b>สีที่ชอบ</b></label></td>
                    <td>
                        <select id="color" name="color">
                            <option value="red">สีแดง</option>
                            <option value="green">สีเขียว</option>
                            <option value="blue">สีน้ำเงิน</option>
                            <option value="yellow">สีเหลือง</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><b>แนวเพลงที่ชอบ</b></td>
                    <td>
                        <input type="radio" id="music-life" name="music" value="เพื่อชีวิต">
                        <label for="music-life"><b>เพื่อชีวิต</b></label>
                        <input type="radio" id="music-lukthung" name="music" value="ลูกทุ่ง">
                        <label for="music-lukthung"><b>ลูกทุ่ง</b></label>
                        <input type="radio" id="music-other" name="music" value="อื่นๆ">
                        <label for="music-other"><b>อื่นๆ</b></label>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <br>
                        <input type="checkbox" id="consent" name="consent">
                        <label for="consent"><b>ยินยอมให้เก็บข้อมูล</b></label>
                    </td>
                </tr>
                <tr>
                    <td><br><input type="reset" value="Reset"></td>
                    <td align="center"><br><input type="submit" value="Submit"></td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>
