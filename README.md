# Poveznica na javno dostupan demo aplikacije

Public page - https://readinglist-production-wykqb8.laravel.cloud/<br>
Admin panel - https://readinglist-production-wykqb8.laravel.cloud/admin-books/login<br>

-   Za prijavu u admin panel možete koristiti sljedeće pristupne podatke (podaci nisu povezani ni s jednom osobom i koriste se samo u svrhu demonstracije aplikacije):<br>

-   E-mail adresa: user@gmail.com
-   Lozinka: user123

# Opis aplikacije

Reading List je web-aplikacija koja korisniku omogućuje pretraživanje knjiga s Open Library API-ja upisivanjem naziva ili ISBN-a knjige u polje za pretragu. Korisnik knjige pretražuje na javno dostupnoj stranici, a knjigu može dodati na svoju osobnu listu klikom na gumb „Add to list”. Na osobnoj listi knjige može filtrirati po statusu (want to read, reading, read), pretraživati ih po nazivu te mijenjati prikaz liste između grid i karusel prikaza, ovisno o svojim preferencama. Radnje poput promjene statusa knjige, uklanjanja knjige s popisa ili ručnog dodavanja knjige nisu moguće preko javne stranice. Za to je izrađen Filament admin dashboard na kojemu korisnik može obaviti sve navedene radnje te vidjeti stanje svoje liste (npr. koliko trenutno ima dodanih knjiga, koje su u procesu čitanja i koje je pročitao).

## Glavne komponente/funkcionalnosti web-aplikacije

### Pretraživanje knjiga s Open Library API-ja

Kako bi započeo pretraživanje knjiga, korisnik mora unijeti najmanje tri znaka da bi se poslao zahtjev prema API-ju. Rezultati pretrage odmah su vidljivi ispod polja za pretragu. Kako se ne bi pri svakom unosu ili promjeni slao zahtjev prema API-ju, čime bi se na server slalo više upita nego što je potrebno, zahtjev se šalje pola sekunde nakon što korisnik prestane tipkati. Također, korisnikove pretrage predmemoriraju se na sat vremena. Razlog je taj da, ako korisnik dvaput u razmaku od 10 minuta pretražuje knjige po istoj riječi, drugi put su mu rezultati odmah dostupni, bez dugog čekanja na odgovor servera. Kako korisnik ne bi morao beskonačno skrolati stranicom dok traži novu knjigu, implementirana je paginacija. Server u odgovoru šalje samo 16 knjiga po stranici, a korisnik gumbima „Previous” i „Next” može pregledati prethodnih ili sljedećih 16 knjiga za riječ koju je unio. Za sve radnje kod kojih se čeka odgovor kako bi rezultati bili vidljivi na klijentu implementirana je animacija učitavanja, koja se prikazuje dok traženi sadržaj nije spreman za prikaz. Kako korisnik ne bi beskonačno čekao, server čeka odgovor Open Library API-ja najviše 5 sekundi; obično je potrebno i manje, ali to je gornja granica. Ako prvi zahtjev nije uspio, server pokuša još jednom, uz kratku stanku (0,3 sekunde) između prvog i drugog pokušaja. Ako nijedan od ta dva zahtjeva nije uspio, korisniku se na ekranu prikaže poruka da pretraga trenutno nije dostupna. Aplikacija se ne ruši; korisnik je može nastaviti koristiti, ali bez mogućnosti pretraživanja novih knjiga. Korisnik svaku knjigu može dodati na listu. Ako je knjiga već dodana, ne dodaje se ponovno, a korisnik na ekranu dobije poruku da je knjiga već na njegovoj listi. Kada je knjiga uspješno dodana, korisnik također dobije poruku na ekranu, a lista s njegovim knjigama odmah se osvježi.

### Lista s knjigama korisnika

Listu s dodanim knjigama korisnik može pregledavati kroz dva različita prikaza, filtrirati po statusima i pretraživati. Ako je u bazi spremljeno više knjiga, lista prikazuje 12 knjiga po stranici, a implementirana je i paginacija. Budući da paginacija nije uobičajena praksa kod karusela, karusel također prikazuje prvih 12 rezultata iz baze podataka. Ako u bazi postoji još podataka, nakon svih 12 kartica knjiga prikazuje se kartica na koju korisnik može kliknuti i tako učitati još 12 knjiga u karusel.

### Filament admin dashboard

