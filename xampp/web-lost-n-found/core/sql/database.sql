create database ifound;
use ifound;

create table users
(
    id            varchar(16) primary key,
    username      varchar(50)  not null,
    password_hash varchar(255) not null unique,
    email         varchar(100) not null unique,
    phone         varchar(16),
    role          enum ('user', 'admin'),
    is_verified   datetime,
    joined_at     date     default (now()),
    created_at    datetime default (now()),
    deleted_at    datetime
);

CREATE TABLE locations
(
    id         VARCHAR(16)  NOT NULL PRIMARY KEY,
    name       VARCHAR(150) NOT NULL,
    line       VARCHAR(100) DEFAULT NULL,
    deleted_at DATETIME     DEFAULT NULL
);

create table categories
(
    id         varchar(16) primary key,
    name       varchar(50),
    slug       varchar(50),
    deleted_at datetime
);

create table items
(
    id          varchar(16) primary key,
    user_id     varchar(16),
    location_id varchar(16),
    category_id varchar(16),
    type        varchar(100),
    title       varchar(150),
    description text,
    incident_date  datetime,
    status      enum ('open', 'closed') default 'open',
    deleted_at  datetime,

    constraint foreign key (user_id) references users (id) on update cascade on delete restrict,
    constraint foreign key (location_id) references locations (id) on update cascade on delete cascade,
    constraint foreign key (category_id) references categories (id) on update cascade on delete cascade
);

create table item_images
(
    id          varchar(16) primary key,
    item_id     varchar(16),
    file_path   varchar(50) not null,
    is_primary  boolean,
    uploaded_at datetime default (now()),
    deleted_at  datetime,

    constraint foreign key (item_id) references items (id) on update cascade on delete cascade
);

alter table items
    add column status enum ('open', 'closed') default 'open' after found_time;

alter table items
    add column report_number varchar(30) not null after id;
alter table items
    modify column report_number varchar(30) not null unique;
alter table items rename column found_time to created_at;
alter table items
    modify column created_at datetime default (now());
alter table items
    add column found_time datetime;

alter table items
    modify column user_id varchar(16) null default null;

create table reporter_contacts
(
    id         varchar(16)  not null primary key,
    item_id    varchar(16)  not null,
    name       varchar(100) not null,
    email      varchar(150) default null,
    phone      varchar(20)  default null,
    created_at datetime     default current_timestamp,
    constraint foreign key (item_id) references items (id) on delete cascade
);

alter table reporter_contacts
    add column deleted_at datetime;

# alter table locations drop column address;
# alter table locations drop column country;
# alter table locations drop column longitude;
# alter table locations drop column latitude;
alter table locations add column name varchar(150) not null;
alter table locations add column line varchar(100) default null;
alter table locations drop column deleted_at;
alter table locations add column deleted_at datetime;

-- ============================================================
--  Seed data stasiun KRL — stasiun multi-line digabung
-- ============================================================

TRUNCATE TABLE locations;

INSERT INTO locations (id, name, line) VALUES
-- ── Stasiun multi-line ───────────────────────────────────
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Manggarai',          'Cikarang Line, Bogor Line, Airport Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Jakarta Kota',       'Bogor Line, Tanjung Priok Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Kampung Bandan',     'Cikarang Line, Tanjung Priok Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Duri',               'Cikarang Line, Tangerang Line, Airport Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Sudirman Baru (BNI City)', 'Cikarang Line, Airport Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Rawa Buaya',         'Tangerang Line, Airport Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Batu Ceper',         'Tangerang Line, Airport Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Citayam',            'Bogor Line, Nambo Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Rangkasbitung',      'Rangkasbitung Line, Merak Line'),

-- ── Cikarang Line ────────────────────────────────────────
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Cikarang',           'Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Metland Telaga Murni','Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Cibitung',           'Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Tambun',             'Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Bekasi Timur',       'Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Bekasi',             'Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Kranji',             'Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Cakung',             'Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Klender Baru',       'Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Buaran',             'Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Klender',            'Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Jatinegara',         'Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Pondok Jati',        'Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Kramat',             'Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Gang Sentiong',      'Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Pasar Senen',        'Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Kemayoran',          'Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Rajawali',           'Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Angke',              'Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Karet',              'Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Sudirman',           'Cikarang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Matraman',           'Cikarang Line'),

