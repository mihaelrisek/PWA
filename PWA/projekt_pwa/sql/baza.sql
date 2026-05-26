CREATE DATABASE

CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE frankfurter_portal;


CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    subtitle VARCHAR(255) DEFAULT NULL,
    summary TEXT NOT NULL,
    content TEXT NOT NULL,
    category ENUM('politika', 'sport') NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    published_at DATETIME NOT NULL,
    rating TINYINT NOT NULL DEFAULT 1,
    show_on_homepage TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO articles (title, subtitle, summary, content, category, image_path, published_at, rating, show_on_homepage) VALUES
('Sozialdemokrat Timmermans will Kurzstreckenflüge abschaffen', 'TV-Duell vor Europawahl', 'Im letzten deutschen Fernsehduell vor der Europawahl spricht sich Frans Timmermans für einen Ausbau der Bahnverbindungen in ganz Europa aus.', 'Im završnom sučeljavanju pred europske izbore istaknuta je tema prijevoza i klimatske politike. Timmermans je poručio da Europa mora ulagati u kvalitetnije željezničke veze i ponuditi stvarnu alternativu kratkim avionskim linijama.\n\nNjegov politički protivnik usprotivio se potpunoj zabrani, ali je podržao ulaganja u prometnu infrastrukturu. Rasprava je otvorila i pitanja o cijeni prijevoza, dostupnosti karata i održivosti europskih gradova.', 'politika', 'images/politika-1.svg', '2026-05-25 10:00:00', 5, 1),
('Bundestag beschließt Bafög-Reform', 'Mehr Geld für mehr Studierende', 'Njemački parlament usvojio je reformu studentskih potpora kako bi veći broj studenata mogao ostvariti pravo na pomoć.', 'Zastupnici su većinom glasova podržali povećanje iznosa pomoći i proširenje kriterija za prijavu. Vlada smatra da će mjera pomoći studentima koji se teže nose s rastom troškova života.\n\nOporba upozorava da reforma nije dovoljna i traži dodatne korake, ali se slaže da je financijski položaj studenata ozbiljan društveni problem.', 'politika', 'images/politika-2.svg', '2026-05-25 09:10:00', 4, 1),
('Türkei hebt Besuchsverbot für Öcalan-Anwälte auf', 'Inhaftierter PKK-Mitbegründer', 'Nakon dugog razdoblja ograničenja, odvjetnicima je ponovno omogućen kontakt s Abdullahom Öcalanom.', 'Odluka je izazvala brojne političke reakcije u Turskoj i inozemstvu. Pravni stručnjaci ističu da pristup odvjetniku predstavlja temeljno pravo zatvorenika.\n\nAnalitičari smatraju da bi ovaj potez mogao imati šire političke posljedice, osobito u kontekstu odnosa države prema kurdskom pitanju.', 'politika', 'images/politika-3.svg', '2026-05-25 08:30:00', 3, 1),
('Erstes komplett neu gebautes WM-Stadion in Qatar eröffnet', 'Drei Jahre vor Eröffnungsspiel', 'U Kataru je otvoren prvi potpuno novi stadion izgrađen za Svjetsko prvenstvo, uz veliku medijsku pažnju.', 'Na svečanom otvorenju organizatori su istaknuli da je riječ o važnom infrastrukturnom projektu i simbolu priprema za veliko natjecanje. Stadion je projektiran kako bi ispunio visoke tehničke i sigurnosne standarde.\n\nDio javnosti i dalje postavlja pitanja o troškovima i radnim uvjetima na velikim gradilištima, ali organizatori tvrde da projekt donosi dugoročnu korist zemlji i sportu.', 'sport', 'images/sport-1.svg', '2026-05-25 11:00:00', 4, 1),
('Flensburg bleibt auf Meisterkurs', 'Handball-Bundesliga', 'Flensburg je uvjerljivo nastavio borbu za naslov i zadržao prednost na vrhu tablice.', 'Momčad je nakon teškog derbija pokazala karakter i sigurnom igrom došla do važne pobjede. Posebno se istaknuo vratar koji je sakupio niz ključnih obrana u drugom poluvremenu.\n\nTrener je nakon utakmice pohvalio disciplinu i koncentraciju, naglasivši da se u završnici prvenstva više ne smiju događati padovi u igri.', 'sport', 'images/sport-2.svg', '2026-05-25 12:20:00', 5, 1),
('Die nächste Volte des FCK', 'Investor kommt nun doch', 'Nakon dugih pregovora klub ipak dobiva investitora, a uprava najavljuje nove poteze.', 'U klubu ističu da će dodatni kapital pomoći stabilizaciji poslovanja i jačanju momčadi. Navijači su podijeljeni: jedni podržavaju financijsku injekciju, dok drugi strahuju od gubitka identiteta kluba.\n\nPred upravom je sada zadatak dokazati da će nova suradnja donijeti sportski napredak bez dodatnih potresa.', 'sport', 'images/sport-3.svg', '2026-05-25 07:50:00', 3, 1);

-- Napomena:
-- Zadani admin korisnik stvara se automatski pri prvom otvaranju aplikacije.
-- Korisničko ime: admin
-- Lozinka: admin123