Filament je u ovom projektu korišten za brzu izradu admin panela koji korisniku nudi puni CRUD za upravljanje sadržajem (u ovom slučaju knjigama). Nakon prijave u admin dashboard korisnik može dodati bilješke za svaku knjigu s liste, promijeniti joj status, ukloniti je s liste te ručno dodati knjigu kroz HTML formu. Iako se korisničko sučelje koristi u browseru, Filament ga gradi na serveru. Programer pomoću PHP koda definira polja i uređuje ih. Filament nudi statičku metodu make() kojom se izradi polje za unos, npr. TextInput::make('title'). Na nju se zatim, kako bi se polje dalje uređivalo, ulančavaju druge PHP metode, npr. ->required() ili ->maxLength(255). Na taj se način definiraju polja za unos, a izgled i logika sučelja nalaze se na serveru. Otvaranjem stranice „admin-books/login” Filament izgradi korisničko sučelje na serveru i pošalje browseru gotov HTML, tako da browser ne mora sam graditi korisničko sučelje. Za izradu admin sekcija (forme za izradu i uređivanje knjiga te tablice za prikaz) Filament koristi „Resources”. Resource je PHP klasa koja Filamentu govori što treba izraditi. Kako bi izradio admin stranice s formom i tablicom, Resource koristi shemu forme i konfiguraciju tablice. Shema forme definira popis polja za unos i njihovu validaciju na stranicama za izradu i uređivanje knjiga, a konfiguracija tablice definira stupce, filtre i akcije (uređivanje, brisanje) u tablici s knjigama. Cijeli taj proces pokreće zahtjev browsera prema stranici, a nakon što se sve navedeno odvije na serveru, browser dobije HTML spreman za korištenje. Budući da je Filament izgrađen na Livewireu, pri slanju zahtjeva na server (npr. pri izradi nove knjige ili pretraživanju tablice) JavaScript pošalje zahtjev i ponovno iscrta samo dio HTML-a, bez ponovnog učitavanja cijele stranice. Osim toga, u ovom je projektu uključen SPA način rada dodavanjem metode spa() u provider datoteku panela (AdminBooksPanelProvider.php). Zahvaljujući tome, ni prelazak s jedne stranice admin panela na drugu (npr. s Dashboarda na popis knjiga) ne učitava ponovno cijelu stranicu, nego se zamijeni samo njezin sadržaj, dok bočni izbornik, CSS i JavaScript ostaju učitani.

# Upute za lokalno pokretanje

## Preduvjeti

Prije pokretanja projekta na računalu moraju biti instalirani:

-   **PHP 8.3 ili noviji** (projekt je razvijan na PHP 8.5) s ekstenzijom `pdo_pgsql`
-   **Composer 2**
-   **Node.js** (verzija 20.19+ ili 22.12+, zbog Vite 8) i **npm**
-   **PostgreSQL**
-   **Git**

## Koraci

### 1. Kloniranje repozitorija

```bash
git clone https://github.com/ficoo12/ReadingList.git
cd ReadingList
```

### 2. Instalacija PHP paketa

```bash
composer install
```

### 3. Instalacija JavaScript paketa

```bash
npm install
```

### 4. Izrada `.env` datoteke

Kopirajte datoteku `.env.example` u novu datoteku `.env`:

```bash
cp .env.example .env
```

### 5. Generiranje aplikacijskog ključa

```bash
php artisan key:generate
```

### 6. Izrada baze podataka

Aplikacija koristi PostgreSQL bazu podataka reading_list, a testovi zasebnu bazu reading_list_test. Izradite obje prazne baze:

```bash
createdb reading_list
```

```bash
createdb reading_list_test
```

ili kroz `psql`:

```sql
CREATE DATABASE reading_list;
CREATE DATABASE reading_list_test;
```

### 7. Podešavanje veze s bazom podataka

