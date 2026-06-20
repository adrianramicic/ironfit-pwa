-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jun 20, 2026 at 12:29 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ironfit`
--

-- --------------------------------------------------------

--
-- Table structure for table `korisnik`
--

CREATE TABLE `korisnik` (
  `id` int(11) NOT NULL,
  `ime` varchar(100) NOT NULL,
  `prezime` varchar(100) NOT NULL,
  `korisnicko_ime` varchar(100) NOT NULL,
  `lozinka` varchar(255) NOT NULL,
  `razina` int(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `korisnik`
--

INSERT INTO `korisnik` (`id`, `ime`, `prezime`, `korisnicko_ime`, `lozinka`, `razina`) VALUES
(3, 'adrian', 'ramos', 'aramos', '$2y$10$0PYjbAR7/nMbSg8epLvJD.JbsuI9XDA3Q5JmAbQE0Ua187VEwbH/a', 1);

-- --------------------------------------------------------

--
-- Table structure for table `recepti`
--

CREATE TABLE `recepti` (
  `id` int(11) NOT NULL,
  `naslov` varchar(255) NOT NULL,
  `kategorija` varchar(100) NOT NULL,
  `sazetak` text DEFAULT NULL,
  `tekst` text DEFAULT NULL,
  `slika` varchar(255) DEFAULT NULL,
  `prikazi` tinyint(1) DEFAULT 1,
  `datum` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `recepti`
--

INSERT INTO `recepti` (`id`, `naslov`, `kategorija`, `sazetak`, `tekst`, `slika`, `prikazi`, `datum`) VALUES
(1, 'Ovsena kaša s bananom i bademima', 'Doručak', 'Klasik sportske prehrane koji daje stabilnu energiju za jutarnji trening bez naglih padova šećera.', 'Sastojci: 80g zobenih pahuljica, 250ml mlijeka, 1 banana, 25g badema, 1 žlica meda, cimet. Priprema: Zobene pahuljice kuhati u mlijeku 5 minuta uz miješanje. Preliti u zdjelu, dodati narezanu bananu, bademe i med. Posuti cimetom i poslužiti.', 'slike/shoko-ovesena-kasha.webp', 1, '2026-06-14 16:26:32'),
(2, 'Pečena piletina s rižom i povrćem', 'Ručak', 'Klasični meal prep obrok bogat proteinima i ugljikohidratima za oporavak mišića.', 'Sastojci: 200g pilećih prsa, 150g riže, mrkva, brokula, maslinovo ulje, sol, papar. Priprema: Pileća prsa začiniti i peći 25 minuta na 200°C. Rižu skuhati. Povrće kratko propirjati na maslinovom ulju. Složiti na tanjur i poslužiti.', 'slike/hqdefault.webp', 1, '2026-06-14 16:27:39'),
(3, 'Proteinski smoothie s jagodama', 'Doručak', 'Brzi doručak za 3 minute koji daje 30g proteina — idealno prije ili poslije treninga', 'Sastojci: 200g grčkog jogurta, 150g jagoda, 1 banana, 250ml mlijeka, 1 žlica meda. Priprema: Sve sastojke staviti u blender i miksati 30 sekundi dok ne postane glatko. Poslužiti odmah.', 'slike/smoothie459.webp', 1, '2026-06-14 16:28:34'),
(4, 'Domaće proteinske pločice', 'Užina', 'Bez konzervansa i šećera — pripremi nedjeljom, imaš zdravu užinu za cijeli tjedan.', 'Sastojci: 200g zobenih pahuljica, 100g maslaca od kikirikija, 3 žlice meda, 50g tamne čokolade, 2 žlice chia sjemenki. Priprema: Pomiješati sve sastojke, utisnuti u kalup i staviti u hladnjak na 2 sata. Izrezati na pločice i čuvati u hladnjaku.', 'slike/Energy-Bars.webp', 1, '2026-06-14 16:29:27'),
(5, 'Pečena puretina s pečenim povrćem', 'Večera', 'Puretina je jedan od najleanijih izvora proteina — savršena za večeru kad tijelu treba sirovina za obnovu mišića bez viška masti.', 'Sastojci: 250g purećih prsa, mrkva, tikvica, paprika, maslinovo ulje, ružmarin, sol, papar. Priprema: Povrće narezati na krupnije komade i složiti u pleh. Puretinu začiniti solju, paprom i ružmarinom. Sve zaliti maslinovim uljem i peći 40 minuta na 190°C.', 'slike/puretina.webp', 1, '2026-06-14 16:49:57'),
(6, 'Grčka salata s pilećim prsima i fetom', 'Večera', 'Svježa i brza večera za ljetne dane. Masline donose zdrave masti, feta kalcij, a pileća prsa proteine', 'Sastojci: 180g pilećih prsa, 100g feta sira, krastavac, rajčica, crveni luk, masline, maslinovo ulje, origano. Priprema: Pileća prsa posoliti i ispeći na grilu 15 minuta. Narezati povrće, dodati fetu i masline. Preliti maslinovim uljem i posuti origanom. Dodati narezanu piletinu.', 'slike/grcka-salata-feta.webp', 1, '2026-06-14 16:51:47'),
(7, 'Kvinoja s pečenim povrćem i tahinijem', 'Večera', 'Biljni obrok koji ne zaostaje za mesnim. Kvinoja sadrži svih devet esencijalnih aminokiselina.', 'Sastojci: 150g kvinoje, tikvica, crvena paprika, crveni luk, 2 žlice tahinija, limunov sok, češnjak, sol. Priprema: Kvinoju skuhati prema uputama. Povrće narezati i peći 25 minuta na 200°C. Umak: tahini + limunov sok + češnjak + malo vode. Složiti kvinoju i povrće, preliti umakom.', 'slike/kvinoja_s_piletinom_i_povrcem_-_recept.300x160.webp', 1, '2026-06-14 16:52:45'),
(8, 'Losos na žaru s batatom i brokulom', 'Večera', 'Omega-3 masne kiseline iz lososa i antioksidansi iz brokule čine ovaj obrok jednim od najkompletnijih za oporavak nakon teškog treninga.', 'Sastojci: 200g lososa, 1 batat, 200g brokule, maslinovo ulje, limun, sol, papar, češnjak. Priprema: Batat narezati i kuhati 15 minuta. Brokulu blanširati 5 minuta. Lososa začiniti i peći na grilu 4 minute po strani. Sve složiti na tanjur i preliti limunovim sokom.', 'slike/norveski-file-lososa-s-batatom-i-brokulom-0.webp', 1, '2026-06-14 16:53:42'),
(9, 'Tuna tjestenina s povrćem', 'Večera', 'Brz i hranjiv obrok koji se pripremi za 20 minuta. Tuna i integralna tjestenina daju odličan omjer proteina i ugljikohidrata', 'Sastojci: 150g integralne tjestenine, 1 konzerva tune, cherry rajčice, špinat, češnjak, maslinovo ulje, sol, papar. Priprema: Tjesteninu skuhati al dente. Na maslinovom ulju propirjati češnjak, dodati rajčice i špinat. Dodati tunu i tjesteninu, promiješati i začiniti.', 'slike/tjestenina-s-piletinom-i-povrcem-4-225x300.webp', 1, '2026-06-14 16:54:41'),
(10, 'Proteinski palačinci s borovnicama', 'Doručak', 'Tko je rekao da sportska prehrana mora biti dosadna? Ovi palačinci imaju duplo više proteina od klasičnih zahvaljujući cottage siru.', 'Sastojci: 200g cottage sira, 3 jaja, 50g zobenih pahuljica, 1 banana, 100g borovnica, med. Priprema: Cottage sir, jaja, pahuljice i bananu izmiksati u blenderu. Peći na tavi na srednje jakoj vatri 2-3 minute po strani. Poslužiti s borovnicama i kap meda', 'slike/Pancakes-sa-borovnicama-i-medom-150x150.webp', 1, '2026-06-14 16:55:22'),
(11, 'Overnight oats s chia sjemenkama i mangom', 'Doručak', 'Pripremi večer, pojedi ujutro. Chia sjemenke nabubre i daju kremoznost, mango donosi enzime koji pomažu probavi.', 'Sastojci: 80g zobenih pahuljica, 2 žlice chia sjemenki, 300ml mlijeka, 1 mango, med, vanilija. Priprema: Pomiješati pahuljice, chia sjemenke, mlijeko, med i vaniliju. Staviti u staklenku i ostaviti u hladnjaku preko noći. Ujutro dodati narezani mango i poslužiti.', 'slike/overnight-oats-finished-horizontal-1200x960.webp', 1, '2026-06-14 16:56:18'),
(12, 'Grčki jogurt s granolom i medom', 'Doručak', 'Grčki jogurt ima gotovo dvostruko više proteina od klasičnog. Uz domaću granolu od zobi i orašida to je potpun doručak.', 'Sastojci: 200g grčkog jogurta, 50g granole, 1 žlica meda, 30g miješanih orašida, 100g sezonskog voća. Priprema: Grčki jogurt preliti u zdjelu. Posuti granolom i orašidima. Dodati voće i preliti medom. Poslužiti odmah.', 'slike/6855-grcki-jogurt-sa-medom-p.webp', 1, '2026-06-14 16:57:18'),
(13, 'Ricotta s borovnicama i medom', 'Užina', 'Pet minuta, tri sastojka, nula kuhanja. Ricotta je bogata kalcijem i laganim proteinima, borovnice su pune antioksidanasa.', 'Sastojci: 150g ricotte, 100g borovnica, 1 žlica meda, malo cimeta. Priprema: Ricottu staviti u zdjelu. Posuti borovnicama i preliti medom. Po želji dodati prstohvat cimeta. Gotovo za 5 minuta.', 'slike/proteinske-palačinke-recept-s-borovnicama.webp', 1, '2026-06-14 16:58:16'),
(14, 'Domaći hummus s mrkvicom i paprikom', 'Užina', 'Slanutak daje biljne proteine i vlakna, tahini zdravi profil masti. Idealna užina između dva obroka.', 'Sastojci: 400g kuhanog slanutka, 2 žlice tahinija, limunov sok, 1 češanj češnjaka, maslinovo ulje, sol, crvena paprika za posip. Priprema: Sve sastojke staviti u blender i miksati dok ne postane kremasto. Po potrebi dodati malo vode. Poslužiti s narezanom mrkvom i paprikom.', 'slike/hummus-recept-2.webp', 1, '2026-06-14 16:58:58'),
(15, 'Tvrdo kuhana jaja s avokadom', 'Užina', 'Jedna od najbržih i najhranjivijih užina za sportaše. Jaja daju proteine, avokado zdrave masti i kalij.', 'Sastojci: 2 jaja, 1/2 avokada, sol, papar, chili pahuljice, limunov sok. Priprema: Jaja kuhati 8 minuta za tvrdo kuhana. Ohladiti pod hladnom vodom i oguliti. Avokado izgnječiti s limunovim sokom, solju i paprom. Poslužiti jaja uz avokado kremu.', 'slike/jaja.webp', 1, '2026-06-14 16:59:50'),
(16, 'Zobene kuglice s maslacem od kikirikija', 'Užina', 'Bez pečenja, bez šećera, gotove za 15 minuta. Savršena užina za u džep prije treninga ili kao međuobrok na poslu.', 'Sastojci: 150g zobenih pahuljica, 100g maslaca od kikirikija, 3 žlice meda, 30g tamne čokolade nasjeckane, 2 žlice chia sjemenki. Priprema: Pomiješati sve sastojke u zdjeli. Ako je smjesa previše suha, dodati malo meda. Oblikovati kuglice i staviti u hladnjak 30 minuta. Čuvati u hladnjaku do 7 dana.', 'slike/energeske_kuglice_od_zobenih_s_maslacem_od_kikirikija.300x160.webp', 1, '2026-06-14 17:00:30'),
(17, 'Tuna salata s lećom i cherry rajčicama', 'Ručak', 'Lagani ali hranjivi ručak bogat bjelančevinama i vlaknima. Leća je podcijenjeni izvor biljnih proteina koji se savršeno slaže s tunom.', 'Sastojci: 1 konzerva tune, 200g kuhane leće, cherry rajčice, crveni luk, peršin, maslinovo ulje, limunov sok, sol, papar. Priprema: Leću skuhati prema uputama. Pomiješati s tunom, prepolovljenim rajčicama i nasjeckanim crvenim lukom. Preliti maslinovim uljem i limunovim sokom, začiniti i posuti peršinom.', 'slike/tuna-s-cherry-rajcicama-img.webp', 1, '2026-06-14 17:06:16'),
(18, 'Juneći odrezak s batatom i špinatom', 'Ručak', 'Za dane teškog treninga kad tijelu treba kreatin i željezo — junetina je jedan od najbogatijih izvora oba.', 'Sastojci: 200g junećeg odreska, 1 batat, 150g špinata, češnjak, maslinovo ulje, sol, papar, majčina dušica. Priprema: Batat narezati i peći 30 minuta na 200°C. Odrezak začiniti i peći na grilu 3-4 minute po strani. Špinat propirjati s češnjakom na maslinovom ulju. Složiti sve na tanjur.', 'slike/Juneci-odrezak-sa-prilogom-od-rukole-i-plavog-sira_article_full.webp', 1, '2026-06-14 17:07:04'),
(19, 'Pileći wok s povrćem i rižom', 'Ručak', 'Brz azijski obrok koji se spremi za 15 minuta. Bogat proteinima, vitaminima i kompleksnim ugljikohidratima.', 'Sastojci: 200g pilećih prsa, 150g riže, brokula, mrkva, crvena paprika, soja umak, đumbir, češnjak, sezamovo ulje. Priprema: Rižu skuhati. Piletinu narezati na trakice i pržiti u woku 5 minuta. Dodati povrće i pržiti još 5 minuta. Začiniti soja umakom, đumbirom i češnjakom. Poslužiti s rižom.', 'slike/wok-piletina.webp', 1, '2026-06-14 17:08:01'),
(20, 'Sardine s integralnim kruhom i avokadom', 'Ručak', 'Brzi ručak bez kuhanja — sardine su prepune omega-3 masnih kiselina i kalcija, avokado daje zdrave masti i kalij.', 'Sastojci: 1 konzerva sardina, 2 kriške integralnog kruha, 1/2 avokada, cherry rajčice, limunov sok, sol, papar. Priprema: Avokado izgnječiti s limunovim sokom i malo soli. Namazati na kruh. Posložiti sardine po vrhu. Dodati cherry rajčice i začiniti paprom.', 'slike/sardine-kruh.webp', 1, '2026-06-14 17:09:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `korisnik`
--
ALTER TABLE `korisnik`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recepti`
--
ALTER TABLE `recepti`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `korisnik`
--
ALTER TABLE `korisnik`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `recepti`
--
ALTER TABLE `recepti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
