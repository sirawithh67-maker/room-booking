# ระบบจองห้อง DIT312

โปรเจกต์ `room-booking-6701060` จัดการห้องและรายการจองด้วย PHP, Apache, MySQL และ phpMyAdmin ผ่าน Docker Compose โดยมีเครือข่ายและโวลุมของโปรเจกต์เอง

## เริ่มใช้งาน

ต้องมี Git, Docker Engine และ Docker Compose v2 เปิด Terminal ในโฟลเดอร์โปรเจกต์

```bash
cd ~/Projects/room-booking-6701060
```

ถ้าได้โปรเจกต์จาก Git ให้คัดลอก `.env.example` เป็น `.env` แล้วแก้ `MYSQL_PASSWORD` กับ `MYSQL_ROOT_PASSWORD` ให้เป็นรหัสสุ่มคนละชุด โปรเจกต์ที่สร้างในเครื่องนี้มี `.env` พร้อมรหัสสุ่มแล้ว เก็บไฟล์นี้ไว้ในเครื่อง

```bash
if [ ! -f .env ]; then
  (umask 077; cp .env.example .env)
fi
```

เมื่อเตรียมรหัสแล้ว เริ่มบริการและรอให้พร้อมใช้งาน

```bash
docker compose up -d --build --wait
docker compose ps
```

หากขึ้นข้อความปฏิเสธสิทธิ์ Docker daemon ให้รันจาก Terminal ของเครื่องด้วย `sudo docker compose up -d --build --wait` และเติม `sudo` หน้า `docker compose` สำหรับคำสั่งอื่นในคู่มือนี้ด้วย

- เว็บระบบจองห้อง <http://localhost:8083>
- phpMyAdmin <http://localhost:8889> เข้าด้วยค่า `MYSQL_USER` และ `MYSQL_PASSWORD` ใน `.env`
- MySQL ให้บริการภายในเครือข่าย Compose ผ่านชื่อ `db`

## ฐานข้อมูลและการใช้งาน

ไฟล์ `sql/init.sql` สร้างห้องตัวอย่าง 3 ห้อง และรายการจอง 2 รายการเมื่อ MySQL เริ่มต้นด้วยโวลุมว่างครั้งแรก คงค่าชื่อฐานข้อมูล บัญชี และรหัสใน `.env` ที่ใช้ตอนเริ่มต้นตลอดการใช้งานโวลุมเดิม

- เมนู **ห้อง** ใช้เพิ่ม ดู แก้ไข และลบห้อง กรอกชื่อห้องที่ไม่ซ้ำ สถานที่ และความจุเป็นจำนวนเต็มบวก
- เมนู **รายการจอง** ใช้เพิ่ม ดู แก้ไข และลบรายการจอง เลือกห้องจากฐานข้อมูล กรอกชื่อผู้จอง วัตถุประสงค์ และวันเวลาตามเวลาไทย เวลาสิ้นสุดต้องอยู่หลังเวลาเริ่ม
- `bookings.room_id` อ้างถึง `rooms.id` ด้วย Foreign Key หากห้องยังมีรายการจอง ให้ย้ายหรือลบรายการจองก่อนลบห้อง

เว็บใช้ PDO prepared statements ตรวจข้อมูลฝั่งเซิร์ฟเวอร์ และตรวจโทเคน CSRF ก่อนเขียนข้อมูล

## ทดสอบ CRUD และการเก็บข้อมูล

1. เปิดเว็บแล้วเพิ่ม **ห้องทดสอบ DIT312** ที่ **อาคารทดสอบ** ความจุ **10** ตรวจว่าปรากฏในรายการ แล้วแก้ความจุเป็น **15**
2. เพิ่มรายการจองสำหรับห้องทดสอบ เช่น ชื่อ **ผู้ทดสอบ** วัตถุประสงค์ **ทดสอบ CRUD** วันที่ **12 ม.ค. 2027** เวลา **09:00–10:00** ตรวจว่ารายการแสดงชื่อห้อง แล้วแก้เวลาสิ้นสุดเป็น **10:30** ลองกรอกเวลาสิ้นสุดก่อนเวลาเริ่มเพื่อดูข้อความแจ้งเตือน
3. ลองลบห้องทดสอบขณะที่มีรายการจอง ตรวจว่าระบบปฏิเสธและทั้งสองรายการยังอยู่
4. ปิดและเริ่มบริการใหม่ด้วยคำสั่งนี้ โวลุมชื่อ `room-booking-6701060_mysql_data` จะเก็บข้อมูลไว้ คำสั่ง `down -v` จะลบโวลุมและข้อมูล

   ```bash
   docker compose down
   docker compose up -d --wait
   ```

