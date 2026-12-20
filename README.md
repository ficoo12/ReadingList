# Poveznica na javno dostupni demo aplikacije

Public page - https://readinglist-production-wykqb8.laravel.cloud/
Admin panel - https://readinglist-production-wykqb8.laravel.cloud/admin-books/login

Za prijavu u admin panel možete koristiti slijedeće pristupne podatke(podaci nisu povezani sa nikojom osobom i koriste samo u svrhu demonstracije aplikacije):

E-mail adresa: user@gmail.com
Lozinka: user123

# Opis aplikacije

Reading List je web aplikacija koja korisniku omogućuje pretraživanje knjiga sa Open Library API-ja upisujući ime ili ISBN knjige u input polje za pretragu. Pretraživanje knjiga obavlja na javno dostupnoj stranici, knjigu može dodati klikom na gumb "Add to list" na svoju osobnu listu. Na osobnoj listi knjige može sortirati po statusu(want to read, reading, read), pretraživati knjige po nazivu i mijenjati prikaz liste između grid i karusel prikaza ovisno o preferencama korisnika. Promijeniti status knjige, maknuti knjigu sa popisa ili dodati ručno neku knjigu nije moguće preko javne stranice. Za to je napravljen filament admin dashboard na kojemu korisnik može napraviti sve navedene radnje, te također vidjeti stanje svoje liste(npr. koliko trenutno ima dodanih knjiga, koje su u procesu čitanja, koje je pročitao...).

![Javna stranica, za prikaz liste i pretraživanje knjiga](screenshots/main_page.png)