-- ── Bogor Line ───────────────────────────────────────────
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Jayakarta',          'Bogor Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Mangga Besar',       'Bogor Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Sawah Besar',        'Bogor Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Gondangdia',         'Bogor Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Cikini',             'Bogor Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Tebet',              'Bogor Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Cawang',             'Bogor Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Duren Kalibata',     'Bogor Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Pasar Minggu Baru',  'Bogor Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Pasar Minggu',       'Bogor Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Tanjung Barat',      'Bogor Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Lenteng Agung',      'Bogor Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Univ. Pancasila',    'Bogor Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Univ. Indonesia',    'Bogor Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Pondok Cina',        'Bogor Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Depok Baru',         'Bogor Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Depok',              'Bogor Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Bojong Gede',        'Bogor Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Cilebut',            'Bogor Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Bogor',              'Bogor Line'),

-- ── Nambo Line ───────────────────────────────────────────
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Cibinong',           'Nambo Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Nambo',              'Nambo Line'),

-- ── Rangkasbitung Line ───────────────────────────────────
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Tanah Abang',        'Rangkasbitung Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Palmerah',           'Rangkasbitung Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Kebayoran',          'Rangkasbitung Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Pondok Ranji',       'Rangkasbitung Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Jurang Mangu',       'Rangkasbitung Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Sudimara',           'Rangkasbitung Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Rawa Buntu',         'Rangkasbitung Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Serpong',            'Rangkasbitung Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Cisauk',             'Rangkasbitung Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Cicayur',            'Rangkasbitung Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Parung Panjang',     'Rangkasbitung Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Cilejit',            'Rangkasbitung Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Daru',               'Rangkasbitung Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Tenjo',              'Rangkasbitung Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Tigaraksa',          'Rangkasbitung Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Cikoya',             'Rangkasbitung Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Maja',               'Rangkasbitung Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Citeras',            'Rangkasbitung Line'),

-- ── Merak Line ───────────────────────────────────────────
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Jambubaru',          'Merak Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Catang',             'Merak Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Cikeusal',           'Merak Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Walantaka',          'Merak Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Serang',             'Merak Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Karangantu',         'Merak Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Tojongbaru',         'Merak Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Cilegon',            'Merak Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Krenceng',           'Merak Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Merak',              'Merak Line'),

-- ── Tangerang Line ───────────────────────────────────────
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Grogol',             'Tangerang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Pesing',             'Tangerang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Taman Kota',         'Tangerang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Bojong Indah',       'Tangerang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Kalideres',          'Tangerang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Poris',              'Tangerang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Tanah Tinggi',       'Tangerang Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Tangerang',          'Tangerang Line'),

-- ── Tanjung Priok Line ───────────────────────────────────
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Ancol',              'Tanjung Priok Line'),
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Tanjung Priok',      'Tanjung Priok Line'),

-- ── Airport Line ─────────────────────────────────────────
(CONCAT('LOC', SUBSTRING(MD5(RAND()), 1, 13)), 'Basoetta (Bandara Soekarno-Hatta)', 'Airport Line');

CREATE TABLE claims (
                        id               VARCHAR(16)  NOT NULL PRIMARY KEY,
                        item_id          VARCHAR(16)  NOT NULL,
                        claimer_id       VARCHAR(16)  DEFAULT NULL,        -- NULL kalau guest
                        claimer_name     VARCHAR(100) DEFAULT NULL,        -- untuk guest
                        claimer_email    VARCHAR(150) DEFAULT NULL,        -- untuk guest
                        claimer_phone    VARCHAR(20)  DEFAULT NULL,        -- untuk guest
                        proof_description TEXT        NOT NULL,
                        proof_image      VARCHAR(255) DEFAULT NULL,        -- path foto bukti
                        status           ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
                        admin_note       TEXT         DEFAULT NULL,
                        created_at       DATETIME     DEFAULT CURRENT_TIMESTAMP,
                        updated_at       DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                        deleted_at       DATETIME     DEFAULT NULL,
                        CONSTRAINT fk_claims_item    FOREIGN KEY (item_id)    REFERENCES items(id)  ON DELETE CASCADE,
                        CONSTRAINT fk_claims_claimer FOREIGN KEY (claimer_id) REFERENCES users(id)  ON DELETE SET NULL
);

-- Tambah nilai 'claimed' ke enum
ALTER TABLE items
    MODIFY COLUMN status ENUM('open','claimed','closed') NOT NULL DEFAULT 'open';