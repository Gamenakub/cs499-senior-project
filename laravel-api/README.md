# ระบบสืบค้นงานวิจัยด้านคอมพิวเตอร์ในวารสารไทยด้วย LLM

โปรเจกต์นี้เป็นระบบต้นแบบสำหรับการสืบค้นงานวิจัยด้านคอมพิวเตอร์ที่เผยแพร่ในวารสารไทย  
โดยมุ่งเน้นการพัฒนาและทดลองใช้งานในสภาพแวดล้อมสำหรับการเรียนและการพัฒนา (Development Environment)

---

## ผู้จัดทำ
- นายภวัฐ ไชยเจริญ 6610402183 KeamKRUB (หมู่ 1, 11)
- นายอิสรพงษ์ เถื่อนสกุล 6610402272 Gamenakub (หมู่ 1, 11)
กลุ่ม almost-done

---

## ที่มาของระบบ

ปัจจุบัน บทความวิชาการด้านคอมพิวเตอร์มีการเผยแพร่อยู่ในวารสารของไทยจำนวนมาก ทั้งวารสารเฉพาะทางและวารสารแบบสหสาขา อย่างไรก็ตาม ฐานข้อมูลวารสารในประเทศไทยส่วนใหญ่ยังคงใช้การสืบค้นในลักษณะเชิงคำศัพท์ (Lexical Search) ซึ่งผู้ใช้จำเป็นต้องระบุคำค้นให้ตรงกับถ้อยคำที่ปรากฏในบทความโดยตรง ส่งผลให้การค้นหามักพลาดบทความที่มีเนื้อหาเกี่ยวข้องแต่ใช้คำหรือสำนวนที่แตกต่างกัน

จากปัญหาดังกล่าว จึงเกิดแนวคิดในการพัฒนาระบบสืบค้นที่สามารถช่วยเพิ่มประสิทธิภาพในการค้นหาและคัดกรองบทความวิชาการ ลดเวลาและภาระในการค้นคว้า และส่งเสริมการเข้าถึงผลงานวิจัยในวารสารไทยให้สามารถนำไปใช้ประโยชน์ได้อย่างกว้างขวางมากยิ่งขึ้น

---

## ข้อกำหนดเบื้องต้น (Requirements)

ก่อนเริ่มติดตั้งโปรเจกต์ จำเป็นต้องมีซอฟต์แวร์ดังต่อไปนี้

- Docker
- Docker Compose
- Git
- ระบบปฏิบัติการที่รองรับ Docker (Windows / macOS / Linux)

> โปรเจกต์นี้ใช้ **Laravel Sail** ซึ่งเป็นสภาพแวดล้อม Docker ที่ Laravel จัดเตรียมไว้สำหรับการพัฒนา

---

## วิธีการติดตั้งระบบ

ขั้นตอนต่อไปนี้เป็นวิธีการติดตั้งโปรเจกต์ตั้งแต่ต้นจนสามารถใช้งานระบบได้

---

### 1. ตั้งค่า Sail Alias

เพื่อความสะดวกในการใช้งานคำสั่ง 'sail' สามารถตั้งค่า alias ได้ดังนี้

```bash
alias sail='sh $([ -f sail ] && echo sail || echo vendor/bin/sail)'
```
คำสั่งนี้ช่วยให้สามารถเรียกใช้ `sail` ได้โดยตรง
โดยไม่จำเป็นต้องพิมพ์ path เต็มทุกครั้ง

### 2. ตั้งค่าไฟล์ Environment

คัดลอกไฟล์ `.env.example` เป็น `.env` ทั้งใน ai-service และโปรเจค Laravel
```bash
cp .env.example .env
```

จากนั้นแก้ไขไฟล์ .env โดยกำหนดค่าเพื่อใช้ในขั้น Development ดังนี้

#### Application

สังเกตว่า `APP_KEY` จะยังไม่มีค่า (จะกำหนดในภายหลัง)
```env
PHP_CLI_SERVER_WORKERS=4
```

#### Logging

```env
LOG_CHANNEL=daily
LOG_STACK=daily
```

#### Database (MySQL)

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=lab_laravel
DB_USERNAME=sail
DB_PASSWORD=password
```

#### Mail (Mailpit)

```env
MAIL_MAILER=smtp
MAIL_SCHEME=null
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

#### Redis

```env
REDIS_CLIENT=phpredis
REDIS_HOST=redis
REDIS_PASSWORD=null
REDIS_PORT=6379
REDIS_PREFIX=""
```

#### AI Service
ใส่ Gemini API Keys สำหรับการคัดกรองบทความโดยหากมีหลาย API Key ให้คั่นด้วย comma

Example:
```env
API_KEYS="abc,def"
```

### 3. ติดตั้ง Dependencies ของโปรเจกต์

เนื่องจากโฟลเดอร์ `vendor/` ถูกกำหนดให้ ignore ในระบบควบคุมเวอร์ชัน
จึงจำเป็นต้องติดตั้ง dependencies ก่อนเริ่มใช้งาน

```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/app" \
    -w /app \
    composer:latest \
    install --ignore-platform-reqs
```

### 4. รัน Laravel Sail

เริ่มต้นการทำงานของ container ทั้งหมดในโหมด background

```bash
sail up -d
```

### 5. กำหนดค่า Application Key

สร้างค่า `APP_KEY` สำหรับโปรเจกต์

```bash
sail artisan key:generate
```

### 6. สร้างโครงสร้างฐานข้อมูลเริ่มต้น

ทำการ migrate และ seed ฐานข้อมูลครั้งแรก

```bash
sail artisan migrate --seed
```

### 7. ติดตั้ง Dependencies ของ Frontend

ติดตั้ง Node dependencies สำหรับการ preprocess asset ด้วย Vite

```bash
sail yarn install
```

### 8. รัน Vite
สั่งให้ vite ทำงานใน dev mode

```bash
sail yarn dev
```

## การเข้าใช้งานระบบ
หลังจากติดตั้งเสร็จเรียบร้อย สามารถเข้าใช้งานระบบผ่านเว็บเบราว์เซอร์ได้ที่
> http://localhost

## Account พื้นฐาน
- User - email: user@test.com password: password
- Admin - email: admin@test.com password: password

## การหยุดการทำงานของระบบ

หากต้องการหยุด container สามารถใช้คำสั่ง

> sail down

## หมายเหตุ
- โปรเจกต์นี้เหมาะสำหรับการเรียน การทดลอง และการพัฒนาเท่านั้น

- ไม่แนะนำให้นำค่าการตั้งค่าในไฟล์ .env นี้ไปใช้ในระบบจริง (Production)
