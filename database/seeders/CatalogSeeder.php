<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Experiment;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {

        // ==================== KATEGORIE ====================
        // Voda
        $voda = Category::updateOrCreate(
            ['name_c' => 'Voda'],
            [
                'description' => 'Objevuj tajemství vody, prozkoumej její vlastnosti a zjisti, co všechno dokáže.',
                'image_c' => 'images/categories/voda.png',
                'color_c' => '#99dfff'
            ]
        );
        // Vzduch
        $vzduch = Category::updateOrCreate(
            ['name_c' => 'Vzduch'],
            [
                'description' => 'Vzduch sice nevidíme, ale dokáže překvapivé věci. Objev jeho skrytou sílu pomocí jednoduchých experimentů.',
                'image_c' => 'images/categories/vzduch.png',
                'color_c' => '#93f3c3'
            ]
        );

        // Světlo
        $svetlo = Category::updateOrCreate(
            ['name_c' => 'Světlo'],
            [
                'description' => 'Objevuj svět barev, stínů a odrazů. Zjisti, jak se světlo chová a jaké zajímavé jevy dokáže vytvořit.',
                'image_c' => 'images/categories/svetlo.png',
                'color_c' => '#fff0a0'
            ]
        );

        // Teplo
        $teplo = Category::updateOrCreate(
            ['name_c' => 'Teplo'],
            [
                'description' => 'Prozkoumej, jak teplo mění vlastnosti látek a co se děje při jejich zahřívání a ochlazování.',
                'image_c' => 'images/categories/teplo.png',
                'color_c' => '#ffc4ce'
            ]
        );

        // Zvuk
        $zvuk = Category::updateOrCreate(
            ['name_c' => 'Zvuk'],
            [
                'description' => 'Objevuj, jak zvuk vzniká, kudy se šíří a jaké zvuky dokážou vytvořit obyčejné předměty.',
                'image_c' => 'images/categories/zvuk.png',
                'color_c' => '#d8c6ff'
            ]
        );

        // Elektřina a magnetismus
        $elektrina = Category::updateOrCreate(
            ['name_c' => 'Elektřina a magnetismus'],
            [
                'description' => 'Objevuj tajemství elektrických nábojů, jednoduchých obvodů a neviditelné síly magnetů.',
                'image_c' => 'images/categories/elektrina-magnetismus.png',
                'color_c' => '#ffc99f'
            ]
        );

        // Síla a pohyb
        $pohyb = Category::updateOrCreate(
            ['name_c' => 'Síla a pohyb'],
            [
                'description' => 'Prozkoumej, jak síly ovlivňují pohyb předmětů, a objev, jak se mezi nimi přenáší energie.',
                'image_c' => 'images/categories/sila-pohyb.png',
                'color_c' => '#bce5a5'
            ]
        );

        // ==================== EXPERIMENTY ====================
        // 01 – Vodní fontána
        $experiment = Experiment::updateOrCreate(
            ['title' => 'Vodní fontána'],
            [
                'introduction' => 'Vyrob si vlastní vodní fontánu a zjisti, jak umístění otvorů ovlivňuje proudy vytékající vody. Který proud podle tebe dostříkne nejdál?',

                'materials' => 'Prázdná plastová láhev, voda, špendlík, lepicí páska, větší nádoba.',

                'procedure' => "Požádej dospělého, aby do boku láhve vytvořil čtyři stejně velké otvory nad sebou.
                                Přelep otvory lepicí páskou.
                                Postav láhev do větší nádoby a naplň ji vodou.
                                Nech hrdlo láhve otevřené a odstraň lepicí pásku.
                                Pozoruj jednotlivé proudy vody a porovnej, jak daleko dostříknou.",

                'result' => 'Proudy vody z jednotlivých otvorů mají odlišný tvar a dostřikují do různých vzdáleností. Z níže umístěných otvorů voda vytéká rychleji.',

                'explanation' => 'Čím hlouběji pod hladinou se otvor nachází, tím větší tlak na něj voda vyvíjí. Tento tlak nazýváme hydrostatický tlak. Větší tlak způsobuje rychlejší vytékání vody. Vzdálenost, do které voda dostříkne, závisí také na výšce otvoru nad místem dopadu.',

                'image_e' => 'images/experiments/vodni-fontana.png'
            ]
        );

        $experiment->categories()->sync([$voda->id]);

        // 02 – Co zůstane na hladině?
        $experiment = Experiment::updateOrCreate(
            ['title' => 'Co zůstane na hladině?'],
            [
                'introduction' => 'Prozkoumej předměty, které běžně najdeš doma. Dokážeš předem odhadnout, které budou plavat na hladině a které se potopí?',

                'materials' => 'Korková zátka, dřevěná kostka, kousek polystyrenu, kovová lžička, mince, kamínek, průhledná nádoba s vodou.',

                'procedure' => "Připrav si všechny pomůcky a naplň nádobu vodou.
                                Prohlédni si jednotlivé předměty a zjisti, z jakých materiálů jsou vyrobené.
                                Odhadni, které předměty budou plavat a které se potopí.
                                Postupně vkládej jednotlivé předměty do vody a sleduj jejich chování.
                                Rozděl předměty do dvou skupin podle toho, zda plavou, nebo se potopily.
                                Porovnej výsledky se svým původním odhadem.",

                'result' => 'Korková zátka, polystyren a kostka z lehkého dřeva zůstávají na hladině. Kovová lžička, mince a běžný kamínek klesají ke dnu.',

                'explanation' => 'To, zda předmět plave, nebo se potopí, závisí na jeho průměrné hustotě. Hustota nám říká, kolik hmoty připadá na určitý objem. Pokud má předmět menší hustotu než voda, plave na hladině. Pokud má větší hustotu než voda, potopí se. Proto například velký kus polystyrenu může plavat, zatímco malá kovová mince klesne ke dnu.',

                'image_e' => 'images/experiments/plovani-predmetu.png'
            ]
        );

        $experiment->categories()->sync([$voda->id]);

        // 03 – Barevné vrstvy kapalin
        $experiment = Experiment::updateOrCreate(
            ['title' => 'Barevné vrstvy kapalin'],
            [
                'introduction' => 'Co se stane, když smícháš vodu s olejem? Vznikne jedna kapalina, nebo se od sebe opět oddělí?',

                'materials' => 'Voda, rostlinný olej, potravinářské barvivo, průhledná láhev s uzávěrem.',

                'procedure' => "Naplň láhev přibližně do třetiny vodou.
                                Přidej několik kapek potravinářského barviva.
                                Přilij přibližně stejné množství oleje.
                                Pozoruj, jak se kapaliny v láhvi uspořádají.
                                Odhadni, co se stane, když láhev protřepeš.
                                Uzavři láhev a důkladně ji protřepej.
                                Nech láhev chvíli stát a sleduj, co se děje.",

                'result' => 'Voda a olej vytvoří dvě oddělené vrstvy. Po protřepání se olej rozptýlí ve vodě v podobě drobných kapek. Po chvíli se kapaliny opět oddělí a olej vytvoří vrstvu nad vodou.',

                'explanation' => 'Voda a olej se kvůli odlišným vlastnostem svých molekul vzájemně nemísí. Olej má navíc menší hustotu než voda, a proto zůstává na její hladině. Protřepáním se olej rozdělí na drobné kapky, které se postupně spojují a znovu vytvářejí samostatnou vrstvu.',

                'image_e' => 'images/experiments/barevne-vrstvy-kapalin.png'
            ]
        );

        $experiment->categories()->sync([$voda->id]);

        // 04 – Papír silnější než pravítko
        $experiment = Experiment::updateOrCreate(
            ['title' => 'Papír silnější než pravítko'],
            [
                'introduction' => 'Dokáže obyčejný list papíru udržet pravítko na stole? Vyzkoušej si, jak velkou sílu může mít vzduch kolem nás.',

                'materials' => 'Pravítko, velký list papíru nebo noviny, stůl.',

                'procedure' => "Polož pravítko na stůl tak, aby přibližně jedna třetina přesahovala přes jeho okraj.
                        Lehce klepni do přečnívající části pravítka a pozoruj, co se stane.
                        Vrať pravítko do původní polohy a jeho část ležící na stole překryj velkým listem papíru.
                        Dlaní uhlaď papír tak, aby co nejlépe přiléhal k desce stolu.
                        Odhadni, zda papír ovlivní pohyb pravítka.
                        Krátce a rychle klepni do přečnívající části pravítka.
                        Porovnej chování pravítka s papírem a bez něj.",

                'result' => 'Bez papíru se pravítko snadno nadzvedne. Pokud je překryté uhlazeným listem papíru, při rychlém klepnutí klade nadzvednutí mnohem větší odpor.',

                'explanation' => 'Vzduch kolem nás působí tlakem na všechny předměty. Tento tlak nazýváme atmosférický tlak. Při rychlém nadzvednutí pravítka nestihne pod papír proniknout dostatek vzduchu. Tlak vzduchu nad papírem je proto větší než tlak pod ním a přitlačuje papír i pravítko ke stolu. Čím větší plochu papír zakrývá, tím větší silou na něj může rozdíl tlaků působit.',

                'image_e' => 'images/experiments/papir-a-pravitko.png'
            ]
        );

        $experiment->categories()->sync([$vzduch->id]);

        // 05 – Neposlušná papírová kulička
        $experiment = Experiment::updateOrCreate(
            ['title' => 'Neposlušná papírová kulička'],
            [
                'introduction' => 'Myslíš, že je snadné fouknutím dostat malou papírovou kuličku do prázdné láhve? Vyzkoušej si to a nech se překvapit.',

                'materials' => 'Prázdná plastová láhev, malý kousek papíru.',

                'procedure' => "Zmačkej kousek papíru do malé kuličky, která je o něco menší než otvor láhve.
                                Polož otevřenou láhev vodorovně na stůl.
                                Umísti papírovou kuličku do hrdla láhve.
                                Pokus se kuličku fouknutím dostat dovnitř láhve.
                                Pozoruj, jakým směrem se kulička pohybuje.",

                'result' => 'Papírová kulička se místo pohybu dovnitř láhve překvapivě pohybuje opačným směrem a vyletí ven.',

                'explanation' => 'Přestože láhev vypadá prázdná, je naplněná vzduchem. Když do ní foukneš, vzduch proudí kolem kuličky dovnitř a zvyšuje tlak uvnitř láhve. Vzniklý rozdíl tlaků může vytlačit papírovou kuličku ven z hrdla.',

                'image_e' => 'images/experiments/neposlusna-papirova-kulicka.png'
            ]
        );

        $experiment->categories()->sync([$vzduch->id]);

        // 06 – Papírky, které se přitahují
        $experiment = Experiment::updateOrCreate(
            ['title' => 'Papírky, které se přitahují'],
            [
                'introduction' => 'Co se stane, když foukneš mezi dva zavěšené papírky? Vzdálí se od sebe, nebo se naopak přiblíží?',

                'materials' => 'Dvě tužky, dva tenké listy papíru, lepicí páska.',

                'procedure' => "Připevni každý list papíru k jedné tužce tak, aby volně visel dolů.
                                Drž tužky rovnoběžně vedle sebe s malou mezerou mezi papíry.
                                Foukni do prostoru mezi zavěšenými papíry.
                                Pozoruj, jakým směrem se papíry pohybují.",

                'result' => 'Papíry se od sebe nevzdálí, ale naopak se k sobě přiblíží.',

                'explanation' => 'Při foukání proudí vzduch mezi papíry rychleji než kolem jejich vnějších stran. Mezi papíry vzniká nižší tlak. Vyšší tlak okolního vzduchu potom tlačí papíry směrem k sobě. Tento překvapivý jev nazýváme aerodynamický paradox.',

                'image_e' => 'images/experiments/pritahujici-se-papirky.png'
            ]
        );

        $experiment->categories()->sync([$vzduch->id]);

        // 07 – Šipka, která mění směr
        $experiment = Experiment::updateOrCreate(
            ['title' => 'Šipka, která mění směr'],
            [
                'introduction' => 'Dokáže obyčejná sklenice vody změnit směr nakreslené šipky, aniž bys pohnul papírem?',

                'materials' => 'Průhledná sklenice s kulatým průřezem, voda, papír, fix.',

                'procedure' => "Nakresli na papír vodorovnou šipku.
                                Postav papír přibližně 10 cm za prázdnou sklenici.
                                Podívej se na šipku skrz sklenici a všimni si jejího směru.
                                Postupně nalévej do sklenice vodu, dokud hladina nebude nad úrovní šipky.
                                Znovu se podívej na šipku skrz sklenici a porovnej její směr.",

                'result' => 'Při pohledu přes sklenici naplněnou vodou se šipka při vhodné vzdálenosti zdánlivě otočí a ukazuje opačným směrem.',

                'explanation' => 'Při průchodu světla vzduchem, sklem a vodou dochází k jeho lomu. Sklenice s vodou funguje jako válcová čočka. Světelné paprsky se mohou za sklenicí překřížit a vytvořit stranově převrácený obraz. Proto se nám zdá, že šipka změnila směr, přestože se papír vůbec nepohnul.',

                'image_e' => 'images/experiments/sipka-meni-smer.png'
            ]
        );

        $experiment->categories()->sync([$svetlo->id, $voda->id]);

        // 08 – Kam se poděla mince?
        $experiment = Experiment::updateOrCreate(
            ['title' => 'Kam se poděla mince?'],
            [
                'introduction' => 'Dokážeš nechat zmizet minci, aniž by ses jí dotkl? Vyzkoušej si jednoduché kouzlo pomocí vody a světla.',

                'materials' => 'Průhledná sklenice, voda, mince.',

                'procedure' => "Polož minci na stůl a postav na ni prázdnou sklenici.
                                Podívej se na minci ze strany přes sklo.
                                Pomalu nalévej do sklenice vodu a stále pozoruj minci ze stejného místa.
                                Sleduj, jak se mění viditelnost mince.",

                'result' => 'Po naplnění sklenice vodou mince při vhodném úhlu pohledu zdánlivě zmizí, přestože stále leží pod sklenicí.',

                'explanation' => 'Předměty vidíme díky světlu, které se od nich odráží a dopadá do našich očí. Po nalití vody do sklenice se změní směr šíření světelných paprsků. Kvůli lomu světla se při určitém úhlu pohledu paprsky odražené od mince nedostanou do našich očí. Mince se tak pro nás stane neviditelnou.',

                'image_e' => 'images/experiments/zmizela-mince.png'
            ]
        );

        $experiment->categories()->sync([$svetlo->id, $voda->id]);

        // 09 – Tančící mince
        $experiment = Experiment::updateOrCreate(
            ['title' => 'Tančící mince'],
            [
                'introduction' => 'Dokážeš rozpohybovat minci pouhým teplem svých rukou? Vyzkoušej, co se děje se vzduchem při zahřívání.',

                'materials' => 'Prázdná skleněná láhev, kovová mince větší než otvor láhve, voda.',

                'procedure' => "Navlhči minci vodou.
                                Polož minci na hrdlo láhve tak, aby zakrývala celý otvor.
                                Uchop láhev oběma rukama a chvíli ji zahřívej.
                                Pozoruj, co se děje s mincí.",

                'result' => 'Mince se začne opakovaně mírně nadzvedávat a klesat zpět na hrdlo láhve, jako by tančila.',

                'explanation' => 'Teplo z rukou se přes sklo přenáší na vzduch uvnitř láhve. Zahřívaný vzduch se snaží rozpínat, ale mince mu brání v úniku. Tlak uvnitř láhve se proto zvyšuje, až minci nadzvedne. Část vzduchu unikne, tlak poklesne a mince se vrátí zpět. Tento děj se může několikrát opakovat.',

                'image_e' => 'images/experiments/tancici-mince.png'
            ]
        );

        $experiment->categories()->sync([$teplo->id, $vzduch->id]);

        // 10 – Tajemné zvonění vidličky
        $experiment = Experiment::updateOrCreate(
            ['title' => 'Tajemné zvonění vidličky'],
            [
                'introduction' => 'Dokáže obyčejná vidlička znít jako velký zvon? Objev netradiční způsob, jak poslouchat zvuk.',

                'materials' => 'Kovová vidlička, přibližně metr dlouhý provázek.',

                'procedure' => "Přivaž vidličku doprostřed provázku tak, aby volně visela.
                                Každý konec provázku dvakrát omotej kolem jednoho ukazováčku.
                                Přilož ukazováčky k otvorům uší.
                                Lehce rozhoupej vidličku tak, aby narazila například do hrany stolu nebo hrnce.
                                Poslouchej zvuk, který při nárazu vznikne.",

                'result' => 'Uslyšíš výrazný zvonivý zvuk, který připomíná vyzvánění zvonů.',

                'explanation' => 'Při nárazu se kovová vidlička rozkmitá. Její chvění se přenáší provázkem a přes prsty až k uším. Zvuk se totiž nešíří pouze vzduchem, ale také pevnými látkami. Díky provázku můžeš chvění vidličky vnímat mnohem výrazněji.',

                'image_e' => 'images/experiments/zvoneni-vidlicky.png'
            ]
        );

        $experiment->categories()->sync([$zvuk->id]);

        // 11 – Je teplý vzduch lehčí?
        $experiment = Experiment::updateOrCreate(
            ['title' => 'Je teplý vzduch lehčí?'],
            [
                'introduction' => 'Má teplota vzduchu vliv na jeho hustotu? Vyrob si jednoduché váhy a pozoruj, co se stane při zahřívání vzduchu.',

                'materials' => 'Dřevěná lišta nebo staré pravítko, dva stejné plastové kelímky, tři provázky, svíčka, zápalky, nůžky, vrták, nehořlavý talířek.',

                'procedure' => "Požádej dospělého, aby do lišty vytvořil tři otvory, jeden uprostřed a dva ve stejné vzdálenosti od středu.
                                Na každý konec lišty zavěs pomocí provázku jeden kelímek. Jeden musí směřovat otvorem nahoru a druhý dolů.
                                Zavěs lištu za prostřední otvor a vyvaž ji do vodorovné polohy.
                                Požádej dospělého, aby zapálil svíčku a umístil ji v bezpečné vzdálenosti pod obrácený kelímek.
                                Pozoruj, jak se mění poloha lišty.",

                'result' => 'Strana lišty s obráceným kelímkem se začne zvedat a rovnováha se naruší.',

                'explanation' => 'Vzduch se při zahřívání rozpíná a jeho hustota se snižuje. Teplejší vzduch proto stoupá vzhůru a proudí do obráceného kelímku. Stoupající proud vzduchu působí na kelímek silou směrem nahoru, čímž naruší rovnováhu vah.',

                'image_e' => 'images/experiments/vazeni-vzduchu.png'
            ]
        );

        $experiment->categories()->sync([$teplo->id, $vzduch->id]);

        // 12 – Kouzla s balónky
        $experiment = Experiment::updateOrCreate(
            ['title' => 'Kouzla s balónky'],
            [
                'introduction' => 'Dokážeš pomocí svých vlasů rozpohybovat dva balónky, aniž bys do nich strkal? Objev sílu statické elektřiny.',

                'materials' => 'Dva nafukovací balónky, provázek.',

                'procedure' => "Nafoukni oba balónky a spoj jejich hrdla provázkem tak, aby mezi nimi mohla vzniknout mezera přibližně 5 až 6 cm.
                                Jeden z balónků chvíli třete o vlasy.
                                Uchop provázek uprostřed a nech oba balónky volně viset vedle sebe.
                                Pozoruj, jak se balónky vzájemně chovají.",

                'result' => 'Balónky se nejprve přitahují. Po vzájemném dotyku se mohou začít odpuzovat.',

                'explanation' => 'Třením balónku o vlasy dochází k přenosu elektronů a balónek získává elektrický náboj. Nabitý balónek přitahuje druhý balónek, protože ovlivňuje rozložení jeho elektrického náboje. Pokud se při dotyku část náboje přenese na druhý balónek, mohou se oba balónky začít odpuzovat. Stejnojmenné elektrické náboje se totiž odpuzují.',

                'image_e' => 'images/experiments/kouzla-s-balonky.png'
            ]
        );

        $experiment->categories()->sync([$elektrina->id]);


        // 13 – Co přitahuje magnet?
        $experiment = Experiment::updateOrCreate(
            ['title' => 'Co přitahuje magnet?'],
            [
                'introduction' => 'Přitahuje magnet všechny předměty? Prozkoumej různé materiály a zjisti, které z nich magnet přitahuje.',

                'materials' => 'Magnet, ocelová kancelářská sponka, železný hřebík, alobal, dřevěná kostka, plastové víčko, papír, guma.',

                'procedure' => "Připrav si všechny předměty a prohlédni si, z jakých materiálů jsou vyrobené.
                                Odhadni, které předměty bude magnet přitahovat.
                                Postupně přibližuj magnet ke každému předmětu a sleduj jeho chování.
                                Rozděl předměty do dvou skupin podle toho, zda je magnet přitahuje, nebo ne.
                                Porovnej výsledky se svým původním odhadem.",

                'result' => 'Magnet přitahuje ocelovou kancelářskou sponku a železný hřebík. Ostatní připravené předměty magnet viditelně nepřitahuje.',

                'explanation' => 'Kolem magnetu existuje magnetické pole, které působí na některé materiály magnetickou silou. Mezi silně přitahované materiály patří například železo, nikl, kobalt a některé jejich slitiny. Ne všechny kovy jsou však magnetem výrazně přitahovány. Proto magnet přitahuje železný hřebík, ale nikoliv hliníkový alobal.',

                'image_e' => 'images/experiments/co-pritahuje-magnet.png'
            ]
        );

        $experiment->categories()->sync([$elektrina->id]);


        // 14 – Magnetičtí kamarádi a protivníci
        $experiment = Experiment::updateOrCreate(
            ['title' => 'Magnetičtí kamarádi a protivníci'],
            [
                'introduction' => 'Budou se dva magnety vždy přitahovat? Zjisti, jak záleží na tom, kterými konci je k sobě přiblížíš.',

                'materials' => 'Dva tyčové magnety s označenými magnetickými póly N a S.',

                'procedure' => "Prohlédni si oba magnety a najdi jejich označené póly.
                                Odhadni, co se stane, když k sobě přiblížíš stejné nebo opačné póly.
                                Přibliž k sobě oba severní póly magnetů a pozoruj jejich vzájemné působení.
                                Zopakuj pokus s oběma jižními póly.
                                Nakonec přibliž severní pól jednoho magnetu k jižnímu pólu druhého magnetu.
                                Porovnej výsledky se svým původním odhadem.",

                'result' => 'Při přiblížení stejných pólů se magnety odpuzují. Při přiblížení opačných pólů se naopak přitahují.',

                'explanation' => 'Každý magnet má dva magnetické póly, severní označovaný písmenem N a jižní označovaný písmenem S. Mezi magnety působí magnetická síla. Souhlasné póly se vzájemně odpuzují, zatímco nesouhlasné póly se přitahují. Magnetická síla působí i na dálku, takže se magnety nemusí přímo dotýkat.',

                'image_e' => 'images/experiments/magneticke-poly.png'
            ]
        );

        $experiment->categories()->sync([$elektrina->id]);

        // 15 – Korálky v pohybu
        $experiment = Experiment::updateOrCreate(
            ['title' => 'Korálky v pohybu'],
            [
                'introduction' => 'Dokážeš rozpohybovat poslední korálek v řadě, aniž by ses ho dotkl? Vyzkoušej si, jak se mezi předměty přenáší energie.',

                'materials' => 'Pět až šest stejných kulatých korálků, dvě vařečky, nit, lepicí páska, stůl.',

                'procedure' => "Připevni obě vařečky lepicí páskou ke stolu tak, aby jejich rukojeti vyčnívaly rovnoběžně přes jeho okraj.
                                Každým korálkem provlékni nit a její konce připevni k rukojetím vařeček.
                                Uprav délku nití tak, aby všechny korálky visely ve stejné výšce, tvořily rovnou řadu a vzájemně se dotýkaly.
                                Vychyl první korálek směrem od ostatních a pusť ho.
                                Pozoruj, co se stane po jeho nárazu do sousedního korálku.",

                'result' => 'Po nárazu prvního korálku odskočí poslední korálek v řadě. Po jeho návratu se může znovu vychýlit první korálek. Pohyb se postupně zpomaluje, až se korálky zastaví.',

                'explanation' => 'Pohybující se korálek má pohybovou energii. Při nárazu se energie a hybnost přenášejí přes jednotlivé korálky až k poslednímu, který se rozpohybuje. Část mechanické energie se při každém nárazu přemění na zvuk a teplo, proto se pohyb postupně utlumí. Na stejném principu funguje pomůcka nazývaná Newtonova houpačka.',

                'image_e' => 'images/experiments/koralky-v-pohybu.png'
            ]
        );

        $experiment->categories()->sync([$pohyb->id]);

        // 16 – Voda vzhůru nohama
        $experiment = Experiment::updateOrCreate(
            ['title' => 'Voda vzhůru nohama'],
            [
                'introduction' => 'Dokážeš otočit kelímek s vodou dnem vzhůru, aniž by se voda vylila? Prozkoumej, co dokáže kruhový pohyb.',

                'materials' => 'Plastový kelímek, voda, pevný provázek.',

                'procedure' => "Požádej dospělého, aby vytvořil dva otvory naproti sobě u horního okraje kelímku.
                                Protáhni otvory provázek a jeho konce pevně přivaž ke kelímku.
                                Naplň kelímek částečně vodou.
                                Uchop provázek a na volném prostranství roztoč kelímek ve svislém kruhu.
                                Pozoruj, co se děje s vodou, když se kelímek dostane dnem vzhůru.",

                'result' => 'Pokud se kelímek pohybuje dostatečně rychle, voda se nevylije ani v okamžiku, kdy je kelímek dnem vzhůru.',

                'explanation' => 'Při pohybu po kružnici se neustále mění směr pohybu kelímku i vody. Voda má vlivem setrvačnosti tendenci pokračovat v původním směru. Dno kelímku pomáhá měnit směr jejího pohybu. Při dostatečné rychlosti se proto voda udrží uvnitř kelímku i v nejvyšším bodě kružnice. Z pohledu otáčejícího se kelímku lze tento jev popsat pomocí odstředivé síly.',

                'image_e' => 'images/experiments/voda-vzhuru-nohama.png'
            ]
        );

        $experiment->categories()->sync([$voda->id, $pohyb->id]);

        // 17 – Závody na skluzavce
        $experiment = Experiment::updateOrCreate(
            ['title' => 'Závody na skluzavce'],
            [
                'introduction' => 'Který předmět sjede po nakloněné ploše jako první? Zjisti, jak tvar předmětu a jeho povrch ovlivňují pohyb.',

                'materials' => 'Dva stejně velké kousky plastelíny, dvě stejné krabičky od zápalek, papírový kapesník, podlouhlý podnos.',

                'procedure' => "Z jednoho kousku plastelíny vytvoř kuličku a z druhého kostku.
                                Jednu krabičku obal papírovým kapesníkem.
                                Polož všechny čtyři předměty vedle sebe k jednomu okraji podnosu.
                                Odhadni, který předmět se začne pohybovat jako první.
                                Pomalu zvedej okraj podnosu, u kterého jsou předměty umístěné.
                                Sleduj, v jakém pořadí se předměty začnou pohybovat, a porovnej výsledky se svým odhadem.",

                'result' => 'Kulička se obvykle začne kutálet jako první. Neobalená krabička může sklouznout dříve než krabička obalená kapesníkem. Kostka z plastelíny se zpravidla začne pohybovat až při větším naklonění podnosu.',

                'explanation' => 'Při pohybu předmětů po podnosu působí tření, které brání jejich vzájemnému pohybu. Velikost tření závisí na vlastnostech dotýkajících se povrchů. Obalením krabičky kapesníkem tyto vlastnosti změníme. Důležitý je také tvar předmětu. Kulička se může kutálet, zatímco kostka a krabičky se pohybují smykem. Odpor při kutálení bývá menší než při smýkání.',

                'image_e' => 'images/experiments/zavody-na-skluzavce.png'
            ]
        );

        $experiment->categories()->sync([$pohyb->id]);

        // 18 – Mince pod tlakem
        $experiment = Experiment::updateOrCreate(
            ['title' => 'Mince pod tlakem'],
            [
                'introduction' => 'Záleží na tom, jakým způsobem zatlačíš minci do plastelíny? Vyzkoušej si, jak velikost plochy ovlivňuje tlak.',

                'materials' => 'Dvě stejné mince, plastelína.',

                'procedure' => "Rozděl plastelínu na dva stejně velké kusy a vytvaruj z nich stejně silné placky.
                                Na první placku polož minci naplocho a na druhou postav minci na hranu.
                                Odhadni, kterou minci bude snazší zatlačit do plastelíny.
                                Postupně zatlač prstem na obě mince přibližně stejnou silou.
                                Porovnej, jak hluboko se jednotlivé mince zabořily do plastelíny.",

                'result' => 'Mince postavená na hraně se zaboří do plastelíny snadněji než mince položená naplocho.',

                'explanation' => 'Tlak závisí na velikosti působící síly a velikosti plochy, na kterou tato síla působí. Čím menší je při stejné síle plocha, tím větší je tlak. Mince postavená na hraně se dotýká plastelíny menší plochou, a proto se do ní snadněji zaboří. Stejný princip využíváme například při krájení ostrým nožem nebo při zatloukání hřebíku.',

                'image_e' => 'images/experiments/mince-pod-tlakem.png'
            ]
        );

        $experiment->categories()->sync([$pohyb->id]);
    }
}
