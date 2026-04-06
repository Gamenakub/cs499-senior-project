# TCI ComSci Article Search

โปรเจกต์นี้เป็นส่วนหนึ่งของรายวิชา
**01418441 Web Technology and Web Services**


## ผู้จัดทำ

* ภวัฐ ไชยเจริญ 6610402183
* อิสรพงษ์ เถื่อนสกุล 6610402272


## ที่มาของเว็บแอปพลิเคชัน

ในปัจจุบัน บทความด้านวิทยาการคอมพิวเตอร์ในวารสารไทยมีจำนวนเพิ่มขึ้นอย่างต่อเนื่อง และถูกเผยแพร่ผ่านระบบฐานข้อมูลออนไลน์ เช่น **Thai Journal Online (ThaiJO)** ซึ่งเป็นแหล่งรวบรวมบทความทางวิชาการที่สำคัญสำหรับนักศึกษา นักวิจัย และผู้สนใจทั่วไป

อย่างไรก็ตาม แม้ว่าปริมาณข้อมูลจะเพิ่มขึ้น แต่การเข้าถึงข้อมูลยังมีข้อจำกัด เนื่องจากระบบสืบค้นข้อมูลโดยทั่วไปมักใช้ **การค้นหาแบบอิงคำสำคัญ (Keyword-based Search)** ซึ่งอาศัยการจับคู่คำค้นกับคำที่ปรากฏในเอกสารโดยตรง วิธีการดังกล่าวมีข้อจำกัดในการรองรับความหลากหลายของภาษา เช่น คำพ้องความหมาย หรือรูปแบบการเขียนที่แตกต่างกัน ส่งผลให้ผู้ใช้งานอาจไม่สามารถเข้าถึงบทความที่เกี่ยวข้องได้อย่างครบถ้วน และต้องใช้เวลาในการค้นคว้ามากขึ้น

เพื่อแก้ไขปัญหานี้ จึงมีการนำแนวคิด **การสืบค้นเชิงความหมาย (Semantic Search)** มาใช้ ซึ่งช่วยให้ระบบสามารถค้นหาข้อมูลที่มีความเกี่ยวข้องกันได้ แม้ว่าคำค้นจะไม่ตรงกับคำที่ปรากฏในเอกสาร

นอกจากนี้ ยังมีการนำ **กราฟความรู้ (Knowledge Graph)** มาใช้ในการจัดเก็บและเชื่อมโยงข้อมูลบทความ เพื่อให้การจัดหมวดหมู่มีความเป็นระบบ และสะท้อนความสัมพันธ์ขององค์ความรู้ได้ชัดเจนยิ่งขึ้น

อีกทั้งยังมีการประยุกต์ใช้ **แบบจำลองภาษาขนาดใหญ่ (Large Language Models: LLMs)** เพื่อช่วยในการวิเคราะห์และเชื่อมโยงข้อมูลภายในระบบ ซึ่งช่วยเพิ่มประสิทธิภาพในการจัดหมวดหมู่และการสืบค้นข้อมูล

ดังนั้น โครงงานนี้จึงมุ่งเน้นการพัฒนาระบบสืบค้นเชิงความหมาย โดยผสานการทำงานของ Knowledge Graph และ LLMs เพื่อเพิ่มประสิทธิภาพในการค้นหา และส่งเสริมการเข้าถึงบทความด้านวิทยาการคอมพิวเตอร์ในวารสารไทยได้อย่างมีประสิทธิภาพมากยิ่งขึ้น

## วิธีการติดตั้งระบบ

### 1. Clone โปรเจกต์

```bash
git clone https://github.com/Gamenakub/cs499-senior-project.git
cd cs499-senior-project
```

### 2. ตั้งค่า Laravel API

```bash
cd laravel-api
cp .env.example .env
```

จากนั้นตั้งค่า Environment Variables ในไฟล์ `.env`

### 3. ตั้งค่า Svelte Frontend

```bash
cd ../svelte-frontend
cp .env.example .env
```

ตั้งค่า Environment Variables ในไฟล์ `.env`

### 4. ตั้งค่า Python API

```bash
cd ../python-api
cp .env.example .env
```

ตั้งค่า Environment Variables ในไฟล์ `.env`

สร้างโฟลเดอร์สำหรับ import ข้อมูล:

```bash
mkdir import
cd import
```

ดาวน์โหลดไฟล์ `neo4j.dump` จากลิงก์ด้านล่าง และนำไปวางในโฟลเดอร์นี้:

[https://drive.google.com/file/d/13DvvZLy7vkD3lihwYr4OXG5UqyIG29wK/view?usp=sharing](https://drive.google.com/file/d/13DvvZLy7vkD3lihwYr4OXG5UqyIG29wK/view?usp=sharing)


### 5. ติดตั้ง Dependencies

กลับไปที่ root ของโปรเจกต์:

```bash
cd ..
```

#### Laravel

```bash
docker run --rm \
  -u $(id -u):$(id -g) \
  -v $(pwd)/laravel-api:/app \
  -w /app \
  composer:2 \
  composer install --ignore-platform-reqs
```

#### Python

```bash
docker run --rm \
  -v $(pwd)/python-api:/app \
  python:3.11 \
  bash -c "pip install torch --index-url https://download.pytorch.org/whl/cpu && pip install -r requirements.txt"
```

#### Svelte

```bash
docker run --rm \
  -u $(id -u):$(id -g) \
  -v $(pwd)/svelte-frontend:/app \
  -w /app \
  node:25.4-alpine \
  yarn install
```


### 6. Build และรัน Containers

```bash
./compose up -d --build
```


### 7. ตั้งค่า Laravel

```bash
./compose exec laravel-api php artisan key:generate
./compose exec laravel-api php artisan migrate:fresh --seed
./compose exec laravel-api php artisan storage:link
```


### 8. รัน Background Workers

```bash
./compose exec laravel-api php artisan queue:work
./compose exec laravel-api php artisan schedule:work
```


### 9. รัน Reverb

```bash
./compose exec laravel-api php artisan reverb:start --debug
```


## การเข้าใช้งานระบบ

```
http://localhost:3000
```

## บัญชีผู้ใช้งานตัวอย่าง

### User

* Email: [user@test.com](mailto:user@test.com)
* Password: password

### Admin

* Email: [admin@test.com](mailto:admin@test.com)
* Password: password

---

## คำสั่งรันระบบ (Development Mode)

```bash
./compose up -d
./compose exec laravel-api php artisan queue:work
./compose exec laravel-api php artisan schedule:work
./compose exec laravel-api php artisan reverb:start --debug
```

---

## หมายเหตุสำหรับผู้ตรวจ

* Repository: [https://github.com/Gamenakub/cs499-senior-project](https://github.com/Gamenakub/cs499-senior-project)
* Version: 1.0.1

