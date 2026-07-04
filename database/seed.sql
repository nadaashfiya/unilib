-- UniLib Seed Data

-- Clear Tables (foreign key checks are off or standard order is used)
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE loans;
TRUNCATE TABLE books;
TRUNCATE TABLE categories;
TRUNCATE TABLE admins;
TRUNCATE TABLE users;
TRUNCATE TABLE settings;
SET FOREIGN_KEY_CHECKS = 1;

-- Seed Settings
INSERT INTO settings (id, max_borrow_days, fine_per_day) VALUES (1, 14, 1000.00);

-- Seed Categories
INSERT INTO categories (id, name) VALUES
(1, 'Ilmu Komputer'),
(2, 'Sastra & Bahasa'),
(3, 'Sains & Matematika'),
(4, 'Seni & Desain');

-- Seed Admins
-- Password: adminpassword
INSERT INTO admins (id, name, email, password_hash) VALUES
(1, 'Administrator', 'admin@unilib.ac.id', '$2y$12$ZPgZCt7hz0MOeRC81KOSvuQjnPRXoVO6VgBRcAr/3HiZmPXxk9vZy');

-- Seed Users
-- Password: studentpassword
INSERT INTO users (id, full_name, email, password_hash, student_id, phone, avatar_url, status) VALUES
(1, 'Aulia Rahman', 'student@unilib.ac.id', '$2y$12$Uu/tva/uLiYNXW5FI4doX.Pkw0WLC1IAcu8QMWadvFzoZwgUg6MG.', '10123001', '081234567890', NULL, 'active'),
(2, 'Budi Santoso', 'budi@unilib.ac.id', '$2y$12$Uu/tva/uLiYNXW5FI4doX.Pkw0WLC1IAcu8QMWadvFzoZwgUg6MG.', '10123002', '081298765432', NULL, 'active'),
(3, 'Chandra Wijaya', 'chandra@unilib.ac.id', '$2y$12$Uu/tva/uLiYNXW5FI4doX.Pkw0WLC1IAcu8QMWadvFzoZwgUg6MG.', '10123003', '081345678901', NULL, 'suspended');

-- Seed Books
INSERT INTO books (id, title, author, isbn, call_number, category_id, cover_image, description, publisher, publish_year, total_copies, available_copies) VALUES
-- Ilmu Komputer (ID: 1)
(1, 'Clean Code: A Handbook of Agile Software Craftsmanship', 'Robert C. Martin', '978-0132350884', 'QA76.76.D47 M37 2008', 1, NULL, 'Bahkan kode yang buruk pun bisa berfungsi. Tetapi jika kode tersebut tidak bersih, hal itu dapat melumpuhkan organisasi pengembang. Setiap tahun, waktu dan sumber daya yang tak terhitung jumlahnya terbuang sia-sia karena kode yang ditulis dengan buruk. Namun, semua itu tidak harus terjadi demikian.', 'Prentice Hall', 2008, 5, 5),
(2, 'The Pragmatic Programmer', 'Andrew Hunt & David Thomas', '978-0135957059', 'QA76.6 .H85 2019', 1, NULL, 'Salah satu buku paling berpengaruh dalam pengembangan perangkat lunak. Mengilustrasikan pendekatan terbaik dan jebakan utama dari berbagai aspek pengembangan perangkat lunak.', 'Addison-Wesley', 2019, 3, 2),
(3, 'Introduction to Algorithms', 'Thomas H. Cormen', '978-0262033848', 'QA76.6 .I58 2009', 1, NULL, 'Panduan komprehensif untuk analisis dan desain algoritma komputer. Buku ini mencakup berbagai algoritma secara mendalam, namun membuat desain dan analisisnya mudah diakses oleh semua tingkat pembaca.', 'MIT Press', 2009, 4, 4),
(4, 'Design Patterns: Elements of Reusable Object-Oriented Software', 'Erich Gamma', '978-0201633610', 'QA76.64 .D47 1994', 1, NULL, 'Menangkap pengalaman empat desainer kelas dunia, menyajikan katalog solusi sederhana dan ringkas untuk masalah desain berorientasi objek yang umum terjadi.', 'Addison-Wesley', 1994, 3, 3),
(5, 'Designing Data-Intensive Applications', 'Martin Kleppmann', '978-1449373320', 'TK5105.88813 .K54 2017', 1, NULL, 'Ingin tahu bagaimana pengembang perangkat lunak terbaik mendesain database dan sistem terdistribusi? Buku ini membantu Anda menavigasi lanskap teknologi yang beragam dan cepat berubah untuk menyimpan dan memproses data.', 'O\'Reilly Media', 2017, 6, 5),