5. เปิดเว็บและ phpMyAdmin เพื่อตรวจว่าห้องยังมีความจุ **15** และรายการจองยังสิ้นสุดเวลา **10:30**
6. ลบรายการจองทดสอบ แล้วลบห้องทดสอบ ตรวจว่าทั้งสองรายการหายจากหน้าเว็บ

## ตรวจไฟล์ก่อนขึ้น GitHub

ตรวจไฟล์ที่จะนำขึ้น Git และตรวจว่า `.env` ถูกละเว้น

```bash
git status --short
git diff --cached --check
git diff --cached --stat
git check-ignore .env
```

หลังตรวจโค้ดแล้ว ให้สร้าง commit และเลือก **Public** หรือ **Private** ตอนสร้าง repository ชื่อ `room-booking-6701060` บน GitHub จากนั้นจึงเพิ่ม remote และ push ตามคำสั่งที่ GitHub แสดง


## Jenkins CI/CD บน Ubuntu VM

ใช้ Jenkins Pipeline บน Ubuntu VM เครื่องเดียวกับที่รัน Docker Compose ติดตั้ง Java ตามรุ่นที่ Jenkins LTS รองรับ และติดตั้งปลั๊กอิน Pipeline, Git, Credentials Binding และ Timestamper ให้บัญชีบริการ Jenkins ใช้ Docker Engine และ Docker Compose v2 ได้

1. สร้างไฟล์ค่าฐานข้อมูลจาก `.env.example` และเพิ่มใน Jenkins Credentials แบบ **Secret File** ด้วย ID `room-booking-compose-env` เก็บไฟล์ค่าจริงไว้นอก Git
2. สร้างงานประเภท **Pipeline** ใน Jenkins เลือก **Pipeline script from SCM**, **Git**, repository นี้, branch `*/main` และ Script Path `Jenkinsfile`
3. กด **Build Now** ครั้งแรกเพื่อ deploy เวอร์ชันก่อนแก้และลงทะเบียนตัวตรวจการเปลี่ยนแปลง หลังจากนั้น Jenkins ตรวจ `main` ทุกหนึ่งนาที และเริ่ม build เองเมื่อพบ commit ใหม่
4. เปิดเว็บบน VM ที่ `http://127.0.0.1:8083/` แสดงหน้าเดิมก่อนแก้ แล้วเปลี่ยนหัวเรื่องของหน้ารายการห้องใน `src/app.php` จากนั้น staging, commit และ push
5. เปิด Jenkins ให้เห็น Build Cause จาก SCM และผลของขั้น Checkout, Build and check, Deploy to Ubuntu VM และ Verify application
6. เข้าโฟลเดอร์โปรเจกต์บน Ubuntu แล้วตรวจคอนเทนเนอร์ของ Pipeline ด้วยคำสั่งด้านล่าง โดยเตรียมไฟล์ `.env` ในเครื่องสำหรับให้ Compose อ่านค่า เปิดเว็บและรีเฟรชเพื่อตรวจข้อความใหม่

```bash
cd ~/Projects/room-booking-6701060
sudo docker compose -p room-booking-ci-6701060 \
  -f compose.yaml -f compose.ci.yaml \
  --env-file .env ps
```

Pipeline ใช้ชื่อโปรเจกต์ Compose `room-booking-ci-6701060` คงที่ จึงใช้ Named Volume เดิมทุก build พอร์ต 8083 และ 8889 ต้องว่างก่อน deploy ครั้งแรก ให้หยุด Compose ของระบบจองห้องที่รันด้วยมือถ้าใช้พอร์ตเดียวกันอยู่
