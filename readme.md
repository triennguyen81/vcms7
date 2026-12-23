VCMS
=====
VCMS (**V**iet Solution - **C**ontent **M**anagement **S**ystem) version 7.5 is an PHP Web-application with HMVC model.

---------

Project information
----------------------------
- Started: November 2015.
- Project Manager: [BabyWolf (Tony Nguyen)](http://gitlab.vietsol.net:81/tonynguyen/me) <tuananh@vietsol.net>.
- Copyrights: 2004 - 2018 VCMS Group.
- Version: 7.5.x

Installation
----------------
### System requirements
- PHP version: 5.6.0 and above.
- MySQL version: Recommend 5.6 and above. Or MariaDB: 10.x and later.

### How to install
1. [Download VCMS project](http://gitlab.vietsol.net:81/tuananh/vcms/repository/archive.zip?ref=master) and upload to your server.
2. Read the [VCMS installation instruction](http://gitlab.vietsol.net:81/tuananh/vcms/tree/master/install).

Please keep in mind that this project is licensed by [Viet Solution](https://www.vietsol.net):

 1. Only authenticated developers can download from the link above.
 2. Published website must be Viet Solution's authorised clients.

Any other cases of uses not mentioned above is prohibited. If you have illegal copy of this project, please kindly to contact us for our further supporting.

Docker development
----------------

The project includes a PHP 7.4 + Apache container and a MariaDB 10.11 container.

1. Copy the environment template:

   ```bash
   cp .env.example .env
   ```

2. Change the database passwords in `.env` and start the containers:

   ```bash
   docker compose up --build -d
   ```

3. Open `http://localhost:8081/install/vsindex.php` and enter the database details:

   - Host: `db`
   - Database: value of `MYSQL_DATABASE` (default `vcms`)
   - Username: value of `MYSQL_USER` (default `vcms`)
   - Password: value of `MYSQL_PASSWORD`

4. Stop the containers:

   ```bash
   docker compose down
   ```

To remove the database and uploaded-file volumes, use `docker compose down -v`.

VCMS Team
=========

 1. [BabyWolf (Tony Nguyen)](http://gitlab.vietsol.net:81/tonynguyen/me) - Project Manager/Developer.
 2. [Nguyễn Đình Nguyên](http://gitlab.vietsol.net:81/nguyen.dn) - Senior Developer.
 3. [Nguyễn Viết Nam](http://gitlab.vietsol.net:81/nam.nv) - Senior Developer.
 4. [Andy Đoàn](http://gitlab.vietsol.net:81/andydoan) - QA/QC.
