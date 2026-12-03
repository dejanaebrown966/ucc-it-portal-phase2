# UCC IT Department  Portal (Phase 2)

Laravel progressive web app for the ICC IT Department.

**Duo number:** Duo_3

| Member | ID number |
|---|---|
| Daishanelle Black | 20215379 |
| Lashae Faulknor | 20232988 |

**Github repository:** https://github.com/dejanebrown966ucc-it-portal-phase2

## Features
**Public site**
- Faculty/Staff Directory with 'tel:' and 'mailto:' links
- Courses list and a course details page (route model binding)
- Admissions page linking to UCC's online application
- Social Media page with UCC Facebook, X and Instagram
- Contact the HOD form (Form Request validation, saved to the 'messages' table)
-- Email floating action button on every page, opening an email to the HOD

**Admin area** (login required)
- Dashboard, course management, staff management and contact messages

**API and PWA**
- 'GET /api/courses' returns the courses as JSON
- Installable PWA with web manifest, service worker and offline page

## Setup steps
Requirements: PHP 8.2+, Composer, MYSQL(XAMPP), Git.

1. Clone the repository and open the folder:
    '''
    git clone https://github.com/dejanaebrown966/ucc-it-portal-phase2.git
    cd ucc-it-portal-phase2
    '''
2. Install dependencies:
    '''
    composer install
    '''
    npm install
    npm build
    '''
3. Copy the environment file and generate the app key:
    '''
    copy .env.example env
    php artisan key:generate
    '''
4. In phpMy Admin create an empty database named 'itportal_laravel'.
5. Set these values in '.env':
    '''
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=itportal_laravel
    DB_USERNAME=root
    DB_PASSWORD=
    '''
6. Create the tables and sample data:
    '''
    php artisan migrate --seed
    '''
7. Link the public storage folder (staff photos):
    '''
    php artisan storage:link
    '''
8. Start the site and open http://localhost:8000 (use 'localhost' so the PWA can be installed):
    '''
    php artisan serve
    '''

## Admin test login
- URL: http://localhost:8000/login
- Email: 'admin@itportal.local'
- Password: 'Admin@123'

## Contribution table
| Item | Work | Done by |
|---|---|---|
| 1 | Laravel project setup and Github repository | Daishanelle Black |
| 2 | Migrations, models and seeders | Daishanelle Black |
| 3 | Blade layout, UI and public features | Daishanelle Black |
| 4 | Admin area, authentication and resource controllers | Lashae Faulknor |
| 5 | '/api/courses' JSON API | Lashae Faulknor |
| 6 | PWA (manifest, service worker, offline page) | Lashae Faulknor |

# Certification statement
I CERTIFY THAT I HAVE NOT GIVEN OR RECEIVED ANY UNAUTHORIZED ASSISTANCE ON THIS ASSIGNMENT.

| Name | ID | Signature | Date |
|---|---|---|---|
| Daishanelle Black | 20215379 | D.Black | 2/12/2026 |
| Lashae Faulknor | 20232988 | L.Faulknor | 2/12/2026 |