-- Sastra & Bahasa (ID: 2)
(6, 'To Kill a Mockingbird', 'Harper Lee', '978-0446310789', 'PS3562.E353 T6 1988', 2, NULL, 'Novel tak terlupakan tentang masa kecil di kota Selatan yang sunyi dan krisis hati nurani yang mengguncangnya. Berlatar tahun 1930-an, kisah ini mengeksplorasi isu ras, kelas, dan integritas manusia.', 'Grand Central Publishing', 1988, 4, 4),
(7, '1984', 'George Orwell', '978-0451524935', 'PR6029.R8 N4 1961', 2, NULL, 'Sebuah novel fiksi ilmiah sosial distopia dan kisah peringatan. Mengikuti kehidupan Winston Smith, seorang anggota berpangkat rendah dari Partai, yang frustrasi oleh pengawasan ketat Partai dan pemimpinnya yang menyeramkan, Big Brother, lalu melakukan pemberontakan.', 'Signet Classics', 1961, 5, 4),
(8, 'The Great Gatsby', 'F. Scott Fitzgerald', '978-0743273565', 'PS3511.I9 G7 2004', 2, NULL, 'Kisah tentang Jay Gatsby yang sangat kaya raya dan cintanya pada Daisy Buchanan yang cantik. Ini adalah kisah yang dibuat dengan sangat indah tentang Amerika pada tahun 1920-an.', 'Scribner', 2004, 3, 3),
(9, 'The Hobbit', 'J.R.R. Tolkien', '978-0547928227', 'PR6039.O32 H6 2012', 2, NULL, 'Ditulis untuk anak-anak J.R.R. Tolkien sendiri, The Hobbit mendapat pujian kritis instan ketika pertama kali diterbitkan. Ini adalah petualangan fantasi klasik yang melatarbelakangi kisah The Lord of the Rings.', 'Mariner Books', 2012, 4, 4),
(10, 'One Hundred Years of Solitude', 'Gabriel García Márquez', '978-0060883287', 'PQ8180.17.A25 C613 2006', 2, NULL, 'Novel ini menceritakan kisah kebangkitan dan kejatuhan, kelahiran dan kematian kota mitis Macondo melalui sejarah keluarga Buendía. Sebuah mahakarya realisme magis.', 'Harper Perennial', 2006, 2, 2),

-- Sains & Matematika (ID: 3)
(11, 'A Brief History of Time', 'Stephen Hawking', '978-0553380163', 'QC178 .H38 1998', 3, NULL, 'Sebuah volume penting dalam penulisan sains oleh salah satu pemikir besar zaman kita. Stephen Hawking mengeksplorasi batas-batas fisika, astronomi, kosmologi, dan sifat waktu.', 'Bantam Books', 1998, 3, 3),
(12, 'Cosmos', 'Carl Sagan', '978-0345539434', 'QB44.2 .S23 2013', 3, NULL, 'Sagan melacak 15 billion tahun evolusi kosmik yang telah mengubah materi menjadi kesadaran, mengeksplorasi bagaimana sains dan peradaban tumbuh bersama.', 'Ballantine Books', 2013, 4, 4),
(13, 'The Selfish Gene', 'Richard Dawkins', '978-0198788608', 'QH437 .D38 2016', 3, NULL, 'Dawkins menjelaskan bagaimana seleksi alam beroperasi pada tingkat gen, bukan individu atau spesies. Sebuah karya revolusioner yang membentuk kembali biologi evolusioner.', 'Oxford University Press', 2016, 3, 3),
(14, 'Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', '978-0062316097', 'CB113 .H37 2015', 3, NULL, 'Dari seorang sejarawan terkenal hadir narasi terobosan tentang penciptaan dan evolusi manusia—sebuah buku terlaris internasional yang mengeksplorasi cara-cara biologi dan sejarah mendefinisikan kita.', 'Harper', 2015, 5, 5),
(15, 'Gödel, Escher, Bach: An Eternal Golden Braid', 'Douglas R. Hofstadter', '978-0465026562', 'QA9.8 .H63 1999', 3, NULL, 'Fugue metaforis tentang pikiran dan mesin dalam semangat Lewis Carroll. Sebuah eksplorasi indah tentang bagaimana kognisi dan referensi diri muncul dari sistem formal.', 'Basic Books', 1999, 2, 2),

