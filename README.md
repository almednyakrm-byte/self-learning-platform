# منصة التعلم الذاتي لتعليم اللغات
==========================

### Overview & Project Purpose

منصة التعلم الذاتي لتعليم اللغات هي منصة تعليمية متكاملة تقدم فرصًا للطلاب للتعلم اللغات بطرق فعالة وممتعة. تضم المنصة نافذة تعليمية، اختبارات، وسجلات التقدم، مما يساعد الطلاب على متابعة تقدمهم وتحسين مهاراتهم اللغوية.

### Project Structure Mapping


.
├── docker-compose.yml
├── README.md
├── app
│   ├── __init__.py
│   ├── models
│   │   ├── __init__.py
│   │   ├── language.py
│   │   ├── user.py
│   │   └── progress.py
│   ├── routes
│   │   ├── __init__.py
│   │   ├── language_routes.py
│   │   ├── user_routes.py
│   │   └── progress_routes.py
│   ├── services
│   │   ├── __init__.py
│   │   ├── language_service.py
│   │   ├── user_service.py
│   │   └── progress_service.py
│   └── utils
│       ├── __init__.py
│       └── database.py
├── config
│   ├── __init__.py
│   ├── database.py
│   └── settings.py
├── requirements.txt
└── tests
    ├── __init__.py
    ├── test_language.py
    ├── test_user.py
    └── test_progress.py


### Running the Environment using Docker-Compose

1. تأكد من أن لديك Docker و Docker-Compose مثبتين على جهازك.
2. افتح ترمينال وانتقل إلى مجلد المشروع.
3. استخدم الأمر التالي لتشغيل البيئة باستخدام Docker-Compose:

bash
docker-compose up


4. بعد تشغيل البيئة، يمكنك الوصول إلى المنصة عن طريق النقر على الرابط التالي في متصفحك:


http://localhost:5000


### Modules, Tables, and Roles

#### Modules

*   `language`: يحتوي على تعريفات اللغة والجوانب اللغوية.
*   `user`: يحتوي على تعريفات المستخدمين والجوانب المتعلقة بهم.
*   `progress`: يحتوي على تعريفات التقدم والجوانب المتعلقة به.

#### Tables

*   `languages`: يحتوي على قائمة اللغات المتاحة.
*   `users`: يحتوي على قائمة المستخدمين.
*   `progresses`: يحتوي على سجلات التقدم للطلاب.

#### Roles

*   `admin`: يمتلك صلاحيات إدارية كاملة.
*   `teacher`: يمتلك صلاحيات تعليمية.
*   `student`: يمتلك صلاحيات الطالب.

### Contact Developer Details

*   **اسم المطور:** [اسمك]
*   **بريد إلكتروني:** [بريدك الإلكتروني]
*   **رابط GitHub:** [رابط GitHub الخاص بك]
*   **رابط LinkedIn:** [رابط LinkedIn الخاص بك]

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com