U datoteci `.env` upišite pristupne podatke za svoj PostgreSQL server:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=reading_list
DB_USERNAME=vase_korisnicko_ime
DB_PASSWORD=vasa_lozinka
```

Korisničko ime ovisi o instalaciji PostgreSQL-a (npr. na macOS-u s Homebrewom to je najčešće korisničko ime računala).

### 8. Pokretanje migracija i seedera

```bash
php artisan migrate --seed
```

Ova naredba izradi sve tablice u bazi i popuni ih demo podacima:

-   **demo korisnika** za prijavu u admin panel (/admin-books/login)
-   **kategorije** (Fiction, Fantasy, Web Development, PHP...)
-   **14 knjiga** s različitim statusima (want to read, reading, read), ocjenama, bilješkama i naslovnicama s Open Library-ja

### 9. Pokretanje aplikacije

```bash
composer run dev
```

Ova naredba istovremeno pokreće PHP server, queue worker, preglednik logova (Pail) i Vite. Aplikacija je zatim dostupna na adresi http://localhost:8000.

### 10. Korištenje aplikacije

-   **Javna stranica:** http://localhost:8000
-   **Admin panel:** http://localhost:8000/admin-books/login

Pristupni podaci za admin panel (korisnik je izmišljen i služi samo za demonstraciju):

-   E-mail adresa: `user@gmail.com`
-   Lozinka: `user123`

### 11. Pokretanje testova (opcionalno)

Testovi se izvršavaju na zasebnoj PostgreSQL bazi reading_list_test, koja se prije pokretanja testova isprazni i ponovno izgradi, pa podaci u glavnoj bazi reading_list ostaju netaknuti.

```bash
composer test
```

# Korišteni vanjski paketi i API

## API

-   https://openlibrary.org/search.json - Korišten za pretraživanje knjiga po naslovu ili ISBN-u
-   https://covers.openlibrary.org - Dohvaćanje naslovnice pojedine knjige

## Paketi

Navedeni su samo vanjski paketi i API-ji koji su zasebno instalirani i korišteni u ovoj aplikaciji, a ne paketi koji dolaze uz zadanu instalaciju Laravela.

-   livewire/livewire (4.4) - Korišten za izradu interaktivnih komponenti (pretraživanje knjiga i lista knjiga) bez ponovnog učitavanja stranice.
-   filament/filament (5.12) - Korišten za izradu admin panela u kojem korisnik upravlja knjigama i kategorijama.
-   caresome/filament-auth-designer (3.1) - Korišten za prilagodbu izgleda stranice za prijavu u admin panel.
-   blade-ui-kit/blade-heroicons (2.7) - Korišten za dodavanje Heroicons ikona u Blade predloške.
-   pestphp/pest + pest-plugin-laravel - Korišten za pisanje i pokretanje testova aplikacije.

## Kako se paketi instaliravaju/funkcioniraju u laravel aplikaciji

PPHP projekti koriste composer. Composer se koristi za upravljanje paketima u projektu i instaliranje novih paketa(paketi su već napravljeni kod od nekog drugog developera koji se dodaje u projekt). Za instaliranje se pokreće u terminalu u direktoriju projekta naredba composer i zatim se specificira paket koji se instalira(composer require vendor/paket). Paket se instalira i kod se nalazi unutar /vendor foldera. E sad to je velika količina koda koja bi zatrpavala git repozitorij pri commitovima i zato se u git spremaju composer.json i composer.lock datoteke, a /vendor se stavlja u gitignore. Kada neki drugi developer klonira repozitorij (git clone) i pokrene composer install, instalira sve pakete iz composer.lock datoteke i dobije isti /vendor folder koji je korišten pri razvoju projekta. Composer.lock sadrži točnu verziju paketa koja je korištena pri razvoju zato se pri composer install komandi koristi taj fajl a ne composer.json. Kad developer instalira dodatno neki paket u projektu, composer pronađe najnoviju verziju tog paketa koja je kompatibilna s već instaliranim paketima i verzijom PHP-a. Zatim u composer.json zapiše raspon verzija, a u composer.lock točnu verziju. Također je bitna razlika ta da composer.json sadrži samo one pakete koje projekt izravno traži, dok composer.lock sadrži i one pakete koji su automatski dodani kao ovisnosti tih paketa(npr. developer instalira composer require laravel/framework, composer.json spremi jedan redak, a composer.lock i sve pakete koje laravel/framework paket automatski povlači). Nakon što se paketi dodaju u /vendor folder, auto-discovery (Laravelov mehanizam za automatsko pronalaženje service providera) pronađe service provider svakog paketa i Laravel ga registrira. Service provider je klasa koja Laravelu kaže kako da uključi određeni paket u aplikaciju. Bez auto-discoveryja bi se svaki service provider morao ručno upisati u bootstrap/providers.php. Ako je paket Filament plugin, osim toga ga je potrebno ručno uključiti u panel provider (u ovom projektu AdminBooksPanelProvider) pomoću metode ->plugin(), jer aplikacija može imati više panela i treba odabrati u kojem će plugin raditi.