-- Seni & Desain (ID: 4)
(16, 'The Design of Everyday Things', 'Don Norman', '978-0465050659', 'TS171.4 .N67 2013', 4, NULL, 'Bahkan orang tercerdas di antara kita pun bisa merasa tidak mampu saat mencoba mencari tahu bagian mana yang harus didorong atau ditarik pada pintu. Norman menjelaskan prinsip-prinsip desain yang baik dan dapat digunakan yang membuat produk menjadi logis dan memuaskan untuk digunakan.', 'Basic Books', 2013, 5, 5),
(17, 'Don\'t Make Me Think, Revisited', 'Steve Krug', '978-0321965516', 'TK5105.888 .K78 2014', 4, NULL, 'Sejak Don\'t Make Me Think was pertama kali diterbitkan pada tahun 2000, ratusan ribu desainer dan pengembang Web telah mengandalkan panduan kegunaan Steve Krug untuk membantu mereka memahami prinsip-prinsip navigasi intuitif.', 'New Riders', 2014, 4, 4),
(18, 'Interaction Design: Beyond Human-Computer Interaction', 'Helen Sharp', '978-1119547112', 'QA76.9.H85 I58 2019', 4, NULL, 'Edisi baru dari buku terlaris tentang desain multimedia, diperbarui dengan teknologi baru, contoh, dan wawancara dengan para ahli di bidangnya.', 'Wiley', 2019, 3, 3),
(19, 'Grid Systems in Graphic Design', 'Josef Müller-Brockmann', '978-3721201451', 'NC997 .M84 1996', 4, NULL, 'Buku panduan untuk seniman grafis, tipografer, dan desainer pameran. Buku ini memberikan panduan dan aturan untuk sistem kisi dalam desain dua dan tiga dimensi.', 'Niggli', 1996, 2, 2),
(20, 'Steal Like an Artist', 'Austin Kleon', '978-0761169253', 'BF408 .K54 2012', 4, NULL, 'Panduan inspiratif untuk kreativitas di era digital. Kleon menunjukkan kepada pembaca cara membuka kreativitas mereka dengan mencari inspirasi dalam karya orang lain.', 'Workman Publishing', 2012, 6, 6);

-- Seed Loans
-- We will simulate active, overdue, and returned loans for Aulia (User ID: 1)
-- Let's set some specific dates relative to current date (e.g. 2026-06-30)
-- 1. Active Loan (Borrowed 3 days ago, due in 11 days)
-- Borrowed: 2026-06-27, Due: 2026-07-11
INSERT INTO loans (id, user_id, book_id, borrowed_at, due_date, returned_at, status, fine_amount, fine_paid, confirmed_by_admin_id) VALUES
(1, 1, 2, '2026-06-27 10:00:00', '2026-07-11', NULL, 'borrowed', 0.00, 0, NULL);

-- 2. Overdue Loan (Borrowed 20 days ago, due 6 days ago. 6 days overdue = Rp 6000 fine)
-- Borrowed: 2026-06-10, Due: 2026-06-24
INSERT INTO loans (id, user_id, book_id, borrowed_at, due_date, returned_at, status, fine_amount, fine_paid, confirmed_by_admin_id) VALUES
(2, 1, 7, '2026-06-10 14:30:00', '2026-06-24', NULL, 'borrowed', 6000.00, 0, NULL);

-- 3. Returned Loan (Borrowed 10 days ago, returned 5 days ago, on time)
-- Borrowed: 2026-06-20, Due: 2026-07-04, Returned: 2026-06-25
INSERT INTO loans (id, user_id, book_id, borrowed_at, due_date, returned_at, status, fine_amount, fine_paid, confirmed_by_admin_id) VALUES
(3, 1, 5, '2026-06-20 09:15:00', '2026-07-04', '2026-06-25 11:00:00', 'returned', 0.00, 0, 1);
